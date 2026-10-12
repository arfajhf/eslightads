<?php

/**
 * =========================================================================
 * FILE: api/page-generator/create-single-page.php
 * FUNGSI: Endpoint panel admin Privacy Policy Generator. Membuat halaman legal
 * (Privacy Policy, Disclaimer, Terms & Conditions, Contact Us, About Us) dan
 * menerapkan template AI.
 *
 * Logika generate-nya sendiri ada di includes/legal-pages.php, dipakai bersama
 * dengan POST /wp-json/tigerroi/v1/manage/legal-pages supaya panel admin dan
 * manager pusat tidak pernah menyimpang perilakunya.
 *
 * KUNCI API: datang dari input user pada form dan dipakai HANYA selama request
 * ini — tidak pernah disimpan ke option, tidak ditulis ke log, dan tidak pernah
 * dikirim balik ke browser. Tidak ada lagi kunci hardcode seperti implementasi
 * lama di add_action_privacy_policy.php.
 * =========================================================================
 */

@set_time_limit(300);
header("Content-Type: application/json; charset=UTF-8");

// --- Bootstrap WordPress ---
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
        echo json_encode([
            'success' => false,
            'message' => 'FATAL ERROR: Gagal memuat environment WordPress (wp-load.php tidak ditemukan).',
            'data'    => ['message' => 'FATAL ERROR: Gagal memuat environment WordPress (wp-load.php tidak ditemukan).'],
        ]);
        exit;
    }
    require_once($wp_load_path);
}

load_wordpress_environment();

require_once TIGERROI_PLUGIN_DIR . 'api/page-generator/includes/legal-pages.php';

// --- Security Validation ---
function validate_request() {
    // Admin login + nonce valid (pola bersama seluruh endpoint standalone api/).
    require_once __DIR__ . '/../guard.php';
    tigerroi_api_require_admin('tigerroi_page_gen_nonce');

    if (!current_user_can('publish_pages')) {
        wp_send_json_error(['message' => 'Anda tidak memiliki izin untuk membuat halaman.'], 403);
    }

    // Generator adalah fitur premium — sama seperti menu-nya, yang disembunyikan
    // oleh hide_menus_on_inactive_license() saat lisensi mati.
    if (class_exists('TigerROI_Helpers') && !TigerROI_Helpers::is_license_active()) {
        wp_send_json_error(['message' => 'Lisensi tidak aktif.'], 403);
    }
}

validate_request();

// --- Input Validation ---
/**
 * Kunci API milik user, dikirim per-request dari form.
 *
 * Sengaja tidak ada fallback ke nilai tersimpan: kunci hidup hanya selama
 * request ini, jadi tidak ada kunci sama sekali kalau user tidak mengisinya.
 */
function get_validated_api_key() {
    $api_key = trim(sanitize_text_field(wp_unslash($_POST['api_key'] ?? '')));

    if ($api_key === '') {
        wp_send_json_error(['message' => 'Kunci API tidak boleh kosong. Masukkan kunci API Anda terlebih dahulu.'], 400);
    }

    if (strlen($api_key) < 16) {
        wp_send_json_error(['message' => 'Kunci API tidak valid — terlalu pendek.'], 400);
    }

    return $api_key;
}

/**
 * Judul yang diminta form. Kosong / tidak dikirim = seluruh daftar default.
 */
function get_requested_titles() {
    $raw = $_POST['pages'] ?? null;
    if (empty($raw)) {
        return [];
    }

    return tigerroi_pagegen_normalize_titles(array_map('sanitize_text_field', (array) wp_unslash($raw)));
}

/**
 * Baris log untuk UI. JS mencocokkan kata "Sukses" untuk mewarnai baris,
 * jadi prefix itu tidak boleh berubah tanpa ikut mengubah view-nya.
 */
function format_log_line(array $row) {
    if (($row['status'] ?? '') === 'created' && !empty($row['url'])) {
        return "Sukses! Halaman '<a href='" . esc_url($row['url']) . "' target='_blank'>" . esc_html($row['title']) . "</a>' berhasil dibuat.";
    }

    if (($row['status'] ?? '') === 'skipped') {
        return 'Info: ' . esc_html($row['message']);
    }

    return esc_html($row['message'] ?? 'Gagal.');
}

// --- Execute ---
$api_key = get_validated_api_key();
$results = tigerroi_pagegen_generate($api_key, get_requested_titles());
$tally   = tigerroi_pagegen_tally($results);

$logs  = array_map('format_log_line', $results);
$total = count($results);
$ok    = $tally['created'] + $tally['skipped'];

wp_send_json_success([
    'message' => "Proses selesai. {$ok} dari {$total} halaman berhasil dibuat atau sudah ada.",
    'logs'    => $logs,
    'summary' => $tally,
]);
