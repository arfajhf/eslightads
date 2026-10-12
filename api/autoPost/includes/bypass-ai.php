<?php

if (!function_exists('bypass_ai')) {
    /**
     * Modifies content using different strategies to bypass AI detectors.
     *
     * @param string $content The original text content.
     * @param string $type    The type of bypass to use: 'original', 'zerogpt', or 'synonym'.
     * @return string The modified content.
     */
    function bypass_ai($content = '', $type = 'original') {
        
        switch ($type) {
            // == 1. ZeroGPT Method (Your original code) ==
            // Injects invisible zero-width characters into the text.
            case 'zerogpt':
                $threshold = 0.3;
                $dopechars = ["‌", "‍", "﻿"]; // Zero-width characters
                $out = "";
                $words = preg_split("/(\\s+)/", $content, -1, PREG_SPLIT_DELIM_CAPTURE);
                foreach ($words as $word) {
                    $out .= $word;
                    if ((preg_match("/\\w$/", $word) && ($threshold < (mt_rand() / mt_getrandmax())))) {
                        $out .= $dopechars[array_rand($dopechars)];
                    }
                }
                return $out;

            // == 2. Synonym Method ==
            // Replaces common words with synonyms.
            case 'synonym':
                // --- Basic Synonym Dictionary (Expand this list!) ---
                $synonyms = [
                    'good' => 'excellent',
                    'great' => 'fantastic',
                    'important' => 'crucial',
                    'show' => 'demonstrate',
                    'use' => 'utilize',
                    'help' => 'assist',
                    'new' => 'innovative',
                    'many' => 'numerous',
                    'awesome' => 'remarkable',
                    'like' => 'enjoy'
                ];

                // Get all the keys to search for (case-insensitive)
                $words_to_replace = array_keys($synonyms);
                $words = explode(' ', $content);
                
                foreach ($words as &$word) {
                    // Clean the word of punctuation for a clean lookup
                    $clean_word = strtolower(preg_replace('/[[:punct:]]/', '', $word));
                    
                    if (in_array($clean_word, $words_to_replace)) {
                        // Replace the word, but keep its original punctuation
                        // str_ireplace is case-insensitive
                        $word = str_ireplace($clean_word, $synonyms[$clean_word], $word);
                    }
                }
                
                return implode(' ', $words);

            // == 3. Original Method (Default) ==
            // Returns the content without any changes.
            case 'original':
            default:
                return $content;
        }
    }
}
