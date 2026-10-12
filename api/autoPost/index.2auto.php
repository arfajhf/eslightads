<?php

/**
 * =========================================================================
 * FILE: api/autoPost/index.auto.php
 * FUNGSI: Menerima request, menyuruh AI membuat KONTEN ARTIKEL dan GAMBAR,
 * dan mempublikasikannya.
 * VERSI: Final (Retry Logic Diterapkan).
 * =========================================================================
 */

@set_time_limit(600);
header("Content-Type: application/json; charset=UTF-8");

$logs = [];

// --- [FUNGSI PEMBUATAN ARTIKEL] ---
if (!function_exists('generate_article_content')) {
    /**
     * Menghasilkan konten artikel (judul dan isi) menggunakan API Gemini.
     * Fungsi ini sekarang memiliki mekanisme coba-ulang jika parsing JSON gagal.
     * @param array &$logs Array untuk menyimpan log proses (passed by reference).
     */
    function generate_article_content($keyword, $current_api_key, $bahasa, $gaya_bahasa, $kedalaman, &$logs)
    {
        $max_retries = 3; // Jumlah maksimal percobaan
        for ($attempt = 1; $attempt <= $max_retries; $attempt++) {
            $promptArticle = "Tolong buatkan artikel SEO friendly yang menarik dan informatif dalam bahasa {$bahasa} dengan gaya bahasa '{$gaya_bahasa}'. Artikel harus memiliki kedalaman materi '{$kedalaman}'. Topik utama artikel adalah: '{$keyword}'.\n\nFormat balasan harus dalam bentuk JSON seperti ini:\n{\n \"judul\": \"Judul Artikel Di Sini\",\n \"konten\": \"<p>Paragraf pertama di sini.</p><p>Paragraf kedua di sini.</p>...\"\n}";

            $gemini_api_url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . $current_api_key;
            $response = wp_remote_post($gemini_api_url, [
                'method'  => 'POST',
                'headers' => ['Content-Type' => 'application/json'],
                'body'    => json_encode(['contents' => [['parts' => [['text' => $promptArticle]]]]]),
                'timeout' => 120,
            ]);

            if (is_wp_error($response)) {
                $logs[] = "Gagal menghubungi API artikel untuk '{$keyword}': " . $response->get_error_message();
                return null; // Langsung gagal jika koneksi error
            }

            $response_body = wp_remote_retrieve_body($response);
            $response_data = json_decode($response_body, true);

            if (!isset($response_data['candidates'][0]['content']['parts'][0]['text'])) {
                $finish_reason = $response_data['candidates'][0]['finishReason'] ?? 'Tidak diketahui';
                $error_message = $response_data['error']['message'] ?? 'Format respons tidak dikenal.';
                $logs[] = "Gagal membuat konten untuk '{$keyword}'. Alasan: {$finish_reason}. Detail: {$error_message}.";
                return null; // Gagal jika respons tidak mengandung teks
            }

            $artikel_json_string = $response_data['candidates'][0]['content']['parts'][0]['text'];
            $artikel_json_string = preg_replace('/^```json\s*/', '', $artikel_json_string);
            $artikel_json_string = preg_replace('/\s*```$/', '', $artikel_json_string);
            $artikel_data = json_decode($artikel_json_string, true);

            // [PERBAIKAN] Cek apakah JSON valid. Jika ya, keluar dari loop.
            if (json_last_error() === JSON_ERROR_NONE && isset($artikel_data['judul']) && isset($artikel_data['konten'])) {
                return $artikel_data; // Sukses, kembalikan data
            }

            // Jika gagal dan masih ada percobaan, log dan coba lagi
            if ($attempt < $max_retries) {
                $logs[] = "Gagal mem-parsing JSON untuk '{$keyword}' (Percobaan {$attempt}/{$max_retries}). Mencoba lagi...";
                sleep(2); // Beri jeda 2 detik sebelum mencoba lagi
            } else {
                // Jika semua percobaan gagal, log error final
                $logs[] = "Gagal mem-parsing JSON dari AI untuk '{$keyword}' setelah {$max_retries} percobaan. JSON mentah terakhir: " . esc_html($artikel_json_string);
                return null;
            }
        }
        
        return null; // Seharusnya tidak akan sampai sini, tapi sebagai fallback
    }
}

// --- [FUNGSI PEMBUATAN GAMBAR] ---
if (!function_exists('set_featured_image')) {
    /**
     * Membuat featured image menggunakan API Gemini Image, mengunggahnya ke WordPress,
     * dan menetapkannya ke sebuah post.
     * @param array &$logs Array untuk menyimpan log proses (passed by reference).
     * @return string|null URL gambar yang berhasil dibuat, atau null jika gagal.
     */
    function set_featured_image($keyword, $post_id, $api_key, &$logs)
    {
        $prompt = "A highly detailed, photorealistic, and professional photograph representing the concept of '{$keyword}'. The image should be clean, with a clear main subject, perfect for a blog's featured image. Ensure the style is natural and original, not a generic stock photo. CRUCIAL: The image must be entirely original, copyright-free, and contain no watermarks, logos, or text.";
        $api_url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-image-preview:generateContent?key=' . $api_key;
        $payload = [
            'contents' => [['parts' => [['text' => $prompt]]]],
            'generationConfig' => ['responseModalities' => ['TEXT', 'IMAGE']]
        ];

        $response = wp_remote_post($api_url, [
            'method'  => 'POST',
            'headers' => ['Content-Type' => 'application/json'],
            'body'    => json_encode($payload),
            'timeout' => 120,
        ]);

        if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
            $error_body = is_wp_error($response) ? $response->get_error_message() : wp_remote_retrieve_body($response);
            $logs[] = "Gagal menghubungi API gambar untuk '{$keyword}': " . $error_body;
            return null;
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);
        $image_base64 = null;
        if (isset($body['candidates'][0]['content']['parts']) && is_array($body['candidates'][0]['content']['parts'])) {
            foreach ($body['candidates'][0]['content']['parts'] as $part) {
                if (isset($part['inlineData']['data'])) {
                    $image_base64 = $part['inlineData']['data'];
                    break;
                }
            }
        }

        if (!$image_base64) {
            $logs[] = "Gagal mendapatkan data gambar dari respons API untuk '{$keyword}'.";
            return null;
        }

        $image_data = base64_decode($image_base64);
        $file_name = sanitize_title($keyword) . '.png';
        $upload = wp_upload_bits($file_name, null, $image_data);

        if (!empty($upload['error'])) {
            $logs[] = "Gagal mengunggah gambar untuk '{$keyword}': " . $upload['error'];
            return null;
        }

        $file_path = $upload['file'];
        $file_url = $upload['url'];
        $file_type = wp_check_filetype($file_name, null);

        $attachment = [
            'post_mime_type' => $file_type['type'],
            'post_title'     => 'Gambar untuk artikel: ' . sanitize_text_field($keyword),
            'post_content'   => '',
            'post_status'    => 'inherit'
        ];

        $attach_id = wp_insert_attachment($attachment, $file_path, $post_id);
        if (is_wp_error($attach_id)) {
            $logs[] = "Gagal menyisipkan attachment untuk '{$keyword}': " . $attach_id->get_error_message();
            return $file_url;
        }

        require_once(ABSPATH . 'wp-admin/includes/image.php');
        $attach_data = wp_generate_attachment_metadata($attach_id, $file_path);
        wp_update_attachment_metadata($attach_id, $attach_data);
        set_post_thumbnail($post_id, $attach_id);

        return $file_url;
    }
}

// --- [BOOTSTRAP WORDPRESS] ---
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

// --- [KEAMANAN & SANITASI INPUT] ---
if (!isset($_POST['security']) || !wp_verify_nonce($_POST['security'], 'tigerroi_autopost_nonce')) {
    wp_send_json_error(['message' => 'Validasi keamanan gagal!'], 403);
}
if (!current_user_can('publish_posts')) {
    wp_send_json_error(['message' => 'Anda tidak memiliki izin.'], 403);
}

$api_keys = isset($_POST['kunci_api']) ? array_map('sanitize_text_field', (array)$_POST['kunci_api']) : [];
$rotasi_api = sanitize_text_field($_POST['rotasi'] ?? 'acak');
$bahasa = sanitize_text_field($_POST['bahasa'] ?? 'English');
$gaya_bahasa = sanitize_text_field($_POST['gaya_bahasa'] ?? 'Bahasa Santai Resmi');
$kedalaman = sanitize_text_field($_POST['kedalaman_artikel'] ?? 'Oasis of knowledge (L4)');
$status_artikel = strtolower(sanitize_text_field($_POST['status_artikel'] ?? 'draft'));
$author_id = absint($_POST['nama_pengguna'] ?? get_current_user_id());
$kategori_id = absint($_POST['kategori'] ?? get_option('default_category'));
$kata_kunci_raw = sanitize_textarea_field($_POST['kata_kunci'] ?? '');
$delay = absint($_POST['delay'] ?? 0);
$generate_image = isset($_POST['fitur_gambar']) && $_POST['fitur_gambar'] == '1';

// Validasi data
$api_keys = array_filter($api_keys);
if (empty($api_keys) || empty($kata_kunci_raw)) {
    wp_send_json_error(['message' => 'Kunci API dan Kata Kunci tidak boleh kosong.'], 400);
}
$kata_kunci_list = array_filter(array_map('trim', explode("\n", $kata_kunci_raw)));
if (empty($kata_kunci_list)) {
    wp_send_json_error(['message' => 'Tidak ada kata kunci valid untuk diproses.'], 400);
}
$allowed_statuses = ['publish', 'draft', 'pending', 'private'];
if (!in_array($status_artikel, $allowed_statuses)) {
    $status_artikel = 'draft';
}

// --- [PROSES UTAMA] ---
$sukses_count = 0;
$api_key_index = 0;
$last_image_url = null;

foreach ($kata_kunci_list as $keyword) {
    // Rotasi API key
    if ($rotasi_api === 'acak') {
        $current_api_key = $api_keys[array_rand($api_keys)];
    } else {
        $current_api_key = $api_keys[$api_key_index % count($api_keys)];
        $api_key_index++;
    }

    // [PERBAIKAN] Panggil fungsi dengan melewatkan $logs by reference
    $artikel_data = generate_article_content($keyword, $current_api_key, $bahasa, $gaya_bahasa, $kedalaman, $logs);
    if (!$artikel_data) {
        if ($delay > 0) sleep($delay);
        continue; // Lanjutkan ke keyword berikutnya jika artikel gagal dibuat
    }

    // Buat post di WordPress
    $post_data = [
        'post_title'    => sanitize_text_field($artikel_data['judul']),
        'post_content'  => wp_kses_post($artikel_data['konten']),
        'post_status'   => $status_artikel,
        'post_author'   => $author_id,
        'post_category' => [$kategori_id],
    ];
    $post_id = wp_insert_post($post_data, true);

    if (is_wp_error($post_id)) {
        $logs[] = "Gagal menyimpan artikel untuk '{$keyword}': " . $post_id->get_error_message();
        if ($delay > 0) sleep($delay);
        continue;
    }

    // Buat dan Pasang Featured Image (jika diaktifkan)
    if ($generate_image) {
        // [PERBAIKAN] Panggil fungsi dengan melewatkan $logs by reference
        $last_image_url = set_featured_image($keyword, $post_id, $current_api_key, $logs);
    }

    $logs[] = "Sukses! Artikel '<a href='" . get_permalink($post_id) . "' target='_blank'>{$artikel_data['judul']}</a>' dibuat dengan status [" . ucfirst($status_artikel) . "].";
    $sukses_count++;

    if ($delay > 0) {
        sleep($delay);
    }
}

// --- [KIRIM HASIL AKHIR] ---
$final_message = "Proses selesai. {$sukses_count} dari " . count($kata_kunci_list) . " artikel berhasil dibuat.";
wp_send_json_success([
    'message' => $final_message,
    'logs' => $logs,
    'featured_image_url' => $last_image_url
]);

