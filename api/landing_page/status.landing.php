<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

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
    echo json_encode(["success" => false, "data" => ["message" => "FATAL ERROR: wp-load.php tidak ditemukan."]]);
    exit;
}
require_once($wp_load_path);

// Keamanan: hanya admin login + nonce valid.
require_once __DIR__ . '/../guard.php';
tigerroi_api_require_admin();

global $wpdb;

$body = json_decode(file_get_contents('php://input'), true);

$id = isset($body['id']) ? (int)$body['id'] : 0;
$status = isset($body['status']) ? (int)(bool)$body['status'] : null;
$is_skeleton_preserved = isset($body['is_skeleton_preserved']) ? (int)(bool)$body['is_skeleton_preserved'] : null;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["success" => false, "data" => ["message" => "ID tidak valid atau tidak disediakan."]]);
    exit;
}

$table_name = $wpdb->prefix . TIGERROI_DB_PREFIX . 'landings';
$data_exists = $wpdb->get_var($wpdb->prepare("SELECT id FROM $table_name WHERE id = %d", $id));

if (is_null($data_exists)) {
    http_response_code(404);
    echo json_encode(["success" => false, "data" => ["message" => "Data dengan ID $id tidak ditemukan."]]);
    exit;
}

$update_data = [];
$update_formats = [];

if (!is_null($status)) {
    $update_data['status'] = $status;
    $update_formats[] = '%d';
}

if (!is_null($is_skeleton_preserved)) {
    $update_data['is_skeleton_preserved'] = $is_skeleton_preserved;
    $update_formats[] = '%d';
}

if (empty($update_data)) {
    http_response_code(400);
    echo json_encode(["success" => false, "data" => ["message" => "Tidak ada field yang perlu diupdate."]]);
    exit;
}

$result = $wpdb->update($table_name, $update_data, ['id' => $id], $update_formats, ['%d']);

if ($result === false) {
    http_response_code(500);
    echo json_encode(["success" => false, "data" => ["message" => "Gagal mengupdate data di database."]]);
} else {
    wp_cache_delete('landing_' . $id, 'tigerroi');
    wp_cache_delete('all_landings', 'tigerroi');

    http_response_code(200);
    echo json_encode([
        "success" => true,
        "data" => [
            "message" => "Data berhasil diupdate.",
            "updated" => $update_data,
        ]
    ]);
}
