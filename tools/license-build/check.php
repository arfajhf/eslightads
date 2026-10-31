<?php
// No network, real WordPress, or real database access is used by this harness.
declare(strict_types=1);
define('ABSPATH', '/mock/'); define('WPINC', 'wp');
define('TIGERROI_LICENSE_SERVER_URL', 'https://license.invalid');
define('TIGERROI_DB_PREFIX', 'tgrroi_');
define('DAY_IN_SECONDS', 86400); define('HOUR_IN_SECONDS', 3600);
class WP_Error { public function __construct(public $code, public $message) {} public function get_error_message() { return $this->message; } }
class TigerROI_Helpers {
    public static function get_option($key) { return $GLOBALS['options']['tigerroi_settings'][$key] ?? null; }
    public static function get_current_domain() { return 'example.invalid'; }
}
class MockDB { public $prefix = 'wp_'; public function prepare(...$args) { return $args[0]; } public function get_var($q) { return null; } }
$GLOBALS['wpdb'] = new MockDB();
$GLOBALS['options'] = ['tigerroi_settings' => ['license_key' => 'dummy-license', 'license_status' => 'active']];
$GLOBALS['cache'] = []; $GLOBALS['events'] = [];
function add_action(...$a) {} function add_filter(...$a) {}
function get_option($k, $default = false) { return $GLOBALS['options'][$k] ?? $default; }
function update_option($k, $v) { $GLOBALS['options'][$k] = $v; }
function get_transient($k) { return $GLOBALS['cache'][$k] ?? false; }
function set_transient($k, $v, $ttl) { $GLOBALS['cache'][$k] = $v; $GLOBALS['events'][] = ['set', $k, $ttl]; }
function delete_transient($k) { unset($GLOBALS['cache'][$k]); }
function wp_clear_scheduled_hook($k) { $GLOBALS['events'][] = ['clear', $k]; }
function is_wp_error($v) { return $v instanceof WP_Error; }
function wp_remote_post($url, $args) { $GLOBALS['events'][] = [$url, $args]; return $GLOBALS['response']; }
function wp_remote_retrieve_response_code($r) { return $r['status']; }
function wp_remote_retrieve_body($r) { return json_encode($r['body']); }
require $argv[1];
$s = $argv[2];
$GLOBALS['response'] = ['status' => 200, 'body' => ['success' => true, 'valid' => true, 'data' => ['email' => 'test@example.invalid', 'webhook_secret' => 'dummy', 'expires_at' => '2099-01-01']]];
if (str_contains($s, 'network')) $GLOBALS['response'] = new WP_Error(503, 'Mock unavailable');
if (str_contains($s, 'reject') || $s === 'invalid') $GLOBALS['response'] = ['status' => 403, 'body' => ['success' => false, 'valid' => false, 'message' => 'Mock rejected']];
if (in_array($s, ['missing', 'deactivate-missing'], true)) $GLOBALS['options']['tigerroi_settings']['license_key'] = '';
if (in_array($s, ['cached', 'forced'], true)) $GLOBALS['cache']['tigerroi_license_valid_cache'] = ['valid' => true, 'cached' => true];
$license = new TigerROI_License();
$result = match ($s) {
    'activate', 'network', 'reject' => $license::perform_activation(' dummy-license '),
    'empty' => $license::perform_activation('  '),
    'deactivate', 'deactivate-missing', 'deactivate-network', 'deactivate-reject' => $license::perform_deactivation(),
    'invalid', 'validate-network' => $license::perform_validate_license(),
    default => $license->validate_license($s === 'forced'),
};
echo json_encode([$result, $GLOBALS['options'], $GLOBALS['cache'], $GLOBALS['events']], JSON_THROW_ON_ERROR);
