<?php
// =========================================================================
// FILE: tigerroi/admin/views/Settings/tigerroi-settings.php
// FUNGSI: Menampilkan form pengaturan global.
// =========================================================================

$plugin = TigerROI_Helpers::get_settings();
$plugin_name  = $plugin['plugin_name'] ?? 'eslightads.id';
// Memuat logika, aset, dan persiapan variabel
include_once "add_action_settings.php";
?>

<div class="wrap bg-slate-50 text-slate-900 min-h-screen dark:bg-[#020617] dark:text-slate-200 transition-colors duration-300" id="ntb-lp-builder" style="margin: 0px 0px 0px -20px; padding-bottom: 2rem;">
    <?php include TIGERROI_PLUGIN_DIR . "admin/views/Layout/navbar.php"; ?>

    <!-- Main Content Panel -->
    <div class="bg-white text-slate-800 border-2 border-slate-200/60 rounded-2xl p-6 lg:p-8 mt-4 mx-5 lg:mx-auto max-w-[1400px] w-full shadow-sm dark:bg-[#0f172a] dark:text-slate-200 dark:border-slate-800/80 transition-colors duration-300">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 transition-all duration-500" id="settings-left-col">
                <div class="mb-4 border-b border-slate-200 dark:border-slate-700">
                    <ul class="flex flex-wrap items-center gap-2 text-sm font-medium text-center w-full pb-2" id="settings-tab" data-tabs-toggle="#settings-tab-content" role="tablist">
                        <li role="presentation">
                            <button class="inline-flex items-center px-4 py-2.5 rounded-xl transition-all duration-200" id="iklan-tab" data-tabs-target="#iklan" type="button" role="tab" aria-controls="iklan" aria-selected="true"><svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg> Pengaturan Iklan</button>
                        </li>
                        <li role="presentation">
                            <button class="inline-flex items-center px-4 py-2.5 rounded-xl transition-all duration-200" id="advance-tab" data-tabs-target="#advance" type="button" role="tab" aria-controls="advance" aria-selected="false"><svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> Advance</button>
                        </li>
                        <li role="presentation">
                            <button class="inline-flex items-center px-4 py-2.5 rounded-xl transition-all duration-200" id="header-footer-tab" data-tabs-target="#header-footer" type="button" role="tab" aria-controls="header-footer" aria-selected="false"><svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg> Header & Footer</button>
                        </li>
                        <li role="presentation">
                            <button class="inline-flex items-center px-4 py-2.5 rounded-xl transition-all duration-200" id="plugin-tab" data-tabs-target="#plugin" type="button" role="tab" aria-controls="plugin" aria-selected="false"><svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg> Plugin</button>
                        </li>
                         <li role="presentation">
                            <button class="inline-flex items-center px-4 py-2.5 rounded-xl transition-all duration-200" id="keamanan-tab" data-tabs-target="#keamanan" type="button" role="tab" aria-controls="keamanan" aria-selected="false"><svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg> Keamanan</button>
                        </li>
                        <li role="presentation">
                            <button class="inline-flex items-center px-4 py-2.5 rounded-xl transition-all duration-200" id="optimasi-tab" data-tabs-target="#optimasi" type="button" role="tab" aria-controls="optimasi" aria-selected="false"><svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg> Optimasi</button>
                        </li>
                        <li role="presentation">
                            <button class="inline-flex items-center px-4 py-2.5 rounded-xl transition-all duration-200" id="cmp-tab" data-tabs-target="#cmp" type="button" role="tab" aria-controls="cmp" aria-selected="false"><svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> CMP</button>
                        </li>
                        <li role="presentation">
                            <button class="inline-flex items-center px-4 py-2.5 rounded-xl transition-all duration-200" id="alert-tab" data-tabs-target="#alert" type="button" role="tab" aria-controls="alert" aria-selected="false"><svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg> Alert</button>
                        </li>
                        <li role="presentation" class="lg:ml-auto">
                            <button id="toggle-preview-btn" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl transition-all duration-200 text-slate-500 hover:text-slate-800 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700">
                                <svg id="icon-hide" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                                <svg id="icon-show" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                <span id="text-preview">Sembunyikan Preview</span>
                            </button>
                        </li>
                    </ul>
                </div>
                <div id="settings-tab-content" class="">
                    <div class="hidden p-4 rounded-lg" id="iklan" role="tabpanel" aria-labelledby="iklan-tab">
                        <?php include "ads_settings.php"; ?>
                    </div>
                    <div class="hidden p-4 rounded-lg" id="advance" role="tabpanel" aria-labelledby="advance-tab">
                         <?php include "advance_settings.php"; ?>
                    </div>
                    <div class="hidden p-4 rounded-lg" id="header-footer" role="tabpanel" aria-labelledby="header-footer-tab">
                        <?php include "header_footer.php"; ?>
                    </div>
                    <div class="hidden p-4 rounded-lg" id="plugin" role="tabpanel" aria-labelledby="plugin-tab">
                        <?php include "plugin_settings.php"; ?>
                    </div>
                    <div class="hidden p-4 rounded-lg" id="keamanan" role="tabpanel" aria-labelledby="keamanan-tab">
                        <?php include "security_settings.php"; ?>
                    </div>
                    <div class="hidden p-4 rounded-lg" id="optimasi" role="tabpanel" aria-labelledby="optimasi-tab">
                        <?php include "optimization_settings.php"; ?>
                    </div>
                    <div class="hidden p-4 rounded-lg" id="cmp" role="tabpanel" aria-labelledby="cmp-tab">
                        <?php include "cmp_settings.php"; ?>
                    </div>
                    <div class="hidden p-4 rounded-lg" id="alert" role="tabpanel" aria-labelledby="alert-tab">
                        <?php include "alert_settings.php"; ?>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1 transition-all duration-500 overflow-hidden transform origin-right" id="settings-right-col">
                <div class="sticky top-10">
                    <div class="ntb-mobile-preview">
                        <div class="ntb-mobile-header">
                            <span class="time">11:39 AM</span>
                            <div class="notch"></div>
                            <div class="status-icons">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-reception-4" viewBox="0 0 16 16"><path d="M0 11.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-2zm4-3a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5v5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-5zm4-3a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-8zm4-3a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5v11a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-11z"/></svg>
                                <span>5G</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-battery-full" viewBox="0 0 16 16"><path d="M2 6h10v4H2V6z"/><path d="M2 4a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H2zm13 1a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-1v-4h1z"/></svg>
                            </div>
                        </div>
                        <div class="ntb-mobile-screen"><iframe id="ad-preview-iframe" src="about:blank" style="width: 100%; height: 100%; border: none;"></iframe></div>
                        <div class="ntb-mobile-footer">
                            <div class="ntb-address-bar">
                                <span>Aa</span>
                                <div class="url-text"><span class="dashicons dashicons-lock"></span> www.example.com</div>
                                <span class="dashicons dashicons-image-rotate"></span>
                            </div>
                            <div class="ntb-nav-buttons">
                                <span class="dashicons dashicons-arrow-left-alt2"></span>
                                <span class="dashicons dashicons-arrow-right-alt2"></span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-box-arrow-up" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M3.5 6a.5.5 0 0 0-.5.5v8a.5.5 0 0 0 .5.5h9a.5.5 0 0 0 .5-.5v-8a.5.5 0 0 0-.5-.5h-2a.5.5 0 0 1 0-1h2A1.5 1.5 0 0 1 14 6.5v8a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 14.5v-8A1.5 1.5 0 0 1 3.5 5h2a.5.5 0 0 1 0 1h-2z"/><path fill-rule="evenodd" d="M7.646.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708L8.5 1.707V10.5a.5.5 0 0 1-1 0V1.707L5.354 3.854a.5.5 0 1 1-.708-.708l3-3z"/></svg>
                                <span class="dashicons dashicons-book-alt"></span>
                                <span class="dashicons dashicons-images-alt"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// JavaScript untuk mengaktifkan fungsionalitas tab
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('[data-tabs-target]');
    const tabContents = document.querySelectorAll('[role="tabpanel"]');

    // Set tab aktif awal
    const activeTabId = getQueryParam('tab_id') ?? 'iklan';
    document.getElementById(activeTabId).classList.remove('hidden');
    document.getElementById(activeTabId + '-tab').setAttribute('aria-selected', 'true');

    tabs.forEach(tab => {
        tab.addEventListener('click', function () {
            const target = document.querySelector(tab.dataset.tabsTarget);

            const targetValue = tab.getAttribute('aria-controls');
            // Sembunyikan semua konten tab
            tabContents.forEach(tc => {
                tc.classList.add('hidden');
            });

            // Reset semua style tab
            tabs.forEach(t => {
                t.setAttribute('aria-selected', 'false');
            });

            // Tampilkan konten tab yang diklik dan set style aktif
            target.classList.remove('hidden');
            setQueryParam('tab_id', targetValue);
            tab.setAttribute('aria-selected', 'true');
        });
    });
});
function getQueryParam(param) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
}

function setQueryParam(param, value) {
    const urlParams = new URLSearchParams(window.location.search);
    urlParams.set(param, value);
    window.history.replaceState({}, '', `${window.location.pathname}?${urlParams}`);
}

// Logic untuk Toggle Android Preview
const toggleBtn = document.getElementById('toggle-preview-btn');
const leftCol = document.getElementById('settings-left-col');
const rightCol = document.getElementById('settings-right-col');
const iconHide = document.getElementById('icon-hide');
const iconShow = document.getElementById('icon-show');
const textPreview = document.getElementById('text-preview');

if(toggleBtn && leftCol && rightCol) {
    let previewHidden = localStorage.getItem('ntb-preview-hidden') === 'true';

    const updatePreviewState = () => {
        if (previewHidden) {
            // Sembunyikan kolom kanan (delay via opacity/scale jika perlu, tapi hidden lebih instant)
            rightCol.classList.add('hidden');
            // Ekspansi kolom kiri jadi full
            leftCol.classList.remove('lg:col-span-2');
            leftCol.classList.add('lg:col-span-3');
            
            iconHide.classList.add('hidden');
            iconShow.classList.remove('hidden');
            textPreview.innerText = 'Tampilkan Preview';
        } else {
            // Munculkan kolom kanan
            rightCol.classList.remove('hidden');
            // Kecilkan kolom kiri
            leftCol.classList.remove('lg:col-span-3');
            leftCol.classList.add('lg:col-span-2');

            iconHide.classList.remove('hidden');
            iconShow.classList.add('hidden');
            textPreview.innerText = 'Sembunyikan Preview';
        }
    }

    // Set state awal
    updatePreviewState();

    toggleBtn.addEventListener('click', () => {
        previewHidden = !previewHidden;
        localStorage.setItem('ntb-preview-hidden', previewHidden);
        updatePreviewState();
    });
}
</script>

<style>
/* CSS untuk pratinjau mobile (dari file stylesheets.php Anda) */
.ntb-mobile-preview{width:300px;height:615px;background:#fff;border:8px solid #111;border-radius:40px;box-shadow:0 10px 30px rgba(0,0,0,.2);margin:0 auto;display:flex;flex-direction:column}.ntb-mobile-header{display:flex;justify-content:space-between;align-items:center;padding:8px 20px;color:#111;position:relative;background-color:#fff;border-top-left-radius:32px;border-top-right-radius:32px}.ntb-mobile-header .time{font-weight:600;font-size:14px}.ntb-mobile-header .notch{position:absolute;top:0;left:50%;transform:translateX(-50%);width:120px;height:25px;background:#111;border-bottom-left-radius:15px;border-bottom-right-radius:15px}.ntb-mobile-header .status-icons{display:flex;align-items:center;gap:5px;font-size:12px}.ntb-mobile-screen{background:#000;flex-grow:1}.ntb-mobile-footer{background-color:#f0f0f1;padding:8px 12px 15px;border-bottom-left-radius:32px;border-bottom-right-radius:32px}.ntb-address-bar{background-color:#e1e1e1;border-radius:8px;padding:5px 10px;display:flex;align-items:center;justify-content:space-between;font-size:13px}.ntb-address-bar .url-text{color:#333;font-weight:500;display:flex;align-items:center;gap:4px}.ntb-address-bar .url-text .dashicons{font-size:14px}.ntb-nav-buttons{display:flex;justify-content:space-around;padding-top:15px;color:#007aff;font-size:22px}.ntb-nav-buttons .dashicons{font-size:24px;height:auto;width:auto}.ntb-nav-buttons .bi-box-arrow-up{font-size:20px}
/* Custom styles for active/inactive tabs */
#settings-tab button[aria-selected="true"] {
    background-color: #4f46e5; /* indigo-600 */
    color: #ffffff;
    box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);
}
.dark #settings-tab button[aria-selected="true"] {
    background-color: #6366f1; /* indigo-500 */
    color: #ffffff;
    box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.2);
}

#settings-tab button[aria-selected="false"] {
    background-color: transparent;
    color: #64748b; /* slate-500 */
}
.dark #settings-tab button[aria-selected="false"] {
    background-color: transparent;
    color: #94a3b8; /* slate-400 */
}

#settings-tab button[aria-selected="false"]:hover {
    background-color: #f1f5f9; /* slate-100 */
    color: #334155; /* slate-700 */
}
.dark #settings-tab button[aria-selected="false"]:hover {
    background-color: rgba(30, 41, 59, 1); /* slate-800 */
    color: #e2e8f0; /* slate-200 */
}

</style>

<?php
    include TIGERROI_PLUGIN_DIR . "admin/views/Layout/footer.php";
?>