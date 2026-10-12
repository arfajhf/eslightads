<?php

/**
 * =========================================================================
 * FILE: includes/wordpress-handler.php
 * FUNGSI: Mengelola interaksi dengan database WordPress (menyimpan post).
 * =========================================================================
 */

require_once __DIR__ . '/bypass-ai.php';
if (!function_exists('save_article_to_wp')) {
    /**
     * Menyimpan data artikel sebagai post baru di WordPress.
     * @return int|WP_Error ID post yang baru dibuat atau WP_Error jika gagal.
     */
    function save_article_to_wp($artikel_data, $status, $author_id, $category, $bypass_ai, &$logs, $penjadwalan_string = '0_minutes')
    {
        $category_name = $category;
        $category_slug = sanitize_title($category);

        // Cari atau buat kategori jika belum ada 
        $existing_category = get_term_by('slug', $category_slug, 'category');

        if (!$existing_category) {
            $new_category = wp_insert_term($category_name, 'category', ['slug' => $category_slug]);
            $category_id = $new_category['term_id'];
        } else {
            $category_id = $existing_category->term_id;
        }

        $title = $artikel_data['judul'];
        $clean_title = trim(preg_replace('/\([^()]*\)/', '', $title));
        $clean_title = trim(preg_replace('/decoding/i', '', $clean_title));

        $content = $artikel_data['konten'];
        $content = bypass_ai($content, $bypass_ai);
        $meta_description = sanitize_text_field($artikel_data['description']);
        $permalink = isset($artikel_data['slug']) ? sanitize_text_field($artikel_data['slug']) : null;
        $post_data = [
            'post_title'    => sanitize_text_field($clean_title),
            'post_content'  => wp_kses_post($content),
            'post_status'   => $status,
            'post_author'   => $author_id,
            'post_excerpt'  => $meta_description
        ];

        if (isset($permalink)) {
            $post_data['post_name'] = $permalink;
        }

        error_log('Autopost Status: '. $status. ' penjadwalan_string: '. $penjadwalan_string); 
        if ($status === 'future' && $penjadwalan_string !== '0_minutes') {
            error_log('Autopost Jadwalkeun: '. $status. ' penjadwalan_string: '. $penjadwalan_string);
            list($value, $unit) = explode('_', $penjadwalan_string);
            $value = absint($value);
            
            $current_timestamp = current_time('timestamp');
            $future_timestamp = $current_timestamp + ($value * ($unit === 'minutes' ? 60 : 3600));

            $post_data['post_date'] = date('Y-m-d H:i:s', $future_timestamp);
            $post_data['post_date_gmt'] = get_gmt_from_date($post_data['post_date']);
            $post_data['post_status'] = 'future';
            
            $logs[] = "Artikel '{$clean_title}' dijadwalkan untuk terbit dalam {$value} {$unit}.";
        }

        $post_id = wp_insert_post($post_data, true);

        if (is_wp_error($post_id)) {
            $logs[] = "Gagal menyimpan artikel '{$clean_title}': " . $post_id->get_error_message();
        }

        wp_set_post_categories($post_id, $category_id);
        TigerROI_AutoLinkService::inject($post_id, $category);
        error_log("🔗 Internal link (Recommended Box) berhasil diinject.");

        if ( is_plugin_active( 'seo-by-rank-math/rank-math.php' ) ) {
            $focusKeyword = isset($artikel_data['keyword']) ? sanitize_text_field($artikel_data['keyword']) : $clean_title;
            update_post_meta( $post_id, 'rank_math_focus_keyword', $focusKeyword );
        }

        return $post_id;
    }
}
