
<?php
/**
 * job_status.auto.php
 * GET params: job_id, security (nonce)
 * Returns transient content for job
 */
@set_time_limit(30);
header('Content-Type: application/json; charset=UTF-8');

$wp_root_path = __DIR__;
for ($i = 0; $i < 10; $i++) {
    if (file_exists($wp_root_path . '/wp-load.php')) {
        require_once($wp_root_path . '/wp-load.php');
        break;
    }
    $wp_root_path = dirname($wp_root_path);
}

if (!defined('ABSPATH')) {
    echo json_encode(['success' => false, 'data' => null, 'message' => 'FATAL: WP not loaded.']);
    exit;
}

// security check (same nonce used in frontend)
$security = $_REQUEST['security'] ?? '';
if (empty($security) || !wp_verify_nonce($security, 'tigerroi_autopost_nonce')) {
    echo json_encode(['success' => false, 'data' => null, 'message' => 'Invalid nonce']);
    exit;
}

// capability check
if (!current_user_can('publish_posts')) {
    echo json_encode(['success' => false, 'data' => null, 'message' => 'No permission']);
    exit;
}

$job_id = sanitize_text_field($_REQUEST['job_id'] ?? '');
if (empty($job_id)) {
    echo json_encode(['success' => false, 'data' => null, 'message' => 'job_id missing']);
    exit;
}

require_once __DIR__ . '/includes/job-store.php';

$job = TigerROI_AutoPost_Jobs::get($job_id);

if (!$job) {
    echo json_encode(['success' => false, 'data' => null, 'message' => 'Job not found or expired']);
    exit;
}

echo json_encode(['success' => true, 'data' => $job]);
exit;
