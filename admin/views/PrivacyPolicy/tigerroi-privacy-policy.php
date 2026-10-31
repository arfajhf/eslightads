<?php
// =========================================================================
// FILE: tigerroi/admin/views/PrivacyPolicy/tigerroi-privacy-policy.php
// FUNGSI: Menampilkan halaman Privacy Policy Generator.
// =========================================================================

// Memuat logika, aset, dan persiapan variabel
include "add_action_privacy_policy.php";
$plugin = TigerROI_Helpers::get_settings();
$plugin_name  = $plugin['plugin_name'] ?? 'eslightads.id';
?>
<div class="wrap bg-slate-50 text-slate-900 min-h-screen dark:bg-[#020617] dark:text-slate-200 transition-colors duration-300" id="ntb-lp-builder" style="margin: 0px 0px 0px -20px; padding-bottom: 2rem;">
    <?php include TIGERROI_PLUGIN_DIR . "admin/views/Layout/navbar.php"; ?>

    <!-- Main Content Panel -->
    <div class="bg-white text-slate-800 border-2 border-slate-200/60 rounded-2xl p-6 lg:p-8 mt-4 mx-5 lg:mx-auto max-w-[1400px] w-full shadow-sm dark:bg-[#0f172a] dark:text-slate-200 dark:border-slate-800/80 transition-colors duration-300">
        <!-- START: Hero Header -->
        <div class="flex items-center gap-5 mb-8 pb-6 border-b border-slate-100 dark:border-slate-800/80">
            <div class="flex-shrink-0 w-16 h-16 rounded-2xl shadow-lg flex items-center justify-center ring-4 ring-emerald-50 dark:ring-emerald-900/30" style="background: linear-gradient(135deg, #10b981, #047857);">
                <svg class="w-8 h-8 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M9 7V2.221a2 2 0 0 0-.5.365L4.586 6.5a2 2 0 0 0-.365.5H9Zm2 0V2h7a2 2 0 0 1 2 2v5.703l-4.311-1.58a2 2 0 0 0-1.377 0l-5 1.832A2 2 0 0 0 8 11.861c.03 2.134.582 4.228 1.607 6.106.848 1.555 2 2.924 3.382 4.033H6a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Z" clip-rule="evenodd"/><path fill-rule="evenodd" d="M15.345 9.061a1 1 0 0 0-.689 0l-5 1.833a1 1 0 0 0-.656.953c.028 1.97.538 3.905 1.485 5.641a12.425 12.425 0 0 0 3.956 4.34 1 1 0 0 0 1.12 0 12.426 12.426 0 0 0 3.954-4.34A12.14 12.14 0 0 0 21 11.848a1 1 0 0 0-.656-.954l-5-1.833ZM15 19.765a10.401 10.401 0 0 0 2.76-3.235 10.15 10.15 0 0 0 1.206-4.011L15 11.065v8.7Z" clip-rule="evenodd"/></svg>
            </div>
            <div>
                <h1 class="text-3xl lg:text-4xl font-extrabold text-emerald-500 dark:text-emerald-400 tracking-tight mb-1" style="text-shadow: 0 0 10px rgba(16,185,129,0.6), 0 0 20px rgba(16,185,129,0.4), 0 0 30px rgba(16,185,129,0.2);">Privacy Policy Generator</h1>
                <p class="text-slate-500 dark:text-slate-400 text-base">Buat dokumen legal standar untuk situs web Anda secara otomatis.</p>
            </div>
        </div>
        <!-- END: Hero Header -->

        <div class="bg-slate-50 border border-slate-200 dark:bg-slate-800/40 dark:border-slate-700/50 rounded-2xl shadow-sm overflow-hidden mt-6 p-6 lg:p-8">
            <?php
            $disclaimer_page = get_page_by_title('Disclaimer', OBJECT, 'page');
            $disclaimer_page_exists = $disclaimer_page && $disclaimer_page->post_status === 'publish';

            $privacy_page = get_page_by_title('Privacy Policy', OBJECT, 'page');
            $privacy_page_exists = $privacy_page && $privacy_page->post_status === 'publish';

            $terms_page = get_page_by_title('Terms & Conditions', OBJECT, 'page');
            $terms_page_exists = $terms_page && $terms_page->post_status === 'publish';
            if ($disclaimer_page_exists and $privacy_page_exists and $terms_page_exists):
            ?>
                <div class="flex flex-col lg:flex-row items-center justify-between gap-6">
                    <div class="flex flex-col sm:flex-row items-center gap-4 text-center sm:text-left">
                        <div class="bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-400 w-16 h-16 rounded-full flex items-center justify-center flex-shrink-0 shadow-sm border border-emerald-200 dark:border-emerald-800/50">
                            <svg class="w-8 h-8" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20"><path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-1">Halaman Legal Tersedia</h3>
                            <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">Dokumen Disclaimer, Privacy Policy, dan T&C situs Anda saat ini aktif.</p>
                        </div>
                    </div>
                    <div class="flex-shrink-0 flex flex-wrap justify-center sm:justify-end gap-3 w-full lg:w-auto">
                        <a href="<?= esc_url(get_edit_post_link($disclaimer_page->ID)); ?>" class="bg-white text-slate-700 hover:bg-slate-100 border border-slate-300 dark:bg-slate-700 dark:text-slate-200 dark:hover:bg-slate-600 dark:border-slate-600 font-semibold py-2.5 px-4 rounded-xl inline-flex items-center gap-2 transition-colors text-sm shadow-sm focus:ring-4 focus:ring-slate-200 dark:focus:ring-slate-800">
                            <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20h9M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5Z"/></svg> Disclaimer
                        </a>
                        <a href="<?= esc_url(get_edit_post_link($privacy_page->ID)); ?>" class="bg-white text-slate-700 hover:bg-slate-100 border border-slate-300 dark:bg-slate-700 dark:text-slate-200 dark:hover:bg-slate-600 dark:border-slate-600 font-semibold py-2.5 px-4 rounded-xl inline-flex items-center gap-2 transition-colors text-sm shadow-sm focus:ring-4 focus:ring-slate-200 dark:focus:ring-slate-800">
                            <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20h9M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5Z"/></svg> Privacy
                        </a>
                        <a href="<?= esc_url(get_edit_post_link($terms_page->ID)); ?>" class="bg-white text-slate-700 hover:bg-slate-100 border border-slate-300 dark:bg-slate-700 dark:text-slate-200 dark:hover:bg-slate-600 dark:border-slate-600 font-semibold py-2.5 px-4 rounded-xl inline-flex items-center gap-2 transition-colors text-sm shadow-sm focus:ring-4 focus:ring-slate-200 dark:focus:ring-slate-800">
                            <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20h9M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5Z"/></svg> Terms
                        </a>
                        <a href="#" class="bg-rose-100 text-rose-700 hover:bg-rose-200 border border-rose-200 dark:bg-rose-500/20 dark:text-rose-400 dark:hover:bg-rose-500/30 dark:border-rose-800/50 font-semibold py-2.5 px-4 rounded-xl inline-flex items-center gap-2 transition-colors text-sm shadow-sm ml-auto sm:ml-0 focus:ring-4 focus:ring-rose-200 dark:focus:ring-rose-900" id="reset-privacy-btn">
                            <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/></svg> Hapus & Reset
                        </a>
                    </div>
                </div>

            <?php else : ?>

                <div class="text-center py-6">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-slate-200 dark:bg-slate-700 mb-6 border-4 border-white dark:border-slate-800 shadow-sm">
                        <svg class="w-10 h-10 text-slate-400 dark:text-slate-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v3m-3-6V7a3 3 0 1 1 6 0v4m-8 0h10a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-7a1 1 0 0 1 1-1Z"/></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">Halaman Legal Belum Dibuat</h3>
                    <p class="text-base text-slate-500 dark:text-slate-400 max-w-lg mx-auto mb-8 font-medium">Masukkan Kunci API AI Anda, lalu klik tombol di bawah untuk meminta AI menghasilkan draf otomatis halaman Privacy Policy, Disclaimer, dan Terms &amp; Conditions secara instan.</p>

                    <!-- Kunci API: milik user, dipakai hanya saat request generate.
                         Tidak disimpan di database maupun browser. -->
                    <div class="max-w-lg mx-auto mb-8 text-left">
                        <label for="page-gen-api-key" class="block text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">Kunci API AI</label>
                        <div class="relative">
                            <input type="password" id="page-gen-api-key" name="page_gen_api_key" autocomplete="off" spellcheck="false"
                                placeholder="Tempel Kunci API Anda di sini"
                                class="w-full bg-white border border-slate-300 text-slate-800 rounded-xl pl-4 pr-12 py-3 font-mono text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all dark:bg-slate-800 dark:border-slate-600 dark:text-slate-200 shadow-sm">
                            <button type="button" id="page-gen-api-key-toggle" title="Tampilkan / sembunyikan kunci"
                                class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors">
                                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-width="2" d="M21 12c0 1.2-4.03 6-9 6s-9-4.8-9-6 4.03-6 9-6 9 4.8 9 6Z"/><path stroke="currentColor" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                            </button>
                        </div>
                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                            Mendukung Gemini, OpenAI, Claude, dan Groq — provider dideteksi otomatis dari format kunci.
                            Kunci hanya dipakai untuk proses generate ini dan <span class="font-semibold">tidak disimpan</span> di mana pun.
                        </p>
                    </div>

                    <button type="button" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3.5 px-8 rounded-xl inline-flex items-center gap-2 transition-all shadow-md focus:ring-4 focus:ring-indigo-300 dark:focus:ring-indigo-800 text-base" id="generate-privacy-btn">
                        <svg class="w-5 h-5 fill-current" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" clip-rule="evenodd" /></svg> Generate Semua Halaman
                    </button>
                </div>

            <?php endif; ?>
        </div>

        <div id="page-gen-logs" class="mt-8 text-sm font-mono text-slate-600 dark:text-slate-400 bg-slate-50 dark:bg-[#0f172a] rounded-xl p-4 border border-slate-200 dark:border-slate-700/80 shadow-inner min-h-[100px] empty:hidden"></div>

    </div>
</div>

<?php
    // Memuat footer
    include TIGERROI_PLUGIN_DIR . "admin/views/Layout/footer.php";
?>