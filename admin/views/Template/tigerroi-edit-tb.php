<?php
// =========================================================================
// FILE: tigerroi/admin/views/Template/tigerroi-edit-tb.php
// (REDESIGNED WITH TAILWIND CSS)
// =========================================================================

// Ambil ID template dari URL dengan validasi
$template_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Jika ID tidak valid atau kosong, hentikan eksekusi
if (!$template_id || $template_id <= 0) {
    wp_die('ID template tidak valid atau tidak ditemukan.');
}

// Enqueue media uploader WordPress
if (function_exists('wp_enqueue_media')) {
    wp_enqueue_media();
}

// Muat aset (CSS & JS) yang diperlukan untuk halaman ini
add_action('admin_footer', function() {
    $screen = get_current_screen();
    if ('admin_page_tigerroi-edit-tb' !== $screen->id) {
        return;
    }
    // Aset dan skrip khusus halaman ini akan dimuat di sini
});
?>

<div class="wrap bg-slate-50 text-slate-900 min-h-screen dark:bg-[#020617] dark:text-slate-200 transition-colors duration-300" id="ntb-lp-builder" style="margin: 0px 0px 0px -20px; padding-bottom: 2rem;">
    <?php include TIGERROI_PLUGIN_DIR . "admin/views/Layout/navbar.php"; ?>

    <div class="bg-white text-slate-800 border-2 border-slate-200/60 rounded-2xl p-6 lg:p-8 mt-4 mx-5 lg:mx-auto max-w-[1400px] w-full shadow-sm dark:bg-[#0f172a] dark:text-slate-200 dark:border-slate-800/80 transition-colors duration-300">
        
        <!-- Header / Breadcrumb -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 pb-4 border-b border-slate-100 dark:border-slate-800/60 gap-4">
            <div class="flex items-center gap-4">
                <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi-template-builder')); ?>" class="p-2 bg-slate-100 text-slate-500 hover:text-indigo-600 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:hover:text-indigo-400 dark:hover:bg-slate-700 rounded-xl transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <div>
                    <h1 id="template-name-display" class="text-2xl lg:text-3xl font-bold !text-slate-900 dark:!text-white flex items-center gap-2">
                        <span class="template-name-text">Memuat nama template...</span>
                    </h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Edit dan sesuaikan template ini.</p>
                </div>
            </div>
            
            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <button type="button" id="previewBtn" class="flex-1 md:flex-none justify-center inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 hover:text-indigo-600 focus:z-10 focus:ring-2 focus:ring-slate-200 dark:focus:ring-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:border-slate-600 dark:hover:bg-slate-700 transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    Pratinjau
                </button>
                <button type="button" id="ntb-save-template-btn" class="flex-1 md:flex-none justify-center inline-flex items-center gap-2 px-5 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-xl hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-300 dark:focus:ring-indigo-800 transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    Simpan
                </button>
            </div>
        </div>

        <form id="ntb-edit-template-form" onsubmit="return false;">
            <input type="hidden" id="ntb-template-id" value="<?php echo esc_attr($template_id); ?>">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Pengaturan Dasar & Ikon -->
                <div class="col-span-1 lg:col-span-2 space-y-6">
                    <div class="bg-slate-50 dark:bg-[#111827] border border-slate-200 dark:border-slate-800 rounded-2xl p-6">
                        <h3 class="text-lg font-semibold !text-slate-900 dark:!text-white mb-5 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Pengaturan Utama
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Nama Template <span class="text-red-500">*</span></label>
                                <input type="text" class="w-full bg-white dark:bg-[#1f2937] border border-slate-300 dark:border-slate-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 focus:outline-none transition-colors text-slate-900 dark:text-white" id="ntb-template-name" placeholder="Nama Template Anda">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Status</label>
                                <select class="w-full bg-white dark:bg-[#1f2937] border border-slate-300 dark:border-slate-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 focus:outline-none transition-colors text-slate-900 dark:text-white" id="ntb-template-status">
                                    <option value="draft">Draft</option>
                                    <option value="published">Published</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">URL Ikon Cover</label>
                            <div class="flex rounded-xl shadow-sm overflow-hidden border border-slate-300 dark:border-slate-700 focus-within:ring-2 focus-within:ring-indigo-500/50 focus-within:border-indigo-500 transition-colors">
                                <input type="text" id="ntb-template-icon-url" class="flex-1 min-w-0 bg-white dark:bg-[#1f2937] px-4 py-2.5 border-none focus:ring-0 text-slate-900 dark:text-white" placeholder="https://example.com/icon.png">
                                <button id="ntb-template-upload-icon" class="px-4 py-2 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border-l border-slate-300 dark:border-slate-700 hover:bg-indigo-100 dark:hover:bg-indigo-500/20 transition-colors font-medium text-sm flex items-center gap-2" type="button">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                    Unggah
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 dark:bg-[#111827] border border-slate-200 dark:border-slate-800 rounded-2xl p-6">
                        <h3 class="text-lg font-semibold !text-slate-900 dark:!text-white mb-5 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            Dependensi & Pustaka
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Bootstrap</label>
                                <select class="w-full bg-white dark:bg-[#1f2937] border border-slate-300 dark:border-slate-700 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-indigo-500/50 outline-none text-slate-900 dark:text-white" id="ntb-template-bootstrap-version">
                                    <option value="none">Tidak Pakai</option>
                                    <option value="5.3.1">5.3.1</option>
                                    <option value="5.2.0">5.2.0</option>
                                    <option value="4.6.0">4.6.0</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Floating Video</label>
                                <select class="w-full bg-white dark:bg-[#1f2937] border border-slate-300 dark:border-slate-700 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-indigo-500/50 outline-none text-slate-900 dark:text-white" id="ntb-template-floating-video">
                                    <option value="no">Tidak</option>
                                    <option value="yes">Ya</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">jQuery</label>
                                <select class="w-full bg-white dark:bg-[#1f2937] border border-slate-300 dark:border-slate-700 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-indigo-500/50 outline-none text-slate-900 dark:text-white" id="ntb-template-jquery">
                                    <option value="no">Tidak</option>
                                    <option value="yes">Ya</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Font Awesome</label>
                                <select class="w-full bg-white dark:bg-[#1f2937] border border-slate-300 dark:border-slate-700 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-indigo-500/50 outline-none text-slate-900 dark:text-white" id="ntb-template-font-awesome">
                                    <option value="no">Tidak</option>
                                    <option value="yes">Ya</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Variabel Tersedia -->
                <div class="col-span-1 border border-slate-200 dark:border-indigo-500/30 bg-slate-50 dark:bg-indigo-900/10 rounded-2xl p-6 shadow-inner">
                    <h3 class="text-lg font-semibold !text-slate-900 dark:!text-indigo-400 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        Variabel Dinamis
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mb-4 pb-4 border-b border-slate-200 dark:border-slate-700/50">Gunakan tag ini di dalam kode HTML Anda. Sistem akan menggantinya saat halaman dimuat.</p>
                    <div class="space-y-3">
                        <?php
                        $variables = [
                            'Acak URL Video' => '{{RANDOM_VIDEO_URL}}',
                            'Acak URL Gambar' => '{{RANDOM_IMAGE_URL}}',
                            'Acak Caption' => '{{RANDOM_CAPTION}}',
                            'Acak Nama' => '{{RANDOM_NAME}}',
                        ];
                        foreach ($variables as $label => $value): ?>
                        <div class="variable-item group flex justify-between items-center bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 px-3 py-2.5 rounded-xl hover:border-indigo-300 dark:hover:border-indigo-500 transition-colors cursor-pointer">
                            <div>
                                <div class="text-xs font-semibold text-slate-600 dark:text-slate-300 mb-0.5"><?= $label ?></div>
                                <code class="font-mono text-xs text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-500/10 px-1 py-0.5 rounded"><?= $value ?></code>
                            </div>
                            <button type="button" class="p-1.5 text-slate-400 bg-slate-50 dark:bg-slate-700 rounded-lg hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-slate-100 dark:hover:bg-slate-600 opacity-0 group-hover:opacity-100 transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500/50" title="Salin Variabel">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                <svg class="w-4 h-4 hidden copy-check-icon text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Editors area -->
            <div class="space-y-6">
                <!-- HTML Editor -->
                <div class="border border-slate-200 dark:border-slate-800 rounded-2xl overflow-hidden bg-white dark:bg-[#111827]">
                    <div class="bg-slate-50 dark:bg-[#1f2937] px-4 py-3 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                        <label class="text-sm font-bold text-slate-700 dark:text-slate-300 flex items-center gap-2">
                            <svg class="w-4 h-4 text-orange-500" fill="currentColor" viewBox="0 0 24 24"><path d="M2.5 4h19a.5.5 0 01.5.5v15a.5.5 0 01-.5.5h-19a.5.5 0 01-.5-.5v-15a.5.5 0 01.5-.5z" opacity=".2"/><path d="M12.923 15.111l2.454-2.812a.25.25 0 01.378 0l2.454 2.812a.25.25 0 01-.189.414h-5.097a.25.25 0 01-.189-.414v-.001zm-5.097 0l2.454 2.813a.25.25 0 00.378 0l2.454-2.813a.25.25 0 00-.189-.414H7.826a.25.25 0 00-.189.414v.001zM10.28 6.077l-2.454 2.812a.25.25 0 00.189.414h5.097a.25.25 0 00.189-.414l-2.454-2.812a.25.25 0 00-.378 0v-.001z" fill="#E34F26"/></svg>
                            HTML Content
                        </label>
                    </div>
                    <textarea id="htmlCode" class="w-full h-80 bg-[#1e1e1e] text-[#d4d4d4] p-4 font-mono text-sm border-none focus:ring-0 resize-y" placeholder="Masukkan struktur HTML di sini..." spellcheck="false"></textarea>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- CSS Editor -->
                    <div class="border border-slate-200 dark:border-slate-800 rounded-2xl overflow-hidden bg-white dark:bg-[#111827]">
                        <div class="bg-slate-50 dark:bg-[#1f2937] px-4 py-3 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                            <label class="text-sm font-bold text-slate-700 dark:text-slate-300 flex items-center gap-2">
                                <svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 24 24"><path d="M2.5 4h19a.5.5 0 01.5.5v15a.5.5 0 01-.5.5h-19a.5.5 0 01-.5-.5v-15a.5.5 0 01.5-.5z" opacity=".2"/><path d="M9.166 11.258l-2.583-2.96a.263.263 0 01.199-.436h5.366c.214 0 .321.259.199.436l-2.583 2.96a.263.263 0 01-.399 0h-.199v-.001zm5.366 0l-2.583 2.96a.263.263 0 00.199.436h5.366c.214 0 .321-.259.199-.436l-2.583-2.96a.263.263 0 00-.399 0h-.199v-.001zm-2.583 4.417l2.583 2.96a.263.263 0 00.199.436h-5.366a.263.263 0 01-.199-.436l2.583-2.96a.263.263 0 01.399 0h-.199v.001z" fill="#1572B6"/></svg>
                                Custom CSS
                            </label>
                        </div>
                        <textarea id="cssCode" class="w-full h-64 bg-[#1e1e1e] text-[#d4d4d4] p-4 font-mono text-sm border-none focus:ring-0 resize-y" placeholder="/* Masukkan CSS di sini */" spellcheck="false"></textarea>
                    </div>

                    <!-- JS Editor -->
                    <div class="border border-slate-200 dark:border-slate-800 rounded-2xl overflow-hidden bg-white dark:bg-[#111827]">
                        <div class="bg-slate-50 dark:bg-[#1f2937] px-4 py-3 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                            <label class="text-sm font-bold text-slate-700 dark:text-slate-300 flex items-center gap-2">
                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 24 24"><path d="M0 0h24v24H0z" fill="none"/><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z" fill="#F7DF1E"/></svg>
                                Custom JavaSript
                            </label>
                        </div>
                        <textarea id="jsCode" class="w-full h-64 bg-[#1e1e1e] text-[#d4d4d4] p-4 font-mono text-sm border-none focus:ring-0 resize-y" placeholder="// Masukkan JavaScript di sini" spellcheck="false"></textarea>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Preview Modal -->
    <div class="fixed inset-0 hidden items-center justify-center p-4 z-50 transition-opacity duration-300" id="previewModal" aria-hidden="true">
        <div class="absolute inset-0 bg-slate-900/70 backdrop-blur-sm" aria-hidden="true"></div>
        <div class="relative bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-2xl w-full max-w-5xl h-[85vh] flex flex-col transform scale-95 opacity-0 transition-all duration-300" id="previewModalContent">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50 rounded-t-2xl">
                <h5 class="text-lg font-bold !text-slate-900 dark:!text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    Pratinjau Langsung
                </h5>
                <button type="button" class="p-2 text-slate-400 hover:text-slate-700 hover:bg-slate-200 dark:hover:text-white dark:hover:bg-slate-700 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-slate-300" id="closePreview">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="flex-grow bg-white dark:bg-slate-800 rounded-b-2xl overflow-hidden relative">
                <iframe class="w-full h-full border-none absolute inset-0 bg-white" id="previewFrame"></iframe>
            </div>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // --- START: Core Logic (Fetching, Saving, Media Uploader) ---
    // Logika ini sama persis dengan file asli Anda, tidak perlu diubah.
    const apiUrl = '<?php echo esc_url(TIGERROI_PLUGIN_URL . 'api/template_builder/'); ?>';
    const templateId = $('#ntb-template-id').val();

    function loadTemplateData() {
        fetch(`${apiUrl}read.php?id=${templateId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const t = data.data;
                    $('#ntb-template-name').val(t.name);
                    $('.template-name-text').text(t.name || 'Ubah Template');
                    $('#ntb-template-status').val(t.status);
                    $('#ntb-template-bootstrap-version').val(t.bootstrap_version);
                    $('#ntb-template-floating-video').val(t.floating_video);
                    $('#ntb-template-jquery').val(t.jquery);
                    $('#ntb-template-font-awesome').val(t.font_awesome);
                    $('#ntb-template-icon-url').val(t.icon_url);
                    $('#htmlCode').val(t.html);
                    $('#cssCode').val(t.custom_css);
                    $('#jsCode').val(t.custom_js);
                } else {
                    alert('Error: ' + data.data.message);
                    $('.template-name-text').text('Gagal memuat data');
                }
            });
    }

    $('#ntb-save-template-btn').on('click', function(e) {
        e.preventDefault();
        const $button = $(this);
        const originalHtml = $button.html();
        $button.html('<span class="spinner is-active" style="float: left; margin-right: 5px;"></span> Menyimpan...');
        $button.prop('disabled', true);

        const payload = {
            id: templateId,
            name: $('#ntb-template-name').val(),
            status: $('#ntb-template-status').val(),
            bootstrap_version: $('#ntb-template-bootstrap-version').val(),
            floating_video: $('#ntb-template-floating-video').val(),
            jquery: $('#ntb-template-jquery').val(),
            font_awesome: $('#ntb-template-font-awesome').val(),
            icon_url: $('#ntb-template-icon-url').val(),
            html: $('#htmlCode').val(),
            custom_css: $('#cssCode').val(),
            custom_js: $('#jsCode').val(),
        };

        fetch(apiUrl + 'update.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.data.message);
                window.location.reload()
                // $('.template-name-text').text(payload.name); // Update display name
            } else {
                alert('Gagal: ' + (data.data.message || 'Terjadi kesalahan'));
            }
        })
        .catch(error => alert('Error: ' + error))
        .finally(() => {
            $button.html(originalHtml).prop('disabled', false);
        });
    });

    let frame;
    $('#ntb-template-upload-icon').on('click', function(e) {
        e.preventDefault();
        if (frame) { frame.open(); return; }
        frame = wp.media({
            title: 'Pilih Ikon',
            button: { text: 'Gunakan Ikon Ini' },
            multiple: false
        });
        frame.on('select', function() {
            const att = frame.state().get('selection').first().toJSON();
            $('#ntb-template-icon-url').val(att.url);
        });
        frame.open();
    });

    loadTemplateData();

    // --- END: Core Logic ---


    // --- START: UI Interaction Logic (Modal, Copy) ---
    const modal = $('#previewModal');
    $('#previewBtn').on('click', function() {
        const htmlCode = $('#htmlCode').val();
        const cssCode = $('#cssCode').val();
        const jsCode = $('#jsCode').val();
        const bootstrapVersion = $('#ntb-template-bootstrap-version').val();

        let bootstrapLink = '';
        if (bootstrapVersion && bootstrapVersion !== 'none') {
            bootstrapLink = `<link href="https://cdn.jsdelivr.net/npm/bootstrap@${bootstrapVersion}/dist/css/bootstrap.min.css" rel="stylesheet">`;
        }

        const previewContent = `
            <!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Pratinjau</title>${bootstrapLink}<style>${cssCode}</style></head>
            <body>${htmlCode}<script>${jsCode}<\/script></body></html>`;

        const iframe = document.getElementById('previewFrame');
        const blob = new Blob([previewContent], { type: 'text/html' });
        const url = URL.createObjectURL(blob);
        iframe.src = url;
        modal.removeClass('hidden').addClass('flex');
        setTimeout(() => $('#previewModalContent').removeClass('opacity-0 scale-95').addClass('opacity-100 scale-100'), 10);
        iframe.onload = () => URL.revokeObjectURL(url);
    });

    $('#closePreview').on('click', () => {
        $('#previewModalContent').removeClass('opacity-100 scale-100').addClass('opacity-0 scale-95');
        setTimeout(() => {
            modal.removeClass('flex').addClass('hidden');
            document.getElementById('previewFrame').src = 'about:blank';
        }, 300);
    });

    $('.variable-item button').on('click', function() {
        const variableValue = $(this).closest('.variable-item').find('.font-mono').text();
        const tempTextArea = document.createElement('textarea');
        tempTextArea.value = variableValue;
        document.body.appendChild(tempTextArea);
        tempTextArea.select();
        tempTextArea.setSelectionRange(0, 99999);

        try {
            if (document.execCommand("copy")) {
                const icon = $(this).find('i');
                icon.removeClass('far fa-copy').addClass('fas fa-check !text-green-400');
                setTimeout(() => {
                    icon.removeClass('fas fa-check !text-green-400').addClass('far fa-copy');
                }, 1500);
            } else {
                alert('Gagal menyalin. Silakan salin secara manual.');
            }
        } catch (err) {
            console.error('Error saat menyalin:', err);
            alert('Gagal menyalin. Silakan salin secara manual.');
        } finally {
            document.body.removeChild(tempTextArea);
        }

    });
});
</script>

<?php
    include TIGERROI_PLUGIN_DIR . "admin/views/Layout/footer.php";
?>