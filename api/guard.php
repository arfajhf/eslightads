<?php
/**
 * =========================================================================
 * FILE: api/guard.php
 * FUNGSI: Gerbang keamanan bersama untuk endpoint standalone di folder api/.
 *
 * Endpoint di folder api/ adalah file akses-langsung (URL publik) yang
 * dipanggil via JS panel admin. Karena URL-nya bisa dihit siapa pun dari luar,
 * setiap endpoint WAJIB memverifikasi:
 *   1. Pemanggil adalah admin yang login  -> current_user_can('manage_options')
 *   2. Membawa nonce yang valid            -> wp_verify_nonce()
 * Sama seperti pola di api/setting/ads.setting.php.
 *
 * Pemakaian (WAJIB setelah wp-load.php dimuat):
 *   require_once __DIR__ . '/../guard.php';   // dari sub-folder api/xxx/
 *   tigerroi_api_require_admin();
 * =========================================================================
 */

// Tolak akses mentah tanpa WordPress (mis. file dibuka langsung sebelum wp-load).
if (!defined('ABSPATH')) {
    http_response_code(403);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['success' => false, 'message' => 'Akses ditolak.']);
    exit;
}

if (!function_exists('tigerroi_api_get_nonce')) {
    /**
     * Ambil nilai nonce lintas-transport request:
     *  - query string / form-encoded : $_REQUEST['security']
     *  - HTTP header                 : X-TigerROI-Nonce
     *  - JSON body                   : field "security"
     *
     * @return string
     */
    function tigerroi_api_get_nonce() {
        // 1. Query string atau form-encoded (mencakup GET ?security= dan POST body).
        if (isset($_REQUEST['security']) && is_string($_REQUEST['security'])) {
            return $_REQUEST['security'];
        }

        // 2. HTTP header.
        if (function_exists('getallheaders')) {
            foreach ((array) getallheaders() as $key => $value) {
                if (strcasecmp($key, 'X-TigerROI-Nonce') === 0) {
                    return is_string($value) ? $value : '';
                }
            }
        }

        // 3. JSON body (php://input dapat dibaca ulang untuk application/json).
        $raw = file_get_contents('php://input');
        if (!empty($raw)) {
            $json = json_decode($raw, true);
            if (is_array($json) && isset($json['security']) && is_string($json['security'])) {
                return $json['security'];
            }
        }

        return '';
    }
}

if (!function_exists('tigerroi_api_deny')) {
    /**
     * Kirim respons penolakan JSON lalu hentikan eksekusi.
     * Menyertakan message di dua bentuk (message dan data.message) agar cocok
     * dengan semua handler JS yang ada (sebagian membaca response.message,
     * sebagian response.data.message).
     *
     * @param string $message
     * @param int    $code
     */
    function tigerroi_api_deny($message, $code = 403) {
        if (!headers_sent()) {
            http_response_code($code);
            header('Content-Type: application/json; charset=UTF-8');
        }
        echo json_encode([
            'success' => false,
            'message' => $message,
            'data'    => ['message' => $message],
        ]);
        exit;
    }
}

if (!function_exists('tigerroi_api_require_admin')) {
    /**
     * Gerbang keamanan: hanya izinkan admin login + nonce valid.
     *
     * @param string $nonce_action Nama aksi nonce (default sama dengan settings admin).
     */
    function tigerroi_api_require_admin($nonce_action = 'tigerroi_settings_nonce') {
        if (!is_user_logged_in() || !current_user_can('manage_options')) {
            tigerroi_api_deny('Anda tidak memiliki izin.', 403);
        }

        $nonce = tigerroi_api_get_nonce();
        if (empty($nonce) || !wp_verify_nonce($nonce, $nonce_action)) {
            tigerroi_api_deny('Validasi keamanan gagal!', 403);
        }
    }
}
