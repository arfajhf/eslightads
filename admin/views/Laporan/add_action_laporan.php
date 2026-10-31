<?php
// =========================================================================
// FILE: tigerroi/admin/views/Laporan/add_action_laporan.php
// =========================================================================

if (!defined('ABSPATH')) exit;

function tigerroi_format_durasi(int $total_detik): string {
    if ($total_detik <= 0) return '0s';
    $jam    = floor($total_detik / 3600);
    $menit  = floor(($total_detik % 3600) / 60);
    $detik  = $total_detik % 60;
    $parts  = [];
    if ($jam)   $parts[] = $jam . 'h';
    if ($menit) $parts[] = $menit . 'm';
    if ($detik) $parts[] = $detik . 's';
    return implode(' ', $parts);
}

global $wpdb;
$table_name = $wpdb->prefix . TIGERROI_DB_PREFIX . 'logs';

// ── Filter parameters (GET) ──────────────────────────────────────────────────
$lpr_status    = sanitize_text_field($_GET['statusf']    ?? 'all');
$_wib          = new DateTime('now', new DateTimeZone('+7'));
$lpr_date_from = sanitize_text_field($_GET['date_from']  ?? (clone $_wib)->modify('-7 days')->format('Y-m-d'));
$lpr_date_to   = sanitize_text_field($_GET['date_to']    ?? $_wib->format('Y-m-d'));
$lpr_search    = sanitize_text_field($_GET['search_ip']  ?? '');

// ── Build WHERE clause ───────────────────────────────────────────────────────
$lpr_valid_status = "'valid', 'behaviour_delay_ads', 'behaviour_hide_ads', 'behaviour_cover_ads'";

$where  = 'date_time BETWEEN %s AND %s';
$params = [$lpr_date_from . ' 00:00:00', $lpr_date_to . ' 23:59:59'];

if ($lpr_search !== '') {
    $where   .= ' AND ip_address LIKE %s';
    $params[] = '%' . $wpdb->esc_like($lpr_search) . '%';
}

// Scope tanggal + IP (tanpa status) — dipakai untuk memecah Berhasil vs Gagal
$where_scope  = $where;
$params_scope = $params;

if ($lpr_status === 'berhasil') {
    $where .= " AND status IN ({$lpr_valid_status})";
} elseif ($lpr_status === 'gagal') {
    $where .= " AND status NOT IN ({$lpr_valid_status})";
}

// ── Aggregate stats (mengikuti filter yang diterapkan) ──────────────────────
$lpr_agg = $wpdb->get_row(
    $wpdb->prepare(
        "SELECT
            COUNT(*) AS total,
            SUM(CASE WHEN status IN ({$lpr_valid_status}) THEN 1 ELSE 0 END) AS berhasil,
            SUM(CASE WHEN status NOT IN ({$lpr_valid_status}) THEN 1 ELSE 0 END) AS gagal,
            SUM(CASE WHEN tampil_lp = 1 THEN 1 ELSE 0 END) AS tampil_lp,
            SUM(show_ads)  AS tayangan,
            SUM(ad_clicks) AS ad_clicks,
            AVG(CASE WHEN status IN ({$lpr_valid_status}) AND visit_duration > 0 THEN visit_duration END) AS dur_avg
         FROM `{$table_name}` WHERE {$where_scope}",
        $params_scope
    ),
    ARRAY_A
) ?: [];

$lpr_total     = (int) ($lpr_agg['total']     ?? 0);
$lpr_success   = (int) ($lpr_agg['berhasil']  ?? 0);
$lpr_invalid   = (int) ($lpr_agg['gagal']     ?? 0);
$lpr_tampil_lp = (int) ($lpr_agg['tampil_lp'] ?? 0);
$lpr_tayangan  = (int) ($lpr_agg['tayangan']  ?? 0);
$lpr_ad_clicks = (int) ($lpr_agg['ad_clicks'] ?? 0);
$lpr_dur_avg   = (int) round((float) ($lpr_agg['dur_avg'] ?? 0));

$lpr_pct_valid = $lpr_total > 0 ? round(($lpr_success / $lpr_total) * 100, 2) : 0;
$lpr_duration  = tigerroi_format_durasi($lpr_dur_avg);

// Kartu Berhasil/Gagal disorot sesuai status yang sedang dipilih
$stat_cards = [
    ['value' => number_format($lpr_total),     'label' => 'Total',                  'color_class' => 'bg-blue-500',  'muted' => false],
    ['value' => number_format($lpr_success),   'label' => 'Berhasil',               'color_class' => 'bg-green-500', 'muted' => $lpr_status === 'gagal'],
    ['value' => number_format($lpr_invalid),   'label' => 'Gagal',                  'color_class' => 'bg-red-500',   'muted' => $lpr_status === 'berhasil'],
    ['value' => $lpr_pct_valid . '%',          'label' => '% Trafik valid',         'color_class' => 'bg-teal-500',  'muted' => false],
    ['value' => number_format($lpr_tampil_lp), 'label' => 'Tampil LP',              'color_class' => 'bg-violet-500','muted' => false],
    ['value' => number_format($lpr_tayangan),  'label' => 'Tayangan Iklan',         'color_class' => 'bg-zinc-500',  'muted' => false],
    ['value' => number_format($lpr_ad_clicks), 'label' => 'Klik Iklan',             'color_class' => 'bg-pink-500',  'muted' => false],
    ['value' => $lpr_duration,                 'label' => 'Durasi Kunjungan (AVG)', 'color_class' => 'bg-stone-500', 'muted' => false],
];

// ── Ringkasan filter aktif (untuk chip di UI) ───────────────────────────────
$lpr_status_label = ['all' => 'Semua Status', 'berhasil' => 'Valid / Berhasil', 'gagal' => 'Tidak Valid / Gagal'][$lpr_status] ?? 'Semua Status';
$lpr_filter_chips = [
    ['label' => 'Periode', 'value' => $lpr_date_from . ' → ' . $lpr_date_to],
    ['label' => 'Status',  'value' => $lpr_status_label],
];
if ($lpr_search !== '') {
    $lpr_filter_chips[] = ['label' => 'IP', 'value' => $lpr_search];
}

// ── Filtered count + paginated rows ─────────────────────────────────────────
$lpr_per_page    = 50;
$lpr_total_rows  = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM `{$table_name}` WHERE {$where}", $params));
$lpr_total_pages = max(1, (int) ceil($lpr_total_rows / $lpr_per_page));
$lpr_page        = min(max(1, (int)($_GET['paged'] ?? 1)), $lpr_total_pages);
$lpr_offset      = ($lpr_page - 1) * $lpr_per_page;

$lpr_data = $wpdb->get_results(
    $wpdb->prepare(
        "SELECT * FROM `{$table_name}` WHERE {$where} ORDER BY id DESC LIMIT %d OFFSET %d",
        array_merge($params, [$lpr_per_page, $lpr_offset])
    ),
    ARRAY_A
);

if ($wpdb->last_error) {
    error_log('[eslightads.id Laporan] DB error: ' . $wpdb->last_error);
}