<?php
// (Kode debug ini boleh dihapus atau biarkan saja)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// Set header untuk respons JSON dan izin CORS
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


// Membangun path ke folder root WordPress secara dinamis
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

// Include file Class Template
include_once 'template.landing.php';

// Ambil data JSON dari body request
$data = json_decode(file_get_contents("php://input"));

// =====================================================================
// ## BAGIAN YANG DIUBAH ADA DI SINI ##
// =====================================================================

// Fungsi untuk membuat slug unik (didefinisikan di sini)
function generate_unique_slug($slug_awal) {
    global $wpdb;
    $table_name = $wpdb->prefix . TIGERROI_DB_PREFIX . 'landings';
    $counter = 1;
    $new_slug = $slug_awal;

    // Lakukan loop selama slug yang baru masih ada di database
    while ($wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $table_name WHERE slug = %s", $new_slug)) > 0) {
        // Jika sudah ada, tambahkan akhiran angka (contoh: my-slug-1, my-slug-2)
        $new_slug = $slug_awal . '-' . $counter;
        $counter++;
    }

    return $new_slug;
}

// =====================================================================

// Validasi input awal: pastikan data JSON ada
if (empty($data)) {
    http_response_code(400);
    echo json_encode(["message" => "Gagal: Tidak ada data input atau format JSON salah."]);
    exit;
}

// Jika Title Option Auto
if (empty($data->title)) {
    // Menghasilkan sebuah ID unik
    $idUnik = uniqid();
    
    // Menggabungkan string "Watch Now " dengan ID unik
    $data->title = "Watch Now 😉" . $idUnik;
}

// Validasi input awal
if (empty($data->slug) || empty($data->title)) {
    http_response_code(400);
    echo json_encode(["message" => "Gagal: slug dan title wajib diisi."]);
    exit;
}

// =====================================================================


// Gunakan objek database global $wpdb dari WordPress
global $wpdb;

// Buat objek Template baru dan kasih koneksi $wpdb
$template = new Template($wpdb);

// Validasi slug unik
if ($template->isSlugExists($data->slug)) {
    http_response_code(409); // Conflict
    echo json_encode(["message" => "Gagal: Slug '{$data->slug}' sudah digunakan."]);
    exit;
}

// Ambil slug dari input, lalu langsung proses untuk memastikan keunikannya
$unique_slug = generate_unique_slug($data->slug);

// Sanitasi & isi semua properti objek Template
$template->slug = $data->slug;
$template->status = $data->status ?? '1';
$template->title = isset($data->title) ? htmlspecialchars(strip_tags($data->title)) : '';
$template->title_option = $data->title_option ?? 'random';

// Logika untuk Deskripsi
if (isset($data->description_option) && $data->description_option === 'auto') {
    $template->description = TigerROI_Helpers::generate_auto_description($data);
} else {
    $template->description = isset($data->description) ? htmlspecialchars(strip_tags($data->description)) : '';
}

error_log('[API/CREATE-LANDING]: description_option: '. $data->description_option);
error_log('[API/CREATE-LANDING]: description: '. $template->description);

// $template->description = isset($data->description) ? htmlspecialchars(strip_tags($data->description)) : '';
$template->inject_keywords = $data->inject_keywords ?? '';
$template->description_option = $data->description_option ?? 'custom';
$template->template_file = $data->template_file ?? '';
$template->template_name = $data->template_name ?? '';
$template->random_template_method = $data->random_template_method ?? '';
$template->random_template_file = $data->random_template_file ?? '';
$template->random_template_file_afs = $data->random_template_file_afs ?? '';
$template->post_urls = $data->post_urls ?? '';
$template->redirect_post_option = $data->redirect_post_option ?? 'custom';
$template->timer_auto_refresh = $data->timer_auto_refresh ?? '0';
$template->auto_refresh_option = $data->auto_refresh_option ?? '';
$template->ctr_threshold_high = floatval($data->ctr_threshold_high ?? 9.0);
$template->ctr_threshold_low = floatval($data->ctr_threshold_low ?? 5.0);
$template->protect_elementor = $data->protect_elementor ?? '';
$template->referrer_option = $data->referrer_option ?? '';
// ⛔ 'ponsel', not '' and not 'semua'. '' is unrecognised, so isDeviceAllowed() refuses every
// visitor; 'semua' is wider than the create form's own default (it marks Hanya Ponsel selected),
// and a wider default serves the real landing to a desktop visitor instead of the decoy.
$template->device_view = $data->device_view ?? 'ponsel';
$template->videos_floating_option = $data->videos_floating_option ?? '';
$template->timer_auto_pause_video = $data->timer_auto_pause_video ?? '0';
$template->video_urls = isset($data->video_urls) && is_array($data->video_urls) ? json_encode($data->video_urls, JSON_UNESCAPED_SLASHES) : '[]';
$template->universal_image_urls = isset($data->universal_image_urls) && is_array($data->universal_image_urls) ? json_encode($data->universal_image_urls, JSON_UNESCAPED_SLASHES) : '[]';
$template->landing_image_urls = $data->landing_image_urls ?? '';
$template->number_images_displayed = $data->number_images_displayed ?? 0;
$template->custom_html = $data->custom_html ?? '';
$template->parameter_key = $data->parameter_key ?? '';
$template->parameter_value = $data->parameter_value ?? '';
$template->max_refresh = $data->max_refresh ?? 3;

// Logika untuk URL Cloaking
// $cloaking_url = '';
// if (isset($data->redirect_post_option) && $data->redirect_post_option === 'cloaking_url') {
//     if (!empty($data->cloaking_url) && filter_var($data->cloaking_url, FILTER_VALIDATE_URL)) {
//         $cloaking_url = $data->cloaking_url;
//     } else {
//         // Jika URL cloaking tidak valid atau kosong, gunakan default
//         $cloaking_url = 'https://www.youtube.com/watch?v=ZmmYnGKdibA';
//     }
// }
// $template->cloaking_url = $cloaking_url ?? '';
$template->cloaking_url = $data->cloaking_url ?? '';
$template->custom_template_builder = $data->custom_template_builder ?? '[]';


// Ambil data dari input
// $ntb_slug = sanitize_text_field($_POST['ntb_slug']);

// Panggil method create()
if ($template->create()) {
    wp_cache_delete('all_landings', 'tigerroi');

    $baseUrl = home_url();

    http_response_code(201); // Created
    echo json_encode([
        "message" => "Template berhasil dibuat!",
        "new_id" => $template->id, // Kirim balik ID yang baru dibuat
        "new_slug" => $template->slug // Kirim balik Slug yang baru dibuat
    ]);
} else {
    http_response_code(500); // Internal Server Error
    echo json_encode(["message" => "Gagal membuat template.", "db_error" => $wpdb->last_error]);
}
