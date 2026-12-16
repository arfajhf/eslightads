<?php

if (!defined('ABSPATH')) {
    exit;
}

class TigerROI_Settings_Service
{

    const ADS_INT = [
        'opacity',
        'jumlah_iklan',
        'margin_top',
        'margin_bottom',
        'refresh_blank',
        'sembunyikan_vinyet',
        'sembunyikan_anchor',
        'sembunyikan_elemen_blank',
        'tampilkan_close_ads',
        'auto_scroll',
        'interval_durasi',
    ];

    const ADS_TEXT = [
        'id_publisher',
        'mode_tampilan',
        'posisi',
        'jenis_pengalihan',
        'akses_lokasi_mode',
        'akses_asn_mode',
        'detektor_perangkat',
        'simpan_log',
        'simpan_durasi',
    ];

    const ADS_TEXTAREA = [
        'blokir_ip_address',
        'akses_asn_list',
    ];

    const ADS_ADCODE = [
        'kode_iklan_1',
        'kode_iklan_2',
        'kode_iklan_3',
        'kode_iklan_4',
        'kode_iklan_5',
    ];

    private static function ads_table(): string
    {
        global $wpdb;
        return $wpdb->prefix . TIGERROI_DB_PREFIX . 'ads_settings';
    }

    public static function get_ads(): array
    {
        global $wpdb;
        $table = self::ads_table();
        $row = $wpdb->get_row("SELECT * FROM {$table} LIMIT 1", ARRAY_A);
        if (!is_array($row)) {
            return [];
        }

        foreach (self::ADS_ADCODE as $col) {
            if (isset($row[$col])) {
                $row[$col] = TigerROI_Helpers::maybe_b64_decode($row[$col]);
            }
        }

        if (isset($row['akses_lokasi_countries'])) {
            $countries = json_decode((string) $row['akses_lokasi_countries'], true);
            $row['akses_lokasi_countries'] = is_array($countries) ? $countries : [];
        }

        return $row;
    }

    public static function save_ads(array $data): array
    {
        global $wpdb;
        $table = self::ads_table();
        $clean = [];

        foreach (self::ADS_INT as $col) {
            if (array_key_exists($col, $data)) {
                $clean[$col] = absint($data[$col]);
            }
        }

        foreach (self::ADS_TEXT as $col) {
            if (array_key_exists($col, $data)) {
                $clean[$col] = sanitize_text_field((string) $data[$col]);
            }
        }

        foreach (self::ADS_TEXTAREA as $col) {
            if (array_key_exists($col, $data)) {
                $clean[$col] = sanitize_textarea_field((string) $data[$col]);
            }
        }

        foreach (self::ADS_ADCODE as $col) {
            if (array_key_exists($col, $data)) {
                $clean[$col] = base64_encode((string) $data[$col]);
            }
        }

        if (array_key_exists('akses_lokasi_countries', $data)) {
            $countries = is_array($data['akses_lokasi_countries']) ? $data['akses_lokasi_countries'] : [];
            $clean['akses_lokasi_countries'] = wp_json_encode(array_map('sanitize_text_field', $countries));
        }

        if (empty($clean)) {
            return ['ok' => false, 'msg' => 'Tidak ada field valid untuk disimpan.'];
        }

        $existing_id = $wpdb->get_var("SELECT id FROM {$table} LIMIT 1");
        if (!$existing_id) {
            $clean['id'] = 1;
            $result = $wpdb->insert($table, $clean);
        } else {
            $result = $wpdb->update($table, $clean, ['id' => $existing_id]);
        }

        wp_cache_delete('all_settings', 'tigerroi');

        if ($result === false) {
            return ['ok' => false, 'msg' => $wpdb->last_error ?: 'Gagal menyimpan ke database.'];
        }

        return ['ok' => true];
    }

    public static function get_header_footer(): array
    {
        $settings = get_option('tigerroi_settings', []);
        return [
            'header_code' => (string) ($settings['header_code'] ?? ''),
            'footer_code' => (string) ($settings['footer_code'] ?? ''),
        ];
    }

    public static function save_header_footer(array $data): array
    {
        $settings = get_option('tigerroi_settings', []);
        if (array_key_exists('header_code', $data)) {
            $settings['header_code'] = (string) $data['header_code'];
        }
        if (array_key_exists('footer_code', $data)) {
            $settings['footer_code'] = (string) $data['footer_code'];
        }

        update_option('tigerroi_settings', $settings);
        TigerROI_Helpers::clear_settings_cache();

        return ['ok' => true];
    }

    const CMP_ON_POLICY = 'strict-origin-when-cross-origin';

    public static function get_cmp(): array
    {
        $settings = get_option('tigerroi_settings', []);
        return [
            'cmp_enabled' => ($settings['cmp_referrer_policy'] ?? '') === self::CMP_ON_POLICY,
            'cmp_code' => (string) ($settings['cmp_code'] ?? ''),
        ];
    }

    public static function save_cmp(array $data): array
    {
        $settings = get_option('tigerroi_settings', []);

        if (array_key_exists('cmp_referrer_policy', $data)) {
            return ['ok' => false, 'msg' => 'cmp_referrer_policy tidak bisa diatur lewat API — pakai `cmp_enabled` (bool). Nilai lain hanya lewat kanal override.'];
        }

        if (array_key_exists('cmp_code', $data)) {
            if (!is_string($data['cmp_code'])) {
                return ['ok' => false, 'msg' => 'cmp_code harus berupa string.'];
            }
            $settings['cmp_code'] = (string) $data['cmp_code'];
        }

        if (array_key_exists('cmp_enabled', $data)) {
            $enabled = filter_var($data['cmp_enabled'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($enabled === null) {
                return ['ok' => false, 'msg' => 'cmp_enabled harus boolean (true/false).'];
            }
            $settings['cmp_referrer_policy'] = $enabled ? self::CMP_ON_POLICY : '';
        }

        update_option('tigerroi_settings', $settings);
        TigerROI_Helpers::clear_settings_cache();

        return ['ok' => true];
    }

    const SECURITY_KEYS = [
        'test_mode_behaviour',
        'vi_gate_enabled',
        'video_adclick_resume',
        'video_randpos_enabled',
        'video_randpos_top',
        'video_randpos_bottom',
        'video_randpos_interval',
        'video_randpos_busy_block_ms',
        'gpt_sizes',
    ];

    public static function get_security(): array
    {
        $settings = get_option('tigerroi_settings', []);
        if (!is_array($settings)) {
            $settings = [];
        }

        return [
            'test_mode_behaviour' => in_array($settings['test_mode_behaviour'] ?? '', ['bypass', 'respect_behaviour'], true) ? $settings['test_mode_behaviour'] : 'bypass',
            'vi_gate_enabled' => !isset($settings['vi_gate_enabled']) || !empty($settings['vi_gate_enabled']),
            'video_adclick_resume' => !isset($settings['video_adclick_resume']) || !empty($settings['video_adclick_resume']),
            'video_randpos_enabled' => !isset($settings['video_randpos_enabled']) || !empty($settings['video_randpos_enabled']),
            'video_randpos_top' => max(0, min(100, intval($settings['video_randpos_top'] ?? 10))),
            'video_randpos_bottom' => max(0, min(100, intval($settings['video_randpos_bottom'] ?? 10))),
            'video_randpos_interval' => TigerROI_Helpers::sanitize_range($settings['video_randpos_interval'] ?? ''),
            'video_randpos_busy_block_ms' => max(0, min(3000, intval($settings['video_randpos_busy_block_ms'] ?? 0))),
            'gpt_sizes' => TigerROI_Helpers::sanitize_sizes($settings['gpt_sizes'] ?? ''),
        ];
    }

    public static function save_security(array $data): array
    {
        $settings = get_option('tigerroi_settings', []);
        if (!is_array($settings)) {
            $settings = [];
        }

        $unknown = array_diff(array_keys($data), self::SECURITY_KEYS);
        if (!empty($unknown)) {
            return ['ok' => false, 'msg' => 'Field tidak dikenal: ' . implode(', ', $unknown) . '. Field yang valid: ' . implode(', ', self::SECURITY_KEYS) . '.'];
        }

        if (empty($data)) {
            return ['ok' => false, 'msg' => 'Tidak ada field valid untuk disimpan.'];
        }

        $clean = [];

        if (array_key_exists('test_mode_behaviour', $data)) {
            if (!in_array($data['test_mode_behaviour'], ['bypass', 'respect_behaviour'], true)) {
                return ['ok' => false, 'msg' => 'test_mode_behaviour harus "bypass" atau "respect_behaviour".'];
            }
            $clean['test_mode_behaviour'] = $data['test_mode_behaviour'];
        }

        foreach (['vi_gate_enabled', 'video_adclick_resume', 'video_randpos_enabled'] as $key) {
            if (array_key_exists($key, $data)) {
                $val = filter_var($data[$key], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                if ($val === null) {
                    return ['ok' => false, 'msg' => $key . ' harus boolean (true/false).'];
                }
                $clean[$key] = $val ? 1 : 0;
            }
        }

        foreach (['video_randpos_top', 'video_randpos_bottom'] as $key) {
            if (array_key_exists($key, $data)) {
                if (!is_numeric($data[$key]) || intval($data[$key]) != $data[$key]) {
                    return ['ok' => false, 'msg' => $key . ' harus bilangan bulat 0–100.'];
                }
                $val = intval($data[$key]);
                if ($val < 0 || $val > 100) {
                    return ['ok' => false, 'msg' => $key . ' di luar rentang 0–100 (dikirim: ' . $val . ').'];
                }
                $clean[$key] = $val;
            }
        }

        if (array_key_exists('video_randpos_interval', $data)) {
            $val = is_int($data['video_randpos_interval'])
                ? (string) $data['video_randpos_interval']
                : (is_string($data['video_randpos_interval']) ? trim($data['video_randpos_interval']) : null);

            if ($val === null) {
                return ['ok' => false, 'msg' => 'video_randpos_interval harus string "20" atau "10-30" (0 = mati).'];
            }
            if ($val === '') {
                $val = '0';
            }
            if (!preg_match('/^(\d{1,3})(?:-(\d{1,3}))?$/', $val, $matches)) {
                return ['ok' => false, 'msg' => 'video_randpos_interval harus berbentuk "20" atau "10-30" (0 = mati).'];
            }

            $min = (int) $matches[1];
            $max = isset($matches[2]) && $matches[2] !== '' ? (int) $matches[2] : $min;
            if ($min > 60 || $max > 60) {
                return ['ok' => false, 'msg' => 'video_randpos_interval maksimal 60 detik per sisi.'];
            }
            if ($min > $max) {
                return ['ok' => false, 'msg' => 'video_randpos_interval terbalik — batas bawah harus <= batas atas.'];
            }
            $clean['video_randpos_interval'] = TigerROI_Helpers::sanitize_range($val);
        }

        if (array_key_exists('video_randpos_busy_block_ms', $data)) {
            $key = 'video_randpos_busy_block_ms';
            if (!is_numeric($data[$key]) || intval($data[$key]) != $data[$key]) {
                return ['ok' => false, 'msg' => $key . ' harus bilangan bulat 0-3000 (ms, 0 = mati).'];
            }
            $val = intval($data[$key]);
            if ($val < 0 || $val > 3000) {
                return ['ok' => false, 'msg' => $key . ' di luar rentang 0-3000 ms (dikirim: ' . $val . ').'];
            }
            $clean[$key] = $val;
        }

        if (array_key_exists('gpt_sizes', $data)) {
            if (!is_string($data['gpt_sizes'])) {
                return ['ok' => false, 'msg' => 'gpt_sizes harus string, mis. "320x480,300x250" ("" = pakai daftar bawaan situs).'];
            }
            $val = trim($data['gpt_sizes']);
            if ($val === '') {
                $clean['gpt_sizes'] = '';
            } else {
                $sanitized = TigerROI_Helpers::sanitize_sizes($val);
                if ($sanitized === '') {
                    return ['ok' => false, 'msg' => 'gpt_sizes tidak valid. Format "LEBARxTINGGI" dipisah koma (atau "fluid"), maksimal 20 ukuran, tiap sisi 20–2000 px. Kirim "" untuk memakai daftar bawaan situs.'];
                }
                $clean['gpt_sizes'] = $sanitized;
            }
        }

        $settings = array_merge($settings, $clean);
        update_option('tigerroi_settings', $settings);
        TigerROI_Helpers::clear_settings_cache();

        return ['ok' => true];
    }

    public static function get_behaviour(): array
    {
        $helpers_settings = TigerROI_Helpers::get_settings();
        $option_settings = get_option('tigerroi_settings', []);

        return [
            'behaviour_detection' => (bool) $helpers_settings['behaviour_detection'],
            'behaviour_durasi' => (int) $helpers_settings['behaviour_durasi'],
            'behaviour_durasi_unit' => $helpers_settings['behaviour_durasi_unit'],
            'behaviour_lolos' => (int) $helpers_settings['behaviour_lolos'],
            'behaviour_batas' => (int) $helpers_settings['behaviour_batas'],
            'behaviour_action' => $helpers_settings['behaviour_action'],
            'behaviour_redirect_url' => $helpers_settings['behaviour_redirect_url'],
            'behaviour_delay_enabled' => (bool) $helpers_settings['behaviour_delay_enabled'],
            'behaviour_delay_seconds' => (int) $helpers_settings['behaviour_delay_seconds'],
            'behaviour_delay_scope' => $helpers_settings['behaviour_delay_scope'],
            'behaviour_cover_after' => (int) ($option_settings['behaviour_cover_after'] ?? 3),
        ];
    }

    public static function save_behaviour(array $data): array
    {
        $settings = get_option('tigerroi_settings', []);

        if (array_key_exists('behaviour_detection', $data)) {
            $settings['behaviour_detection'] = !empty($data['behaviour_detection']) ? 1 : 0;
        }
        if (array_key_exists('behaviour_durasi', $data)) {
            $settings['behaviour_durasi'] = max(1, intval($data['behaviour_durasi']));
        }
        if (array_key_exists('behaviour_durasi_unit', $data) && in_array($data['behaviour_durasi_unit'], ['menit', 'jam', 'hari', 'bulan'], true)) {
            $settings['behaviour_durasi_unit'] = $data['behaviour_durasi_unit'];
        }
        if (array_key_exists('behaviour_lolos', $data)) {
            $settings['behaviour_lolos'] = max(0, intval($data['behaviour_lolos']));
        }
        if (array_key_exists('behaviour_batas', $data)) {
            $settings['behaviour_batas'] = max(0, intval($data['behaviour_batas']));
        }
        if (array_key_exists('behaviour_action', $data) && in_array($data['behaviour_action'], ['hide_ads', 'cover_ads', 'redirect'], true)) {
            $settings['behaviour_action'] = $data['behaviour_action'];
        }
        if (array_key_exists('behaviour_redirect_url', $data)) {
            $settings['behaviour_redirect_url'] = esc_url_raw((string) $data['behaviour_redirect_url']);
        }
        if (array_key_exists('behaviour_delay_enabled', $data)) {
            $settings['behaviour_delay_enabled'] = !empty($data['behaviour_delay_enabled']) ? 1 : 0;
        }
        if (array_key_exists('behaviour_delay_seconds', $data)) {
            $settings['behaviour_delay_seconds'] = max(1, intval($data['behaviour_delay_seconds']));
        }
        if (array_key_exists('behaviour_delay_scope', $data) && in_array($data['behaviour_delay_scope'], ['repeat', 'all'], true)) {
            $settings['behaviour_delay_scope'] = $data['behaviour_delay_scope'];
        }
        if (array_key_exists('behaviour_cover_after', $data)) {
            $settings['behaviour_cover_after'] = max(0, intval($data['behaviour_cover_after']));
        }

        update_option('tigerroi_settings', $settings);
        TigerROI_Helpers::clear_settings_cache();

        return ['ok' => true];
    }

    private static function landings_table(): string
    {
        global $wpdb;
        return $wpdb->prefix . TIGERROI_DB_PREFIX . 'landings';
    }

    public static function get_landings(): array
    {
        global $wpdb;
        $table = self::landings_table();
        $rows = $wpdb->get_results(
            "SELECT id, slug, title, status, template_file FROM {$table} ORDER BY id DESC",
            ARRAY_A
        );
        return is_array($rows) ? $rows : [];
    }

    public static function get_landing(int $id = 0, string $slug = ''): ?array
    {
        global $wpdb;
        $table = self::landings_table();

        if ($id > 0) {
            $row = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$table} WHERE id = %d", $id), ARRAY_A);
        } elseif ($slug !== '') {
            $row = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$table} WHERE slug = %s", $slug), ARRAY_A);
        } else {
            return null;
        }

        return is_array($row) ? $row : null;
    }

    public static function save_landing(array $data, string &$error = ''): ?int
    {
        global $wpdb;
        require_once TIGERROI_PLUGIN_DIR . 'api/landing_page/template.landing.php';

        $id = isset($data['id']) ? intval($data['id']) : 0;
        if ($id > 0) {
            $existing = self::get_landing($id);
            if (!$existing) {
                $error = 'Landing tidak ditemukan.';
                return null;
            }
            $merged = array_merge($existing, $data);
        } else {
            $merged = $data;
        }

        $slug = sanitize_title($merged['slug'] ?? '');
        if ($slug === '') {
            $error = 'slug wajib diisi.';
            return null;
        }

        $template = new Template($wpdb);
        if ($id > 0) {
            if ($template->isSlugTakenByAnother($slug, $id)) {
                $error = "slug '{$slug}' sudah dipakai landing lain.";
                return null;
            }
        } else {
            if ($template->isSlugExists($slug)) {
                $error = "slug '{$slug}' sudah dipakai.";
                return null;
            }
        }

        self::map_landing($template, $merged, $slug);

        if ($id > 0) {
            $template->id = $id;
            $success = $template->update();
        } else {
            $success = $template->create();
        }

        if (!$success) {
            $error = $wpdb->last_error ?: 'Gagal menyimpan landing.';
            return null;
        }

        wp_cache_delete('all_landings', 'tigerroi');
        return $id > 0 ? $id : (int) $template->id;
    }

    const LANDING_ASSET_BASE = 'https://tigerroi.com'; #harus di ubah dengan Video Hard
    const LANDING_VIDEO_COUNT = 120;
    const LANDING_IMAGE_COUNT = 30;
    const LANDING_POST_COUNT = 100;

    const LANDING_PRESET_FIELDS = [
        'slug',
        'status',
        'title',
        'title_option',
        'description',
        'description_option',
        'inject_keywords',
        'template_file',
        'template_name',
        'redirect_post_option',
        'timer_auto_refresh',
        'auto_refresh_option',
        'ctr_threshold_high',
        'ctr_threshold_low',
        'protect_elementor',
        'referrer_option',
        'device_view',
        'videos_floating_option',
        'timer_auto_pause_video',
        'cloaking_url',
        'post_urls',
        'video_urls',
        'universal_image_urls',
        'landing_image_urls',
        'number_images_displayed',
        'custom_html',
        'parameter_key',
        'parameter_value',
        'custom_template_builder',
        'random_template_method',
        'random_template_file',
        'random_template_file_afs',
        'max_refresh',
    ];

    public static function landing_default_video_urls(int $count = self::LANDING_VIDEO_COUNT): array
    {
        $urls = [];
        for ($i = 1; $i <= $count; $i++) {
            $urls[] = self::LANDING_ASSET_BASE . '/m3u8/xx' . $i . '/master.m3u8';
        }
        return $urls;
    }

    public static function landing_default_image_urls(int $count = self::LANDING_IMAGE_COUNT): array
    {
        $urls = [];
        for ($i = 1; $i <= $count; $i++) {
            $urls[] = self::LANDING_ASSET_BASE . '/pictures/' . str_pad((string) $i, 2, '0', STR_PAD_LEFT) . '.webp';
        }
        return $urls;
    }

    public static function landing_published_post_urls(int $count = self::LANDING_POST_COUNT): array
    {
        if ($count === 0) {
            return [];
        }

        $posts = get_posts([
            'post_type' => 'post',
            'post_status' => 'publish',
            'posts_per_page' => $count > 0 ? $count : -1,
            'fields' => 'ids',
        ]);

        $urls = [];
        foreach ((array) $posts as $post_id) {
            $perm = get_permalink($post_id);
            if ($perm) {
                $urls[] = $perm;
            }
        }
        return $urls;
    }

    private static function random_letters(int $length): string
    {
        $alphabet = 'abcdefghijklmnopqrstuvwxyz';
        $result = '';
        for ($i = 0; $i < $length; $i++) {
            $result .= $alphabet[wp_rand(0, 25)];
        }
        return $result;
    }

    public static function landing_generate_unique_slug(): string
    {
        global $wpdb;
        $table = self::landings_table();
        $chars = '0123456789abcdefghijklmnopqrstuvwxyz';

        for ($attempt = 0; $attempt < 50; $attempt++) {
            $slug = '';
            for ($i = 0; $i < 8; $i++) {
                $slug .= $chars[wp_rand(0, 35)];
            }

            $exists = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$table} WHERE slug = %s", $slug));
            if (empty($exists)) {
                return $slug;
            }
        }

        return 'lp-' . time() . '-' . wp_rand(100, 999);
    }

    public static function landing_create_defaults(int $post_count = self::LANDING_POST_COUNT): array
    {
        return [
            'slug' => self::landing_generate_unique_slug(),
            'status' => '1',
            'title' => 'Watch Now Videos',
            'title_option' => 'auto',
            'description_option' => 'custom',
            'description' => '',
            'inject_keywords' => '',
            'template_file' => 'UniversalLongScreenshot',
            'template_name' => 'Universal (Long screenshot)',
            'custom_template_builder' => '[]',
            'random_template_method' => 'random',
            'random_template_file' => '[]',
            'random_template_file_afs' => '[]',
            'redirect_post_option' => 'custom',
            'cloaking_url' => '',
            'referrer_option' => 'off',
            'device_view' => 'ponsel',
            'auto_refresh_option' => 'auto_safe_ctr',
            'ctr_threshold_high' => 9.0,
            'ctr_threshold_low' => 5.0,
            'protect_elementor' => 'off',
            'videos_floating_option' => 'on',
            'timer_auto_pause_video' => '10-30',
            'timer_auto_refresh' => '0-0',
            'max_refresh' => 3,
            'post_urls' => implode("\n", self::landing_published_post_urls($post_count)),
            'video_urls' => self::landing_default_video_urls(),
            'universal_image_urls' => self::landing_default_image_urls(),
            'landing_image_urls' => '',
            'number_images_displayed' => 10,
            'custom_html' => '',
            'parameter_key' => self::random_letters(6),
            'parameter_value' => self::random_letters(4),
        ];
    }

    public static function create_landing_preset(array $data = [], string &$error = ''): ?int
    {
        $post_count = array_key_exists('post_count', $data) ? intval($data['post_count']) : self::LANDING_POST_COUNT;
        $clean = self::landing_create_defaults($post_count);

        foreach (self::LANDING_PRESET_FIELDS as $field) {
            if (array_key_exists($field, $data)) {
                $clean[$field] = $data[$field];
            }
        }

        if (is_array($clean['post_urls'])) {
            $clean['post_urls'] = implode("\n", $clean['post_urls']);
        }

        if (trim((string) $clean['slug']) === '') {
            $clean['slug'] = self::landing_generate_unique_slug();
        }

        unset($clean['id']);
        return self::save_landing($clean, $error);
    }

    private static function resolve_landing_id(array $data): int
    {
        if (isset($data['id']) && intval($data['id']) > 0) {
            $landing = self::get_landing(intval($data['id']));
            return $landing ? (int) $landing['id'] : -1;
        }

        if (isset($data['slug']) && trim((string) $data['slug']) !== '') {
            $landing = self::get_landing(0, sanitize_title((string) $data['slug']));
            return $landing ? (int) $landing['id'] : -1;
        }

        return 0;
    }

    public static function update_landing(array $data, string &$error = ''): ?int
    {
        $id = self::resolve_landing_id($data);
        if ($id === 0) {
            $error = 'Wajib menyertakan id atau slug landing yang akan diupdate.';
            return null;
        }
        if ($id < 0) {
            $error = 'Landing tidak ditemukan.';
            return null;
        }

        $by_slug_only = !(isset($data['id']) && intval($data['id']) > 0);
        $clean = ['id' => $id];

        foreach (self::LANDING_PRESET_FIELDS as $field) {
            if (array_key_exists($field, $data)) {
                if ($field === 'slug' && $by_slug_only) {
                    continue;
                }
                $clean[$field] = $data[$field];
            }
        }

        if (isset($data['new_slug']) && trim((string) $data['new_slug']) !== '') {
            $clean['slug'] = $data['new_slug'];
        }

        if (is_array($clean['post_urls'] ?? null)) {
            $clean['post_urls'] = implode("\n", $clean['post_urls']);
        }

        if (count($clean) === 1) {
            $error = 'Tidak ada field yang diubah.';
            return null;
        }

        return self::save_landing($clean, $error);
    }

    public static function delete_landing(int $id): bool
    {
        global $wpdb;
        if ($id <= 0) {
            return false;
        }

        $deleted = $wpdb->delete(self::landings_table(), ['id' => $id], ['%d']);
        if ($deleted) {
            wp_cache_delete('all_landings', 'tigerroi');
        }

        return (bool) $deleted;
    }

    public static function delete_landings(array $identifiers): array
    {
        $deleted = [];
        $not_found = [];

        foreach ($identifiers as $id_or_slug) {
            if (is_numeric($id_or_slug)) {
                $id = intval($id_or_slug);
                $landing = $id > 0 ? self::get_landing($id) : null;
            } else {
                $landing = self::get_landing(0, sanitize_title((string) $id_or_slug));
            }

            if (!$landing) {
                $not_found[] = $id_or_slug;
            } else {
                if (self::delete_landing((int) $landing['id'])) {
                    $deleted[] = (int) $landing['id'];
                } else {
                    $not_found[] = $id_or_slug;
                }
            }
        }

        return ['deleted' => $deleted, 'not_found' => $not_found];
    }

    private static function json_field($value): string
    {
        if (is_array($value)) {
            return (string) wp_json_encode($value, JSON_UNESCAPED_SLASHES);
        }
        return (string) $value;
    }

    private static function map_landing(Template $template, array $data, string $slug): void
    {
        $template->slug = $slug;
        $template->status = sanitize_text_field((string) ($data['status'] ?? '1'));
        $template->title = isset($data['title']) ? sanitize_text_field($data['title']) : '';
        $template->title_option = sanitize_text_field((string) ($data['title_option'] ?? 'manual'));
        $template->description = isset($data['description']) ? htmlspecialchars(strip_tags((string) $data['description']), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false) : '';
        $template->inject_keywords = sanitize_textarea_field((string) ($data['inject_keywords'] ?? ''));
        $template->description_option = sanitize_text_field((string) ($data['description_option'] ?? 'custom'));
        $template->template_file = sanitize_text_field((string) ($data['template_file'] ?? ''));
        $template->template_name = sanitize_text_field((string) ($data['template_name'] ?? ''));
        $template->redirect_post_option = sanitize_text_field((string) ($data['redirect_post_option'] ?? 'custom'));
        $template->timer_auto_refresh = sanitize_text_field((string) ($data['timer_auto_refresh'] ?? '0'));
        $template->auto_refresh_option = sanitize_text_field((string) ($data['auto_refresh_option'] ?? ''));
        $template->ctr_threshold_high = floatval($data['ctr_threshold_high'] ?? 9.0);
        $template->ctr_threshold_low = floatval($data['ctr_threshold_low'] ?? 5.0);
        $template->protect_elementor = sanitize_text_field((string) ($data['protect_elementor'] ?? ''));
        $template->referrer_option = sanitize_text_field((string) ($data['referrer_option'] ?? ''));
        $template->device_view = sanitize_text_field((string) ($data['device_view'] ?? 'ponsel'));
        $template->videos_floating_option = sanitize_text_field((string) ($data['videos_floating_option'] ?? ''));
        $template->timer_auto_pause_video = sanitize_text_field((string) ($data['timer_auto_pause_video'] ?? '0'));
        $template->cloaking_url = esc_url_raw((string) ($data['cloaking_url'] ?? ''));
        $template->post_urls = sanitize_textarea_field((string) ($data['post_urls'] ?? ''));
        $template->video_urls = self::json_field($data['video_urls'] ?? '[]');
        $template->universal_image_urls = self::json_field($data['universal_image_urls'] ?? '[]');
        $template->landing_image_urls = self::json_field($data['landing_image_urls'] ?? '[]');
        $template->number_images_displayed = intval($data['number_images_displayed'] ?? 0);
        $template->custom_html = (string) ($data['custom_html'] ?? '');
        $template->parameter_key = sanitize_text_field((string) ($data['parameter_key'] ?? ''));
        $template->parameter_value = sanitize_text_field((string) ($data['parameter_value'] ?? ''));
        $template->custom_template_builder = self::json_field($data['custom_template_builder'] ?? '[]');
        $template->random_template_method = sanitize_text_field((string) ($data['random_template_method'] ?? 'random'));
        $template->random_template_file = self::json_field($data['random_template_file'] ?? '[]');
        $template->random_template_file_afs = self::json_field($data['random_template_file_afs'] ?? '[]');
        $template->max_refresh = intval($data['max_refresh'] ?? 3);
    }
}