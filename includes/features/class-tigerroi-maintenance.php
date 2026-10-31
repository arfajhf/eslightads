<?php
// Prevent direct access to this file
if (!defined('ABSPATH')) {
    exit;
}
@set_time_limit(600);
class TigerROI_Maintenance {
    public function __construct() {
        $this->register_ajax_hooks();
    }

    private function register_ajax_hooks() {
        add_action('wp_ajax_tigerroi_maint_tables', [$this, 'ajax_get_database_tables']);
        add_action('wp_ajax_tigerroi_maint_optimize', [$this, 'ajax_optimize_database']);
        add_action('wp_ajax_tigerroi_maint_del_revisions', [$this, 'ajax_delete_post_revisions']);
        add_action('wp_ajax_tigerroi_maint_reset_traffic', [$this, 'ajax_reset_traffic_log']);
        /* add_action('wp_ajax_tigerroi_geoip_lookup', [$this, 'ajax_geoip_lookup']); */
    }

    public function ajax_get_database_tables() {
        $this->check_permissions_and_nonce();
        
        $raw_tables = $this->get_raw_table_status();
        $formatted_tables = $this->format_table_status_data($raw_tables);

        wp_send_json_success(['tables' => $formatted_tables]);
    }

    public function ajax_optimize_database() {
        @set_time_limit(600);
        $this->check_permissions_and_nonce();

        global $wpdb;
        $tables = $wpdb->get_col($wpdb->prepare("SHOW TABLES LIKE %s", $wpdb->esc_like($wpdb->prefix) . '%'));

        error_log('[DEBUG] START OPTIMIZE DATABASE'); 
        error_log('[DEBUG] OPTIMIZE DATABASE TABLES:'. json_encode($tables));
        $success_count = 0;
        $fail_count = 0;
        $details = [];

        foreach ($tables as $table) {
            error_log('[DEBUG] OPTIMIZE DATABASE START QUERY OPTIMIZE TABLES:'. json_encode($table));
            if ($wpdb->query("OPTIMIZE TABLE `$table`")) {
                error_log('[DEBUG] OPTIMIZE DATABASE QUERY OPTIMIZE TABLES:'. json_encode($table). ' : SUCCESS');
                $success_count++;
            } else {
                error_log('[DEBUG] OPTIMIZE DATABASE QUERY OPTIMIZE TABLES:'. json_encode($table). ' : FAILED');
                $fail_count++;
                $details[] = "OPTIMIZE $table gagal.";
            }
        }

        error_log('[DEBUG] END OPTIMIZE DATABASE DONE');

        wp_send_json_success([
            'message' => "Proses optimasi selesai: {$success_count} berhasil, {$fail_count} gagal.",
            'detail'  => $details
        ]);
    }

    public function ajax_delete_post_revisions() {
        // 1. Cek izin dan keamanan (saya asumsikan fungsi ini sudah benar)
        $this->check_permissions_and_nonce();
        
        error_log('Nonce check passed'); 
        global $wpdb;

        // 2. Langsung jalankan query DELETE untuk revisi
        // $wpdb->query mengembalikan jumlah baris yang terpengaruh (dihapus)
        $deleted_revisions = $wpdb->query("DELETE FROM {$wpdb->posts} WHERE post_type = 'revision'");

        if ($deleted_revisions === false) {
            // Jika query gagal, kirim pesan error
            wp_send_json_error(['message' => 'Gagal menjalankan query database.']);
        }

        // 3. (Opsional tapi direkomendasikan) Membersihkan relasi taksonomi yang yatim piatu
        $wpdb->query("
            DELETE tr FROM {$wpdb->term_relationships} tr
            LEFT JOIN {$wpdb->posts} p ON p.ID = tr.object_id
            WHERE p.ID IS NULL
        ");

        // 4. (Opsional tapi direkomendasikan) Membersihkan post meta yang yatim piatu
        $wpdb->query("
            DELETE pm FROM {$wpdb->postmeta} pm
            LEFT JOIN {$wpdb->posts} p ON p.ID = pm.post_id
            WHERE p.ID IS NULL
        ");

        // 5. Kirim pesan sukses berdasarkan jumlah baris yang benar-benar dihapus
        if ($deleted_revisions > 0) {
            $message = sprintf('%d revisi artikel berhasil dihapus.', $deleted_revisions);
            error_log('Jumlah revisi dihapus: ' . $deleted_revisions);
            wp_send_json_success(['message' => $message]);
        } else {
            wp_send_json_success(['message' => 'Tidak ada revisi artikel yang ditemukan untuk dihapus.']);
        }
    }
    public function ajax_reset_traffic_log() {
        $this->check_permissions_and_nonce();

        global $wpdb;
        $log_table = $wpdb->prefix . TIGERROI_DB_PREFIX . 'logs';
        
        if (!$wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $log_table))) {
            wp_send_json_error(['message' => "Tabel log tidak ditemukan: $log_table"], 404);
        }

        $wpdb->query("TRUNCATE TABLE `$log_table`");
        wp_send_json_success(['message' => "Log trafik berhasil direset."]);
    }

    /* public function ajax_geoip_lookup() { */
    /*     $this->check_permissions_and_nonce(); */
    /**/
    /*     $ip = isset($_POST['ip']) ? sanitize_text_field($_POST['ip']) : ''; */
    /*     if (!filter_var($ip, FILTER_VALIDATE_IP)) { */
    /*         wp_send_json_error(['message' => 'Alamat IP tidak valid.'], 400); */
    /*     } */
    /**/
    /*     $response = wp_remote_get("http://ip-api.com/json/" . rawurlencode($ip) . "?fields=status,message,country,countryCode,regionName,city,isp,org", [ */
    /*         'timeout' => 10, */
    /*     ]); */
    /**/
    /*     if (is_wp_error($response)) { */
    /*         wp_send_json_error(['message' => $response->get_error_message()], 500); */
    /*     } */
    /**/
    /*     $body = json_decode(wp_remote_retrieve_body($response), true); */
    /*     if (($body['status'] ?? 'fail') !== 'success') { */
    /*         wp_send_json_error(['message' => $body['message'] ?? 'Lookup gagal.'], 400); */
    /*     } */
    /**/
    /*     wp_send_json_success(['geo' => $body]); */
    /* } */

    private function check_permissions_and_nonce() {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'Unauthorized'], 403);
        }
        check_ajax_referer('tigerroi_maintenance_nonce', 'security');
    }

    private function get_raw_table_status() {
        global $wpdb;
        $tables = $wpdb->get_results('SHOW TABLE STATUS', ARRAY_A);
        
        // Fallback jika 'SHOW TABLE STATUS' tidak diizinkan
        if ($tables === null) {
            $db_name = $wpdb->get_var('SELECT DATABASE()');
            $tables = $wpdb->get_results($wpdb->prepare(
                "SELECT TABLE_NAME as Name, ENGINE as Engine, DATA_LENGTH, INDEX_LENGTH, TABLE_ROWS as `Rows`
                 FROM information_schema.TABLES WHERE TABLE_SCHEMA=%s", $db_name
            ), ARRAY_A);
        }
        return $tables;
    }

    private function format_table_status_data($raw_tables) {
        if (empty($raw_tables)) return [];

        global $wpdb;
        $formatted_data = [];

        foreach ($raw_tables as $table) {
            $name = $table['Name'] ?? $table['TABLE_NAME'] ?? '';
            if (!$name || strpos($name, $wpdb->prefix) !== 0) continue;

            $data_size     = (float)($table['Data_length'] ?? $table['DATA_LENGTH'] ?? 0);
            $index_size    = (float)($table['Index_length'] ?? $table['INDEX_LENGTH'] ?? 0);
            $overhead_size = (float)($table['Data_free'] ?? 0);
            $estimated     = (int)($table['Rows'] ?? $table['TABLE_ROWS'] ?? 0);

            // InnoDB estimates are inaccurate. Use exact COUNT(*) only for tables < 10MB.
            // Large tables (e.g. logs at 500MB) use the fast estimate to avoid timeout.
            $is_large = $data_size > 10 * 1024 * 1024;
            if ($is_large) {
                $rows        = $estimated;
                $rows_approx = true;
            } else {
                $rows        = (int)$wpdb->get_var("SELECT COUNT(*) FROM `{$name}`");
                $rows_approx = false;
            }

            $formatted_data[] = [
                'name'        => $name,
                'rows'        => $rows,
                'rows_approx' => $rows_approx,
                'size'        => TigerROI_Helpers::format_bytes($data_size + $index_size),
                'engine'      => $table['Engine'] ?? $table['ENGINE'] ?? '-',
                'overhead'    => TigerROI_Helpers::format_bytes($overhead_size),
            ];
        }
        return $formatted_data;
    }

    public function delete_revised_posts() {
        $args = array(
            'post_type' => 'post', 
            'posts_per_page' => -1, 
            'post_status' => 'any', 
        );

        $posts = get_posts($args);

        foreach ($posts as $post) {
            $revisions = wp_get_post_revisions($post->ID);
            
            if (!empty($revisions)) {
                $latest_revision = array_shift($revisions);

                wp_update_post(array(
                    'ID' => $post->ID,
                    'post_date' => $latest_revision->post_date,
                    'post_title' => $latest_revision->post_title,
                    'post_content' => $latest_revision->post_content,
                    'post_excerpt' => $latest_revision->post_excerpt,
                    'post_modified' => current_time('mysql'),
                ));
            }
        }
        return true;
    }
}