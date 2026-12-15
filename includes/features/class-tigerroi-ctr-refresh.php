<?php
if (!defined('ABSPATH')) exit;

/** Server-side CTR feed. The browser receives a decision, never the upstream URL. */
class TigerROI_CTR_Refresh {
    public const API_URL = 'https://dash.eslightads.id/api/public/ctr-today';
    public const CHECK_SECONDS = 600;
    public const MIN_IMPRESSIONS = 50;
    public const CRON_HOOK = 'tigerroi_ctr_sync_event';
    public const BATCH_HOOK = 'tigerroi_ctr_sync_batch';
    private const CURSOR_OPTION = 'tigerroi_ctr_sync_cursor';
    private const WORKER_LOCK = 'tigerroi_ctr_sync_worker';
    private const BATCH_SIZE = 5;

    public function __construct() {
        add_action('rest_api_init', [$this, 'register_routes']);
        add_filter('cron_schedules', [$this, 'cron_schedules']);
        add_action('init', [$this, 'ensure_schedule']);
        add_action(self::CRON_HOOK, [$this, 'run_scheduled_sync']);
        add_action(self::BATCH_HOOK, [$this, 'run_scheduled_batch']);
    }

    public function cron_schedules(array $schedules): array {
        $schedules['tigerroi_ctr_ten_minutes'] = ['interval' => self::CHECK_SECONDS, 'display' => 'CTR: setiap 10 menit'];
        return $schedules;
    }

    public function ensure_schedule(): void {
        if (!wp_next_scheduled(self::CRON_HOOK)) {
            // Unix boundaries also align with :00/:10/:20 in Asia/Jakarta.
            $now = time();
            $next = $now - ($now % self::CHECK_SECONDS) + self::CHECK_SECONDS;
            wp_schedule_event($next, 'tigerroi_ctr_ten_minutes', self::CRON_HOOK);
        }
    }

    public function run_scheduled_sync(): void {
        // Finish an existing scan before starting another; never build parallel queues.
        if (!wp_next_scheduled(self::BATCH_HOOK)) $this->run_scheduled_batch();
    }

    public function run_scheduled_batch(): void {
        global $wpdb;
        $now = time();
        $previous = get_option(self::WORKER_LOCK, '');
        if (is_string($previous) && $previous !== '' && (int) $previous < $now) self::unlock(self::WORKER_LOCK, $previous);
        $owner = ($now + 45) . ':' . wp_generate_uuid4();
        if (!add_option(self::WORKER_LOCK, $owner, '', false)) return;
        try {
            $cursor = max(0, (int) get_option(self::CURSOR_OPTION, 0));
            $table = $wpdb->prefix . TIGERROI_DB_PREFIX . 'landings';
            $rows = $wpdb->get_results($wpdb->prepare(
                "SELECT id, slug FROM {$table} WHERE id > %d AND status = 1 AND slug <> '' ORDER BY id ASC LIMIT %d",
                $cursor, self::BATCH_SIZE + 1
            ), ARRAY_A);
            if (!is_array($rows) || $wpdb->last_error !== '') return;
            foreach (array_slice($rows, 0, self::BATCH_SIZE) as $row) {
                wp_cache_delete(self::WORKER_LOCK, 'options');
                if (get_option(self::WORKER_LOCK, '') !== $owner) return;
                $slug = $row['slug'] ?? null;
                if (is_string($slug) && $slug !== '' && strlen($slug) <= 200) {
                    $result = self::decision($slug, true);
                    if (($result['reason'] ?? '') === 'checking') {
                        // Keep this LP unprocessed and retry after the short HTTP lease.
                        wp_cache_delete(self::WORKER_LOCK, 'options');
                        if (get_option(self::WORKER_LOCK, '') !== $owner) return;
                        update_option(self::CURSOR_OPTION, $cursor, false);
                        if (!wp_next_scheduled(self::BATCH_HOOK)) wp_schedule_single_event(time() + 5, self::BATCH_HOOK);
                        return;
                    }
                }
                $cursor = (int) $row['id'];
            }
            // Deactivation or another lease owner must not resurrect a continuation.
            wp_cache_delete(self::WORKER_LOCK, 'options');
            if (get_option(self::WORKER_LOCK, '') !== $owner) return;
            if (count($rows) > self::BATCH_SIZE) {
                update_option(self::CURSOR_OPTION, $cursor, false);
                if (!wp_next_scheduled(self::BATCH_HOOK)) wp_schedule_single_event(time() + 1, self::BATCH_HOOK);
            } else {
                delete_option(self::CURSOR_OPTION);
            }
        } finally {
            self::unlock(self::WORKER_LOCK, $owner);
        }
    }

    public static function settings(): array {
        // Intentional fixed configuration: legacy options cannot redirect or disable it.
        return ['enabled' => true, 'url' => self::API_URL, 'check_seconds' => self::CHECK_SECONDS];
    }

    private static function host(): string {
        return strtolower((string) wp_parse_url(home_url(), PHP_URL_HOST));
    }

    private static function token(string $slug): string {
        return hash_hmac('sha256', self::host() . "\n" . $slug, wp_salt('auth'));
    }

    public static function browser_config(string $slug, array $landing): ?array {
        if ($slug === '') return null;
        return ['url' => add_query_arg(['slug' => $slug, 'token' => self::token($slug)], rest_url('tigerroi/v1/ctr-refresh')),
            'checkSeconds' => self::settings()['check_seconds']];
    }

    public function register_routes(): void {
        register_rest_route('tigerroi/v1', '/ctr-refresh', [
            'methods' => 'GET', 'permission_callback' => [$this, 'permission'],
            'callback' => [$this, 'response'],
        ]);
    }

    public function permission(WP_REST_Request $request) {
        $slug = $request->get_param('slug');
        $token = $request->get_param('token');
        if (!is_string($slug) || $slug === '' || strlen($slug) > 200 || !is_string($token)
            || !hash_equals(self::token($slug), $token)) {
            return new WP_Error('ctr_forbidden', 'Permintaan CTR tidak valid.', ['status' => 403]);
        }
        return true;
    }

    public function response(WP_REST_Request $request): WP_REST_Response {
        $response = new WP_REST_Response(self::decision((string) $request->get_param('slug')));
        $response->header('Cache-Control', 'no-store, private, max-age=0');
        return $response;
    }

    private static function stopped(string $reason, int $retry = 600): array {
        return ['status' => 'unavailable', 'reason' => $reason, 'minSeconds' => 0, 'maxSeconds' => 0,
            'validForSeconds' => 0, 'pollAfterSeconds' => $retry];
    }

    /** Atomic DB lock also works without a persistent object cache. */
    private static function unlock(string $name, string $value): void {
        global $wpdb;
        $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name = %s AND option_value = %s", $name, $value));
        wp_cache_delete($name, 'options');
    }

    public static function decision(string $slug, bool $force = false): array {
        $settings = self::settings();
        $interval = $settings['check_seconds'];
        $host = self::host();
        $key = 'tgr_ctr_' . md5($settings['url'] . "\n" . $host . "\n" . $slug . "\n" . $interval . "\nctr-auto-v5");
        $now = time();
        $cached = get_transient($key);
        if (!$force && is_array($cached) && ($cached['until'] ?? 0) > $now && ($cached['refreshAt'] ?? 0) > $now) return self::public_decision($cached, $now);

        $lock = $key . '_lock';
        $previous = get_option($lock, '');
        if (is_string($previous) && $previous !== '' && (int) $previous < $now) self::unlock($lock, $previous);
        $owner = ($now + 15) . ':' . wp_generate_uuid4();
        if (!add_option($lock, $owner, '', false)) return self::stopped('checking', 5);
        try {
            // A second worker may have filled the cache just before the lock was acquired.
            $cached = get_transient($key);
            if (!$force && is_array($cached) && ($cached['until'] ?? 0) > time() && ($cached['refreshAt'] ?? 0) > time()) return self::public_decision($cached, time());
            $url = add_query_arg(['subdomain' => $host, 'slug' => $slug], $settings['url']);
            $http = wp_safe_remote_get($url, [
                'timeout' => 5, 'redirection' => 0, 'sslverify' => true,
                'limit_response_size' => 32768, 'headers' => ['Accept' => 'application/json'],
            ]);
            $now = time();
            if (is_wp_error($http) || wp_remote_retrieve_response_code($http) !== 200) {
                $result = self::stopped('api_error');
            } else {
                $json = json_decode(wp_remote_retrieve_body($http), true);
                $result = is_array($json) ? self::validate($json, $host, $slug, $now) : self::stopped('invalid_json');
            }
            // Failures are cached too: visitors cannot hammer an unavailable upstream.
            $until = $result['expiresAt'] ?? ($now + $interval);
            // Poll cadence is independent of policy freshness: short test intervals must
            // not expire/restart a 28–30s timer every time the same status is fetched.
            $refresh_at = min($until, $now + $interval);
            $entry = ['until' => $until, 'refreshAt' => $refresh_at, 'result' => $result];
            set_transient($key, $entry, max(1, $refresh_at - $now));
            return self::public_decision($entry, $now);
        } finally {
            self::unlock($lock, $owner);
        }
    }

    private static function public_decision(array $entry, int $now): array {
        $result = $entry['result'];
        $remaining = max(0, (int) $entry['until'] - $now);
        $result['validForSeconds'] = isset($result['expiresAt']) ? $remaining : 0;
        $result['pollAfterSeconds'] = max(1, (int) $entry['refreshAt'] - $now);
        unset($result['expiresAt']);
        return $result;
    }

    private static function number($n): bool {
        return (is_int($n) || is_float($n)) && is_finite((float) $n);
    }

    /** Pure validator, exercised without WordPress, database, or live API traffic. */
    public static function validate(array $data, string $host, string $slug, int $now): array {
        if (($data['subdomain'] ?? null) !== $host || ($data['slug'] ?? null) !== $slug) return self::stopped('identity_mismatch');
        $thresholds = $data['thresholds'] ?? [];
        if (!is_array($thresholds)) return self::stopped('invalid_thresholds');
        $warning = $thresholds['warning_percent'] ?? null;
        $emergency = $thresholds['emergency_percent'] ?? null;
        $minimum = $thresholds['min_impressions'] ?? null;
        $ctr = $data['ctr_percent'] ?? null;
        $impressions = $data['impressions'] ?? null;
        foreach ([$warning, $emergency, $minimum, $ctr, $impressions] as $n) {
            if (!self::number($n)) return self::stopped('invalid_numbers');
        }
        if ($warning < 0 || $emergency <= $warning || $emergency > 100 || $ctr < 0 || $ctr > 100
            || $minimum < 1 || floor($minimum) != $minimum || $impressions < 0 || floor($impressions) != $impressions) {
            return self::stopped('invalid_numbers');
        }
        // Dashboard timestamps are informational. Each successful fetch grants a
        // policy for one local polling interval, independent of dashboard clocks.
        $expires = $now + self::CHECK_SECONDS;
        $status = $ctr >= $emergency ? 'emergency' : ($ctr >= $warning ? 'warning' : 'safe');
        if ($impressions < max(self::MIN_IMPRESSIONS, $minimum)) $status = 'insufficient';
        elseif (($data['ctr_status'] ?? null) !== $status) return self::stopped('status_mismatch');
        // Use the integer part only: 8.99 stays off; 10.99 stays in 25–30s.
        $integer_ctr = (int) floor($ctr);
        $range = $status === 'emergency' && $integer_ctr >= 9
            ? ($integer_ctr >= 11 ? [15, 17] : [25, 30]) : [0, 0];
        return ['status' => $status, 'reason' => $status === 'insufficient' ? 'min_impressions' : 'ok',
            'ctrPercent' => $ctr, 'minSeconds' => $range[0], 'maxSeconds' => $range[1], 'expiresAt' => $expires,
            'validForSeconds' => $expires - $now, 'pollAfterSeconds' => $expires - $now];
    }
}
