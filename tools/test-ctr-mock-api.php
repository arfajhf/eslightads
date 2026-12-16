<?php
// Execute the uploadable fixture in separate PHP processes, then use the REAL plugin validator.
define('ABSPATH', '/tmp/');
require dirname(__DIR__) . '/includes/features/class-tigerroi-ctr-refresh.php';
$fixture = __DIR__ . '/fixtures/ctr-test-api.php';
$checks = 0;
function check($name, $ok) {
    global $checks;
    if (!$ok) throw new RuntimeException('FAIL: ' . $name);
    $checks++; echo "PASS: {$name}\n";
}
function request_fixture(array $query, string $method = 'GET'): array {
    global $fixture;
    $code = '$_GET=json_decode($argv[1],true); $_SERVER["REQUEST_METHOD"]=$argv[2]; ob_start(); include $argv[3]; $body=ob_get_clean(); echo json_encode(["code"=>http_response_code() ?: 200,"body"=>$body]);';
    $process = proc_open([PHP_BINARY, '-r', $code, json_encode($query), $method, $fixture], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
    $stdout = stream_get_contents($pipes[1]); fclose($pipes[1]);
    $stderr = stream_get_contents($pipes[2]); fclose($pipes[2]);
    if (proc_close($process) !== 0 || $stderr !== '') throw new RuntimeException($stderr);
    return json_decode($stdout, true, 512, JSON_THROW_ON_ERROR);
}
foreach (['safe' => [0, 0], 'warning' => [0, 0], 'emergency' => [10, 14], 'insufficient' => [10, 14], 'stale' => [0, 0]] as $status => [$min, $max]) {
    $response = request_fixture(['status' => $status, 'subdomain' => 'staging.test', 'slug' => 'landing']);
    $data = json_decode($response['body'], true, 512, JSON_THROW_ON_ERROR);
    $snapshot = TigerROI_CTR_Refresh::validate($data, 'staging.test', 'landing');
    $policy = TigerROI_CTR_Refresh::policy(['auto_refresh_option'=>'auto_safe_ctr'],$snapshot);
    check("{$status} consumed by real plugin governor", $response['code'] === 200 && $policy['range'] === [$min,$max]);
    check("{$status} numeric metrics agree", abs($data['ctr_percent'] - $data['clicks'] / $data['impressions'] * 100) < 0.00001);
}
check('HTTP 503 simulation', request_fixture(['status' => 'error'])['code'] === 503);
check('default browser preview works', json_decode(request_fixture([])['body'], true)['ctr_status'] === 'safe');
foreach ([['status' => 'unknown'], ['status' => ['safe']], ['subdomain' => []], ['slug' => []], ['slug' => '']] as $query) check('bad parameters rejected without warnings', request_fixture($query)['code'] === 400);
check('POST is rejected', request_fixture([], 'POST')['code'] === 405);
$response = request_fixture(['status' => 'warning', 'subdomain' => 'staging.test', 'slug' => 'lp & uji=2']);
check('encoded identity survives JSON', json_decode($response['body'], true)['slug'] === 'lp & uji=2');
echo "{$checks} mock API checks passed\n";
