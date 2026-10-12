<?php
/**
* =========================================================================
* FILE: includes/article-generator.php (Optimized High-Quality Version)
* FUNGSI: Mengelola pembuatan konten artikel lengkap dengan satu panggilan API
* yang meniru alur multi-langkah untuk hasil berkualitas tinggi.
* =========================================================================
*/

require_once __DIR__ . '/ai-client.php';
require_once __DIR__ . '/image-generator-bing.php';
require_once __DIR__ . '/job-store.php';

if (!function_exists('generate_article_content_pro')) {
    function generate_article_content_pro($keyword, $current_api_key, $bahasa, $gaya_bahasa, $kedalaman, $custom_prompt, &$logs, $autoPostConfig)
    {
        // JANGAN reset $logs bila berupa TigerROI_AutoPost_JobLog — instance itu
        // yang menulis-tembus log progresif ke tabel job.
        if (!is_array($logs) && !($logs instanceof ArrayObject)) $logs = [];

        $logs[] = "🚀 Memulai generate_article_content_pro() untuk keyword '{$keyword}'.";

        $prompt = get_high_quality_prompt($keyword, $bahasa, $gaya_bahasa, $kedalaman, $current_api_key);
        error_log("[AI-PROMPT] Preparing high-quality prompt for '{$keyword}'.");

        tigerroi_autopost_stage($logs, 'ai_request');
        $response = call_generative_ai($prompt, $current_api_key, $logs, $autoPostConfig);
        tigerroi_autopost_stage($logs, 'ai_parsing');

        if (empty($response)) {
            $logs[] = "❌ AI tidak mengembalikan respons untuk '{$keyword}'.";
            error_log("[AI-ERROR] Empty response untuk '{$keyword}'.");
            return null;
        }

        // Ekstrak JSON dari respons AI secara robust
        // Tangani: ```json ... ```, ``` ... ```, atau JSON langsung
        $clean_json = $response;
        if (preg_match('/```(?:json)?\s*([\s\S]*?)\s*```/i', $response, $m)) {
            $clean_json = $m[1];
        } elseif (preg_match('/(\{[\s\S]*\})/s', $response, $m)) {
            // Ambil substring dari { pertama sampai } terakhir
            $clean_json = $m[1];
        }

        $article = json_decode(trim($clean_json), true);

        // Validasi JSON
        if (json_last_error() !== JSON_ERROR_NONE || empty($article['judul']) || empty($article['konten'])) {
            $err = json_last_error_msg();
            $logs[] = "❌ JSON gagal di-parse: {$err}. Cuplikan respons: " . mb_substr($clean_json, 0, 200);
            error_log("[AI-ERROR] Gagal parsing JSON untuk '{$keyword}': {$err}. Raw: " . mb_substr($clean_json, 0, 500));
            return null;
        }

        $logs[] = "✅ JSON valid. Lanjut ke tahap post-processing...";
        error_log("[AI-RESULT] Article decoded successfully for '{$keyword}'.");

        // Perbaiki SEO Title
        if (!preg_match('/^' . preg_quote(strtolower($keyword), '/') . '/i', strtolower($article['judul']))) {
            $article['judul'] = ucfirst($keyword) . ': ' . $article['judul'];
            error_log("🪄 SEO Title auto-fixed: Keyword '{$keyword}' ditambahkan di awal judul.");
        }

        // Auto generate Table of Contents
        preg_match_all('/<h2>(.*?)<\/h2>/', $article['konten'], $matches);
        if (!empty($matches[1])) {
            if (is_plugin_active('easy-table-of-contents/easy-table-of-contents.php')) {
                $toc = '[ez-toc]'; // ez-toc short-code
                $article['konten'] = preg_replace('/(<\/p>)/', '$1' . $toc, $article['konten'], 1);
                error_log("📑 Easy TOC aktif, shortcode disisipkan otomatis.");
            }
        }

        // Tambahin minimal 1 gambar (auto ALT)
        /* $alt = !empty($article['alt']) ? esc_attr($article['alt']) : $keyword; */
        /* $options = [ */
        /*     'max_trials' => 3, */
        /*     'compress'   => true, */
        /*     'verify'     => true, */
        /*     'min_width'  => 700, */
        /* ]; */
        /**/
        /* $bing_images = grabImageUrlsAndDescriptions($keyword, $options, $logs); */
        /* if (!empty($bing_images)) { */
        /*     $chosen = $bing_images[array_rand(array_slice($bing_images, 1))] ?? $bing_images[0]; */
        /*     $image_url = esc_url($chosen['url']); */
        /*     /* $alt = esc_attr($chosen['desc'] ?: $keyword); */
        /**/
        /*     // Optional: upload ke media library */
        /*     $attach_id = upload_image_from_url($alt, 0, $alt, $logs); */
        /*     if (!is_wp_error($attach_id)) { */
        /*         $uploaded_url = wp_get_attachment_url($attach_id); */
        /*         $image_url = $uploaded_url ?: $image_url; */
        /*         error_log("📸 Gambar dari Bing berhasil diunggah ke Media Library."); */
        /*     } else { */
        /*         error_log("⚠️ Upload gambar gagal, pakai URL asli dari Bing."); */
        /*     } */
        /**/
        /*     $img = '<figure style="margin:24px 0;text-align:center;"> */
        /*                 <img src="' . $image_url . '" alt="' . $alt . '" style="border-radius:10px;max-width:100%;height:auto;"> */
        /*                 <figcaption style="font-size:13px;color:#6b7280;">Image: ' . ucfirst($alt) . '</figcaption> */
        /*             </figure>'; */
        /* } else { */
        /*     error_log("❌ Tidak ada gambar valid dari Bing, lewati image injection."); */
        /*     $img = ''; */
        /* } */
        /* // sisipin setelah H2 pertama */
        /* if (!empty($img)) { */
        /*     $article['konten'] = preg_replace('/(<h2[^>]*>.*?<\/h2>)/', '$1' . $img, $article['konten'], 1); */
        /*     error_log("🖼️ Gambar otomatis ditambahkan dengan alt='{$alt}'."); */
        /* } */

        // Sanitasi slug
        $slug = sanitize_title($article['slug'] ?? $keyword);
        $article['slug'] = strtolower($slug);
        error_log("🧹 Slug distandarisasi jadi '{$slug}'.");

        // Format konten untuk WordPress
        $article['konten'] = auto_split_long_paragraphs($article['konten']);
        /* $article['konten'] = auto_boost_keyword_density($article['konten'], $keyword, 1.0); */
        $article['konten'] = wpautop($article['konten']);
        $article['konten'] = force_balance_tags($article['konten']);
        error_log("✅ Konten final diformat dan siap untuk disimpan.");

        error_log("[AI-SUCCESS] Artikel '{$article['judul']}' berhasil diproses. Total kata: " . str_word_count(strip_tags($article['konten'])));

        return $article;
    }
}

if (!function_exists('get_high_quality_prompt')) {
    function get_high_quality_prompt($keyword, $bahasa, $gaya_bahasa, $kedalaman, $current_api_key) {
        // Determine article length and complexity based on 'kedalaman'
        $outline_points = 5; // Default
        if (str_contains($kedalaman, 'L4') || str_contains($kedalaman, 'indepth')) {
            $outline_points = 7;
        } elseif (str_contains($kedalaman, 'L5') || str_contains($kedalaman, 'oasis')) {
            $outline_points = 10;
        }

        $provider = get_api_provider($current_api_key);
        if ($provider === 'openai') {
            $wordCount = 50000;
            $wordCountMax = 85000;
        } else {
            $wordCount = 2000;
            $wordCountMax = 6000;
        }

        error_log('Using provider: '. $provider. ' wordCount: '. $wordCount. ' wordCountMax: '. $wordCountMax);
        return "
        Anda adalah seorang penulis konten SEO ahli dan jurnalis riset bahasa '{$bahasa}'. Tugas Anda adalah melakukan riset mendalam tentang topik yang diberikan dan kemudian menulis sebuah artikel yang komprehensif, faktual, dan terstruktur dengan baik.

        **Instruksi Proses Berpikir (Lakukan ini secara internal):**
        1.  **PANJANG ARTIKEL**: MINIMAL {$wordCount} - {$wordCountMax} KATA.
        2.  **Analisis Topik Utama**: Pahami topik utama: '{$keyword}'.
        3.  **Buat Outline**: Buat kerangka artikel yang detail dengan minimal {$outline_points} poin utama (subjudul H2). Untuk setiap poin utama, tentukan 2-3 sub-poin (subjudul H3) yang akan dibahas.
        4.  **Tulis Intro**: Tulis paragraf pembuka yang menarik dan informatif dalam bahasa '{$bahasa}' dengan gaya penulisan '{$gaya_bahasa}'. Wajib: Maksimal 50 - 60 Kata.
        5.  **Kembangkan Isi**: Tulis konten untuk setiap poin dalam outline. Gunakan HTML untuk format: `<h2>` untuk judul utama, `<h3>` untuk sub-judul, `<ul>` dan `<li>` untuk daftar, dan `<blockquote>` untuk kutipan. Pastikan kontennya mendalam dan akurat.
        6.  **Buat FAQ**: Buat bagian FAQ dengan 3-5 pertanyaan relevan, format dengan `<p><strong>Pertanyaan?</strong></p><p>Jawaban.</p>`.
        7.  **Tulis Outro**: Tulis paragraf kesimpulan yang merangkum poin-poin utama.
        8.  **Saran Tag & Kategori**: Berdasarkan konten, sarankan 4-5 tag SEO yang relevan dan satu kategori utama yang paling sesuai.

        **PENTING**: Anda WAJIB menulis hingga minimal {$wordCount} kata. Jika Anda merasa jawaban sudah selesai sebelum mencapai panjang tersebut, LANJUTKAN MENULIS secara otomatis sampai tuntas. Jangan akhiri respons sebelum batas tercapai.

        **Output Akhir (Sangat Penting):**
        1. **JUDUL ARTIKEL**: Perhatikan poin-poin berikut:
          - Harus Relevan Dengan Keyword: '{$keyword}'. Harus Mengandung Angka Dan SEO Friendly. Maksimal: 8-10 Kata
          - Wajib: Focus Keyword Harus Muncul Di Awal Judul SEO.
          - The Title must contain a power word. Add at least one.
          - WAJIB MENGGUNAKAN BAHASA '{$bahasa}'.
        2. **Isi Konten**: WAJIB mengandung keyword `{$keyword}` setidaknya 4-5 pada beberapa judul poin utama yang telah dibuat. Wajib: Tambahkan tautan DoFollow yang mengarah ke sumber daya eksternal. WAJIB MENGGUNAKAN BAHASA '{$bahasa}'.
        3. **Tag**: Maksimal 2-3 Kata.
        4. **Category**: Kategori Harus Relevan Dengan Keyword '{$keyword}'. Maksimal: 1-3 Kata
        5. **Meta Deksripsi**: Deskripsi singkat harus relevan dengan isi konten yang telah dibuat.
        6. **ALT**: Deskripsi untuk gambar yang relevan dengan keseluruhan isi konten yang telah dibuat.
        7. **Focus Keyword**: Focus Keyword Yang Relevan, Harus Tidak Lebih Dari Panjang Keyword: '{$keyword}', Maksimal: 2-3 Kata
        8. **URL Slug**: URL Slug Unik dan Pendek Yang Relevan Dengan Judul Artikel, Maksimal: 60 Karakter.

        Setelah menyelesaikan semua langkah di atas, format SELURUH respons Anda sebagai satu objek JSON tunggal yang valid. Jangan tambahkan teks atau penjelasan lain di luar objek JSON. Strukturnya harus persis seperti ini:

        {
          \"judul\": \"Judul Artikel Di Sini\",
          \"konten\": \"<p>Paragraf pembuka yang memikat...</p><h2>Judul Poin Utama Pertama</h2><p>Penjelasan mendalam untuk poin pertama...</p><h3>Sub-Poin 1.1</h3><p>Detail dari sub-poin...</p><ul><li>Poin daftar pertama</li><li>Poin daftar kedua</li></ul><blockquote>Kutipan penting di sini.</blockquote><h2>Judul Poin Utama Kedua</h2><p>Penjelasan untuk poin kedua...</p>... (Lanjutkan untuk semua poin dalam outline) ...<p><strong>Pertanyaan FAQ 1?</strong></p><p>Jawaban untuk FAQ 1.</p>... (Lanjutkan untuk semua FAQ) ...<p>Paragraf kesimpulan yang kuat.</p>\",
          \"tags\": \"tag yang relevan, tag lain, seo tag, keyword tag\",
          \"category\": \"Kategori Artikel Disini\",
          \"description\": \"Meta Deskripsi Yang Relevean Dengan Keyword Dan Konten Yang Telah Dibuat\",
          \"alt\": \"ALT gambar disini\",
          \"keyword\": \"Focus Keyword Di Sini\",
          \"slug\": \"URL Slug Di Sini\"
        }
        ";
    }
}

if (!function_exists('auto_boost_keyword_density')) {
    function auto_boost_keyword_density($content, $keyword, $target_density = 1.0) {
        $word_count = str_word_count(strip_tags($content));
        $current_count = preg_match_all('/\b' . preg_quote($keyword, '/') . '\b/i', $content);
        $current_density = ($current_count / $word_count) * 100;

        if ($current_density >= $target_density) {
            error_log("✅ Keyword density ({$current_density}%) udah cukup untuk '{$keyword}'");
            return $content;
        }

        $needed_count = ceil(($target_density / 100 * $word_count) - $current_count);
        error_log("⚙️ Auto boosting keyword '{$keyword}' dari {$current_density}% → target {$target_density}%. Tambah {$needed_count}x keyword.");

        // sisipin keyword tambahan secara natural (setelah tiap 3 paragraf misalnya)
        $paragraphs = explode('</p>', $content);
        $interval = max(3, floor(count($paragraphs) / max($needed_count, 1)));

        $boosted = '';
        $count = 0;
        foreach ($paragraphs as $i => $p) {
            $boosted .= $p . '</p>';
            if (($i + 1) % $interval === 0 && $count < $needed_count) {
                $boosted .= "<p><strong>{$keyword}</strong> – " . ucfirst($keyword) . " menjadi aspek penting yang dibahas di sini.</p>";
                $count++;
            }
        }

        return $boosted;
    }
}

if (!function_exists('auto_split_long_paragraphs')) {
    function auto_split_long_paragraphs($content) {
        $paragraphs = explode('</p>', $content);
        $new_content = '';

        foreach ($paragraphs as $p) {
            $text = strip_tags($p);
            $word_count = str_word_count($text);

            if ($word_count > 120) {
                $sentences = preg_split('/(\.|\!|\?)\s+/', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
                $chunks    = array_chunk($sentences, (int) ceil(count($sentences) / 2));

                if (count($chunks) >= 2) {
                    $split_p      = '<p>' . implode('', $chunks[0]) . '.</p><p>' . implode('', $chunks[1]) . '.</p>';
                    $new_content .= $split_p;
                    error_log("✂️ Split paragraf panjang ({$word_count} kata).");
                } else {
                    // Hanya 1 chunk, tidak perlu split
                    $new_content .= $p . '</p>';
                }
            } else {
                $new_content .= $p . '</p>';
            }
        }

        return $new_content;
    }
}
