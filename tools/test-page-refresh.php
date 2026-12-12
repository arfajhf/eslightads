<?php
// Standalone tests: no WordPress boot, HTTP calls, or database writes.
define('ABSPATH', '/tmp/');
define('TIGERROI_PLUGIN_DIR', dirname(__DIR__) . '/');
define('TIGERROI_PLUGIN_URL', 'https://local.test/plugin/');
define('TIGERROI_TEST_MODE_KEY', 'audit');
function home_url() { return 'https://local.test'; }
function get_option($key, $default = []) { return $GLOBALS['ctr_test_options'] ?? $default; }
function wp_parse_url($url, $component = -1) { return parse_url($url, $component); }
function wp_salt($scheme) { return 'test-only'; }
function rest_url($path) { return 'https://local.test/wp-json/' . $path; }
function add_query_arg($args, $url) { return $url . '?' . http_build_query($args); }
require TIGERROI_PLUGIN_DIR . 'includes/features/class-tigerroi-ctr-refresh.php';
function wp_json_encode($value, $flags = 0) { return json_encode($value, $flags); }
function esc_url($value) { return $value; }
function esc_js($value) { return addslashes($value); }
function esc_attr($value) { return htmlspecialchars((string) $value, ENT_QUOTES); }
class TigerROI_Overrides {
    const PARAM = '_rc';
    public static $value = null;
    static function blob() { return self::$value; }
}
class TigerROI_Helpers {
    public static $options = [];
    static function get_option($key, $default = null) { return self::$options[$key] ?? $default; }
    static function sanitize_range($value) { return $value ?: '0-0'; }
    static function beacon_url() { return 'https://local.test/beacon.php'; }
    static function beacon_token($id) { return 'dummy-token'; }
}
require TIGERROI_PLUGIN_DIR . 'includes/features/class-tigerroi-landing-manager.php';
$reflection = new ReflectionClass('TigerROI_Landing_Manager');
$manager = $reflection->newInstanceWithoutConstructor();
$checks = 0;
function check($label, $condition) {
    global $checks;
    if (!$condition) throw new RuntimeException($label);
    $checks++;
    echo "PASS: {$label}\n";
}
function property($name, $value) {
    global $reflection, $manager;
    $reflection->getProperty($name)->setValue($manager, $value);
}
function invoke($name, ...$args) {
    global $reflection, $manager;
    return $reflection->getMethod($name)->invoke($manager, ...$args);
}
foreach (['off', '', 'unknown'] as $mode) {
    property('landing_settings', ['auto_refresh_option' => $mode, 'timer_auto_refresh' => '10-20']);
    check("{$mode}: stale timer is disabled", invoke('pageRefreshDelay') === 0);
}
property('landing_settings', ['auto_refresh_option' => 'on_load', 'timer_auto_refresh' => '0-0']);
check('zero range is disabled', invoke('pageRefreshDelay') === 0);
property('landing_settings', ['auto_refresh_option' => 'on_load', 'timer_auto_refresh' => '1-1']);
check('minimum timer is five seconds', invoke('pageRefreshDelay') === 5000);
property('landing_settings', ['auto_refresh_option' => 'on_load', 'timer_auto_refresh' => '10-20']);
for ($i = 0; $i < 50; $i++) {
    $delay = invoke('pageRefreshDelay');
    if ($delay < 10000 || $delay > 20000) throw new RuntimeException('range');
}
check('random timer remains within configured range', true);
property('global_settings', ['home_url' => 'https://local.test/subdir/']);
property('slug', 'landing');
property('landing_settings', ['parameter_key' => 'campaign', 'parameter_value' => 'a&b=2"</script>']);
$url = invoke('buildRefreshUrl');
parse_str(parse_url($url, PHP_URL_QUERY), $query);
check('parameter characters survive URL encoding', $query['campaign'] === 'a&b=2"</script>' && !isset($query['b']));
check('WordPress subdirectory is preserved', parse_url($url, PHP_URL_PATH) === '/subdir/landing');
property('landing_settings', ['parameter_key' => 'campaign', 'parameter_value' => '0']);
parse_str(parse_url(invoke('buildRefreshUrl'), PHP_URL_QUERY), $query);
check('zero is a valid parameter value', $query['campaign'] === '0');
$_GET['test_mode'] = 'audit';
TigerROI_Overrides::$value = 'signed.override';
parse_str(parse_url(invoke('buildRefreshUrl'), PHP_URL_QUERY), $query);
check('test mode and signed overrides survive refresh', $query['test_mode'] === 'audit' && $query['_rc'] === 'signed.override');

// Evaluate the actual template gates bound to the real landing manager.
$template = file_get_contents(TIGERROI_PLUGIN_DIR . 'templates/includes/footer-script.php');
$a = strpos($template, '    $_tgr_page_refresh_ms =');
$b = strpos($template, '    ?>', $a);
$config = substr($template, $a, $b - $a);
$a = strpos($template, '    $_tgr_refresh_secs  =');
$b = strpos($template, '    if ($_tgr_refresh_on) : ?>', $a);
$gate = substr($template, $a, $b - $a);
$evaluate = Closure::bind(function () use ($config, $gate) {
    eval($config . $gate);
    return [$_tgr_page_refresh_max, $_tgr_refresh_on];
}, $manager, 'TigerROI_Landing_Manager');
TigerROI_Helpers::$options = ['ad_refresh_seconds' => 40, 'ad_refresh_max' => 2];
property('landing_settings', ['auto_refresh_option' => 'off', 'timer_auto_refresh' => '10-20', 'max_refresh' => 3]);
property('save_log', true); property('traffic_id', 1);
check('disabled page timer does not block slot refresh', $evaluate() === [3, true]);
property('landing_settings', ['auto_refresh_option' => 'on_load', 'timer_auto_refresh' => '10-20', 'max_refresh' => 3]);
check('slot refresh is emitted for browser-side cap decision', $evaluate() === [3, true]);
property('save_log', false);
check('logging off does not disable browser refresh', $evaluate() === [3, true]);
property('save_log', true); property('traffic_id', 0);
check('failed log insert does not disable browser refresh', $evaluate() === [3, true]);
property('traffic_id', 1);

// Optional HTML fixtures for a separate JS syntax check of every emitted script.
if (isset($argv[1])) {
    $render = Closure::bind(function () {
        $refresh_url = $this->buildRefreshUrl();
        ob_start();
        include TIGERROI_PLUGIN_DIR . 'templates/includes/footer-script.php';
        return ob_get_clean();
    }, $manager, 'TigerROI_Landing_Manager');
    property('global_settings', ['home_url' => 'https://local.test', 'refresh_blank' => 3, 'hide_element_blank_ads' => 1]);
    TigerROI_Helpers::$options['video_randpos_enabled'] = false;
    foreach (['on_load', 'off', 'logs_off', 'ctr'] as $mode) {
        property('save_log', $mode !== 'logs_off');
        $GLOBALS['ctr_test_options'] = ['ctr_refresh_enabled' => $mode === 'ctr' ? '1' : '0'];
        property('landing_settings', [
            'auto_refresh_option' => in_array($mode, ['logs_off', 'ctr']) ? 'on_load' : $mode,
            'timer_auto_refresh' => '10-20', 'max_refresh' => 3,
            'description_option' => 'manual', 'description' => '',
            'is_skeleton_preserved' => 0, 'timer_auto_pause_video' => '0-0',
            'parameter_key' => 'campaign', 'parameter_value' => 'a&b=2"</script>',
        ]);
        $html = $render();
        check("{$mode}: real footer emits controller", strpos($html, '__tgrPageRefresh') !== false);
        file_put_contents($argv[1] . '/' . $mode . '.html', $html);
        if ($mode === 'ctr') check('automatic CTR renders local signed polling URL', strpos(str_replace('\\/', '/', $html), 'wp-json/tigerroi/v1/ctr-refresh?slug=landing') !== false);
    }
}
echo "{$checks} PHP refresh scenarios passed\n";
