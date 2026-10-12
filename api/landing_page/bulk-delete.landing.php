<?php
// Set header sebagai JSON di paling awal
header("Content-Type: application/json; charset=UTF-8");

// Memuat environment WordPress dengan aman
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

// Keamanan: hanya admin login + nonce valid.
require_once __DIR__ . '/../guard.php';
tigerroi_api_require_admin();

// Memuat file Class Template
$template_class_path = dirname(__FILE__) . '/template.landing.php';
if (!file_exists($template_class_path)) {
    wp_send_json_error(['message' => 'FATAL ERROR: File class template.landing.php tidak ditemukan.']);
    exit;
}
require_once($template_class_path);

// Ambil data JSON dari body request
$data = json_decode(file_get_contents('php://input'), true);

// Validasi array IDs
$ids_to_delete = isset($data['ids']) && is_array($data['ids']) ? $data['ids'] : [];
if (empty($ids_to_delete)) {
    wp_send_json_error(['message' => 'Tidak ada ID yang dipilih untuk dihapus.']);
    exit;
}

global $wpdb;
$template = new Template($wpdb);
$success_count = 0;
$error_count = 0;

// Loop melalui setiap ID dan hapus
foreach ($ids_to_delete as $id) {
    // Pastikan ID adalah integer yang valid
    $template->id = (int)$id;
    if ($template->id > 0) {
        if ($template->delete()) {
            $success_count++;
        } else {
            $error_count++;
        }
    } else {
        $error_count++;
    }
}

// Kirim respon akhir
if ($error_count > 0) {
    wp_cache_delete('all_landings', 'tigerroi');
    wp_send_json_error(['message' => "Proses selesai. Berhasil dihapus: {$success_count}, Gagal: {$error_count}."]);
} else {
    wp_send_json_success(['message' => "{$success_count} item berhasil dihapus."]);
}
