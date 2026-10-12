<?php
// File: wp-content/plugins/tigerroi/api/beranda/dashboard.php
// =========================================================================
// API ENDPOINT UNTUK MENGAMBIL DATA STATISTIK BERANDA
// =========================================================================

// Memuat lingkungan WordPress
require_once( '../../../../../wp-load.php' );

// Mengatur header untuk respons JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

global $wpdb;
$landing_pages_table = $wpdb->prefix . TIGERROI_DB_PREFIX . 'landings';
$auto_post_table = $wpdb->prefix . 'posts';
// Tambahkan nama tabel lain di sini jika ada (misal: auto_post, laporan)

// Inisialisasi data statistik
$stats = [
    'total_lp' => 0,
    'active_lp' => 0,
    'total_autopost' => 0, // Placeholder
    'total_laporan' => 0,  // Placeholder
];

// 1. Mengambil Statistik Landing Page
if ($wpdb->get_var("SHOW TABLES LIKE '$landing_pages_table'") === $landing_pages_table) {
    $stats['total_lp'] = (int) $wpdb->get_var("SELECT COUNT(id) FROM $landing_pages_table");
    $stats['active_lp'] = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(id) FROM $landing_pages_table WHERE status = %s", '1'));
    
    $stats['total_autopost'] = (int) $wpdb->get_var("SELECT COUNT(id) FROM $auto_post_table");
}

// 2. Mengambil 5 Landing Page Terbaru
$recent_lps = $wpdb->get_results(
    "SELECT * FROM {$landing_pages_table} ORDER BY created_at DESC LIMIT 3",
    ARRAY_A
);

// Menyiapkan data respons
$response_data = [
    'stats' => $stats,
    'recent_lps' => $recent_lps,
];

// Mengirim data sebagai JSON
wp_send_json_success($response_data);
