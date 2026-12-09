<?php

/**
 * =========================================================================
 * FILE: includes/ai-client.php
 * FUNGSI: Router utama untuk semua API AI. Mendeteksi jenis API key
 * dan memanggil fungsi yang sesuai.
 * =========================================================================
 */

require_once __DIR__ . '/job-store.php';

if (!function_exists('get_api_provider')) {
    /**
     * Mendeteksi provider AI berdasarkan format API Key.
     * @param string $apiKey Kunci API yang akan dideteksi.
     * @return string Nama provider ('openai', 'claude', 'groq', 'gemini').
     */
    function get_api_provider($apiKey)
    {
        if (str_starts_with($apiKey, 'sk-ant-')) return 'claude';
        if (str_starts_with($apiKey, 'gsk_')) return 'groq';
        if (str_starts_with($apiKey, 'sk-proj-')) return 'openai';
        if (str_starts_with($apiKey, 'sk-')) return 'qween';
        // Jika tidak ada prefix yang cocok, asumsikan itu Gemini
        return 'gemini';
    }
}

if (!function_exists('call_generative_ai')) {
    /**
     * Fungsi router utama. Menerima prompt dan API key, lalu
     * memanggil fungsi spesifik berdasarkan provider yang terdeteksi.
     * @return string|null Konten teks dari AI, atau null jika gagal.
     */
    function call_generative_ai($prompt, $apiKey, &$logs, $config, $for_seo = true)
    {
        $provider = get_api_provider($apiKey);
        $logs[] = "API Key terdeteksi sebagai: {$provider}. Mencoba membuat konten...";

        // Paksa flush SEBELUM panggilan HTTP yang bisa memblokir 120 detik —
        // tanpa ini baris log di atas tertahan throttle dan status job terlihat
        // membeku selama panggilan berlangsung.
        tigerroi_autopost_stage($logs, 'ai_request', "Meminta artikel ke AI ({$provider})");

        error_log('[DEBUG] call_generative_ai provider:'. $provider);

        switch ($provider) {
            case 'openai':
                return call_openai($prompt, $apiKey, $logs, $config, $for_seo);
            case 'claude':
                return call_claude($prompt, $apiKey, $logs, $config, $for_seo);
            case 'groq':
                return call_groq($prompt, $apiKey, $logs, $config, $for_seo);
            case 'qween':
                return call_qween_ai($prompt, $apiKey, $logs, $config, $for_seo);
            case 'gemini':
            default:
                return call_gemini($prompt, $apiKey, $logs, $config, $for_seo);
        }
    }
}

// --- FUNGSI SPESIFIK UNTUK SETIAP PROVIDER ---

function call_gemini($prompt, $apiKey, &$logs, $config, $for_seo)
{
    $model =  'gemini-2.5-flash-lite';
    $api_url = 'https://generativelanguage.googleapis.com/v1beta/models/' . $model . ':generateContent?key=' . $apiKey;

    $body = json_encode([
      'contents' => [
        [
          'parts' => [
            ['text' => $prompt]
          ]
        ]
      ],
      'safetySettings' => [
        [
          'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
          'threshold' => 'BLOCK_ONLY_HIGH'
        ],
      ],
      'generationConfig' => [
        'temperature' => 1,
        'maxOutputTokens' => 40000,
        'topP' => 0.8,
        'topK' => 1,
      ],
    ]);
    //error_log('[DEBUG] CALL GEMINI body:'. json_encode($body));

    $headers = ['Content-Type' => 'application/json'];

    $response = wp_remote_post($api_url, [
        'method' => 'POST',
        'headers' => $headers,
        'body' => $body,
        'timeout' => 120
    ]);

    if (is_wp_error($response)) {
        error_log('[DEBUG] CALL GEMINI ERROR:'. json_encode($response->get_error_message()));
        $logs[] = "Error Gemini: " . $response->get_error_message();
        return null;
    }

    $response_body = json_decode(wp_remote_retrieve_body($response), true);
    error_log('[DEBUG] CALL GEMINI response_body:'. json_encode($response_body));
    if (isset($response_body['candidates'][0]['content']['parts'][0]['text'])) {
        return $response_body['candidates'][0]['content']['parts'][0]['text'];
    }

    $logs[] = "Error Gemini: " . $response_body['error']['message'];
    return null;
}

function call_qween_ai($prompt, $apiKey, &$logs, $config, $for_seo)
{
    $model       = 'qwen-plus';
    $api_url     = 'https://dashscope-intl.aliyuncs.com/compatible-mode/v1/chat/completions';
    $max_retries = $config['api_settings']['max_retries'] ?? 3;

    // System message HARUS di posisi pertama untuk OpenAI-compatible API
    $messages = [];
    if ($for_seo) {
        $messages[] = [
            'role'    => 'system',
            'content' => 'Anda adalah penulis SEO ahli, riset mendalam, taat instruksi, tidak melakukan penyimpulan sebelum riset panjang tercapai. Selalu hasilkan output JSON yang valid sesuai format yang diminta.'
        ];
    }
    $messages[] = ['role' => 'user', 'content' => $prompt];

    $body_data = json_encode([
        'model'             => $model,
        'messages'          => $messages,
        'max_tokens'        => 8192,
        'temperature'       => 0.7,
        'frequency_penalty' => 0.3,
        'presence_penalty'  => 0.1,
    ]);

    $headers = [
        'Content-Type'  => 'application/json',
        'Authorization' => 'Bearer ' . $apiKey,
    ];

    for ($attempt = 1; $attempt <= $max_retries; $attempt++) {
        error_log("[DEBUG] CALL QWENAI attempt {$attempt}/{$max_retries}");

        $response = wp_remote_post($api_url, [
            'method'  => 'POST',
            'headers' => $headers,
            'body'    => $body_data,
            'timeout' => 120,
        ]);

        if (is_wp_error($response)) {
            $error = $response->get_error_message();
            error_log("[DEBUG] CALL QWENAI WP_Error attempt {$attempt}: {$error}");
            $logs[] = "Error QwenAI (percobaan {$attempt}/{$max_retries}): {$error}";
            if ($attempt < $max_retries) {
                sleep(3 * $attempt);
                continue;
            }
            return null;
        }

        $response_body = json_decode(wp_remote_retrieve_body($response), true);
        error_log('[DEBUG] CALL QWENAI response: ' . json_encode(array_intersect_key($response_body ?? [], ['choices' => 1, 'error' => 1, 'usage' => 1])));

        if (isset($response_body['choices'][0]['message']['content'])) {
            return $response_body['choices'][0]['message']['content'];
        }

        $error_code = $response_body['error']['code'] ?? '';
        $error_msg  = $response_body['error']['message'] ?? 'Respons tidak valid';
        $logs[]     = "Error QwenAI (percobaan {$attempt}/{$max_retries}): " . trim(explode('.', $error_msg)[0]);
        error_log("[DEBUG] CALL QWENAI API error code={$error_code} msg={$error_msg}");

        // Alibaba memakai kode error bernama; error autentikasi/quota tidak perlu diulang.
        if (in_array($error_code, ['invalid_api_key', 'access_denied', 'insufficient_quota', 'Arrearage'], true)) {
            return null;
        }

        if ($attempt < $max_retries) {
            sleep(3 * $attempt);
        }
    }

    return null;
}

function call_openai($prompt, $apiKey, &$logs, $config, $for_seo)
{
    $model = !empty($config['model']) ? $config['model'] : 'gpt-4o-mini';
    $api_url = 'https://api.openai.com/v1/chat/completions';

    $body_json = [
        'model' => $model,
        'messages' => [
            [
                'role' => 'user',
                'content' => $prompt
            ]
        ],
        'max_tokens' => 16384,
        'temperature' => 0.5,
        'frequency_penalty' => 0,
        'presence_penalty' => 0,
        /* 'stop' => "[\"\\n\"]" */
    ];

    if ($for_seo) {
        $body_json['messages'][] = [
            'role' => 'system',
            'content' => 'Anda adalah penulis SEO ahli, riset mendalam, taat instruksi, tidak melakukan penyimpulan sebelum panjang tercapai.'
        ];
    }

    $body_data = json_encode($body_json);
    $headers = ['Content-Type' => 'application/json', 'Authorization' => 'Bearer ' . $apiKey];

    $response = wp_remote_post($api_url, [
        'method' => 'POST',
        'headers' => $headers,
        'body' => $body_data,
        'timeout' => 120
    ]);

    if (is_wp_error($response)) {
        error_log('[DEBUG] CALL OPENAI ERROR:'. json_encode($response->get_error_message()));
        $logs[] = "Error OpenAI: " . $response->get_error_message();
        return null;
    }

    $response_body = json_decode(wp_remote_retrieve_body($response), true);
    error_log('[DEBUG] CALL OPENAI response_body:'. json_encode($response_body));
    if (isset($response_body['choices'][0]['message']['content'])) {
        return $response_body['choices'][0]['message']['content'];
    }

    $logs[] = "Error OpenAI: " . trim(explode('.', $response_body['error']['message'])[0]);
    return null;
}

function call_claude($prompt, $apiKey, &$logs, $config, $for_seo)
{
    $model =  'claude-3-haiku-20240307';
    $api_url = 'https://api.anthropic.com/v1/messages';

    $body = json_encode(['model' => $model, 'max_tokens' => 4096, 'messages' => [['role' => 'user', 'content' => $prompt]]]);
    $headers = [
        'Content-Type' => 'application/json',
        'x-api-key' => $apiKey,
        'anthropic-version' => '2023-06-01'
    ];

    $response = wp_remote_post($api_url, [
        'method' => 'POST',
        'headers' => $headers,
        'body' => $body,
        'timeout' => 120
    ]);

    if (is_wp_error($response)) {
        $logs[] = "Error Claude: " . $response->get_error_message();
        return null;
    }

    $response_body = json_decode(wp_remote_retrieve_body($response), true);
    if (isset($response_body['content'][0]['text'])) {
        return $response_body['content'][0]['text'];
    }

    $logs[] = "Error Claude: Respons tidak valid. " . wp_remote_retrieve_body($response);
    return null;
}

function call_groq($prompt, $apiKey, &$logs, $config, $for_seo)
{
    $model =  'llama3-8b-8192';
    $api_url = 'https://api.groq.com/openai/v1/chat/completions';

    $body = json_encode(['model' => $model, 'messages' => [['role' => 'user', 'content' => $prompt]]]);
    $headers = ['Content-Type' => 'application/json', 'Authorization' => 'Bearer ' . $apiKey];

    $response = wp_remote_post($api_url, [
        'method' => 'POST',
        'headers' => $headers,
        'body' => $body,
        'timeout' => 120
    ]);

    if (is_wp_error($response)) {
        $logs[] = "Error Groq: " . $response->get_error_message();
        return null;
    }

    $response_body = json_decode(wp_remote_retrieve_body($response), true);
    if (isset($response_body['choices'][0]['message']['content'])) {
        return $response_body['choices'][0]['message']['content'];
    }

    $logs[] = "Error Groq: Respons tidak valid. " . wp_remote_retrieve_body($response);
    return null;
}
