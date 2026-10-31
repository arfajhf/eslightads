<?php
// Prevent direct access to this file
if (!defined('ABSPATH')) {
    exit;
}

class TigerROI_Security {
    public function __construct() {
        if (!TigerROI_Helpers::is_hide_login_on()) {
            return;
        }
        $this->register_hooks();
    }

    private function register_hooks() {
        // Aksi untuk mencegat request dan memblokir akses
        add_action('init', [$this, 'prevent_page_caching'], 0);
        add_action('parse_request', [$this, 'intercept_custom_login_page'], 0);
        add_action('login_init', [$this, 'block_default_login_access']);
        add_action('init', [$this, 'block_admin_for_logged_out']);

        // Filter untuk mengubah URL default WordPress
        add_filter('login_url', [$this, 'filter_login_url'], 10, 2);
        add_filter('logout_url', [$this, 'filter_logout_url'], 10, 2);
        add_filter('lostpassword_url', [$this, 'filter_lostpassword_url'], 10, 2);
        add_filter('login_headerurl', [$this, 'filter_login_header_url']);
        
        // Filter untuk URL form action saat login
        add_filter('site_url', [$this, 'filter_login_post_action_url'], 10, 3);
        add_filter('network_site_url', [$this, 'filter_login_post_action_url'], 10, 3);
    }

    public function prevent_page_caching() {
        if (!defined('DONOTCACHEPAGE')) {
            define('DONOTCACHEPAGE', true);
        }
    }

    public function intercept_custom_login_page($wp) {
        $target_path = wp_parse_url(home_url('/' . TigerROI_Helpers::get_login_slug() . '/'), PHP_URL_PATH);
        $current_path = rtrim(wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');

        if ($target_path !== $current_path . '/') return;

        // Trik untuk membuat WordPress berpikir kita sedang di wp-login.php
        remove_action('template_redirect', 'redirect_canonical');
        $_GET['tgrroi'] = '1';
        $GLOBALS['pagenow'] = 'wp-login.php';

        require_once ABSPATH . 'wp-login.php';
        exit;
    } 

    public function block_default_login_access() {
        // Izinkan jika ini adalah request logout atau request internal dari interceptor kita
        if (isset($_GET['action']) && $_GET['action'] === 'logout') return;
        if (isset($_GET['tgrroi']) && $_GET['tgrroi'] == '1') return;
        if (defined('DOING_CRON') && DOING_CRON) return;

        $this->execute_blocking_action();
    }

    public function block_admin_for_logged_out() {
        if (is_user_logged_in() || (defined('DOING_CRON') && DOING_CRON)) return;
        
        // Izinkan request AJAX
        $script = basename($_SERVER['SCRIPT_NAME'] ?? '');
        if ($script === 'admin-ajax.php') return;

        if (is_admin()) {
            $this->execute_blocking_action();
        }
    }

    public function filter_login_url($url, $redirect) {
        $new_url = home_url('/' . TigerROI_Helpers::get_login_slug() . '/');
        return $redirect ? add_query_arg('redirect_to', urlencode($redirect), $new_url) : $new_url;
    }

    public function filter_logout_url($logout_url, $redirect) {
        $url = home_url('/' . TigerROI_Helpers::get_login_slug() . '/');
        $url = add_query_arg(['action' => 'logout', '_wpnonce' => wp_create_nonce('log-out')], $url);
        return $redirect ? add_query_arg('redirect_to', urlencode($redirect), $url) : $url;
    }

    public function filter_lostpassword_url($lostpassword_url, $redirect) {
        $url = home_url('/' . TigerROI_Helpers::get_login_slug() . '/');
        $url = add_query_arg('action', 'lostpassword', $url);
        return $redirect ? add_query_arg('redirect_to', urlencode($redirect), $url) : $url;
    }

    public function filter_login_header_url() {
        return home_url('/' . TigerROI_Helpers::get_login_slug() . '/');
    } 

    public function filter_login_post_action_url($url, $path, $scheme) {
        if ($scheme === 'login_post' && $path === 'wp-login.php') {
            return home_url('/' . TigerROI_Helpers::get_login_slug() . '/');
        }
        return $url;
    }

    private function execute_blocking_action() {
        $action = TigerROI_Helpers::get_option('aksi_login', '403');
        
        nocache_headers();
        switch ($action) {
            case '404':
                status_header(404);
                wp_die('Not Found', 'Not Found', ['response' => 404]);
                break;
            case 'redirect':
                wp_safe_redirect(home_url('/'), 302);
                exit;
            default: // 403 Forbidden
                status_header(403);
                wp_die('Forbidden', 'Forbidden', ['response' => 403]);
                break;
        }
    }
}