<?php
/**
 * Partial pemutar video bersama untuk semua template display.
 *
 * SATU-SATUNYA sumber markup <video id="videoplayer"> — ubah di sini untuk
 * memengaruhi seluruh template, bukan 15 file terpisah.
 *
 * ABR-aware (backward compatible):
 *  - URL progresif (.webm/.mp4)  -> `src` dipasang langsung seperti biasa.
 *  - URL manifest HLS (.m3u8)    -> `src` DITAHAN; disematkan sebagai
 *    `data-hls-src`. Bootstrap di footer-script.php yang memutuskan:
 *    native HLS (Safari/iOS) atau hls.js (browser lain).
 *
 * Selama landing `video_urls` masih berisi .webm, jalur HLS dorman total —
 * perilaku identik dengan sebelum ABR.
 *
 * Variabel yang tersedia: $this (TigerROI_Landing_Manager), karena partial
 * di-include di dalam scope method includeTemplateFile().
 */
if (!defined('ABSPATH')) {
    exit;
}

$tgr_video_url = $this->getRandomVideoUrl();

// Tanpa video terkonfigurasi -> jangan render elemen sama sekali (pertahankan
// guard lama: template yang tidak punya video tidak menampilkan player kosong).
if (empty($tgr_video_url)) {
    return;
}

$tgr_poster = $this->getRandomPosterImage()['url'] ?? '';

// Deteksi manifest HLS berdasarkan ekstensi path (abaikan query string).
$tgr_video_path = parse_url($tgr_video_url, PHP_URL_PATH) ?? $tgr_video_url;
$tgr_is_hls = (bool) preg_match('/\.m3u8$/i', (string) $tgr_video_path);

// Untuk HLS: hangatkan koneksi ke host aset + preload manifest master SEJAK
// parsing body. Tanpa `src` di markup, preload scanner tidak punya apa pun untuk
// diambil dan loading baru mulai saat footer-script.php mem-bootstrap hls.js di
// akhir body. `preconnect` menyelesaikan DNS/TLS lebih awal (menghangatkan
// koneksi untuk SELURUH walk segmen: master -> variant -> init -> segmen), dan
// `preload` manifest memangkas satu RTT dari rantai serial itu. crossorigin
// dicocokkan dengan fetch CORS milik hls.js agar preload benar-benar dipakai
// ulang (host aset beda origin dari LP).
if ($tgr_is_hls) {
    $tgr_video_scheme = parse_url($tgr_video_url, PHP_URL_SCHEME);
    $tgr_video_host   = parse_url($tgr_video_url, PHP_URL_HOST);
    if ($tgr_video_scheme && $tgr_video_host) {
        printf(
            '<link rel="preconnect" href="%s" crossorigin>' . "\n",
            esc_url($tgr_video_scheme . '://' . $tgr_video_host)
        );
    }
    printf(
        '<link rel="preload" href="%s" as="fetch" crossorigin="anonymous">' . "\n",
        esc_url($tgr_video_url)
    );
}
?>
<video id="videoplayer" autoplay loop muted playsinline webkit-playsinline disablepictureinpicture<?php
    if ($tgr_is_hls) {
        echo ' data-hls-src="' . esc_url($tgr_video_url) . '"';
    } else {
        echo ' src="' . esc_url($tgr_video_url) . '"';
    }
?> poster="<?= esc_url($tgr_poster); ?>" style="width: 100%; max-width: 100%; aspect-ratio: 16 / 9; object-fit: cover;"></video>
