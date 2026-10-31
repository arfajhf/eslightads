<?php
// =========================================================================
// FILE: tigerroi/admin/views/Settings/security_settings.php
// FUNGSI: Tab "Keamanan" -- Sembunyikan Form Login
// =========================================================================

$plugin = TigerROI_Helpers::get_settings();
$enabled = $plugin["hidden_login_form"];
$slug = $plugin["url_login"] ?? "custom-login";
$aksi = $plugin["aksi_login"] ?? "403";

$behaviour_detection    = $plugin["behaviour_detection"] ?? false;
$behaviour_durasi       = $plugin["behaviour_durasi"] ?? 1;
$behaviour_durasi_unit  = $plugin["behaviour_durasi_unit"] ?? "bulan";
$behaviour_lolos        = $plugin["behaviour_lolos"] ?? 1;
$behaviour_batas        = $plugin["behaviour_batas"] ?? 3;
$behaviour_action       = $plugin["behaviour_action"] ?? "hide_ads";
$behaviour_cover_after  = $plugin["behaviour_cover_after"] ?? 3;
$behaviour_redirect_url = $plugin["behaviour_redirect_url"] ?? "https://www.youtube.com";
$behaviour_delay_enabled = $plugin["behaviour_delay_enabled"] ?? false;
$behaviour_delay_seconds = $plugin["behaviour_delay_seconds"] ?? 5;
$behaviour_delay_scope   = $plugin["behaviour_delay_scope"] ?? "repeat";
$test_mode_behaviour     = $plugin["test_mode_behaviour"] ?? "bypass";
$vi_gate_enabled         = $plugin["vi_gate_enabled"] ?? 1;
$video_adclick_resume    = $plugin["video_adclick_resume"] ?? 1;
$video_randpos_enabled   = $plugin["video_randpos_enabled"] ?? 1;
$video_randpos_top       = $plugin["video_randpos_top"] ?? 10;
$video_randpos_interval = $plugin["video_randpos_interval"] ?? "0";
$video_randpos_bottom    = $plugin["video_randpos_bottom"] ?? 10;
$video_randpos_busy_block_ms = $plugin["video_randpos_busy_block_ms"] ?? 0;
$gpt_sizes               = $plugin["gpt_sizes"] ?? "";
?>

<form id="securitySettingsForm" method="post" class="space-y-6">
    <div class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors space-y-6">
        <div>
            <label class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-3">Sembunyikan Form Login</label>
            <label for="hidden_login_form" class="inline-flex items-center gap-4 cursor-pointer">
                <div class="relative">
                    <input type="checkbox" id="hidden_login_form" name="hidden_login_form" value="1" class="sr-only peer" <?php checked($enabled, 1); ?>>
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 dark:peer-focus:ring-indigo-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-indigo-600"></div>
                </div>
                <span class="text-sm !text-slate-600 dark:!text-slate-400">Aktifkan untuk mengubah URL login dan melindungi <code>wp-login.php</code>.</span>
            </label>
        </div>

        <div>
            <label for="url_login" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">URL Login Kustom</label>
            <div class="flex rounded-xl shadow-sm">
                <span class="px-4 py-2.5 inline-flex items-center text-sm !text-slate-500 bg-slate-100 border border-r-0 border-slate-300 rounded-l-xl dark:bg-slate-700 dark:border-slate-600 dark:!text-slate-400"><?php echo esc_url(trailingslashit(home_url("/"))); ?></span>
                <input type="text" id="url_login" name="url_login" class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-none rounded-r-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors" value="<?php echo esc_attr($slug); ?>" placeholder="login-kustom">
            </div>
            <p class="mt-2 text-xs !text-slate-500 dark:!text-slate-400">Gunakan slug unik tanpa spasi.</p>
        </div>

        <div>
            <label for="aksi_login" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Aksi Jika Gagal Akses</label>
            <select id="aksi_login" name="aksi_login" class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors">
                <option value="403" <?php selected($aksi, "403"); ?>>403 Access Forbidden</option>
                <option value="404" <?php selected($aksi, "404"); ?>>404 Not Found</option>
            </select>
        </div>
    </div>
    
    <!-- ===== BEHAVIOUR DETECTION ===== -->
    <div style="display:none;" class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors space-y-5">
        <div>
            <h3 class="text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1">Deteksi Behaviour (Pengunjung Berulang)</h3>
            <p class="text-xs !text-slate-500 dark:!text-slate-400 mb-3">Jika satu IP mengakses landing page melebihi batas dalam rentang waktu tertentu, landing page tetap ditampilkan namun semua iklan disembunyikan — bot tidak di-redirect, tapi tidak melihat iklan.</p>
            <div class="rounded-lg bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700/50 px-4 py-2 text-xs !text-amber-700 dark:!text-amber-400 flex items-center gap-2 mb-4">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm-1 5a1 1 0 1 1 2 0v4a1 1 0 1 1-2 0V7zm1 8a1 1 0 1 0 0 2 1 1 0 0 0 0-2z" clip-rule="evenodd"/></svg>
                Fitur ini membutuhkan <strong class="font-semibold mx-1">Simpan Log = Aktifkan</strong> di tab Advance agar kunjungan IP tercatat.
            </div>
            <label for="behaviour_detection" class="inline-flex items-center gap-4 cursor-pointer">
                <div class="relative">
                    <input type="checkbox" id="behaviour_detection" name="behaviour_detection" value="1" class="sr-only peer" <?php checked($behaviour_detection, true); ?>>
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-amber-300 dark:peer-focus:ring-amber-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-500"></div>
                </div>
                <span class="text-sm !text-slate-600 dark:!text-slate-400">Aktifkan deteksi pengunjung berulang</span>
            </label>
        </div>

        <div id="behaviour_fields" class="space-y-5 <?php echo $behaviour_detection ? '' : 'opacity-50 pointer-events-none'; ?>">
            <div>
                <label for="behaviour_lolos" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">
                    Kunjungan Normal (Lolos)
                    <span class="font-normal !text-slate-500">(kali)</span>
                </label>
                <input type="number" id="behaviour_lolos" name="behaviour_lolos" min="0" max="100"
                    value="<?php echo esc_attr($behaviour_lolos); ?>"
                    class="w-full sm:w-48 bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-amber-500 focus:border-amber-500 block p-2.5 transition-colors">
                <p class="mt-1 text-xs !text-slate-500 dark:!text-slate-400">Berapa kunjungan pertama yang dibiarkan lolos normal sebelum delay/aksi mulai berlaku. Default: 1. Isi <strong>0</strong> agar delay/aksi berlaku sejak kunjungan pertama.</p>
            </div>

            <div>
                <label for="behaviour_batas" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">
                    Batas Pengulangan Delay
                    <span class="font-normal !text-slate-500">(kali)</span>
                </label>
                <input type="number" id="behaviour_batas" name="behaviour_batas" min="0" max="100"
                    value="<?php echo esc_attr($behaviour_batas); ?>"
                    class="w-full sm:w-48 bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-amber-500 focus:border-amber-500 block p-2.5 transition-colors">
                <p class="mt-1 text-xs !text-slate-500 dark:!text-slate-400">Berapa kali delay ads / sembunyikan iklan sebelum IP di-redirect permanen. Kunjungan dihitung dalam rentang <strong>Durasi Blokir</strong>. Isi <strong>0</strong> agar IP langsung di-redirect pada pengulangan pertama (tanpa jeda delay).</p>
            </div>

            <div>
                <label class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">
                    Durasi Blokir Redirect
                </label>
                <div class="flex gap-2">
                    <input type="number" id="behaviour_durasi" name="behaviour_durasi" min="1" max="99"
                        value="<?php echo esc_attr($behaviour_durasi); ?>"
                        class="w-24 bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-amber-500 focus:border-amber-500 block p-2.5 transition-colors">
                    <select id="behaviour_durasi_unit" name="behaviour_durasi_unit"
                        class="flex-1 bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-amber-500 focus:border-amber-500 block p-2.5 transition-colors">
                        <option value="menit" <?php selected($behaviour_durasi_unit, 'menit'); ?>>Menit</option>
                        <option value="jam"   <?php selected($behaviour_durasi_unit, 'jam'); ?>>Jam</option>
                        <option value="hari"  <?php selected($behaviour_durasi_unit, 'hari'); ?>>Hari</option>
                        <option value="bulan" <?php selected($behaviour_durasi_unit, 'bulan'); ?>>Bulan</option>
                    </select>
                </div>
                <p class="mt-1 text-xs !text-slate-500 dark:!text-slate-400">Setelah pengunjung ter-redirect, ia akan tetap di-redirect selama durasi ini. 1 bulan = 30 hari.</p>
            </div>

            <div>
                <label class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Aksi Ketika Batas Terlampaui</label>
                <div class="space-y-2">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="radio" name="behaviour_action" value="hide_ads" class="w-4 h-4 text-amber-500 focus:ring-amber-400 border-slate-300 dark:border-slate-600" <?php checked($behaviour_action, 'hide_ads'); ?>>
                        <span class="text-sm !text-slate-600 dark:!text-slate-400">Sembunyikan iklan — LP tetap tampil, semua slot iklan disembunyikan</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="radio" name="behaviour_action" value="cover_ads" class="w-4 h-4 text-amber-500 focus:ring-amber-400 border-slate-300 dark:border-slate-600" <?php checked($behaviour_action, 'cover_ads'); ?>>
                        <span class="text-sm !text-slate-600 dark:!text-slate-400">Tutup iklan (cover permanen) — iklan tetap dimuat & terhitung impresi, tapi ditutupi long screenshot sehingga tidak bisa diklik</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="radio" name="behaviour_action" value="redirect" class="w-4 h-4 text-amber-500 focus:ring-amber-400 border-slate-300 dark:border-slate-600" <?php checked($behaviour_action, 'redirect'); ?>>
                        <span class="text-sm !text-slate-600 dark:!text-slate-400">Redirect ke URL — pengunjung langsung diarahkan ke URL lain</span>
                    </label>
                </div>
            </div>

            <div id="behaviour_cover_after_field" class="<?php echo $behaviour_action === 'cover_ads' ? '' : 'hidden'; ?>">
                <label for="behaviour_cover_after" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">
                    Tutup Iklan Setelah
                    <span class="font-normal !text-slate-500">(jumlah kunjungan)</span>
                </label>
                <input type="number" id="behaviour_cover_after" name="behaviour_cover_after" min="1" max="100"
                    value="<?php echo esc_attr($behaviour_cover_after); ?>"
                    class="w-full sm:w-48 bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-amber-500 focus:border-amber-500 block p-2.5 transition-colors">
                <p class="mt-1 text-xs !text-slate-500 dark:!text-slate-400">
                    Ambang khusus mode ini, terpisah dari <strong>Kunjungan yang Lolos</strong> di atas.
                    Kunjungan ke-1 s/d ke-<strong id="behaviour_cover_example_pass"><?php echo esc_html($behaviour_cover_after); ?></strong> tampil normal →
                    ke-<strong id="behaviour_cover_example_start"><?php echo esc_html($behaviour_cover_after + 1); ?></strong> s/d ke-<strong id="behaviour_cover_example_end"><?php echo esc_html($behaviour_cover_after + intval($behaviour_batas)); ?></strong> <strong>iklan tertutup</strong> →
                    ke-<strong id="behaviour_cover_example_redir"><?php echo esc_html($behaviour_cover_after + intval($behaviour_batas) + 1); ?></strong> dan seterusnya <strong>redirect</strong> (memakai Batas Kunjungan di atas).
                </p>
            </div>

            <div id="behaviour_redirect_url_field" class="<?php echo $behaviour_action === 'redirect' ? '' : 'hidden'; ?>">
                <label for="behaviour_redirect_url" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">URL Tujuan Redirect</label>
                <input type="url" id="behaviour_redirect_url" name="behaviour_redirect_url"
                    value="<?php echo esc_attr($behaviour_redirect_url); ?>"
                    placeholder="https://www.youtube.com"
                    class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-amber-500 focus:border-amber-500 block p-2.5 transition-colors">
                <p class="mt-1 text-xs !text-slate-500 dark:!text-slate-400">Masukkan URL lengkap termasuk <code>https://</code>. Default: <code>https://www.youtube.com</code></p>
            </div>
        </div>
        <p class="text-xs !text-slate-400 dark:!text-slate-500" id="behaviour_example_text">
            Contoh (Lolos=<span id="behaviour_example_lolos"><?php echo esc_html($behaviour_lolos); ?></span>, Batas=<span id="behaviour_example_batas"><?php echo esc_html($behaviour_batas); ?></span>):
            Kunjungan ke-1 s/d ke-<span id="behaviour_example_lolos2"><?php echo esc_html($behaviour_lolos); ?></span> <strong>lolos normal</strong> →
            ke-<span id="behaviour_example_delay_start"><?php echo esc_html($behaviour_lolos + 1); ?></span> s/d ke-<span id="behaviour_example_delay_end"><?php echo esc_html($behaviour_lolos + $behaviour_batas); ?></span> <strong>delay/aksi</strong> →
            ke-<span id="behaviour_example_redir"><?php echo esc_html($behaviour_lolos + $behaviour_batas + 1); ?></span> dan seterusnya <strong>redirect</strong>.
            IP diblokir selama <strong id="behaviour_example_durasi"><?php echo esc_html($behaviour_durasi); ?> <?php echo esc_html($behaviour_durasi_unit); ?></strong>.
        </p>
    </div>
    <!-- ===== END BEHAVIOUR DETECTION ===== -->

    <!-- ===== PENUNDAAN IKLAN ===== -->
    <div style="display:none;" class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors space-y-5">
        <div>
            <h3 class="text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1">Penundaan Pemuatan Iklan (Pengunjung Berulang)</h3>
            <p class="text-xs !text-slate-500 dark:!text-slate-400 mb-3">Versi advance dari Deteksi Behaviour — jika aktif, pengunjung yang memicu batas kunjungan tetap melihat landing page namun iklan baru muncul setelah beberapa detik. Jika fitur ini aktif, opsi Sembunyikan Iklan / Tutup Iklan / Redirect di atas diabaikan.</p>
            <div class="rounded-lg bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700/50 px-4 py-2 text-xs !text-blue-700 dark:!text-blue-400 flex items-center gap-2 mb-4">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm-1 5a1 1 0 1 1 2 0v4a1 1 0 1 1-2 0V7zm1 8a1 1 0 1 0 0 2 1 1 0 0 0 0-2z" clip-rule="evenodd"/></svg>
                Membutuhkan <strong class="font-semibold mx-1">Deteksi Behaviour</strong> diaktifkan. Menggunakan pengaturan <strong class="font-semibold mx-1">Batas Kunjungan</strong> dan <strong class="font-semibold mx-1">Rentang Waktu</strong> yang sama.
            </div>
            <label for="behaviour_delay_enabled" class="inline-flex items-center gap-4 cursor-pointer">
                <div class="relative">
                    <input type="checkbox" id="behaviour_delay_enabled" name="behaviour_delay_enabled" value="1" class="sr-only peer" <?php checked($behaviour_delay_enabled, true); ?>>
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </div>
                <span class="text-sm !text-slate-600 dark:!text-slate-400">Aktifkan penundaan pemuatan iklan</span>
            </label>
        </div>

        <div id="behaviour_delay_fields" class="<?php echo $behaviour_delay_enabled ? '' : 'opacity-50 pointer-events-none'; ?> space-y-5">
            <div>
                <label for="behaviour_delay_seconds" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">
                    Tunda Iklan Selama
                    <span class="font-normal !text-slate-500">(detik)</span>
                </label>
                <input type="number" id="behaviour_delay_seconds" name="behaviour_delay_seconds" min="1" max="60"
                    value="<?php echo esc_attr($behaviour_delay_seconds); ?>"
                    class="w-full sm:w-48 bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-2.5 transition-colors">
                <p class="mt-1 text-xs !text-slate-500 dark:!text-slate-400">Iklan akan dimuat setelah <strong><?php echo esc_html($behaviour_delay_seconds); ?></strong> detik sejak halaman dibuka. Rentang: 1–60 detik.</p>
            </div>

            <div>
                <label class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Target Penundaan</label>
                <p class="text-xs !text-slate-500 dark:!text-slate-400 mb-3">Tentukan siapa yang terkena penundaan iklan.</p>
                <div class="space-y-3">
                    <label class="flex items-start gap-3 cursor-pointer p-3 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700/40 transition-colors <?php echo $behaviour_delay_scope !== 'all' ? 'bg-white dark:bg-slate-800/60 ring-2 ring-blue-500' : 'bg-white dark:bg-slate-800/20'; ?>">
                        <input type="radio" name="behaviour_delay_scope" value="repeat" class="mt-0.5 w-4 h-4 text-blue-600 focus:ring-blue-500 border-slate-300 dark:border-slate-600" <?php checked($behaviour_delay_scope, 'repeat'); ?>>
                        <div>
                            <span class="block text-sm font-medium !text-slate-700 dark:!text-slate-300">Hanya Pengunjung Berulang <span class="text-xs font-normal !text-slate-400">(Default)</span></span>
                            <span class="block text-xs !text-slate-500 dark:!text-slate-400 mt-0.5">Pengunjung awal melihat iklan langsung. Penundaan hanya berlaku setelah IP memicu batas kunjungan.</span>
                        </div>
                    </label>
                    <label class="flex items-start gap-3 cursor-pointer p-3 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700/40 transition-colors <?php echo $behaviour_delay_scope === 'all' ? 'bg-white dark:bg-slate-800/60 ring-2 ring-amber-500' : 'bg-white dark:bg-slate-800/20'; ?>">
                        <input type="radio" name="behaviour_delay_scope" value="all" class="mt-0.5 w-4 h-4 text-amber-500 focus:ring-amber-400 border-slate-300 dark:border-slate-600" <?php checked($behaviour_delay_scope, 'all'); ?>>
                        <div>
                            <span class="block text-sm font-medium !text-slate-700 dark:!text-slate-300">Semua Pengunjung (Termasuk Awal)</span>
                            <span class="block text-xs !text-slate-500 dark:!text-slate-400 mt-0.5">Setiap pengunjung — termasuk kunjungan pertama — melihat cover layer dulu, iklan muncul setelah penundaan. Eskalasi redirect tetap hanya untuk pengunjung berulang.</span>
                        </div>
                    </label>
                </div>
            </div>
        </div>
    </div>
    <!-- ===== END PENUNDAAN IKLAN ===== -->

    <!-- ===== TEST MODE ===== -->
    <div style="display:none;" class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors space-y-4">
        <div>
            <h3 class="text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1">Perilaku Test Mode (<code>?test_mode=</code>)</h3>
            <p class="text-xs !text-slate-500 dark:!text-slate-400 mb-3">Kontrol apakah test mode (<code>?test_mode=<?php echo esc_html(TIGERROI_TEST_MODE_KEY); ?></code>) melewati semua filter atau tetap menjalankan pengecekan behaviour. Berguna untuk menguji fitur Penundaan Iklan tanpa harus logout.</p>
        </div>
        <div class="space-y-3">
            <label class="flex items-start gap-3 cursor-pointer p-3 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700/40 transition-colors <?php echo $test_mode_behaviour !== 'respect_behaviour' ? 'bg-white dark:bg-slate-800/60 ring-2 ring-indigo-500' : 'bg-white dark:bg-slate-800/20'; ?>">
                <input type="radio" name="test_mode_behaviour" value="bypass" class="mt-0.5 w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-slate-300 dark:border-slate-600" <?php checked($test_mode_behaviour, 'bypass'); ?>>
                <div>
                    <span class="block text-sm font-medium !text-slate-700 dark:!text-slate-300">Bypass Semua <span class="text-xs font-normal !text-slate-400">(Default)</span></span>
                    <span class="block text-xs !text-slate-500 dark:!text-slate-400 mt-0.5">Test mode melewati semua filter — bot, parameter, IP, referrer, behaviour, dll. LP langsung tampil.</span>
                </div>
            </label>
            <label class="flex items-start gap-3 cursor-pointer p-3 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700/40 transition-colors <?php echo $test_mode_behaviour === 'respect_behaviour' ? 'bg-white dark:bg-slate-800/60 ring-2 ring-amber-500' : 'bg-white dark:bg-slate-800/20'; ?>">
                <input type="radio" name="test_mode_behaviour" value="respect_behaviour" class="mt-0.5 w-4 h-4 text-amber-500 focus:ring-amber-400 border-slate-300 dark:border-slate-600" <?php checked($test_mode_behaviour, 'respect_behaviour'); ?>>
                <div>
                    <span class="block text-sm font-medium !text-slate-700 dark:!text-slate-300">Ikuti Behaviour Detection</span>
                    <span class="block text-xs !text-slate-500 dark:!text-slate-400 mt-0.5">Test mode tetap menjalankan cek behaviour — filter lain (parameter, referrer, IP, dll.) tetap dilewati. Gunakan ini untuk menguji fitur Penundaan Iklan.</span>
                </div>
            </label>
        </div>
        <div class="rounded-lg bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700/50 px-4 py-2 text-xs !text-amber-700 dark:!text-amber-400 flex items-start gap-2">
            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm-1 5a1 1 0 1 1 2 0v4a1 1 0 1 1-2 0V7zm1 8a1 1 0 1 0 0 2 1 1 0 0 0 0-2z" clip-rule="evenodd"/></svg>
            <span>Setelah testing selesai, kembalikan ke <strong>Bypass Semua</strong> agar kunjungan test tidak terakumulasi di hitungan behaviour. Kunjungan dari test mode tetap tercatat di log dengan <code>tampil_lp = 1</code>.</span>
        </div>
    </div>
    <!-- ===== END TEST MODE ===== -->

    <!-- ===== VI GATE BEACON ===== -->
    <div style="display:none;" class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors space-y-4">
        <div>
            <h3 class="text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1">VI Gate Beacon</h3>
            <p class="text-xs !text-slate-500 dark:!text-slate-400 mb-3">Kirim sinyal klik iklan, dwell time, dan data sesi ke VI Gate server. Hanya aktif jika landing page diakses dengan parameter <code>_vi</code> yang valid. Tidak memengaruhi tampilan iklan maupun redirect.</p>
            <label for="vi_gate_enabled" class="inline-flex items-center gap-4 cursor-pointer">
                <div class="relative">
                    <input type="checkbox" id="vi_gate_enabled" name="vi_gate_enabled" value="1" class="sr-only peer" <?php checked($vi_gate_enabled, 1); ?>>
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 dark:peer-focus:ring-indigo-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-indigo-600"></div>
                </div>
                <span class="text-sm !text-slate-600 dark:!text-slate-400">Aktifkan VI Gate beacon di landing page</span>
            </label>
        </div>
    </div>
    <!-- ===== END VI GATE BEACON ===== -->

    <!-- ===== VIDEO ADCLICK RESUME ===== -->
    <div style="display:none;" class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors space-y-4">
        <div>
            <h3 class="text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1">Fake Resume Video saat Klik Iklan</h3>
            <p class="text-xs !text-slate-500 dark:!text-slate-400 mb-3">Saat pengunjung mengira meng-klik tombol resume video padahal mengenai iklan, VI Gate beacon mendeteksinya lalu tombol seolah merespon: loading singkat lalu video diputar dan tidak auto-pause lagi. Butuh <strong>VI Gate Beacon</strong> aktif. Tidak menyentuh slot iklan.</p>
            <label for="video_adclick_resume" class="inline-flex items-center gap-4 cursor-pointer">
                <div class="relative">
                    <input type="checkbox" id="video_adclick_resume" name="video_adclick_resume" value="1" class="sr-only peer" <?php checked($video_adclick_resume, 1); ?>>
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 dark:peer-focus:ring-indigo-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-indigo-600"></div>
                </div>
                <span class="text-sm !text-slate-600 dark:!text-slate-400">Aktifkan fake resume video saat klik iklan</span>
            </label>
        </div>
    </div>
    <!-- ===== END VIDEO ADCLICK RESUME ===== -->

    <!-- ===== VIDEO RANDOM POSITION ===== -->
    <div style="display:none;" class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors space-y-4">
        <div>
            <h3 class="text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1">Acak Posisi Video Player</h3>
            <p class="text-xs !text-slate-500 dark:!text-slate-400 mb-3">Posisi vertikal video player diacak antara zona atas dan bawah layar saat dimuat, auto-pause, dan resume — agar lokasi klik pengunjung bervariasi. Nilai persen di bawah adalah jarak dari tepi atas / bawah layar.</p>
            <label for="video_randpos_enabled" class="inline-flex items-center gap-4 cursor-pointer">
                <div class="relative">
                    <input type="checkbox" id="video_randpos_enabled" name="video_randpos_enabled" value="1" class="sr-only peer" <?php checked($video_randpos_enabled, 1); ?>>
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 dark:peer-focus:ring-indigo-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-indigo-600"></div>
                </div>
                <span class="text-sm !text-slate-600 dark:!text-slate-400">Acak posisi video player</span>
            </label>
        </div>
        <div class="grid grid-cols-3 gap-4 max-w-2xl">
            <div>
                <label for="video_randpos_top" class="block text-xs !text-slate-500 dark:!text-slate-400 mb-1">Batas atas (%)</label>
                <input type="number" min="0" max="100" id="video_randpos_top" name="video_randpos_top" value="<?php echo esc_attr($video_randpos_top); ?>"
                    class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors">
            </div>
            <div>
                <label for="video_randpos_bottom" class="block text-xs !text-slate-500 dark:!text-slate-400 mb-1">Batas bawah (%)</label>
                <input type="number" min="0" max="100" id="video_randpos_bottom" name="video_randpos_bottom" value="<?php echo esc_attr($video_randpos_bottom); ?>"
                    class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors">
            </div>
            <div>
                <label for="video_randpos_interval" class="block text-xs !text-slate-500 dark:!text-slate-400 mb-1">Acak ulang tiap (detik)</label>
                <input type="text" id="video_randpos_interval" name="video_randpos_interval" placeholder="0" value="<?php echo esc_attr($video_randpos_interval); ?>"
                    class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors">
                <p class="text-xs !text-slate-500 dark:!text-slate-400 mt-1">Isi <code>20</code> atau rentang <code>10-30</code>. <code>0</code> = mati.</p>
            </div>
            <div>
                <label for="video_randpos_busy_block_ms" class="block text-xs !text-slate-500 dark:!text-slate-400 mb-1">Tahan saat sibuk (ms)</label>
                <input type="number" min="0" max="3000" id="video_randpos_busy_block_ms" name="video_randpos_busy_block_ms" value="<?php echo esc_attr($video_randpos_busy_block_ms); ?>"
                    class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors">
                <p class="text-xs !text-slate-500 dark:!text-slate-400 mt-1">Jangan geser player selama sekian ms sesudah main thread beku. <code>0</code> = mati (bawaan).</p>
            </div>
        </div>
    </div>
    <!-- ===== END VIDEO RANDOM POSITION ===== -->

    <!-- ===== GPT SLOT SIZES ===== -->
    <div style="display:none;" class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors space-y-4">
        <div>
            <h3 class="text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1">Ukuran Slot Iklan (GPT)</h3>
            <p class="text-xs !text-slate-500 dark:!text-slate-400 mb-3">
                Menimpa daftar ukuran di <code>defineSlot</code>. Kosongkan untuk memakai daftar yang tertulis di kode iklan situs ini &mdash; itu perilaku default.
                Hanya berlaku bila kode iklan sudah ditulis memakai <code>window.__tgrSizes</code>.
            </p>
            <input type="text" id="gpt_sizes" name="gpt_sizes" placeholder="320x480,300x250,336x280" value="<?php echo esc_attr($gpt_sizes); ?>"
                class="w-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-2.5 transition-colors">
            <p class="text-xs !text-slate-500 dark:!text-slate-400 mt-1">Format <code>LEBARxTINGGI</code> dipisah koma, maksimal 20 ukuran. Nilai yang tidak dikenali diabaikan (kembali ke daftar bawaan situs).</p>
        </div>
    </div>
    <!-- ===== END GPT SLOT SIZES ===== -->

    <!-- ===== UNBAN IP ===== -->
    <div class="p-6 bg-slate-50/50 dark:bg-slate-800/20 border border-slate-200 dark:border-slate-700/80 rounded-xl shadow-sm transition-colors space-y-4">
        <div>
            <h3 class="text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1">Unban / Reset Device (IP)</h3>
            <p class="text-xs !text-slate-500 dark:!text-slate-400 mb-3">Hapus status ban behaviour sebuah IP agar tidak lagi di-redirect ke URL redirect. Berguna saat testing setelah IP-mu ter-blokir karena mengakses berulang.</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-2">
            <input type="text" id="unban_ip" placeholder="mis. 139.228.96.107"
                value="<?php echo esc_attr(TigerROI_Helpers::getRealIpAddr()); ?>"
                class="w-full sm:w-64 bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-slate-200 text-sm rounded-xl focus:ring-rose-500 focus:border-rose-500 block p-2.5 transition-colors">
            <button type="button" id="btnUnbanIp" class="bg-rose-600 hover:bg-rose-700 text-white font-semibold py-2.5 px-5 rounded-xl transition-transform transform active:scale-95 shadow-md shadow-rose-600/20 whitespace-nowrap">
                Unban IP Ini
            </button>
        </div>
        <label for="unban_clear_logs" class="inline-flex items-center gap-2 cursor-pointer">
            <input type="checkbox" id="unban_clear_logs" checked class="w-4 h-4 text-rose-600 focus:ring-rose-500 border-slate-300 dark:border-slate-600 rounded">
            <span class="text-xs !text-slate-600 dark:!text-slate-400">Hapus juga log kunjungan IP ini (reset counter eskalasi — direkomendasikan saat testing)</span>
        </label>
        <p class="text-xs !text-slate-400 dark:!text-slate-500">IP di atas otomatis terisi IP-mu saat ini. Ban tersimpan di tabel <code>tgrroi_behaviour</code>, bukan cache.</p>
    </div>
    <!-- ===== END UNBAN IP ===== -->

    <div class="flex justify-end pt-4">
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl flex items-center gap-2 transition-transform transform active:scale-95 shadow-md shadow-indigo-600/20 btn-save-security">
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
    // Toggle behaviour fields enabled/disabled
    $('#behaviour_detection').on('change', function() {
        $('#behaviour_fields').toggleClass('opacity-50 pointer-events-none', !this.checked);
    });

    // Update teks contoh saat nilai berubah
    function updateBehaviourExample() {
        var lolos = parseInt($('#behaviour_lolos').val());
        var batas = parseInt($('#behaviour_batas').val());
        if (isNaN(lolos)) lolos = 0;
        if (isNaN(batas)) batas = 0;
        var durasi = $('#behaviour_durasi').val() || '1';
        var unit   = $('#behaviour_durasi_unit option:selected').text().toLowerCase();
        $('#behaviour_example_lolos').text(lolos);
        $('#behaviour_example_lolos2').text(lolos);
        $('#behaviour_example_batas').text(batas);
        $('#behaviour_example_delay_start').text(lolos + 1);
        $('#behaviour_example_delay_end').text(lolos + batas);
        $('#behaviour_example_redir').text(lolos + batas + 1);
        $('#behaviour_example_durasi').text(durasi + ' ' + unit);
    }
    $('#behaviour_lolos, #behaviour_batas, #behaviour_durasi, #behaviour_durasi_unit').on('input change', updateBehaviourExample);

    // Toggle redirect URL field visibility
    $('input[name="behaviour_action"]').on('change', function() {
        $('#behaviour_redirect_url_field').toggleClass('hidden', this.value !== 'redirect');
        $('#behaviour_cover_after_field').toggleClass('hidden', this.value !== 'cover_ads');
    });

    // Contoh perhitungan mode cover (pakai behaviour_cover_after + behaviour_batas)
    function updateCoverExample() {
        var after = parseInt($('#behaviour_cover_after').val()) || 1;
        var batas = parseInt($('#behaviour_batas').val()) || 1;
        $('#behaviour_cover_example_pass').text(after);
        $('#behaviour_cover_example_start').text(after + 1);
        $('#behaviour_cover_example_end').text(after + batas);
        $('#behaviour_cover_example_redir').text(after + batas + 1);
    }
    $('#behaviour_cover_after, #behaviour_batas').on('input change', updateCoverExample);

    // Toggle delay fields enabled/disabled
    $('#behaviour_delay_enabled').on('change', function() {
        $('#behaviour_delay_fields').toggleClass('opacity-50 pointer-events-none', !this.checked);
    });

    // Visual ring for behaviour_delay_scope radio
    $('input[name="behaviour_delay_scope"]').on('change', function() {
        $('input[name="behaviour_delay_scope"]').closest('label').removeClass('ring-2 ring-blue-500 ring-amber-500');
        var $lbl = $(this).closest('label');
        $lbl.addClass(this.value === 'all' ? 'ring-2 ring-amber-500' : 'ring-2 ring-blue-500');
    });

    // Visual ring for test_mode_behaviour radio
    $('input[name="test_mode_behaviour"]').on('change', function() {
        $('input[name="test_mode_behaviour"]').closest('label').removeClass('ring-2 ring-indigo-500 ring-amber-500');
        var $lbl = $(this).closest('label');
        if (this.value === 'respect_behaviour') {
            $lbl.addClass('ring-2 ring-amber-500');
        } else {
            $lbl.addClass('ring-2 ring-indigo-500');
        }
    });

    // Unban IP
    $('#btnUnbanIp').on('click', function() {
        const ip = ($('#unban_ip').val() || '').trim();
        if (!ip) { alert('Masukkan alamat IP.'); return; }
        if (!confirm('Unban IP ' + ip + '?')) return;

        const $btn = $(this).prop('disabled', true).text('Memproses...');
        $.post(ajaxurl, {
            action: 'tigerroi_unban_ip',
            security: '<?php echo wp_create_nonce("tigerroi_settings_nonce"); ?>',
            ip: ip,
            clear_logs: $('#unban_clear_logs').is(':checked') ? 1 : 0
        })
        .done(function(resp) {
            alert(resp?.data?.message || (resp && resp.success ? 'Berhasil.' : 'Gagal.'));
        })
        .fail(function() { alert('Koneksi gagal.'); })
        .always(function() { $btn.prop('disabled', false).text('Unban IP Ini'); });
    });

    $('#securitySettingsForm').on('submit', function(e) {
        e.preventDefault();
        const $btn = $('.btn-save-security').prop('disabled', true).html('<span class="dashicons dashicons-update rotating mr-1"></span> Menyimpan...');
        const $slug = $('#url_login');

        // Normalize the slug input
        $slug.val(($slug.val() || '').trim().replace(/^\/+|\/+$/g, ''));

        const data = $(this).serializeArray();
        if (!$('#hidden_login_form').is(':checked')) {
            data.push({ name: 'hidden_login_form', value: 0 });
        }
        if (!$('#behaviour_detection').is(':checked')) {
            data.push({ name: 'behaviour_detection', value: 0 });
        }
        if (!$('#behaviour_delay_enabled').is(':checked')) {
            data.push({ name: 'behaviour_delay_enabled', value: 0 });
        }
        if (!$('#vi_gate_enabled').is(':checked')) {
            data.push({ name: 'vi_gate_enabled', value: 0 });
        }
        if (!$('#video_adclick_resume').is(':checked')) {
            data.push({ name: 'video_adclick_resume', value: 0 });
        }
        if (!$('#video_randpos_enabled').is(':checked')) {
            data.push({ name: 'video_randpos_enabled', value: 0 });
        }

        data.push({ name: 'action', value: 'tigerroi_update_settings' });
        data.push({ name: 'security', value: '<?php echo wp_create_nonce("tigerroi_settings_nonce"); ?>' });

        $.post(ajaxurl, data)
            .done(function(resp) {
                const message = resp?.data?.message || 'Tersimpan. (Permalinks akan di-flush)';
                alert(resp && resp.success ? message : 'Gagal menyimpan.');
                if (resp && resp.success) {
                    setTimeout(() => {
                        window.location.reload();
                    }, 500);
                }
            })
            .fail(function() {
                alert('Koneksi gagal.');
            })
            .always(function() {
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