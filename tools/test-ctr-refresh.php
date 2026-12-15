<?php
// Isolated HTTP/WordPress contract tests. No credentials, live API, or real database.
define('ABSPATH', '/tmp/');
$GLOBALS['options'] = []; $GLOBALS['transients'] = []; $GLOBALS['calls'] = [];
$GLOBALS['http'] = null; $GLOBALS['allow_admin'] = true;
function get_option($key, $default = false) { return $GLOBALS['options'][$key] ?? $default; }
function update_option($key, $value) { $GLOBALS['options'][$key] = $value; }
function add_option($key, $value, $deprecated = '', $autoload = false) {
    if (array_key_exists($key, $GLOBALS['options'])) return false;
    $GLOBALS['options'][$key] = $value; return true;
}
function get_transient($key) {
    $t = $GLOBALS['transients'][$key] ?? null;
    return $t && $t[1] > time() ? $t[0] : false;
}
function set_transient($key, $value, $ttl) { $GLOBALS['transients'][$key] = [$value, time() + $ttl]; }
function wp_parse_url($url, $part = -1) { return parse_url($url, $part); }
function home_url() { return 'https://local.test/subdir'; }
function rest_url($path) { return 'https://local.test/subdir/wp-json/' . $path; }
function wp_salt($scheme) { return 'test-only-local-signing-key'; }
function wp_generate_uuid4() { static $i = 0; return 'owner-' . ++$i; }
function wp_cache_delete($key, $group) {}
function add_filter($event, $callback) { $GLOBALS['filters'][] = $event; }
function add_action($event, $callback) { $GLOBALS['hooks'][] = $event; }
function register_rest_route($ns, $route, $args) { $GLOBALS['route'] = [$ns, $route, $args]; }
function check_ajax_referer($action, $key) { $GLOBALS['nonce_checked'] = [$action, $key]; }
function current_user_can($permission) { return $GLOBALS['allow_admin']; }
function wp_unslash($s) { return stripslashes($s); }
function wp_send_json_success($data) { $GLOBALS['ajax'] = [true, $data, 200]; }
function wp_send_json_error($data, $code = 200) { $GLOBALS['ajax'] = [false, $data, $code]; }
function add_query_arg($args, $url) {
    $p = parse_url($url); parse_str($p['query'] ?? '', $query);
    $query = array_replace($query, $args);
    return $p['scheme'] . '://' . $p['host'] . ($p['path'] ?? '') . '?' . http_build_query($query);
}
function wp_safe_remote_get($url, $args) {
    $GLOBALS['calls'][] = [$url, $args];
    return is_callable($GLOBALS['http']) ? ($GLOBALS['http'])($url, $args) : $GLOBALS['http'];
}
function is_wp_error($r) { return $r instanceof WP_Error; }
function wp_remote_retrieve_response_code($r) { return $r['code']; }
function wp_remote_retrieve_body($r) { return $r['body']; }
class WP_Error { public function __construct(...$args) {} }
class WP_REST_Request {
    private $params;
    public function __construct($params) { $this->params = $params; }
    public function get_param($key) { return $this->params[$key] ?? null; }
}
class WP_REST_Response {
    public $data; public $headers = [];
    public function __construct($data) { $this->data = $data; }
    public function header($k, $v) { $this->headers[$k] = $v; }
}
$wpdb = new class {
    public $options = 'wp_options';
    function prepare($sql, ...$params) { return $params; }
    function query($params) {
        [$name, $value] = $params;
        if (($GLOBALS['options'][$name] ?? null) === $value) unset($GLOBALS['options'][$name]);
    }
};
require dirname(__DIR__) . '/includes/features/class-tigerroi-ctr-refresh.php';
function check($name, $ok) {
    static $count = 0;
    if (!$ok) throw new RuntimeException('FAIL: ' . $name);
    echo 'PASS ' . ++$count . ': ' . $name . "\n";
}
function feed($ctr = 7, $status = 'warning') {
    return ['subdomain' => 'local.test', 'slug' => 'landing', 'date' => gmdate('Y-m-d'),
        'impressions' => 1000, 'clicks' => 70, 'ctr_percent' => $ctr, 'ctr_status' => $status,
        'thresholds' => ['warning_percent' => 6, 'emergency_percent' => 8, 'min_impressions' => 50],
        'interval_minutes' => 10, 'next_check_seconds' => 600,
        'synced_at' => gmdate('Y-m-d\TH:i:s\Z', time() - 10),
        'cached_until' => gmdate('Y-m-d\TH:i:s\Z', time() + 590)];
}
function validate($data) { return TigerROI_CTR_Refresh::validate($data, 'local.test', 'landing', time()); }
function reset_feed($data = null) {
    $GLOBALS['options'] = ['tigerroi_settings' => ['ctr_refresh_enabled' => '1', 'ctr_refresh_api_url' => 'https://dashboard.test/api/public/ctr-today?source=lp&subdomain=wrong&slug=wrong']];
    $GLOBALS['transients'] = []; $GLOBALS['calls'] = [];
    $GLOBALS['http'] = ['code' => 200, 'body' => json_encode($data ?? feed())];
}
foreach ([[0, 'safe', 0, 0], [5.999, 'safe', 0, 0], [6, 'warning', 0, 0], [7.999, 'warning', 0, 0], [8, 'emergency', 0, 0], [8.99, 'emergency', 0, 0], [8.9999, 'emergency', 0, 0], [9, 'emergency', 25, 30], [10, 'emergency', 25, 30], [10.0001, 'emergency', 25, 30], [10.15, 'emergency', 25, 30], [10.89, 'emergency', 25, 30], [10.9999, 'emergency', 25, 30], [11, 'emergency', 15, 17], [20.46, 'emergency', 15, 17]] as [$ctr, $status, $min, $max]) {
    $r = validate(feed($ctr, $status));
    check("boundary $ctr => $status", $r['status'] === $status && $r['minSeconds'] === $min && $r['maxSeconds'] === $max);
}
$d = feed(12, 'warning'); $d['thresholds']['emergency_percent'] = 15;
check('thresholds come from API, not hardcoded percentages', validate($d)['status'] === 'warning');
$d = feed(); $d['impressions'] = 49;
check('insufficient impressions stops instead of treating as safe', validate($d)['status'] === 'insufficient');
$d['impressions'] = 50;
check('exact minimum qualifies', validate($d)['status'] === 'warning');
foreach (['subdomain' => 'other.test', 'slug' => 'other', 'ctr_status' => 'safe', 'thresholds' => 'bad', 'ctr_percent' => '7', 'impressions' => 2.5] as $key => $value) {
    $d = feed(); $d[$key] = $value;
    check('reject malformed/mismatched ' . $key, validate($d)['status'] === 'unavailable');
}
foreach ([['warning_percent', 9], ['emergency_percent', 101], ['min_impressions', 0]] as [$key, $value]) {
    $d = feed(); $d['thresholds'][$key] = $value;
    check('reject invalid threshold ' . $key, validate($d)['status'] === 'unavailable');
}
foreach ([
    ['synced_at' => '2020-01-01T00:00:00Z', 'cached_until' => '2020-01-01T00:10:00Z'],
    ['synced_at' => '2099-01-01T00:00:00Z', 'cached_until' => '2099-01-01T00:10:00Z'],
    ['synced_at' => 'invalid', 'cached_until' => null],
] as $timestamps) {
    $d = array_merge(feed(15.24, 'emergency'), $timestamps);
    $r = validate($d);
    check('dashboard timestamps do not block emergency policy', $r['status'] === 'emergency' && $r['minSeconds'] === 15 && $r['validForSeconds'] === 600);
}
$d = feed(9.99, 'emergency'); unset($d['synced_at'], $d['cached_until']);
check('missing dashboard timestamps accepted with local 600-second lifetime', validate($d)['minSeconds'] === 25 && validate($d)['validForSeconds'] === 600);
reset_feed();
$service = new TigerROI_CTR_Refresh(); $service->register_routes();
check('route uses explicit permission callback', $GLOBALS['route'][2]['permission_callback'][1] === 'permission');
$config = TigerROI_CTR_Refresh::browser_config('landing', ['auto_refresh_option' => 'on_load']);
parse_str(parse_url($config['url'], PHP_URL_QUERY), $params);
check('browser gets signed local URL, no upstream URL', str_contains($config['url'], '/wp-json/tigerroi/v1/ctr-refresh') && !str_contains($config['url'], 'dash.eslightads.id'));
check('valid page identity authorized', $service->permission(new WP_REST_Request($params)) === true);
foreach ([['slug' => 'other'], ['token' => 'bad'], ['slug' => ['x']], ['token' => ['x']]] as $override) check('forged/malformed identity denied', is_wp_error($service->permission(new WP_REST_Request(array_replace($params, $override)))));
$r = $service->response(new WP_REST_Request($params));
check('valid response range and no-store', $r->data['minSeconds'] === 0 && str_contains($r->headers['Cache-Control'], 'no-store'));
check('upstream only called once on cached request', count($GLOBALS['calls']) === 1 && TigerROI_CTR_Refresh::decision('landing')['status'] === 'warning' && count($GLOBALS['calls']) === 1);
[$url, $args] = $GLOBALS['calls'][0]; parse_str(parse_url($url, PHP_URL_QUERY), $query);
check('fixed endpoint receives host and slug automatically', strpos($url, TigerROI_CTR_Refresh::API_URL . '?') === 0 && $query === ['subdomain' => 'local.test', 'slug' => 'landing']);
check('bounded safe HTTP, no redirect, HTTPS verified', $args['timeout'] === 5 && $args['redirection'] === 0 && $args['sslverify'] === true && $args['limit_response_size'] === 32768);
check('no timestamps or upstream data leaked in response', !isset($r->data['expiresAt']) && !isset($r->data['clicks']) && !isset($r->data['subdomain']));
foreach ([new WP_Error(), ['code' => 503, 'body' => 'error'], ['code' => 302, 'body' => ''], ['code' => 200, 'body' => '<html>error</html>']] as $caseHttp) {
    reset_feed(); $GLOBALS['http'] = $caseHttp;
    $r = TigerROI_CTR_Refresh::decision('landing'); TigerROI_CTR_Refresh::decision('landing');
    check('HTTP/JSON failure stops and caches negative response', $r['maxSeconds'] === 0 && $r['validForSeconds'] === 0 && count($GLOBALS['calls']) === 1);
    check('lock released after failure', count($GLOBALS['options']) === 1);
}
reset_feed();
$GLOBALS['http'] = function () {
    $r = TigerROI_CTR_Refresh::decision('landing');
    check('concurrent worker cannot refetch', $r['reason'] === 'checking' && count($GLOBALS['calls']) === 1);
    return ['code' => 200, 'body' => json_encode(feed())];
};
TigerROI_CTR_Refresh::decision('landing');
check('lock released after success', count($GLOBALS['options']) === 1);
reset_feed();
$key = 'tgr_ctr_' . md5(TigerROI_CTR_Refresh::API_URL . "\nlocal.test\nlanding\n600\nctr-auto-v4");
$GLOBALS['options'][$key . '_lock'] = (time() - 1) . ':old-owner';
check('abandoned lock recovered', TigerROI_CTR_Refresh::decision('landing')['status'] === 'warning');
reset_feed();
foreach ([[], ['ctr_refresh_enabled' => '0', 'ctr_refresh_api_url' => 'https://staging.example/mock', 'ctr_refresh_check_seconds' => 5], ['ctr_refresh_enabled' => [], 'ctr_refresh_api_url' => [], 'ctr_refresh_check_seconds' => 'bad']] as $legacy) {
    $GLOBALS['options']['tigerroi_settings'] = $legacy;
    check('fixed config ignores legacy settings', TigerROI_CTR_Refresh::settings() === ['enabled' => true, 'url' => 'https://dash.eslightads.id/api/public/ctr-today', 'check_seconds' => 600]);
    $c = TigerROI_CTR_Refresh::browser_config('landing', ['auto_refresh_option' => 'off']);
    check('existing LP off setting cannot disable automatic CTR', is_array($c) && $c['checkSeconds'] === 600);
}
check('empty slug does not create a policy URL', TigerROI_CTR_Refresh::browser_config('', []) === null);
check('manual settings handler is removed', !method_exists($service, 'save_settings') && !in_array('wp_ajax_tigerroi_save_ctr_refresh', $GLOBALS['hooks'] ?? [], true));
$d = feed(12, 'emergency'); $d['impressions'] = 49; $d['thresholds']['min_impressions'] = 1;
check('absolute minimum 50 cannot be lowered by API', validate($d)['status'] === 'insufficient' && validate($d)['maxSeconds'] === 0);
$d['impressions'] = 50;
check('50 impressions enables valid emergency policy automatically', validate($d)['status'] === 'emergency' && validate($d)['minSeconds'] === 15);
$d['thresholds']['min_impressions'] = 100;
check('higher minimum from API is still respected', validate($d)['status'] === 'insufficient');
reset_feed(); $d = feed(); $d['synced_at'] = gmdate('Y-m-d\TH:i:s\Z'); $d['cached_until'] = gmdate('Y-m-d\TH:i:s\Z', time()+600);
$GLOBALS['http'] = ['code' => 200, 'body' => json_encode($d)];
$r = TigerROI_CTR_Refresh::decision('landing');
check('fresh feed is checked every 600 seconds', $r['pollAfterSeconds'] >= 599 && $r['pollAfterSeconds'] <= 600);
$key = array_key_first($GLOBALS['transients']);
check('server cache follows fixed 10-minute interval', $GLOBALS['transients'][$key][1] >= time()+599);
$GLOBALS['options']['tigerroi_settings'] = ['ctr_refresh_enabled' => '0', 'ctr_refresh_check_seconds' => 5, 'ctr_refresh_api_url' => 'https://other.example'];
TigerROI_CTR_Refresh::decision('landing');
check('obsolete overrides cannot bypass shared cache', count($GLOBALS['calls']) === 1);
$GLOBALS['transients'][$key][0]['refreshAt'] = time()-1;
$GLOBALS['http'] = ['code' => 200, 'body' => json_encode(feed(12,'emergency'))];
check('next scheduled check updates policy', TigerROI_CTR_Refresh::decision('landing')['status'] === 'emergency' && count($GLOBALS['calls']) === 2);
reset_feed(); $GLOBALS['http'] = new WP_Error(); $r = TigerROI_CTR_Refresh::decision('landing');
check('failure retry also uses fixed 600 seconds', $r['validForSeconds'] === 0 && $r['pollAfterSeconds'] === 600);
$d = feed(); $d['cached_until'] = gmdate('Y-m-d\TH:i:s\Z',time()+7); reset_feed($d);
$r = TigerROI_CTR_Refresh::decision('landing');
check('dashboard expiry does not shorten local 10-minute polling', $r['validForSeconds'] === 600 && $r['pollAfterSeconds'] === 600);
$settings_view = file_get_contents(dirname(__DIR__) . '/admin/views/Settings/plugin_settings.php');
check('settings view has no configurable CTR form', strpos($settings_view,'ctr_refresh.php') === false && !file_exists(dirname(__DIR__) . '/admin/views/Settings/ctr_refresh.php'));
function selected($value, $expected) { if ($value === $expected) echo 'selected'; }
function esc_attr($value) { return htmlspecialchars((string) $value, ENT_QUOTES); }
function wp_json_encode($value, $flags = 0) { return json_encode($value, $flags); }
function admin_url($path) { return 'https://local.test/wp-admin/' . $path; }
function wp_create_nonce($action) { return 'test-only-nonce'; }
foreach (['tigerroi-edit-landing.php','tigerroi-create-landing.php'] as $name) {
    $view = file_get_contents(dirname(__DIR__) . '/admin/views/LandingPage/' . $name);
    check('LP form has no activation choice: '.$name, strpos($view,'<select id="auto_refresh"') === false && strpos($view,'Otomatis mengikuti CTR') !== false);
}
echo "CTR PHP contract tests passed\n";
if (isset($argv[2])) {
    define('TIGERROI_PLUGIN_DIR', dirname(__DIR__) . '/');
    $GLOBALS['options']['tigerroi_settings']['ctr_refresh_enabled'] = '1';
    $GLOBALS['options']['tigerroi_settings']['ctr_refresh_check_seconds'] = 5;
    $edit = file_get_contents(TIGERROI_PLUGIN_DIR . 'admin/views/LandingPage/tigerroi-edit-landing.php');
    $label = strpos($edit, 'Rentang Waktu Refresh Otomatis (0-30 Detik)');
    $start = strrpos(substr($edit, 0, $label), '<div class="mt-4">');
    $end = strpos($edit, '<div class="mb-4 mt-6">', $label);
    $section = substr($edit, $start, $end - $start);
    $data = ['slug' => 'qakxfnej']; $min_refresh = 4; $max_refresh = 9;
    ob_start(); eval('?>' . $section); $section = ob_get_clean();
    check('edit preview preserves saved manual min/max in form', strpos($section, 'value="4"') !== false && strpos($section, 'value="9"') !== false);
    check('original range slider is preserved with separate saved manual inputs', strpos($section, 'id="ctr-refresh-slider"') !== false && strpos($section, 'type="hidden" name="ntb_waktu_refresh_min"') !== false && strpos($section, '<output') === false && strpos($section, '<details') === false);
    $header = <<<'HTML'
<!doctype html><html><meta charset="utf-8"><meta http-equiv="Content-Security-Policy" content="default-src 'none'; script-src 'unsafe-inline'; style-src 'unsafe-inline'; connect-src 'none'"><title>CTR edit preview</title>
<style>body{background:#0f172a;color:#e2e8f0;font:16px/1.5 system-ui;max-width:650px;margin:40px auto;padding:20px}input,select{background:#17243a;color:white;padding:10px;border:1px solid #526580;border-radius:8px}output{background:#253d67;padding:12px 28px;border-radius:8px;font-weight:bold;font-size:24px}.flex{display:flex}.justify-between{justify-content:space-between}.items-center{align-items:center}.gap-3{gap:16px}.my-3{margin:16px 0}#ctr-edit-refresh{font-size:13px}.slider-track{height:6px;background:#d5deec;margin:16px 8px}.ntb-range-slider{border:1px solid #57729d;border-radius:8px;padding:12px;margin:10px 0}.text-xs{font-size:13px;color:#b2c4df}details{margin-top:20px}.slider-inputs{display:flex;justify-content:space-between}.slider-inputs input{width:70px}.range-separator{display:none}svg{display:none}</style>
<script>
let calls=0;
window.fetch=()=>{calls++;const mode=new URLSearchParams(location.search).get('case');if(mode==='failure')return Promise.reject(Error('offline'));const status=mode==='transition'&&calls>1?'safe':mode==='warning'?'warning':'emergency';const ctr=mode==='below'?8.99:mode==='fraction'?10.89:mode==='eleven'?11:mode==='low'?9:mode==='ten'?10:mode==='up'?(calls>1?11:10.89):mode==='down'?(calls>1?10.89:11):mode==='warning'?7:12;const range=status!=='emergency'?[0,0]:Math.floor(ctr)>=11?[15,17]:Math.floor(ctr)>=9?[25,30]:[0,0];return Promise.resolve({ok:true,json:()=>Promise.resolve({status,ctrPercent:ctr,reason:'ok',minSeconds:range[0],maxSeconds:range[1],validForSeconds:600,pollAfterSeconds:5})});};
</script><body><h1>Edit LP — qakxfnej</h1><label>Auto Refresh Halaman <select id="auto_refresh"><option value="on_load">Ketika halaman dimuat</option><option value="off">Jangan Refresh</option></select></label>
HTML;
    $footer = <<<'HTML'
<label>Maksimal Refresh Otomatis <input name="ntb_max_refresh" value="3" type="number"></label><pre id="result"></pre>
<script>
window.addEventListener('load',()=>{const mode=new URLSearchParams(location.search).get('case');const select=document.getElementById('auto_refresh');if(mode==='off'){select.value='off';select.dispatchEvent(new Event('change'));}setInterval(()=>{document.getElementById('result').textContent=JSON.stringify({status:document.querySelector('[data-ctr-field="status"]').textContent,min:document.getElementById('ctr-refresh-min').value,max:document.getElementById('ctr-refresh-max').value,manualMin:document.querySelector('[name="ntb_waktu_refresh_min"]').value,manualMax:document.querySelector('[name="ntb_waktu_refresh_max"]').value,calls});},100);});
</script></body></html>
HTML;
    file_put_contents($argv[2], $header . $section . $footer);
}
