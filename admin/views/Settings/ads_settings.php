<?php
// =========================================================================
// FILE: tigerroi/admin/views/Settings/ads_settings.php
// FUNGSI: Menampilkan konten untuk tab "Pengaturan Iklan".
// =========================================================================
?>

<style>
h5 {
    margin: .05em 0 1em 0;
}
</style>
<form id="settingsForm" method="post" class="space-y-8">
    <div class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors">
        <label for="id_publisher" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">ID Publisher</label>
        <input type="text" id="id_publisher" name="id_publisher" class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors" value="<?= esc_attr($id_publisher) ?>" autofocus>
    </div>

    <div class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors space-y-4">
        <h5 class="text-lg font-bold !text-slate-800 dark:!text-slate-200">Iklan Display</h5>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="opacity" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Opacity (%)</label>
                <input type="number" id="opacity" name="opacity" class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors" value="<?= esc_attr($opacity) ?>">
            </div>
            <div>
                <label for="jumlah_iklan" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Jumlah Iklan</label>
                <select id="jumlah_iklan" name="jumlah_iklan" class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors">
                    <?php for ($i = 1; $i <= 5; $i++) {
                        echo '<option value="' . esc_attr($i) . '" ' . selected($jumlah_iklan_val, $i, false) . '>' . esc_html($i) . '</option>';
                    } ?>
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-2">
            <div>
                <label for="mode_tampilan" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Mode Tampilan</label>
                <select id="mode_tampilan" name="mode_tampilan" class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors">
                    <option value="Berurutan" <?php selected($berurutan, true); ?>>Berurutan</option>
                    <option value="Acak" <?php selected($acak, true); ?>>Acak</option>
                </select>
            </div>
            <div>
                <label for="posisi" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Posisi</label>
                <select id="posisi" name="posisi" class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors">
                    <option value="Fixed" <?php selected($fixed, true); ?>>Fixed</option>
                    <option value="Absolute" <?php selected($absolute, true); ?>>Absolute</option>
                </select>
            </div>
            <div>
                <label for="margin_top" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Margin Top (px)</label>
                <input type="number" id="margin_top" name="margin_top" class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors" value="<?= esc_attr($margintop); ?>">
            </div>
            <div>
                <label for="margin_bottom" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Margin Bottom (px)</label>
                <input type="number" id="margin_bottom" name="margin_bottom" class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors" value="<?= esc_attr($marginbottom); ?>">
            </div>
        </div>
    </div>

    <div class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors space-y-4">
        <h5 class="text-lg font-bold !text-slate-800 dark:!text-slate-200">Kode Iklan Display</h5>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <div>
                    <label for="kode_iklan_<?= $i; ?>" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Kode Iklan <?= $i; ?><?php if ($i < 3): ?> <span class="text-red-500">*</span><?php endif ?></label>
                    <textarea id="kode_iklan_<?= $i; ?>" name="kode_iklan_<?= $i; ?>" class="auto-resize w-full h-32 bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 transition-colors font-mono" rows="4"><?= esc_textarea(base64_decode($kode_iklan[$i - 1])); ?></textarea>
                    <?php if ($i <= 3): ?><small class="text-red-500/80 text-[11px] font-medium mt-1 inline-block">Wajib Diisi</small><?php endif ?>
                </div>
            <?php endfor; ?>
            <div>
                <label for="refresh_blank" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Refresh jika iklan blank (Detik)</label>
                <input type="number" id="refresh_blank" name="refresh_blank" class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors" value="<?= esc_attr($refresh) ?>">
            </div>
        </div>
    </div>

    <div class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors space-y-3">
        <h5 class="text-lg font-bold !text-slate-800 dark:!text-slate-200 mb-4">Opsi Tambahan</h5>
        <div class="space-y-3">
            <label class="flex items-center gap-3 cursor-pointer !text-slate-700 dark:!text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium transition-colors"><input type="checkbox" value="1" id="sembunyikan_vinyet" name="sembunyikan_vinyet" class="w-4 h-4 text-indigo-600 bg-slate-100 border-slate-300 rounded focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-slate-900 dark:border-slate-700 transition-colors" <?php checked($vinyet); ?>> Sembunyikan iklan vinyet.</label>
            <label class="flex items-center gap-3 cursor-pointer !text-slate-700 dark:!text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium transition-colors"><input type="checkbox" value="1" id="sembunyikan_anchor" name="sembunyikan_anchor" class="w-4 h-4 text-indigo-600 bg-slate-100 border-slate-300 rounded focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-slate-900 dark:border-slate-700 transition-colors" <?php checked($anchor); ?>> Sembunyikan iklan anchor.</label>
            <label class="flex items-center gap-3 cursor-pointer !text-slate-700 dark:!text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium transition-colors"><input type="checkbox" value="1" id="sembunyikan_elemen_blank" name="sembunyikan_elemen_blank" class="w-4 h-4 text-indigo-600 bg-slate-100 border-slate-300 rounded focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-slate-900 dark:border-slate-700 transition-colors" <?php checked($elemen_blank); ?>> Sembunyikan elemen iklan (jika blank).</label>
            <label class="flex items-center gap-3 cursor-pointer !text-slate-700 dark:!text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium transition-colors"><input type="checkbox" value="1" id="tampilkan_close_ads" name="tampilkan_close_ads" class="w-4 h-4 text-indigo-600 bg-slate-100 border-slate-300 rounded focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-slate-900 dark:border-slate-700 transition-colors" <?php checked($close_ads); ?>> Tampilkan Tombol Close ADS.</label>
            <label class="flex items-center gap-3 cursor-pointer !text-slate-700 dark:!text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium transition-colors"><input type="checkbox" value="1" id="auto_scroll" name="auto_scroll" class="w-4 h-4 text-indigo-600 bg-slate-100 border-slate-300 rounded focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-slate-900 dark:border-slate-700 transition-colors" <?php checked($auto_scroll); ?>> Auto Scroll.</label>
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
document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("id_publisher").focus();
});
document.addEventListener("input", function(e) {
    if (e.target.tagName.toLowerCase() === "textarea") {
        if (e.target.classList.contains("auto-resize")) {
            e.target.style.height = "auto";
            e.target.style.height = e.target.scrollHeight + "px";
        }
    }
}, false);
</script>