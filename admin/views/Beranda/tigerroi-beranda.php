<?php
// File: wp-content/plugins/tigerroi/admin/views/Beranda/tigerroi-beranda.php

include "add_action_beranda.php";

$plugin = TigerROI_Helpers::get_settings();
$license_status = $plugin["license_status"];
$license_data = $plugin["license_data"];
?>

<div class="wrap bg-slate-50 text-slate-900 min-h-screen dark:bg-[#020617] dark:text-slate-200 transition-colors duration-300" id="ntb-lp-builder" style="margin: 0px 0px 0px -20px; padding-bottom: 2rem;">
    <!-- Navbar -->
    <?php include TIGERROI_PLUGIN_DIR . "admin/views/Layout/navbar.php"; ?>

    <!-- Main Content Panel -->
    <div class="mt-4 mx-5 lg:mx-auto max-w-[1400px] w-full grid grid-cols-1 xl:grid-cols-3 gap-6 transition-colors duration-300">
        
        <!-- ============================================== -->
        <!-- LEFT COLUMN: Main Dashboard Area (Span 2)      -->
        <!-- ============================================== -->
        <div class="col-span-1 xl:col-span-2 flex flex-col gap-6">
            
            <!-- START: Hero Header (Card) -->
            <div class="bg-white text-slate-800 border border-slate-200/80 rounded-2xl p-6 lg:p-8 shadow-sm dark:bg-[#0f172a] dark:text-slate-200 dark:border-slate-800/80 transition-colors duration-300">
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-5">
                    <div class="flex items-center gap-5">
                        <div class="flex-shrink-0 w-16 h-16 rounded-2xl shadow-lg flex items-center justify-center ring-4 ring-indigo-50 dark:ring-indigo-900/30" style="background: linear-gradient(135deg, #6366f1, #a855f7);">
                            <svg class="w-8 h-8 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                               <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-3xl lg:text-4xl font-extrabold !text-slate-800 dark:!text-white tracking-tight mb-1">Command Center</h1>
                            <p class="!text-slate-500 dark:!text-slate-400 text-base">Selamat datang di <strong class="!text-indigo-600 dark:!text-indigo-400 font-semibold">eslightads.id</strong>. Berikut adalah rangkuman performa sistem Anda.</p>
                        </div>
                    </div>
                    <!-- Internal Badge -->
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-amber-100/80 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300 border border-amber-200 dark:border-amber-800/50 shadow-sm text-xs font-bold uppercase tracking-wider">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Konsumsi Kantor Pribadi
                    </div>
                </div>
            </div>
            <!-- END: Hero Header -->

            <?php if ($license_status === 'active' && !empty($license_data)) { ?>
            <!-- START: Aktivitas Terbaru (Card) -->
            <div class="bg-white text-slate-800 border border-slate-200/80 rounded-2xl p-6 lg:p-8 shadow-sm dark:bg-[#0f172a] dark:text-slate-200 dark:border-slate-800/80 transition-colors duration-300 flex-grow">
                <div class="ntb-recent-activity h-full flex flex-col">
                    <div class="flex items-center justify-between mb-6">
                        <span class="text-xl font-bold flex items-center gap-2 !text-slate-800 dark:!text-white">
                            <span class="p-1.5 rounded-lg bg-indigo-50 dark:bg-indigo-500/10 text-indigo-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> 
                            </span>
                            Aktivitas Landing Page Terbaru
                        </span>
                    </div>              
                    <div class="bg-white border border-slate-200 dark:bg-[#1e293b] dark:border-slate-700/80 rounded-2xl shadow-sm overflow-hidden flex-grow relative">
                        <!-- Scrollable table container -->
                        <div class="overflow-x-auto custom-scrollbar h-full min-h-[300px] max-h-[500px]">
                            <table class="w-full text-sm text-left text-slate-600 dark:text-slate-300 relative border-collapse">
                                <thead class="text-xs text-slate-700 uppercase bg-slate-50 dark:bg-slate-800/50 dark:text-slate-300 sticky top-0 z-10 shadow-sm">
                                    <tr>
                                        <th scope="col" class="px-6 py-4 font-bold border-b border-slate-200 dark:border-slate-700">Judul</th>
                                        <th scope="col" class="px-6 py-4 font-bold border-b border-slate-200 dark:border-slate-700">Template File</th>
                                        <th scope="col" class="px-6 py-4 font-bold border-b border-slate-200 dark:border-slate-700">Status</th>
                                        <th scope="col" class="px-6 py-4 font-bold border-b border-slate-200 dark:border-slate-700">Tanggal Dibuat</th>
                                    </tr>
                                </thead>
                                <tbody id="recent-lps-tbody" class="divide-y divide-slate-100 dark:divide-slate-800/50 bg-white dark:bg-transparent">
                                    <tr><td colspan="4" class="px-6 py-10 text-center flex flex-col items-center justify-center text-slate-500">
                                        <svg class="animate-spin h-8 w-8 text-indigo-500 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        Memuat data...
                                    </td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: Aktivitas Terbaru -->
            <?php } ?>

            <!-- START: Tabs Info & Knowledge -->
            <div class="bg-white text-slate-800 border border-slate-200/80 rounded-2xl p-6 lg:p-8 shadow-sm dark:bg-[#0f172a] dark:text-slate-200 dark:border-slate-800/80 transition-colors duration-300">
                <div class="mb-6 border-b border-slate-200 dark:border-slate-700/80">
                    <ul class="flex flex-wrap gap-2 text-sm font-medium text-center" id="default-styled-tab" data-tabs-toggle="#default-styled-tab-content" role="tablist">
                        <li role="presentation">
                            <button class="inline-flex items-center gap-2 px-6 py-3.5 !border-transparent !rounded-t-xl hover:!bg-slate-50 dark:hover:!bg-slate-800 transition-colors aria-selected:!bg-indigo-50 dark:aria-selected:!bg-indigo-500/20 aria-selected:!text-indigo-600 dark:aria-selected:!text-indigo-400 aria-selected:border-b-2 aria-selected:border-indigo-600 dark:aria-selected:border-indigo-400" id="tentang-styled-tab" data-tabs-target="#styled-tentang" type="button" role="tab" aria-controls="tentang" aria-selected="false">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                                Tentang eslightads.id
                            </button>
                        </li>
                        <li role="presentation">
                            <button class="inline-flex items-center gap-2 px-6 py-3.5 !border-transparent !rounded-t-xl hover:!bg-slate-50 dark:hover:!bg-slate-800 transition-colors aria-selected:!bg-indigo-50 dark:aria-selected:!bg-indigo-500/20 aria-selected:!text-indigo-600 dark:aria-selected:!text-indigo-400" id="tutorial-styled-tab" data-tabs-target="#styled-tutorial" type="button" role="tab" aria-controls="tutorial" aria-selected="false">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path></svg>
                                Panduan Penggunaan
                            </button>
                        </li>
                    </ul>
                </div>
                
                <div id="default-styled-tab-content" class="text-slate-600 dark:text-slate-300">
                    <div class="hidden pt-2" id="styled-tentang" role="tabpanel" aria-labelledby="tentang-tab">
                        <h3 class="!text-slate-900 dark:!text-white text-xl font-bold mb-6 flex items-center gap-2">
                            eslightads.id &mdash; Menguasai Trafik & Cloaking Pintar
                        </h3>
                        
                        <details class="group mb-4 bg-slate-50 dark:bg-slate-800/30 border border-slate-100 dark:border-slate-700/50 rounded-2xl overflow-hidden transition-all duration-300" open>
                            <summary class="text-lg text-slate-800 dark:text-slate-200 flex items-center justify-between cursor-pointer list-none [&::-webkit-details-marker]:hidden p-5 hover:bg-slate-100 dark:hover:bg-slate-800/60 transition-colors">
                                <div class="flex items-center font-bold">
                                    <svg class="w-5 h-5 mr-3 text-indigo-500 dark:text-indigo-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944a11.954 11.954 0 007.834 3.055 11.036 11.036 0 00.166 2.001c0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.358.166-2.001z" clip-rule="evenodd"></path></svg> 
                                    Maksimalkan Proteksi Iklan
                                </div>
                                <svg class="w-5 h-5 text-slate-400 dark:text-slate-500 transition-transform duration-300 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </summary>
                            <div class="p-5 pt-0 border-t border-slate-100 dark:border-slate-700/50 mt-2">
                                <p class="leading-relaxed text-slate-600 dark:text-slate-300 text-sm">eslightads.id adalah sistem eksklusif berbasis WordPress yang memberikan kontrol absolut terhadap siapa yang melihat iklan di Landing Page Anda. Memanfaatkan penyaringan trafik tingkat lanjut dan <strong>stealth cloaking engine</strong>, plugin ini memblokir akses dari crawler/bot secara otomatis untuk meminimalisir segala risiko deteksi secara proaktif.</p>
                            </div>
                        </details>

                        <details class="group mb-4 bg-slate-50 dark:bg-slate-800/30 border border-slate-100 dark:border-slate-700/50 rounded-2xl overflow-hidden transition-all duration-300">
                            <summary class="text-lg text-slate-800 dark:text-slate-200 flex items-center justify-between cursor-pointer list-none [&::-webkit-details-marker]:hidden p-5 hover:bg-slate-100 dark:hover:bg-slate-800/60 transition-colors">
                                <div class="flex items-center font-bold">
                                    <svg class="w-5 h-5 mr-3 text-red-500 dark:text-red-400" fill="currentColor" viewBox="0 0 20 20"><path d="M11 17a1 1 0 001.447.894l4-2A1 1 0 0017 15V9.236a1 1 0 00-1.447-.894l-4 2a1 1 0 00-.553.894V17zM15.211 6.276a1 1 0 000-1.788l-4.764-2.382a1 1 0 00-.894 0L4.789 4.488a1 1 0 000 1.788l4.764 2.382a1 1 0 00.894 0l4.764-2.382zM4.447 8.342A1 1 0 003 9.236V15a1 1 0 00.553.894l4 2A1 1 0 009 17v-5.764a1 1 0 00-.553-.894l-4-2z"></path></svg> 
                                    Mengapa eslightads.id System?
                                </div>
                                <svg class="w-5 h-5 text-slate-400 dark:text-slate-500 transition-transform duration-300 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </summary>
                            <div class="p-5 pt-0 border-t border-slate-100 dark:border-slate-700/50 mt-2">
                                <ul class="space-y-4 text-sm text-slate-600 dark:text-slate-300">
                                    <li class="flex items-start"><svg class="w-5 h-5 text-green-500 dark:text-green-400 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <div><strong>Keamanan Tertutup Total</strong><br><span class="opacity-80">Lapisan filter ganda mengidentifikasi bot dengan sangat presisi.</span></div></li>
                                    <li class="flex items-start"><svg class="w-5 h-5 text-green-500 dark:text-green-400 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <div><strong>Bypass VPN & Proxy Anti-fraud</strong><br><span class="opacity-80">Secara cerdas memblokir ASN mencurigakan yang diisi trafik palsu.</span></div></li>
                                    <li class="flex items-start"><svg class="w-5 h-5 text-green-500 dark:text-green-400 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> <div><strong>Statistik Predator Realtime</strong><br><span class="opacity-80">Laporan mendalam atas siapa, darimana, dan jam berapa mereka datang.</span></div></li>
                                </ul>
                            </div>
                        </details>
                    </div>
                    <div class="hidden pt-2" id="styled-tutorial" role="tabpanel" aria-labelledby="tutorial-tab">
                        <div class="text-center py-10">
                            <svg class="w-16 h-16 text-slate-300 dark:text-slate-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            <h3 class="text-xl font-bold text-slate-700 dark:text-slate-300 mb-2">Dokumentasi eslightads.id Tersedia Terpisah</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm max-w-md mx-auto">Informasi cara merangkai Landing Page, menyetel filter ASN, dan monitoring logs akan disertakan via file pedoman internal perusahaan.</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: Tabs -->

        </div> <!-- /.col-span-2 -->

        <!-- ============================================== -->
        <!-- RIGHT COLUMN: Side Dashboard Area (Span 1)     -->
        <!-- ============================================== -->
        <div class="col-span-1 flex flex-col gap-6">
            
            <!-- Widget Container -->
            <div class="bg-slate-100/50 dark:bg-[#111827]/50 rounded-3xl p-5 border border-slate-200/50 dark:border-slate-800/50 flex flex-col gap-5 h-full">
                
                <h3 class="text-xs font-black uppercase tracking-widest !text-slate-400 dark:!text-slate-500 px-2 mt-2">Network Status</h3>

                <!-- Card Total LP -->
                <div class="relative overflow-hidden group bg-white dark:bg-[#1e293b] border border-slate-200 dark:border-slate-700/80 rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div class="absolute inset-0 bg-gradient-to-br from-white/40 to-transparent dark:from-white/5 opacity-50 z-0 pointer-events-none rounded-2xl"></div>
                    <div class="absolute -right-6 -bottom-6 p-4 opacity-[0.03] group-hover:opacity-10 transition-opacity transform group-hover:scale-110 pointer-events-none text-orange-500 z-0">
                        <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M6 5a2 2 0 0 1 2-2h4.157a2 2 0 0 1 1.656.879L15.249 6H19a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2v-5a3 3 0 0 0-3-3h-3.22l-1.14-1.682A3 3 0 0 0 9.157 6H6V5Z" clip-rule="evenodd"/>
                            <path fill-rule="evenodd" d="M3 9a2 2 0 0 1 2-2h4.157a2 2 0 0 1 1.656.879L12.249 10H3V9Zm0 3v7a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-7H3Z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="flex items-center gap-4 relative z-10 w-full">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-lg text-white" style="background: linear-gradient(135deg, #f97316, #ea580c);">
                            <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M6 5a2 2 0 0 1 2-2h4.157a2 2 0 0 1 1.656.879L15.249 6H19a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2v-5a3 3 0 0 0-3-3h-3.22l-1.14-1.682A3 3 0 0 0 9.157 6H6V5Z" clip-rule="evenodd"/><path fill-rule="evenodd" d="M3 9a2 2 0 0 1 2-2h4.157a2 2 0 0 1 1.656.879L12.249 10H3V9Zm0 3v7a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-7H3Z" clip-rule="evenodd"/></svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold !text-slate-500 dark:!text-slate-400 uppercase tracking-widest mb-0.5">Total LP Disusun</p>
                            <h3 class="text-3xl font-black !text-slate-800 dark:!text-white" id="total-lp-value">...</h3>
                        </div>
                    </div>
                </div>
                
                <!-- Card LP Aktif -->
                <div class="relative overflow-hidden group bg-white dark:bg-[#1e293b] border border-slate-200 dark:border-slate-700/80 rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div class="absolute inset-0 bg-gradient-to-br from-white/40 to-transparent dark:from-white/5 opacity-50 z-0 pointer-events-none rounded-2xl"></div>
                    <div class="absolute -right-6 -bottom-6 p-4 opacity-[0.03] group-hover:opacity-10 transition-opacity transform group-hover:scale-110 pointer-events-none text-emerald-500 z-0">
                         <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M4 4a2 2 0 0 0-2 2v12a2 2 0 0 0 .087.586l2.977-7.937A1 1 0 0 1 6 10h12V9a2 2 0 0 0-2-2h-4.532l-1.9-2.28A2 2 0 0 0 8.032 4H4Zm2.693 8H6.5l-3 8H18l3-8H6.693Z" clip-rule="evenodd"/></svg>
                    </div>
                    <div class="flex items-center gap-4 relative z-10 w-full">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-lg text-white" style="background: linear-gradient(135deg, #4ade80, #059669);">
                            <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M4 4a2 2 0 0 0-2 2v12a2 2 0 0 0 .087.586l2.977-7.937A1 1 0 0 1 6 10h12V9a2 2 0 0 0-2-2h-4.532l-1.9-2.28A2 2 0 0 0 8.032 4H4Zm2.693 8H6.5l-3 8H18l3-8H6.693Z" clip-rule="evenodd"/></svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold !text-slate-500 dark:!text-slate-400 uppercase tracking-widest mb-0.5">Landing Page Aktif</p>
                            <h3 class="text-3xl font-black !text-slate-800 dark:!text-white" id="active-lp-value">...</h3>
                        </div>
                    </div>
                </div>

                <!-- Card Post -->
                <div class="relative overflow-hidden group bg-white dark:bg-[#1e293b] border border-slate-200 dark:border-slate-700/80 rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div class="absolute inset-0 bg-gradient-to-br from-white/40 to-transparent dark:from-white/5 opacity-50 z-0 pointer-events-none rounded-2xl"></div>
                    <div class="absolute -right-6 -bottom-6 p-4 opacity-[0.03] group-hover:opacity-10 transition-opacity transform group-hover:scale-110 pointer-events-none text-indigo-500 z-0">
                         <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M11.403 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-6.403a3.01 3.01 0 0 1-1.743-1.612l-3.025 3.025A3 3 0 1 1 9.99 9.768l3.025-3.025A3.01 3.01 0 0 1 11.403 5Z" clip-rule="evenodd"/></svg>
                    </div>
                    <div class="flex items-center gap-4 relative z-10 w-full">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-lg text-white" style="background: linear-gradient(135deg, #60a5fa, #4f46e5);">
                             <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M11.403 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-6.403a3.01 3.01 0 0 1-1.743-1.612l-3.025 3.025A3 3 0 1 1 9.99 9.768l3.025-3.025A3.01 3.01 0 0 1 11.403 5Z" clip-rule="evenodd"/><path fill-rule="evenodd" d="M13.232 4a1 1 0 0 1 1-1H20a1 1 0 0 1 1 1v5.768a1 1 0 1 1-2 0V6.414l-6.182 6.182a1 1 0 0 1-1.414-1.414L17.586 5h-3.354a1 1 0 0 1-1-1Z" clip-rule="evenodd"/></svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold !text-slate-500 dark:!text-slate-400 uppercase tracking-widest mb-0.5">Total Post System</p>
                            <h3 class="text-3xl font-black !text-slate-800 dark:!text-white" id="total-autopost-value">...</h3>
                        </div>
                    </div>
                </div>
                
                <h3 class="text-xs font-black uppercase tracking-widest !text-slate-400 dark:!text-slate-500 px-2 mt-4">Aksi Komando</h3>

                <?php if ($license_status === 'active' && !empty($license_data)) { ?>
                <!-- START: Aksi Cepat Vertikal -->
                <div class="flex flex-col gap-3">
                    <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi-create-landing')); ?>" class="group flex items-center justify-between p-4 bg-white dark:bg-[#1e293b] border border-slate-200 dark:border-slate-700/80 rounded-2xl hover:shadow-md hover:border-green-300 dark:hover:border-green-500/50 transition-all duration-300 w-full focus:ring-4 focus:ring-green-500/20">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-xl bg-green-100 text-green-600 dark:bg-green-500/20 dark:text-green-400 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm11-4.243a1 1 0 1 0-2 0V11H7.757a1 1 0 1 0 0 2H11v3.243a1 1 0 1 0 2 0V13h3.243a1 1 0 1 0 0-2H13V7.757Z" clip-rule="evenodd"/></svg>
                            </div>
                            <span class="font-bold text-sm text-slate-700 dark:text-slate-200">Buat LP Baru</span>
                        </div>
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-green-500 transition-colors transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                    
                    <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi-laporan')); ?>" class="group flex items-center justify-between p-4 bg-white dark:bg-[#1e293b] border border-slate-200 dark:border-slate-700/80 rounded-2xl hover:shadow-md hover:border-orange-300 dark:hover:border-orange-500/50 transition-all duration-300 w-full focus:ring-4 focus:ring-orange-500/20">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 dark:bg-orange-500/20 dark:text-orange-400 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M9 7V2.221a2 2 0 0 0-.5.365L4.586 6.5a2 2 0 0 0-.365.5H9Zm2 0V2h7a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Zm-1 9a1 1 0 1 0-2 0v2a1 1 0 1 0 2 0v-2Zm2-5a1 1 0 0 1 1 1v6a1 1 0 1 1-2 0v-6a1 1 0 0 1 1-1Zm4 4a1 1 0 1 0-2 0v3a1 1 0 1 0 2 0v-3Z" clip-rule="evenodd"/></svg>
                            </div>
                            <span class="font-bold text-sm text-slate-700 dark:text-slate-200">Cek Laporan Trafik</span>
                        </div>
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-orange-500 transition-colors transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>

                    <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi-pertanyaan')); ?>" class="group flex items-center justify-between p-4 bg-white dark:bg-[#1e293b] border border-slate-200 dark:border-slate-700/80 rounded-2xl hover:shadow-md hover:border-slate-400 dark:hover:border-slate-500/50 transition-all duration-300 w-full focus:ring-4 focus:ring-slate-500/20">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 dark:bg-slate-700/50 dark:text-slate-300 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M9.586 2.586A2 2 0 0 1 11 2h2a2 2 0 0 1 2 2v.089l.473.196.063-.063a2.002 2.002 0 0 1 2.828 0l1.414 1.414a2 2 0 0 1 0 2.827l-.063.064.196.473H20a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2h-.089l-.196.473.063.063a2.002 2.002 0 0 1 0 2.828l-1.414 1.414a2 2 0 0 1-2.828 0l-.063-.063-.473.196V20a2 2 0 0 1-2 2h-2a2 2 0 0 1-2-2v-.089l-.473-.196-.063.063a2.002 2.002 0 0 1-2.828 0l-1.414-1.414a2 2 0 0 1 0-2.827l.063-.064L4.089 15H4a2 2 0 0 1-2-2v-2a2 2 0 0 1 2-2h.09l.195-.473-.063-.063a2 2 0 0 1 0-2.828l1.414-1.414a2 2 0 0 1 2.827 0l.064.063L9 4.089V4a2 2 0 0 1 .586-1.414ZM8 12a4 4 0 1 1 8 0 4 4 0 0 1-8 0Z" clip-rule="evenodd"/></svg>
                            </div>
                            <span class="font-bold text-sm text-slate-700 dark:text-slate-200">Pengaturan</span>
                        </div>
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-slate-500 transition-colors transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
                <!-- END: Aksi Cepat Vertikal -->
                <?php } ?>
            </div>
            <!-- End Widget Container -->

        </div> <!-- /.col-span-1 -->
    </div>
</div>

<style>
.custom-scrollbar::-webkit-scrollbar {
    height: 8px;
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
.dark .custom-scrollbar::-webkit-scrollbar-thumb {
    background: #475569;
}
</style>

<?php 
    include TIGERROI_PLUGIN_DIR . "admin/views/Layout/footer.php";
?>