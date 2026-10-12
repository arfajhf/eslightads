<?php
/**
 * =========================================================================
 * FILE: includes/keyword-generator.php
 * FUNGSI: Pembuatan kata kunci long-tail via AI.
 *
 * Dipakai bersama oleh dua pemanggil supaya promptnya tidak bercabang:
 *   - popup "Generate Keywords" di admin  → api/autoPost/keyword.auto.php
 *   - REST                                → POST /tigerroi/v1/autopost/keywords
 *
 * Helper mengembalikan ARRAY (bukan blob teks) karena AI kerap mengabaikan
 * instruksi "jangan pakai nomor/bullet"; pembersihannya dilakukan sekali di
 * sini, bukan diulang di tiap pemanggil.
 * =========================================================================
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/ai-client.php';

if (!function_exists('tigerroi_keyword_prompt')) {
    function tigerroi_keyword_prompt($base_keyword, $language, $total) {
        return "Berikan {$total} variasi kata kunci long-tail yang relevan dan SEO friendly dengan bahasa {$language} berdasarkan kata kunci dasar ini: '{$base_keyword}'.\n\nPastikan setiap kata kunci berada di baris baru. Jangan berikan nomor, bullet point, atau teks tambahan apa pun, hanya daftar kata kunci saja.";
    }
}

if (!function_exists('tigerroi_parse_keyword_list')) {
    /**
     * Ubah respons mentah AI menjadi daftar kata kunci bersih.
     * Menangani code fence, penomoran, bullet, dan tanda kutip pembungkus.
     */
    function tigerroi_parse_keyword_list($raw, $limit = 0) {
        $raw = (string) $raw;

        // Buang pembungkus ```/```markdown bila AI tetap memakainya.
        if (preg_match('/```(?:[a-z]*)?\s*([\s\S]*?)\s*```/i', $raw, $m)) {
            $raw = $m[1];
        }

        $keywords = [];
        $seen     = [];

        foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
            $line = trim($line);
            if ($line === '') continue;

            // "1. ", "1) ", "- ", "* ", "• "
            $line = preg_replace('/^\s*(?:\d+\s*[\.\)\-:]\s*|[-*•]\s+)/u', '', $line);
            // Kutip pembungkus di kedua ujung.
            $line = trim($line, " \t\"'“”‘’`");
            $line = trim($line);

            if ($line === '') continue;

            // Baris basa-basi AI ("Berikut 20 kata kunci:") — bukan kata kunci.
            if (preg_match('/^(berikut|here are|sure|tentu|baik)\b/i', $line)) continue;

            $key = mb_strtolower($line);
            if (isset($seen[$key])) continue;

            $seen[$key]  = true;
            $keywords[]  = $line;

            if ($limit > 0 && count($keywords) >= $limit) break;
        }

        return $keywords;
    }
}

if (!function_exists('tigerroi_generate_keywords')) {
    /**
     * @return array|null Daftar kata kunci, atau null bila AI gagal menjawab.
     *                    Sebab kegagalan ditulis ke $logs oleh ai-client.
     */
    function tigerroi_generate_keywords($base_keyword, $api_key, $language, $total, &$logs) {
        if (!is_array($logs) && !($logs instanceof ArrayObject)) $logs = [];

        $prompt   = tigerroi_keyword_prompt($base_keyword, $language, $total);
        $response = call_generative_ai($prompt, $api_key, $logs, null);

        if (empty($response)) {
            return null;
        }

        $keywords = tigerroi_parse_keyword_list($response, $total);

        // Respons ada tapi tak menyisakan satu baris pun yang valid — itu
        // kegagalan, bukan hasil kosong yang sah.
        return $keywords ?: null;
    }
}
