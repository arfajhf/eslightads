<?php
if (!defined('ABSPATH')) exit;

/** TigerROI governor: request-time CTR snapshot, with the public dashboard as source. */
class TigerROI_CTR_Refresh {
    public const API_URL = 'https://devdash.eslightads.id/api/public/ctr-today';
    public const CHECK_SECONDS = 300;
    public const MIN_IMPRESSIONS = 50;
    public const CRON_HOOK = 'tigerroi_ctr_sync_event';
    public const BATCH_HOOK = 'tigerroi_ctr_sync_batch';

    public function __construct() {
        add_action('init', [$this, 'retire_background_polling']);
    }

    public function retire_background_polling(): void {
        // This governor reads on render, like TigerROI. Retire the former polling jobs.
        if (get_option('tigerroi_ctr_governor_migrated') === 'v1') return;
        wp_unschedule_hook(self::CRON_HOOK);
        wp_unschedule_hook(self::BATCH_HOOK);
        delete_option('tigerroi_ctr_sync_cursor');
        delete_option('tigerroi_ctr_sync_worker');
        update_option('tigerroi_ctr_governor_migrated', 'v1', false);
    }

    public static function mode(array $landing): string {
        return (string) ($landing['auto_refresh_option'] ?? 'auto_safe_ctr');
    }

    public static function default_status(string $host, string $slug): array {
        return ['subdomain' => $host, 'slug' => $slug, 'ctr_percent' => 0.0,
            'is_emergency' => false, 'status' => 'safe', 'impressions' => 0, 'clicks' => 0];
    }

    public static function validate(array $data, string $host, string $slug): ?array {
        if (($data['subdomain'] ?? null) !== $host || ($data['slug'] ?? null) !== $slug) return null;
        foreach (['ctr_percent', 'impressions', 'clicks'] as $key) {
            $n = $data[$key] ?? null;
            if ((!is_int($n) && !is_float($n)) || !is_finite((float) $n) || $n < 0) return null;
        }
        if ($data['ctr_percent'] > 100 || floor($data['impressions']) != $data['impressions']
            || floor($data['clicks']) != $data['clicks']) return null;
        // Same rule as TigerROI's primary RPC path. Dashboard status/timestamps are informational.
        $emergency = $data['impressions'] >= 50 && $data['ctr_percent'] >= 8.5;
        return ['subdomain' => $host, 'slug' => $slug, 'ctr_percent' => (float) $data['ctr_percent'],
            'is_emergency' => $emergency, 'status' => $emergency ? 'emergency' : 'safe',
            'impressions' => (int) $data['impressions'], 'clicks' => (int) $data['clicks']];
    }

    public static function get_status(string $slug = '', string $subdomain = ''): array {
        global $wpdb;
        if ($subdomain === '') $subdomain = $_SERVER['HTTP_HOST'] ?? wp_parse_url(home_url(), PHP_URL_HOST) ?? '';
        $host = strtolower(trim(preg_replace('/:\d+$/', '', $subdomain)));
        $slug = strtolower(trim($slug));
        $default = self::default_status($host, $slug);
        if ($host === '') return $default;
        $key = 'tgr_ctr_status_' . md5($host . '_' . $slug);
        $cached = get_transient($key);
        if (is_array($cached)) return $cached;
        $table = $wpdb->prefix . TIGERROI_DB_PREFIX . 'ctr_snapshots';
        // The reference admin badge asks for a subdomain without a slug. For the
        // one-subdomain/one-LP setup, resolve that badge from its persisted LP row.
        if ($slug === '') {
            $latest = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$table} WHERE subdomain = %s ORDER BY fetched_at DESC LIMIT 1", $host), ARRAY_A);
            $result = is_array($latest) && !empty($latest['slug']) ? self::get_status((string) $latest['slug'], $host) : $default;
            $result['slug'] = '';
            set_transient($key, $result, 300);
            return $result;
        }
        $identity = hash('sha256', $host . "\n" . $slug);
        $select = $wpdb->prepare("SELECT * FROM {$table} WHERE identity_hash = %s", $identity);
        $row = $wpdb->get_row($select, ARRAY_A);
        if (!is_array($row) || (int) $row['fetched_at'] <= time() - self::CHECK_SECONDS) {
            $response = wp_safe_remote_get(add_query_arg(['subdomain' => $host, 'slug' => $slug], self::API_URL),
                ['timeout' => 4, 'redirection' => 0, 'sslverify' => true, 'limit_response_size' => 32768,
                    'headers' => ['Accept' => 'application/json']]);
            $data = !is_wp_error($response) && wp_remote_retrieve_response_code($response) === 200
                ? json_decode(wp_remote_retrieve_body($response), true) : null;
            if (!is_array($data) || !isset($data['ctr_percent'])
                || ($data['subdomain'] ?? $host) !== $host || ($data['slug'] ?? $slug) !== $slug) {
                set_transient($key, $default, 300);
                return $default;
            }
            $saved = $wpdb->replace($table, [
                'identity_hash' => $identity, 'subdomain' => $host, 'slug' => $slug,
                'ctr_percent' => (float) $data['ctr_percent'], 'impressions' => (int) ($data['impressions'] ?? 0),
                'clicks' => (int) ($data['clicks'] ?? 0), 'ctr_status' => (string) ($data['ctr_status'] ?? 'safe'),
                'synced_at' => is_string($data['synced_at'] ?? null) ? $data['synced_at'] : '',
                'cached_until' => is_string($data['cached_until'] ?? null) ? $data['cached_until'] : '',
                'fetched_at' => time(),
            ], ['%s','%s','%s','%f','%d','%d','%s','%s','%s','%d']);
            if ($saved === false) {
                set_transient($key, $default, 300);
                return $default;
            }
            // The governor always consumes the persisted row, never the HTTP payload.
            $row = $wpdb->get_row($select, ARRAY_A);
        }
        if (!is_array($row)) { set_transient($key, $default, 300); return $default; }
        $ctr = floatval($row['ctr_percent']);
        $imp = intval($row['impressions'] ?? 0);
        $emergency = ($imp >= 50 && $ctr >= 8.5);
        $result = ['subdomain' => $row['subdomain'] ?? $host, 'slug' => $slug,
            'ctr_percent' => $ctr, 'is_emergency' => $emergency,
            'status' => $emergency ? 'emergency' : 'safe', 'impressions' => $imp,
            'clicks' => intval($row['clicks'] ?? 0)];
        set_transient($key, $result, 300);
        return $result;
    }

    /** Admin list only: one SQL read, with no endpoint call or cache mutation. */
    public static function saved_snapshots(array $slugs): array {
        global $wpdb;
        $host = $_SERVER['HTTP_HOST'] ?? wp_parse_url(home_url(), PHP_URL_HOST) ?? '';
        $host = strtolower(trim(preg_replace('/:\d+$/', '', $host)));
        $hashes = [];
        foreach ($slugs as $slug) {
            $slug = strtolower(trim((string) $slug));
            if ($slug !== '') $hashes[] = hash('sha256', $host . "\n" . $slug);
        }
        $hashes = array_values(array_unique($hashes));
        if ($host === '' || !$hashes) return [];
        $table = $wpdb->prefix . TIGERROI_DB_PREFIX . 'ctr_snapshots';
        $placeholders = implode(',', array_fill(0, count($hashes), '%s'));
        $rows = $wpdb->get_results($wpdb->prepare(
            "SELECT slug, ctr_percent, fetched_at FROM {$table} WHERE identity_hash IN ({$placeholders})", ...$hashes), ARRAY_A);
        $snapshots = [];
        foreach (is_array($rows) ? $rows : [] as $row) $snapshots[strtolower(trim($row['slug']))] = $row;
        return $snapshots;
    }

    public static function manual_range(array $landing): array {
        $parts = explode('-', (string) ($landing['timer_auto_refresh'] ?? '0'));
        $min = (int) $parts[0];
        $max = (int) end($parts);
        if ($min === 0 && $max === 0) return [0, 0];
        $min = max(5, $min);
        return [$min, max($min, $max)];
    }

    /** Same ordering as TigerROI's footer: test, auto governor, manual, off. */
    public static function policy(array $landing, array $snapshot, bool $test = false): array {
        $mode = self::mode($landing);
        $range = self::manual_range($landing);
        $ctr = (float) ($snapshot['ctr_percent'] ?? 0);
        $high = (float) ($landing['ctr_threshold_high'] ?? 9.0);
        if ($test) return ['range' => $range === [0, 0] ? [16, 20] : $range, 'reason' => 'test'];
        if ($mode === 'auto_safe_ctr') {
            $active = !empty($snapshot['is_emergency']) || $ctr >= $high;
            return ['range' => $active ? [10, 14] : [0, 0], 'reason' => $active ? 'emergency' : 'safe'];
        }
        if ($mode === 'on_load' || ($mode !== 'off' && $range !== [0, 0])) {
            return ['range' => $range === [0, 0] ? [16, 20] : $range, 'reason' => 'manual'];
        }
        return ['range' => [0, 0], 'reason' => 'off'];
    }

    public static function preview(string $slug, array $landing): array {
        $snapshot = self::get_status($slug);
        return ['snapshot' => $snapshot, 'policy' => self::policy($landing, $snapshot), 'cacheSeconds' => self::CHECK_SECONDS, 'thresholdHigh' => (float) ($landing['ctr_threshold_high'] ?? 9.0)];
    }
}
