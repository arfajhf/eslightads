<?php
// =========================================================================
// FILE: tigerroi/admin/views/AutoPost/tigerroi-auto-post.php
// FUNGSI: Menampilkan halaman Auto Post global. (REDESIGNED WITH TAILWIND CSS)
// =========================================================================

// Memuat logika, aset, dan persiapan variabel
include "add_action_autopost.php";
$plugin = TigerROI_Helpers::get_settings();
$plugin_name  = $plugin['plugin_name'] ?? 'eslightads.id';

?>
<style>
h3 {
    margin: 0;
}
</style>
<div class="wrap bg-slate-50 text-slate-900 min-h-screen dark:bg-[#020617] dark:text-slate-200 transition-colors duration-300" id="ntb-lp-builder" style="margin: 0px 0px 0px -20px; padding-bottom: 2rem;">
    <?php include TIGERROI_PLUGIN_DIR . "admin/views/Layout/navbar.php"; ?>

    <!-- Main Content Panel -->
    <div class="bg-white text-slate-800 border-2 border-slate-200/60 rounded-2xl p-6 lg:p-8 mt-4 mx-5 lg:mx-auto max-w-[1400px] w-full shadow-sm dark:bg-[#0f172a] dark:text-slate-200 dark:border-slate-800/80 transition-colors duration-300">
        <!-- START: Hero Header -->
        <div class="flex items-center gap-5 mb-8 pb-2">
            <div class="flex-shrink-0 w-16 h-16 rounded-2xl shadow-lg flex items-center justify-center ring-4 ring-indigo-50 dark:ring-indigo-900/30" style="background: linear-gradient(135deg, #6366f1, #a855f7);">
                <svg class="w-8 h-8 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M11.403 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-6.403a3.01 3.01 0 0 1-1.743-1.612l-3.025 3.025A3 3 0 1 1 9.99 9.768l3.025-3.025A3.01 3.01 0 0 1 11.403 5Z" clip-rule="evenodd"/>
                    <path fill-rule="evenodd" d="M13.232 4a1 1 0 0 1 1-1H20a1 1 0 0 1 1 1v5.768a1 1 0 1 1-2 0V6.414l-6.182 6.182a1 1 0 0 1-1.414-1.414L17.586 5h-3.354a1 1 0 0 1-1-1Z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div>
                <h1 class="text-3xl lg:text-4xl font-extrabold text-indigo-500 dark:text-indigo-400 tracking-tight mb-1" style="text-shadow: 0 0 10px rgba(99,102,241,0.6), 0 0 20px rgba(99,102,241,0.4), 0 0 30px rgba(99,102,241,0.2);">Auto Post</h1>
                <p class="text-slate-500 dark:text-slate-400 text-base">Atur pembuatan dan penjadwalan konten otomatis Anda dengan AI secara mudah.</p>
            </div>
        </div>
        <!-- END: Hero Header -->
        <form action="" method="post" id="autoPostForm">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7">
                    <div class="bg-white text-slate-800 border border-slate-200 rounded-2xl shadow-sm dark:bg-[#1e293b] dark:text-slate-200 dark:border-slate-700/80 transition-colors duration-300">
                        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700/50">
                            <h2 class="text-lg font-semibold flex items-center gap-2 !text-slate-900 dark:!text-white"><svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> Form Auto Post</h2>
                        </div>
                        <div class="p-6 space-y-6">
                            <div>
                                <label class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Kunci API</label>
                                <div class="flex items-center gap-4 mb-3">
                                    <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Rotasi</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="api_mode" value="acak" class="sr-only peer">
                                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 dark:peer-focus:ring-indigo-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-indigo-600"></div>
                                    </label>
                                    <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Acak</span>
                                </div>
                                <div id="api-keys-container" class="space-y-2">
                                    <div class="flex gap-2">
                                        <input type="text" class="flex-grow w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all dark:bg-slate-800 dark:border-slate-600 dark:text-slate-200 dark:focus:ring-indigo-500 dark:focus:border-indigo-500 shadow-sm" name="kunci_api[]" placeholder="Masukkan Kunci API Anda" autofocus>
                                        <button class="bg-indigo-100 hover:bg-indigo-200 text-indigo-700 dark:bg-indigo-600/20 dark:hover:bg-indigo-600/40 dark:text-indigo-400 font-bold py-2 px-3 rounded-xl flex items-center justify-center transition-colors shadow-sm" type="button" title="Test API Key" id="validateApiKey">
                                            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.651 7.65a7.131 7.131 0 0 0-12.68 3.15M18.001 4v4h-4m-7.652 8.35a7.13 7.13 0 0 0 12.68-3.15M6 20v-4h4"/></svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="mt-4 flex flex-wrap gap-4 text-sm font-medium">
                                    <a href="#" id="add-api-key-link" class="text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300 transition-colors flex items-center gap-1.5 bg-indigo-50/50 dark:bg-indigo-500/10 px-3 py-1.5 rounded-lg border border-indigo-100 dark:border-indigo-500/20"><svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 7.757v8.486M7.757 12h8.486M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg> Tambah Kunci API</a>
                                    <a href="https://aistudio.google.com/app/apikey" target="_blank" class="text-emerald-600 hover:text-emerald-500 dark:text-emerald-400 dark:hover:text-emerald-300 transition-colors flex items-center gap-1.5 bg-emerald-50/50 dark:bg-emerald-500/10 px-3 py-1.5 rounded-lg border border-emerald-100 dark:border-emerald-500/20"><svg class="w-4 h-4 fill-current" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" clip-rule="evenodd" /></svg> Dapatkan Kunci Gemini</a>
                                    <a href="https://platform.openai.com/api-keys" target="_blank" class="text-fuchsia-600 hover:text-fuchsia-500 dark:text-fuchsia-400 dark:hover:text-fuchsia-300 transition-colors flex items-center gap-1.5 bg-fuchsia-50/50 dark:bg-fuchsia-500/10 px-3 py-1.5 rounded-lg border border-fuchsia-100 dark:border-fuchsia-500/20"><svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 1l2.5 6L18 9l-6.5 2L9 17l-2.5-6L0 9l6.5-2L9 1Z" /><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 15l1.5 3L24 19l-3.5 1L19 23l-1.5-3L14 19l3.5-1L19 15Z" /></svg> Dapatkan Kunci OpenAI</a>
                                </div>
                            </div>

                            <hr class="border-slate-200 dark:border-slate-700/50">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="bahasa" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1">Bahasa <span class="text-red-500">*</span></label>
                                    <select id="bahasa" name="bahasa" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all dark:bg-slate-800 dark:border-slate-600 dark:text-slate-200 dark:focus:ring-indigo-500 dark:focus:border-indigo-500 shadow-sm">
                                        <option selected>English</option>
                                        <option>Bahasa Indonesia</option>
                                        <option>Deutsch (German)</option>
                                        <option>Italiano (Italian)</option>
                                        <option>Nederlands (Dutch)</option>
                                        <option>Norsk (Norwegian)</option>
                                        <option>Svenska (Swedish)</option>
                                        <option>Español (Spanish)</option>
                                        <option>Français (French)</option>
                                        <option>Bahasa Melayu (Malay)</option>
                                        <option>Bahasa Melayu (Malay)[alt]</option>
                                        <option>Português (Portuguese)</option>
                                        <option>Русский (Russian)</option>
                                        <option>日本語 (Japanese)</option>
                                        <option>한국어 (Korean)</option>
                                        <option>简体中文 (Simplified Chinese)</option>
                                        <option>繁體中文 (Traditional Chinese)</option>
                                        <option>العربية (Arabic)</option>
                                        <option>हिन्दी (Hindi)</option>
                                        <option>বাংলা (Bengali)</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="gaya_bahasa" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1">Gaya Bahasa <span class="text-red-500">*</span></label>
                                    <select id="gaya_bahasa" name="gaya_bahasa" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all dark:bg-slate-800 dark:border-slate-600 dark:text-slate-200 dark:focus:ring-indigo-500 dark:focus:border-indigo-500 shadow-sm">
                                        <option selected>Bahasa Santai Resmi</option>
                                        <option>Bahasa Santai tapi Bahasa Baku</option>
                                        <option>Formal dan Ramah</option>
                                        <option>Kreatif dan Humoris</option>
                                        <option>Cerita dengan Fakta Ilmiah</option>
                                        <option>Bahasa Santai Formal</option>
                                        <option>Persuasif Kreatif</option>
                                        <option>Instruksional Ramah</option>
                                        <option>Sederhana tapi Menyentuh</option>
                                        <option>Santai tapi Instruktif</option>
                                        <option>Resmi tapi Lucu</option>
                                        <option>Informal tapi Serius</option>
                                        <option>Penelitian</option>
                                        <option>Interaktif yang Menghibur</option>
                                        <option>Kultwit yang Kreatif</option>
                                        <option>Bercerita Asyik dan Menyenangkan</option>
                                        <option>Bahasa Santai, Gaul Anak Jaksel</option>
                                        <option>Slang Anak Bandung</option>
                                        <option>Bahasa Gaul Anak Medan</option>
                                        <option>Gaya Kekinian Anak Jogja</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="kedalaman_artikel" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1">Kedalaman Artikel <span class="text-red-500">*</span></label>
                                    <select id="kedalaman_artikel" name="kedalaman_artikel" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all dark:bg-slate-800 dark:border-slate-600 dark:text-slate-200 dark:focus:ring-indigo-500 dark:focus:border-indigo-500 shadow-sm">
                                        <option>Standard Expedition (L2)(Auto)</option>
                                        <option>Essential Snapshot (L1)</option>
                                        <option>Standard Expedition (T3)</option>
                                        <option>Standard Expedition (T4)</option>
                                        <option>Standard Expedition (T5)</option>
                                        <option>In-Depth Journey (L3)</option>
                                        <option selected>Oasis of Knowledge (L4)</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="status_artikel" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1">Status Artikel</label>
                                    <select id="status_artikel" name="status_artikel" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all dark:bg-slate-800 dark:border-slate-600 dark:text-slate-200 dark:focus:ring-indigo-500 dark:focus:border-indigo-500 shadow-sm">
                                        <option value="publish">Publish</option>
                                        <option value="draft">Draft</option>
                                        <option value="penjadwalan">Penjadwalan</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="penjadwalan" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1">Penjadwalan</label>
                                    <select id="penjadwalan" name="penjadwalan" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all dark:bg-slate-800 dark:border-slate-600 dark:text-slate-200 dark:focus:ring-indigo-500 dark:focus:border-indigo-500 shadow-sm disabled:opacity-50 disabled:bg-slate-100 disabled:cursor-not-allowed dark:disabled:bg-slate-900" disabled>
                                        <option value="5_minutes">5 Menit</option>
                                        <option value="10_minutes">10 Menit</option>
                                        <option value="15_minutes">15 Menit</option>
                                        <option value="30_minutes">30 Menit</option>
                                        <option value="45_minutes">45 Menit</option>
                                        <option value="1_hours">1 Jam</option>
                                        <option value="2_hours">2 Jam</option>
                                        <option value="3_hours">3 Jam</option>
                                        <option value="4_hours">4 Jam</option>
                                        <option value="5_hours">5 Jam</option>
                                        <option value="6_hours">6 Jam</option>
                                        <option value="7_hours">7 Jam</option>
                                        <option value="8_hours">8 Jam</option>
                                        <option value="9_hours">9 Jam</option>
                                        <option value="10_hours">10 Jam</option>
                                        <option value="11_hours">11 Jam</option>
                                        <option value="12_hours">12 Jam</option>
                                        <option value="13_hours">13 Jam</option>
                                        <option value="14_hours">14 Jam</option>
                                        <option value="15_hours">15 Jam</option>
                                        <option value="16_hours">16 Jam</option>
                                        <option value="17_hours">17 Jam</option>
                                        <option value="18_hours">18 Jam</option>
                                        <option value="19_hours">19 Jam</option>
                                        <option value="20_hours">20 Jam</option>
                                        <option value="21_hours">21 Jam</option>
                                        <option value="22_hours">22 Jam</option>
                                        <option value="23_hours">23 Jam</option>
                                        <option value="24_hours">24 Jam</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="nama_pengguna" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1">Nama Pengguna</label>
                                    <select id="nama_pengguna" name="nama_pengguna" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all dark:bg-slate-800 dark:border-slate-600 dark:text-slate-200 dark:focus:ring-indigo-500 dark:focus:border-indigo-500 shadow-sm">
                                        <?php foreach ($users as $user): ?>
                                            <option value="<?php echo esc_attr($user->ID); ?>"><?php echo esc_html($user->display_name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="md:col-span-2">
                                     <label for="kategori" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1">Kategori <span class="text-red-500">*</span></label>
                                     <select id="kategori" name="kategori" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all dark:bg-slate-800 dark:border-slate-600 dark:text-slate-200 dark:focus:ring-indigo-500 dark:focus:border-indigo-500 shadow-sm">
                                        <option value="Auto" selected>Auto</option>
                                        <option value="Technology">Technology</option>
                                        <option value="WordPress">WordPress</option>
                                        <option value="WordPress category">WordPress category</option>
                                        <option value="WordPress category: AI Plugins">WordPress category: AI Plugins</option>
                                        <option value="WordPress Category: Data Protection">WordPress Category: Data Protection</option>
                                        <option value="WordPress Plugins">WordPress Plugins</option>
                                        <option value="WordPress Plugins for Best ERP Software">WordPress Plugins for Best ERP Software</option>
                                        <option value="WordPress Plugins for Email Marketing Automation">WordPress Plugins for Email Marketing Automation</option>
                                    </select>
                                </div>
                                <div class="md:col-span-2 flex items-center justify-around gap-4 pt-2">
                                    <label for="tag_otomatis" class="flex items-center gap-2 cursor-pointer text-sm">
                                        <input type="checkbox" id="tag_otomatis" class="sr-only peer" checked>
                                        <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 dark:peer-focus:ring-indigo-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:border-slate-600 peer-checked:bg-indigo-600 relative"></div>
                                        <span>Tag otomatis</span>
                                    </label>
                                    <label for="fitur_gambar" class="flex items-center gap-2 cursor-pointer text-sm">
                                        <input type="checkbox" id="fitur_gambar" class="sr-only peer" checked>
                                        <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 dark:peer-focus:ring-indigo-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:border-slate-600 peer-checked:bg-indigo-600 relative"></div>
                                        <span>Fitur Gambar</span>
                                    </label>
                                </div>
                            </div>

                            <hr class="border-slate-200 dark:border-slate-700/50">

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-2">Bypass AI</label>
                                    <div class="flex flex-wrap gap-4">
                                        <label class="flex items-center gap-2 cursor-pointer"><input class="w-4 h-4 text-indigo-600 bg-slate-100 border-slate-300 focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:ring-offset-slate-800 focus:ring-2 dark:bg-slate-700 dark:border-slate-600 cursor-pointer" type="radio" name="bypass_ai" value="original" checked> Original</label>
                                        <label class="flex items-center gap-2 cursor-pointer"><input class="w-4 h-4 text-indigo-600 bg-slate-100 border-slate-300 focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:ring-offset-slate-800 focus:ring-2 dark:bg-slate-700 dark:border-slate-600 cursor-pointer" type="radio" name="bypass_ai" value="zerogpt"> Zerogpt</label>
                                        <label class="flex items-center gap-2 cursor-pointer"><input class="w-4 h-4 text-indigo-600 bg-slate-100 border-slate-300 focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:ring-offset-slate-800 focus:ring-2 dark:bg-slate-700 dark:border-slate-600 cursor-pointer" type="radio" name="bypass_ai" value="sinonim"> Sinonim</label>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="multi_thread" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1" id="multi_thread_label">Multi-thread (1 thread)</label>
                                        <input type="range" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer outline-none" min="1" max="50" step="1" id="multi_thread" value="15">
                                    </div>
                                    <div>
                                        <label for="upaya_percobaan" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1" id="upaya_percobaan_label">Upaya Percobaan (3x)</label>
                                        <input type="range" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer outline-none" min="1" max="10" step="1" id="upaya_percobaan" value="3">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label for="delay" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1" id="delay_label">Delay (0 detik)</label>
                                        <input type="range" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer outline-none" min="0" max="60" step="1" id="delay" value="0">
                                    </div>
                                </div>
                            </div>

                            <hr class="border-slate-200 dark:border-slate-700/50">

                            <div>
                                <label for="customprompt" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1">Kustomisasi Prompt</label>
                                <textarea id="customprompt" name="customprompt" class="w-full h-32 bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all dark:bg-slate-800 dark:border-slate-600 dark:text-slate-200 dark:focus:ring-indigo-500 font-mono text-xs shadow-sm"></textarea>
                                <small class="mt-2 block text-xs font-medium text-slate-500 dark:text-slate-400">Kustomisasi prompt untuk pembuatan artikel.</small>
                            </div>
                             <div>
                                <div class="flex justify-between items-center mb-2">
                                    <label for="kata_kunci" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200">Kata Kunci <span class="text-red-500">*</span></label>
                                    <button type="button" class="text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-200 font-medium rounded-lg text-sm px-3 py-1.5 dark:bg-indigo-600 dark:hover:bg-indigo-700 focus:outline-none dark:focus:ring-indigo-800 transition-colors inline-flex items-center gap-1.5 shadow-sm" data-bs-toggle="modal" data-bs-target="#generateKeywordsModal">
                                        <svg class="w-4 h-4 opacity-90" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.3 3.3a1 1 0 0 1 1.4 0l9 9a1 1 0 0 1 0 1.4l-3 3a1 1 0 0 1-1.4 0l-9-9a1 1 0 0 1 0-1.4l3-3Zm0 0L8.6 6M20 5l-2.4 2.4M8.9 5h.1m-2.9 6h.1M6 2h.1M2.9 8h.1m8 6h.1M2 13h.1m-1 7h.1" /></svg> Hasilkan
                                    </button>
                                </div>
                                <textarea id="kata_kunci" name="kata_kunci" class="w-full h-32 bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all dark:bg-slate-800 dark:border-slate-600 dark:text-slate-200 dark:focus:ring-indigo-500 font-mono text-xs shadow-sm"></textarea>
                                <small class="mt-2 block text-xs font-medium text-slate-500 dark:text-slate-400">Setiap baris akan dianggap sebagai satu kata kunci.</small>
                            </div>

                            <div class="pt-6 border-t border-slate-200 dark:border-slate-700/50">
                                <button type="submit" class="w-full text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:outline-none focus:ring-indigo-300 font-medium rounded-xl text-lg px-6 py-3.5 text-center dark:bg-indigo-600 dark:hover:bg-indigo-700 dark:focus:ring-indigo-800 transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2" id="btn-post"><svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m12 18-7 3 7-18 7 18-7-3Zm0 0v-5"/></svg> Mulai Auto Post</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-5">
                    <div class="bg-white text-slate-800 border border-slate-200 rounded-2xl shadow-sm dark:bg-[#1e293b] dark:text-slate-200 dark:border-slate-700/80 transition-colors duration-300 h-full flex flex-col">
                        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700/50">
                            <h2 class="text-lg font-semibold flex items-center gap-2 !text-slate-900 dark:!text-white"><svg class="w-5 h-5 text-fuchsia-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Logs Proses</h2>
                        </div>
                        <div class="p-4 flex-grow h-96 overflow-y-auto bg-slate-50 dark:bg-[#0f172a] rounded-b-2xl font-mono text-sm shadow-inner" id="log-output">
                             <div class="text-center text-slate-400 dark:text-slate-500 pt-16 flex flex-col items-center">
                                <svg class="w-10 h-10 mb-4 opacity-50" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16v12H4V6Zm4 4 3 3-3 3m5 0h3"/></svg>
                                <p>Log proses akan muncul di sini.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="fixed inset-0 hidden items-center justify-center p-4 z-50 fade" id="generateKeywordsModal" tabindex="-1" aria-labelledby="generateKeywordsModalLabel" aria-hidden="true">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" data-bs-dismiss="modal" aria-hidden="true"></div>
        <div class="relative bg-white dark:bg-[#1e293b] border border-slate-200 dark:border-slate-700 rounded-2xl shadow-xl w-full max-w-md p-6 z-10 transform transition-all duration-300">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white pb-4 flex items-center gap-2" id="generateKeywordsModalLabel"><svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg> Generate Keywords</h3>
            <button type="button" class="absolute top-5 right-5 text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 transition duration-300 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 rounded-full p-1 border-none focus:outline-none" data-bs-dismiss="modal" aria-label="Close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <div class="space-y-4">
                <div>
                    <label for="api_key_selector" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1">Gunakan Kunci API</label>
                    <select class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all dark:bg-slate-800 dark:border-slate-600 dark:text-slate-200 shadow-sm" id="api_key_selector" name="api_key"></select>
                </div>
                <div>
                    <label for="total_keyword" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1">Total Keyword</label>
                    <input type="number" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all dark:bg-slate-800 dark:border-slate-600 dark:text-slate-200 shadow-sm" id="total_keyword" value="20" name="total_keyword">
                </div>
                <div>
                    <label for="base_keyword" class="block text-sm font-semibold !text-slate-800 dark:!text-slate-200 mb-1">Keyword Dasar</label>
                    <input type="text" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all dark:bg-slate-800 dark:border-slate-600 dark:text-slate-200 shadow-sm" id="base_keyword" placeholder="Contoh: 'Plugin SEO WordPress'" name="base_keyword">
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-8">
                <button type="button" class="text-slate-600 dark:text-slate-300 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 font-medium rounded-xl text-sm px-5 py-2.5 transition-colors focus:ring-2 focus:outline-none focus:ring-slate-300 dark:focus:ring-slate-600 border-none outline-none" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="text-white bg-indigo-600 hover:bg-indigo-700 font-medium rounded-xl text-sm px-5 py-2.5 transition-colors focus:ring-4 focus:outline-none focus:ring-indigo-300 dark:focus:ring-indigo-800 shadow-sm flex items-center gap-2 border-none outline-none" id="generate-keywords-submit"><svg class="w-4 h-4 opacity-90" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.3 3.3a1 1 0 0 1 1.4 0l9 9a1 1 0 0 1 0 1.4l-3 3a1 1 0 0 1-1.4 0l-9-9a1 1 0 0 1 0-1.4l3-3Zm0 0L8.6 6M20 5l-2.4 2.4M8.9 5h.1m-2.9 6h.1M6 2h.1M2.9 8h.1m8 6h.1M2 13h.1m-1 7h.1" /></svg> Generate</button>
            </div>
        </div>
    </div>
</div>

<style>
input[type="range"] {
  -webkit-appearance: none;
  appearance: none;
  height: 6px;
  background: #e9e9e9;
  border-radius: 8px;
  outline: none;
}

input[type="range"]::-webkit-slider-runnable-track {
  height: 6px;
  background: linear-gradient(90deg, #3b82f6 var(--val, 0%), #e5e7eb var(--val, 0%));
  border-radius: 8px;
}

input[type="range"]::-webkit-slider-thumb {
  -webkit-appearance: none;
  appearance: none;
  width: 20px;
  height: 20px;
  border-radius: 50%;
  border: 3px solid white;
  box-shadow: 0 0 4px rgba(37, 99, 235, 0.6);
  cursor: pointer;
  transition: 0.2s;
  margin-top: -6px;
}

input[type="range"]::-webkit-slider-thumb:hover {
  box-shadow: 0 0 6px rgba(37, 99, 235, 0.8);
}

input[type="range"]::-moz-range-thumb {
  width: 20px;
  height: 20px;
  border-radius: 50%;
  border: 3px solid white;
  box-shadow: 0 0 4px rgba(37, 99, 235, 0.6);
  cursor: pointer;
  transition: 0.2s;
}
</style>

<?php
include TIGERROI_PLUGIN_DIR . "admin/views/Layout/footer.php";
?>