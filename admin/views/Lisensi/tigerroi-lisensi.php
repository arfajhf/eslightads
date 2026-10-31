<?php
// =========================================================================
// FILE: tigerroi/admin/views/Lisensi/tigerroi-lisensi.php
// FUNGSI: Menampilkan dan mengelola halaman lisensi.
// =========================================================================

$plugin = TigerROI_Helpers::get_settings();
$plugin_name  = $plugin['plugin_name'] ?? 'eslightads.id';
$license_key = $plugin["license_key"];
$license_status = $plugin["license_status"];
$license_data = $plugin["license_data"];

if (TigerROI_Helpers::is_license_active()) {
    echo '<script>window.location.href = "' . esc_url(admin_url('admin.php?page=tigerroi')) . '";</script>';
    exit;
}
?>
<div class="wrap bg-slate-50 text-slate-900 min-h-screen dark:bg-[#020617] dark:text-slate-200 transition-colors duration-300" id="ntb-lp-builder" style="margin: 0px 0px 0px -20px; padding-bottom: 2rem;">
    <?php include TIGERROI_PLUGIN_DIR . "admin/views/Layout/navbar.php"; ?>

    <!-- Main Content Panel -->
    <div class="bg-white text-slate-800 border-2 border-slate-200/60 rounded-2xl p-6 lg:p-8 mt-4 mx-5 lg:mx-auto max-w-[1400px] w-full shadow-sm dark:bg-[#0f172a] dark:text-slate-200 dark:border-slate-800/80 transition-colors duration-300">
        <!-- START: Hero Header -->
        <div class="flex items-center gap-5 mb-8 pb-6 border-b border-slate-100 dark:border-slate-800/80">
            <div class="flex-shrink-0 w-16 h-16 rounded-2xl shadow-lg flex items-center justify-center ring-4 ring-orange-50 dark:ring-orange-900/30" style="background: linear-gradient(135deg, #f97316, #ea580c);">
                <svg class="w-8 h-8 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v3m-3-6V7a3 3 0 1 1 6 0v4m-8 0h10a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-7a1 1 0 0 1 1-1Z"/></svg>
            </div>
            <div>
                <h1 class="text-3xl lg:text-4xl font-extrabold text-orange-500 dark:text-orange-400 tracking-tight mb-1" style="text-shadow: 0 0 10px rgba(249,115,22,0.6), 0 0 20px rgba(249,115,22,0.4), 0 0 30px rgba(249,115,22,0.2);">Manajemen Lisensi</h1>
                <p class="text-slate-500 dark:text-slate-400 text-base">Cek status dan kelola kode aktivasi plugin di domain Anda.</p>
            </div>
        </div>
        <!-- END: Hero Header -->

        <?php if ($license_status === 'active' && !empty($license_data)) : ?>
        <div class="license-active">
            <div class="p-4 mb-6 text-sm font-bold rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-900/20 dark:text-emerald-400 dark:border-emerald-800/50 flex items-center gap-3 shadow-sm" role="alert">
                <svg class="w-6 h-6 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20"><path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/></svg>
                <span>Lisensi sah. Terima kasih telah menggunakan Plugin <?= esc_html(TigerROI_Helpers::get_settings()['plugin_name'] ?? 'eslightads.id'); ?>!</span>
            </div>

            <div class="bg-white dark:bg-[#1e293b] border border-slate-200 dark:border-slate-700/80 rounded-2xl shadow-sm overflow-hidden mb-8">
                <div class="grid grid-cols-1 md:grid-cols-3 border-b border-slate-100 dark:border-slate-700/50 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <div class="px-6 py-4 font-semibold text-slate-800 dark:text-slate-200">Kode Lisensi</div>
                    <div class="md:col-span-2 px-6 py-4 font-mono text-slate-600 dark:text-slate-300 break-all"><?php echo esc_html($license_key); ?></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 border-b border-slate-100 dark:border-slate-700/50 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <div class="px-6 py-4 font-semibold text-slate-800 dark:text-slate-200">Tanggal Registrasi</div>
                    <div class="md:col-span-2 px-6 py-4 text-slate-600 dark:text-slate-300"><?php echo esc_html(date('d F Y', strtotime($license_data['registration_date'] ?? 'now'))); ?></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 border-b border-slate-100 dark:border-slate-700/50 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <div class="px-6 py-4 font-semibold text-slate-800 dark:text-slate-200">Tanggal Kadaluwarsa</div>
                    <div class="md:col-span-2 px-6 py-4 text-slate-600 dark:text-slate-300"><?php echo esc_html($license_data['expiry_date'] ? date('d F Y', strtotime($license_data['expiry_date'])) : 'Seumur Hidup'); ?></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <div class="px-6 py-4 font-semibold text-slate-800 dark:text-slate-200">Status</div>
                    <div class="md:col-span-2 px-6 py-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800/50">Aktif</span>
                    </div>
                </div>
            </div>

            <form class="mt-6 text-right">
                <input type="hidden" name="tigerroi_action" value="deactivate_license">
                <button type="submit" class="text-white bg-rose-600 hover:bg-rose-700 focus:ring-4 focus:ring-rose-200 dark:focus:ring-rose-900 shadow-sm rounded-xl px-6 py-3 font-medium transition-all flex items-center justify-center gap-2 w-full sm:w-auto ml-auto" id="btn-deactivate">
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.36 6.64A9 9 0 1 1 5.64 6.64M12 2v10"/></svg>
                    Nonaktifkan Lisensi
                </button>
            </form>
        </div>
        <?php else : ?>
        <div class="license-inactive">
            <div class="p-4 mb-6 text-sm font-medium rounded-xl bg-amber-50 text-amber-800 border border-amber-200 dark:bg-amber-900/20 dark:text-amber-400 dark:border-amber-800/50 flex items-start gap-3 shadow-sm" role="alert">
                <svg class="w-6 h-6 flex-shrink-0 text-amber-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20"><path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM10 15a1 1 0 1 1 0-2 1 1 0 0 1 0 2Zm1-4a1 1 0 0 1-2 0V6a1 1 0 0 1 2 0v5Z"/></svg>
                <div>
                    <span class="font-bold block">Lisensi tidak aktif.</span>
                    <span class="opacity-90 mt-1 inline-block">Silakan aktivasi lisensi plugin Anda untuk menikmati semua fitur premium dan pembaruan sistem.</span>
                </div>
            </div>

            <div class="bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700/50 rounded-2xl p-6 lg:p-8 shadow-inner mt-8">
                <form method="POST" action="<?php echo esc_url(admin_url('admin.php?page=tigerroi-lisensi')); ?>" onsubmit="return false;">
                    <input type="hidden" name="page" value="tigerroi-lisensi">
                    <input type="hidden" name="tigerroi_action" value="activate_license">
                    <div>
                        <label for="license_key" class="block text-sm font-bold text-slate-800 dark:text-white mb-3 flex items-center gap-2"><svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg> Masukkan Kode Lisensi Anda</label>
                        <div class="flex flex-col sm:flex-row gap-3 pt-2">
                            <input type="text" id="license_key" name="tigerroi_license_key" class="flex-grow w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-5 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all dark:bg-[#0f172a] dark:border-slate-600 dark:text-slate-200 dark:focus:ring-indigo-500 font-mono text-base shadow-sm" placeholder="xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx" autofocus>
                            <button type="button" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-3 px-8 rounded-xl flex items-center justify-center gap-2 transition-all shadow-sm focus:ring-4 focus:ring-indigo-300 dark:focus:ring-indigo-800 flex-shrink-0" id="btn-activate">
                                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><path d="M12.002 2l-2.035 5.562a1 1 0 00.564 1.258L16.21 11.2a1 1 0 00-.001 1.6l-5.678 2.38a1 1 0 00-.563 1.257L12.002 22l-1.92-5.563a1 1 0 00-.563-1.257l-5.679-2.38a1 1 0 00.001-1.6l5.678-2.38a1 1 0 00.564-1.258L12.002 2z"/></svg> Aktivasi
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php
    // Memuat footer
    include TIGERROI_PLUGIN_DIR . "admin/views/Layout/footer.php";
?>

<script>
    jQuery(function($) {
        ;(function initToggle() {
            var status = <?php echo json_encode(
                TigerROI_Helpers::get_option("license_status", "inactive"),
            ); ?>;
            if (status === 'active') {
                $('.license-active').removeClass('hidden');
                $('.license-inactive').addClass('hidden');
            } else {
                $('.license-active').addClass('hidden');
                $('.license-inactive').removeClass('hidden');
            }
        })();

        var ajaxEndpoint = (typeof ajaxurl !== 'undefined') ? ajaxurl : '<?php echo esc_url(admin_url("admin-ajax.php")); ?>';
        var $btnActive = $('.license-active button, #btn-deactivate');
        var $btnInactive = $('.license-inactive button, #btn-activate');

        function ajaxPost(data, doneCb) {
            $.post(ajaxEndpoint, data)
                .done(function(resp) {
                    if (resp && resp.success) {
                        alert(resp.data?.message || 'Sukses.');
                        if (typeof doneCb === 'function') doneCb(resp);
                    } else {
                        alert(resp?.data?.message || resp?.message || 'Gagal.');
                    }
                })
                .fail(function(xhr) {
                    console.error('eslightads.id License Error:', xhr);
                    var msg = xhr?.responseJSON?.data?.message || xhr?.responseJSON?.message || 'Koneksi ke server lisensi gagal.';
                    alert('Gagal: ' + msg);
                }).always(function() {
                    if (data.action === 'tigerroi_license_activate') {
                        $btnInactive.html('<svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><path d="M12.002 2l-2.035 5.562a1 1 0 00.564 1.258L16.21 11.2a1 1 0 00-.001 1.6l-5.678 2.38a1 1 0 00-.563 1.257L12.002 22l-1.92-5.563a1 1 0 00-.563-1.257l-5.679-2.38a1 1 0 00.001-1.6l5.678-2.38a1 1 0 00.564-1.258L12.002 2z"/></svg> Aktivasi').prop('disabled', false);
                    } else {
                        $btnActive.html('<svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.36 6.64A9 9 0 1 1 5.64 6.64M12 2v10"/></svg> Nonaktifkan Lisensi').prop('disabled', false);
                    }
                });
        }

        function triggerActivation() {
            var key = $.trim($('#license_key').val() || '');
            if (!key) {
                alert('Masukkan kode lisensi.');
                return;
            }

            $btnInactive.html('<svg class="w-5 h-5 animate-spin" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v2m0 12v2m8-8h-2M6 12H4m13.657-5.657L16.243 7.757M7.757 16.243l-1.414 1.414M16.243 16.243l1.414 1.414M7.757 7.757 6.343 6.343"/></svg> Mengaktivasi...').prop('disabled', true);

            ajaxPost({
                action: 'tigerroi_license_activate',
                security: '<?php echo wp_create_nonce("tigerroi_license_nonce"); ?>',
                license_key: key
            }, function() {
                // Alihkan langsung ke Beranda (Command Center)
                window.location.href = '<?php echo esc_url(admin_url("admin.php?page=tigerroi")); ?>';
            });
        }

        // Handle klik tombol Aktivasi & submit form
        $('#btn-activate').on('click', function(e) {
            e.preventDefault();
            triggerActivation();
        });

        $('.license-inactive form').on('submit', function(e) {
            e.preventDefault();
            triggerActivation();
        });

        $('#license_key').on('keypress', function(e) {
            if (e.which === 13) {
                e.preventDefault();
                triggerActivation();
            }
        });

        // Form Nonaktifkan
        function triggerDeactivation() {
            if (!confirm('Nonaktifkan lisensi untuk domain ini?')) return;
            $btnActive.html('<svg class="w-5 h-5 animate-spin" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v2m0 12v2m8-8h-2M6 12H4m13.657-5.657L16.243 7.757M7.757 16.243l-1.414 1.414M16.243 16.243l1.414 1.414M7.757 7.757 6.343 6.343"/></svg> Menonaktifkan...').prop('disabled', true);

            ajaxPost({
                action: 'tigerroi_license_deactivate',
                security: '<?php echo wp_create_nonce("tigerroi_license_nonce"); ?>'
            }, function() {
                location.reload();
            });
        }

        $('#btn-deactivate').on('click', function(e) {
            e.preventDefault();
            triggerDeactivation();
        });

        $('.license-active form').on('submit', function(e) {
            e.preventDefault();
            triggerDeactivation();
        });
    });
</script>