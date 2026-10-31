<?php
// =========================================================================
// FILE: tigerroi/admin/views/Settings/optimization_settings.php
// FUNGSI: Menampilkan konten untuk tab "Optimasi" + handle submit AJAX.
// =========================================================================

$options = TigerROI_Helpers::get_settings();
?>

<form id="optimizationSettingsForm" method="post" class="space-y-8">
    <div class="p-6 border border-[#93BFC7] rounded-xl space-y-6">
        <?php
        $settings = [
            ['id' => 'hapus_tag_meta', 'label' => 'Hapus Tag Meta Header WP', 'description' => 'Hapus tag meta tidak perlu agar lebih ringan dan cepat terindeks.', 'checked' => $options['hapus_tag_meta'] ?? 1],
            ['id' => 'hapus_script_emoji', 'label' => 'Hapus Script Emoji', 'description' => 'Hapus skrip emoji dari <code>&lt;head&gt;</code> untuk meningkatkan kinerja.', 'checked' => $options['hapus_script_emoji'] ?? 1],
            ['id' => 'hapus_versi_query', 'label' => 'Hapus Versi Query JS & CSS', 'description' => 'Hapus versi query dari file <code>.js</code> & <code>.css</code> untuk meningkatkan cache.', 'checked' => $options['hapus_versi_query'] ?? 1],
            ['id' => 'nonaktifkan_komentar', 'label' => 'Nonaktifkan Komentar', 'description' => 'Nonaktifkan sistem komentar bawaan WordPress secara global.', 'checked' => $options['nonaktifkan_komentar'] ?? 1],
            ['id' => 'judul_situs_otomatis', 'label' => 'Judul Situs Otomatis', 'description' => 'Judul situs WordPress akan otomatis mengikuti nama domain.', 'checked' => $options['judul_situs_otomatis'] ?? 1],
            ['id' => 'pengalihan_404', 'label' => 'Pengalihan 404 Not Found', 'description' => 'Arahkan otomatis halaman 404 ke halaman utama.', 'checked' => $options['pengalihan_404'] ?? 1],
        ];

        foreach ($settings as $setting): ?>
            <div>
                <label for="<?php echo $setting['id']; ?>" class="flex items-center gap-4 cursor-pointer">
                    <div class="relative">
                        <input type="checkbox" value="1" id="<?php echo $setting['id']; ?>" name="<?php echo $setting['id']; ?>" class="sr-only peer" <?php checked($setting['checked'], 1); ?>>
                        <div class="w-11 h-6 bg-gray-600 rounded-full peer peer-focus:ring-2 peer-focus:ring-blue-500 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-500"></div>
                    </div>
                    <div>
                        <span class="font-medium"><?php echo $setting['label']; ?></span>
                        <p class="text-xs"><?php echo $setting['description']; ?></p>
                    </div>
                </label>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="flex justify-end pt-6 border-t border-[#93BFC7]">
        <button type="submit" class="bg-[#2C7DFB] hover:bg-[#5191f5] text-white font-bold py-2 px-6 rounded-lg inline-flex items-center justify-center gap-2 transition-colors btn-save-optimization">Simpan Pengaturan</button>
    </div>
</form>
<script>
jQuery(function($) {
    $('#optimizationSettingsForm').on('submit', function(e) {
        e.preventDefault();
        const $btn = $('.btn-save-optimization').prop('disabled', true).text('Processing...');

        const data = [];
        const checks = [
            'hapus_tag_meta',
            'hapus_script_emoji',
            'hapus_versi_query',
            'nonaktifkan_komentar',
            'judul_situs_otomatis',
            'pengalihan_404'
        ];
        checks.forEach(function(name) {
            const $el = $('#' + name);
            data.push({name: name, value: $el.is(':checked') ? 1 : 0});
        });

        data.push({name: 'action', value: 'tigerroi_update_settings'});
        data.push({name: 'security', value: '<?php echo wp_create_nonce("tigerroi_settings_nonce"); ?>'});

        $.post(ajaxurl, data)
            .done(function(resp) {
                if (resp && resp.success) {
                    alert(resp.data?.message || 'Pengaturan Optimasi tersimpan.');
                    setTimeout(() => {
                        window.location.reload();
                    }, 500);
                } else {
                    alert(resp?.data?.message || 'Gagal menyimpan.');
                }
            })
            .fail(function() {
                alert('Koneksi gagal.');
            })
            .always(function() {
                $btn.prop('disabled', false).text('Simpan Pengaturan');
            });
    });
});
</script>