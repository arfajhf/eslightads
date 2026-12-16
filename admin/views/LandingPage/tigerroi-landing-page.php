<?php
// =========================================================================
// FILE: tigerroi/admin/views/LandingPage/tigerroi-landing-page.php
// FUNGSI: Menampilkan halaman informasi Landing Page.
// =========================================================================

include "add_action_landingpage.php"; // Memastikan semua aksi yang diperlukan sudah ditambahkan
?>
<div class="wrap bg-slate-50 text-slate-900 min-h-screen dark:bg-[#020617] dark:text-slate-200 transition-colors duration-300" id="ntb-lp-builder" style="margin: 0px 0px 0px -20px; padding-bottom: 2rem;">
    <!-- Navbar -->
    <?php include TIGERROI_PLUGIN_DIR . "admin/views/Layout/navbar.php"; ?>

    <!-- Main Content Panel -->
    <div class="mt-4 mx-5 lg:mx-auto max-w-[1400px] w-full flex flex-col gap-6">
        
        <!-- Header & Toolbar -->
        <div class="bg-white text-slate-800 border border-slate-200/80 rounded-2xl p-6 shadow-sm dark:bg-[#0f172a] dark:text-slate-200 dark:border-slate-800/80 transition-colors duration-300">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6 pb-6 border-b border-slate-100 dark:border-slate-700/80">
                <div class="flex items-center gap-4">
                    <div class="flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-black !text-slate-800 dark:!text-white tracking-tight">Manajemen Landing Page</h1>
                        <p class="text-sm !text-slate-500 dark:!text-slate-400 mt-1">Kelola seluruh halaman, parameter pelacak, dan sakelar perlindungan trafik.</p>
                    </div>
                </div>
                
                <!-- Internal Badge -->
                <div class="hidden md:inline-flex items-center px-4 py-2 rounded-full bg-amber-100/80 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300 border border-amber-200 dark:border-amber-800/50 shadow-sm text-xs font-bold uppercase tracking-wider">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Konsumsi Internal
                </div>
            </div>

            <!-- Bulk Actions -->
            <div class="flex flex-wrap items-center gap-3">
                <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi-create-landing')); ?>"
                    class="group inline-flex items-center font-bold rounded-xl text-sm px-5 py-2.5 transition-all duration-300 shadow-sm hover:shadow focus:ring-4 !text-emerald-700 dark:!text-emerald-300 !bg-emerald-50 dark:!bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 focus:ring-emerald-500/20 hover:-translate-y-0.5">
                    <svg class="w-4 h-4 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Buat LP Baru
                </a>
                
                <div class="h-6 w-px bg-slate-200 dark:bg-slate-700 mx-1 hidden sm:block"></div>
                
                <a href="#" class="group inline-flex items-center font-bold rounded-xl text-sm px-4 py-2.5 transition-all duration-300 shadow-sm hover:shadow focus:ring-4 !text-indigo-700 dark:!text-indigo-300 !bg-indigo-50 dark:!bg-indigo-500/10 border border-indigo-200 dark:border-indigo-500/30 focus:ring-indigo-500/20 hover:-translate-y-0.5" id="ntb-bulk-duplicate-btn">
                    <svg class="w-4 h-4 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    Ganda
                </a>

                <a href="#" class="group inline-flex items-center font-bold rounded-xl text-sm px-4 py-2.5 transition-all duration-300 shadow-sm hover:shadow focus:ring-4 !text-sky-700 dark:!text-sky-300 !bg-sky-50 dark:!bg-sky-500/10 border border-sky-200 dark:border-sky-500/30 focus:ring-sky-500/20 hover:-translate-y-0.5" id="ntb-bulk-export-btn">
                    <svg class="w-4 h-4 mr-2 group-hover:-translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    Ekspor
                </a>
                
                <a href="#" class="group inline-flex items-center font-bold rounded-xl text-sm px-4 py-2.5 transition-all duration-300 shadow-sm hover:shadow focus:ring-4 !text-slate-700 dark:!text-slate-300 !bg-white dark:!bg-[#1e293b] border border-slate-200 dark:border-slate-700 focus:ring-slate-500/20 hover:-translate-y-0.5 hover:!bg-slate-50 dark:hover:!bg-[#0f172a]" id="ntb-bulk-import-btn">
                    <svg class="w-4 h-4 mr-2 group-hover:translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Impor
                </a>
                <input type="file" id="ntb-import-file-input" style="display: none;" accept=".json">
                
                <div class="h-6 w-px bg-slate-200 dark:bg-slate-700 mx-1 hidden sm:block"></div>

                <a href="#" class="group inline-flex items-center font-bold rounded-xl text-sm px-4 py-2.5 transition-all duration-300 shadow-sm hover:shadow focus:ring-4 !text-red-700 dark:!text-red-400 !bg-red-50 dark:!bg-red-500/10 border border-red-200 dark:border-red-500/30 focus:ring-red-500/20 hover:-translate-y-0.5" id="ntb-bulk-delete-btn">
                    <svg class="w-4 h-4 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Hapus
                </a>
            </div>
        </div>

        <!-- Tabel Data Server -->
        <div class="bg-white text-slate-800 border border-slate-200/80 rounded-2xl shadow-sm dark:bg-[#1e293b] dark:text-slate-200 dark:border-slate-800/80 transition-colors duration-300 overflow-hidden">
            <!-- START: Elemen Notifikasi -->
            <div id="toast-simple" class="hidden fixed object-center z-50 flex items-center w-full max-w-xs p-4 rounded-xl shadow-lg !text-green-800 dark:!text-green-400 bg-green-50 dark:bg-slate-800 border-2 border-green-200 dark:border-green-900/50 transition-all" role="alert" style="top: 20px; right: 20px;">
                <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 bg-green-200 dark:bg-green-500/20 !text-green-600 dark:!text-green-500 rounded-lg">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 5.707 8.293a1 1 0 10-1.414 1.414l4 4a1 1 0 001.414 0l7-7a1 1 0 000-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3 text-sm font-bold" id="toast-message"></div>
            </div>
            <!-- END: Elemen Notifikasi -->

            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-sm text-left rtl:text-right !text-slate-600 dark:!text-slate-300 border-collapse" id="ntb-landing-page-table" style="width:100%">
                    <thead class="text-xs uppercase bg-slate-50 border-b border-slate-200 dark:bg-slate-800/50 dark:border-slate-700/80">
                        <tr>
                            <th scope="col" class="px-6 py-5 !text-slate-500 dark:!text-slate-400">
                               <input type="checkbox" id="select-all-lp" class="w-4 h-4 text-indigo-600 rounded bg-slate-100 border-slate-300 focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:ring-offset-slate-800 focus:ring-2 dark:bg-slate-900 dark:border-slate-600" />
                            </th>
                            <th scope="col" class="px-6 py-5 font-bold tracking-wider !text-slate-700 dark:!text-slate-300">Templat Basis</th>
                            <th scope="col" class="px-6 py-5 font-bold tracking-wider !text-slate-700 dark:!text-slate-300">Judul Pengenal</th>
                            <th scope="col" class="px-6 py-5 font-bold tracking-wider !text-slate-700 dark:!text-slate-300">Tautan (URL)</th>
                            <th scope="col" class="px-6 py-5 font-bold tracking-wider !text-slate-700 dark:!text-slate-300">Parameter Kunci</th>
                            <th scope="col" class="px-6 py-5 font-bold tracking-wider !text-slate-700 dark:!text-slate-300">CTR Terakhir</th>
                            <th scope="col" class="px-6 py-5 font-bold tracking-wider !text-slate-700 dark:!text-slate-300 text-center">Status (Aktif)</th>
                            <th scope="col" class="px-6 py-5 font-bold tracking-wider !text-slate-700 dark:!text-slate-300 text-center">Proteksi Bot 40%</th>
                            <th scope="col" class="px-6 py-5 font-bold tracking-wider !text-slate-700 dark:!text-slate-300">Target Layar</th>
                            <th scope="col" class="px-6 py-5 font-bold tracking-wider !text-slate-700 dark:!text-slate-300">Dibuat Pada</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm bg-white dark:bg-transparent divide-y divide-slate-100 dark:divide-slate-800/50">
                        <?php include "logika_read.php"; // Memuat logika pengambilan data dari database
                        $ctr_snapshots = TigerROI_CTR_Refresh::saved_snapshots(is_array($data) ? array_column($data, 'slug') : []);
                        if (!empty($data)) {
                            foreach ($data as $row) {
                        ?>
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors group">
                                <td class="px-6 py-5">
                                    <input type="checkbox" name="lp[]" value="<?= $row['id'] ?? '' ?>" class="w-4 h-4 text-indigo-600 rounded bg-slate-100 border-slate-300 focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:ring-offset-slate-800 focus:ring-2 dark:bg-slate-900 dark:border-slate-600" />
                                </td>
                                
                                <td class="px-6 py-5">
                                    <div class="flex flex-col gap-1">
                                        <div class="inline-flex max-w-max">
                                            <span class="bg-amber-100/50 !text-amber-700 dark:bg-amber-500/10 dark:!text-amber-400 px-3 py-1 rounded-md font-mono text-[11px] font-bold ring-1 ring-inset ring-amber-500/20">
                                                <?= $row['template_name'] ?? 'Tanpa Nama Template' ?>
                                            </span>
                                        </div>
                                        <div class="row-actions flex gap-3 mt-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi-edit-lp&id=' . ($row['id'] ?? ''))); ?>"
                                                class="!text-blue-500 hover:!text-blue-600 flex items-center font-medium text-xs gap-1" title="Edit Pengaturan">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg> Edit
                                            </a>
                                            <a href="#" class="!text-slate-500 hover:!text-slate-700 dark:!text-slate-400 dark:hover:!text-white flex items-center font-medium text-xs gap-1 ntb-duplicate-btn"
                                                data-id="<?php echo esc_attr($row['id'] ?? ''); ?>" title="Kloning Template ini">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg> Klon
                                            </a>
                                            <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=tigerroi-landing-page&action=delete&id=' . ($row['id'] ?? '')), 'ntb_delete_lp_nonce')); ?>"
                                                class="!text-red-500 hover:!text-red-600 flex items-center font-medium text-xs gap-1 ntb-delete-btn"
                                                data-id="<?php echo esc_attr($row['id'] ?? ''); ?>" title="Hapus Permanen">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg> Hapus
                                            </a>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-5">
                                    <p class="font-bold !text-slate-900 dark:!text-white text-base max-w-[200px] truncate" title="<?php echo htmlspecialchars($row['title'] ?? 'Tanpa Judul'); ?>">
                                        <?php echo htmlspecialchars($row['title'] ?? 'Tanpa Judul'); ?>
                                    </p>
                                </td>
                                
                                <td class="px-6 py-5">
                                    <div class="url-lp-input-group flex items-center bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg overflow-hidden shadow-sm max-w-[250px]">
                                        <input type="text" value="<?= home_url() ?>/<?= $row['slug'] ?>" data-ads-url="<?= home_url() ?>/<?= $row['slug'] ?>?test_mode=<?= TIGERROI_TEST_MODE_KEY ?>" disabled class="url-lp-input flex-1 bg-transparent border-0 text-[11px] font-mono !text-slate-600 dark:!text-slate-400 px-3 py-2 w-full truncate focus:ring-0">
                                        <button class="url-lp-action-btn copy-btn w-9 h-full flex items-center justify-center border-l border-slate-200 dark:border-slate-700 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-500 transition-colors" title="Salin URL Public">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" ry="2" /><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2v2" /></svg>
                                        </button>
                                        <button class="url-lp-action-btn copy-btn copydanger-btn w-9 h-full flex items-center justify-center border-l border-slate-200 dark:border-slate-700 hover:bg-slate-200 dark:hover:bg-slate-700 text-orange-500 transition-colors" title="Salin URL Adsense (Dengan Bypass Mod)">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" /><path d="m9 12 2 2 4-4" /></svg>
                                        </button>
                                    </div>
                                </td>

                                <td class="px-6 py-5">
                                    <div class="ntb-param-group flex items-center bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg overflow-hidden shadow-sm max-w-[150px]">
                                        <input type="text" value="<?= $row['parameter_key'] ?>=<?= $row['parameter_value'] ?>" disabled class="ntb-param-input flex-1 bg-transparent border-0 text-[11px] font-mono !text-slate-600 dark:!text-slate-400 px-3 py-2 w-full truncate focus:ring-0">
                                        <button class="ntb-param-copy-btn w-9 h-full flex items-center justify-center border-l border-slate-200 dark:border-slate-700 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-500 transition-colors" title="Salin Parameter Traking">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" ry="2" /><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2v2" /></svg>
                                        </button>
                                    </div>
                                </td>
                                
                                <?php $ctr_snapshot = $ctr_snapshots[strtolower(trim((string) ($row['slug'] ?? '')))] ?? null; ?>
                                <td class="px-6 py-5 whitespace-nowrap" data-order="<?php echo esc_attr($ctr_snapshot !== null ? (float) $ctr_snapshot['ctr_percent'] : -1); ?>">
                                    <?php if ($ctr_snapshot !== null) : ?>
                                        <span class="font-bold !text-slate-800 dark:!text-slate-200"><?php echo esc_html(number_format_i18n((float) $ctr_snapshot['ctr_percent'], 2)); ?>%</span>
                                        <div class="text-[11px] !text-slate-500 dark:!text-slate-400" title="Angka terakhir yang tersimpan di database">
                                            <?php echo esc_html((time() - (int) $ctr_snapshot['fetched_at'] >= TigerROI_CTR_Refresh::CHECK_SECONDS ? 'Data lama · ' : 'Snapshot · ') . wp_date('d/m H:i', (int) $ctr_snapshot['fetched_at'])); ?>
                                        </div>
                                    <?php else : ?>
                                        <span class="!text-slate-500 dark:!text-slate-400">—</span>
                                        <div class="text-[11px] !text-slate-500 dark:!text-slate-400">Belum ada data</div>
                                    <?php endif; ?>
                                </td>

                                <td class="px-6 py-5 text-center">
                                    <label class="ntb-switch inline-flex items-center cursor-pointer" data-id="<?php echo $row['id'] ?? ''; ?>" title="Matikan untuk mode non-aktif">
                                        <input type="checkbox" class="ntb-status-toggle sr-only peer" <?php checked(($row['status'] ?? '0'), '1'); ?>>
                                        <div class="relative w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-emerald-300 dark:peer-focus:ring-emerald-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-emerald-500"></div>
                                    </label>
                                </td>
                                
                                <td class="px-6 py-5 text-center">
                                    <label class="ntb-switch inline-flex items-center cursor-pointer" data-id="<?php echo $row['id'] ?? ''; ?>" title="Aktifkan DOM skeleton load">
                                        <input type="checkbox" class="ntb-is-skeleton-preserved-toggle sr-only peer" <?php checked(($row['is_skeleton_preserved'] ?? '0'), '1'); ?>>
                                        <div class="relative w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 dark:peer-focus:ring-indigo-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-indigo-500"></div>
                                    </label>
                                </td>

                                <td class="px-6 py-5">
                                    <span class="inline-flex items-center bg-slate-100 !text-slate-700 dark:bg-slate-700 dark:!text-slate-300 px-2.5 py-1 rounded-md text-[11px] font-bold tracking-wide uppercase shadow-sm border border-slate-200 dark:border-slate-600">
                                        <svg class="w-3.5 h-3.5 mr-1 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                        <?php echo htmlspecialchars($row['device_view'] ?? '-'); ?>
                                    </span>
                                </td>
                                
                                <td class="px-6 py-5">
                                    <span class="text-xs font-mono !text-slate-500 dark:!text-slate-400"><?php echo htmlspecialchars($row['created_at'] ?? '-'); ?></span>
                                </td>
                            </tr>
                        <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.custom-scrollbar::-webkit-scrollbar {
    height: 8px;
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
.dark .custom-scrollbar::-webkit-scrollbar-thumb {
    background: #475569;
}
/* Menyembunyikan slider lama jika JS masih menambahkannya untuk switch (fallback) */
.ntb-slider { display: none !important; }
</style>

<?php
    // Memuat file CSS kustom untuk halaman ini
    include TIGERROI_PLUGIN_DIR . "admin/views/Layout/footer.php";
?>