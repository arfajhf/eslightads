<?php

/**
 * =========================================================================
 * FILE: api/deployment/includes/deployment-tools.php
 * FUNGSI: Mesin bersama "Setting Sub" (Deployment Tools) — dipakai oleh DUA
 * pemanggil dengan otentikasi berbeda, tapi logika yang sama persis:
 *
 *   1. admin/views/Settings/tigerroi-sub-setting.php  (panel admin: cookie + nonce)
 *   2. TigerROI_API::handle_manage_deployment_post()
 *      -> POST /wp-json/tigerroi/v1/manage/deployment  (manager: X-TigerROI-Key)
 *
 * ⛔ SATU-SATUNYA definisi logika deployment. Sebelumnya semua fungsi ini
 * hidup di dalam view, sehingga hanya bisa dijalankan oleh manusia yang
 * membuka wp-admin. Jangan menyalinnya kembali ke view — tambahkan di sini.
 *
 * ⚠ KONTEKS REST ≠ KONTEKS ADMIN. wp-admin memuat sendiri plugin.php,
 * file.php, misc.php, dan class-wp-upgrader.php; REST tidak. Semua runner di
 * bawah memanggil tigerroi_deploy_bootstrap_admin() lebih dulu — tanpa itu
 * delete_plugins()/Plugin_Upgrader fatal error saat dipanggil lewat API.
 * =========================================================================
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('tigerroi_deploy_tasks')) {
    /**
     * Task yang dijalankan "All In One", dalam urutan wajibnya.
     *
     * Urutan bukan kosmetik: plugin di-reset SEBELUM tema dipasang, karena
     * reset plugin menghapus semua plugin lain dan memasang drop-in cache.
     *
     * @return string[]
     */
    function tigerroi_deploy_tasks() {
        return ['trash', 'permalink', 'plugins', 'theme'];
    }
}

if (!function_exists('tigerroi_deploy_supported_tasks')) {
    /**
     * Seluruh task yang bisa diminta, termasuk yang di luar "All In One".
     *
     * `dropin` sengaja TIDAK ikut dalam tigerroi_deploy_tasks(): ia adalah
     * perbaikan bertarget (pasang ulang object-cache.php tanpa menyentuh
     * plugin lain), bukan bagian dari setup penuh — di setup penuh drop-in
     * sudah dipasang oleh task `plugins`.
     *
     * ⛔ `menus` juga TIDAK ikut "All In One", dan alasannya beda: isinya
     * bergantung pada konten yang BELUM ADA saat setup berjalan. Footer
     * diambil dari seluruh Page publish — dan pada host baru Page-nya baru
     * lahir dari POST /manage/legal-pages, yang jalan SESUDAH deployment.
     * Header diambil dari kategori yang punya post — dan task `trash` baru
     * saja mengosongkan semuanya. Dijalankan di dalam "all", task ini akan
     * sukses dengan footer berisi Home saja.
     *
     * Urutannya tetap paling belakang di daftar ini supaya
     * tigerroi_deploy_normalize_tasks() menjalankannya setelah `theme`:
     * lokasi menu milik tema, jadi menu tidak boleh dipasang sebelum
     * temanya aktif.
     *
     * @return string[]
     */
    function tigerroi_deploy_supported_tasks() {
        return array_merge(tigerroi_deploy_tasks(), ['dropin', 'menus']);
    }
}

if (!function_exists('tigerroi_deploy_normalize_tasks')) {
    /**
     * Saring daftar task dari pemanggil menjadi nama kanonik, terurut.
     *
     * Menerima array (["trash","theme"]), string tunggal ("theme"), string
     * dipisah koma ("trash,theme"), atau "all" untuk seluruh task All In One.
     * Nilai kosong/null juga berarti "all" — tapi keputusan apakah kosong
     * boleh diartikan begitu ada di pemanggil, bukan di sini.
     *
     * Hasil selalu mengikuti urutan tigerroi_deploy_supported_tasks(), apa
     * pun urutan yang dikirim: `plugins` sesudah `theme` akan menimpa tema
     * yang baru saja dipasang karena reset plugin memicu flush cache.
     *
     * @param mixed $raw Nilai `tasks` dari request.
     * @return string[] Task kanonik tanpa duplikat. Kosong jika tidak ada yang cocok.
     */
    function tigerroi_deploy_normalize_tasks($raw) {
        if ($raw === null || $raw === '' || $raw === []) {
            return tigerroi_deploy_tasks();
        }

        if (is_string($raw)) {
            $raw = explode(',', $raw);
        }
        if (!is_array($raw)) {
            return [];
        }

        $wanted = [];
        foreach ($raw as $item) {
            if (!is_string($item) && !is_numeric($item)) {
                continue;
            }
            $key = strtolower(trim((string) $item));
            if ($key === 'all') {
                return tigerroi_deploy_tasks();
            }
            $wanted[$key] = true;
        }

        $out = [];
        foreach (tigerroi_deploy_supported_tasks() as $task) {
            if (isset($wanted[$task])) {
                $out[] = $task;
            }
        }
        return $out;
    }
}

if (!function_exists('tigerroi_deploy_bootstrap_admin')) {
    /**
     * Muat file wp-admin yang dibutuhkan runner di konteks apa pun.
     *
     * Dipanggil berkali-kali aman — semuanya require_once. Di wp-admin ini
     * no-op; di REST inilah yang membuat delete_plugins(), plugins_api(),
     * Plugin_Upgrader, Theme_Upgrader, dan WP_Filesystem tersedia.
     */
    function tigerroi_deploy_bootstrap_admin() {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/misc.php';
        require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
        require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
        if (!class_exists('WP_Ajax_Upgrader_Skin')) {
            require_once ABSPATH . 'wp-admin/includes/class-wp-ajax-upgrader-skin.php';
        }
    }
}

// =========================================================================
// STATUS
// =========================================================================

if (!function_exists('tigerroi_deploy_status_trash')) {
    /**
     * @return array{ok:bool,info:string,count:int}
     */
    function tigerroi_deploy_status_trash() {
        $ids = get_posts([
            'post_type'   => ['post', 'page'],
            'numberposts' => -1,
            'post_status' => 'any',
            'fields'      => 'ids',
        ]);
        $count = count($ids);

        return [
            'ok'    => $count === 0,
            'count' => $count,
            'info'  => $count > 0 ? "$count item belum di-trash" : 'Tidak ada konten aktif',
        ];
    }
}

if (!function_exists('tigerroi_deploy_status_permalink')) {
    /**
     * @return array{ok:bool,info:string,structure:string}
     */
    function tigerroi_deploy_status_permalink() {
        $structure = (string) get_option('permalink_structure');

        return [
            'ok'        => $structure === '/%postname%/',
            'structure' => $structure,
            'info'      => 'Saat ini: ' . ($structure ?: '(plain/default)'),
        ];
    }
}

if (!function_exists('tigerroi_deploy_w3tc_dropin_paths')) {
    /**
     * Path drop-in W3TC, dengan fallback kalau konstanta W3TC belum didefinisikan
     * (status ini bisa dibaca sebelum w3-total-cache-api.php pernah di-include).
     *
     * @param string $which 'objectcache' atau 'dbcache'.
     * @return array{src:string,dst:string}
     */
    function tigerroi_deploy_w3tc_dropin_paths($which = 'objectcache') {
        $file      = $which === 'dbcache' ? 'db.php' : 'object-cache.php';
        $src_const = $which === 'dbcache' ? 'W3TC_INSTALL_FILE_DB' : 'W3TC_INSTALL_FILE_OBJECT_CACHE';
        $dst_const = $which === 'dbcache' ? 'W3TC_ADDIN_FILE_DB'   : 'W3TC_ADDIN_FILE_OBJECT_CACHE';

        return [
            'src' => defined($src_const) ? constant($src_const) : WP_PLUGIN_DIR . '/w3-total-cache/wp-content/' . $file,
            'dst' => defined($dst_const) ? constant($dst_const) : WP_CONTENT_DIR . '/' . $file,
        ];
    }
}

if (!function_exists('tigerroi_deploy_w3tc_dropin_installed')) {
    /**
     * Apakah drop-in W3TC benar-benar terpasang di wp-content/.
     *
     * ⛔ Ini yang menentukan cache hidup, BUKAN `objectcache.enabled` di config W3TC.
     * `wp_using_ext_object_cache()` hanya true kalau wp-content/object-cache.php ada saat
     * wp_start_object_cache() jalan di wp-settings.php — jauh sebelum plugin manapun dimuat.
     * Config W3TC yang menyala tanpa drop-in = tidak ada cache sama sekali, tanpa gejala apapun.
     */
    function tigerroi_deploy_w3tc_dropin_installed($which = 'objectcache') {
        $paths = tigerroi_deploy_w3tc_dropin_paths($which);
        if (!file_exists($paths['dst'])) {
            return false;
        }
        $data = (string) @file_get_contents($paths['dst']);
        return strpos($data, 'W3 Total Cache') !== false || strpos($data, 'w3_instance') !== false;
    }
}

if (!function_exists('tigerroi_deploy_status_plugins')) {
    /**
     * @return array{ok:bool,info:string,dropin:bool,w3tc:bool,eztoc:bool,redis:bool}
     */
    function tigerroi_deploy_status_plugins() {
        if (!function_exists('is_plugin_active')) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }
        $w3tc             = is_plugin_active('w3-total-cache/w3-total-cache.php');
        $eztoc            = is_plugin_active('easy-table-of-contents/easy-table-of-contents.php');
        $redis_configured = false;

        if ($w3tc && class_exists('\W3TC\Dispatcher')) {
            try {
                $cfg = \W3TC\Dispatcher::config();
                $redis_configured = $cfg->get_boolean('dbcache.enabled') && $cfg->get_string('dbcache.engine') === 'redis';
            } catch (Exception $e) {}
        }

        $dropin = $w3tc && tigerroi_deploy_w3tc_dropin_installed('objectcache');

        $issues = array_filter([
            !$w3tc  ? 'W3TC belum aktif'   : '',
            !$eztoc ? 'EzTable belum aktif' : '',
            ($w3tc && !$redis_configured) ? 'Redis W3TC belum dikonfigurasi' : '',
            ($w3tc && !$dropin) ? 'Drop-in object-cache.php belum terpasang' : '',
        ]);

        $ok = $w3tc && $eztoc && $redis_configured && $dropin;

        return [
            'ok'     => $ok,
            'dropin' => $dropin,
            'w3tc'   => $w3tc,
            'eztoc'  => $eztoc,
            'redis'  => $redis_configured,
            'info'   => $ok ? 'W3TC + EzTable aktif, Redis OK, drop-in terpasang' : implode('; ', $issues),
        ];
    }
}

if (!function_exists('tigerroi_deploy_status_theme')) {
    /**
     * @return array{ok:bool,info:string,stylesheet:string,name:string}
     */
    function tigerroi_deploy_status_theme() {
        $theme = wp_get_theme();
        $slug  = $theme->get_stylesheet();

        return [
            'ok'         => $slug === 'jannah',
            'stylesheet' => $slug,
            'name'       => (string) $theme->get('Name'),
            'info'       => 'Tema aktif: ' . $theme->get('Name'),
        ];
    }
}

if (!function_exists('tigerroi_deploy_status')) {
    /**
     * Status keempat task sekaligus, plus ringkasan pending/done.
     *
     * Dipakai manager untuk memutuskan situs mana yang masih perlu di-setup
     * tanpa harus menjalankan operasi destruktifnya lebih dulu.
     *
     * @return array
     */
    function tigerroi_deploy_status() {
        $tasks = [
            'trash'     => tigerroi_deploy_status_trash(),
            'permalink' => tigerroi_deploy_status_permalink(),
            'plugins'   => tigerroi_deploy_status_plugins(),
            'theme'     => tigerroi_deploy_status_theme(),
        ];

        $done    = 0;
        $pending = [];
        foreach ($tasks as $key => $state) {
            if (!empty($state['ok'])) {
                $done++;
            } else {
                $pending[] = $key;
            }
        }

        return [
            'tasks'         => $tasks,
            'done'          => $done,
            'pending'       => $pending,
            'total'         => count($tasks),
            'complete'      => empty($pending),
            'object_cache'  => wp_using_ext_object_cache(),
            'supported'     => tigerroi_deploy_supported_tasks(),
            // ⛔ Di LUAR `tasks`, bukan kelalaian. `done`/`total`/`complete` di
            // atas adalah hitungan "All In One", dan panel admin merendernya
            // sebagai empat kartu dengan chip "4/4". Menaruh `menus` di dalam
            // `tasks` akan membuat panel melaporkan satu task pending selamanya
            // — di sana memang tidak ada tombolnya. Sama seperti `dropin`:
            // didukung, tapi bukan bagian dari hitungan setup penuh.
            'menus'         => tigerroi_deploy_status_menus(),
        ];
    }
}

// =========================================================================
// NAV MENU (task `menus`)
//
// Merakit dua menu WordPress dari konten yang ada di situs:
//
//   header → Home + N kategori dengan post terbanyak
//   footer → Home + SELURUH Page publish (About Us, Contact, T&C, …)
//
// Keduanya diturunkan dari isi situs, tidak ada daftar yang perlu dikirim
// pemanggil. Konsekuensinya: task ini hanya sebaik konten yang sudah ada saat
// ia dijalankan — lihat catatan di tigerroi_deploy_supported_tasks().
// =========================================================================

if (!function_exists('tigerroi_deploy_menu_names')) {
    /**
     * Nama menu yang dikelola task ini.
     *
     * Nama inilah identitasnya — sinkronisasi mencari menu by nama, bukan by
     * lokasi tema. Menggantinya di situs yang sudah di-setup akan membuat task
     * ini membuat menu BARU dan meninggalkan yang lama menggantung.
     *
     * @return array{header:string,footer:string}
     */
    function tigerroi_deploy_menu_names() {
        return [
            'header' => 'Main Nav',
            'footer' => 'Footer',
        ];
    }
}

if (!function_exists('tigerroi_deploy_menu_category_limit')) {
    /**
     * Banyak kategori yang masuk menu header.
     *
     * @return int
     */
    function tigerroi_deploy_menu_category_limit() {
        return 5;
    }
}

if (!function_exists('tigerroi_deploy_menu_jannah_locations')) {
    /**
     * Slug lokasi menu Jannah — tema yang dipasang task `theme`.
     *
     * Dipakai sebagai fallback saat lokasi tema aktif tidak bisa dibaca; lihat
     * tigerroi_deploy_menu_resolve_locations().
     *
     * @return array{header:string,footer:string}
     */
    function tigerroi_deploy_menu_jannah_locations() {
        return [
            'header' => 'main-menu',
            'footer' => 'footer-menu',
        ];
    }
}

if (!function_exists('tigerroi_deploy_menu_resolve_locations')) {
    /**
     * Tentukan slug lokasi tema untuk peran header dan footer.
     *
     * Dibaca dari get_registered_nav_menus() — BUKAN hardcode Jannah — supaya
     * situs yang temanya lain tidak diam-diam gagal. Kandidat eksplisit dicoba
     * dulu, lalu heuristik nama, dengan 'mobile'/'social' dibuang: di Jannah
     * `mobile-menu` ikut terdaftar dan urutan pendaftarannya tidak dijamin.
     *
     * ⚠ SATU KASUS TIDAK BISA DIBACA: bila task `theme` baru menukar tema di
     * request yang SAMA, functions.php tema baru belum pernah dimuat, jadi
     * get_registered_nav_menus() masih berisi lokasi tema LAMA. Di situ hasil
     * pembacaan pasti salah, jadi kita pakai slug Jannah dan mengatakannya di
     * log. Penugasannya sendiri tetap sah — set_theme_mod() menulis ke
     * theme_mods_jannah karena switch_theme() sudah memperbarui option
     * `stylesheet` lebih dulu.
     *
     * @return array{header:string,footer:string,registered:string[],note:string}
     */
    function tigerroi_deploy_menu_resolve_locations() {
        $candidates = [
            'header' => ['main-menu', 'primary', 'primary-menu', 'menu-1', 'header-menu', 'top-menu'],
            'footer' => ['footer-menu', 'footer', 'footer-nav', 'menu-2'],
        ];

        $registered = function_exists('get_registered_nav_menus') ? (array) get_registered_nav_menus() : [];
        $slugs      = array_map('strval', array_keys($registered));
        $jannah     = tigerroi_deploy_menu_jannah_locations();

        if (!empty($GLOBALS['tigerroi_deploy_theme_switched'])) {
            return [
                'header'     => $jannah['header'],
                'footer'     => $jannah['footer'],
                'registered' => $slugs,
                'note'       => 'Tema baru ditukar di request ini, lokasi menu tema lama yang terbaca — memakai slug Jannah (' . $jannah['header'] . ', ' . $jannah['footer'] . '). Jalankan ulang task ini di request terpisah untuk memverifikasi.',
            ];
        }

        if (empty($slugs)) {
            return [
                'header'     => $jannah['header'],
                'footer'     => $jannah['footer'],
                'registered' => [],
                'note'       => 'Tema aktif tidak mendaftarkan lokasi menu apa pun — memakai slug Jannah (' . $jannah['header'] . ', ' . $jannah['footer'] . ').',
            ];
        }

        $pick = function ($role) use ($candidates, $slugs) {
            foreach ($candidates[$role] as $slug) {
                if (in_array($slug, $slugs, true)) {
                    return $slug;
                }
            }
            foreach ($slugs as $slug) {
                $is_footer = strpos($slug, 'footer') !== false;
                if ($role === 'footer' && $is_footer) {
                    return $slug;
                }
                if ($role === 'header' && !$is_footer
                    && strpos($slug, 'mobile') === false
                    && strpos($slug, 'social') === false) {
                    return $slug;
                }
            }
            return '';
        };

        return [
            'header'     => $pick('header'),
            'footer'     => $pick('footer'),
            'registered' => $slugs,
            'note'       => '',
        ];
    }
}

if (!function_exists('tigerroi_deploy_menu_top_categories')) {
    /**
     * N kategori dengan post terbanyak.
     *
     * Dua keputusan yang tidak kelihatan dari tanda tangannya:
     *
     *   1. Pengurutan dilakukan di PHP, bukan lewat `orderby => count`, supaya
     *      seri jumlah post diputus oleh nama — tanpa itu urutan menu bisa
     *      berbeda antar host yang isinya sama, dan sinkronisasi berikutnya
     *      menulis ulang posisi tanpa alasan.
     *   2. Kategori default (Uncategorized) didemosikan ke belakang. Ia
     *      menampung post yang lupa dikategorikan, jadi jumlahnya besar tanpa
     *      berarti apa pun bagi pembaca. Tetap ikut kalau kategori berisi post
     *      lainnya kurang dari N — lebih baik jadi pengisi daripada slot kosong.
     *
     * @param int|null $limit Default tigerroi_deploy_menu_category_limit().
     * @return WP_Term[]
     */
    function tigerroi_deploy_menu_top_categories($limit = null) {
        $limit = $limit === null ? tigerroi_deploy_menu_category_limit() : (int) $limit;
        if ($limit < 1) {
            return [];
        }

        $terms = get_terms([
            'taxonomy'   => 'category',
            'hide_empty' => true,
        ]);
        if (is_wp_error($terms) || empty($terms)) {
            return [];
        }

        $default = (int) get_option('default_category');

        usort($terms, function ($a, $b) use ($default) {
            $a_default = ((int) $a->term_id === $default) ? 1 : 0;
            $b_default = ((int) $b->term_id === $default) ? 1 : 0;
            if ($a_default !== $b_default) {
                return $a_default - $b_default;
            }
            if ((int) $a->count !== (int) $b->count) {
                return (int) $b->count - (int) $a->count;
            }
            return strcasecmp((string) $a->name, (string) $b->name);
        });

        return array_slice($terms, 0, $limit);
    }
}

if (!function_exists('tigerroi_deploy_menu_footer_pages')) {
    /**
     * Seluruh Page publish untuk menu footer.
     *
     * Front page dan halaman posts dikecualikan: item "Home" di menu sudah
     * menunjuk ke keduanya lewat home_url(), dan tanpa pengecualian ini footer
     * memuat dua tautan ke halaman yang sama.
     *
     * Landing page plugin TIDAK ikut — ia hidup di tabel tgrroi_landings dengan
     * rewrite sendiri, bukan sebagai post WordPress.
     *
     * @return WP_Post[]
     */
    function tigerroi_deploy_menu_footer_pages() {
        $exclude = array_values(array_filter([
            (int) get_option('page_on_front'),
            (int) get_option('page_for_posts'),
        ]));

        $pages = get_pages([
            'post_status' => 'publish',
            'sort_column' => 'menu_order,post_title',
            'sort_order'  => 'ASC',
            'exclude'     => $exclude,
        ]);

        return is_array($pages) ? $pages : [];
    }
}

if (!function_exists('tigerroi_deploy_menu_item_signature')) {
    /**
     * Identitas sebuah item menu, lepas dari judul dan posisinya.
     *
     * Inilah yang membuat task ini idempoten: item yang tanda tangannya sudah
     * ada di menu di-UPDATE, tidak ditambahkan lagi. Tanpa ini setiap
     * pemanggilan ulang menggandakan seluruh isi menu.
     *
     * @param array $item Deskriptor item (lihat tigerroi_deploy_run_menus()).
     * @return string
     */
    function tigerroi_deploy_menu_item_signature(array $item) {
        $type = (string) ($item['type'] ?? '');
        if ($type === 'custom') {
            return 'custom|' . untrailingslashit((string) ($item['url'] ?? ''));
        }
        return $type . '|' . (string) ($item['object'] ?? '') . '|' . (int) ($item['object_id'] ?? 0);
    }
}

if (!function_exists('tigerroi_deploy_menu_sync')) {
    /**
     * Buat menu bila belum ada, samakan isinya dengan $items, lalu pasang ke
     * lokasi tema.
     *
     * Sinkronisasi penuh, bukan penambahan: item yang tidak ada di $items
     * DIHAPUS, dan duplikat dengan tanda tangan sama ikut dibuang. Itu yang
     * membuat menu mengikuti konten saat kategori atau halaman berubah, dan
     * yang membuat retry aman.
     *
     * Setiap item ditulis dengan set argumen LENGKAP, termasuk
     * `menu-item-parent-id => 0`. wp_update_nav_menu_item() menimpa field yang
     * tidak dikirim dengan nilai kosong, jadi update parsial akan mereset
     * judul; dan parent eksplisit meratakan menu yang pernah disusun bersarang
     * oleh manusia — kalau tidak, anak dari item yang baru dihapus jadi yatim
     * dan hilang dari tampilan tanpa jejak.
     *
     * @param string $name     Nama menu (identitas — lihat tigerroi_deploy_menu_names()).
     * @param array  $items    Deskriptor item, urut. Kosong = menu dikosongkan.
     * @param string $location Slug lokasi tema. '' = tidak dipasang (dilaporkan GAGAL).
     * @return array Baris log.
     */
    function tigerroi_deploy_menu_sync($name, array $items, $location) {
        $log = [];

        $menu = wp_get_nav_menu_object($name);
        if (!$menu) {
            $created = wp_create_nav_menu($name);
            if (is_wp_error($created)) {
                $log[] = 'GAGAL membuat menu "' . $name . '": ' . $created->get_error_message();
                return $log;
            }
            $menu = wp_get_nav_menu_object($created);
            if (!$menu) {
                $log[] = 'GAGAL membaca menu "' . $name . '" setelah dibuat.';
                return $log;
            }
            $log[] = 'Menu "' . $name . '" dibuat.';
        }

        $menu_id = (int) $menu->term_id;

        $wanted = [];
        foreach ($items as $item) {
            $wanted[tigerroi_deploy_menu_item_signature($item)] = true;
        }

        $existing = wp_get_nav_menu_items($menu_id);
        $existing = is_array($existing) ? $existing : [];

        $keep    = [];
        $removed = 0;
        foreach ($existing as $item) {
            $sig = tigerroi_deploy_menu_item_signature([
                'type'      => (string) $item->type,
                'object'    => (string) $item->object,
                'object_id' => (int) $item->object_id,
                'url'       => (string) $item->url,
            ]);
            if (!isset($wanted[$sig]) || isset($keep[$sig])) {
                wp_delete_post((int) $item->db_id, true);
                $removed++;
                continue;
            }
            $keep[$sig] = (int) $item->db_id;
        }
        if ($removed > 0) {
            $log[] = $removed . ' item lama dibuang dari "' . $name . '".';
        }

        $added    = 0;
        $position = 0;
        foreach ($items as $item) {
            $position++;
            $sig  = tigerroi_deploy_menu_item_signature($item);
            $args = [
                'menu-item-title'     => (string) ($item['title'] ?? ''),
                'menu-item-type'      => (string) ($item['type'] ?? 'custom'),
                'menu-item-status'    => 'publish',
                'menu-item-position'  => $position,
                'menu-item-parent-id' => 0,
            ];
            if (($item['type'] ?? '') === 'custom') {
                $args['menu-item-url'] = (string) ($item['url'] ?? '');
            } else {
                $args['menu-item-object']    = (string) ($item['object'] ?? '');
                $args['menu-item-object-id'] = (int) ($item['object_id'] ?? 0);
            }

            $db_id  = isset($keep[$sig]) ? $keep[$sig] : 0;
            $result = wp_update_nav_menu_item($menu_id, $db_id, $args);
            if (is_wp_error($result)) {
                $log[] = 'GAGAL menulis item "' . (string) ($item['title'] ?? '') . '" di "' . $name . '": ' . $result->get_error_message();
                continue;
            }
            if ($db_id === 0) {
                $added++;
            }
        }
        $log[] = '"' . $name . '": ' . count($items) . ' item (' . $added . ' baru, ' . (count($items) - $added) . ' diperbarui).';

        if ($location === '') {
            $log[] = 'GAGAL memasang "' . $name . '": tidak ada lokasi menu yang cocok di tema aktif — menunya sudah ada tapi tidak tampil.';
            return $log;
        }

        $locations = get_theme_mod('nav_menu_locations', []);
        $locations = is_array($locations) ? $locations : [];
        if ((int) ($locations[$location] ?? 0) === $menu_id) {
            $log[] = 'Lokasi ' . $location . ' sudah menunjuk ke "' . $name . '".';
        } else {
            $locations[$location] = $menu_id;
            set_theme_mod('nav_menu_locations', $locations);
            $log[] = '"' . $name . '" dipasang ke lokasi ' . $location . '.';
        }

        return $log;
    }
}

if (!function_exists('tigerroi_deploy_status_menus')) {
    /**
     * Status kedua menu: ada, berapa itemnya, dan terpasang di lokasi mana.
     *
     * `ok` menuntut keduanya terpasang DAN header punya minimal satu kategori
     * di samping Home — menu header berisi Home saja adalah gejala task yang
     * jalan sebelum ada konten, bukan setup yang selesai.
     *
     * @return array
     */
    function tigerroi_deploy_status_menus() {
        $names     = tigerroi_deploy_menu_names();
        $locations = tigerroi_deploy_menu_resolve_locations();
        $assigned  = get_theme_mod('nav_menu_locations', []);
        $assigned  = is_array($assigned) ? $assigned : [];

        $roles  = [];
        $issues = [];
        foreach (['header', 'footer'] as $role) {
            $menu  = wp_get_nav_menu_object($names[$role]);
            $items = $menu ? wp_get_nav_menu_items((int) $menu->term_id) : [];
            $items = is_array($items) ? $items : [];
            $loc   = $locations[$role];

            $roles[$role] = [
                'menu'     => $names[$role],
                'exists'   => (bool) $menu,
                'items'    => count($items),
                'location' => $loc,
                'assigned' => $menu && $loc !== '' && (int) ($assigned[$loc] ?? 0) === (int) $menu->term_id,
            ];

            if (!$menu) {
                $issues[] = 'menu ' . $role . ' belum dibuat';
            } elseif (!$roles[$role]['assigned']) {
                $issues[] = 'menu ' . $role . ' belum dipasang ke lokasi tema';
            }
        }

        // Home + minimal 1 kategori.
        if ($roles['header']['exists'] && $roles['header']['items'] < 2) {
            $issues[] = 'menu header belum berisi kategori';
        }

        return [
            'ok'                   => empty($issues),
            'header'               => $roles['header'],
            'footer'               => $roles['footer'],
            'locations_registered' => $locations['registered'],
            'info'                 => empty($issues)
                ? 'Menu header & footer terpasang'
                : implode('; ', $issues),
        ];
    }
}

// =========================================================================
// RUNNER
// =========================================================================

if (!function_exists('tigerroi_deploy_run_trash')) {
    /**
     * Pindahkan semua Posts & Pages ke Trash.
     *
     * @return array Baris log.
     */
    function tigerroi_deploy_run_trash() {
        $ids = get_posts([
            'post_type'   => ['post', 'page'],
            'numberposts' => -1,
            'post_status' => 'any',
            'fields'      => 'ids',
        ]);

        $count = 0;
        foreach ($ids as $id) {
            wp_trash_post($id);
            $count++;
        }

        return [$count > 0 ? "$count item dipindah ke Trash." : 'Tidak ada konten untuk di-trash.'];
    }
}

if (!function_exists('tigerroi_deploy_run_permalink')) {
    /**
     * Set permalink ke /%postname%/ dan flush rewrite rules.
     *
     * @return array Baris log.
     */
    function tigerroi_deploy_run_permalink() {
        global $wp_rewrite;

        $wp_rewrite->set_permalink_structure('/%postname%/');
        update_option('permalink_structure', '/%postname%/');
        $wp_rewrite->flush_rules();

        return ['Permalink diset ke /%postname%/ dan rules di-flush.'];
    }
}

if (!function_exists('tigerroi_deploy_w3tc_bootstrap')) {
    /**
     * Muat kelas-kelas W3TC di luar siklus hook normalnya.
     *
     * Aman dipanggil berkali-kali: main file W3TC di-include sekali, autoloader-nya yang
     * menyediakan \W3TC\* setelah itu. Dispatcher::component() tidak bergantung pada hook
     * apapun — ia hanya `new \W3TC\<Class>()` di atas autoloader tersebut.
     */
    function tigerroi_deploy_w3tc_bootstrap() {
        if (class_exists('\W3TC\Dispatcher')) {
            return true;
        }

        $w3tc_main = WP_PLUGIN_DIR . '/w3-total-cache/w3-total-cache.php';
        if (!file_exists($w3tc_main)) {
            return false;
        }

        if (!defined('W3TC_DIR')) define('W3TC_DIR', WP_PLUGIN_DIR . '/w3-total-cache');
        include_once $w3tc_main;

        return class_exists('\W3TC\Dispatcher');
    }
}

if (!function_exists('tigerroi_deploy_w3tc_check_redis')) {
    /**
     * Cek cepat apakah Redis yang dikonfigurasi W3TC benar-benar merespons.
     *
     * Hanya bisa dicek kalau ekstensi phpredis ada; W3TC juga bisa memakai predis murni-PHP,
     * dan di kasus itu kita diam saja daripada melaporkan kegagalan palsu.
     *
     * @param \W3TC\Config $config
     * @return array Baris log (kosong kalau sehat atau tidak bisa dicek).
     */
    function tigerroi_deploy_w3tc_check_redis($config) {
        if ($config->get_string('objectcache.engine') !== 'redis' || !class_exists('Redis')) {
            return [];
        }

        $servers = (array) $config->get_array('objectcache.redis.servers');
        $server  = (string) reset($servers);
        if ($server === '') {
            return [];
        }

        try {
            $redis = new Redis();
            if (strpos($server, '/') === 0) {
                $connected = @$redis->connect($server);               // unix socket
            } else {
                $parts     = explode(':', $server);
                $connected = @$redis->connect($parts[0], isset($parts[1]) ? (int) $parts[1] : 6379, 0.5);
            }
            if ($connected) {
                @$redis->close();
                return [];
            }
        } catch (Throwable $e) {
            // jatuh ke peringatan di bawah
        }

        return ['PERINGATAN: Redis di ' . $server . ' tidak merespons — drop-in tetap dipasang, periksa service Redis.'];
    }
}

if (!function_exists('tigerroi_deploy_install_dropins')) {
    /**
     * Pasang drop-in W3TC (object-cache.php + db.php) tanpa perlu membuka halaman W3TC.
     *
     * Menjalankan handler environment W3TC sendiri — ObjectCache_Environment dan
     * DbCache_Environment — bukan Root_Environment::fix_in_wpadmin(), karena yang terakhir
     * ikut menjalankan PgCache/BrowserCache/Cdn handler yang menulis ulang .htaccess. Di sini
     * kita hanya butuh dua file drop-in, jadi jangan sentuh rewrite rules.
     *
     * Tiga hal yang ditangani dan tidak boleh dihapus:
     *
     *   1. Drop-in milik plugin lain. create_addin() melempar exception "not a W3 Total Cache
     *      drop-in" dan meminta klik tombol di halaman W3TC — persis yang ingin kita hindari.
     *      Transient `w3tc_remove_add_in_*` adalah escape hatch W3TC sendiri untuk kasus itu
     *      (ObjectCache_Environment::create_addin() memeriksanya dan lanjut menimpa). File lama
     *      di-backup dulu. Ini bukan kasus langka: setup ini menghapus semua plugin lain, dan
     *      delete_plugins() TIDAK menghapus drop-in yang ditinggalkannya — object-cache.php
     *      milik plugin yang sudah terhapus = fatal error di setiap request.
     *   2. Verifikasi + fallback copy langsung. Util_WpFile::copy_file() mencoba
     *      file_put_contents() dulu lalu jatuh ke WP_Filesystem (yang bisa minta kredensial
     *      FTP dan melempar). Kalau exception itu terjadi kita tetap coba salin sendiri, lalu
     *      bandingkan isi file — status di log adalah hasil pengecekan file, bukan asumsi.
     *   3. Fungsi ini hanya MEMASANG. Target yang dimatikan di config dilewati begitu saja —
     *      tidak dipanggil handler-nya sama sekali, karena fix_on_wpadmin_request() akan
     *      MENGHAPUS drop-in saat fiturnya off, dan alat perbaikan tidak boleh mencabut cache.
     *
     * ⚠ Drop-in baru dibaca WordPress pada request BERIKUTNYA. Di request ini
     * wp_using_ext_object_cache() tetap false karena nilainya sudah ditetapkan di wp-settings.php.
     *
     * @param \W3TC\Config|null $config
     * @return array Baris log.
     */
    function tigerroi_deploy_install_dropins($config = null) {
        $log = [];

        // Kata "GAGAL" di sini bukan gaya penulisan: tigerroi_deploy_run_task()
        // menentukan ok/failed dari isi log, dan tanpa penanda itu task `dropin`
        // akan dilaporkan sukses di situs yang sama sekali tidak punya W3TC.
        if (!tigerroi_deploy_w3tc_bootstrap()) {
            $log[] = 'GAGAL: W3TC tidak ditemukan — drop-in tidak dipasang.';
            return $log;
        }

        if ($config === null) {
            $config = \W3TC\Dispatcher::config();
        }

        // Util_WpFile jatuh ke WP_Filesystem kalau penulisan langsung gagal; fungsi-fungsinya
        // hanya ada setelah wp-admin/includes/file.php dimuat.
        if (!function_exists('request_filesystem_credentials')) {
            require_once ABSPATH . 'wp-admin/includes/file.php';
        }

        // Peringatan, bukan penghalang. Sebelum drop-in terpasang, Redis mati tidak terasa
        // karena tidak ada yang menghubunginya. Sesudahnya setiap request membayar timeout
        // koneksinya — jadi kalau Redis tidak merespons, operator harus tahu sekarang.
        $log = array_merge($log, tigerroi_deploy_w3tc_check_redis($config));

        $targets = [
            'objectcache' => [
                'label'     => 'object-cache.php',
                'handler'   => '\W3TC\ObjectCache_Environment',
                'transient' => 'w3tc_remove_add_in_objectcache',
                'enabled'   => $config->get_boolean('objectcache.enabled'),
            ],
            'dbcache' => [
                'label'     => 'db.php',
                'handler'   => '\W3TC\DbCache_Environment',
                'transient' => 'w3tc_remove_add_in_dbcache',
                'enabled'   => $config->get_boolean('dbcache.enabled'),
            ],
        ];

        foreach ($targets as $which => $t) {
            if (!$t['enabled'] || !class_exists($t['handler'])) {
                continue;
            }

            $paths    = tigerroi_deploy_w3tc_dropin_paths($which);
            $src_data = @file_get_contents($paths['src']);

            if ($src_data === false) {
                $log[] = 'GAGAL: sumber ' . $t['label'] . ' tidak ditemukan di folder W3TC.';
                continue;
            }

            if (@file_get_contents($paths['dst']) === $src_data) {
                $log[] = $t['label'] . ' sudah terpasang.';
                continue;
            }

            $foreign = file_exists($paths['dst']) && !tigerroi_deploy_w3tc_dropin_installed($which);
            if ($foreign) {
                @copy($paths['dst'], $paths['dst'] . '.tgr-bak');
                set_transient($t['transient'], 'yes', 300);
                $log[] = $t['label'] . ' milik plugin lain di-backup ke ' . basename($paths['dst']) . '.tgr-bak.';
            }

            try {
                $handler = new $t['handler']();
                $handler->fix_on_wpadmin_request($config, true);
            } catch (Throwable $e) {
                // Sengaja ditelan: verifikasi file di bawah yang menentukan berhasil atau tidak.
                // Exception di sini umumnya Util_WpFile_FilesystemCopyException yang membawa form
                // kredensial FTP — tidak berguna di alur otomatis ini.
            }

            if (@file_get_contents($paths['dst']) !== $src_data) {
                @file_put_contents($paths['dst'], $src_data);
            }

            if ($foreign) {
                delete_transient($t['transient']);
            }

            $log[] = @file_get_contents($paths['dst']) === $src_data
                ? $t['label'] . ' terpasang.'
                : 'GAGAL memasang ' . $t['label'] . ' — cek permission wp-content/.';
        }

        return $log;
    }
}

if (!function_exists('tigerroi_deploy_run_plugins')) {
    /**
     * Reset plugin: hapus semua plugin selain plugin ini, lalu pasang &
     * konfigurasi W3TC + Easy Table of Contents.
     *
     * ⚠ DESTRUKTIF. Ini menghapus setiap plugin lain di situs, tanpa backup.
     * Pemanggil wajib memintanya secara eksplisit.
     *
     * @return array Baris log.
     */
    function tigerroi_deploy_run_plugins() {
        $log = [];

        tigerroi_deploy_bootstrap_admin();

        // delete_plugins() menulis ke disk lewat WP_Filesystem. Di wp-admin
        // kredensialnya sudah pernah diminta; di REST tidak ada yang bisa
        // menjawab form FTP, jadi berhenti di sini dengan pesan jelas
        // daripada mati di tengah penghapusan.
        if (get_filesystem_method() !== 'direct') {
            return ['GAGAL: filesystem tidak mendukung penulisan langsung (butuh metode direct).'];
        }
        if (!WP_Filesystem()) {
            return ['GAGAL: WP_Filesystem tidak dapat diinisialisasi.'];
        }

        $all_plugins       = get_plugins();
        $my_basename       = plugin_basename(TIGERROI_PLUGIN_DIR . 'tigerroi.php');
        $plugins_to_delete = [];

        foreach ($all_plugins as $file => $data) {
            if ($file === $my_basename) continue;
            $plugins_to_delete[] = $file;
        }

        if (!empty($plugins_to_delete)) {
            deactivate_plugins($plugins_to_delete);
            delete_plugins($plugins_to_delete);
            $log[] = count($plugins_to_delete) . ' plugin dihapus.';
        } else {
            $log[] = 'Tidak ada plugin lain yang perlu dihapus.';
        }

        $repo_plugins = [
            'w3-total-cache'          => 'w3-total-cache/w3-total-cache.php',
            'easy-table-of-contents'  => 'easy-table-of-contents/easy-table-of-contents.php',
        ];

        foreach ($repo_plugins as $slug => $main_file) {
            if (!file_exists(WP_PLUGIN_DIR . '/' . $main_file)) {
                $api = plugins_api('plugin_information', ['slug' => $slug, 'fields' => ['sections' => false]]);
                if (!is_wp_error($api)) {
                    $upgrader = new Plugin_Upgrader(new WP_Ajax_Upgrader_Skin());
                    $upgrader->install($api->download_link);
                    $log[] = "$slug diinstall.";
                } else {
                    $log[] = "Gagal install $slug: " . $api->get_error_message();
                }
            } else {
                $log[] = "$slug sudah ada.";
            }
            activate_plugin($main_file);
            $log[] = "$slug diaktifkan.";
        }

        if (tigerroi_deploy_w3tc_bootstrap()) {
            try {
                $config = \W3TC\Dispatcher::config();
                $config->set('dbcache.enabled', true);
                $config->set('dbcache.engine', 'redis');
                $config->set('objectcache.enabled', true);
                $config->set('objectcache.engine', 'redis');
                $config->set('browsercache.enabled', false);
                $config->set('common.force_master_config', true);
                $config->set('preview.enabled', false);
                $config->save();
                $log[] = 'W3TC dikonfigurasi: Redis DB+Object cache aktif.';

                // ⛔ WAJIB. $config->save() hanya menulis wp-content/w3tc-config/master.php.
                // Yang memasang drop-in adalah Root_Environment::fix_in_wpadmin(), dan itu
                // dipanggil W3TC dari Generic_Plugin_Admin::admin_notices() — hanya di halaman
                // admin W3TC sendiri. Di request ini hook-nya sudah lewat (W3TC baru saja
                // di-activate di request yang sama), jadi tanpa baris di bawah site berjalan
                // tanpa object cache sampai seseorang membuka page=w3tc_dashboard.
                $log = array_merge($log, tigerroi_deploy_install_dropins($config));

                \W3TC\Dispatcher::component('CacheFlush')->flush_all();
            } catch (Exception $e) {
                $log[] = 'W3TC config error: ' . $e->getMessage();
            }
        }

        return $log;
    }
}

if (!function_exists('tigerroi_deploy_run_theme')) {
    /**
     * Install tema Jannah dari zip lokal, aktifkan, lalu import opsinya.
     *
     * @return array Baris log.
     */
    function tigerroi_deploy_run_theme() {
        $log = [];

        tigerroi_deploy_bootstrap_admin();

        $theme_zip  = TIGERROI_PLUGIN_DIR . 'assets/install/jannah.zip';
        $theme_slug = 'jannah';

        if (file_exists($theme_zip)) {
            $upgrader = new Theme_Upgrader(new WP_Ajax_Upgrader_Skin());
            $result   = $upgrader->install($theme_zip);
            if (!is_wp_error($result)) {
                switch_theme($theme_slug);
                // Penanda untuk tigerroi_deploy_menu_resolve_locations():
                // functions.php tema baru tidak dimuat di request ini, jadi
                // get_registered_nav_menus() masih berisi lokasi tema lama.
                $GLOBALS['tigerroi_deploy_theme_switched'] = true;
                $log[] = 'Jannah diinstall dan diaktifkan.';
            } else {
                $log[] = 'Install theme gagal: ' . $result->get_error_message();
            }
        } else {
            $log[] = 'Error: jannah.zip tidak ditemukan.';
        }

        $options_file = TIGERROI_PLUGIN_DIR . 'assets/install/jannah-options.dat';
        if (file_exists($options_file)) {
            $raw  = file_get_contents($options_file);
            $data = json_decode($raw, true);
            if (is_array($data)) {
                update_option('tie_jannah_options', $data);
            } else {
                $decoded = base64_decode($raw, true);
                if ($decoded !== false) $raw = $decoded;
                $final = maybe_unserialize($raw);
                if ($final) update_option('tie_jannah_options', $final);
            }
            $log[] = 'Opsi Jannah diimport.';
        } else {
            $log[] = 'Peringatan: jannah-options.dat tidak ditemukan, tema tetap diaktifkan.';
        }

        return $log;
    }
}

if (!function_exists('tigerroi_deploy_run_menus')) {
    /**
     * Rakit menu header (Home + N kategori teratas) dan footer (Home + semua Page).
     *
     * Tidak destruktif terhadap konten — yang dihapus hanya item di dalam dua
     * menu yang dikelola task ini, dan tidak menyentuh menu lain di situs.
     * Tidak butuh tigerroi_deploy_bootstrap_admin(): wp_create_nav_menu() dan
     * wp_update_nav_menu_item() ada di wp-includes, bukan wp-admin.
     *
     * ⚠ Isinya adalah cerminan konten SAAT INI. Dijalankan sebelum post dan
     * Page ada, hasilnya menu yang hampir kosong — dan itu bukan kegagalan yang
     * bisa dideteksi, jadi urutannya ada di tangan pemanggil: legal-pages dan
     * autopost dulu, task ini belakangan.
     *
     * @return array Baris log.
     */
    function tigerroi_deploy_run_menus() {
        $log       = [];
        $names     = tigerroi_deploy_menu_names();
        $locations = tigerroi_deploy_menu_resolve_locations();

        if ($locations['note'] !== '') {
            $log[] = $locations['note'];
        }

        // Tautan custom ke home_url(), bukan item halaman: ia tetap benar
        // apa pun yang dipasang sebagai front page, dan tidak ikut hilang
        // kalau front page-nya diganti.
        $home = ['type' => 'custom', 'title' => 'Home', 'url' => home_url('/')];

        // ---------- Header ----------
        $limit      = tigerroi_deploy_menu_category_limit();
        $categories = tigerroi_deploy_menu_top_categories($limit);
        $header     = [$home];
        $labels     = [];
        foreach ($categories as $term) {
            $header[] = [
                'type'      => 'taxonomy',
                'object'    => 'category',
                'object_id' => (int) $term->term_id,
                'title'     => (string) $term->name,
            ];
            $labels[] = $term->name . ' (' . (int) $term->count . ')';
        }

        if (empty($categories)) {
            $log[] = 'PERINGATAN: belum ada kategori berisi post — menu header hanya berisi Home.';
        } else {
            $log[] = 'Kategori header: ' . implode(', ', $labels)
                . (count($categories) < $limit ? ' — hanya ' . count($categories) . ' dari ' . $limit . ' yang tersedia.' : '');
        }
        $log = array_merge($log, tigerroi_deploy_menu_sync($names['header'], $header, $locations['header']));

        // ---------- Footer ----------
        $pages  = tigerroi_deploy_menu_footer_pages();
        $footer = [$home];
        foreach ($pages as $page) {
            $footer[] = [
                'type'      => 'post_type',
                'object'    => 'page',
                'object_id' => (int) $page->ID,
                'title'     => (string) $page->post_title,
            ];
        }

        if (empty($pages)) {
            $log[] = 'PERINGATAN: belum ada Page publish — menu footer hanya berisi Home. Jalankan POST /manage/legal-pages dulu, lalu ulangi task ini.';
        } else {
            $log[] = count($pages) . ' Page masuk menu footer.';
        }
        $log = array_merge($log, tigerroi_deploy_menu_sync($names['footer'], $footer, $locations['footer']));

        return $log;
    }
}

if (!function_exists('tigerroi_deploy_run_task')) {
    /**
     * Jalankan satu task dan laporkan hasilnya dalam bentuk seragam.
     *
     * "Gagal" ditentukan dari isi log, bukan dari exception: runner di atas
     * sengaja tidak melempar — mereka melaporkan setiap langkah, termasuk
     * langkah yang gagal, supaya sisa task tetap bisa jalan.
     *
     * @param string $task
     * @return array{task:string,label:string,ok:bool,log:string[],details:string}
     */
    function tigerroi_deploy_run_task($task) {
        $labels = [
            'trash'     => 'Trash Content',
            'permalink' => 'Fix Permalinks',
            'plugins'   => 'Plugin Setup',
            'theme'     => 'Theme Setup',
            'dropin'    => 'Drop-in W3TC',
            'menus'     => 'Nav Menu Setup',
        ];

        switch ($task) {
            case 'trash':
                $log = tigerroi_deploy_run_trash();
                break;
            case 'permalink':
                $log = tigerroi_deploy_run_permalink();
                break;
            case 'plugins':
                $log = tigerroi_deploy_run_plugins();
                break;
            case 'theme':
                $log = tigerroi_deploy_run_theme();
                break;
            case 'dropin':
                $log = tigerroi_deploy_install_dropins();
                break;
            case 'menus':
                $log = tigerroi_deploy_run_menus();
                break;
            default:
                return [
                    'task'    => $task,
                    'label'   => $task,
                    'ok'      => false,
                    'log'     => ['Task tidak dikenal.'],
                    'details' => 'Task tidak dikenal.',
                ];
        }

        $failed = array_filter($log, function ($line) {
            return stripos($line, 'gagal') !== false || stripos($line, 'error') !== false;
        });

        return [
            'task'    => $task,
            'label'   => $labels[$task] ?? $task,
            'ok'      => empty($failed),
            'log'     => array_values($log),
            'details' => implode(' ', $log),
        ];
    }
}

if (!function_exists('tigerroi_deploy_run_tasks')) {
    /**
     * Jalankan sederet task berurutan.
     *
     * @param string[] $tasks Nama task kanonik (hasil tigerroi_deploy_normalize_tasks()).
     * @return array Daftar hasil per task.
     */
    function tigerroi_deploy_run_tasks(array $tasks) {
        // Install plugin + tema mengunduh dari jaringan; default 30 detik
        // tidak cukup untuk keempatnya dalam satu request.
        @set_time_limit(600);

        $results = [];
        foreach ($tasks as $task) {
            $results[] = tigerroi_deploy_run_task($task);
        }
        return $results;
    }
}

if (!function_exists('tigerroi_deploy_tally')) {
    /**
     * Ringkas hasil tigerroi_deploy_run_tasks().
     *
     * @param array $results
     * @return array{ran:int,ok:int,failed:int}
     */
    function tigerroi_deploy_tally(array $results) {
        $ok = 0;
        foreach ($results as $r) {
            if (!empty($r['ok'])) $ok++;
        }
        return [
            'ran'    => count($results),
            'ok'     => $ok,
            'failed' => count($results) - $ok,
        ];
    }
}
