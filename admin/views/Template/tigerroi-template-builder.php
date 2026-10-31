<?php
    // =========================================================================
    // FILE: tigerroi/admin/views/Template/tigerroi-template-builder.php
    // =========================================================================
    // =========================================================================

    include "add_action_template_builder.php";
?>

<div class="wrap bg-slate-50 text-slate-900 min-h-screen dark:bg-[#020617] dark:text-slate-200 transition-colors duration-300" id="ntb-lp-builder" style="margin: 0px 0px 0px -20px; padding-bottom: 2rem;">
    <!-- Navbar -->
    <?php include TIGERROI_PLUGIN_DIR."admin/views/Layout/navbar.php"; ?>

    <!-- Main Content -->
    <div class="bg-white text-slate-800 border-2 border-slate-200/60 rounded-2xl p-6 lg:p-8 mt-4 mx-5 lg:mx-auto max-w-[1400px] w-full shadow-sm dark:bg-[#0f172a] dark:text-slate-200 dark:border-slate-800/80 transition-colors duration-300">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 pb-4 border-b border-slate-100 dark:border-slate-800/60 gap-4">
            <div class="flex items-center gap-5">
                <div class="flex-shrink-0 w-16 h-16 rounded-2xl shadow-lg flex items-center justify-center ring-4 ring-indigo-50 dark:ring-indigo-900/30" style="background: linear-gradient(135deg, #6366f1, #a855f7);">
                    <svg class="w-8 h-8 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M2 6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6Zm2 8v-2h7v2H4Zm0 2v2h7v-2H4Zm9 2h7v-2h-7v2Zm7-4v-2h-7v2h7Z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl lg:text-4xl font-extrabold text-fuchsia-500 dark:text-fuchsia-400 tracking-tight mb-1" style="text-shadow: 0 0 10px rgba(217,70,239,0.6), 0 0 20px rgba(217,70,239,0.4), 0 0 30px rgba(217,70,239,0.2);">Template Builder</h1>
                    <p class="text-slate-500 dark:text-slate-400 text-base">Buat, kelola dan kostumisasi template halaman untuk dibagikan.</p>
                </div>
            </div>
            <div>
                <button id="open-modal-btn" type="button" class="px-5 py-2.5 text-sm font-medium text-center inline-flex items-center justify-center w-full md:w-auto !text-indigo-600 dark:!text-indigo-400 !bg-indigo-50 dark:!bg-indigo-500/10 !border-transparent !rounded-xl hover:!bg-indigo-100 dark:hover:!bg-indigo-500/20 transition-colors focus:ring-2 focus:outline-none shadow-sm cursor-pointer">
                    <svg class="w-5 h-5 mr-2 -ml-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M4.857 3A1.857 1.857 0 0 0 3 4.857v4.286C3 10.169 3.831 11 4.857 11h4.286A1.857 1.857 0 0 0 11 9.143V4.857A1.857 1.857 0 0 0 9.143 3H4.857Zm10 0A1.857 1.857 0 0 0 13 4.857v4.286c0 1.026.831 1.857 1.857 1.857h4.286A1.857 1.857 0 0 0 21 9.143V4.857A1.857 1.857 0 0 0 19.143 3h-4.286Zm-10 10A1.857 1.857 0 0 0 3 14.857v4.286C3 20.169 3.831 21 4.857 21h4.286A1.857 1.857 0 0 0 11 19.143v-4.286A1.857 1.857 0 0 0 9.143 13H4.857ZM18 14a1 1 0 1 0-2 0v2h-2a1 1 0 1 0 0 2h2v2a1 1 0 1 0 2 0v-2h2a1 1 0 1 0 0-2h-2v-2Z" clip-rule="evenodd"/>
                    </svg>
                    Template Baru
                </button>
            </div>
        </div>

        <!-- Grid Kartu Template -->
        <div id="template-card-grid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-6 mt-8">
            <!-- Cards will be injected here by JavaScript -->
            <div class="col-span-full text-center py-12">
                <div class="inline-flex items-center justify-center space-x-2 animate-pulse">
                    <div class="w-3 h-3 bg-indigo-500 rounded-full"></div>
                    <div class="w-3 h-3 bg-indigo-500 rounded-full"></div>
                    <div class="w-3 h-3 bg-indigo-500 rounded-full"></div>
                </div>
                <p class="text-slate-500 dark:text-slate-400 mt-4 font-medium">Memuat data template...</p>
            </div>
        </div>
    </div>

    <!-- Modal untuk Tambah Template Baru -->
    <div id="createTemplateModal" class="fixed inset-0 hidden items-center justify-center p-4 z-50 transition-opacity duration-300" aria-hidden="true">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity duration-300" aria-hidden="true"></div>
        
        <!-- Modal Content -->
        <div class="relative bg-white dark:bg-[#0f172a] border border-slate-200 dark:border-slate-700 rounded-2xl shadow-2xl w-full max-w-md p-6 z-10 transition-all duration-300 transform scale-95 opacity-0 animate-[scaleIn_0.2s_ease-out_forwards]">
            
            <!-- Modal Header -->
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
                <h3 class="text-xl font-bold !text-slate-900 dark:!text-white flex items-center gap-2">
                    <svg class="w-6 h-6 text-indigo-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm-2 9a4 4 0 0 0-4 4v1a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-1a4 4 0 0 0-4-4h-4Z" clip-rule="evenodd"/>
                    </svg>
                    Buat Draft Template
                </h3>
                <button id="close-modal-btn" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-300 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Modal Body (Form) -->
            <form id="create-template-form" class="space-y-5 mt-5">
                <div>
                    <label for="template_name" class="block text-sm font-semibold !text-slate-700 dark:!text-slate-300 mb-1.5">Nama Template <span class="text-red-500">*</span></label>
                    <input type="text" id="template_name" name="template_name" placeholder="Contoh: Template Berita Modern" required class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900/50 !text-slate-800 dark:!text-slate-200 border border-slate-200 dark:border-slate-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-colors">
                </div>
                
                <div class="relative">
                    <label for="template_icon" class="block text-sm font-semibold !text-slate-700 dark:!text-slate-300 mb-1.5">Ikon / Cover Template</label>
                    <div class="flex rounded-xl shadow-sm overflow-hidden border border-slate-200 dark:border-slate-700 focus-within:ring-2 focus-within:ring-indigo-500/50 focus-within:border-indigo-500 transition-colors bg-slate-50 dark:bg-slate-900/50">
                        <input type="text"
                            id="template_icon"
                            name="template_icon"
                            placeholder="URL gambar dari web..."
                            class="flex-1 min-w-0 px-4 py-2.5 bg-transparent !text-slate-800 dark:!text-slate-200 border-none focus:ring-0">

                        <label for="template_icon_file" title="Unggah File Ikon dari Komputer" class="flex items-center justify-center px-4 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border-l border-slate-200 dark:border-slate-700 cursor-pointer hover:bg-indigo-100 dark:hover:bg-indigo-500/20 transition-colors">
                            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M12 3a1 1 0 0 1 .78.375l4 5a1 1 0 1 1-1.56 1.25L13 6.85V14a1 1 0 1 1-2 0V6.85L8.78 9.626a1 1 0 1 1-1.56-1.25l4-5A1 1 0 0 1 12 3ZM9 14v-1H5a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-4a2 2 0 0 0-2-2h-4v1a3 3 0 1 1-6 0Zm8 2a1 1 0 1 0 0 2h.01a1 1 0 1 0 0-2H17Z" clip-rule="evenodd"/>
                            </svg>
                        </label>
                        <input type="file" id="template_icon_file" name="template_icon_file" class="hidden" accept="image/*">
                    </div>
                </div>

                <div>
                    <label for="bootstrap_version" class="block text-sm font-semibold !text-slate-700 dark:!text-slate-300 mb-1.5">Versi Bootstrap (Optional)</label>
                    <select id="bootstrap_version" name="bootstrap_version" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900/50 !text-slate-800 dark:!text-slate-200 border border-slate-200 dark:border-slate-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-colors appearance-none" style="background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%236b7280%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E'); background-repeat: no-repeat; background-position: right 1rem top 50%; background-size: 0.65rem auto;">
                        <option>Tidak menggunakan</option>
                        <option>5.3.1</option>
                        <option>5.2.0</option>
                        <option>4.6.0</option>
                    </select>
                </div>

                <!-- Modal Footer -->
                <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" id="cancel-modal-btn" class="px-5 py-2.5 text-sm font-medium !text-slate-600 dark:!text-slate-300 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl transition-colors focus:ring-2 focus:outline-none shadow-sm cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition-colors focus:ring-2 focus:outline-none shadow-sm cursor-pointer">Buat Draft</button>
                </div>
            </form>
        </div>
    </div>
    
    <style>
        @keyframes scaleIn {
            from { transform: scale(0.95); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
    </style>
</div>

<?php
    include TIGERROI_PLUGIN_DIR . "admin/views/Layout/footer.php";
?>