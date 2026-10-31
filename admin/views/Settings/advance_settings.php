<?php
// =========================================================================
// FILE: tigerroi/admin/views/Settings/advance_settings.php
// FUNGSI: Menampilkan konten untuk tab "Advance".
// =========================================================================

// include TIGERROI_PLUGIN_DIR . "admin/views/Settings/js/advence-setting.php";
?>
<form id="advancesettingsForm" method="post" class="space-y-6">
    <div class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors">
        <label for="jenis_pengalihan" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Jenis Pengalihan</label>
        <select id="jenis_pengalihan" name="jenis_pengalihan" class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors">
            <option value="Mode 302 Temporary - (PHP)" <?php selected($options['jenis_pengalihan'] ?? 'Mode 302 Temporary - (PHP)', 'Mode 302 Temporary - (PHP)') ?>>Mode 302 Temporary - (PHP)</option>
            <option value="Mode Javascript" <?php selected($options['jenis_pengalihan'] ?? '', 'Mode Javascript') ?>>Mode Javascript</option>
        </select>
        <small class="mt-2 block text-xs !text-slate-500 dark:!text-slate-400">
            <b>Mode 302 (PHP):</b> Lebih cepat dan direkomendasikan untuk perubahan URL sementara.<br>
            <b>Mode Javascript:</b> Berbasis skrip yang memungkinkan pelacakan data kunjungan.
        </small>
    </div>

    <div class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors">
        <label for="akses_lokasi_mode" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Akses Lokasi</label>
        <select id="akses_lokasi_mode" name="akses_lokasi_mode" class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors mb-4">
            <option value="off" <?php selected($off, true); ?>>Off</option>
            <option value="termasuk" <?php selected($termasuk, true); ?>>Termasuk</option>
            <option value="kecualikan" <?php selected($kecualikan, true); ?>>Kecualikan</option>
        </select>
        <div id="akses_lokasi_countries_wrapper">
            <select id="akses_lokasi_countries" name="akses_lokasi_countries[]" class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl" multiple="multiple">
                <?php include "countries.php"; ?>
            </select>
        </div>
        <small class="mt-3 block text-xs !text-slate-500 dark:!text-slate-400">
            <ul class="list-disc list-inside space-y-1">
                <li><strong>Termasuk:</strong> Hanya berlaku untuk negara yang dipilih.</li>
                <li><strong>Kecualikan:</strong> Berlaku untuk semua negara kecuali yang dipilih.</li>
            </ul>
        </small>
    </div>

    <div class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors">
        <label for="blokir_ip_address" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Blokir IP address</label>
        <textarea id="blokir_ip_address" name="blokir_ip_address" class="w-full h-32 bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 transition-colors font-mono" placeholder="192.168.1.1&#10;203.0.113.42&#10;192.0.2.0/24"><?= esc_textarea($options['blokir_ip_address'] ?? ''); ?></textarea>
        <small class="mt-2 block text-xs !text-slate-500 dark:!text-slate-400">Masukkan satu IP per baris. Anda juga bisa memblokir rentang IP dengan format CIDR (contoh: <code>192.0.2.0/24</code>).</small>
    </div>

    <div class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors">
        <label for="akses_asn_mode" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Akses ASN</label>
        <select id="akses_asn_mode" name="akses_asn_mode" class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors mb-4">
            <option value="off" <?php selected($options['akses_asn_mode'] ?? 'off', 'off'); ?>>Off</option>
            <option value="termasuk" <?php selected($options['akses_asn_mode'] ?? '', 'termasuk'); ?>>Termasuk</option>
            <option value="kecualikan" <?php selected($options['akses_asn_mode'] ?? '', 'kecualikan'); ?>>Kecualikan</option>
        </select>
        <div class="mb-3" id="akses_asn_list_wrapper">
            <textarea id="akses_asn_list" name="akses_asn_list" class="w-full h-32 bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 transition-colors font-mono" placeholder="15169 (Google)&#10;45566 (Indosat)"><?php echo esc_textarea($options['akses_asn_list'] ?? ''); ?></textarea>
        </div>
        <small class="mt-2 block text-xs !text-slate-500 dark:!text-slate-400 space-y-1">
            <span class="block"><strong>ASN (Autonomous System Number)</strong> adalah ID unik untuk jaringan internet (ISP).</span>
            <span class="block">Gunakan tools seperti <a href="https://ipinfo.io" target="_blank" class="text-indigo-600 dark:text-indigo-400 hover:underline">ipinfo.io</a> untuk menemukan ASN.</span>
        </small>
    </div>

    <div class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors">
        <label for="detektor_perangkat" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Detektor Perangkat</label>
        <select id="detektor_perangkat" name="detektor_perangkat" class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors">
            <option value="yes" <?php selected($options['detektor_perangkat'] ?? 'yes', 'yes'); ?>>Ya (Default)</option>
            <option value="no" <?php selected($options['detektor_perangkat'] ?? 'no', 'no'); ?>>Tidak</option>
        </select>
        <small class="mt-2 block text-xs !text-slate-500 dark:!text-slate-400">Gunakan deteksi perangkat tingkat lanjut untuk akurasi lebih tinggi (membutuhkan lebih banyak sumber daya server).</small>
    </div>

    <div class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors space-y-4">
        <div>
            <label for="simpan_log" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Simpan Log ke Database</label>
            <select id="simpan_log" name="simpan_log" class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors">
                <option <?php selected($options['simpan_log'] ?? 'Aktifkan', 'Aktifkan'); ?>>Aktifkan</option>
                <option <?php selected($options['simpan_log'] ?? '', 'Nonaktifkan'); ?>>Nonaktifkan</option>
            </select>
            <small class="mt-2 block text-xs !text-slate-500 dark:!text-slate-400"><strong>Kelebihan:</strong> Memberikan data analitik.<br><strong>Kekurangan:</strong> Database bisa cepat penuh jika traffic tinggi.</small>
        </div>
        <div>
            <h5 class="text-base font-bold !text-slate-800 dark:!text-slate-200 mt-6 mb-3">Simpan Durasi Kunjungan</h5>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="simpan_durasi" class="block text-sm font-semibold !text-slate-700 dark:!text-slate-300 mb-2">Status</label>
                    <select id="simpan_durasi" name="simpan_durasi" class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors">
                        <option value="Tidak (Default)" <?php selected($options['simpan_durasi'] ?? 'Ya', 'Tidak (Default)'); ?>>Tidak</option>
                        <option value="Ya" <?php selected($options['simpan_durasi'] ?? 'Ya', 'Ya'); ?>>Ya (Default)</option>
                    </select>
                </div>
                <div>
                    <label for="interval_durasi" class="block text-sm font-semibold !text-slate-700 dark:!text-slate-300 mb-2">Interval (Detik)</label>
                    <input type="number" id="interval_durasi" name="interval_durasi" class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors" value="<?php echo esc_attr($options['interval_durasi'] ?? 5); ?>">
                </div>
            </div>
             <small class="mt-2 block text-xs !text-slate-500 dark:!text-slate-400">Jika diaktifkan, durasi kunjungan setiap traffic akan dicatat.</small>
        </div>
    </div>

    <div class="flex justify-end pt-4">
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl flex items-center gap-2 transition-transform transform active:scale-95 shadow-md shadow-indigo-600/20 btn-advence-settings">
            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                <path d="M9 7V2.221a2 2 0 0 0-.5.365L4.586 6.5a2 2 0 0 0-.365.5H9Z"/>
                <path fill-rule="evenodd" d="M11 7V2h7a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Zm4.707 5.707a1 1 0 0 0-1.414-1.414L11 14.586l-1.293-1.293a1 1 0 0 0-1.414 1.414l2 2a1 1 0 0 0 1.414 0l4-4Z" clip-rule="evenodd"/>
            </svg>
            Simpan Pengaturan
        </button>
    </div>
</form>

<style>
/* Style for Select2 to match Soft UI / Command Center theme */
.select2-container--default .select2-selection--multiple { background-color: #f8fafc; border-color: #cbd5e1; color: #0f172a; border-radius: 0.75rem; padding: 2px 4px; }
.dark .select2-container--default .select2-selection--multiple { background-color: #0f172a; border-color: #334155; color: #f1f5f9; border-radius: 0.75rem; padding: 2px 4px; }
.select2-container--default .select2-selection--multiple .select2-selection__choice { background-color: #e2e8f0; border-color: #cbd5e1; color: #0f172a; border-radius: 0.5rem; }
.dark .select2-container--default .select2-selection--multiple .select2-selection__choice { background-color: #1e293b; border-color: #334155; color: #f1f5f9; border-radius: 0.5rem; }
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove { color: #64748b; }
.dark .select2-container--default .select2-selection--multiple .select2-selection__choice__remove { color: #94a3b8; }
.select2-dropdown { background-color: #ffffff; border-color: #cbd5e1; border-radius: 0.5rem; }
.dark .select2-dropdown { background-color: #0f172a; border-color: #334155; border-radius: 0.5rem; }
.select2-container--default .select2-results__option--highlighted[aria-selected] { background-color: #4f46e5; color: #ffffff; }
.dark .select2-container--default .select2-results__option--highlighted[aria-selected] { background-color: #4f46e5; color: #ffffff; }
.select2-container--default .select2-search--inline .select2-search__field { color: #0f172a; }
.dark .select2-container--default .select2-search--inline .select2-search__field { color: #f1f5f9; }
.select2-container--default .select2-selection--multiple .select2-selection__choice__display { color: #0f172a; }
.dark .select2-container--default .select2-selection--multiple .select2-selection__choice__display { color: #f1f5f9; }
</style>