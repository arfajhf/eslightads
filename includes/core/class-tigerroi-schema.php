<?php
// =========================================================================
// FILE: tigerroi/includes/core/class-tigerroi-schema.php
// =========================================================================

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Satu-satunya sumber kebenaran untuk skema database plugin.
 *
 * ⛔ KENAPA KELAS INI ADA. Sebelumnya skema ditulis DUA KALI — sekali di
 * TigerROI_Activator::activate() dan sekali lagi sebagai tujuh fungsi `maybe_*` di
 * TigerROI_Main yang terpasang di hook `init`. Keduanya lalu berbeda: versi activator
 * tidak pernah ikut diperbarui, sehingga instalasi BARU mendapat tabel `logs` tanpa
 * `tampil_lp`, `ad_clicks`, `idx_tampil_lp`, dan `idx_bhv`, dan tanpa tabel `behaviour`
 * maupun `autopost_jobs`. Instalasi baru terpaksa bergantung pada migrasi runtime untuk
 * menambal kekurangan itu — migrasi runtime yang justru jadi sumber masalah di bawah.
 *
 * ⛔ DAN KENAPA GERBANGNYA HARUS OPTION, BUKAN TRANSIENT. Tiap blok migrasi dulu dijaga
 * `get_transient(..., WEEK_IN_SECONDS)` yang di-set SETELAH pekerjaannya selesai. Tiga
 * akibatnya, dan ketiganya saling memperkuat:
 *
 *   1. Guard-nya kedaluwarsa. Skema tidak berubah tiap minggu, tapi `dbDelta` atas SEMUA
 *      tabel — termasuk `logs` yang disimpan permanen — dijadwalkan ulang tiap minggu.
 *   2. Transient tinggal di object cache. Pada host ber-Redis dengan maxmemory-policy
 *      `allkeys-lru`, key dibuang saat tekanan memori — yang puncaknya PERSIS saat traffic
 *      melonjak. Guard hilang → seluruh request yang sedang berjalan ikut memigrasi.
 *      Inilah yang mengikat insiden ke lonjakan traffic, bukan ke jadwal.
 *   3. Tidak ada mutex. Karena flag baru di-set di akhir, setiap request yang masuk selama
 *      migrasi berjalan melihat guard kosong dan ikut mengantre `ALTER TABLE` yang sama.
 *
 * Ujungnya adalah metadata-lock pileup: `ALTER TABLE` butuh exclusive MDL, `INSERT` log
 * dari setiap pengunjung antre di belakangnya, dan `lock_wait_timeout` MySQL default satu
 * TAHUN — jadi tidak ada yang menyerah sampai php-fpm membunuhnya di
 * `request_terminate_timeout`. Worker habis, origin berhenti melayani, dan pulih persis
 * setelah timeout itu lewat.
 *
 * Gerbang di sini karena itu: option permanen + autoload (nol query saat sudah mutakhir),
 * ditambah kunci yang atomik di tingkat database. Naikkan VERSION hanya saat skema benar
 * benar berubah.
 */
class TigerROI_Schema {

    /**
     * Versi skema. NAIKKAN saat definisi tabel di kelas ini berubah — itulah satu-satunya
     * pemicu migrasi dijalankan ulang pada instalasi yang sudah ada.
     */
    const VERSION = 2;

    /** Option permanen (autoload) penyimpan versi skema yang sudah terpasang. */
    const VERSION_OPTION = 'tigerroi_schema_version';

    /** Option kunci antar-request. Bukan autoload — hanya dibaca lewat SQL langsung. */
    const LOCK_OPTION = 'tigerroi_schema_lock';

    /**
     * Umur kunci sebelum boleh diambil alih. Harus lebih lama dari migrasi terlama yang
     * masuk akal, tapi cukup pendek agar request yang mati (fatal/OOM/kill) tidak memblokir
     * migrasi selamanya.
     */
    const LOCK_TTL = 900;

    /**
     * Gerbang runtime. Terpasang di `init`, jadi ini berjalan di SETIAP request —
     * front-end, admin-ajax, REST, cron. Karena itu jalur cepatnya wajib nol query:
     * VERSION_OPTION di-autoload, sehingga pembacaan ini dilayani dari `alloptions`
     * yang sudah ada di memori.
     */
    public static function maybe_upgrade(): void {
        if ((int) get_option(self::VERSION_OPTION, 0) >= self::VERSION) {
            return;
        }

        // Kalah rebutan kunci berarti request lain sedang mengerjakannya. Pulang saja —
        // JANGAN menunggu. Menunggu di sini persis mengulang pileup yang kita hindari.
        if (!self::acquire_lock()) {
            return;
        }

        try {
            self::install();
        } finally {
            self::release_lock();
        }
    }

    /**
     * Pasang/selaraskan seluruh skema, lalu cap versinya. Idempoten.
     *
     * Dipanggil dua tempat: activator (instalasi baru — sekali, tanpa traffic) dan
     * maybe_upgrade() (instalasi lama yang belum pernah dicap).
     *
     * ⚠ Cap versi ditulis PALING AKHIR. Kalau ada yang gagal di tengah jalan, versi tidak
     * tercap dan kunci kedaluwarsa sendiri lewat LOCK_TTL, sehingga request berikutnya
     * mencoba lagi alih-alih diam-diam menganggap skema sudah beres.
     */
    public static function install(): void {
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $logs = self::table('logs');

        // Dicatat SEBELUM dbDelta: setelah dbDelta jalan, kolomnya pasti ada dan kita
        // kehilangan informasi apakah barusan ditambahkan atau memang sudah lama ada.
        // Backfill hanya boleh jalan pada kasus pertama.
        $logs_existed     = self::table_exists($logs);
        $logs_had_tampil  = $logs_existed && self::column_exists($logs, 'tampil_lp');

        self::create_tables();
        self::repair_logs_defaults();

        if ($logs_existed && !$logs_had_tampil) {
            self::backfill_tampil_lp();
        }

        self::migrate_legacy_tables();

        update_option(self::VERSION_OPTION, self::VERSION, true);
    }

    // ---------------------------------------------------------------------
    // Definisi tabel
    // ---------------------------------------------------------------------

    /**
     * ⚠ dbDelta menambahkan kolom dan indeks yang hilang, dan menyelaraskan DEFAULT lewat
     * `ALTER TABLE … ALTER COLUMN … SET DEFAULT` (metadata-only, tidak menyalin tabel).
     * Yang TIDAK bisa dilakukannya cuma dua: mengisi data (lihat backfill_tampil_lp) dan
     * menghapus kolom/indeks usang. Selain itu, cukup ubah CREATE TABLE di bawah lalu
     * naikkan VERSION.
     */
    private static function create_tables(): void {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        $logs = self::table('logs');
        dbDelta("CREATE TABLE {$logs} (
            id int NOT NULL AUTO_INCREMENT,
            slug varchar(225) DEFAULT NULL,
            date_time datetime NOT NULL,
            status varchar(500) NOT NULL,
            ip_address varchar(225) NOT NULL,
            country_code varchar(255) NOT NULL,
            isp varchar(250) NOT NULL,
            asn varchar(225) NOT NULL,
            os_name varchar(500) NOT NULL,
            device varchar(500) NOT NULL,
            brand varchar(500) NOT NULL,
            model varchar(500) NOT NULL,
            browser_name varchar(500) NOT NULL,
            request_uri text,
            destination longtext NOT NULL,
            referrer varchar(500) NOT NULL,
            user_agent longtext NOT NULL,
            is_blacklist tinyint(1) NOT NULL DEFAULT '0',
            show_ads int NOT NULL DEFAULT '0',
            visit_duration int NOT NULL DEFAULT '0',
            tampil_lp tinyint(1) NOT NULL DEFAULT '0',
            ad_clicks int NOT NULL DEFAULT '0',
            PRIMARY KEY  (id),
            KEY idx_ip (ip_address),
            KEY idx_date (date_time),
            KEY idx_status (status(50)),
            KEY idx_tampil_lp (tampil_lp),
            KEY idx_bhv (ip_address, slug, date_time)
        ) {$charset_collate};");

        $ads = self::table('ads_settings');
        dbDelta("CREATE TABLE {$ads} (
            id int NOT NULL AUTO_INCREMENT,
            id_publisher varchar(255) DEFAULT NULL,
            opacity int DEFAULT '100',
            jumlah_iklan int DEFAULT '5',
            mode_tampilan varchar(50) DEFAULT 'Berurutan',
            posisi varchar(50) DEFAULT 'Fixed',
            margin_top int DEFAULT '5',
            margin_bottom int DEFAULT '5',
            kode_iklan_1 longtext,
            kode_iklan_2 longtext,
            kode_iklan_3 longtext,
            kode_iklan_4 longtext,
            kode_iklan_5 longtext,
            refresh_blank int DEFAULT '0',
            sembunyikan_vinyet tinyint(1) DEFAULT '0',
            sembunyikan_anchor tinyint(1) DEFAULT '0',
            sembunyikan_elemen_blank tinyint(1) DEFAULT '0',
            tampilkan_close_ads tinyint(1) DEFAULT '0',
            auto_scroll tinyint(1) DEFAULT '0',
            jenis_pengalihan varchar(50) DEFAULT '302 Temporary - PHP',
            akses_lokasi_mode varchar(50) DEFAULT 'off',
            akses_lokasi_countries text,
            blokir_ip_address text,
            akses_asn_mode varchar(50) DEFAULT 'off',
            akses_asn_list text,
            detektor_perangkat varchar(50) DEFAULT 'yes',
            simpan_log varchar(50) DEFAULT 'Aktifkan',
            simpan_durasi varchar(50) DEFAULT 'Ya',
            interval_durasi int DEFAULT '5',
            cmp_code longtext,
            PRIMARY KEY  (id)
        ) {$charset_collate};");

        $ctr = self::table('ctr_snapshots');
        dbDelta("CREATE TABLE {$ctr} (
            identity_hash char(64) NOT NULL,
            subdomain varchar(253) NOT NULL,
            slug varchar(200) NOT NULL,
            ctr_percent double NOT NULL DEFAULT 0,
            impressions bigint unsigned NOT NULL DEFAULT 0,
            clicks bigint unsigned NOT NULL DEFAULT 0,
            ctr_status varchar(24) NOT NULL DEFAULT 'safe',
            synced_at varchar(64) NOT NULL DEFAULT '',
            cached_until varchar(64) NOT NULL DEFAULT '',
            fetched_at bigint unsigned NOT NULL DEFAULT 0,
            PRIMARY KEY  (identity_hash)
        ) {$charset_collate};");

        $landings = self::table('landings');
        dbDelta("CREATE TABLE {$landings} (
            id int NOT NULL AUTO_INCREMENT,
            slug varchar(250) NOT NULL,
            status int NOT NULL DEFAULT '1',
            title varchar(255) NOT NULL,
            title_option varchar(10) NOT NULL,
            description longtext NOT NULL,
            inject_keywords longtext NOT NULL,
            description_option varchar(10) NOT NULL,
            template_file varchar(255) NOT NULL,
            template_name varchar(225) NOT NULL,
            random_template_method varchar(255) NOT NULL DEFAULT 'random',
            random_template_file longtext NOT NULL,
            random_template_file_afs longtext NOT NULL,
            post_urls longtext NOT NULL,
            redirect_post_option varchar(24) NOT NULL,
            timer_auto_refresh varchar(50) NOT NULL DEFAULT '0-0',
            auto_refresh_option varchar(100) NOT NULL,
            ctr_threshold_high double NOT NULL DEFAULT 9.0,
            ctr_threshold_low double NOT NULL DEFAULT 5.0,
            protect_elementor varchar(255) NOT NULL DEFAULT 'off',
            referrer_option varchar(100) NOT NULL,
            device_view varchar(100) NOT NULL,
            videos_floating_option varchar(100) NOT NULL,
            timer_auto_pause_video varchar(50) NOT NULL DEFAULT '0-0',
            video_urls longtext NOT NULL,
            universal_image_urls longtext NOT NULL,
            landing_image_urls longtext,
            number_images_displayed int NOT NULL DEFAULT '10',
            custom_html longtext NOT NULL,
            parameter_key varchar(225) DEFAULT NULL,
            parameter_value varchar(250) DEFAULT NULL,
            cloaking_url longtext,
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            update_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            custom_template_builder varchar(250) DEFAULT '[]',
            max_refresh int NOT NULL DEFAULT '3',
            is_skeleton_preserved TINYINT(1) NOT NULL DEFAULT 0,
            PRIMARY KEY  (id)
        ) {$charset_collate};");

        $builder = self::table('template_builder');
        dbDelta("CREATE TABLE {$builder} (
            id int NOT NULL AUTO_INCREMENT,
            name varchar(500) NOT NULL,
            icon_url varchar(500) DEFAULT NULL,
            status varchar(25) DEFAULT 'draft',
            bootstrap_version varchar(5) NOT NULL,
            html longtext,
            floating_video varchar(25) DEFAULT 'no',
            jquery varchar(25) DEFAULT 'no',
            font_awesome varchar(25) DEFAULT 'no',
            custom_css longtext,
            custom_js longtext,
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            update_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY  (id)
        ) {$charset_collate};");

        // Behaviour: state per IP+slug. Long-lived + per-IP wajib di MySQL, bukan transient
        // — lihat catatan di CLAUDE.md soal Redis membengkak.
        $behaviour = self::table('behaviour');
        dbDelta("CREATE TABLE {$behaviour} (
            id bigint NOT NULL AUTO_INCREMENT,
            bhv_key char(32) NOT NULL,
            ip_address varchar(64) DEFAULT NULL,
            slug varchar(225) DEFAULT NULL,
            delay_count int NOT NULL DEFAULT '0',
            banned tinyint(1) NOT NULL DEFAULT '0',
            expires_at int NOT NULL DEFAULT '0',
            updated_at datetime DEFAULT NULL,
            PRIMARY KEY  (id),
            UNIQUE KEY uq_key (bhv_key),
            KEY idx_expires (expires_at)
        ) {$charset_collate};");

        // ⚠ Tanpa prefix TIGERROI_DB_PREFIX — nama historis tabel ini memang
        // `{prefix}tigerroi_blacklist`, bukan `{prefix}tgrroi_blacklist`.
        $blacklist = $wpdb->prefix . 'tigerroi_blacklist';
        dbDelta("CREATE TABLE {$blacklist} (
            id int NOT NULL AUTO_INCREMENT,
            ip_address varchar(45) NOT NULL,
            reason varchar(255) DEFAULT NULL,
            status varchar(20) DEFAULT 'active',
            date_added datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            UNIQUE KEY unique_ip (ip_address)
        ) {$charset_collate};");

        // Tabel job Auto Post memiliki definisinya sendiri di job-store.php karena file itu
        // juga dipakai endpoint standalone di api/autoPost/ yang tidak memuat kelas ini.
        require_once TIGERROI_PLUGIN_DIR . 'api/autoPost/includes/job-store.php';
        TigerROI_AutoPost_Jobs::ensure_table();
    }

    // ---------------------------------------------------------------------
    // Perbaikan untuk instalasi lama
    // ---------------------------------------------------------------------

    /**
     * Kembalikan DEFAULT `visit_duration` ke 0 pada instalasi yang masih menyimpan 5.
     * (Pengunjung yang di-redirect tidak pernah memperbarui durasi lewat JS, jadi DEFAULT 5
     * membuat mereka tampak menetap 5 detik.)
     *
     * ⛔ VERSI LAMA MENJALANKAN INI TANPA SYARAT, dan itu bentuk yang salah dua kali:
     *
     *     ALTER TABLE `…logs` MODIFY COLUMN `visit_duration` int NOT NULL DEFAULT '0'
     *
     *   1. Tanpa syarat — dijalankan ulang tiap kali guard transient-nya kedaluwarsa,
     *      meski DEFAULT-nya sudah 0 sejak lama.
     *   2. `MODIFY COLUMN` menyatakan ulang SELURUH definisi kolom, sehingga MySQL/MariaDB
     *      memperlakukannya sebagai perubahan kolom dan membangun ulang tabel (COPY/INPLACE)
     *      — pada tabel `logs` yang permanen dan besar, itu operasi menit sampai jam yang
     *      memegang metadata lock dan memblokir setiap INSERT log.
     *
     * Bentuk di bawah memperbaiki keduanya: dibaca dulu dari information_schema sehingga
     * tabel yang sudah benar tidak disentuh sama sekali, dan `ALTER COLUMN … SET DEFAULT`
     * hanya menyentuh metadata tabel — tidak ada baris yang disalin, berapa pun besarnya.
     */
    private static function repair_logs_defaults(): void {
        global $wpdb;

        $table = self::table('logs');

        $default = $wpdb->get_var($wpdb->prepare(
            "SELECT COLUMN_DEFAULT FROM information_schema.COLUMNS
              WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = %s
                AND COLUMN_NAME = 'visit_duration'",
            $table
        ));

        // NULL = kolomnya belum ada (dbDelta baru saja membuatnya dengan DEFAULT 0) atau
        // memang tanpa default. Dua-duanya tidak perlu disentuh.
        if ($default === null || (int) $default === 0) {
            return;
        }

        $wpdb->query("ALTER TABLE `{$table}` ALTER COLUMN `visit_duration` SET DEFAULT 0");
    }

    /**
     * Isi `tampil_lp` untuk baris yang ditulis sebelum kolomnya ada.
     *
     * ⚠ DIPOTONG PER BATCH DENGAN SENGAJA. Satu `UPDATE` atas seluruh tabel `logs` menahan
     * row lock sepanjang transaksi; pada tabel berjuta baris itu memblokir INSERT log dari
     * pengunjung persis seperti ALTER yang kita hindari di atas. Per 50.000 baris, tiap
     * batch commit sendiri dan melepaskan locknya.
     *
     * ⚠ Hanya dipanggil saat kolomnya BARU ditambahkan (lihat install()), jadi pada armada
     * yang sudah lama berjalan ini tidak pernah jalan sama sekali.
     */
    private static function backfill_tampil_lp(): void {
        global $wpdb;

        $table = self::table('logs');

        $batch = 50000;

        // Batas iterasi adalah rem darurat, bukan target: 200 × 50.000 = 10 juta baris.
        // Sisanya (kalau ada) terisi saat VERSION dinaikkan berikutnya.
        for ($i = 0; $i < 200; $i++) {
            $wpdb->query(
                "UPDATE `{$table}`
                    SET tampil_lp = 1
                  WHERE tampil_lp = 0
                    AND status IN ('valid', 'is_test_mode')
                  LIMIT {$batch}"
            );

            // Batch yang tidak penuh berarti baris yang cocok sudah habis — berhenti di sini
            // alih-alih membayar satu UPDATE lagi hanya untuk mendapat nol.
            if ((int) $wpdb->rows_affected < $batch) {
                return;
            }
        }
    }

    /**
     * Salin data dari tabel era `ntbk_` bila ada dan tabel `tgrroi_` masih kosong.
     * Tidak berlaku untuk `logs` — riwayat traffic lama tidak ikut dipindahkan.
     */
    private static function migrate_legacy_tables(): void {
        global $wpdb;

        foreach (['ads_settings', 'landings', 'template_builder'] as $suffix) {
            $new = self::table($suffix);
            $old = $wpdb->prefix . 'ntbk_' . $suffix;

            if (!self::table_exists($old)) {
                continue;
            }

            if ((int) $wpdb->get_var("SELECT COUNT(*) FROM `{$new}`") !== 0) {
                continue;
            }

            $wpdb->query("INSERT INTO `{$new}` SELECT * FROM `{$old}`");
        }
    }

    // ---------------------------------------------------------------------
    // Kunci antar-request
    // ---------------------------------------------------------------------

    /**
     * Ambil kunci migrasi. TRUE berarti request ini yang berhak memigrasi.
     *
     * ⛔ HARUS SQL LANGSUNG, BUKAN add_option()/set_transient(). add_option() membaca dulu
     * lewat get_option() sebelum menulis, jadi ada celah antara "cek" dan "tulis" yang
     * dilewati banyak request sekaligus — dan dengan object cache celah itu justru melebar.
     * `option_name` punya indeks UNIQUE, sehingga INSERT IGNORE di bawah diputuskan oleh
     * database: tepat satu request memperoleh rows_affected 1, sisanya 0. Itulah properti
     * yang tidak dimiliki guard lama, dan ketiadaannyalah yang membuat ratusan request
     * mengantre ALTER TABLE yang sama.
     */
    private static function acquire_lock(): bool {
        global $wpdb;

        $now = time();

        $wpdb->query($wpdb->prepare(
            "INSERT IGNORE INTO `{$wpdb->options}` (option_name, option_value, autoload)
             VALUES (%s, %s, 'no')",
            self::LOCK_OPTION,
            (string) $now
        ));

        if ((int) $wpdb->rows_affected === 1) {
            return true;
        }

        // Kunci sudah dipegang. Ambil alih HANYA jika pemegangnya sudah mati — WHERE-nya
        // memeriksa ulang timestamp di dalam UPDATE yang sama, jadi dari sekian penunggu
        // tetap hanya satu yang mendapat rows_affected 1.
        $wpdb->query($wpdb->prepare(
            "UPDATE `{$wpdb->options}`
                SET option_value = %s
              WHERE option_name = %s
                AND CAST(option_value AS UNSIGNED) < %d",
            (string) $now,
            self::LOCK_OPTION,
            $now - self::LOCK_TTL
        ));

        return (int) $wpdb->rows_affected === 1;
    }

    private static function release_lock(): void {
        global $wpdb;

        $wpdb->delete($wpdb->options, ['option_name' => self::LOCK_OPTION], ['%s']);

        // Baris di atas ditulis lewat SQL langsung, jadi lapisan cache option tidak tahu
        // apa-apa tentangnya. Dibuang manual agar get_option() mana pun tidak membaca sisa.
        wp_cache_delete(self::LOCK_OPTION, 'options');
    }

    // ---------------------------------------------------------------------
    // Utilitas
    // ---------------------------------------------------------------------

    private static function table(string $suffix): string {
        global $wpdb;
        return $wpdb->prefix . TIGERROI_DB_PREFIX . $suffix;
    }

    private static function table_exists(string $table): bool {
        global $wpdb;

        return (bool) $wpdb->get_var($wpdb->prepare(
            "SELECT 1 FROM information_schema.TABLES
              WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = %s",
            $table
        ));
    }

    private static function column_exists(string $table, string $column): bool {
        global $wpdb;

        return (bool) $wpdb->get_var($wpdb->prepare(
            "SELECT 1 FROM information_schema.COLUMNS
              WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = %s
                AND COLUMN_NAME = %s",
            $table,
            $column
        ));
    }
}