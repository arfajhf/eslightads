<?php
/** Standalone staging fixture. No WordPress, database, outbound HTTP, or file writes. */

// Change this if you want to keep one URL and switch the default status manually.
$default_status = 'safe';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('X-Content-Type-Options: nosniff');
header('X-CTR-Test-API: mock');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    echo json_encode(['error' => 'Gunakan GET.']);
    return;
}

// The plugin adds subdomain and slug automatically. Defaults allow browser previews.
$status = $_GET['status'] ?? $default_status;
$subdomain = $_GET['subdomain'] ?? ($_SERVER['SERVER_NAME'] ?? 'staging.example.com');
$slug = $_GET['slug'] ?? 'test-lp';
$allowed = ['safe', 'warning', 'emergency', 'insufficient', 'stale', 'error'];
if (!is_string($status) || !in_array($status, $allowed, true)
    || !is_string($subdomain) || $subdomain === '' || strlen($subdomain) > 253
    || !is_string($slug) || $slug === '' || strlen($slug) > 200) {
    http_response_code(400);
    echo json_encode(['error' => 'Parameter tidak valid. Status: safe, warning, emergency, insufficient, stale, error.']);
    return;
}
if ($status === 'error') {
    http_response_code(503);
    echo json_encode(['error' => 'Simulasi API gagal, bukan gangguan server sebenarnya.']);
    return;
}

$impressions = $status === 'insufficient' ? 20 : 1000;
$clicks = ['safe' => 40, 'warning' => 70, 'emergency' => 100, 'insufficient' => 2, 'stale' => 70][$status];
$ctr = round($clicks / $impressions * 100, 2);
$now = time();
$data = [
    'subdomain' => $subdomain,
    'slug' => $slug,
    'date' => gmdate('Y-m-d', $now),
    'impressions' => $impressions,
    'clicks' => $clicks,
    'ctr_percent' => $ctr,
    'ctr_status' => $ctr >= 8 ? 'emergency' : ($ctr >= 6 ? 'warning' : 'safe'),
    'thresholds' => [
        'warning_percent' => 6,
        'emergency_percent' => 8,
        'min_impressions' => 50,
    ],
    'interval_minutes' => 10,
    'next_check_seconds' => 600,
    'synced_at' => gmdate('Y-m-d\TH:i:s\Z', $status === 'stale' ? $now - 1200 : $now),
    'source' => 'staging_mock_no_database',
    'cached_until' => gmdate('Y-m-d\TH:i:s\Z', $now + 600),
];
http_response_code(200);
echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
