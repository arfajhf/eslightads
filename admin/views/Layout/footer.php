<?php
/**
 * TigerROI Protected Module (AES-256)
 * Copyright (c) TigerROI
 */
?>
<footer class="bg-slate-100 border-t border-slate-200 text-slate-600 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-400 p-4 mr-5 mb-5 rounded-2xl shadow-sm transition-colors duration-300">
    <div class="flex items-center justify-center text-sm font-medium">
        <img src="<?= TIGERROI_PLUGIN_URL . 'assets/images/TigerROINoBG.png?v=' . TIGERROI_VERSION; ?>" 
             onerror="if(!this.dataset.failed){this.dataset.failed='1'; this.src='<?= TIGERROI_PLUGIN_URL . 'assets/images/TigerROI.png?v=' . TIGERROI_VERSION; ?>'; this.className='w-32 mx-2 drop-shadow-sm rounded';}" 
             alt="TigerROI" 
             class="w-32 mx-2 drop-shadow-sm invert dark:invert-0 dark:brightness-110">
        ™. All Rights Reserved.
    </div>
</footer>

<!-- Load Google Fonts explicitly -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

<style type="text/tailwindcss">
    @custom-variant dark (&:where(.dark, .dark *));
    
    #ntb-lp-builder, 
    #ntb-lp-builder * {
        font-family: 'Plus Jakarta Sans', sans-serif !important;
    }
    
    /* Utility to hide ugly WP borders */
    #ntb-lp-builder .postbox {
        border: none !important;
        box-shadow: none !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const rootElement = document.getElementById('ntb-lp-builder');
    if (!rootElement) return;

    const themeToggleBtn = document.getElementById('theme-toggle');
    const darkIcon = document.getElementById('theme-toggle-dark-icon');
    const lightIcon = document.getElementById('theme-toggle-light-icon');

    // Cek preferensi user saat inisialisasi
    const initTheme = () => {
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            rootElement.classList.add('dark');
            if (lightIcon) lightIcon.classList.remove('hidden');
        } else {
            rootElement.classList.remove('dark');
            if (darkIcon) darkIcon.classList.remove('hidden');
        }
    };

    initTheme();

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            // Toggle icons
            darkIcon.classList.toggle('hidden');
            lightIcon.classList.toggle('hidden');

            // Set preferensi
            if (localStorage.getItem('color-theme')) {
                if (localStorage.getItem('color-theme') === 'light') {
                    rootElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                } else {
                    rootElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                }
            } else {
                if (rootElement.classList.contains('dark')) {
                    rootElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                } else {
                    rootElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                }
            }
        });
    }
});
</script>