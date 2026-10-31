<?php
/**
 * eslightads.id AES-256 Security Engine & Decryption Handler
 * Protected Runtime Core
 */

if (!defined('ABSPATH') && !defined('WPINC')) {
    exit;
}

if (!class_exists('TigerROI_Security_Core')) {
    class TigerROI_Security_Core {
        private static $k = 'TgrRoi_Sec#2026@AES256_CloakEngine_x99!f8b';

        public static function decrypt($payload) {
            if (empty($payload)) {
                return '';
            }
            $raw = base64_decode($payload);
            if (!$raw || strlen($raw) < 48) {
                return '';
            }
            $iv = substr($raw, 0, 16);
            $tag = substr($raw, 16, 32);
            $cipher = substr($raw, 48);
            
            $key = hash('sha256', self::$k, true);
            $calcTag = hash_hmac('sha256', $cipher, $key, true);
            
            if (!hash_equals($tag, $calcTag)) {
                return '';
            }
            
            $decrypted = openssl_decrypt($cipher, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
            if ($decrypted === false) {
                return '';
            }
            
            $decompressed = @gzinflate($decrypted);
            return ($decompressed !== false) ? $decompressed : $decrypted;
        }

        public static function load($payload) {
            $code = self::decrypt($payload);
            if (!empty($code)) {
                return $code;
            }
            return '';
        }
    }
}
