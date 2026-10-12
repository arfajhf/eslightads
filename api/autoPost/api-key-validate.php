<?php

@set_time_limit(600);
header("Content-Type: application/json; charset=UTF-8");

function load_wordpress_environment() {
    $current_dir = __DIR__;
    $wp_load_path = '';
    for ($i = 0; $i < 10; $i++) {
        if (file_exists($current_dir . '/wp-load.php')) {
            $wp_load_path = $current_dir . '/wp-load.php';
            break;
        }
        $current_dir = dirname($current_dir);
    }
    if (empty($wp_load_path) || !file_exists($wp_load_path)) {
        http_response_code(500);
        echo json_encode(['success' => false, 'data' => ['message' => 'FATAL ERROR: Gagal memuat environment WordPress (wp-load.php tidak ditemukan).']]);
        exit;
    }
    require_once($wp_load_path);
}

load_wordpress_environment();
require_once TIGERROI_PLUGIN_DIR . 'api/autoPost/includes/ai-client.php';

if (!isset($_POST['security']) || !wp_verify_nonce($_POST['security'], 'tigerroi_autopost_nonce')) {
    wp_send_json_error(['message' => 'Validasi keamanan gagal!'], 403);
}
if (!current_user_can('publish_posts')) {
    wp_send_json_error(['message' => 'Anda tidak memiliki izin.'], 403);
}

$api_key = sanitize_text_field($_POST['api_key'] ?? '');
$logs = [];

$prompt = 'say hello to the fucked-up world!';
$response = call_generative_ai($prompt, $api_key, $logs, null, false);

if (!$response) {
    wp_send_json_error([
        'message' => 'Oops! We couldn\'t verify your API key. Please ensure it\'s correct.',
        'log' => implode("\n", $logs)
    ], 424);
} else {
    wp_send_json_success([
        'message' => 'Your API key is valid and working!',
        'response' => $response,
    ]);
}
