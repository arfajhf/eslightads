<?php
// =========================================================================
// FILE: tigerroi/admin/views/Laporan/tigerroi-laporan.php
// =========================================================================

include "add_action_laporan.php";
$plugin      = TigerROI_Helpers::get_settings();
$plugin_name = $plugin['plugin_name'] ?? 'eslightads.id';

function lpr_page_url(array $extra = []): string {
    $params = array_merge(
        ['page' => 'tigerroi-laporan'],
        [
            'statusf'   => $_GET['statusf']   ?? 'all',
            'date_from' => $_GET['date_from']  ?? '',
            'date_to'   => $_GET['date_to']    ?? '',
            'search_ip' => $_GET['search_ip']  ?? '',
        ],
        $extra
    );
    return admin_url('admin.php?' . http_build_query(array_filter($params, fn($v) => $v !== '')));
}
?>
<div class="wrap bg-slate-50 text-slate-900 min-h-screen dark:bg-[#020617] dark:text-slate-200 transition-colors duration-300" id="ntb-lp-builder" style="margin: 0px 0px 0px -20px; padding-bottom: 2rem;">
    <?php include TIGERROI_PLUGIN_DIR . "admin/views/Layout/navbar.php"; ?>

    <div class="bg-white text-slate-800 border-2 border-slate-200/60 rounded-2xl p-6 lg:p-8 mt-4 mx-5 lg:mx-auto max-w-[1400px] w-full shadow-sm dark:bg-[#0f172a] dark:text-slate-200 dark:border-slate-800/80 transition-colors duration-300">

        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 pb-4 border-b border-slate-100 dark:border-slate-800/60 gap-4">
            <div class="flex items-center gap-4">
                <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi')); ?>" class="p-2 bg-slate-100 text-slate-500 hover:text-indigo-600 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:hover:text-indigo-400 dark:hover:bg-slate-700 rounded-xl transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold !text-slate-900 dark:!text-white">Laporan Analitik</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Analisis trafik dan log kunjungan secara komprehensif.</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <?php foreach ($lpr_filter_chips as $chip): ?>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs">
                        <span class="font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider"><?php echo esc_html($chip['label']); ?></span>
                        <span class="font-mono text-slate-700 dark:text-slate-200"><?php echo esc_html($chip['value']); ?></span>
                    </span>
                <?php endforeach; ?>
                <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi-laporan')); ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-500 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    Reset
                </a>
            </div>
        </div>

        <p class="text-xs text-slate-500 dark:text-slate-400 -mt-4 mb-4">
            Semua statistik di bawah dihitung dari rentang tanggal<?php echo $lpr_search !== '' ? ' dan pencarian IP' : ''; ?> yang sedang diterapkan.
        </p>

        <!-- Stat Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-8 gap-4 mb-8">
            <?php
            $icons_map = [
                'Total'                  => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>',
                'Berhasil'               => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
                'Gagal'                  => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
                '% Trafik valid'         => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>',
                'Tampil LP'              => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>',
                'Tayangan Iklan'         => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>',
                'Klik Iklan'             => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 3-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path></svg>',
                'Durasi Kunjungan (AVG)' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
            ];
            foreach ($stat_cards as $card):
                $svg = $icons_map[$card['label']] ?? '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
                $muted = !empty($card['muted']);
            ?>
                <div class="bg-slate-50 dark:bg-[#111827] border border-slate-200 dark:border-slate-800/80 rounded-2xl p-4 flex flex-col justify-center items-center text-center shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-1<?php echo $muted ? ' opacity-50' : ''; ?>"<?php echo $muted ? ' title="Tidak termasuk filter status yang sedang aktif"' : ''; ?>>
                    <div class="<?= esc_attr($card['color_class']); ?> text-white w-12 h-12 rounded-2xl flex items-center justify-center shadow-md mb-3 bg-gradient-to-br from-white/20 to-transparent">
                        <?php echo $svg; ?>
                    </div>
                    <div class="text-2xl font-extrabold !text-slate-900 dark:!text-white"><?php echo esc_html($card['value']); ?></div>
                    <div class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mt-1"><?php echo esc_html($card['label']); ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Filter -->
        <div class="space-y-6">
            <div class="bg-slate-50 dark:bg-[#111827] border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm">
                <span class="text-lg font-bold !text-slate-900 dark:!text-white mb-4 flex items-center gap-2">
                    <div class="p-1.5 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    </div>
                    Filter Data
                </span>
                <form method="get" action="">
                    <input type="hidden" name="page" value="tigerroi-laporan">
                    <div class="flex flex-wrap items-end gap-4 pt-2">
                        <!-- Status -->
                        <div class="flex-1 min-w-[140px]">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Status</label>
                            <select name="statusf" class="w-full bg-white dark:bg-[#1f2937] border border-slate-300 dark:border-slate-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500/50 outline-none text-slate-900 dark:text-white transition-colors cursor-pointer">
                                <option value="all"     <?php selected($lpr_status, 'all');     ?>>Semua Status</option>
                                <option value="berhasil"<?php selected($lpr_status, 'berhasil');?>>Valid / Berhasil</option>
                                <option value="gagal"   <?php selected($lpr_status, 'gagal');   ?>>Tidak Valid / Gagal</option>
                            </select>
                        </div>
                        <!-- Date From -->
                        <div class="flex-1 min-w-[150px]">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Dari Tanggal</label>
                            <input type="date" name="date_from" value="<?php echo esc_attr($lpr_date_from); ?>"
                                class="w-full bg-white dark:bg-[#1f2937] border border-slate-300 dark:border-slate-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500/50 outline-none text-slate-900 dark:text-white transition-colors">
                        </div>
                        <!-- Date To -->
                        <div class="flex-1 min-w-[150px]">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Sampai Tanggal</label>
                            <input type="date" name="date_to" value="<?php echo esc_attr($lpr_date_to); ?>"
                                class="w-full bg-white dark:bg-[#1f2937] border border-slate-300 dark:border-slate-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500/50 outline-none text-slate-900 dark:text-white transition-colors">
                        </div>
                        <!-- IP Search -->
                        <div class="flex-1 min-w-[160px]">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Cari IP</label>
                            <input type="text" name="search_ip" value="<?php echo esc_attr($lpr_search); ?>" placeholder="192.168.x.x"
                                class="w-full bg-white dark:bg-[#1f2937] border border-slate-300 dark:border-slate-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500/50 outline-none text-slate-900 dark:text-white transition-colors">
                        </div>
                        <!-- Submit -->
                        <div class="w-full md:w-auto">
                            <button type="submit" class="w-full md:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 px-6 rounded-xl flex items-center justify-center gap-2 transition-colors focus:ring-4 focus:ring-indigo-500/30 shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                Terapkan Filter
                            </button>
                        </div>
                        <div class="w-full md:w-auto">
                            <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi-laporan')); ?>" class="w-full md:w-auto bg-white dark:bg-[#1f2937] border border-slate-300 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 font-medium py-2.5 px-5 rounded-xl flex items-center justify-center gap-2 transition-colors">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Data Table -->
            <div class="border border-slate-200 dark:border-slate-800 rounded-2xl p-6 bg-white dark:bg-[#111827] shadow-sm overflow-hidden">
                <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
                    <span class="text-lg font-bold !text-slate-900 dark:!text-white flex items-center gap-2">
                        <div class="p-1.5 bg-sky-100 dark:bg-sky-900/30 text-sky-600 dark:text-sky-400 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                        </div>
                        Data Riwayat Kunjungan
                    </span>
                    <span class="text-sm text-slate-500 dark:text-slate-400">
                        <?php printf(
                            'Menampilkan <strong class="text-slate-700 dark:text-slate-200">%d–%d</strong> dari <strong class="text-slate-700 dark:text-slate-200">%s</strong> baris hasil filter',
                            $lpr_total_rows > 0 ? $lpr_offset + 1 : 0,
                            min($lpr_offset + $lpr_per_page, $lpr_total_rows),
                            number_format($lpr_total_rows)
                        ); ?>
                    </span>
                </div>

                <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700/50">
                    <table class="w-full text-sm text-left text-slate-600 dark:text-slate-400 whitespace-nowrap">
                        <thead class="text-xs text-slate-700 uppercase bg-slate-50 border-b border-slate-200 dark:bg-slate-800/80 dark:text-slate-300 dark:border-slate-700">
                            <tr>
                                <th class="px-4 py-3">#</th>
                                <th class="px-4 py-3">Slug</th>
                                <th class="px-4 py-3">Waktu</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Alamat IP</th>
                                <th class="px-4 py-3">Negara</th>
                                <th class="px-4 py-3">ISP</th>
                                <th class="px-4 py-3">ASN</th>
                                <th class="px-4 py-3">Perangkat</th>
                                <th class="px-4 py-3">OS</th>
                                <th class="px-4 py-3">Merek</th>
                                <th class="px-4 py-3">Model</th>
                                <th class="px-4 py-3">Browser</th>
                                <th class="px-4 py-3">URI Asal</th>
                                <th class="px-4 py-3">Tujuan</th>
                                <th class="px-4 py-3">Referrer</th>
                                <th class="px-4 py-3">User Agent</th>
                                <th class="px-4 py-3 text-center">Tayang</th>
                                <th class="px-4 py-3 text-center">Tampil LP</th>
                                <th class="px-4 py-3 text-center">Klik Iklan</th>
                                <th class="px-4 py-3">Durasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 bg-white dark:bg-slate-800/20">
                            <?php if (!empty($lpr_data)): ?>
                                <?php foreach ($lpr_data as $lpr_idx => $lpr_row): ?>
                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors">
                                        <td class="px-4 py-3 font-medium text-slate-500 dark:text-slate-400 text-xs"><?php echo esc_html($lpr_offset + $lpr_idx + 1); ?></td>
                                        <td class="px-4 py-3"><span class="bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 px-2 py-1 rounded font-mono text-xs"><?php echo esc_html($lpr_row['slug']); ?></span></td>
                                        <td class="px-4 py-3 text-xs text-slate-500 dark:text-slate-400"><?php echo esc_html($lpr_row['date_time']); ?></td>
                                        <td class="px-4 py-3">
                                            <?php if ($lpr_row['status'] === 'valid'): ?>
                                                <span class="inline-flex items-center px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400 ring-1 ring-inset ring-emerald-500/20">Berhasil</span>
                                            <?php elseif ($lpr_row['status'] === 'behaviour_delay_ads'): ?>
                                                <span class="inline-flex items-center px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-teal-100 text-teal-700 dark:bg-teal-500/20 dark:text-teal-400 ring-1 ring-inset ring-teal-500/20">Delay Ads</span>
                                            <?php elseif ($lpr_row['status'] === 'behaviour_cover_ads'): ?>
                                                <span class="inline-flex items-center px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-teal-100 text-teal-700 dark:bg-teal-500/20 dark:text-teal-400 ring-1 ring-inset ring-teal-500/20">Cover Ads</span>
                                            <?php elseif ($lpr_row['status'] === 'behaviour_hide_ads'): ?>
                                                <span class="inline-flex items-center px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-teal-100 text-teal-700 dark:bg-teal-500/20 dark:text-teal-400 ring-1 ring-inset ring-teal-500/20">Hide Ads</span>
                                            <?php elseif ($lpr_row['status'] === 'blacklist_redirect'): ?>
                                                <span class="inline-flex items-center px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-orange-100 text-orange-700 dark:bg-orange-500/20 dark:text-orange-400 ring-1 ring-inset ring-orange-500/20">Blacklist</span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400 ring-1 ring-inset ring-red-500/20"><?php echo esc_html($lpr_row['status']); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3 font-mono text-xs"><?php echo esc_html($lpr_row['ip_address']); ?></td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center px-2 py-1 bg-slate-100 dark:bg-slate-700 rounded text-xs font-semibold text-slate-700 dark:text-slate-300"><?php echo esc_html($lpr_row['country_code']); ?></span>
                                        </td>
                                        <td class="px-4 py-3 max-w-[120px] truncate" title="<?php echo esc_attr($lpr_row['isp']); ?>"><?php echo esc_html($lpr_row['isp']); ?></td>
                                        <td class="px-4 py-3 text-xs"><?php echo esc_html($lpr_row['asn']); ?></td>
                                        <td class="px-4 py-3"><?php echo esc_html($lpr_row['device']); ?></td>
                                        <td class="px-4 py-3"><?php echo esc_html($lpr_row['os_name']); ?></td>
                                        <td class="px-4 py-3"><?php echo esc_html($lpr_row['brand']); ?></td>
                                        <td class="px-4 py-3 text-xs"><?php echo esc_html($lpr_row['model']); ?></td>
                                        <td class="px-4 py-3"><?php echo esc_html($lpr_row['browser_name']); ?></td>
                                        <td class="px-4 py-3"><span class="truncate block max-w-[150px] text-xs text-indigo-500 dark:text-indigo-400" title="<?php echo esc_attr($lpr_row['request_uri']); ?>"><?php echo esc_html($lpr_row['request_uri']); ?></span></td>
                                        <td class="px-4 py-3"><span class="truncate block max-w-[150px] text-xs text-blue-500 dark:text-blue-400" title="<?php echo esc_attr($lpr_row['destination']); ?>"><?php echo esc_html($lpr_row['destination']); ?></span></td>
                                        <td class="px-4 py-3"><span class="truncate block max-w-[120px] text-xs text-slate-400" title="<?php echo esc_attr($lpr_row['referrer']); ?>"><?php echo esc_html($lpr_row['referrer']); ?></span></td>
                                        <td class="px-4 py-3"><span class="truncate block max-w-[150px] text-[10px] text-slate-400" title="<?php echo esc_attr($lpr_row['user_agent']); ?>"><?php echo esc_html($lpr_row['user_agent']); ?></span></td>
                                        <td class="px-4 py-3 font-semibold text-center"><?php echo esc_html($lpr_row['show_ads']); ?></td>
                                        <td class="px-4 py-3 text-center">
                                            <?php if (!empty($lpr_row['tampil_lp'])): ?>
                                                <span class="inline-flex items-center px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400 ring-1 ring-inset ring-emerald-500/20">Ya</span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-500 dark:bg-slate-700/40 dark:text-slate-400 ring-1 ring-inset ring-slate-200 dark:ring-slate-700">Tidak</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <?php $ad_clicks = (int)($lpr_row['ad_clicks'] ?? 0); ?>
                                            <?php if ($ad_clicks > 0): ?>
                                                <span class="inline-flex items-center px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-pink-100 text-pink-700 dark:bg-pink-500/20 dark:text-pink-400 ring-1 ring-inset ring-pink-500/20"><?php echo esc_html($ad_clicks); ?></span>
                                            <?php else: ?>
                                                <span class="text-slate-400 dark:text-slate-600 text-xs">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3 text-xs font-mono">
                                            <?php if ((int)$lpr_row['visit_duration'] > 0): ?>
                                                <?php echo esc_html(tigerroi_format_durasi((int)$lpr_row['visit_duration'])); ?>
                                            <?php else: ?>
                                                <span class="text-slate-400 dark:text-slate-600">—</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="21" class="px-4 py-12 text-center text-slate-400 dark:text-slate-500">
                                        <svg class="w-10 h-10 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <p class="text-sm font-medium">Tidak ada data untuk filter yang dipilih.</p>
                                        <p class="text-xs mt-1"><?php echo esc_html($lpr_date_from . ' → ' . $lpr_date_to . ' · ' . $lpr_status_label . ($lpr_search !== '' ? ' · IP ' . $lpr_search : '')); ?></p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($lpr_total_pages > 1): ?>
                <div class="flex items-center justify-between mt-6 flex-wrap gap-3">
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Halaman <strong class="text-slate-700 dark:text-slate-200"><?php echo $lpr_page; ?></strong> dari <strong class="text-slate-700 dark:text-slate-200"><?php echo $lpr_total_pages; ?></strong>
                    </p>
                    <div class="flex items-center gap-1 flex-wrap">
                        <?php if ($lpr_page > 1): ?>
                            <a href="<?php echo esc_url(lpr_page_url(['paged' => 1])); ?>" class="px-3 py-1.5 text-sm rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-indigo-100 dark:hover:bg-indigo-900/30 hover:text-indigo-700 dark:hover:text-indigo-400 transition-colors">&laquo;</a>
                            <a href="<?php echo esc_url(lpr_page_url(['paged' => $lpr_page - 1])); ?>" class="px-3 py-1.5 text-sm rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-indigo-100 dark:hover:bg-indigo-900/30 hover:text-indigo-700 dark:hover:text-indigo-400 transition-colors">&lsaquo;</a>
                        <?php endif; ?>

                        <?php
                        $lpr_range = 2;
                        $lpr_start = max(1, $lpr_page - $lpr_range);
                        $lpr_end   = min($lpr_total_pages, $lpr_page + $lpr_range);
                        if ($lpr_start > 1): ?>
                            <a href="<?php echo esc_url(lpr_page_url(['paged' => 1])); ?>" class="px-3 py-1.5 text-sm rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-indigo-100 dark:hover:bg-indigo-900/30 transition-colors">1</a>
                            <?php if ($lpr_start > 2): ?><span class="px-2 py-1.5 text-slate-400">…</span><?php endif; ?>
                        <?php endif; ?>

                        <?php for ($lpr_i = $lpr_start; $lpr_i <= $lpr_end; $lpr_i++): ?>
                            <?php if ($lpr_i === $lpr_page): ?>
                                <span class="px-3 py-1.5 text-sm rounded-lg bg-indigo-600 text-white font-semibold shadow-sm"><?php echo $lpr_i; ?></span>
                            <?php else: ?>
                                <a href="<?php echo esc_url(lpr_page_url(['paged' => $lpr_i])); ?>" class="px-3 py-1.5 text-sm rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-indigo-100 dark:hover:bg-indigo-900/30 hover:text-indigo-700 dark:hover:text-indigo-400 transition-colors"><?php echo $lpr_i; ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php if ($lpr_end < $lpr_total_pages): ?>
                            <?php if ($lpr_end < $lpr_total_pages - 1): ?><span class="px-2 py-1.5 text-slate-400">…</span><?php endif; ?>
                            <a href="<?php echo esc_url(lpr_page_url(['paged' => $lpr_total_pages])); ?>" class="px-3 py-1.5 text-sm rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-indigo-100 dark:hover:bg-indigo-900/30 transition-colors"><?php echo $lpr_total_pages; ?></a>
                        <?php endif; ?>

                        <?php if ($lpr_page < $lpr_total_pages): ?>
                            <a href="<?php echo esc_url(lpr_page_url(['paged' => $lpr_page + 1])); ?>" class="px-3 py-1.5 text-sm rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-indigo-100 dark:hover:bg-indigo-900/30 hover:text-indigo-700 dark:hover:text-indigo-400 transition-colors">&rsaquo;</a>
                            <a href="<?php echo esc_url(lpr_page_url(['paged' => $lpr_total_pages])); ?>" class="px-3 py-1.5 text-sm rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-indigo-100 dark:hover:bg-indigo-900/30 hover:text-indigo-700 dark:hover:text-indigo-400 transition-colors">&raquo;</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?php include TIGERROI_PLUGIN_DIR . "admin/views/Layout/footer.php"; ?>