<?php
/**
 * =========================================================================
 * FILE: index.auto.php (File Utama)
 * FUNGSI: Menerima request, memvalidasi input, dan mengorkestrasi
 * proses pembuatan artikel dari awal hingga akhir.
 * =========================================================================
 */

@set_time_limit(600);
header("Content-Type: application/json; charset=UTF-8");

// --- [BOOTSTRAP WORDPRESS & LOAD FUNGSI & KONFIGURASI] ---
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
    echo json_encode(['success' => false, 'message' => 'FATAL ERROR: Gagal memuat environment WordPress.']);
    exit;
}

// Muat semua file yang dibutuhkan
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/article-generator.php';
require_once __DIR__ . '/includes/image-generator-bing.php';
require_once __DIR__ . '/includes/wordpress-handler.php';

// require_once TIGERROI_PLUGIN_DIR . 'api/autoPost/includes/config.php';
// require_once TIGERROI_PLUGIN_DIR . 'api/autoPost/includes/article-generator.php';
// require_once TIGERROI_PLUGIN_DIR . 'api/autoPost/includes/image-generator-bing.php';
// require_once TIGERROI_PLUGIN_DIR . 'api/autoPost/includes/wordpress-handler.php';


// --- [KEAMANAN & SANITASI INPUT] ---
if (!isset($_POST['security']) || !wp_verify_nonce($_POST['security'], 'tigerroi_autopost_nonce')) {
    wp_send_json_error(['message' => 'Validasi keamanan gagal!'], 403);
}
if (!current_user_can('publish_posts')) {
    wp_send_json_error(['message' => 'Anda tidak memiliki izin.'], 403);
}

// Ambil data dari form, gunakan config sebagai fallback
$api_keys = isset($_POST['kunci_api']) ? array_map('sanitize_text_field', (array)$_POST['kunci_api']) : [];
$rotasi_api = sanitize_text_field($_POST['rotasi'] ?? $autoPostConfig['article_defaults']['rotasi_api']);
$bahasa = sanitize_text_field($_POST['bahasa'] ?? $autoPostConfig['article_defaults']['bahasa']);
$gaya_bahasa = sanitize_text_field($_POST['gaya_bahasa'] ?? $autoPostConfig['article_defaults']['gaya_bahasa']);
$kedalaman = sanitize_text_field($_POST['kedalaman_artikel'] ?? $autoPostConfig['article_defaults']['kedalaman_artikel']);
$status_artikel = strtolower(sanitize_text_field($_POST['status_artikel'] ?? $autoPostConfig['article_defaults']['status_artikel']));
$author_id = absint($_POST['nama_pengguna'] ?? $autoPostConfig['wordpress_defaults']['default_author_id']);
if ($author_id === 0) $author_id = get_current_user_id();
$kategori = isset($_POST['kategori']) ? sanitize_text_field($_POST['kategori']) : 'Uncategorized';
$keyword = sanitize_text_field($_POST['kata_kunci'] ?? '');

/* if ($kategori_id === 0) $kategori_id = get_option('default_category'); */
$kata_kunci_raw = sanitize_textarea_field($_POST['kata_kunci'] ?? '');
$delay = absint($_POST['delay'] ?? $autoPostConfig['api_settings']['delay']);
$generate_image = isset($_POST['fitur_gambar']) && $_POST['fitur_gambar'] == '1';
$custom_prompt = sanitize_textarea_field($_POST['customprompt'] ?? '');
$tag_otomatis = isset($_POST['tag_otomatis']) && $_POST['tag_otomatis'] == '1';
$bypass_ai = sanitize_text_field($_POST['bypass_ai'] ?? 'original');

// Validasi data
$api_keys = array_filter($api_keys);
$kata_kunci_list = array_filter(array_map('trim', explode("\n", $kata_kunci_raw)));
if (empty($api_keys) || empty($kata_kunci_list)) {
    wp_send_json_error(['message' => 'Kunci API dan Kata Kunci tidak boleh kosong.'], 400);
}
$allowed_statuses = ['publish', 'draft', 'pending', 'private'];
if (!in_array($status_artikel, $allowed_statuses)) {
    $status_artikel = 'draft';
}

// --- [PROSES UTAMA] ---
$logs = [];
$sukses_count = 0;
$api_key_index = 0;
$last_image_url = null;

foreach ($kata_kunci_list as $keyword) {
    // 1. Rotasi API key
    if ($rotasi_api === 'acak') {
        $current_api_key = $api_keys[array_rand($api_keys)];
    } else {
        $current_api_key = $api_keys[$api_key_index % count($api_keys)];
        $api_key_index++;
    }

    // 2. Buat Konten Artikel
    // $artikel_data = generate_article_content($keyword, $current_api_key, $bahasa, $gaya_bahasa, $kedalaman, $logs, $autoPostConfig);
    // if (!$artikel_data) {
    //     if ($delay > 0) sleep($delay);
    //     continue;
    // }

    $artikel_data = generate_article_content($keyword, $current_api_key, $bahasa, $gaya_bahasa, $kedalaman, $logs, $custom_prompt, $autoPostConfig);
    if (!$artikel_data) {
        if ($delay > 0) sleep($delay);
        continue;
    }

    if (isset($kategori) && $kategori === 'Auto') {
        $kategori = $artikel_data['category'];
    }
    // 3. Simpan Artikel ke WordPress
    $post_id = save_article_to_wp($artikel_data, $status_artikel, $author_id, $kategori, $bypass_ai, $logs);
    if (is_wp_error($post_id)) {
        if ($delay > 0) sleep($delay);
        continue;
    }

    // 4. Buat dan Pasang Featured Image (jika diaktifkan)
    if ($generate_image) {
        $last_image_url = set_featured_image_from_bing($keyword, $post_id, $logs, $autoPostConfig['image_settings']);
    }

    if ($tag_otomatis) {
        // log tags 
        $logs[] = 'Tag otomatis: '. $artikel_data['tags'];
        wp_set_post_tags($post_id, explode(',', $artikel_data['tags']), true);
        // $logs[] = "Tag otomatis berhasil ditambahkan untuk artikel '<a href='" . get_permalink($post_id) . "' target='_blank'>{$artikel_data['judul']}</a>'. Tags: {$artikel_data['tags']}";
    }
    
    $logs[] = "Sukses! Artikel '<a href='" . get_permalink($post_id) . "' target='_blank'>{$artikel_data['judul']}</a>' dibuat dengan status [" . ucfirst($status_artikel) . "].";
    $sukses_count++;
    
    if ($delay > 0 && ($sukses_count < count($kata_kunci_list))) {
        sleep($delay);
    }
}

// --- [KIRIM HASIL AKHIR] ---
wp_send_json_success([
    'message' => "Proses selesai. {$sukses_count} dari " . count($kata_kunci_list) . " artikel berhasil dibuat.",
    'logs' => $logs,
    'featured_image_url' => $last_image_url
]);
