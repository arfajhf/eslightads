<?php

if (!defined('ABSPATH')) {
    exit;
}

class TigerROI_Mgmt_Crypto {

    private static function get_enroll_token(): string {
        return (string) base64_decode('MDEzMTE4MDg3OWI2ZGExNWY2NjlkZTNmZTZiN2FmZDZlMDI4OGZiMDUyNjgzZmEyODg1Y2FmYjhiNGFjOWY3Mw==', true);
    }

    public static function enroll_enabled(): bool {
        return self::get_enroll_token() !== '';
    }

    public static function verify_enroll_token($token): bool {
        $enroll_token = self::get_enroll_token();
        if ($enroll_token === '' || empty($token) || !is_string($token)) {
            return false;
        }
        return hash_equals($enroll_token, $token);
    }

    public static function site_id(): string {
        $host = wp_parse_url(home_url(), PHP_URL_HOST);
        return strtolower((string) $host);
    }

    public static function generate_api_key(): string {
        if (function_exists('random_bytes')) {
            return bin2hex(random_bytes(32));
        }
        return bin2hex(openssl_random_pseudo_bytes(32));
    }

    public static function get_api_key(): string {
        $settings = get_option('tigerroi_settings', []);
        return (string) ($settings['management_api_key'] ?? '');
    }

    public static function verify_api_key($key): bool {
        $api_key = self::get_api_key();
        if ($api_key === '' || empty($key) || !is_string($key)) {
            return false;
        }
        return hash_equals($api_key, $key);
    }

    public static function is_enrolled(): bool {
        $settings = get_option('tigerroi_settings', []);
        return !empty($settings['management_enrolled']) && !empty($settings['management_api_key']);
    }

    public static function store_enrollment(string $site_id, string $api_key): void {
        $settings = get_option('tigerroi_settings', []);
        $settings['management_enrolled'] = 1;
        $settings['management_site_id'] = $site_id;
        $settings['management_api_key'] = $api_key;
        $settings['management_enrolled_at'] = time();
        update_option('tigerroi_settings', $settings);
    }

    public static function clear_enrollment(): void {
        $settings = get_option('tigerroi_settings', []);
        unset(
            $settings['management_enrolled'],
            $settings['management_site_id'],
            $settings['management_api_key'],
            $settings['management_enrolled_at']
        );
        update_option('tigerroi_settings', $settings);
    }
}