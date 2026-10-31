<?php
// =========================================================================
// FILE: tigerroi/includes/class-tigerroi-activator.php
// =========================================================================

/**
 * Dijalankan selama aktivasi plugin
 *
 * @package    Ntbksense
 * @subpackage Ntbksense/includes
 * @author     Nama Anda <email@example.com>
 */
class TigerROI_Activator {

    /**
     * Pasang skema penuh + data default. Dijalankan selama aktivasi plugin.
     *
     * @since    1.0.0
     *
     * ⛔ SKEMANYA TIDAK DITULIS DI SINI LAGI. Dulu file ini memuat salinan CREATE TABLE-nya
     * sendiri, terpisah dari migrasi runtime di TigerROI_Main — dan salinan itu berhenti
     * diperbarui. Instalasi BARU karena itu mendapat tabel `logs` tanpa `tampil_lp`,
     * `ad_clicks`, `idx_tampil_lp`, dan `idx_bhv`, tanpa tabel `behaviour`, dan tanpa tabel
     * job Auto Post; kekurangannya baru ditambal belakangan oleh migrasi runtime — migrasi
     * yang justru menjadi sumber metadata-lock pileup yang menggantung php-fpm.
     *
     * TigerROI_Schema kini satu-satunya tempat skema didefinisikan, dan install() mencap
     * versinya. Konsekuensinya persis yang kita mau: instalasi baru selesai skemanya di
     * sini, lalu gerbang `init` melihat versi sudah mutakhir dan TIDAK PERNAH memigrasi
     * apa pun di jalur traffic.
     */
    public static function activate() {
        global $wpdb;

        $table_prefix = $wpdb->prefix;

        require_once TIGERROI_PLUGIN_DIR . 'includes/core/class-tigerroi-schema.php';
        TigerROI_Schema::install();

        // Insert Ads Settings Default
        $ip_addresses = trim("173.252.83.6
136.38.8.199
64.31.16.85
64.31.16.85");

        $asn_accesses = trim("AS16509
AS14618
AS8987
AS7224
AS15169
AS396982
AS19527
AS8075
AS8068
AS12076
AS6939
AS14061
AS16276
AS35540
AS20473
AS12876
AS29447
AS13335
AS24940
AS8560
AS51167
AS31898
AS46475
46475
46475
16591
32934");

        /* $coutries_access = wp_json_encode(['']) */

        $data_ads_settings = array(
            'akses_asn_list' => sanitize_textarea_field($asn_accesses),
            'akses_asn_mode' => 'kecualikan',
            'akses_lokasi_countries' => json_encode(["Cuba","Iran","North Korea","Syria","Ukraine"]),
            'akses_lokasi_mode' => 'kecualikan',
            'auto_scroll' => 0,
            'blokir_ip_address' => sanitize_textarea_field($ip_addresses),
            'detektor_perangkat' => 'yes',
            'id_publisher' => '',
            'interval_durasi' => 5,
            'jenis_pengalihan' => '302 Temporary - PHP',
            'jumlah_iklan' => 3,
            'kode_iklan_1' => '',
            'kode_iklan_2' => '',
            'kode_iklan_3' => '',
            'kode_iklan_4' => '',
            'kode_iklan_5' => '',
            'margin_bottom' => 5,
            'margin_top' => 5,
            'mode_tampilan' => 'Berurutan',
            'opacity' => 0,
            'posisi' => 'Fixed',
            'refresh_blank' => 0,
            'sembunyikan_anchor' => 0,
            'sembunyikan_elemen_blank' => 0,
            'sembunyikan_vinyet' => 0,
            'simpan_durasi' => 'Ya',
            'simpan_log' => 'Aktifkan',
            'tampilkan_close_ads' => 0,
        );
        $wpdb->insert($table_prefix. TIGERROI_DB_PREFIX . 'ads_settings', $data_ads_settings);

        // Menambahkan opsi versi plugin ke database.
        add_option('tigerroi_version', TIGERROI_VERSION);

        $option_name = 'tigerroi_settings';

        // Delete the existing option if it exists
        if (get_option($option_name) !== false) {
            delete_option($option_name);
        }

        // Add default settings for the plugin
        $default_webhook = defined('TIGERROI_DEFAULT_WEBHOOK') ? TIGERROI_DEFAULT_WEBHOOK : '';
        $default_settings = array(
            'license_key' => '',
            'license_status' => 'inactive',
            'license_data' => [],
            'webhook_secret' => null,
            'alert_webhook_url' => $default_webhook,
            'alert_enabled' => !empty($default_webhook),
            'autopost_enabled' => 0,
            'autopost_interval' => 'daily',
            'autopost_post_type'=> 'post',
            'hapus_tag_meta' => '1',
            'hapus_script_emoji' => '1',
            'hapus_versi_query' => '1',
            'nonaktifkan_komentar' => '1',
            'judul_situs_otomatis' => '0',
            'pengalihan_404' => '1',
        );
        add_option($option_name, $default_settings);

        // Membersihkan aturan rewrite.
        // Ini penting jika Anda mendaftarkan Custom Post Types atau taksonomi.
        flush_rewrite_rules();
    }
}
?>
