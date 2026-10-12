<?php
// File: wp-content/plugins/tigerroi/api/template_builder/create.php

require_once( '../../../../../wp-load.php' );
require_once(ABSPATH . 'wp-admin/includes/file.php'); // Pastikan file.php dimuat untuk fungsi wp_handle_upload

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

global $wpdb;
$table_name = $wpdb->prefix . TIGERROI_DB_PREFIX . 'template_builder';

// Menangani data POST, baik JSON maupun multipart/form-data
// Data JSON sudah tidak digunakan, tetapi kode ini tetap aman jika ada perubahan di masa depan
$data = $_POST;

// Validasi dasar: pastikan nama template tidak kosong
if (empty($data['name'])) {
    wp_send_json_error(['message' => 'Nama template tidak boleh kosong.'], 400);
    return;
}

$icon_url = '';

// Memproses file yang diunggah
if (!empty($_FILES['icon_file'])) {
    // Siapkan folder untuk menyimpan file
    $upload_dir = TIGERROI_PLUGIN_DIR . 'assets/images/template/';
    $upload_url = TIGERROI_PLUGIN_URL . 'assets/images/template/';

    // Pastikan direktori ada dan memiliki izin tulis
    if (!file_exists($upload_dir)) {
        wp_mkdir_p($upload_dir);
    }

    // Setel izin folder
    chmod($upload_dir, 0755);

    $file = $_FILES['icon_file'];

    // Bersihkan nama file untuk mencegah karakter berbahaya
    $sanitized_filename = sanitize_file_name($file['name']);
    $destination_path = $upload_dir . $sanitized_filename;

    // Pindahkan file yang diunggah ke folder tujuan
    if (move_uploaded_file($file['tmp_name'], $destination_path)) {
        // Jika berhasil, simpan URL publik file
        $icon_url = $upload_url . $sanitized_filename;
    } else {
        // Jika gagal, kirim error
        wp_send_json_error(['message' => 'Gagal mengunggah file. Pastikan izin folder ' . $upload_dir . ' sudah benar (misalnya, 755).'], 500);
        return;
    }
}

// Siapkan data untuk dimasukkan ke database
$insert_data = [
    'name'              => sanitize_text_field($data['name']),
    'icon_url'          => esc_url_raw($icon_url), // Menggunakan URL dari file yang diunggah
    'status'            => 'draft',
    'bootstrap_version' => sanitize_text_field($data['bootstrap_version'] ?? '5.3.1'),
    'html'              => '',
    'created_at'        => current_time('mysql'),
    'update_at'         => current_time('mysql'),
];

// Masukkan data ke database
$result = $wpdb->insert($table_name, $insert_data);

if ($result) {
    $new_id = $wpdb->insert_id;
    wp_send_json_success([
        'message' => 'Draft template berhasil dibuat.',
        'id'      => $new_id
    ]);
} else {
    wp_send_json_error(['message' => 'Gagal menyimpan draft template ke database. Error: ' . $wpdb->last_error], 500);
}