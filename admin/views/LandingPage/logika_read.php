<?php
    // Mulai dari direktori file ini berada
    $current_dir = __DIR__;
    $wp_load_path = false;

    // Terus naik ke direktori atas sampai menemukan wp-load.php
    while (!$wp_load_path) {
        // Cek apakah wp-load.php ada di direktori saat ini
        if (file_exists($current_dir . '/wp-load.php')) {
            $wp_load_path = $current_dir . '/wp-load.php';
            break; // Ditemukan, keluar dari loop
        }

        // Jika direktori saat ini sudah paling atas (root), hentikan pencarian
        if ($current_dir === dirname($current_dir)) {
            break; // Gagal menemukan, keluar dari loop
        }

        // Kalau belum ketemu, naik satu tingkat direktori
        $current_dir = dirname($current_dir);
    }

    // Jika wp-load.php berhasil ditemukan, muat filenya
    if ($wp_load_path) {
        require_once($wp_load_path);
        // Sekarang lo bisa pakai semua fungsi WordPress
    } else {
        // Jika tidak ditemukan, matikan skrip dengan pesan error
        die('Gagal menemukan file wp-load.php. Pastikan skrip ini ada di dalam instalasi WordPress.');
    }

    // Pengecekan tambahan (opsional, karena die() di atas sudah cukup)
    if (!defined('ABSPATH')) {
        die('Gagal memuat environment WordPress.');
    }

    global $wpdb;

    // Siapkan variabel untuk menampung hasil. Inisialisasi sebagai null atau array kosong.
    $landing_page = null;
    $landing_pages = [];

    $id = isset($_GET['id']) ? absint($_GET['id']) : 0;
    $table_name = $wpdb->prefix . TIGERROI_DB_PREFIX . 'landings';


    if ($id > 0) {
        // --- LOGIKA UNTUK MENGAMBIL SATU DATA BERDASARKAN ID ---
        $query = $wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $id);
        // Hasilnya langsung dimasukkan ke variabel $landing_page
        $data = $wpdb->get_row($query, ARRAY_A);
    } else {
        // --- LOGIKA UNTUK MENGAMBIL SEMUA DATA ---
        // Hasilnya langsung dimasukkan ke variabel $data
        $data = $wpdb->get_results("SELECT * FROM $table_name ORDER BY id DESC", ARRAY_A);
    }

    // Cek jika ada error query terakhir
    if ($wpdb->last_error) {
        // Tampilkan pesan error dengan aman
        echo '<p style="color: red;">Database Error: ' . esc_html($wpdb->last_error) . '</p>';
    }

    $home = home_url();
?>