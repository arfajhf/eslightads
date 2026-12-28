<?php
// =========================================================================
// FILE: tigerroi/admin/class-tigerroi-admin.php
// =========================================================================

/**
 * Fungsionalitas khusus admin dari plugin.
 *
 * @package    Ntbksense
 * @subpackage Ntbksense/admin
 * @author     Nama Anda <email@example.com>
 */
// require_once TIGERROI_PLUGIN_DIR . 'includes/template-loader.php';
class TigerROI_Admin {

    private $plugin_name;
    private $version;

    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;

        // Mendaftarkan AJAX action hook untuk mendapatkan post
        add_action('wp_ajax_tigerroi_get_published_posts', array($this, 'ajax_get_published_posts'));

        // Mendaftarkan AJAX action hook untuk pratinjau landing page
        add_action('wp_ajax_tigerroi-landing-preview', array($this, 'ajax_landing_preview'));
        add_action('wp_ajax_nopriv_tigerroi-landing-preview', array($this, 'ajax_landing_preview'));

        // Mendaftarkan AJAX action hook untuk menyimpan pengaturan
        add_action('wp_ajax_tigerroi_update_settings', array($this, 'ajax_update_settings'));

        // Test webhook alert
        add_action('wp_ajax_tigerroi_test_webhook', array($this, 'ajax_test_webhook'));

        // Unban / reset behaviour state untuk sebuah IP (utilitas testing)
        add_action('wp_ajax_tigerroi_unban_ip', array($this, 'ajax_unban_ip'));
    }

    /**
     * Hapus state behaviour (ban/hitungan) sebuah IP agar tidak lagi di-redirect.
     * Opsional: hapus juga log kunjungan IP tsb agar counter eskalasi ter-reset.
     */
    public function ajax_unban_ip() {
        check_ajax_referer('tigerroi_settings_nonce', 'security');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Anda tidak memiliki izin untuk melakukan tindakan ini.']);
            return;
        }

        $ip = trim(sanitize_text_field(wp_unslash($_POST['ip'] ?? '')));
        if ($ip === '' || !filter_var($ip, FILTER_VALIDATE_IP)) {
            wp_send_json_error(['message' => 'Alamat IP tidak valid.']);
            return;
        }

        global $wpdb;
        $bhv_table = $wpdb->prefix . TIGERROI_DB_PREFIX . 'behaviour';
        $log_table = $wpdb->prefix . TIGERROI_DB_PREFIX . 'logs';

        $removed_bhv = (int) $wpdb->query($wpdb->prepare("DELETE FROM {$bhv_table} WHERE ip_address = %s", $ip));

        $removed_logs = 0;
        if (!empty($_POST['clear_logs'])) {
            $removed_logs = (int) $wpdb->query($wpdb->prepare("DELETE FROM {$log_table} WHERE ip_address = %s", $ip));
        }

        wp_send_json_success([
            'message' => sprintf('IP %s di-unban. %d baris behaviour dihapus%s.', $ip, $removed_bhv, !empty($_POST['clear_logs']) ? ", {$removed_logs} log kunjungan dihapus" : ''),
        ]);
    }

    /**
     * Handler untuk AJAX request untuk menyimpan pengaturan.
     */
    public function ajax_update_settings() {
        check_ajax_referer('tigerroi_settings_nonce', 'security');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Anda tidak memiliki izin untuk melakukan tindakan ini.']);
            return;
        }

        $options = get_option('tigerroi_settings', []);

        // Loop melalui data POST dan sanitasi
        foreach ($_POST as $key => $value) {
            if (in_array($key, ['action', 'security', 'cmp_code', 'cmp_referrer_policy', 'cmp_enabled'], true)) continue;

            // Webhook URL baru dikirim via key 'alert_webhook_url_new' saat user klik Ubah URL
            if ($key === 'alert_webhook_url_new') {
                $new_url = trim(wp_unslash((string) $value));
                $options['alert_webhook_url'] = filter_var($new_url, FILTER_VALIDATE_URL) ? $new_url : '';
                continue;
            }

            // Sentinel '__KEEP__': URL lama tidak diubah, skip
            if ($key === 'alert_webhook_url' && trim((string) $value) === '__KEEP__') continue;

            if (is_string($value)) {
                $options[$key] = wp_unslash($value);
            } else {
                $options[$key] = $value;
            }
        }

        update_option('tigerroi_settings', $options);

        wp_send_json_success(['message' => 'Pengaturan berhasil disimpan!']);

        wp_die();
    }

    /**
     * Test pengiriman ke webhook alert.
     */
    public function ajax_test_webhook() {
        check_ajax_referer('tigerroi_settings_nonce', 'security');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Tidak ada izin.']);
            return;
        }

        $options = get_option('tigerroi_settings', []);
        $webhook = trim($options['alert_webhook_url'] ?? '');

        if (empty($webhook) || !filter_var($webhook, FILTER_VALIDATE_URL)) {
            wp_send_json_error(['message' => 'URL webhook belum dikonfigurasi atau tidak valid.']);
            return;
        }

        $site_url  = get_bloginfo('url');
        $host      = (string) parse_url($site_url, PHP_URL_HOST);
        $parts     = explode('.', $host);
        $subdomain = count($parts) > 2 ? $parts[0] : $host;

        $response = wp_remote_post($webhook, [
            'timeout'  => 10,
            'blocking' => true,
            'headers'  => [
                'Content-Type' => 'application/json',
                'User-Agent'   => 'eslightads.id-Alert/1.0',
            ],
            'body'     => wp_json_encode([
                'site'            => $site_url,
                'domain'          => $host,
                'subdomain'       => $subdomain,
                'alert'           => '[TEST] Ini adalah test notifikasi dari eslightads.id.',
                'traffic_checked' => 0,
                'checked_at'      => TigerROI_Helpers::current_date_time(),
                'next_check_in'   => 'N/A (test)',
                'next_alert_in'   => 'N/A (test)',
            ]),
        ]);

        if (is_wp_error($response)) {
            wp_send_json_error(['message' => 'Gagal koneksi: ' . $response->get_error_message()]);
            return;
        }

        $code = wp_remote_retrieve_response_code($response);
        if ($code >= 200 && $code < 300) {
            wp_send_json_success(['message' => "Webhook berhasil dikirim! (HTTP {$code})"]);
        } else {
            wp_send_json_error(['message' => "Webhook merespons HTTP {$code} — periksa URL atau konfigurasi endpoint."]);
        }
    }

    /**
     * Handler untuk AJAX request untuk pratinjau iklan.
     */
    public function ajax_landing_preview() {
        check_ajax_referer('tigerroi_settings_nonce', 'security');

        // Mengambil parameter dari URL dengan pengecekan standar
        if (isset($_GET['opacity'])) {
            $opacity = intval($_GET['opacity']) / 100;
        } else {
            $opacity = 0.20; // Default opacity 20%
        }

        if (isset($_GET['margin_top_ads'])) {
            $margin_top = intval($_GET['margin_top_ads']);
        } else {
            $margin_top = 5;
        }

        if (isset($_GET['position'])) {
            $position = sanitize_text_field($_GET['position']);
        } else {
            $position = 'fixed';
        }

        if (isset($_GET['number_display_code'])) {
            $number_of_ads = intval($_GET['number_display_code']);
        } else {
            $number_of_ads = 2;
        }

        // Membuat daftar iklan yang tersedia (berdasarkan input yang tidak kosong)
        $available_ads = [];
        for ($i = 1; $i <= 5; $i++) {
            if (!empty($_GET['ads'.$i])) {
                $available_ads[] = $i;
            }
        }

        // Membatasi jumlah iklan yang akan ditampilkan sesuai pilihan dropdown
        $ads_to_show = array_slice($available_ads, 0, $number_of_ads);

        // Mendapatkan URL gambar dari direktori plugin
        $background_image_url = TIGERROI_PLUGIN_URL . 'assets/images/long_screenshot.webp';
        $ad_image_url = TIGERROI_PLUGIN_URL . 'assets/images/sample-ad.png';

        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Ad Preview</title>
            <style>
                body {
                    margin: 0;
                    padding: 0;
                    background-color: #fff;
                }
                .landing-page-background {
                    background-image: url('<?php echo esc_url($background_image_url); ?>');
                    background-repeat: no-repeat;
                    background-size: 100% auto;
                    width: 100%;
                    position: relative;
                    /* Menghitung tinggi berdasarkan rasio gambar asli jika memungkinkan, atau set nilai yang besar */
                    height: 8000px;
                }
                .ad-placeholder {
                    /* Mengganti div dengan gambar */
                    display: block;
                    width: 300px; /* Lebar iklan standar */
                    height: 250px; /* Tinggi iklan standar */
                    position: <?php echo esc_attr($position); ?>;
                    left: 50%;
                    transform: translateX(-50%);
                    box-sizing: border-box;
                    opacity: <?php echo esc_attr($opacity); ?>;
                    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                    border-radius: 4px;
                }
            </style>
        </head>
        <body>
            <div class="landing-page-background">
                <?php
                $spacing = 270; // Jarak vertikal antar iklan
                foreach ($ads_to_show as $index => $ad_num) {
                    $top_position = $margin_top + ($index * $spacing);
                    echo '<img src="' . esc_url($ad_image_url) . '" class="ad-placeholder" style="top: ' . esc_attr($top_position) . 'px;" alt="Contoh Iklan ' . esc_attr($ad_num) . '">';
                }
                ?>
            </div>
        </body>
        </html>
        <?php
        wp_die();
    }


    public function enqueue_styles() {
        // wp_enqueue_style($this->plugin_name, TIGERROI_PLUGIN_URL . 'admin/css/tigerroi-admin.css', array(), $this->version, 'all');
    }

    public function enqueue_scripts() {
        // wp_enqueue_script($this->plugin_name, TIGERROI_PLUGIN_URL . 'admin/js/tigerroi-admin.js', array('jquery'), $this->version, false);
    }

    public function setup_admin_menus() {
        $parent_slug = 'tigerroi';

        add_menu_page(
            __('eslightads.id Beranda', 'tigerroi'),
            'eslightads.id',
            'manage_options',
            $parent_slug,
            array($this, 'render_beranda_page'),
            'dashicons-shortcode',
            65
        );

        $submenus = [
            'beranda'          => ['title' => 'Beranda', 'slug_suffix' => ''],
            'landing-page'     => ['title' => 'Landing Page', 'slug_suffix' => '-landing-page'],
            'template-builder' => ['title' => 'Template Builder', 'slug_suffix' => '-template-builder'],
            'settings'         => ['title' => 'Setting', 'slug_suffix' => '-settings'],
            'setting-sub' => ['title' => 'Setting Sub', 'slug_suffix' => '-setting-sub'],
            'laporan'          => ['title' => 'Laporan', 'slug_suffix' => '-laporan'],
            'auto-post'        => ['title' => 'Auto Post', 'slug_suffix' => '-auto-post'],
            'lisensi'          => ['title' => 'Lisensi', 'slug_suffix' => '-lisensi'],
            'privacy-policy'   => ['title' => 'Privacy Policy Generator', 'slug_suffix' => '-privacy-policy'],
            'maintenance'      => ['title' => 'Maintenance', 'slug_suffix' => '-maintenance'],
            'pixel-cat' => ['title' => 'Pixel Cat', 'slug_suffix' => '-pixel-cat'],
            'blacklist' => ['title' => 'Laporan Blacklist', 'slug_suffix' => '-blacklist'],
        ];

        foreach ($submenus as $key => $submenu) {
            $slug = ($key === 'beranda') ? $parent_slug : $parent_slug . $submenu['slug_suffix'];
            $callback_method = 'render_' . str_replace('-', '_', $key) . '_page';

            add_submenu_page(
                $parent_slug,
                __($submenu['title'], 'tigerroi'),
                __($submenu['title'], 'tigerroi'),
                'manage_options',
                $slug,
                array($this, $callback_method)
            );
        }

        // Mendaftarkan halaman tersembunyi untuk "Buat LP Baru"
        add_submenu_page(
            null,
            __('Buat LP Baru', 'tigerroi'),
            __('Buat LP Baru', 'tigerroi'),
            'manage_options',
            'tigerroi-create-landing',
            array($this, 'render_create_landing_page')
        );

        // Mendaftarkan halaman tersembunyi untuk "Edit Landing Page"
        add_submenu_page(
            null,
            __('Edit Landing Page', 'tigerroi'),
            __('Edit Landing Page', 'tigerroi'),
            'manage_options',
            'tigerroi-edit-lp',
            array($this, 'render_edit_landing_page')
        );

        // Mendaftarkan halaman tersembunyi untuk "Edit Template Builder"
        add_submenu_page(
            null,
            'Edit Template',
            'Edit Template',
            'manage_options',
            'tigerroi-edit-tb',
            array($this, 'render_edit_template_builder_page')
        );
    }

    public function ajax_get_published_posts() {
        check_ajax_referer('ntb_get_articles_nonce', 'security');

        $count = isset($_POST['count']) ? intval($_POST['count']) : -1;

        $args = array(
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => $count,
            'fields'         => 'ids',
        );

        $post_ids = get_posts($args);
        $urls = [];

        if (!empty($post_ids)) {
            foreach ($post_ids as $post_id) {
                $urls[] = get_permalink($post_id);
            }
        }

        if (!empty($urls)) {
            wp_send_json_success($urls);
        } else {
            wp_send_json_error(['message' => 'Tidak ada artikel yang diterbitkan ditemukan.']);
        }

        wp_die();
    }

    public function setup_settings_api() {
        register_setting(
            'tigerroi_option_group',
            'tigerroi_settings',
            array($this, 'sanitize_settings')
        );
    }

    public function sanitize_settings($input) {
        return $input;
    }

    // Callback render halaman-halaman admin
    public function render_beranda_page() { require_once TIGERROI_PLUGIN_DIR . 'admin/views/Beranda/tigerroi-beranda.php'; }
    public function render_landing_page_page() { require_once TIGERROI_PLUGIN_DIR . 'admin/views/LandingPage/tigerroi-landing-page.php'; }
    public function render_create_landing_page() { require_once TIGERROI_PLUGIN_DIR . 'admin/views/LandingPage/tigerroi-create-landing.php'; }
    public function render_edit_landing_page() { require_once TIGERROI_PLUGIN_DIR . 'admin/views/LandingPage/tigerroi-edit-landing.php'; }
    public function render_template_builder_page() { require_once TIGERROI_PLUGIN_DIR . 'admin/views/Template/tigerroi-template-builder.php'; }
    public function render_edit_template_builder_page() { require_once TIGERROI_PLUGIN_DIR . 'admin/views/Template/tigerroi-edit-tb.php'; }
    public function render_settings_page() { require_once TIGERROI_PLUGIN_DIR . 'admin/views/Settings/tigerroi-settings.php'; }
    public function render_laporan_page() { require_once TIGERROI_PLUGIN_DIR . 'admin/views/Laporan/tigerroi-laporan.php'; }
    public function render_auto_post_page() { require_once TIGERROI_PLUGIN_DIR . 'admin/views/AutoPost/tigerroi-auto-post.php'; }
    public function render_lisensi_page() { require_once TIGERROI_PLUGIN_DIR . 'admin/views/Lisensi/tigerroi-lisensi.php'; }
    public function render_privacy_policy_page() { require_once TIGERROI_PLUGIN_DIR . 'admin/views/PrivacyPolicy/tigerroi-privacy-policy.php'; }
    public function render_maintenance_page() { require_once TIGERROI_PLUGIN_DIR . 'admin/views/Maintenance/tigerroi-maintenance.php'; }
    public function render_setting_sub_page() { require_once TIGERROI_PLUGIN_DIR . 'admin/views/Settings/tigerroi-sub-setting.php'; }
    public function render_pixel_cat_page() { require_once TIGERROI_PLUGIN_DIR . 'admin/views/PixelCat/tigerroi-pixel-cat.php'; }
    public function render_blacklist_page() { require_once TIGERROI_PLUGIN_DIR . 'admin/views/Laporan/tigerroi-laporan-blacklist.php'; }
}