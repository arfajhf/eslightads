<?php
// =========================================================================
// FILE: tigerroi/admin/views/Settings/alert_settings.php
// =========================================================================

$plugin            = TigerROI_Helpers::get_settings();
$alert_webhook_url = $plugin['alert_webhook_url'] ?? '';

$cache_status   = TigerROI_Helpers::get_cache_status();
$has_fast_cache = $cache_status['active'];
$has_webhook    = !empty($alert_webhook_url);
?>

<!-- ===== DIAGNOSTIC CARD ===== -->
<div class="mb-6 p-5 rounded-xl border <?php echo $has_fast_cache ? 'bg-emerald-50 border-emerald-200 dark:bg-emerald-900/20 dark:border-emerald-700/50' : 'bg-amber-50 border-amber-200 dark:bg-amber-900/20 dark:border-amber-700/50'; ?>">
    <div class="flex items-center gap-3 mb-3">
        <?php if ($has_fast_cache): ?>
            <div class="w-9 h-9 rounded-full bg-emerald-500 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <div>
                <p class="text-sm font-bold !text-emerald-800 dark:!text-emerald-300">Object Cache Aktif</p>
                <p class="text-xs !text-emerald-600 dark:!text-emerald-400"><?php echo esc_html($cache_status['source']); ?></p>
            </div>
        <?php else: ?>
            <div class="w-9 h-9 rounded-full bg-amber-500 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-bold !text-amber-800 dark:!text-amber-300">Object Cache Tidak Aktif</p>
                <p class="text-xs !text-amber-600 dark:!text-amber-400"><?php echo esc_html($cache_status['source']); ?></p>
            </div>
        <?php endif; ?>
    </div>
    <div class="grid grid-cols-3 gap-3 text-center text-xs mt-1">
        <div class="bg-white/60 dark:bg-slate-800/40 rounded-lg p-2.5">
            <p class="font-semibold <?php echo $has_fast_cache ? '!text-emerald-700 dark:!text-emerald-400' : '!text-slate-500 dark:!text-slate-400'; ?> text-base"><?php echo esc_html($cache_status['engine']); ?></p>
            <p class="!text-slate-500 dark:!text-slate-400 mt-0.5">Engine</p>
        </div>
        <div class="bg-white/60 dark:bg-slate-800/40 rounded-lg p-2.5">
            <p class="font-semibold <?php echo $has_fast_cache ? '!text-emerald-700 dark:!text-emerald-400' : '!text-amber-700 dark:!text-amber-400'; ?> text-base"><?php echo $has_fast_cache ? 'Real-time' : 'Hourly'; ?></p>
            <p class="!text-slate-500 dark:!text-slate-400 mt-0.5">Alert Mode</p>
        </div>
        <div class="bg-white/60 dark:bg-slate-800/40 rounded-lg p-2.5">
            <p class="font-semibold !text-slate-700 dark:!text-slate-300 text-base"><?php echo $has_fast_cache ? '~1 mnt' : '~60 mnt'; ?></p>
            <p class="!text-slate-500 dark:!text-slate-400 mt-0.5">Latensi</p>
        </div>
    </div>
    <?php if (!$has_fast_cache): ?>
    <p class="text-xs !text-amber-700 dark:!text-amber-400 mt-3">
        Untuk deteksi real-time, buka tab <strong>Sub-Setting</strong> → kartu <strong>Plugin Setup</strong> → <strong>Pasang Drop-in Object Cache</strong>, lalu muat ulang halaman ini.
        <?php if (strpos($cache_status['source'], 'drop-in not active') !== false): ?>
        Redis sudah terkonfigurasi di W3TC; yang hilang hanya file <code>wp-content/object-cache.php</code>.
        <?php endif; ?>
    </p>
    <?php endif; ?>
</div>
<!-- ===== END DIAGNOSTIC ===== -->

<!-- ===== WEBHOOK STATUS ===== -->
<div class="p-5 rounded-xl border bg-slate-50/50 dark:bg-slate-800/20 border-slate-200 dark:border-slate-700/80 shadow-sm">
    <p class="text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-3">Webhook Notifikasi</p>
    <?php if ($has_webhook): ?>
    <div class="flex items-center gap-2 p-3 bg-slate-100 dark:bg-slate-800/60 rounded-xl border border-slate-200 dark:border-slate-700">
        <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
        <span class="font-mono text-sm text-slate-400 dark:text-slate-500 flex-1 tracking-widest">••••••••••••••••••••••••••••••••</span>
        <button type="button" id="btn-test-webhook"
            class="inline-flex items-center gap-1.5 text-xs font-medium px-3 py-1.5 rounded-lg bg-emerald-100 text-emerald-700 hover:bg-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-400 dark:hover:bg-emerald-900/50 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            Test
        </button>
    </div>
    <p id="webhook-test-result" class="hidden mt-2 text-xs font-medium px-3 py-2 rounded-lg"></p>
    <?php else: ?>
    <div class="flex items-center gap-2 p-3 bg-amber-50 dark:bg-amber-900/20 rounded-xl border border-amber-200 dark:border-amber-700/50">
        <svg class="w-4 h-4 text-amber-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"></path></svg>
        <p class="text-xs !text-amber-700 dark:!text-amber-400">Webhook belum dikonfigurasi. URL webhook di-inject otomatis saat build plugin.</p>
    </div>
    <?php endif; ?>
</div>
<!-- ===== END WEBHOOK STATUS ===== -->

<script>
jQuery(function($) {
    const nonce = '<?php echo wp_create_nonce("tigerroi_settings_nonce"); ?>';

    $('#btn-test-webhook').on('click', function() {
        const $btn = $(this).prop('disabled', true);
        const $orig = $btn.html();
        $btn.html('<svg class="w-3.5 h-3.5 animate-spin inline" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg> Testing...');
        const $result = $('#webhook-test-result').removeClass('hidden bg-emerald-50 bg-red-50 text-emerald-700 text-red-700').addClass('bg-slate-100 text-slate-500').text('Mengirim...');

        $.post(ajaxurl, { action: 'tigerroi_test_webhook', security: nonce })
            .done(function(resp) {
                if (resp && resp.success) {
                    $result.removeClass('bg-slate-100 text-slate-500').addClass('bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400').text('✓ ' + resp.data.message);
                } else {
                    $result.removeClass('bg-slate-100 text-slate-500').addClass('bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400').text('✗ ' + (resp?.data?.message || 'Gagal.'));
                }
            })
            .fail(function() {
                $result.removeClass('bg-slate-100 text-slate-500').addClass('bg-red-50 text-red-600').text('✗ Koneksi ke server gagal.');
            })
            .always(function() {
                $btn.prop('disabled', false).html($orig);
                setTimeout(() => $result.addClass('hidden'), 6000);
            });
    });
});
</script>