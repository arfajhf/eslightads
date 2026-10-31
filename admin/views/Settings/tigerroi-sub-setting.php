<?php
/**
 * View: Setting Sub - Site Deployment Tools
 *
 * ⛔ TANPA LOGIKA SENDIRI. Seluruh status & runner ada di
 * api/deployment/includes/deployment-tools.php, dipakai bersama dengan
 * POST /wp-json/tigerroi/v1/manage/deployment. Halaman ini hanya
 * otentikasi (cookie + nonce), tombol, dan tampilan — menyalin ulang
 * logikanya ke sini membuat panel dan API bisa berbeda perilaku.
 */

if (!current_user_can('manage_options') || !current_user_can('install_plugins') || !current_user_can('install_themes')) {
    wp_die('You need higher permissions (Manage Options, Install Plugins/Themes) to use this page.');
}

require_once TIGERROI_PLUGIN_DIR . 'api/deployment/includes/deployment-tools.php';

// =========================================================================
// AKSI (POST)
// =========================================================================
$all_in_one_results = [];

// 1. Trash Content
if (isset($_POST['tgrroi_trigger_trash']) && check_admin_referer('tgrroi_trash_action', 'tgrroi_trash_nonce')) {
    $tgrroi_result = tigerroi_deploy_run_task('trash');
    echo '<div class="notice notice-success is-dismissible"><p>Success! ' . esc_html($tgrroi_result['details']) . '</p></div>';
}

// 2. Fix Permalinks
if (isset($_POST['tgrroi_trigger_permalink']) && check_admin_referer('tgrroi_permalink_action', 'tgrroi_permalink_nonce')) {
    $tgrroi_result = tigerroi_deploy_run_task('permalink');
    echo '<div class="notice notice-success is-dismissible"><p>Success! ' . esc_html($tgrroi_result['details']) . '</p></div>';
}

// 3. Plugin Reset & Setup (W3TC + EzTable)
if (isset($_POST['tgrroi_trigger_plugin_setup']) && check_admin_referer('tgrroi_plugin_setup_action', 'tgrroi_plugin_setup_nonce')) {
    $tgrroi_result = tigerroi_deploy_run_task('plugins');
    echo '<div class="notice notice-success is-dismissible"><p><strong>Plugins Configured!</strong> '
        . esc_html($tgrroi_result['details'])
        . ' Muat ulang halaman agar object cache terbaca aktif.</p></div>';
}

// 3b. Pasang ulang drop-in W3TC (tanpa reset plugin)
if (isset($_POST['tgrroi_trigger_dropin_fix']) && check_admin_referer('tgrroi_dropin_fix_action', 'tgrroi_dropin_fix_nonce')) {
    $tgrroi_result = tigerroi_deploy_run_task('dropin');
    echo '<div class="notice notice-success is-dismissible"><p><strong>Drop-in W3TC:</strong> '
        . esc_html($tgrroi_result['details'])
        . ' Muat ulang halaman agar object cache terbaca aktif.</p></div>';
}

// 4. Theme Install & Import
if (isset($_POST['tgrroi_trigger_theme_setup']) && check_admin_referer('tgrroi_theme_setup_action', 'tgrroi_theme_setup_nonce')) {
    $tgrroi_result = tigerroi_deploy_run_task('theme');
    echo '<div class="notice notice-success is-dismissible"><p><strong>Theme Setup Complete!</strong> '
        . esc_html($tgrroi_result['details']) . '</p></div>';
}

// 5. All In One
if (isset($_POST['tgrroi_trigger_all_in_one']) && check_admin_referer('tgrroi_all_in_one_action', 'tgrroi_all_in_one_nonce')) {
    $all_in_one_results = tigerroi_deploy_run_tasks(tigerroi_deploy_tasks());
}

// =========================================================================
// STATUS — dibaca SETELAH aksi, supaya badge mencerminkan hasil barusan.
// =========================================================================
$deploy_status    = tigerroi_deploy_status();
$status_trash     = $deploy_status['tasks']['trash'];
$status_permalink = $deploy_status['tasks']['permalink'];
$status_plugins   = $deploy_status['tasks']['plugins'];
$status_theme     = $deploy_status['tasks']['theme'];
$tasks_done       = $deploy_status['done'];
$tasks_pending    = $deploy_status['total'] - $deploy_status['done'];
?>

<div class="wrap bg-slate-50 text-slate-900 min-h-screen dark:bg-[#020617] dark:text-slate-200 transition-colors duration-300" id="ntb-lp-builder" style="margin: 0px 0px 0px -20px; padding-bottom: 2rem;">
    <?php include TIGERROI_PLUGIN_DIR . "admin/views/Layout/navbar.php"; ?>

    <div class="bg-white text-slate-800 border-2 border-slate-200/60 rounded-2xl p-6 lg:p-8 mt-4 mx-5 lg:mx-auto max-w-[1400px] w-full shadow-sm dark:bg-[#0f172a] dark:text-slate-200 dark:border-slate-800/80 transition-colors duration-300">

        <!-- Header -->
        <div class="flex items-center gap-5 mb-8 pb-4 border-b border-slate-100 dark:border-slate-800/60">
            <div class="flex-shrink-0 w-16 h-16 rounded-2xl shadow-lg flex items-center justify-center ring-4 ring-indigo-50 dark:ring-indigo-900/30" style="background: linear-gradient(135deg, #10b981, #059669);">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </div>
            <div class="flex-1">
                <h1 class="text-3xl lg:text-4xl font-extrabold text-emerald-500 dark:text-emerald-400 tracking-tight mb-1" style="text-shadow: 0 0 10px rgba(16,185,129,0.4), 0 0 20px rgba(16,185,129,0.2);">Deployment Tools</h1>
                <p class="text-slate-500 dark:text-slate-400 text-base">Alat setup dan konfigurasi cepat untuk situs WordPress Anda.</p>
            </div>
            <!-- Status summary chip -->
            <div class="flex-shrink-0">
                <?php if ($tasks_pending === 0): ?>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-semibold bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400 ring-1 ring-emerald-200 dark:ring-emerald-500/30">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        Semua Siap (4/4)
                    </span>
                <?php else: ?>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-semibold bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400 ring-1 ring-amber-200 dark:ring-amber-500/30">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M12 3a9 9 0 100 18A9 9 0 0012 3z"></path></svg>
                        <?php echo $tasks_pending; ?> task perlu setup
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <!-- All In One Result Log -->
        <?php if (!empty($all_in_one_results)): ?>
        <div class="mb-6 p-5 rounded-2xl border <?php echo $tasks_pending === 0 ? 'bg-emerald-50 border-emerald-200 dark:bg-emerald-900/10 dark:border-emerald-500/30' : 'bg-amber-50 border-amber-200 dark:bg-amber-900/10 dark:border-amber-500/30'; ?>">
            <h3 class="text-sm font-bold text-slate-700 dark:text-slate-300 mb-3 flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                Hasil All In One Setup
            </h3>
            <div class="space-y-2">
                <?php foreach ($all_in_one_results as $r): ?>
                <div class="flex items-start gap-3 text-sm">
                    <?php if ($r['ok']): ?>
                        <svg class="w-4 h-4 text-emerald-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    <?php else: ?>
                        <svg class="w-4 h-4 text-red-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    <?php endif; ?>
                    <span class="font-semibold text-slate-700 dark:text-slate-300 w-32 flex-shrink-0"><?php echo esc_html($r['label']); ?></span>
                    <span class="text-slate-600 dark:text-slate-400"><?php echo esc_html($r['details']); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- All In One Button Banner -->
        <div class="mb-6 p-5 rounded-2xl border-2 border-dashed <?php echo $tasks_pending === 0 ? 'border-emerald-200 dark:border-emerald-700/40 bg-emerald-50/40 dark:bg-emerald-900/5' : 'border-indigo-200 dark:border-indigo-700/40 bg-indigo-50/40 dark:bg-indigo-900/5'; ?>">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-slate-800 dark:text-slate-200 mb-1 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        All In One Setup
                    </h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        <?php if ($tasks_pending === 0): ?>
                            Semua 4 task sudah terkonfigurasi dengan benar. Tombol ini akan menjalankan ulang seluruh proses jika diperlukan.
                        <?php else: ?>
                            Jalankan keempat setup sekaligus secara berurutan: Trash Content &rarr; Permalink &rarr; Plugin Setup &rarr; Theme Setup.
                        <?php endif; ?>
                    </p>
                </div>
                <form method="post" action="" class="flex-shrink-0">
                    <?php wp_nonce_field('tgrroi_all_in_one_action', 'tgrroi_all_in_one_nonce'); ?>
                    <button
                        type="submit"
                        name="tgrroi_trigger_all_in_one"
                        onclick="return confirm('Jalankan semua setup?\n\n1. Trash semua Posts & Pages\n2. Set Permalink ke /%postname%/\n3. Reset & Install Plugin (W3TC + EzTable)\n4. Install & Aktifkan Tema Jannah\n\nProses ini tidak dapat diurungkan. Lanjutkan?');"
                        class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold text-white rounded-xl shadow-md transition-all duration-200 focus:outline-none focus:ring-4 <?php echo $tasks_pending === 0 ? 'bg-slate-600 hover:bg-slate-700 focus:ring-slate-500/30 dark:bg-slate-500 dark:hover:bg-slate-400' : 'bg-indigo-600 hover:bg-indigo-700 focus:ring-indigo-500/30 dark:bg-indigo-500 dark:hover:bg-indigo-600'; ?>"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        <?php echo $tasks_pending > 0 ? "Jalankan Semua ($tasks_pending pending)" : 'Jalankan Ulang Semua'; ?>
                    </button>
                </form>
            </div>
        </div>

        <!-- 4 Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Card 1: Trash Content -->
            <div class="group flex flex-col justify-between bg-white dark:bg-[#111827] border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-1 hover:border-red-300 dark:hover:border-red-500/50">
                <div>
                    <div class="flex items-center justify-between gap-3 mb-4 pb-4 border-b border-slate-100 dark:border-slate-800/60">
                        <div class="flex items-center gap-3">
                            <div class="p-2.5 bg-red-50 dark:bg-red-500/10 rounded-xl text-red-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold !text-slate-900 dark:!text-white">Trash Content</h3>
                        </div>
                        <!-- Status Badge -->
                        <?php if ($status_trash['ok']): ?>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400 ring-1 ring-emerald-200 dark:ring-emerald-500/30 whitespace-nowrap">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                Bersih
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400 ring-1 ring-amber-200 dark:ring-amber-500/30 whitespace-nowrap">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="10"/><path fill="white" d="M10 6v4m0 4h.01" stroke="white" stroke-width="1.5"/></svg>
                                Perlu Setup
                            </span>
                        <?php endif; ?>
                    </div>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-2 leading-relaxed">Pindahkan semua <strong>Posts</strong> dan <strong>Pages</strong> ke Trash. Gunakan ini untuk membersihkan konten sampel sebelum memulai.</p>
                    <p class="text-xs text-slate-400 dark:text-slate-500 mb-4"><?php echo esc_html($status_trash['info']); ?></p>
                </div>
                <form method="post" action="" class="mt-auto">
                    <?php wp_nonce_field('tgrroi_trash_action', 'tgrroi_trash_nonce'); ?>
                    <button type="submit" name="tgrroi_trigger_trash" class="w-full flex justify-center items-center gap-2 px-4 py-2.5 text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 dark:bg-red-500/10 dark:text-red-400 dark:hover:bg-red-500/20 rounded-xl transition-colors focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-opacity-50" onclick="return confirm('Pindahkan semua konten ke Trash?');">
                        Move All to Trash
                    </button>
                </form>
            </div>

            <!-- Card 2: Fix Permalinks -->
            <div class="group flex flex-col justify-between bg-white dark:bg-[#111827] border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-1 hover:border-blue-300 dark:hover:border-blue-500/50">
                <div>
                    <div class="flex items-center justify-between gap-3 mb-4 pb-4 border-b border-slate-100 dark:border-slate-800/60">
                        <div class="flex items-center gap-3">
                            <div class="p-2.5 bg-blue-50 dark:bg-blue-500/10 rounded-xl text-blue-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold !text-slate-900 dark:!text-white">Fix Permalinks</h3>
                        </div>
                        <?php if ($status_permalink['ok']): ?>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400 ring-1 ring-emerald-200 dark:ring-emerald-500/30 whitespace-nowrap">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                Sudah OK
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400 ring-1 ring-amber-200 dark:ring-amber-500/30 whitespace-nowrap">
                                Perlu Setup
                            </span>
                        <?php endif; ?>
                    </div>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-2 leading-relaxed">Atur struktur permalink ke <code class="bg-slate-100 dark:bg-slate-800 px-1 py-0.5 rounded text-blue-600 dark:text-blue-400">/%postname%/</code>. Penting untuk SEO dan mencegah error 404 pada situs baru.</p>
                    <p class="text-xs text-slate-400 dark:text-slate-500 mb-4"><?php echo esc_html($status_permalink['info']); ?></p>
                </div>
                <form method="post" action="" class="mt-auto">
                    <?php wp_nonce_field('tgrroi_permalink_action', 'tgrroi_permalink_nonce'); ?>
                    <button type="submit" name="tgrroi_trigger_permalink" class="w-full flex justify-center items-center gap-2 px-4 py-2.5 text-sm font-medium text-blue-600 bg-blue-50 hover:bg-blue-100 dark:bg-blue-500/10 dark:text-blue-400 dark:hover:bg-blue-500/20 rounded-xl transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                        Set to Post Name
                    </button>
                </form>
            </div>

            <!-- Card 3: Plugin Setup -->
            <div class="group flex flex-col justify-between bg-orange-50/30 dark:bg-orange-900/10 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-1 hover:border-orange-300 dark:hover:border-orange-500/50">
                <div>
                    <div class="flex items-center justify-between gap-3 mb-4 pb-4 border-b border-orange-100 dark:border-slate-800/60">
                        <div class="flex items-center gap-3">
                            <div class="p-2.5 bg-orange-100 dark:bg-orange-500/20 rounded-xl text-orange-600 dark:text-orange-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold !text-slate-900 dark:!text-white">Plugin Setup</h3>
                        </div>
                        <?php if ($status_plugins['ok']): ?>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400 ring-1 ring-emerald-200 dark:ring-emerald-500/30 whitespace-nowrap">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                Sudah OK
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400 ring-1 ring-amber-200 dark:ring-amber-500/30 whitespace-nowrap">
                                Perlu Setup
                            </span>
                        <?php endif; ?>
                    </div>
                    <ul class="text-sm text-slate-600 dark:text-slate-400 mb-2 space-y-2">
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-orange-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Hapus plugin tidak terpakai</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-orange-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Install EzTable &amp; W3 Total Cache</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-orange-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Auto-config Redis &amp; DB Cache</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-orange-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Pasang drop-in <code>object-cache.php</code></li>
                    </ul>
                    <p class="text-xs text-slate-400 dark:text-slate-500 mb-4"><?php echo esc_html($status_plugins['info']); ?></p>
                </div>
                <?php if (!empty($status_plugins['dropin'])): ?>
                <p class="text-xs text-emerald-600 dark:text-emerald-400 mb-3 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    Drop-in object-cache.php terpasang
                </p>
                <?php else: ?>
                <form method="post" action="" class="mb-3">
                    <?php wp_nonce_field('tgrroi_dropin_fix_action', 'tgrroi_dropin_fix_nonce'); ?>
                    <p class="text-xs text-amber-600 dark:text-amber-400 mb-2 leading-relaxed">
                        Config Redis bisa menyala tanpa file <code>wp-content/object-cache.php</code> — dan tanpa file itu cache tidak jalan sama sekali. Tombol ini memasangnya tanpa menyentuh plugin lain.
                    </p>
                    <button type="submit" name="tgrroi_trigger_dropin_fix" class="w-full flex justify-center items-center gap-2 px-4 py-2 text-sm font-medium text-amber-700 bg-amber-50 hover:bg-amber-100 dark:bg-amber-500/10 dark:text-amber-400 dark:hover:bg-amber-500/20 rounded-xl transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500/40">
                        Pasang Drop-in Object Cache
                    </button>
                </form>
                <?php endif; ?>
                <form method="post" action="" class="mt-auto">
                    <?php wp_nonce_field('tgrroi_plugin_setup_action', 'tgrroi_plugin_setup_nonce'); ?>
                    <button type="submit" name="tgrroi_trigger_plugin_setup" class="w-full flex justify-center items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-orange-600 hover:bg-orange-700 dark:bg-orange-500 dark:hover:bg-orange-600 rounded-xl transition-colors focus:outline-none focus:ring-4 focus:ring-orange-500/30 shadow-sm" onclick="return confirm('Peringatan: Ini akan MENGHAPUS semua plugin kecuali Plugin Kami. Lanjutkan?');">
                        Reset &amp; Install Plugins
                    </button>
                </form>
            </div>

            <!-- Card 4: Theme Setup -->
            <div class="group flex flex-col justify-between bg-fuchsia-50/30 dark:bg-fuchsia-900/10 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-1 hover:border-fuchsia-300 dark:hover:border-fuchsia-500/50">
                <div>
                    <div class="flex items-center justify-between gap-3 mb-4 pb-4 border-b border-fuchsia-100 dark:border-slate-800/60">
                        <div class="flex items-center gap-3">
                            <div class="p-2.5 bg-fuchsia-100 dark:bg-fuchsia-500/20 rounded-xl text-fuchsia-600 dark:text-fuchsia-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold !text-slate-900 dark:!text-white">Theme Setup</h3>
                        </div>
                        <?php if ($status_theme['ok']): ?>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400 ring-1 ring-emerald-200 dark:ring-emerald-500/30 whitespace-nowrap">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                Sudah OK
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400 ring-1 ring-amber-200 dark:ring-amber-500/30 whitespace-nowrap">
                                Perlu Setup
                            </span>
                        <?php endif; ?>
                    </div>
                    <ul class="text-sm text-slate-600 dark:text-slate-400 mb-2 space-y-2">
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-fuchsia-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Install Jannah dari local zip</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-fuchsia-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Aktivasi Theme Otomatis</li>
                        <li class="flex items-start gap-2"><svg class="w-4 h-4 text-fuchsia-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Import Pengaturan (JSON)</li>
                    </ul>
                    <p class="text-xs text-slate-400 dark:text-slate-500 mb-4"><?php echo esc_html($status_theme['info']); ?></p>
                </div>
                <form method="post" action="" class="mt-auto">
                    <?php wp_nonce_field('tgrroi_theme_setup_action', 'tgrroi_theme_setup_nonce'); ?>
                    <button type="submit" name="tgrroi_trigger_theme_setup" class="w-full flex justify-center items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-fuchsia-600 hover:bg-fuchsia-700 dark:bg-fuchsia-500 dark:hover:bg-fuchsia-600 rounded-xl transition-colors focus:outline-none focus:ring-4 focus:ring-fuchsia-500/30 shadow-sm">
                        Install Theme &amp; Options
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
<?php include TIGERROI_PLUGIN_DIR . "admin/views/Layout/footer.php"; ?>