<?php

if (!defined('ABSPATH')) {
    exit;
}

if (!defined('TIGERROI_LICENSE_API_BASE')) {
    define('TIGERROI_LICENSE_API_BASE', TIGERROI_LICENSE_SERVER_URL . '/api');
}

class TigerROI_License
{

    public function __construct()
    {
        $this->register_hooks();
    }

    private function register_hooks()
    {
        add_action('wp_ajax_tigerroi_license_activate', [$this, 'ajax_activate_license']);
        add_action('wp_ajax_tigerroi_license_deactivate', [$this, 'ajax_deactivate_license']);
        add_action('admin_init', [$this, 'check_admin_license_realtime']);
        add_action('admin_init', [$this, 'schedule_license_validation_event']);
        add_action('tigerroi_license_validate_event', [$this, 'run_scheduled_validation']);
        add_action('admin_menu', [$this, 'hide_menus_on_inactive_license'], 99);
        add_filter('cron_schedules', [$this, 'create_schedule_every_minute']);
    }

    public function ajax_activate_license()
    {
        check_ajax_referer('tigerroi_license_nonce', 'security');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Unauthorized'], 403);
        }

        $license_key = isset($_POST['license_key']) ? sanitize_text_field($_POST['license_key']) : '';
        if (empty($license_key)) {
            wp_send_json_error(['message' => 'License key tidak boleh kosong.'], 400);
        }

        $result = self::perform_activation($license_key);
        if (is_wp_error($result)) {
            $code = (int) $result->get_error_code();
            wp_send_json_error(['message' => $result->get_error_message()], $code ?: 400);
        }

        wp_send_json_success([
            'message' => 'Lisensi berhasil diaktivasi.',
            'data' => $result,
        ]);
    }

    public static function perform_activation(string $license_key)
    {
        $license_key = trim($license_key);
        if ($license_key === '') {
            return new WP_Error(400, 'License key tidak boleh kosong.');
        }

        $response = wp_remote_post(TIGERROI_LICENSE_API_BASE . '/license/activate', [
            'timeout' => 15,
            'headers' => ['Accept' => 'application/json'],
            'body' => [
                'license_key' => $license_key,
                'domain' => TigerROI_Helpers::get_current_domain(),
            ],
            'sslverify' => false,
        ]);

        if (is_wp_error($response)) {
            return new WP_Error(502, $response->get_error_message());
        }

        $status_code = wp_remote_retrieve_response_code($response);
        $body = json_decode(wp_remote_retrieve_body($response), true);

        if ($status_code < 200 || $status_code >= 300 || empty($body['success'])) {
            $msg = $body['message'] ?? 'Terjadi kesalahan pada server lisensi (HTTP ' . $status_code . ')';
            return new WP_Error($status_code ?: 400, $msg);
        }

        $settings = get_option('tigerroi_settings', []);
        $settings['license_key'] = $license_key;
        $settings['license_status'] = 'active';
        $settings['license_data'] = [
            'email' => $body['data']['email'] ?? '',
            'registration_date' => $body['registration_date'] ?? '',
            'expiry_date' => $body['data']['expires_at'] ?? null,
            'raw' => $body,
        ];

        if (isset($body['data']['webhook_secret'])) {
            $settings['webhook_secret'] = $body['data']['webhook_secret'];
        }

        update_option('tigerroi_settings', $settings);
        set_transient('tigerroi_license_valid_cache', ['valid' => true], DAY_IN_SECONDS);

        return $settings['license_data'];
    }

    public function ajax_deactivate_license()
    {
        check_ajax_referer('tigerroi_license_nonce', 'security');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Unauthorized'], 403);
        }

        $result = self::perform_deactivation();
        if (is_wp_error($result)) {
            wp_send_json_error(['message' => $result->get_error_message()], $result->get_error_code() ?: 400);
        }

        wp_send_json_success(['message' => 'Lisensi berhasil dinonaktifkan.']);
    }

    public function validate_license($force_check = false)
    {
        $cached = get_transient('tigerroi_license_valid_cache');
        if (!$force_check && $cached && is_array($cached)) {
            return $cached;
        }

        $license_key = TigerROI_Helpers::get_option('license_key');
        if (empty($license_key)) {
            $result = ['valid' => false, 'message' => 'License key kosong'];
            set_transient('tigerroi_license_valid_cache', $result, HOUR_IN_SECONDS);
            return $result;
        }

        return self::perform_validate_license();
    }

    public function schedule_license_validation_event()
    {
        $timestamp = wp_next_scheduled('tigerroi_license_validate_event');
        if (!$timestamp) {
            wp_schedule_event(time() + 60, 'daily', 'tigerroi_license_validate_event');
            return;
        }

        if (wp_get_schedule('tigerroi_license_validate_event') !== 'daily') {
            wp_unschedule_event($timestamp, 'tigerroi_license_validate_event');
            wp_schedule_event(time() + 60, 'daily', 'tigerroi_license_validate_event');
        }
    }

    public function run_scheduled_validation()
    {
        $this->validate_license(true);
    }

    public function create_schedule_every_minute($schedules)
    {
        $schedules['every_minute'] = [
            'interval' => 60,
            'display' => 'Every Minute',
        ];
        return $schedules;
    }

    public function hide_menus_on_inactive_license()
    {
        $parent_slug = 'tigerroi';

        if (TigerROI_Helpers::is_license_active()) {
            // Sembunyikan menu Lisensi saat lisensi sudah aktif
            remove_submenu_page($parent_slug, 'tigerroi-lisensi');
            return;
        }
        $submenus_to_remove = [
            'tigerroi-landing-page',
            'tigerroi-template-builder',
            'tigerroi-settings',
            'tigerroi-laporan',
            'tigerroi-auto-post',
            'tigerroi-privacy-policy',
            'tigerroi-maintenance',
            'tigerroi-create-landing',
            'tigerroi-setting-sub',
            'tigerroi-pixel-cat',
            'tigerroi-blacklist',
        ];

        foreach ($submenus_to_remove as $submenu_slug) {
            remove_submenu_page($parent_slug, $submenu_slug);
        }

        $hidden_pages = [
            'tigerroi-create-landing',
            'tigerroi-edit-lp',
            'tigerroi-edit-tb',
        ];

        global $submenu;
        if (!empty($submenu['']) && is_array($submenu[''])) {
            foreach ($submenu[''] as $index => $item) {
                $slug = $item[2] ?? '';
                if (in_array($slug, $hidden_pages, true)) {
                    unset($submenu[''][$index]);
                }
            }
        }

        global $_registered_pages;
        if (is_array($_registered_pages)) {
            foreach ($hidden_pages as $page) {
                $hook = 'admin_page_' . $page;
                if (isset($_registered_pages[$hook])) {
                    unset($_registered_pages[$hook]);
                }
            }
        }
    }

    /**
     * Menghapus/mengosongkan seluruh data fitur (Landing Page, Template Builder, Auto Post, Ads Settings, dll)
     * saat lisensi terhapus, kedaluwarsa, atau dinonaktifkan.
     */
    public static function wipe_all_plugin_data()
    {
        global $wpdb;

        $tables = [
            $wpdb->prefix . TIGERROI_DB_PREFIX . 'landings',
            $wpdb->prefix . TIGERROI_DB_PREFIX . 'template_builder',
            $wpdb->prefix . TIGERROI_DB_PREFIX . 'autopost_jobs',
            $wpdb->prefix . TIGERROI_DB_PREFIX . 'ads_settings',
            $wpdb->prefix . TIGERROI_DB_PREFIX . 'behaviour',
            $wpdb->prefix . TIGERROI_DB_PREFIX . 'blacklist',
            $wpdb->prefix . TIGERROI_DB_PREFIX . 'logs',
        ];

        foreach ($tables as $table) {
            $table_exists = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $table));
            if ($table_exists === $table) {
                $wpdb->query("TRUNCATE TABLE `{$table}`");
            }
        }

        wp_clear_scheduled_hook('tigerroi_auto_post_event');
    }

    public function check_admin_license_realtime()
    {
        if (!is_admin() || (defined('DOING_AJAX') && DOING_AJAX)) {
            return;
        }

        $current_page = isset($_GET['page']) ? sanitize_key($_GET['page']) : '';
        if (empty($current_page) || strpos($current_page, 'tigerroi') === false) {
            return;
        }

        $license_slug = 'tigerroi-lisensi';

        // Cek lisensi secara realtime dengan server lisensi
        $license_key = TigerROI_Helpers::get_option('license_key');
        if (!empty($license_key)) {
            $validation = self::perform_validate_license();
            if (empty($validation['valid'])) {
                // Lisensi sudah dihapus di web server lisensi -> bersihkan seluruh data DB
                self::wipe_all_plugin_data();

                $settings = get_option('tigerroi_settings', []);
                $settings['license_status'] = 'inactive';
                $settings['license_key'] = '';
                $settings['license_data'] = [];
                update_option('tigerroi_settings', $settings);
                delete_transient('tigerroi_license_valid_cache');

                if ($current_page !== $license_slug) {
                    wp_safe_redirect(admin_url('admin.php?page=' . $license_slug));
                    exit;
                }
            }
        } else {
            // Belum ada lisensi sama sekali
            if ($current_page !== $license_slug) {
                wp_safe_redirect(admin_url('admin.php?page=' . $license_slug));
                exit;
            }
        }
    }

    public function realtime_hook_check_license($screen)
    {
        if (TigerROI_Helpers::is_license_active()) {
            return;
        }

        if (!$screen || empty($screen->id)) {
            return;
        }

        if (strpos($screen->id, 'tigerroi') === false) {
            return;
        }

        $license_slug = $this->find_license_page_slug();
        if (!$license_slug) {
            return;
        }

        $current_page = isset($_GET['page']) ? sanitize_key($_GET['page']) : '';
        if ($current_page === $license_slug) {
            return;
        }

        add_action('admin_notices', [$this, 'license_expired_notification']);
        $redirect_url = menu_page_url($license_slug, false);
        if (!$redirect_url) {
            $redirect_url = admin_url('admin.php?page=' . $license_slug);
        }

        wp_safe_redirect($redirect_url);
        exit;
    }

    public function find_license_page_slug(): ?string
    {
        $candidates = [
            'tigerroi-license',
            'tigerroi_lisensi',
            'tigerroi-lisensi',
            'tigerroi_license',
            'tigerroi-lisence',
            'tigerroi-lisensi-page',
        ];

        foreach ($candidates as $slug) {
            $url = menu_page_url($slug, false);
            if ($url) {
                return $slug;
            }
        }

        $default_slug = 'tigerroi';
        $default_url = menu_page_url($default_slug, false);
        if ($default_url && stripos($default_url, 'lisens') !== false) {
            return $default_slug;
        }

        return null;
    }

    public function license_expired_notification()
    {
        return '<div class="notice notice-warning"><p><b>eslightads.id:</b> Lisensi belum aktif / kedaluwarsa. Anda dialihkan ke halaman Lisensi.</p></div>';
    }

    public static function perform_deactivation()
    {
        $license_key = TigerROI_Helpers::get_option('license_key');
        if (empty($license_key)) {
            return new WP_Error(400, 'Tidak ada license key yang tersimpan.');
        }

        $response = wp_remote_post(TIGERROI_LICENSE_API_BASE . '/license/deactivate', [
            'timeout' => 15,
            'headers' => ['Accept' => 'application/json'],
            'body' => [
                'license_key' => $license_key,
                'domain' => TigerROI_Helpers::get_current_domain(),
            ],
            'sslverify' => false,
        ]);

        if (is_wp_error($response)) {
            return $response;
        }

        $status_code = wp_remote_retrieve_response_code($response);
        $body = json_decode(wp_remote_retrieve_body($response), true);

        if ($status_code < 200 || $status_code >= 300 || empty($body['success'])) {
            $msg = $body['message'] ?? 'Gagal menonaktifkan lisensi (HTTP ' . $status_code . ')';
            return new WP_Error($status_code ?: 400, $msg);
        }

        // Hapus seluruh data fitur
        self::wipe_all_plugin_data();

        $settings = get_option('tigerroi_settings', []);
        $settings['license_key'] = '';
        $settings['license_status'] = 'inactive';
        $settings['license_data'] = [];
        update_option('tigerroi_settings', $settings);
        delete_transient('tigerroi_license_valid_cache');

        return true;
    }

    public static function perform_validate_license()
    {
        $license_key = TigerROI_Helpers::get_option('license_key');
        $domain = TigerROI_Helpers::get_current_domain();

        $response = wp_remote_post(TIGERROI_LICENSE_API_BASE . '/license/validate-license', [
            'timeout' => 15,
            'headers' => ['Accept' => 'application/json'],
            'body' => [
                'license_key' => $license_key,
                'domain' => $domain,
            ],
            'sslverify' => false,
        ]);

        if (is_wp_error($response)) {
            $result = ['valid' => false, 'message' => $response->get_error_message()];
            set_transient('tigerroi_license_valid_cache', $result, HOUR_IN_SECONDS);
            return $result;
        }

        $status_code = wp_remote_retrieve_response_code($response);
        $body = json_decode(wp_remote_retrieve_body($response), true);
        $settings = get_option('tigerroi_settings', []);

        if ($status_code >= 200 && $status_code < 300 && !empty($body['valid'])) {
            $settings['license_status'] = 'active';
            update_option('tigerroi_settings', $settings);
            $result = ['valid' => true, 'expires_at' => $body['expires_at'] ?? null];
            return $result;
        }

        // Lisensi tidak valid / terhapus di server -> bersihkan data database
        self::wipe_all_plugin_data();

        $settings['license_status'] = 'inactive';
        $settings['license_key'] = '';
        $settings['license_data'] = [];
        update_option('tigerroi_settings', $settings);
        delete_transient('tigerroi_license_valid_cache');
        $result = ['valid' => false, 'message' => $body['message'] ?? 'Invalid or expired'];
        return $result;
    }
}