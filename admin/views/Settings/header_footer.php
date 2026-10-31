<?php
// =========================================================================
// FILE: tigerroi/admin/views/Settings/header_footer.php
// FUNGSI: Menampilkan konten untuk tab "Header & Footer".
// =========================================================================

$plugin = TigerROI_Helpers::get_settings();
$header_code  = $plugin['header_code'];
$footer_code  = $plugin['footer_code'];
?>
<form id="headfootsettingsForm" method="post" class="space-y-6">
    <div class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors">
        <h5 class="text-lg font-bold !text-slate-800 dark:!text-slate-200 mb-4">Header</h5>
        <div class="space-y-2">
            <label for="header_code" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Kode Header</label>
            <textarea id="header_code" name="header_code" class="w-full h-40 bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 transition-colors font-mono" rows="8"><?php echo esc_textarea($header_code); ?></textarea>
            <small class="mt-2 block text-xs !text-slate-500 dark:!text-slate-400">Masukkan kode HTML/JS yang ingin ditambahkan di bagian <code>&lt;head&gt;</code>.</small>
        </div>
    </div>

    <div class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors">
        <h5 class="text-lg font-bold !text-slate-800 dark:!text-slate-200 mb-4">Footer</h5>
        <div class="space-y-2">
            <label for="footer_code" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Kode Footer</label>
            <textarea id="footer_code" name="footer_code" class="w-full h-40 bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 transition-colors font-mono" rows="8"><?php echo esc_textarea($footer_code); ?></textarea>
            <small class="mt-2 block text-xs !text-slate-500 dark:!text-slate-400">Masukkan kode HTML/JS yang ingin ditambahkan sebelum tag <code>&lt;/body&gt;</code>.</small>
        </div>
    </div>

    <div class="flex justify-end pt-4">
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl flex items-center gap-2 transition-transform transform active:scale-95 shadow-md shadow-indigo-600/20 btn-update-settings">
            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                <path d="M9 7V2.221a2 2 0 0 0-.5.365L4.586 6.5a2 2 0 0 0-.365.5H9Z"/>
                <path fill-rule="evenodd" d="M11 7V2h7a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Zm4.707 5.707a1 1 0 0 0-1.414-1.414L11 14.586l-1.293-1.293a1 1 0 0 0-1.414 1.414l2 2a1 1 0 0 0 1.414 0l4-4Z" clip-rule="evenodd"/>
            </svg>
            Simpan Pengaturan
        </button>
    </div>
</form>

<script>
jQuery(function($){
    $('#headfootsettingsForm').on('submit', function(e){
        e.preventDefault();
        const $btn = $('.btn-update-settings').prop('disabled', true).html('<span class="dashicons dashicons-update rotating mr-1"></span> Menyimpan...');

        const data = [
            {name:'header_code', value: $('#header_code').val() || ''},
            {name:'footer_code', value: $('#footer_code').val() || ''},
            {name:'action',      value: 'tigerroi_update_settings'},
            {name:'security',    value: '<?php echo wp_create_nonce("tigerroi_settings_nonce"); ?>'}
        ];

        $.post(ajaxurl, data)
            .done(function(resp){
                if (resp && resp.success) {
                    alert(resp.data?.message || 'Pengaturan disimpan.');
                    setTimeout(() => {
                        window.location.reload();
                    }, 500);
                } else {
                    alert(resp?.data?.message || 'Gagal menyimpan.');
                }
            })
            .fail(function(){ alert('Koneksi gagal.'); })
            .always(function(){ 
                $btn.prop('disabled', false).html(`
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 7V2.221a2 2 0 0 0-.5.365L4.586 6.5a2 2 0 0 0-.365.5H9Z"/>
                        <path fill-rule="evenodd" d="M11 7V2h7a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Zm4.707 5.707a1 1 0 0 0-1.414-1.414L11 14.586l-1.293-1.293a1 1 0 0 0-1.414 1.414l2 2a1 1 0 0 0 1.414 0l4-4Z" clip-rule="evenodd"/>
                    </svg>
                    Simpan Pengaturan
                `); 
            });
    });
});
</script>