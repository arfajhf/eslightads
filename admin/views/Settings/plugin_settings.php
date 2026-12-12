<?php
// =========================================================================
// FILE: tigerroi/admin/views/Settings/plugin_settings.php
// FUNGSI: Tab "Plugin" -- Branding Dinamis (form terpisah).
// =========================================================================

$plugin = TigerROI_Helpers::get_settings();
$plugin_name  = $plugin['plugin_name'] ?? 'eslightads.id';
$plugin_logo  = $plugin['plugin_logo'] ?? '';
$plugin_lang  = $plugin['locale'] ?? '';

if (function_exists('wp_enqueue_media')) {
    wp_enqueue_media();
}
?>

<form id="pluginSettingsForm" method="post" class="space-y-6">
    <div class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors space-y-6">
        <div>
            <label for="plugin_name" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Nama Plugin</label>
            <input type="text" id="plugin_name" name="plugin_name" class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors" value="<?php echo esc_attr($plugin_name); ?>">
        </div>

        <div>
            <label for="plugin_logo" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Logo Plugin</label>
            <div class="flex flex-col sm:flex-row gap-3">
                <input type="text" id="plugin_logo" name="plugin_logo" class="flex-grow w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors" value="<?php echo esc_attr($plugin_logo); ?>" placeholder="https://example.com/logo.png">
                <button type="button" class="text-white bg-amber-500 hover:bg-amber-600 focus:ring-4 focus:ring-amber-500/30 font-bold rounded-xl text-sm px-5 py-2.5 transition-colors shadow-sm whitespace-nowrap" id="upload_logo_button">Pilih Media</button>
            </div>
             <div class="mt-4 flex flex-wrap items-center gap-4">
                <img id="plugin_logo_preview" src="<?php echo esc_url($plugin_logo); ?>" class="h-16 w-auto object-contain border border-slate-200 dark:border-slate-700 bg-white dark:bg-white/5 p-2 rounded-xl shadow-sm" style="<?php echo $plugin_logo ? '' : 'display:none;'; ?>">
                <button type="button" class="text-red-500 font-bold hover:text-red-600 dark:hover:text-red-400 text-sm transition-colors" id="remove_logo_button" style="<?php echo $plugin_logo ? '' : 'display:none;'; ?>">Hapus Logo</button>
            </div>
        </div>
    </div>

    <div class="flex justify-end pt-4">
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl flex items-center gap-2 transition-transform transform active:scale-95 shadow-md shadow-indigo-600/20 btn-save-plugin">
            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                <path d="M9 7V2.221a2 2 0 0 0-.5.365L4.586 6.5a2 2 0 0 0-.365.5H9Z"/>
                <path fill-rule="evenodd" d="M11 7V2h7a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Zm4.707 5.707a1 1 0 0 0-1.414-1.414L11 14.586l-1.293-1.293a1 1 0 0 0-1.414 1.414l2 2a1 1 0 0 0 1.414 0l4-4Z" clip-rule="evenodd"/>
            </svg>
            Simpan Pengaturan
        </button>
    </div>
</form>
<script>
jQuery(function($) {
    let frame;

    $('#upload_logo_button').on('click', function(e) {
        e.preventDefault();
        if (frame) {
            frame.open();
            return;
        }

        frame = wp.media({
            title: 'Pilih Logo',
            button: { text: 'Gunakan Logo' },
            multiple: false
        });

        frame.on('select', function() {
            const att = frame.state().get('selection').first().toJSON();
            $('#plugin_logo').val(att.url);
            $('#plugin_logo_preview').attr('src', att.url).show();
            $('#remove_logo_button').show();
        });

        frame.open();
    });

    $('#remove_logo_button').on('click', function() {
        $('#plugin_logo').val('');
        $('#plugin_logo_preview').hide().attr('src', '');
        $(this).hide();
    });

    $('#pluginSettingsForm').on('submit', function(e) {
        e.preventDefault();
        const $btn = $('.btn-save-plugin').prop('disabled', true).html('<span class="dashicons dashicons-update rotating mr-1"></span> Menyimpan...');

        $.post(ajaxurl, $(this).serialize() + '&action=tigerroi_update_settings&security=<?php echo wp_create_nonce("tigerroi_settings_nonce"); ?>')
            .done(function(resp) {
                if (resp.success) {
                    alert(resp.data.message || 'Pengaturan disimpan.');
                    setTimeout(() => {
                        window.location.reload();
                    }, 500);
                } else {
                    alert(resp.data.message || 'Gagal menyimpan.');
                }
            })
            .fail(() => alert('Terjadi kesalahan koneksi.'))
            .always(() => $btn.prop('disabled', false).html(`
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M9 7V2.221a2 2 0 0 0-.5.365L4.586 6.5a2 2 0 0 0-.365.5H9Z"/>
                    <path fill-rule="evenodd" d="M11 7V2h7a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Zm4.707 5.707a1 1 0 0 0-1.414-1.414L11 14.586l-1.293-1.293a1 1 0 0 0-1.414 1.414l2 2a1 1 0 0 0 1.414 0l4-4Z" clip-rule="evenodd"/>
                </svg>
                Simpan Pengaturan
            `));
    });
});
</script>
