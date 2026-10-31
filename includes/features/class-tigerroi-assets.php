<?php
// Prevent direct access to this file
if (!defined('ABSPATH')) {
    exit;
}

class TigerROI_Assets {
    public function __construct() {
        // Gunakan satu hook standar untuk semua aset di area admin.
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
    }

    public function enqueue_admin_assets($hook_suffix) {
        if ('plugins.php' === $hook_suffix) {
            wp_enqueue_style(
                'tigerroi-deactivation-style',
                TIGERROI_PLUGIN_URL . 'admin/css/deactivation-styles.css',
                [],
                TIGERROI_VERSION // Gunakan versi plugin untuk cache busting
            );

            wp_enqueue_script(
                'tigerroi-deactivation-script',
                TIGERROI_PLUGIN_URL . 'admin/js/deactivation-notice.js',
                ['jquery'],
                TIGERROI_VERSION,
                true // Muat di footer
            );
        }

        $screen = get_current_screen();
        error_log('[DEBUG] SCREEN ID:'. $screen->id);
        if ($screen && strpos($screen->id, 'tigerroi') !== false) {
            // Memuat TailwindCSS dan Font Awesome dari CDN
            // #CSS
            wp_enqueue_style(
                'flowbite',
                'https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css',
                [],
                '4'
            );
            wp_enqueue_style(
                'font-awesome',
                'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css',
                [],
                '6.4.2'
            );
            wp_enqueue_style(
                'simple-datatables',
                'https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css',
                [],
                '6'
            );
            wp_enqueue_style(
                'jquery-ui',
                'https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css',
                [],
                '6'
            );
            wp_enqueue_style(
                'dataTables',
                'https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css',
                [],
                '6'
            );
            // select2
            wp_enqueue_style(
                'select2-css',
                'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css',
                [],
                '4.1.0'
            );
            // #Javascript
            wp_enqueue_script(
                'tailwind',
                'https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4',
                [],
                '4.1.0',
                true
            );
            wp_enqueue_script(
                'flowbite',
                'https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js',
                [],
                '4',
                true
            );
            wp_enqueue_script(
                'simple-datatables',
                'https://cdn.jsdelivr.net/npm/simple-datatables@9.0.3',
                [],
                '9.0.3',
                true
            );
            wp_enqueue_script(
                'select2-js',
                'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js',
                ['jquery'],
                '4.1.0',
                true
            );

            wp_enqueue_script(
                'jquery',
                'https://code.jquery.com/jquery-3.6.0.min.js', // Gunakan versi terbaru
                [],
                '3.6.0',
                true
            );
            wp_enqueue_script(
                'jquery-ui.min',
                'https://code.jquery.com/ui/1.13.2/jquery-ui.min.js', // Gunakan versi terbaru
                [],
                '1.13.2',
                true
            );
            wp_enqueue_script(
                'jquery.dataTables',
                'https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js', // Gunakan versi terbaru
                [],
                '1.13.6',
                true
            );

            wp_register_style(
                'tigerroi-admin-global',
                false
            );
            wp_enqueue_style('tigerroi-admin-global');

            $custom_css = '
                .select2-container {
                    width: 100% !important;
                }

                .wp-core-ui select,
                select {
                    max-width: none !important;
                }
            ';

            wp_add_inline_style('tigerroi-admin-global', $custom_css);
        }

        if ($screen && strpos($screen->id, 'tigerroi-maintenance') !== false) {
            // monaco editor
            wp_enqueue_script(
                'monaco-loader',
                'https://cdn.jsdelivr.net/npm/monaco-editor@0.49.0/min/vs/loader.js', // Gunakan versi terbaru
                [],
                '0.49.0',
                true
            );

            $inline_script = "
                require.config({ paths: { 'vs': 'https://cdn.jsdelivr.net/npm/monaco-editor@0.49.0/min/vs' }});
                require(['vs/editor/editor.main'], function() {
                    // Editor siap digunakan setelah ini.
                    // Kita bisa menandai bahwa monaco sudah siap.
                    document.body.classList.add('monaco-editor-ready');
                });
            ";
            wp_add_inline_script('monaco-loader', $inline_script);
        }
    }
}