<?php

/**
 * =========================================================================
 * FILE: includes/image-generator-bing.php
 * FUNGSI: Mengelola pencarian gambar dari Bing, mengunggahnya,
 * dan menetapkannya sebagai featured image.
 * =========================================================================
 */

if (!function_exists('set_featured_image_from_bing')) {
    function set_featured_image_from_bing($keyword, $alt, $post_id, $alt_text, &$logs, $config_options = [])
    {
        // Cek jika menggunakan sumber gambar kustom dari config.php
        if (($config_options['custom_source']['enabled'] ?? false) && !empty($config_options['custom_source']['content'])) {
            $logs[] = "Menggunakan sumber gambar kustom untuk '{$keyword}'.";
            $custom_images = $config_options['custom_source']['content'];
            shuffle($custom_images);
            $image_url = $custom_images[0][0] ?? null;
            $image_alt = $custom_images[0][1] ?? $keyword;

            if ($image_url) {
                $attachment_id = upload_image_from_url($image_url, $post_id, $alt_text, $logs);
                if ($attachment_id && !is_wp_error($attachment_id)) {
                    set_post_thumbnail($post_id, $attachment_id);
                    $logs[] = "Gambar kustom berhasil dipasang untuk '{$keyword}'.";
                    return wp_get_attachment_url($attachment_id);
                }
            }
            $logs[] = "Gagal memproses gambar kustom.";
            return null;
        }

        // Proses Scraping dari Bing
        $bing_options = $config_options['bing_scraper'] ?? [];
        $result = grabImageUrlsAndDescriptions($keyword, $bing_options, $logs);

        if (empty($result)) {
            $logs[] = "Tidak ada gambar valid yang ditemukan di Bing untuk '{$keyword}'.";
            return null;
        }

        $index = array_rand($result);
        $first_valid_image = $result[$index];
        $image_url = $first_valid_image['url'];
        $image_alt = $first_valid_image['desc'];

        $attachment_id = upload_image_from_url($image_url, $post_id, $alt_text, $logs);
        if ($attachment_id && !is_wp_error($attachment_id)) {
            set_post_thumbnail($post_id, $attachment_id);
            error_log("Gambar dari Bing untuk '{$keyword}' berhasil ditemukan dan dipasang.");
            error_log("🖼️ Featured image diset dari Bing: " . $image_url. ' | Post ID: '. $post_id. ' - index image:'. $index);

            if (count($result) > 0) {
                $index = array_rand($result);
                $body_img = $result[$index];

                $post = get_post($post_id);
                $content = $post->post_content;
                $alt = !empty($alt) ? esc_attr($alt) : $keyword;
                $img_html = '<figure style="margin:24px 0;text-align:center;"><img src="' . esc_url($body_img['url']) . '" alt="' . esc_attr($alt) . '" style="max-width:100%;border-radius:10px;height:auto;"><figcaption style="font-size:13px;color:#6b7280;">Image: ' . ucfirst($alt) . '</figcaption></figure>';
                $content = preg_replace('/(<h2[^>]*>.*?<\/h2>)/', '$1' . $img_html, $content, 1);
                error_log("📸 Gambar kedua dari Bing disisipkan di body artikel.". ' | Post ID: '. $post_id. ' - index image:'. $index);

                $update = wp_update_post([
                    'ID' => $post_id,
                    'post_content' => $content,
                ]);
            }
            return wp_get_attachment_url($attachment_id);
        }

        $logs[] = "Gagal mengunggah gambar yang ditemukan dari Bing untuk '{$keyword}'.";
        return null;
    }
}

if (!function_exists('grabImageUrlsAndDescriptions')) {
    function grabImageUrlsAndDescriptions($searchQuery, $options, &$logs)
    {
        $searchUrl = "https://www.bing.com/images/search?q=" . urlencode($searchQuery) . "&first=1";
        $valid_images = [];
        $max_attempts =  1;

        error_log('Grab image with query: '. $searchQuery. ', total attempt: '. $max_attempts);

        for ($attempt = 1; $attempt <= $max_attempts; $attempt++) {
            error_log('Grab image with query: '. $searchQuery. ', trying attempt: '. $attempt);
            $response = wp_remote_get($searchUrl, ['user-agent' => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'timeout' => 60]);
            if (is_wp_error($response)) continue;

            $htmlContent = wp_remote_retrieve_body($response);
            preg_match_all('/murl&quot;:&quot;([^&]+)&quot;/', $htmlContent, $matchesUrl);
            preg_match_all('/desc&quot;:&quot;([^&]+)&quot;/', $htmlContent, $matchesDesc);

            $imageUrls = $matchesUrl[1] ?? [];
            $imageDescs = $matchesDesc[1] ?? [];

            if (empty($imageUrls)) continue;

            $image_count = min(count($imageUrls), count($imageDescs));

            error_log('Grab image with query: '. $searchQuery. ', image count: '. $image_count);
            for ($i = 0; $i < $image_count; $i++) {
                $imageUrlInit = html_entity_decode($imageUrls[$i]);
                $imageDesc = html_entity_decode($imageDescs[$i]);
                $imageUrl = $imageUrlInit;

                if ($options['compress'] ?? false) {
                    $randi = rand(0, 2);
                    $imageUrl = preg_replace("/^(https?:\/\/)(.*)$/", "\$1i" . $randi . ".wp.com/\$2?w=1200", $imageUrlInit);
                }

                if ($options['verify'] ?? false) {
                    $headers = @get_headers($imageUrl, 1);
                    if (!$headers || strpos($headers[0], '200') === false) continue;

                    $sizeImg = @getimagesize($imageUrl);
                    $minWidth = $options['min_width'] ?? 700;
                    if (!$sizeImg || $sizeImg[0] < $minWidth || $sizeImg[0] < $sizeImg[1]) continue;
                }

                $valid_images[] = ['url' => $imageUrl, 'desc' => $imageDesc ?: $searchQuery];
                if (count($valid_images) >= 10) break;
            }
            sleep(1);
        }
        error_log('Grab image with query: '. $searchQuery. ', finish'. ' | data: '. json_encode($valid_images));

        return $valid_images;
    }
}

if (!function_exists('upload_image_from_url')) {
    function upload_image_from_url($image_url, $post_id, $alt_text, &$logs)
    {
        $image_data = @file_get_contents($image_url);
        if ($image_data === false) {
            $logs[] = "Gagal mengunduh gambar dari: " . esc_url($image_url);
            return new WP_Error('download_failed', 'Gagal mengunduh gambar.');
        }

        $file_name = sanitize_title($alt_text) . '.jpg';
        $upload = wp_upload_bits($file_name, null, $image_data);
        if (!empty($upload['error'])) {
            return new WP_Error('upload_failed', $upload['error']);
        }

        $attachment = ['post_mime_type' => wp_check_filetype(basename($upload['file']), null)['type'], 'post_title' => sanitize_text_field($alt_text), 'post_content' => '', 'post_status' => 'inherit'];
        $attach_id = wp_insert_attachment($attachment, $upload['file'], $post_id);
        if (is_wp_error($attach_id)) return $attach_id;

        require_once(ABSPATH . 'wp-admin/includes/image.php');
        $attach_data = wp_generate_attachment_metadata($attach_id, $upload['file']);
        wp_update_attachment_metadata($attach_id, $attach_data);
        update_post_meta($attach_id, '_wp_attachment_image_alt', $alt_text);

        return $attach_id;
    }
}
