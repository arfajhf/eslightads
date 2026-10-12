<?php

header("Content-Type: application/json; charset=UTF-8");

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
    echo json_encode(['success' => false, 'message' => 'FATAL ERROR: Gagal memuat environment WordPress (wp-load.php tidak ditemukan).']);
    exit;
}
require_once($wp_load_path);

// Keamanan: hanya admin login + nonce valid.
require_once __DIR__ . '/../guard.php';
tigerroi_api_require_admin();

$table_name = $wpdb->prefix . TIGERROI_DB_PREFIX . 'ads_settings';

$landing_pages = $wpdb->get_results("SELECT * FROM $table_name ORDER BY id DESC", ARRAY_A);

http_response_code(200);
// Bungkus dalam 'data' agar cocok dengan JavaScript DataTables
echo json_encode(['data' => $landing_pages]);
