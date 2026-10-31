<?php

if (!defined('ABSPATH')) {
    exit;
}

class TigerROI_Ajax
{

    private $wpdb = null;
    private $logs_table_name;

    public function __construct()
    {
        global $wpdb;
        $this->wpdb = $wpdb;
        $this->logs_table_name = $this->wpdb->prefix . TIGERROI_DB_PREFIX . 'logs';

        // AJAX Hooks
        add_action('wp_ajax_tigerroi_check_slug', [$this, 'ajax_check_slug_uniqueness']);
        add_action('wp_ajax_tigerroi-log-duration', [$this, 'ajax_update_count_duration']);
        add_action('wp_ajax_nopriv_tigerroi-log-duration', [$this, 'ajax_update_count_duration']);
        add_action('wp_ajax_tigerroi-log-show-ads', [$this, 'ajax_update_show_ads']);
        add_action('wp_ajax_nopriv_tigerroi-log-show-ads', [$this, 'ajax_update_show_ads']);
        add_action('wp_ajax_tigerroi-log-ad-click', [$this, 'ajax_log_ad_click']);
        add_action('wp_ajax_nopriv_tigerroi-log-ad-click', [$this, 'ajax_log_ad_click']);
        add_action('wp_ajax_tigerroi-save-log-inspect', [$this, 'ajax_save_log_inspect']);
        add_action('wp_ajax_tigerroi-vi-fingerprint', [$this, 'ajax_vi_fingerprint']);
        add_action('wp_ajax_nopriv_tigerroi-vi-fingerprint', [$this, 'ajax_vi_fingerprint']);
        add_action('wp_ajax_tigerroi-update-geo-db', [$this, 'ajax_update_geo_db']);
        add_action('wp_ajax_tigerroi-test-geo-ip', [$this, 'ajax_test_geo_ip']);
        add_action('wp_ajax_tigerroi-get-ip-duration', [$this, 'ajax_get_ip_visit_duration']);
        add_action('wp_ajax_tigerroi_blacklist_datatable', [$this, 'ajax_blacklist_datatable']);
        add_action('wp_ajax_tigerroi_toggle_blacklist_status', [$this, 'ajax_toggle_blacklist_status']);
        add_action('wp_ajax_tigerroi_delete_blacklist_ip', [$this, 'ajax_delete_blacklist_ip']);
        add_action('wp_ajax_tigerroi_sync_blacklist', [$this, 'ajax_sync_blacklist']);
    }

    public function ajax_check_slug_uniqueness()
    {
        check_ajax_referer('ntb_slug_check_nonce', 'security');

        if (!current_user_can('edit_posts')) {
            wp_send_json_error(['message' => 'Unauthorized'], 403);
        }

        $slug = isset($_POST['slug']) ? sanitize_title($_POST['slug']) : '';
        if (empty($slug)) {
            wp_send_json_error(['message' => 'Slug tidak boleh kosong.']);
        }

        global $wpdb;
        $landings_table = $wpdb->prefix . TIGERROI_DB_PREFIX . 'landings';
        $count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM `{$landings_table}` WHERE `slug` = %s",
            $slug
        ));

        wp_send_json_success(['unique' => ((int) $count === 0)]);
    }

    public function ajax_update_count_duration()
    {
        $id = (int) ($_REQUEST['id'] ?? 0);
        if ($id <= 0) {
            return $this->send_error('Invalid ID.', 400);
        }

        $duration = (int) ($_REQUEST['duration'] ?? null);
        if ($duration < 1) {
            return $this->send_error('Invalid duration.', 400);
        }

        $updated = $this->wpdb->update(
            $this->logs_table_name,
            ['visit_duration' => $duration],
            ['id' => $id],
            ['%d'],
            ['%d']
        );

        if ($updated === false) {
            return $this->send_error('Update failed.', 500);
        }

        wp_send_json_success(['message' => __('Updated.', 'tigerroi')]);
    }

    public function ajax_update_show_ads()
    {
        $id = (int) ($_REQUEST['id'] ?? 0);
        if ($id <= 0) {
            return $this->send_error('Invalid ID.', 400);
        }

        $count = (int) ($_REQUEST['count'] ?? 0);
        if ($count < 0) {
            return $this->send_error('Invalid count.', 400);
        }

        $updated = $this->wpdb->update(
            $this->logs_table_name,
            ['show_ads' => $count],
            ['id' => $id],
            ['%d'],
            ['%d']
        );

        if ($updated === false) {
            return $this->send_error('Update failed.', 500);
        }

        if (TigerROI_Helpers::has_fast_cache()) {
            TigerROI_Helpers::check_ads_alert();
        }

        wp_send_json_success([
            'message' => 'Updated.',
            'show_ads' => $count,
        ]);
    }

    public function ajax_log_ad_click()
    {
        $id = (int) ($_REQUEST['id'] ?? 0);
        if ($id <= 0) {
            return $this->send_error('Invalid ID.', 400);
        }

        $result = $this->wpdb->query($this->wpdb->prepare(
            "UPDATE `{$this->logs_table_name}` SET `ad_clicks` = `ad_clicks` + 1 WHERE `id` = %d",
            $id
        ));

        if ($result === false) {
            return $this->send_error('Update failed.', 500);
        }

        wp_send_json_success(['message' => 'Ad click recorded.']);
    }

    public function ajax_save_log_inspect()
    {
        $slug = sanitize_text_field($_REQUEST['slug'] ?? '');
        $destination = sanitize_text_field($_REQUEST['destination'] ?? '');

        if (!preg_match('/^[a-zA-Z0-9]+$/', $slug)) {
            return $this->send_error('Invalid slug.', 400);
        }

        if (strlen($slug) > 200) {
            return $this->send_error('Slug is too long.', 403);
        }

        $ip = TigerROI_Helpers::getRealIpAddr();
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown User Agent';
        $geo_data = (new TigerROI_GeoCountry($ip))->getRecord();
        $device_info = (new TigerROI_DeviceDetector($user_agent))->getDeviceInfo();
        $referrer = $_SERVER['HTTP_REFERER'] ?? 'No referrer';

        $browser_name = $device_info['bot_info']['name'] ?? $device_info['client']['name'] ?? '';

        $data = [
            'date_time' => TigerROI_Helpers::current_date_time(),
            'slug' => $slug,
            'status' => 'inspect_element',
            'ip_address' => $ip,
            'country_code' => $geo_data['country']['country_name'] ?? 'UNKNOWN COUNTRY',
            'isp' => strtolower($geo_data['asn']['name'] ?? ''),
            'asn' => $geo_data['asn']['asn'] ?? '',
            'os_name' => $device_info['os']['name'] ?? '',
            'device' => $device_info['device'] ?? '',
            'brand' => $device_info['brand'] ?? '',
            'model' => $device_info['model'] ?? '',
            'browser_name' => $browser_name,
            'request_uri' => $destination,
            'destination' => $destination,
            'referrer' => $referrer,
            'user_agent' => $user_agent,
        ];

        $this->wpdb->insert($this->logs_table_name, $data);
        wp_send_json_success([
            'message' => 'OK',
            'id' => $this->wpdb->insert_id,
        ]);
    }

    public function ajax_update_geo_db()
    {
        check_ajax_referer('tigerroi_update_geo_db_nonce');

        if (empty($_POST['db_name'])) {
            wp_send_json_error(['message' => 'Nama database tidak ditemukan.'], 400);
        }

        $token = '09edae3d33e7fd';
        $db_name = sanitize_key($_POST['db_name']);
        $final_path = TIGERROI_PLUGIN_DIR . '/database/GeoIp/' . $db_name . '.mmdb';
        $tmp_path = $final_path . '.tmp';
        $download_url = 'https://ipinfo.io/data/free/' . $db_name . '.mmdb?token=' . $token;

        $ch = curl_init($download_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 300);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
        $content = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($content === false || $http_code !== 200) {
            wp_send_json_error([
                'message' => 'Gagal mengunduh file. HTTP Code: ' . $http_code . ', Error: ' . $error,
            ], 400);
        }

        if (file_put_contents($tmp_path, $content) === false) {
            wp_send_json_error(['message' => 'Gagal menyimpan file ke server.'], 400);
        }

        if (filesize($tmp_path) === 0) {
            unlink($tmp_path);
            wp_send_json_error(['message' => 'File yang diunduh kosong (0 KB).'], 400);
        }

        if (!rename($tmp_path, $final_path)) {
            wp_send_json_error(['message' => 'Gagal menimpa file database lama.'], 500);
        }

        wp_send_json_success([
            'message' => 'Database ' . $db_name . '.mmdb berhasil diperbarui!',
        ]);
    }

    public function ajax_test_geo_ip()
    {
        check_ajax_referer('ntb_geoip_test_nonce');

        $ip = isset($_POST['ip_address']) ? sanitize_text_field($_POST['ip_address']) : '';
        $user_agent = isset($_POST['user_agent']) ? sanitize_text_field($_POST['user_agent']) : '';

        if (empty($ip) || !filter_var($ip, FILTER_VALIDATE_IP)) {
            wp_send_json_error(['message' => 'Alamat IP tidak valid.'], 400);
        }

        if (empty($user_agent)) {
            wp_send_json_error(['message' => 'User Agent tidak boleh kosong.'], 400);
        }

        $geo_data = (new TigerROI_GeoCountry($ip))->getRecord();
        $device_detector = new TigerROI_DeviceDetector($user_agent);
        $device_info = $device_detector->getDeviceInfo();

        wp_send_json_success([
            'geoData' => $geo_data,
            'deviceInfo' => $device_info,
        ]);
    }

    public function ajax_get_ip_visit_duration()
    {
        $ip = isset($_POST['ip_address']) ? sanitize_text_field($_POST['ip_address']) : '';
        if (empty($ip) || !filter_var($ip, FILTER_VALIDATE_IP)) {
            $ip = TigerROI_Helpers::getRealIpAddr();
        }

        $duration_data = TigerROI_Helpers::get_ip_visit_duration($ip);
        $visit_count = TigerROI_Helpers::get_ip_visit_count($ip);

        wp_send_json_success([
            'ip_address' => $ip,
            'total_seconds' => $duration_data['total_seconds'],
            'formatted_duration' => $duration_data['formatted'],
            'visit_count' => $visit_count,
            'records_count' => $duration_data['records_count'],
            'first_visit' => $duration_data['first_visit'],
            'last_visit' => $duration_data['last_visit'],
        ]);
    }

    public function ajax_sync_blacklist()
    {
        check_ajax_referer('tigerroi_blacklist', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }

        $inserted_behaviour = TigerROI_Helpers::sync_logs_to_blacklist_v3();
        $inserted_asn = TigerROI_Helpers::sync_logs_to_blacklist_by_device_detector();

        wp_send_json_success([
            'message' => 'Sinkronisasi selesai.',
            'inserted_behaviour' => $inserted_behaviour,
            'inserted_asn_group' => $inserted_asn,
            'total_inserted' => $inserted_behaviour + $inserted_asn,
        ]);
    }

    public function ajax_vi_fingerprint(): void
    {
        $id = intval($_POST['id'] ?? 0);
        $fingerprint = sanitize_text_field($_POST['fingerprint'] ?? '');
        $fp_source = preg_replace('/[^a-z]/', '', sanitize_text_field($_POST['fs'] ?? ''));

        if ($id <= 0) {
            wp_die('', '', ['response' => 204]);
        }

        $transient_data = get_transient('tgrroi_vi_' . $id);
        if (empty($transient_data) || empty($transient_data['callback_url'])) {
            wp_die('', '', ['response' => 204]);
        }

        delete_transient('tgrroi_vi_' . $id);

        wp_remote_post($transient_data['callback_url'], [
            'headers' => ['Content-Type' => 'application/json'],
            'body' => wp_json_encode([
                'source' => 'php',
                'kind' => 'pageview',
                'payload' => [
                    'slug' => $transient_data['slug'],
                    'status' => $transient_data['status'],
                    'ip' => $transient_data['ip'],
                    'country' => $transient_data['country'],
                    'domain' => $transient_data['domain'],
                    'fingerprint' => $fingerprint,
                    'fp_src' => $fp_source,
                    'cookies' => $_COOKIE,
                    'ts' => $transient_data['ts'] ?? (int) round(microtime(true) * 1000),
                    'ts_sent' => (int) round(microtime(true) * 1000),
                ],
            ]),
            'blocking' => false,
            'timeout' => 5,
        ]);

        wp_die('', '', ['response' => 204]);
    }

    private function send_error($message, $status_code)
    {
        wp_send_json_error(['message' => __($message, 'tigerroi')], $status_code);
        exit;
    }

    public function ajax_blacklist_datatable()
    {
        check_ajax_referer('tigerroi_blacklist', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }

        if (!class_exists('TigerROI_Helpers') || !TigerROI_Helpers::is_license_active()) {
            wp_send_json_error('License is not active');
        }

        $table_name = $this->wpdb->prefix . 'tigerroi_blacklist';
        $draw = intval($_POST['draw'] ?? 0);
        $start = intval($_POST['start'] ?? 0);
        $length = intval($_POST['length'] ?? 10);
        $search = sanitize_text_field($_POST['search']['value'] ?? '');
        $order_col_idx = intval($_POST['order'][0]['column'] ?? 0);
        $order_dir = ($_POST['order'][0]['dir'] ?? 'desc') === 'asc' ? 'ASC' : 'DESC';

        $columns = ['id', 'ip_address', 'reason', 'status', 'date_added'];
        $order_column = $columns[$order_col_idx] ?? 'date_added';

        $where_clause = 'WHERE 1=1';
        $params = [];

        // Filter Status
        if (!empty($_POST['statusf']) && $_POST['statusf'] !== 'all') {
            $where_clause .= ' AND status = %s';
            $params[] = sanitize_text_field($_POST['statusf']);
        }

        // Filter Reason
        if (!empty($_POST['reasonf']) && $_POST['reasonf'] !== 'all') {
            $reason_filter = sanitize_text_field($_POST['reasonf']);
            if ($reason_filter === 'ASN blocked') {
                $where_clause .= ' AND reason LIKE %s';
                $params[] = '%ASN blocked%';
            } elseif ($reason_filter === 'Manual') {
                $where_clause .= ' AND reason LIKE %s';
                $params[] = '%Manual%';
            } else {
                $where_clause .= ' AND reason NOT LIKE %s AND reason NOT LIKE %s';
                $params[] = '%ASN blocked%';
                $params[] = '%Manual%';
            }
        }

        // Filter Daterange
        if (!empty($_POST['daterange'])) {
            $tz = new DateTimeZone('+7');
            $now = new DateTime('now', $tz);
            $daterange = sanitize_text_field($_POST['daterange']);

            if ($daterange === 'Today') {
                $where_clause .= ' AND DATE(date_added) = %s';
                $params[] = $now->format('Y-m-d');
            } elseif ($daterange === 'Yesterday') {
                $where_clause .= ' AND DATE(date_added) = %s';
                $params[] = (clone $now)->modify('-1 day')->format('Y-m-d');
            } elseif ($daterange === 'Last 7 days') {
                $where_clause .= ' AND DATE(date_added) >= %s';
                $params[] = (clone $now)->modify('-7 days')->format('Y-m-d');
            } elseif ($daterange === 'Last 30 days') {
                $where_clause .= ' AND DATE(date_added) >= %s';
                $params[] = (clone $now)->modify('-30 days')->format('Y-m-d');
            } elseif (strpos($daterange, ' - ') !== false) {
                $parts = array_map('trim', explode(' - ', $daterange));
                if (count($parts) === 2) {
                    $start_date = date('Y-m-d', strtotime($parts[0]));
                    $end_date = date('Y-m-d', strtotime($parts[1]));
                    if ($start_date && $end_date) {
                        $where_clause .= ' AND DATE(date_added) BETWEEN %s AND %s';
                        $params[] = $start_date;
                        $params[] = $end_date;
                    }
                }
            }
        }

        // Search Keyword
        if (!empty($search)) {
            $where_clause .= ' AND (ip_address LIKE %s OR reason LIKE %s)';
            $params[] = '%' . $this->wpdb->esc_like($search) . '%';
            $params[] = '%' . $this->wpdb->esc_like($search) . '%';
        }

        // Total Count
        $total_records = intval($this->wpdb->get_var("SELECT COUNT(*) FROM {$table_name}"));

        // Filtered Count
        if (empty($params)) {
            $filtered_records = $total_records;
        } else {
            $count_sql = "SELECT COUNT(*) FROM {$table_name} " . $where_clause;
            $filtered_records = intval($this->wpdb->get_var($this->wpdb->prepare($count_sql, ...$params)));
        }

        // Data Query
        $pagination_params = array_merge($params, [$start, $length]);
        $data_sql = "SELECT id, ip_address, reason, status, date_added FROM {$table_name} "
            . $where_clause . " ORDER BY {$order_column} {$order_dir} LIMIT %d, %d";
        $rows = $this->wpdb->get_results($this->wpdb->prepare($data_sql, ...$pagination_params), ARRAY_A);

        $data = [];
        foreach ($rows as $row) {
            $reason = $row['reason'];
            if (strpos($reason, 'ASN blocked') !== false) {
                $reason = 'ASN Blocked';
            } elseif (strpos($reason, 'Manual') !== false) {
                $reason = 'Manual';
            } else {
                $reason = substr($reason, 0, 60);
            }

            $actions = '<button class="btn-toggle-status bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded text-xs" data-ip="'
                . esc_attr($row['ip_address']) . '" data-status="' . esc_attr($row['status']) . '">'
                . ($row['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan') . '</button>';
            $actions .= ' <button class="btn-delete-ip bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs" data-ip="'
                . esc_attr($row['ip_address']) . '">Hapus</button>';

            $status_badge = $row['status'] === 'active'
                ? '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-900 text-green-300">Aktif</span>'
                : '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-500 text-gray-100">Tidak Aktif</span>';

            $data[] = [
                'id' => $row['id'],
                'ip_address' => $row['ip_address'],
                'reason' => $reason,
                'status' => $status_badge,
                'date_added' => $row['date_added'],
                'actions' => $actions,
            ];
        }

        wp_send_json([
            'draw' => $draw,
            'recordsTotal' => $total_records,
            'recordsFiltered' => $filtered_records,
            'data' => $data,
        ]);
    }

    public function ajax_toggle_blacklist_status()
    {
        check_ajax_referer('tigerroi_blacklist', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }

        if (!class_exists('TigerROI_Helpers') || !TigerROI_Helpers::is_license_active()) {
            wp_send_json_error('License is not active');
        }

        $ip = sanitize_text_field($_POST['ip'] ?? '');
        $status = sanitize_text_field($_POST['status'] ?? 'active');
        $table_name = $this->wpdb->prefix . 'tigerroi_blacklist';

        if (empty($ip) || !filter_var($ip, FILTER_VALIDATE_IP)) {
            wp_send_json_error('Invalid IP address');
        }

        $updated = $this->wpdb->update(
            $table_name,
            ['status' => $status],
            ['ip_address' => $ip],
            ['%s'],
            ['%s']
        );

        if ($updated === false) {
            wp_send_json_error('Update failed');
        }

        error_log('Blacklist IP status updated: ' . $ip . ' -> ' . $status);
        wp_send_json_success('Status updated');
    }

    public function ajax_delete_blacklist_ip()
    {
        check_ajax_referer('tigerroi_blacklist', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }

        if (!class_exists('TigerROI_Helpers') || !TigerROI_Helpers::is_license_active()) {
            wp_send_json_error('License is not active');
        }

        $ip = sanitize_text_field($_POST['ip'] ?? '');
        $table_name = $this->wpdb->prefix . 'tigerroi_blacklist';

        if (empty($ip) || !filter_var($ip, FILTER_VALIDATE_IP)) {
            wp_send_json_error('Invalid IP address');
        }

        $deleted = $this->wpdb->delete(
            $table_name,
            ['ip_address' => $ip],
            ['%s']
        );

        if ($deleted === false) {
            wp_send_json_error('Delete failed');
        }

        error_log('Blacklist IP deleted: ' . $ip);
        wp_send_json_success('IP deleted');
    }
}