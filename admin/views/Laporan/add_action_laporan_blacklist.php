<?php
// =========================================================================
// FILE: tigerroi/admin/views/Laporan/add_action_laporan_blacklist.php
// FUNGSI: Menangani logika laporan blacklist (fetch data, filter, statistik)
// =========================================================================

global $wpdb;

// Inisialisasi variabel
$data = [];
$stat_cards = [];
$no = 1;
$table_blacklist = $wpdb->prefix . 'tigerroi_blacklist';

// ===================================================================
// STATISTIK
// ===================================================================

// 1. Total IP Blacklist
$total_blacklist = $wpdb->get_var("SELECT COUNT(*) FROM {$table_blacklist}");

// 2. IP Aktif
$total_active = $wpdb->get_var("SELECT COUNT(*) FROM {$table_blacklist} WHERE status = 'active'");

// 3. IP Tidak Aktif
$total_inactive = $wpdb->get_var("SELECT COUNT(*) FROM {$table_blacklist} WHERE status = 'inactive'");

// 4. Blocked by ASN
$blocked_by_asn = $wpdb->get_var("SELECT COUNT(*) FROM {$table_blacklist} WHERE reason LIKE '%ASN blocked%'");

// Setup stat cards
$stat_cards = [
    [
        'label'      => 'Total Blacklist',
        'value'      => $total_blacklist ?? 0,
        'color_class'=> 'bg-gradient-to-br from-red-500 to-red-600 text-white',
        'icon_class' => 'bg-red-400/30',
        'svg'        => '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm-1 5a1 1 0 1 1 2 0v4a1 1 0 1 1-2 0V7zm1 8a1 1 0 1 0 0 2 1 1 0 0 0 0-2z" clip-rule="evenodd"/></svg>',
    ],
    [
        'label'      => 'IP Aktif',
        'value'      => $total_active ?? 0,
        'color_class'=> 'bg-gradient-to-br from-green-500 to-green-600 text-white',
        'icon_class' => 'bg-green-400/30',
        'svg'        => '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2a10 10 0 1 0 0 20A10 10 0 0 0 12 2zm3.707 8.707-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 1 1 1.414-1.414L11 12.586l3.293-3.293a1 1 0 0 1 1.414 1.414z" clip-rule="evenodd"/></svg>',
    ],
    [
        'label'      => 'IP Tidak Aktif',
        'value'      => $total_inactive ?? 0,
        'color_class'=> 'bg-gradient-to-br from-gray-500 to-gray-600 text-white',
        'icon_class' => 'bg-gray-400/30',
        'svg'        => '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm-1 5a1 1 0 0 1 2 0v6a1 1 0 0 1-2 0V7z" clip-rule="evenodd"/></svg>',
    ],
    [
        'label'      => 'Blocked ASN',
        'value'      => $blocked_by_asn ?? 0,
        'color_class'=> 'bg-gradient-to-br from-orange-500 to-orange-600 text-white',
        'icon_class' => 'bg-orange-400/30',
        'svg'        => '<svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18"/></svg>',
    ],
];

// ===================================================================
// FETCH DATA DENGAN FILTER
// ===================================================================

$query = "SELECT * FROM {$table_blacklist} WHERE 1=1";
$where_conditions = [];

// Filter Status
if (!empty($_POST['statusf']) && $_POST['statusf'] !== 'all') {
    $where_conditions[] = $wpdb->prepare("status = %s", sanitize_text_field($_POST['statusf']));
}

// Filter Alasan
if (!empty($_POST['reasonf']) && $_POST['reasonf'] !== 'all') {
    $reason_filter = sanitize_text_field($_POST['reasonf']);
    if ($reason_filter === 'ASN blocked') {
        $where_conditions[] = "reason LIKE '%ASN blocked%'";
    } elseif ($reason_filter === 'Manual') {
        $where_conditions[] = "reason LIKE '%Manual%'";
    } else {
        $where_conditions[] = "reason NOT LIKE '%ASN blocked%' AND reason NOT LIKE '%Manual%'";
    }
}

// Filter Tanggal
if (!empty($_POST['daterange'])) {
    $date_range = sanitize_text_field($_POST['daterange']);

    $tz_wib  = new DateTimeZone('+7');
    $now_wib = new DateTime('now', $tz_wib);
    if ($date_range === 'Today') {
        $where_conditions[] = $wpdb->prepare("DATE(date_added) = %s", $now_wib->format('Y-m-d'));
    } elseif ($date_range === 'Yesterday') {
        $where_conditions[] = $wpdb->prepare("DATE(date_added) = %s", (clone $now_wib)->modify('-1 day')->format('Y-m-d'));
    } elseif ($date_range === 'Last 7 days') {
        $where_conditions[] = $wpdb->prepare("DATE(date_added) >= %s", (clone $now_wib)->modify('-7 days')->format('Y-m-d'));
    } elseif ($date_range === 'Last 30 days') {
        $where_conditions[] = $wpdb->prepare("DATE(date_added) >= %s", (clone $now_wib)->modify('-30 days')->format('Y-m-d'));
    } elseif (strpos($date_range, ' - ') !== false) {
        $dates = array_map('trim', explode(' - ', $date_range));
        if (count($dates) === 2) {
            $start_date = date('Y-m-d', strtotime($dates[0]));
            $end_date   = date('Y-m-d', strtotime($dates[1]));
            if ($start_date && $end_date) {
                $where_conditions[] = $wpdb->prepare("DATE(date_added) BETWEEN %s AND %s", $start_date, $end_date);
            }
        }
    }
}

// Gabung WHERE conditions
$query = "SELECT 1"; // placeholder - table data will be served via AJAX datatable

// Do not pre-load large data sets here. DataTables will request data via AJAX.
// $data remains empty for server-side processing.
// $data = [];