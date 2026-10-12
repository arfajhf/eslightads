<?php
/**
 * =========================================================================
 * FILE: includes/config.php
 * FUNGSI: Pusat semua konfigurasi DEFAULT untuk sistem Auto Post.
 * =========================================================================
 */

$autoPostConfig = [];

// --- [PENGATURAN API AI] ---
// Dikosongkan karena API Key akan diinput dari form. Ini hanya sebagai contoh format.
$autoPostConfig['api_keys'] = [];

// Model AI default yang akan digunakan jika tidak ada input dari form
// [BARU] Tambahkan model default untuk setiap provider
$autoPostConfig['ai_models'] = [
    'gemini' => 'gemini-1.5-flash',
    'openai' => 'gpt-3.5-turbo',
    'claude' => 'claude-3-haiku-20240307',
    'groq'   => 'llama3-8b-8192'
];

// Pengaturan teknis API (akan digunakan jika tidak di-override dari form)
$autoPostConfig['api_settings'] = [
    'max_retries' => 3,    // Jumlah percobaan ulang jika AI gagal
    'timeout'     => 120,  // Waktu tunggu maksimal (detik)
    'delay'       => 5     // Jeda default antar post (detik)
];


// --- [PENGATURAN ARTIKEL] ---
$autoPostConfig['article_defaults'] = [
    'bahasa'            => 'inggris', // Opsi: 'indonesia', 'inggris', 'spanyol', dll.
    'gaya_bahasa'       => 'Bahasa Santai Resmi',
    'kedalaman_artikel' => 'Oasis of knowledge (L4)',
    'status_artikel'    => 'draft', // Opsi: 'publish', 'draft', 'pending'
    'rotasi_api'        => 'acak'   // Opsi: 'acak' atau 'urut'
];


// --- [PENGATURAN GAMBAR] ---
$autoPostConfig['image_settings'] = [
    'generate_image' => false, // Defaultnya gambar tidak dibuat, di-override oleh toggle di form
    
    // Opsi untuk Bing Image Scraper
    'bing_scraper' => [
        'alt_query'  => true, // Terjemahkan keyword ke Inggris untuk hasil lebih baik?
        'verify'     => true, // Verifikasi gambar (apakah valid dan ukurannya pas)?
        'compress'   => true, // Kompres gambar lewat CDN i.wp.com?
        'min_width'  => 800,  // Lebar minimal gambar (pixel)
        'max_trials' => 3     // Maksimal percobaan scrape per keyword
    ],

    // Opsi jika mau pakai sumber gambar kustom
    'custom_source' => [
        'enabled' => false, // Set `true` untuk memakai gambar dari list di bawah ini
        'content' => [
            ['https://url.gambar/satu.jpg', 'Deskripsi gambar satu'],
            ['https://url.gambar/dua.jpg', 'Deskripsi gambar dua'],
        ]
    ]
];


// --- [PENGATURAN WORDPRESS] ---
// Biarkan 0 untuk menggunakan setingan default dari WordPress
$autoPostConfig['wordpress_defaults'] = [
    'default_author_id'   => 0,
    'default_category_id' => 0 
];