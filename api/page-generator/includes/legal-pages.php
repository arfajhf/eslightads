<?php

/**
 * =========================================================================
 * FILE: api/page-generator/includes/legal-pages.php
 * FUNGSI: Mesin bersama Privacy Policy Generator — dipakai oleh DUA pemanggil
 * dengan otentikasi berbeda, tapi logika generate yang sama persis:
 *
 *   1. api/page-generator/create-single-page.php  (panel admin: cookie + nonce)
 *   2. TigerROI_API::handle_manage_legal_pages_post()
 *      -> POST /wp-json/tigerroi/v1/manage/legal-pages  (manager: X-TigerROI-Key)
 *
 * KUNCI API AI: selalu parameter, tidak pernah state. Fungsi di sini menerima
 * kunci dari pemanggil dan membuangnya begitu request selesai — tidak disimpan
 * ke option, tidak ditulis ke log, dan tidak dikembalikan ke pemanggil.
 * =========================================================================
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!defined('TIGERROI_PAGEGEN_TEMPLATE')) {
    define('TIGERROI_PAGEGEN_TEMPLATE', 'template-ai-layout.php');
}

if (!function_exists('tigerroi_pagegen_default_titles')) {
    /**
     * Judul halaman legal yang didukung, sekaligus urutan default pembuatannya.
     *
     * @return string[]
     */
    function tigerroi_pagegen_default_titles() {
        return ['Privacy Policy', 'Disclaimer', 'Terms & Conditions', 'Contact Us', 'About Us'];
    }
}

if (!function_exists('tigerroi_pagegen_normalize_titles')) {
    /**
     * Saring daftar judul dari pemanggil menjadi judul kanonik.
     *
     * Pencocokan case-insensitive dan mengabaikan spasi berlebih, sehingga
     * "privacy policy" dan "Privacy  Policy" sama-sama diterima. Judul di luar
     * daftar yang didukung dibuang — generator ini hanya untuk halaman legal,
     * bukan pembuat halaman serbaguna.
     *
     * @param mixed $raw Nilai `pages` dari request (array|null).
     * @return string[] Judul kanonik, tanpa duplikat. Kosong jika tidak ada yang cocok.
     */
    function tigerroi_pagegen_normalize_titles($raw) {
        if (empty($raw) || !is_array($raw)) {
            return [];
        }

        $lookup = [];
        foreach (tigerroi_pagegen_default_titles() as $title) {
            $lookup[strtolower(preg_replace('/\s+/', ' ', $title))] = $title;
        }

        $out = [];
        foreach ($raw as $item) {
            if (!is_string($item)) {
                continue;
            }
            $needle = strtolower(trim(preg_replace('/\s+/', ' ', $item)));
            // Terima juga varian "Terms and Conditions" / "Terms & Conditions".
            $needle = str_replace(' and ', ' & ', $needle);
            if (isset($lookup[$needle]) && !in_array($lookup[$needle], $out, true)) {
                $out[] = $lookup[$needle];
            }
        }

        return $out;
    }
}

if (!function_exists('tigerroi_pagegen_find_published')) {
    /**
     * Cari halaman terbit dengan judul persis.
     *
     * Memakai WP_Query, bukan get_page_by_title() yang sudah deprecated sejak
     * WP 6.2 — notice deprecated bisa bocor ke body response JSON.
     *
     * @param string $title
     * @return WP_Post|null
     */
    function tigerroi_pagegen_find_published($title) {
        $query = new WP_Query([
            'post_type'              => 'page',
            'title'                  => $title,
            'post_status'            => 'publish',
            'posts_per_page'         => 1,
            'no_found_rows'          => true,
            'ignore_sticky_posts'    => true,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        ]);

        return !empty($query->posts) ? $query->posts[0] : null;
    }
}

if (!function_exists('tigerroi_pagegen_prompt')) {
    /**
     * Prompt untuk satu halaman. AI diminta membalas JSON {"konten": "<html>"}.
     *
     * @param string $page_title
     * @param string $site_name
     * @param string $site_url
     * @return string
     */
    function tigerroi_pagegen_prompt($page_title, $site_name, $site_url) {
        return "Please respond ONLY with a single valid JSON object and NOTHING else. Use English only. Do NOT include any explanation, commentary, code fences, or extra characters.\n\n".
            "The JSON object MUST have exactly one property named \"konten\". Its value MUST be a string containing well-formed HTML using only these tags: <p>, <h2>, <h3>, <ul>, <ol>, <li>, <strong>, <em>, <a href=\"\">. Do NOT include <script>, <style>, or inline event handlers. Escape double quotes inside the HTML as needed.\n\n".
            "ABSOLUTE RULES (must follow):\n".
            "1. Do NOT output any placeholder tokens such as \"[Privacy Policy Link Placeholder]\", \"[Contact Form Link Placeholder]\", \"[Date Placeholder]\" or similar. If a placeholder would normally be used, you MUST replace it with a concrete value derived from the site information provided below.\n".
            "2. Use the provided site data to construct links and values:\n".
            "  - Privacy Policy link => {$site_url}/privacy-policy\n".
            "  - Disclaimer link => {$site_url}/disclaimer\n".
            "  - Terms & Conditions link => {$site_url}/terms-conditions\n".
            "  - Contact Us link => {$site_url}/contact-us\n".
            "  - About Us link => {$site_url}/about-us\n".
            "  - Support email => support@{domain of $site_url} (for example, if site is https://example.com, use support@example.com)\n".
            "3. For \"Last updated\" use an exact date in ISO-like readable format, e.g. \"Last updated: March 1, 2025\". Do NOT output generic placeholders.\n".
            "4. Return only the JSON object and nothing else. JSON must be parseable by standard json_decode (use double quotes, no trailing commas).\n".
            "5. Keep content professional, comprehensive, and appropriate for the page title '{$page_title}' for the website '{$site_name}' ({$site_url}).\n\n".
            "Example exactly like this (use similar structure for content):\n".
            "{\n".
                "\"konten\": \"<p>The first paragraph goes here.</p><h2>Section Title</h2><p>More text...</p><ul><li>Point one</li><li>Point two</li></ul>\"\n".
            "}\n\n".

            "Requirements:\n".
            "1. Use English exclusively (no Indonesian words).\n".
            "2. Return a single JSON object only — nothing before/after it.\n".
            "3. Ensure JSON is parseable by standard json_decode (no trailing commas, use double quotes).\n".
            "4. Keep content comprehensive, professional, and SEO-friendly for the page title: '{$page_title}' on '{$site_name}' ({$site_url}).";
    }
}

if (!function_exists('tigerroi_pagegen_parse_content')) {
    /**
     * Ambil field "konten" dari balasan AI, toleran terhadap pembungkus ```json.
     *
     * @param string|null $raw
     * @return string|null null jika JSON tidak bisa diparse / field hilang.
     */
    function tigerroi_pagegen_parse_content($raw) {
        if (!is_string($raw) || $raw === '') {
            return null;
        }

        $cleaned = trim($raw);
        $cleaned = preg_replace('/^```(?:json)?\s*/i', '', $cleaned);
        $cleaned = preg_replace('/\s*```$/', '', $cleaned);

        $parsed = json_decode($cleaned, true);
        if (json_last_error() !== JSON_ERROR_NONE || !isset($parsed['konten']) || !is_string($parsed['konten'])) {
            return null;
        }

        return $parsed['konten'];
    }
}

if (!function_exists('tigerroi_pagegen_author_id')) {
    /**
     * Penulis halaman.
     *
     * Panggilan REST dari manager tidak punya user login, jadi
     * get_current_user_id() mengembalikan 0 — ID yang tidak ada di WordPress dan
     * membuat halaman yatim di daftar admin. Jatuh ke administrator pertama.
     *
     * @return int
     */
    function tigerroi_pagegen_author_id() {
        $current = get_current_user_id();
        if ($current > 0) {
            return (int) $current;
        }

        $admins = get_users([
            'role'    => 'administrator',
            'number'  => 1,
            'orderby' => 'ID',
            'order'   => 'ASC',
            'fields'  => 'ID',
        ]);

        return !empty($admins) ? (int) $admins[0] : 1;
    }
}

if (!function_exists('tigerroi_pagegen_insert_page')) {
    /**
     * Simpan halaman terbit dengan template AI.
     *
     * @param string $title
     * @param string $content HTML mentah dari AI (disaring wp_kses_post).
     * @return int|WP_Error ID halaman.
     */
    function tigerroi_pagegen_insert_page($title, $content) {
        return wp_insert_post([
            'post_title'   => wp_strip_all_tags($title),
            'post_content' => wp_kses_post($content),
            'post_status'  => 'publish',
            'post_author'  => tigerroi_pagegen_author_id(),
            'post_type'    => 'page',
            'meta_input'   => [
                '_wp_page_template' => TIGERROI_PAGEGEN_TEMPLATE,
            ],
        ], true);
    }
}

if (!function_exists('tigerroi_pagegen_status')) {
    /**
     * Kondisi setiap halaman legal di situs ini — dipakai GET /manage/legal-pages
     * dan sebagai ringkasan setelah generate.
     *
     * @return array<int, array{title:string, exists:bool, id:int|null, url:string|null, edit_url:string|null}>
     */
    function tigerroi_pagegen_status() {
        $out = [];

        foreach (tigerroi_pagegen_default_titles() as $title) {
            $page = tigerroi_pagegen_find_published($title);
            $out[] = [
                'title'    => $title,
                'exists'   => (bool) $page,
                'id'       => $page ? (int) $page->ID : null,
                'url'      => $page ? get_permalink($page->ID) : null,
                'edit_url' => $page ? get_edit_post_link($page->ID, 'raw') : null,
            ];
        }

        return $out;
    }
}

if (!function_exists('tigerroi_pagegen_generate')) {
    /**
     * Buat halaman legal yang belum ada, satu per satu.
     *
     * Halaman yang sudah terbit dilewati, BUKAN ditimpa — supaya panggilan ulang
     * (mis. manager yang me-retry) tidak menghapus hasil editan manual.
     *
     * Kegagalan satu halaman tidak menghentikan sisanya: setiap judul dilaporkan
     * sendiri-sendiri lewat field `status`.
     *
     * @param string   $api_key Kunci API AI milik user, hanya hidup selama request ini.
     * @param string[] $titles  Judul kanonik; kosong = seluruh daftar default.
     * @return array<int, array{title:string, status:string, id:int|null, url:string|null, message:string}>
     */
    function tigerroi_pagegen_generate($api_key, array $titles = []) {
        if (!function_exists('call_generative_ai')) {
            require_once TIGERROI_PLUGIN_DIR . 'api/autoPost/includes/ai-client.php';
        }

        if (empty($titles)) {
            $titles = tigerroi_pagegen_default_titles();
        }

        $site_name = get_bloginfo('name');
        $site_url  = home_url();
        $results   = [];

        foreach ($titles as $title) {
            $existing = tigerroi_pagegen_find_published($title);
            if ($existing) {
                $results[] = [
                    'title'   => $title,
                    'status'  => 'skipped',
                    'id'      => (int) $existing->ID,
                    'url'     => get_permalink($existing->ID),
                    'message' => "Halaman '{$title}' sudah ada, proses dilewati.",
                ];
                continue;
            }

            // $ai_logs sengaja lokal per halaman: isinya bisa memuat pesan error
            // mentah dari provider, jadi tidak ikut keluar sebagai payload.
            $ai_logs  = [];
            $response = call_generative_ai(
                tigerroi_pagegen_prompt($title, $site_name, $site_url),
                $api_key,
                $ai_logs,
                null,
                false
            );

            if (empty($response)) {
                $err_detail = !empty($ai_logs) ? ' (' . implode(', ', array_filter($ai_logs)) . ')' : '';
                $results[] = [
                    'title'   => $title,
                    'status'  => 'failed',
                    'id'      => null,
                    'url'     => null,
                    'message' => "Gagal menghubungi API AI untuk halaman '{$title}'." . $err_detail,
                ];
                continue;
            }

            $content = tigerroi_pagegen_parse_content($response);
            if ($content === null) {
                $results[] = [
                    'title'   => $title,
                    'status'  => 'failed',
                    'id'      => null,
                    'url'     => null,
                    'message' => "Gagal mem-parsing JSON dari AI untuk halaman '{$title}'.",
                ];
                continue;
            }

            $page_id = tigerroi_pagegen_insert_page($title, $content);
            if (is_wp_error($page_id) || empty($page_id)) {
                $results[] = [
                    'title'   => $title,
                    'status'  => 'failed',
                    'id'      => null,
                    'url'     => null,
                    'message' => "Gagal menyimpan halaman '{$title}' ke database.",
                ];
                continue;
            }

            $results[] = [
                'title'   => $title,
                'status'  => 'created',
                'id'      => (int) $page_id,
                'url'     => get_permalink($page_id),
                'message' => "Halaman '{$title}' berhasil dibuat.",
            ];
        }

        return $results;
    }
}

if (!function_exists('tigerroi_pagegen_tally')) {
    /**
     * Hitung hasil per status dari keluaran tigerroi_pagegen_generate().
     *
     * @param array $results
     * @return array{created:int, skipped:int, failed:int}
     */
    function tigerroi_pagegen_tally(array $results) {
        $tally = ['created' => 0, 'skipped' => 0, 'failed' => 0];

        foreach ($results as $row) {
            $status = $row['status'] ?? '';
            if (isset($tally[$status])) {
                $tally[$status]++;
            }
        }

        return $tally;
    }
}
