<?php
// =========================================================================
// FILE: tigerroi/admin/views/Settings/cmp_settings.php
// FUNGSI: Menampilkan konten untuk tab "CMP".
// =========================================================================

$plugin = TigerROI_Helpers::get_settings();
$cmp_code  = $plugin['cmp_code'];

// (class-tigerroi-overrides.php) dan whitelist di get_settings().
?>
<form id="cmpSettingsForm" method="post" class="space-y-8">
    <div class="p-6 border border-[#93BFC7] rounded-xl">
        <h5 class="text-lg font-semibold">CMP Code</h5>
        <label for="cmp_code" class="block text-sm font-medium mb-1">Kode CMP</label>
        <textarea id="cmp_code" name="cmp_code" class="w-full h-96 bg-gray-900 border border-gray-600 rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-500 focus:outline-none font-mono text-xs" rows="20"><?php echo esc_textarea($cmp_code); ?></textarea>
        <small class="mt-2 block text-xs">Masukkan kode CMP Anda di sini. Kode ini akan diproses sesuai dengan pengaturan CMP yang Anda tentukan.</small>
    </div>

    <div class="flex justify-end pt-6 border-t border-[#93BFC7]">
        <button type="submit" class="bg-[#2C7DFB] hover:bg-[#5191f5] text-white font-bold py-2 px-6 rounded-lg inline-flex items-center justify-center gap-2 transition-colors btn-update-cmp">Simpan Pengaturan</button>
    </div>
</form>

<script>
jQuery(function($){
    $('#cmpSettingsForm').on('submit', function(e){
        e.preventDefault();
        const $btn = $('.btn-update-cmp').prop('disabled', true).text('Processing...');
        const data = [
            {name:'cmp_code', value: $('#cmp_code').val() || ''},
            {name:'action',      value: 'tigerroi_update_settings'},
            {name:'security',    value: '<?php echo wp_create_nonce("tigerroi_settings_nonce"); ?>'}
        ];

        $.post(ajaxurl, data)
            .done(function(resp){
                if (resp && resp.success) {
                    alert(resp.data?.message || 'Pengaturan CMP disimpan.');
                    setTimeout(() => {
                        window.location.reload();
                    }, 500);
                } else {
                    alert(resp?.data?.message || 'Gagal menyimpan.');
                }
            })
            .fail(function(){ alert('Koneksi gagal.'); })
            .always(function(){ $btn.prop('disabled', false).text('Simpan Pengaturan'); });
    });
});
</script>