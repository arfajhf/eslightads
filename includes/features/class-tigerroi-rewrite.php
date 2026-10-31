<?php
// Prevent direct access to this file
if (!defined('ABSPATH')) {
    exit;
}

class TigerROI_Rewrite {
    public function __construct() {
        $this->register_hooks();
    }

    private function register_hooks() {
        // Daftarkan aturan dan query var saat WordPress siap
        add_action('init', [$this, 'register_rules_and_vars']);
        add_filter('query_vars', [$this, 'add_query_vars']);

        // Jalankan router utama setelah WordPress mem-parse request
        add_action('parse_request', [$this, 'custom_router'], 4);

        // Mencegah redirect yang tidak diinginkan oleh WordPress
        add_filter('redirect_canonical', [$this, 'disable_canonical_redirect'], 10, 2);

        // Kompatibilitas dengan plugin lain
        add_filter('v_forcelogin_whitelist', [$this, 'compatibility_force_login_whitelist']);
    }

    public function register_rules_and_vars() {
        add_rewrite_tag('%tigerroi_lp_slug%', '([^&]+)');
        add_rewrite_rule('^x/([^/]+)/(.*)?$', 'index.php?tigerroi_lp_slug=$matches[1]', 'top');
    }

    public function add_query_vars($vars) {
        $vars[] = 'tigerroi_lp_slug';
        return $vars;
    }

    public function custom_router($wp) {
        // Abaikan request di area admin atau file-file inti WordPress.
        if (is_admin() || strpos($_SERVER['REQUEST_URI'], '/wp-') !== false) {
            return;
        }

        // Ambil path URL yang diminta, contoh: "promo-spesial" dari "domain.com/promo-spesial"
        $slug = strtolower(trim($wp->request));

        // Jika slug kosong (homepage) atau mengandung '/', abaikan.
        if (empty($slug) || strpos($slug, '/') !== false) {
            return;
        }

        // Cek dulu apakah slug ini adalah post atau page yang valid di WordPress.
        if (get_page_by_path($slug, OBJECT, ['post', 'page'])) {
            // Jika ini post/page asli, biarkan WordPress yang menanganinya.
            return;
        }

        // Jika bukan post/page, baru kita cek ke tabel landing page kita.
        global $wpdb;
        $table_name = $wpdb->prefix . TIGERROI_DB_PREFIX . 'landings';

        $landing_exists = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM `{$table_name}` WHERE `slug` = %s",
            $slug
        ));

        // Jika slug ditemukan di tabel kita, jalankan logika redirect/cloaking.
        if ($landing_exists) {
            $redirect_handler_file = TIGERROI_PLUGIN_DIR . 'public/redirect_ads.php';

            if (file_exists($redirect_handler_file)) {
                // Set global var agar bisa diakses di file redirect handler
                $GLOBALS['tigerroi_slug'] = $slug;
                require $redirect_handler_file;
                exit; // Hentikan eksekusi WordPress lebih lanjut.
            } else {
                status_header(500);
                wp_die('Error: Cloaking handler file not found.');
            }
        }
    }

    public function disable_canonical_redirect($redirect_url, $requested_url) {
        // Jika query var kita ada isinya, berarti ini adalah URL kita, jangan di-redirect.
        if (!empty(get_query_var('tigerroi_lp_slug'))) {
            return false;
        }
        return $redirect_url;
    }

    public function compatibility_force_login_whitelist($whitelist) {
        $home = home_url('/');
        $whitelist[] = $home . 'x/';
        $whitelist[] = '#^' . preg_quote($home . 'x/', '#') . '.*#';
        return $whitelist;
    }

    public static function on_activation() {
        // Daftarkan rule kita sekali lagi untuk memastikan ada
        add_rewrite_tag('%tigerroi_lp_slug%', '([^&]+)');
        add_rewrite_rule('^x/([^/]+)/(.*)?$', 'index.php?tigerroi_lp_slug=$matches[1]', 'top');
        // Flush rules adalah wajib setelah mendaftarkan rule baru.
        flush_rewrite_rules();
    }

    public static function on_deactivation() {
        flush_rewrite_rules();
    }
}