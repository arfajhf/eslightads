<?php
/**
 * =========================================================================
 * FILE: index.auto.php (VERSI REFAKTOR)
 * FUNGSI: Menerima dan memproses SATU kata kunci per request.
 * Dirancang untuk bekerja dengan frontend konkuren (multi-thread).
 * =========================================================================
 */

@set_time_limit(600);
header("Content-Type: application/json; charset=UTF-8");

// --- [BOOTSTRAP WORDPRESS & LOAD FUNGSI] ---
// (Bagian bootstrap WordPress Anda sudah benar, tidak perlu diubah)
$wp_root_path = __DIR__;
for ($i = 0; $i < 10; $i++) {
    if (file_exists($wp_root_path . '/wp-load.php')) {
        require_once($wp_root_path . '/wp-load.php');
        break;
    }
    $wp_root_path = dirname($wp_root_path);
}

if (!defined('ABSPATH')) {
    http_response_code(500);
    echo json_encode(['success' => false, 'data' => ['message' => 'FATAL ERROR: Gagal memuat environment WordPress.']]);
    exit;
}

// Muat semua file yang dibutuhkan
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/job-store.php';
require_once __DIR__ . '/includes/article-generator.php';
require_once __DIR__ . '/includes/image-generator-bing.php';
require_once __DIR__ . '/includes/wordpress-handler.php';

// --- [KEAMANAN & SANITASI INPUT] ---
if (!isset($_POST['security']) || !wp_verify_nonce($_POST['security'], 'tigerroi_autopost_nonce')) {
    wp_send_json_error(['message' => 'Validasi keamanan gagal!'], 403);
}
if (!current_user_can('publish_posts')) {
    wp_send_json_error(['message' => 'Anda tidak memiliki izin.'], 403);
}

// Ambil data dari form (sekarang untuk satu kata kunci)
$api_keys = isset($_POST['kunci_api']) ? array_map('sanitize_text_field', (array)$_POST['kunci_api']) : [];
$rotasi_api = sanitize_text_field($_POST['api_mode'] ?? 'rotasi'); // Disesuaikan dengan name di HTML
$keyword = sanitize_text_field($_POST['kata_kunci'] ?? ''); // Hanya satu kata kunci
$bahasa = sanitize_text_field($_POST['bahasa'] ?? $autoPostConfig['article_defaults']['bahasa']);
$gaya_bahasa = sanitize_text_field($_POST['gaya_bahasa'] ?? $autoPostConfig['article_defaults']['gaya_bahasa']);
$kedalaman = sanitize_text_field($_POST['kedalaman_artikel'] ?? $autoPostConfig['article_defaults']['kedalaman_artikel']);
$status_artikel = strtolower(sanitize_text_field($_POST['status_artikel'] ?? 'draft'));
$author_id = absint($_POST['nama_pengguna'] ?? get_current_user_id());
$kategori = sanitize_text_field($_POST['kategori'] ?? 'Uncategorized');
$generate_image = isset($_POST['fitur_gambar']) && $_POST['fitur_gambar'] == '1';
$tag_otomatis = isset($_POST['tag_otomatis']) && $_POST['tag_otomatis'] == '1';
$custom_prompt = sanitize_textarea_field($_POST['customprompt'] ?? '');
$bypass_ai = sanitize_text_field($_POST['bypass_ai'] ?? 'original');

// Validasi data
$api_keys = array_filter($api_keys);
if (empty($api_keys) || empty($keyword)) {
    wp_send_json_error(['message' => 'Kunci API dan Kata Kunci tidak boleh kosong.'], 400);
}
$allowed_statuses = ['publish', 'draft', 'penjadwalan'];
if (!in_array($status_artikel, $allowed_statuses)) {
    $status_artikel = 'draft';
}
$penjadwalan_string = '0_minutes';
if ($status_artikel === 'penjadwalan' || $status_artikel === 'Penjadwalan') {
    $penjadwalan_string = sanitize_text_field($_POST['penjadwalan'] ?? '1_hours');
    $status_artikel = 'future'; 
}

// --- [PROSES UTAMA (TANPA LOOP)] ---
// $logs diinisialisasi setelah job dibuat (lihat TigerROI_AutoPost_JobLog di bawah).

$api_mode = isset($_POST['api_mode']) && $_POST['api_mode'] === 'acak' ? 'acak' : 'rotasi';
$current_api_key = '';
if (!empty($api_keys)) {
    if ($api_mode === 'acak') {
        // Mode Acak
        $current_api_key = $api_keys[array_rand($api_keys)];
    } else {
        // Mode Rotasi (Urutan)
        $keyword_index = absint($_POST['keyword_index'] ?? 0);
        $current_api_key = $api_keys[$keyword_index % count($api_keys)];
    }
}

// --- JOB QUEUE (lightweight) ---
// State job disimpan di tabel tgrroi_autopost_jobs (bukan transient) supaya
// bisa di-list, punya heartbeat, dan menerima log progresif. Lihat job-store.php.
$job_id = TigerROI_AutoPost_Jobs::generate_id();
TigerROI_AutoPost_Jobs::create($job_id, $keyword, 'admin');

// send early response (same JSON structure front-end expects for success)
ignore_user_abort(true);
set_time_limit(0);

ob_start();
header('Content-Type: application/json; charset=UTF-8');
echo json_encode([
    'success' => true,
    'data' => [
        'job_id' => $job_id
    ],
    'message' => 'Permintaan diterima dan diproses di server. Job ID: ' . $job_id
]);
header('Connection: close');
header('Content-Length: ' . ob_get_length());
ob_end_flush();
flush();
if (function_exists('fastcgi_finish_request')) {
    fastcgi_finish_request();
}
// Write-through log: tiap append tersimpan selagi proses berjalan (throttled),
// sehingga polling status memberi progres nyata, bukan menunggu sampai selesai.
$logs = new TigerROI_AutoPost_JobLog($job_id);

// Bug fix: urutan parameter sebelumnya terbalik ($logs <-> $custom_prompt)
$artikel_data = generate_article_content_pro($keyword, $current_api_key, $bahasa, $gaya_bahasa, $kedalaman, $custom_prompt, $logs, $autoPostConfig);
if (!$artikel_data) {
    $error_message = tigerroi_autopost_last_log($logs, "Gagal membuat konten artikel untuk '{$keyword}'.");
    TigerROI_AutoPost_Jobs::fail($job_id, 'Gagal: ' . $error_message, $logs->toArray());
    error_log("[JOB FAILED] {$job_id} keyword={$keyword} reason={$error_message}");
    return;
}

// Handle kategori 'Auto'
if (isset($kategori) && strtolower($kategori) === 'auto') {
    $kategori = $artikel_data['category']; // Ambil dari hasil generate
}

// 3. Simpan Artikel ke WordPress
TigerROI_AutoPost_Jobs::tick($job_id, 'saving_post');
$post_id = save_article_to_wp($artikel_data, $status_artikel, $author_id, $kategori, $bypass_ai, $logs, $penjadwalan_string);
if (is_wp_error($post_id)) {
    $error_message = $post_id->get_error_message();
    TigerROI_AutoPost_Jobs::fail($job_id, 'Gagal simpan ke WordPress: ' . $error_message, $logs->toArray());
    error_log("[JOB FAILED] {$job_id} wp_insert_post error: {$error_message}");
    return;
}

// 4. Buat dan Pasang Featured Image (jika diaktifkan)
if ($generate_image) {
    TigerROI_AutoPost_Jobs::tick($job_id, 'featured_image');
    $last_image_url = set_featured_image_from_bing($keyword, $artikel_data['alt'], $post_id, $artikel_data['keyword'], $logs, $autoPostConfig['image_settings']);
}

// 5. Set Tag Otomatis (jika diaktifkan)
TigerROI_AutoPost_Jobs::tick($job_id, 'tagging');
if ($tag_otomatis && !empty($artikel_data['tags'])) {
    wp_set_post_tags($post_id, explode(',', $artikel_data['tags']), true);
    $logs[] = "Tag otomatis ditambahkan: " . $artikel_data['tags'];
}

// --- [KIRIM HASIL AKHIR UNTUK SATU PROSES] ---
$success_message = "Sukses! Artikel '<a href='" . get_permalink($post_id) . "' target='_blank'>{$artikel_data['judul']}</a>' dibuat.";

$logs->flush();

$final_payload = [
    'success' => true,
    'message' => $success_message,
    'logs' => $logs->toArray(),
    'featured_image_url' => $last_image_url ?? '',
    'post_id' => $post_id,
    'permalink' => get_permalink($post_id)
];

TigerROI_AutoPost_Jobs::finish($job_id, $final_payload, $logs->toArray());

if ( is_plugin_active( 'seo-by-rank-math/rank-math.php' ) ) {
    do_action( 'rank_math/recalculate_scores', $post_id );
}

// optionally write to error_log for debugging
error_log("[JOB DONE] {$job_id} post_id={$post_id}");

/* wp_send_json_success([ */
/*     'message' => $success_message, */
/*     'logs' => $logs, */
/*     'featured_image_url' => $last_image_url */
/* ]); */
