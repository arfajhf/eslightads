<?php

/**
 * =========================================================================
 * FILE: api/autoPost/keyword.auto.php
 * VERSI: Final dengan model API yang sudah diupdate.
 * =========================================================================
 */

// Menangkap semua error untuk dilaporkan
error_reporting(E_ALL);
ini_set('display_errors', 1);
set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

try {
    @set_time_limit(680);

    // Load WordPress environment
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
        throw new Exception('FATAL ERROR: Gagal memuat environment WordPress (wp-load.php tidak ditemukan).');
    }
    require_once($wp_load_path);
    require_once TIGERROI_PLUGIN_DIR . 'api/autoPost/includes/ai-client.php';
    require_once TIGERROI_PLUGIN_DIR . 'api/autoPost/includes/keyword-generator.php';

    header("Content-Type: application/json; charset=UTF-8");

    // Keamanan
    if (!is_valid_request()) {
        return;
    }

    // Ambil dan Bersihkan Data
    $api_key = sanitize_text_field($_POST['api_key'] ?? '');
    // Default 'English' — tanpa ini, request tanpa `language` memicu warning yang
    // langsung diubah jadi ErrorException oleh handler di atas (respons 500).
    $language = sanitize_text_field($_POST['language'] ?? 'English');
    $base_keyword = sanitize_text_field($_POST['base_keyword'] ?? '');
    $total = absint($_POST['total_keyword'] ?? 10);

    validate_inputs($api_key, $base_keyword);

    // Prompt & parsing dipusatkan di keyword-generator.php agar sama persis
    // dengan endpoint REST /autopost/keywords.
    $logs = [];
    $keywords = tigerroi_generate_keywords($base_keyword, $api_key, $language, $total, $logs);

    if (empty($keywords)) {
        handle_error($logs);
    } else {
        wp_send_json_success([
            'message' => 'Kata kunci berhasil dibuat.',
            // Textarea di popup mengharapkan blob teks, satu kata kunci per baris.
            'keywords' => implode("\n", $keywords)
        ]);
    }
} catch (Throwable $e) {
    handle_exception($e);
}

function is_valid_request() {
    if (!isset($_POST['security']) || !wp_verify_nonce($_POST['security'], 'tigerroi_autopost_nonce')) {
        wp_send_json_error(['message' => 'Validasi keamanan gagal!'], 403);
        return false;
    }
    if (!current_user_can('publish_posts')) {
        wp_send_json_error(['message' => 'Anda tidak memiliki izin.'], 403);
        return false;
    }
    return true;
}

function validate_inputs($api_key, $base_keyword) {
    if (empty($api_key) || empty($base_keyword)) {
        wp_send_json_error(['message' => 'Kunci API dan Kata Kunci Dasar tidak boleh kosong.'], 400);
    }
}

function handle_error($logs) {
    $error_message = end($logs) ?: "Gagal membuat kata kunci, cek kembali API Key Anda.";
    wp_send_json_error(['message' => $error_message, 'log' => implode("\n", $logs)], 424);
}

function handle_exception(Throwable $e) {
    if (!headers_sent()) {
        header("Content-Type: application/json; charset=UTF-8");
    }
    http_response_code(500);
    $payload = [
        'message' => 'Terjadi fatal error di server.',
        'error_details' => [
            'type'    => get_class($e),
            'message' => $e->getMessage(),
            'file'    => $e->getFile(),
            'line'    => $e->getLine(),
        ],
    ];
    if (function_exists('wp_send_json_error')) {
        wp_send_json_error($payload, 500);
    } else {
        echo json_encode(['success' => false, 'data' => $payload]);
    }
    exit;
}
