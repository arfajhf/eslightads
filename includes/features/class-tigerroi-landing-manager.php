<?php
if (!defined('ABSPATH')) {
    exit;
}
class TigerROI_Landing_Manager {
    private $global_settings;
    private $landing_settings;
    private $landings;
    private $settings_template_builder = [];
    private $slot_engine_v2 = null;
    private $bootstrap_cdns = [];
    private $current_url;
    private $slug;
    private $referrer = 'No referrer';
    private $destination;
    private $DeviceDetector;
    private $DeviceInfo = [];
    private $ip;
    private $GeoData;
    private $isp_name;
    private $asn_number;
    private $countrycode;
    private $device_detector_mode = true;
    private $status = 'Invalid';
    private $save_log = false;
    private $traffic_id = 0;
    private $refresh_hops = 0;
    private $hide_ads = false;
    private $delay_ads_seconds = 0;
    private $cover_ads = false;
    private $tgr_ads_k = [];
    private $vi_token = null;
    private $vi_gate_host = null;
    private $vx = null;
    private $fbc = null;
    private $vi_ts = 0;
    private $selected_video_url = null;
    private $selected_video_index = null;
    private $rendered_template = '';
    private $selected_poster = null;
    private const VI_GATE_HOST = '';
    private const BLOCKED_ASN = ['15169', '45566', '36384', '32934', '140457', '18103', '18059'];
    private const BLOCKED_ASN_NAMES = ['google', 'facebook', 'meta'];
    private const DEFAULT_VIDEOS = ['https://asset.adsgo.live/videos/video_01.webm'];
    private const DEFAULT_IMAGES = [['caption'  => 'Minokiiko Give Hijab BJ to the Boss for Free Car Ride', 'url'  => TIGERROI_PLUGIN_URL . 'assets/images/default/23.webp', 'fake_user_name'  => 'Ravishankar']];
    public function __construct() {
        if (!$this->isAdminOrRestOrAjax()) {
            goto uMWh4;
        }
        return ;
        uMWh4: $this->registerHooks();
    }
    private function validateLicense(): void {
        if (TigerROI_Helpers::is_license_active()) {
            goto R97Xh;
        }
        wp_die("\x3c\x68\x31\76\110\145\x79\x2c\40\116\151\x63\x65\40\x54\x72\171\x21\x20\360\237\x98\217\74\57\150\61\x3e\xd\12" . "\74\160\x3e\x55\156\146\x6f\x72\164\165\x6e\x61\164\x65\x6c\x79\54\x20\x74\x68\151\163\x20\160\154\x75\x67\151\x6e\x20\151\163\156\x27\x74\40\x74\x68\141\x74\40\145\141\163\x79\x20\164\x6f\x20\x63\162\x61\143\x6b\x2e\40\15\xa" . "\x42\x75\164\40\150\145\x79\x2c\40\x77\145\x20\x61\x70\160\162\x65\143\151\x61\164\145\x20\164\150\145\x20\x65\146\146\x6f\162\164\x21\40\xf0\x9f\230\202\40\15\xa" . 'Just a heads up—your IP has been recorded, and we might be watching you. 👀</p>');
        R97Xh:
    }
    private function needsSession(): bool {
        return !empty($this->landing_settings)  || isset($_COOKIE[session_name()]);
    }
    private function initializeSession(): void {
        if (!(session_status()  === PHP_SESSION_NONE)) {
            goto bLRPs;
        }
        session_start(['use_strict_mode'  => 1, 'cookie_httponly'  => 1, 'cookie_secure'  => isset($_SERVER['HTTPS'])  && $_SERVER['HTTPS']  === 'on' ? 1 : 0, 'cookie_samesite'  => 'Lax']);
        bLRPs:
    }
    private function registerHooks(): void {
        add_action('parse_request', [$this, 'session_manager'], 1);
        add_action('template_redirect', [$this, 'head_manager'], 1);
    }
    public function session_manager(): void {
        TigerROI_Overrides::boot(TigerROI_Overrides::from_request());
        $this->loadSettings();
        if (!$this->needsSession()) {
            goto S3Fbk;
        }
        $this->initializeSession();
        S3Fbk: $this->initializeRequestData();
        $this->processTraffic();
    }
    private function loadSettings(): void {
        $this->global_settings = TigerROI_Helpers::get_all_settings();
        $this->landings = TigerROI_Helpers::get_all_landings();
        $this->current_url = TigerROI_Helpers::current_url();
        $this->slug = TigerROI_Helpers::get_slug($this->current_url);
        $this->landing_settings = $this->getLandingSettings($this->slug);
        $this->device_detector_mode = isset($this->global_settings['detektor_perangkat'])  && $this->global_settings['detektor_perangkat']  === 'yes';
        $this->save_log = isset($this->global_settings['simpan_log'])  && $this->global_settings['simpan_log']  === 'Aktifkan';
    }
    private function initializeRequestData(): void {
        if (empty($_SERVER['HTTP_REFERER'])) {
            goto VUQbk;
        }
        $this->referrer = parse_url($_SERVER['HTTP_REFERER'], PHP_URL_HOST) ?? 'No referrer';
        VUQbk:
    }
    private function processTraffic(): void {
        if (!(empty($this->slug)  || empty($this->landing_settings))) {
            goto bU5jQ;
        }
        return ;
        bU5jQ: $this->initializeDeviceDetection();
        $this->initializeGeoLocation();
        $this->status = $this->validateTraffic();
        $KEtKi = TigerROI_Helpers::get_settings();
        $this->refresh_hops = TigerROI_Helpers::get_ip_counts($this->ip, TigerROI_Helpers::behaviour_duration_to_seconds($KEtKi['behaviour_durasi'] ?? 1, $KEtKi['behaviour_durasi_unit'] ?? 'bulan'), $this->slug)['hops'] + (isset($_GET['_arf'])  && (string) $_GET['_arf']  === '1' ? 1 : 0);
        $this->destination = $this->buildDestinationUrl();
        $this->vi_token = $this->getViToken();
        $this->traffic_id = $this->saveTrafficLog();
        if (!($this->vi_token  !== null  && TigerROI_Helpers::get_option('vi_gate_enabled', true))) {
            goto Nzt17;
        }
        $this->sendViArrival();
        Nzt17: if (!($this->status  === 'Invalid Parameter'  && $this->save_log)) {
            goto HNdtA;
        }
        TigerROI_Helpers::check_invalid_param_alert($this->slug);
        HNdtA: if (!in_array($this->status, ['valid', 'is_test_mode', 'behaviour_hide_ads', 'behaviour_delay_ads', 'behaviour_cover_ads'])) {
            goto dzEMX;
        }
        if (!($this->vi_token  !== null  && $this->traffic_id > 0)) {
            goto B4WSZ;
        }
        $this->storeViTransient($this->traffic_id);
        B4WSZ: $this->setSessionData($this->traffic_id);
        dzEMX: $this->performRedirect();
    }
    private function initializeDeviceDetection(): void {
        if (!$this->device_detector_mode) {
            goto Lth8L;
        }
        $this->DeviceDetector = new TigerROI_DeviceDetector();
        $this->DeviceInfo = $this->DeviceDetector->getDeviceInfo();
        Lth8L:
    }
    private function initializeGeoLocation(): void {
        $this->ip = TigerROI_Helpers::getRealIpAddr();
        $this->GeoData = (new TigerROI_GeoCountry($this->ip))->getRecord();
        $TaOvY = $this->GeoData['asn']['asn'] ?? '';
        $this->asn_number = $this->removeASPrefix($TaOvY);
        $this->isp_name = strtolower($this->GeoData['asn']['name'] ?? '');
        $this->countrycode = !empty($this->GeoData['country']['country_name']) ? $this->GeoData['country']['country_name'] : 'UNKNOWN COUNTRY';
    }
    private function buildDestinationUrl(): string {
        $FzwYu = $this->mergeQueryUrls($this->current_url, $this->getRedirectUrl());
        return $this->stripInternalParams($FzwYu);
    }
    private function stripInternalParams(string $FzwYu): string {
        $ashK1 = parse_url($FzwYu);
        parse_str($ashK1['query'] ?? '', $qsdP2);
        unset($qsdP2['_vi'], $qsdP2['auto_refresh'], $qsdP2['_arf'], $qsdP2[TigerROI_Overrides::PARAM], $qsdP2[TigerROI_Overrides::VX_PARAM], $qsdP2[TigerROI_Overrides::FC_PARAM]);
        $RHBBt = trim($this->landing_settings['parameter_key'] ?? '');
        if (!($RHBBt  !== '')) {
            goto MG0cb;
        }
        unset($qsdP2[$RHBBt]);
        MG0cb: $Vj0Fa = ($ashK1['scheme'] ?? 'https') . '://' . ($ashK1['host'] ?? '') . ($ashK1['path'] ?? '');
        if (empty($qsdP2)) {
            goto LUOJH;
        }
        $Vj0Fa .= '?' . http_build_query($qsdP2);
        LUOJH: return $Vj0Fa;
    }
    private function saveTrafficLog(): int {
        return $this->saveLog($this->status, $this->slug, $this->referrer);
    }
    private function setSessionData(int $LLm3b): void {
        $_SESSION['slug'] = $this->slug;
        $_SESSION['traffic_id'] = $LLm3b;
        $_SESSION['hide_ads'] = $this->hide_ads;
        $_SESSION['delay_ads_seconds'] = $this->delay_ads_seconds;
        $_SESSION['cover_ads'] = $this->cover_ads;
        $_SESSION['refresh_hops'] = $this->refresh_hops;
        $_SESSION['vi_token'] = $this->vi_token;
        $_SESSION['vi_ts'] = $this->vi_ts;
        $_SESSION['tgr_overrides'] = TigerROI_Overrides::blob();
        $_SESSION['tgr_vx'] = TigerROI_Overrides::verify_vx($_GET[TigerROI_Overrides::VX_PARAM] ?? null);
        $_SESSION['tgr_fbc'] = TigerROI_Overrides::verify_fc($_GET[TigerROI_Overrides::FC_PARAM] ?? null);
    }
    private function performRedirect(): void {
        $this->redirect();
    }
    public function head_manager(): void {
        $this->loadSessionData();
        $this->destroySession();
        if (empty($this->slug)) {
            goto bi5tn;
        }
        $this->renderTemplate();
        bi5tn:
    }
    private function loadSessionData(): void {
        $this->slug = $_SESSION['slug'] ?? '';
        $this->traffic_id = $_SESSION['traffic_id'] ?? 0;
        $this->hide_ads = $_SESSION['hide_ads'] ?? false;
        $this->delay_ads_seconds = intval($_SESSION['delay_ads_seconds'] ?? 0);
        $this->cover_ads = $_SESSION['cover_ads'] ?? false;
        $this->refresh_hops = (int) ($_SESSION['refresh_hops'] ?? 0);
        $this->vi_token = $_SESSION['vi_token'] ?? null;
        $this->vi_ts = (int) ($_SESSION['vi_ts'] ?? 0);
        $this->vx = $_SESSION['tgr_vx'] ?? null;
        $this->fbc = $_SESSION['tgr_fbc'] ?? null;
        TigerROI_Overrides::boot($_SESSION['tgr_overrides'] ?? null);
        if (!($this->vi_token  !== null)) {
            goto oDVe1;
        }
        $this->vi_gate_host = $this->resolveViGateHost();
        oDVe1:
    }
    private function destroySession(): void {
        if (!(session_status()  === PHP_SESSION_ACTIVE)) {
            goto Ik1HC;
        }
        $_SESSION = [];
        if (!ini_get('session.use_cookies')) {
            goto sMEqb;
        }
        $rKorQ = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $rKorQ['path'], $rKorQ['domain'], $rKorQ['secure'], $rKorQ['httponly']);
        sMEqb: session_destroy();
        session_write_close();
        Ik1HC:
    }
    private function renderTemplate(): void {
        $this->landing_settings = $this->getLandingSettings($this->slug);
        if (!empty($this->landing_settings)) {
            goto SVBI4;
        }
        return ;
        SVBI4: $W0cKt = $this->getTemplate();
        $this->rendered_template = $W0cKt;
        TigerROI_Identity::ensure($this->vx, $this->fbc);
        do_action('tigerroi_lp_before_render');
        $this->handleSpecialTemplates($W0cKt);
        $this->includeTemplateFile($W0cKt);
        $this->handleDebugMode();
        exit;
    }
    private function handleSpecialTemplates(string $W0cKt): void {
        if (!($W0cKt  === '__afs__')) {
            goto zlGAp;
        }
        wp_die('coming soon');
        zlGAp: if (!($W0cKt  === 'CustomHTML')) {
            goto fZ4O4;
        }
        $this->processCustomTemplate();
        fZ4O4:
    }
    private function processCustomTemplate(): void {
        $R59EW = json_decode($this->landing_settings['custom_template_builder'] ?? [], true);
        $R59EW = $R59EW ?? null;
        if (!(empty($R59EW)  || !is_array($R59EW))) {
            goto DC842;
        }
        wp_die('Template builder ID tidak tersedia.', 400);
        DC842: $hlamq = $R59EW[array_rand($R59EW)];
        $this->settings_template_builder = TigerROI_Helpers::get_template_builder($hlamq);
        if (!empty($this->settings_template_builder)) {
            goto ZEQ5D;
        }
        wp_die('Template builder ID tidak ditemukan.', 400);
        ZEQ5D: $this->bootstrap_cdns = TigerROI_Helpers::getBootstrapVersionData($this->settings_template_builder['bootstrap_version'] ?? '5.3');
    }
    private function storeViTransient(int $LLm3b): void {
        return;
    }
    private function viHost(): string {
        $IbJor = $_SERVER['HTTP_HOST'] ?? parse_url(home_url(), PHP_URL_HOST) ?? '';
        return strtolower(preg_replace('/:\\d+$/', '', $IbJor));
    }
    private function resolveViGateHost(): string {
        return '';
    }
    private function sendViArrival(): void {
        return;
    }
    private function includeTemplateFile(string $W0cKt): void {
        $gb9Hw = TIGERROI_PLUGIN_DIR . '/templates/display/' . $W0cKt . '.php';
        if (is_file($gb9Hw)) {
            goto IjKb1;
        }
        wp_die('_template ' . $W0cKt . ' not found');
        IjKb1: $refresh_url = $this->buildRefreshUrl();
        $mSWSu = $this->bootstrap_cdns;
        include $gb9Hw;
    }
    private function handleDebugMode(): void {
        if ($this->isTestMode()) {
            goto pJaTr;
        }
        return ;
        pJaTr: $this->initializeDebugData();
    }
    private function initializeDebugData(): void {
        $this->DeviceDetector = new TigerROI_DeviceDetector();
        $this->DeviceInfo = $this->DeviceDetector->getDeviceInfo();
        $this->ip = TigerROI_Helpers::getRealIpAddr();
        $this->GeoData = (new TigerROI_GeoCountry($this->ip))->getRecord();
    }
    private function renderDebugInfo(): void {
        echo '<h2>Debug Mode Information</h2>';
        $mB8pd = ['Slug'  => $this->slug, 'IP'  => $this->ip, 'landing_settings'  => $this->landing_settings, 'global_settings'  => $this->global_settings, 'GeoData'  => $this->GeoData, 'DeviceInfo'  => $this->DeviceInfo];
        echo '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; width: 100%;">';
        foreach ($mB8pd as $azhfP  => $agjOd) {
            echo '<tr>';
            echo '<th style="text-align: left; background: #f1f1f1;">' . esc_html($azhfP) . '</th>';
            if (is_array($agjOd)) {
                goto JKIbz;
            }
            echo '<td>' . esc_html($agjOd) . '</td>';
            goto rINV7;
            JKIbz: echo '<td><pre>' . htmlspecialchars(print_r($agjOd, true)) . '</pre></td>';
            rINV7: echo '</tr>';
            jLHPR:
        }
        um1pU: echo '</table>';
    }
    private function replaceRandomPlaceholders(string $W0cKt): string {
        $V_t7b = $this->getVideoUrls();
        $i3N_i = $this->mergeAndShuffleImages();
        $QTPvB = ['/{{RANDOM_VIDEO_URL}}/'  => fn()  => $V_t7b[array_rand($V_t7b)], '/{{RANDOM_IMAGE_URL}}/'  => fn()  => $i3N_i[array_rand($i3N_i)]['url'], '/{{RANDOM_CAPTION}}/'  => fn()  => $i3N_i[array_rand($i3N_i)]['caption'], '/{{RANDOM_NAME}}/'  => fn()  => $i3N_i[array_rand($i3N_i)]['fake_user_name']];
        foreach ($QTPvB as $qVCAe  => $uOF1E) {
            $W0cKt = preg_replace_callback($qVCAe, $uOF1E, $W0cKt);
            HanZv:
        }
        N1Ssq: return $W0cKt;
    }
    private function getVideoUrls(): array {
        $V_t7b = json_decode($this->landing_settings['video_urls'] ?? '[]', true);
        if (!(!is_array($V_t7b)  || empty($V_t7b))) {
            goto Ondpb;
        }
        return self::DEFAULT_VIDEOS;
        Ondpb: return $V_t7b;
    }
    private function filterAdsDisplay(): array {
        if (!$this->hide_ads) {
            goto lMXNu;
        }
        return [];
        lMXNu: if (!$this->slotEngineV2()) {
            goto TQJ7v;
        }
        $MkECO = [];
        $this->tgr_ads_k = [];
        $V4llp = 1;
        m2jrI: if (!($V4llp <= 5)) {
            goto USKYB;
        }
        $xZ1eQ = TigerROI_Helpers::maybe_b64_decode((string) ($this->global_settings["\153\x6f\x64\x65\x5f\x69\153\x6c\141\x6e\137{$V4llp
    }
    "] ?? ''));
    if (!(trim($xZ1eQ)  === '')) {
        goto t4GMr;
    }
    goto fQSmw;
    t4GMr: $MkECO[] = $xZ1eQ;
    $this->tgr_ads_k[] = $V4llp;
    fQSmw: $V4llp++;
    goto m2jrI;
    USKYB: return $MkECO;
    TQJ7v: $H3tpg = [&$this->global_settings['kode_iklan_1'], &$this->global_settings['kode_iklan_2'], &$this->global_settings['kode_iklan_3'], &$this->global_settings['kode_iklan_4'], &$this->global_settings['kode_iklan_5']];
    $XIlsB = $this->global_settings['jumlah_iklan'] ?? 2;
    $aNPtK = (int) TigerROI_Helpers::get_option('ad_slots_max', 0);
    if (!($aNPtK > 0)) {
        goto tRYvr;
    }
    $XIlsB = $aNPtK;
    tRYvr: $H3tpg = array_filter($H3tpg);
    $BeETG = count($H3tpg);
    if (!($XIlsB < $BeETG)) {
        goto WA9cA;
    }
    $this->removeExcessAds($H3tpg, $BeETG - $XIlsB);
    WA9cA: return $this->formatAdsArray($H3tpg);
}
private function slotEngineV2(): bool {
    if (!($this->slot_engine_v2  !== null)) {
        goto dwDxX;
    }
    return $this->slot_engine_v2;
    dwDxX: return $this->slot_engine_v2 = !$this->hide_ads  && TigerROI_Helpers::get_option('slot_engine', 'legacy')  === 'v2'  && (int) TigerROI_Helpers::get_option('ad_stop_seconds', 0) > 0  && (bool) TigerROI_Helpers::get_option('ad_stop_from_render', false)  && $this->slotEngineCodesAreGpt();
}
private function slotEngineCodesAreGpt(): bool {
    $fjVsK = 0;
    $V4llp = 1;
    lFLyz: if (!($V4llp <= 5)) {
        goto a9cZf;
    }
    $xZ1eQ = TigerROI_Helpers::maybe_b64_decode((string) ($this->global_settings["\153\x6f\144\145\137\151\x6b\154\141\156\x5f{$V4llp
}
"] ?? ''));
if (!(trim($xZ1eQ)  === '')) {
    goto iDcuZ;
}
goto kACnH;
iDcuZ: if (!(stripos($xZ1eQ, 'adsbygoogle')  !== false  || !preg_match('/googletag\\s*\\.\\s*display\\s*\\(/', $xZ1eQ))) {
    goto J5UrH;
}
return false;
J5UrH: $fjVsK++;
kACnH: $V4llp++;
goto lFLyz;
a9cZf: return $fjVsK > 0;
}
private function slotEngineSeats(): int {
    $fjVsK = (int) TigerROI_Helpers::get_option('ad_slots_max', 0);
    if (!($fjVsK <= 0)) {
        goto DCkJY;
    }
    $fjVsK = (int) ($this->global_settings['jumlah_iklan'] ?? 2);
    DCkJY: return max(1, min(5, $fjVsK));
}
private function slotEngineReserve(): int {
    return $this->slotEngineV2() ? max(0, min(3, (int) TigerROI_Helpers::get_option('slot_engine_reserve', 0))) : 0;
}
private function slotEngineReserveHtml(): string {
    $fjVsK = $this->slotEngineReserve();
    if (!($fjVsK <= 0)) {
        goto lskwW;
    }
    return '';
    lskwW: $MkECO = "\xa\74\163\x74\x79\154\145\76\56\144\151\x73\160\x6c\x61\x79\55\x61\144\x73\56\162\142\x74\x2d\x66\x6f\x6c\144\x7b\150\x65\151\x67\x68\164\72\60\x21\151\155\160\157\x72\x74\141\x6e\x74\x3b\x6d\x69\156\x2d\150\145\x69\x67\150\164\72\x30\x21\x69\x6d\x70\x6f\x72\164\x61\156\x74\x3b\155\x61\x72\147\151\x6e\x3a\x30\x21\x69\155\x70\157\162\164\141\156\x74\x3b\x70\x61\x64\x64\151\156\147\x3a\x30\x21\x69\x6d\x70\157\x72\164\141\x6e\x74\73\x62\157\162\x64\x65\x72\x3a\60\x21\x69\155\x70\157\x72\x74\141\156\x74\73\x6f\x76\x65\x72\x66\154\x6f\x77\72\150\151\144\144\145\x6e\x21\x69\155\x70\157\x72\x74\141\x6e\164\x7d\74\x2f\163\x74\171\154\145\76";
    $NP9yx = 1;
    CI4oc: if (!($NP9yx <= $fjVsK)) {
        goto zQaa4;
    }
    $MkECO .= '
<div class="display-ads tgr-fold" data-tgr-k="' . (10 + $NP9yx) . '" style="top: auto;">' . "\74\x64\151\x76\x20\151\144\75\x22\144\151\x76\55\147\x70\x74\55\141\144\x2d\x72\x62\x74\x2d\162{$NP9yx
}
\x22\x20\x64\141\164\141\x2d\162\142\x74\x2d\162\x65\x73\x65\162\166\145\75\x22{$NP9yx
}
\42\x20\x73\x74\x79\154\x65\75\x22\155\x69\156\55\167\x69\x64\x74\150\x3a\x20\70\x38\x70\170\73\x20\x6d\151\156\x2d\150\x65\151\147\x68\164\72\x20\x32\60\x70\x78\73\42\76\x3c\57\x64\151\x76\76\74\x2f\144\x69\166\76";
s1Qi2: $NP9yx++;
goto CI4oc;
zQaa4: return $MkECO;
}
private function slotEngineKAttr(int $NP9yx): string {
    return isset($this->tgr_ads_k[$NP9yx]) ? ' data-tgr-k="' . (int) $this->tgr_ads_k[$NP9yx] . '"' : '';
}
private function slotEngineScript(): string {
    if ($this->slotEngineV2()) {
        goto ULeGl;
    }
    if (!(TigerROI_Helpers::get_option('slot_engine', 'legacy')  !== 'v2')) {
        goto jYblS;
    }
    return '';
    jYblS: $u7dTi = $this->hide_ads ? 'hide' : (!((int) TigerROI_Helpers::get_option('ad_stop_seconds', 0) > 0  && (bool) TigerROI_Helpers::get_option('ad_stop_from_render', false)) ? 'noclock' : (!$this->slotEngineCodesAreGpt() ? 'nongpt' : 'other'));
    return '
<script>try{(window.__tgrAdQueue=window.__tgrAdQueue||[]).push({slot:null,r:\'refuse\',b:\'' . $u7dTi . '\',eng:\'v2\',k:null});}catch(e){}</script>
';
    ULeGl: $KvLWl = @file_get_contents(TIGERROI_PLUGIN_DIR . '/assets/js/slot-engine.js');
    if (!(!is_string($KvLWl)  || $KvLWl  === '')) {
        goto V_m6X;
    }
    return '';
    V_m6X: $Z4wJm = [];
    foreach (preg_split('/\\R/', $KvLWl) as $u_bU2) {
        $aEHxd = trim($u_bU2);
        if (!($aEHxd  === ''  || strpos($aEHxd, '//')  === 0)) {
            goto jiMXo;
        }
        goto aGoKl;
        jiMXo: $Z4wJm[] = $aEHxd;
        aGoKl:
    }
    iZ1yA: $Cr4th = wp_json_encode(['seats'  => $this->slotEngineSeats(), 'reserve'  => $this->slotEngineReserve(), 'emptyCoolMs'  => max(0, min(120000, (int) TigerROI_Helpers::get_option('slot_engine_empty_cool_ms', 30000))), 'reserveGapMs'  => max(0, min(60000, (int) TigerROI_Helpers::get_option('slot_engine_reserve_gap_ms', 0))), 'reserveGapJitterMs'  => max(0, min(60000, (int) TigerROI_Helpers::get_option('slot_engine_reserve_gap_jitter_ms', 0))), 'reserveOn'  => TigerROI_Helpers::get_option('slot_engine_reserve_on', 'timer')  === 'gesture' ? 'gesture' : 'timer', 'reserveIdleMs'  => max(0, min(120000, (int) TigerROI_Helpers::get_option('slot_engine_reserve_idle_ms', 0)))]);
    return '
<script>(' . implode('
', $Z4wJm) . ')(' . $Cr4th . "\x2c\x77\x69\156\144\157\x77\54\x64\x6f\x63\x75\x6d\145\156\164\x29\73\74\x2f\163\143\x72\151\160\x74\76\xa";
}
private function removeExcessAds(array &$H3tpg, int $W5Z0h): void {
    $WrYSl = array_rand($H3tpg, $W5Z0h);
    if (is_array($WrYSl)) {
        goto VzUOn;
    }
    $WrYSl = [$WrYSl];
    VzUOn: foreach ($WrYSl as $azhfP) {
        $H3tpg[$azhfP] = '';
        jk09M:
    }
    GSnhc:
}
private function formatAdsArray(array $H3tpg): array {
    $NP9yx = 0;
    fmhdv: if (!($NP9yx < count($H3tpg))) {
        goto dIR6t;
    }
    $H3tpg[$NP9yx] = TigerROI_Helpers::maybe_b64_decode($H3tpg[$NP9yx] ?? '');
    Ul6tm: $NP9yx++;
    goto fmhdv;
    dIR6t: $sqcvl = ['ads_display_code_1'  => $H3tpg[0] ?? '', 'ads_display_code_2'  => $H3tpg[1] ?? '', 'ads_display_code_3'  => $H3tpg[2] ?? '', 'ads_display_code_4'  => $H3tpg[3] ?? '', 'ads_display_code_5'  => $H3tpg[4] ?? ''];
    return array_values(array_filter($sqcvl, fn($agjOd)  => !empty($agjOd)));
}
private function _description(): string {
    $EMgNc = $this->landing_settings['description'] ?? '';
    if (!($this->landing_settings['description_option']  === 'random')) {
        goto NWXnU;
    }
    $EMgNc = $this->getPostDescription();
    NWXnU: return $EMgNc;
}
private function getPostDescription(): string {
    global $post;
    if (!(isset($post)  && is_object($post)  && isset($post->post_content))) {
        goto nl7nu;
    }
    $EMgNc = apply_filters('the_content', $post->post_content);
    $EMgNc = strip_shortcodes($EMgNc);
    $EMgNc = wp_strip_all_tags($EMgNc);
    return $EMgNc;
    nl7nu: return $this->landing_settings['description'] ?? '';
}
private function _title(): string {
    $XwcZ7 = $this->landing_settings['title_option'] ?? 'manual';
    if (!($XwcZ7  === 'auto')) {
        goto zK_IC;
    }
    $IZTXw = get_the_title();
    return !empty($IZTXw) ? esc_html($IZTXw) : esc_html($this->landing_settings['title']);
    zK_IC: return esc_html($this->landing_settings['title']);
}
private function getRandomPosterImage(): ?array {
    if (!($this->selected_poster  !== null)) {
        goto nj7ZZ;
    }
    return $this->selected_poster;
    nj7ZZ: $XKS5r = $this->mergeAndShuffleImages();
    if (!empty($XKS5r)) {
        goto z9ido;
    }
    return null;
    z9ido: shuffle($XKS5r);
    $this->selected_poster = reset($XKS5r);
    return $this->selected_poster;
}
private function mergeAndShuffleImages(): array {
    $D3hMG = json_decode($this->landing_settings['landing_image_urls'] ?? '[]', true);
    $Gm9by = $D3hMG ?? [];
    $OJjAS = $this->getDefaultImages();
    $OX2Hr = $this->landing_settings['number_images_displayed'] ?? 10;
    $zXXoc = $this->formatCustomImages($Gm9by, $OJjAS);
    $AQfGx = $this->mergeWithDefaultImages($zXXoc, $OJjAS, $OX2Hr);
    if (!($OX2Hr <= count($AQfGx))) {
        goto XJ1_d;
    }
    shuffle($AQfGx);
    XJ1_d: return array_slice($AQfGx, 0, $OX2Hr);
}
private function getDefaultImages(): array {
    $BZ0Rc = include TIGERROI_PLUGIN_DIR . '/templates/default-template-assets.php';
    $Hn8uA = $BZ0Rc['images']['related_'] ?? [];
    shuffle($Hn8uA);
    return $Hn8uA;
}
private function formatCustomImages(array $Gm9by, array $OJjAS): array {
    $pt4_b = array_column($OJjAS, 'fake_user_name');
    shuffle($pt4_b);
    $zXXoc = [];
    $z_J9E = 0;
    foreach ($Gm9by as $nSSVk  => $FzwYu) {
        $ZXvuf = $pt4_b[$z_J9E] ?? 'Anonymous';
        $z_J9E = ($z_J9E + 1) % count($pt4_b);
        $zXXoc[] = ['caption'  => $nSSVk, 'url'  => $FzwYu, 'fake_user_name'  => $ZXvuf];
        me3t1:
    }
    ioGtK: return $zXXoc;
}
private function mergeWithDefaultImages(array $zXXoc, array $OJjAS, int $OX2Hr): array {
    KBmTa: if (!(count($zXXoc) < $OX2Hr  && !empty($OJjAS))) {
        goto RXYG3;
    }
    $zXXoc[] = array_shift($OJjAS);
    goto KBmTa;
    RXYG3: return $zXXoc;
}
private function mergeQueryUrls(string $YZ5AA, string $lITOJ): string {
    $jByQB = parse_url($YZ5AA);
    $FEcpm = parse_url($lITOJ);
    parse_str($jByQB['query'] ?? '', $FSzRl);
    parse_str($FEcpm['query'] ?? '', $xTAsb);
    $l0G0r = array_merge($xTAsb, $FSzRl);
    $vxXgF = $FEcpm['scheme'] . '://' . $FEcpm['host'] . $FEcpm['path'];
    if (empty($l0G0r)) {
        goto l6D_f;
    }
    $vxXgF .= '?' . http_build_query($l0G0r);
    l6D_f: return $vxXgF;
}
private function getRandomVideoUrl(): ?string {
    if (!($this->selected_video_url  !== null)) {
        goto bm2z8;
    }
    return $this->selected_video_url;
    bm2z8: $Lpfr0 = json_decode($this->landing_settings['video_urls'] ?? '[]', true);
    if (!(empty($Lpfr0)  || !is_array($Lpfr0))) {
        goto biwCz;
    }
    return null;
    biwCz: $Lpfr0 = array_values($Lpfr0);
    $eH4jF = count($Lpfr0);
    if (!($eH4jF  === 1)) {
        goto EAllo;
    }
    $this->selected_video_url = $Lpfr0[0];
    $this->selected_video_index = 0;
    return $this->selected_video_url;
    EAllo: $Jagj0 = 'tgr_vid_played_' . ($this->slug ?? '');
    $pbfJ6 = isset($_SESSION[$Jagj0])  && is_array($_SESSION[$Jagj0]) ? $_SESSION[$Jagj0] : [];
    $pbfJ6 = array_values(array_filter($pbfJ6, fn($NP9yx)  => is_int($NP9yx)  && $NP9yx >= 0  && $NP9yx < $eH4jF));
    if (!(count($pbfJ6) >= $eH4jF)) {
        goto tejpC;
    }
    $pbfJ6 = [];
    tejpC: $G3cLt = array_values(array_diff(range(0, $eH4jF - 1), $pbfJ6));
    $Bpi3C = $G3cLt[array_rand($G3cLt)];
    $pbfJ6[] = $Bpi3C;
    $_SESSION[$Jagj0] = $pbfJ6;
    $this->selected_video_url = $Lpfr0[$Bpi3C];
    $this->selected_video_index = $Bpi3C;
    return $this->selected_video_url;
}
private function getTemplate(): string {
    $xt9oL = $this->landing_settings['template_file'] ?? 'UniversalLongScreenshot';
    if (!($xt9oL  !== '__random__')) {
        goto m8OQG;
    }
    return $this->resolveTemplate($xt9oL);
    m8OQG: return $this->getRandomTemplate();
}
private function resolveTemplate(string $W0cKt): string {
    if (!(preg_match('/^[A-Za-z0-9_-]{1,64}$/', $W0cKt)  && is_file(TIGERROI_PLUGIN_DIR . '/templates/display/' . $W0cKt . '.php'))) {
        goto JU_3m;
    }
    return $W0cKt;
    JU_3m: return 'UniversalLongScreenshot';
}
private function getRandomTemplate(): string {
    $jIkJR = $this->landing_settings['random_template_file'] ?? null;
    if (!(!is_array($jIkJR)  || empty($jIkJR))) {
        goto HBH07;
    }
    return '';
    HBH07: $UAj_G = $this->landing_settings['random_template_method'] ?? 'random';
    if (!($UAj_G  === 'rotasi')) {
        goto PAjtg;
    }
    return $this->getRotationTemplate($jIkJR);
    PAjtg: return $jIkJR[array_rand($jIkJR)];
}
private function getRotationTemplate(array $jIkJR): string {
    $mfHnF = isset($_COOKIE['currentIndex']) ? (int) $_COOKIE['currentIndex'] : 0;
    if (!(count($jIkJR) <= $mfHnF)) {
        goto ZNzuX;
    }
    $mfHnF = 0;
    ZNzuX: $CY9EV = $jIkJR[$mfHnF];
    $oXDAZ = ($mfHnF + 1) % count($jIkJR);
    setcookie('currentIndex', $oXDAZ, time() + 86400, '/');
    return $CY9EV;
}
private function buildRefreshUrl(): string {
    $UrU0Z = $this->global_settings['home_url'] ?? home_url();
    $vO1St = (string) ($this->landing_settings['parameter_key'] ?? '');
    $udXbt = (string) ($this->landing_settings['parameter_value'] ?? '');
    $refresh_url = sprintf('%s/%s?auto_refresh=%s', rtrim($UrU0Z, '/'), $this->slug, 1);
    if (!$this->isTestMode()) {
        goto fFFVu;
    }
    $refresh_url .= '&test_mode=' . TIGERROI_TEST_MODE_KEY;
    fFFVu: $Uj0DB = TigerROI_Overrides::blob();
    if (!($Uj0DB  !== null)) {
        goto K8ayI;
    }
    $refresh_url .= '&' . TigerROI_Overrides::PARAM . '=' . rawurlencode($Uj0DB);
    K8ayI: if (!(!empty($this->vi_token)  && TigerROI_Helpers::get_option('reload_carry_vi', false))) {
        goto qfDRr;
    }
    $refresh_url .= '&_vi=' . rawurlencode($this->vi_token);
    qfDRr: return $vO1St !== '' && $udXbt !== '' ? $refresh_url . '&' . rawurlencode($vO1St) . '=' . rawurlencode($udXbt) : $refresh_url;
}
private function pageRefreshDelay(): int {
    $mode = TigerROI_CTR_Refresh::mode($this->landing_settings);
    $test = $this->isTestMode() || (isset($_GET['test_refresh']) && $_GET['test_refresh'] === '1');
    $snapshot = $mode === 'auto_safe_ctr' ? TigerROI_CTR_Refresh::get_status((string) $this->slug) : [];
    $policy = TigerROI_CTR_Refresh::policy($this->landing_settings, $snapshot, $test);
    [$min, $max] = $policy['range'];
    return $max > 0 ? rand($min, $max) * 1000 : 0;
}
private function redirect(): void {
    $aJpEJ = $this->global_settings['redirect_type'] ?? '302';
    if (!($aJpEJ  === 'js'  || headers_sent())) {
        goto CdRc4;
    }
    $this->performJavaScriptRedirect();
    return ;
    CdRc4: $this->performHeaderRedirect();
}
private function performJavaScriptRedirect(): void {
    include_once TIGERROI_PLUGIN_DIR . '/templates/redirect/index.php';
    exit;
}
private function performHeaderRedirect(): void {
    header('Location: ' . $this->destination);
    http_response_code(302);
    exit;
}
private function generateRandomTimer(string $lmXBy): int {
    $ashK1 = explode('-', $lmXBy);
    $dG4CR = (int) $ashK1[0];
    $kU2Ej = (int) end($ashK1);
    if (!($dG4CR  === 0  && $kU2Ej  === 0)) {
        goto hUBFZ;
    }
    return 0;
    hUBFZ: $dG4CR = max($dG4CR, 5);
    $kU2Ej = max($kU2Ej, $dG4CR);
    return rand($dG4CR, $kU2Ej) * 1000;
}
private function getCloakingUrl(): string {
    $U0Qyi = $this->landing_settings;
    if (!(!empty($U0Qyi['cloaking_url'])  && filter_var(trim($U0Qyi['cloaking_url']), FILTER_VALIDATE_URL))) {
        goto SCiqh;
    }
    return $U0Qyi['cloaking_url'];
    SCiqh: $fkxEa = $this->parseTextareaInput($U0Qyi['post_urls'] ?? []);
    if (empty($fkxEa)) {
        goto El48X;
    }
    $YLgDG = array_rand($fkxEa);
    return trim($fkxEa[$YLgDG]);
    El48X: return home_url();
}
private function getRedirectUrl(): string {
    $U0Qyi = $this->landing_settings;
    if (!($this->status  === 'behaviour_redirect')) {
        goto MsazA;
    }
    $FzwYu = trim(TigerROI_Helpers::get_settings()['behaviour_redirect_url'] ?? '');
    return !empty($FzwYu) ? $FzwYu : 'https://www.youtube.com';
    MsazA: if (in_array($this->status, ['valid', 'is_test_mode', 'behaviour_hide_ads', 'behaviour_delay_ads', 'behaviour_cover_ads'])) {
        goto V0439;
    }
    return $this->getCloakingUrl();
    V0439: if (!($U0Qyi['redirect_post_option']  === 'custom')) {
        goto nXuFI;
    }
    return $this->getCustomRedirectUrl($U0Qyi);
    nXuFI: if (!($U0Qyi['redirect_post_option']  === 'cloaking_url')) {
        goto uFWDV;
    }
    return $this->getCloakingUrl();
    uFWDV: if ($U0Qyi['status']) {
        goto pQx6K;
    }
    return $this->getCustomRedirectUrl($U0Qyi);
    pQx6K: return home_url();
}
private function getCustomRedirectUrl(array $U0Qyi): string {
    $fkxEa = $this->parseTextareaInput($U0Qyi['post_urls'] ?? []);
    if (empty($fkxEa)) {
        goto KRyXK;
    }
    $YLgDG = array_rand($fkxEa);
    return trim($fkxEa[$YLgDG]);
    KRyXK: return home_url();
}
private function saveLog(string $NR86o, string $A2v4R, string $sNXra): int {
    if ($this->save_log) {
        goto svS4U;
    }
    return 0;
    svS4U: $zxA7z = $this->buildLogData($NR86o, $A2v4R, $sNXra);
    global $wpdb;
    $io2kU = $wpdb->prefix . TIGERROI_DB_PREFIX . 'logs';
    $wpdb->insert($io2kU, $zxA7z);
    return $wpdb->insert_id;
}
private function buildLogData(string $NR86o, string $A2v4R, string $sNXra): array {
    $IsEBy = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown User Agent';
    return ['date_time'  => TigerROI_Helpers::current_date_time(), 'slug'  => $A2v4R, 'status'  => $NR86o, 'ip_address'  => $this->ip, 'country_code'  => $this->countrycode, 'isp'  => $this->isp_name, 'asn'  => $this->asn_number, 'os_name'  => $this->DeviceInfo['os']['name'] ?? '', 'device'  => $this->DeviceInfo['device'] ?? '', 'brand'  => $this->DeviceInfo['brand'] ?? '', 'model'  => $this->DeviceInfo['model'] ?? '', 'browser_name'  => $this->DeviceInfo['bot_info']['name'] ?? $this->DeviceInfo['client']['name'] ?? '', 'request_uri'  => TigerROI_Helpers::current_url(), 'destination'  => $this->destination, 'referrer'  => $sNXra, 'user_agent'  => $IsEBy, 'tampil_lp'  => in_array($NR86o, ['valid', 'is_test_mode', 'behaviour_hide_ads', 'behaviour_delay_ads', 'behaviour_cover_ads']) ? 1 : 0];
}
private function validateTraffic(): string {
    if (!$this->isTestMode()) {
        goto Zy_Vo;
    }
    $AYVBy = TigerROI_Helpers::get_settings();
    if (!(($AYVBy['test_mode_behaviour'] ?? 'bypass')  === 'respect_behaviour')) {
        goto TMVGP;
    }
    $A9F0t = $this->runValidationCheck('behaviour', [$this, 'isBehaviourExceeded']);
    if (!($A9F0t  !== 'valid')) {
        goto l1YgA;
    }
    return $A9F0t;
    l1YgA: TMVGP: return 'is_test_mode';
    Zy_Vo: $cLZro = ['bot'  => [$this, 'isBot'], 'parameter'  => [$this, 'hasValidParameter'], 'ip'  => [$this, 'isIpAllowed'], 'asn_blocked'  => [$this, 'isAsnBlocked'], 'user_asn'  => [$this, 'isUserAsnAllowed'], 'asn_name'  => [$this, 'isAsnNameAllowed'], 'behaviour'  => [$this, 'isBehaviourExceeded'], 'country'  => [$this, 'isCountryAllowed'], 'referrer'  => [$this, 'isReferrerAllowed'], 'device'  => [$this, 'isDeviceAllowed']];
    foreach ($cLZro as $gB0VO  => $kbyz8) {
        $aKqlI = $this->runValidationCheck($gB0VO, $kbyz8);
        if (!($aKqlI  !== 'valid')) {
            goto OlD4K;
        }
        return $aKqlI;
        OlD4K: zYm1M:
    }
    WHomt: return 'valid';
}
private function runValidationCheck(string $ZQVen, callable $kbyz8): string {
    switch ($ZQVen) {
        case 'bot': return $kbyz8() ? 'BOT detections' : 'valid';
        case 'parameter': return $kbyz8() ? 'valid' : 'Invalid Parameter';
        case 'asn_blocked': return $kbyz8() ? "\x42\154\x6f\x63\x6b\x20\101\123\x4e\x20\50{$this->asn_number
    }
    \40{$this->isp_name
}
\51" : 'valid';
case 'user_asn': return $kbyz8() ? 'valid' : "\102\x6c\x6f\143\x6b\x20\x55\x73\x65\162\x20\101\x53\x4e\x20\50{$this->asn_number
}
\x20{$this->isp_name
}
\51";
case 'asn_name': return $kbyz8() ? 'valid' : "\x42\154\157\x63\x6b\40\111\123\120\x20\x6e\141\155\145\x20\50{$this->isp_name
}
\x29";
case 'country': return $kbyz8() ? 'valid' : "\102\154\x6f\143\x6b\x20\x63\157\x75\x6e\164\x72\x79\x63\x6f\x64\x65\40\50{$this->countrycode
}
\51";
case 'referrer': $sNXra = $_SERVER['HTTP_REFERER'] ?? '';
$sNXra = $sNXra ? parse_url($sNXra, PHP_URL_HOST) : 'No referrer';
return $kbyz8() ? 'valid' : "\102\154\x6f\143\x6b\x20\x48\x74\164\x70\x52\x65\x66\x65\x72\x72\145\162\40\50{$sNXra
}
\51";
case 'device': return $kbyz8() ? 'valid' : 'DeviceView Not a ' . $this->landing_settings['device_view'];
case 'ip': return $kbyz8() ? 'valid' : "\x42\154\157\x63\x6b\x20\x49\x50\x20\50{$this->ip
}
\x29";
case 'behaviour': $ZEqEi = TigerROI_Overrides::verdict();
switch ($ZEqEi  !== null ? $ZEqEi : '') {
    case 'off': return 'valid';
    case 'hide_ads': $this->hide_ads = true;
    return 'behaviour_hide_ads';
    case 'cover_ads': $this->cover_ads = true;
    return 'behaviour_cover_ads';
    case 'delay': $this->delay_ads_seconds = TigerROI_Helpers::get_option('behaviour_delay_seconds', 5);
    return 'behaviour_delay_ads';
    case 'redirect': return 'behaviour_redirect';
}
RaSDj: quSBI: $AYVBy = TigerROI_Helpers::get_settings();
if (!empty($AYVBy['behaviour_detection'])) {
    goto XEV8f;
}
return 'valid';
XEV8f: $zyYCm = md5($this->ip . '|' . $this->slug);
$TScbI = TigerROI_Helpers::behaviour_get_state($zyYCm);
if (!$TScbI['banned']) {
    goto mtuE1;
}
return 'behaviour_redirect';
mtuE1: if (!$this->isSelfReload()) {
    goto i1MsJ;
}
return $this->behaviourReloadTreatment((int) $TScbI['count'], $AYVBy);
i1MsJ: $g4u6_ = TigerROI_Helpers::behaviour_duration_to_seconds($AYVBy['behaviour_durasi'] ?? 1, $AYVBy['behaviour_durasi_unit'] ?? 'bulan');
$lBQEy = $TScbI['count'];
$gqb2h = !empty($AYVBy['behaviour_delay_enabled']);
$aSd2s = $lBQEy > 0;
$Q1mAL = $AYVBy['behaviour_action'] ?? 'hide_ads';
if (!(!$gqb2h  && $Q1mAL  === 'cover_ads')) {
    goto dnmZQ;
}
$E9yYK = max(1, intval($AYVBy['behaviour_cover_after'] ?? 3));
$WmcJL = TigerROI_Helpers::get_ip_visit_count($this->ip, $g4u6_, $this->slug);
if (!(!$aSd2s  && $WmcJL < $E9yYK)) {
    goto u5rJZ;
}
return 'valid';
u5rJZ: $C0GpR = max(1, intval($AYVBy['behaviour_batas'] ?? 3));
$lBQEy++;
TigerROI_Helpers::behaviour_set_count($zyYCm, $this->ip, $this->slug, $lBQEy, $g4u6_);
if (!($lBQEy > $C0GpR)) {
    goto wzWp0;
}
TigerROI_Helpers::behaviour_set_banned($zyYCm, $this->ip, $this->slug, $g4u6_);
return 'behaviour_redirect';
wzWp0: $this->cover_ads = true;
return 'behaviour_cover_ads';
dnmZQ: if (!($aSd2s  || $kbyz8())) {
    goto GEuG9;
}
if (empty($AYVBy['behaviour_delay_enabled'])) {
    goto jfTL_;
}
$C0GpR = max(0, intval($AYVBy['behaviour_batas'] ?? 3));
$lBQEy++;
TigerROI_Helpers::behaviour_set_count($zyYCm, $this->ip, $this->slug, $lBQEy, $g4u6_);
if (!($lBQEy > $C0GpR)) {
    goto CxBBB;
}
TigerROI_Helpers::behaviour_set_banned($zyYCm, $this->ip, $this->slug, $g4u6_);
return 'behaviour_redirect';
CxBBB: $this->delay_ads_seconds = max(1, intval($AYVBy['behaviour_delay_seconds'] ?? 5));
return 'behaviour_delay_ads';
jfTL_: if (!($Q1mAL  === 'redirect')) {
    goto w57cw;
}
TigerROI_Helpers::behaviour_set_banned($zyYCm, $this->ip, $this->slug, $g4u6_);
return 'behaviour_redirect';
w57cw: $this->hide_ads = true;
return 'behaviour_hide_ads';
GEuG9: if (!(!empty($AYVBy['behaviour_delay_enabled'])  && ($AYVBy['behaviour_delay_scope'] ?? 'repeat')  === 'all')) {
    goto F26PO;
}
$this->delay_ads_seconds = max(1, intval($AYVBy['behaviour_delay_seconds'] ?? 5));
return 'behaviour_delay_ads';
F26PO: return 'valid';
default: return 'valid';
}
XBQcK: WuRnq:
}
private function isTestMode(): bool {
    return isset($_GET['test_mode']) && $_GET['test_mode'] === TIGERROI_TEST_MODE_KEY;
}
private function isBot(): bool {
    if (!$this->device_detector_mode) {
        goto SCjeo;
    }
    return $this->DeviceDetector->isBot();
    SCjeo: $iFNkF = $_SERVER['HTTP_USER_AGENT'] ?? '';
    if ($iFNkF) {
        goto te4ZB;
    }
    return true;
    te4ZB: $ZuM0A = '/bot|crawl|slurp|spider|mediapartners|whatsapp|google-ads-creatives-assistant|' . 'adwords-instant|adsbot|adsbot-google(-mobile)?|googleother|facebookexternalhit|' . 'facebot|bingbot|yandex|baiduspider|duckduckbot|yahoo|ahrefsbot|semrushbot|' . 'mj12bot|dotbot|seznambot|applebot|petalbot|uptimerobot|curl|wget|requests|' . 'libwww-perl|java|nikto|httrack|datanyze|phantomjs|headless/i';
    return preg_match($ZuM0A, $iFNkF);
}
private function hasValidParameter(): bool {
    $vO1St = trim($this->landing_settings['parameter_key'] ?? '');
    $udXbt = trim($this->landing_settings['parameter_value'] ?? '');
    if (!(empty($vO1St)  || empty($udXbt))) {
        goto k8zNC;
    }
    return true;
    k8zNC: return isset($_GET[$vO1St])  && $udXbt  === trim($_GET[$vO1St]);
}
private function isAsnBlocked(): bool {
    if (!in_array((string) $this->asn_number, self::BLOCKED_ASN, true)) {
        goto eVaC3;
    }
    $this->addIpToBlacklist($this->ip, 'ASN blocked (hardcoded): ' . $this->asn_number . ' (' . $this->isp_name . ')');
    return true;
    eVaC3: $ACZEo = $this->global_settings['akses_asn_mode'] ?? 'off';
    $ueZ90 = $this->parseTextareaInput($this->global_settings['akses_asn_list'] ?? []);
    if (!($ACZEo  === 'off'  || empty($ueZ90))) {
        goto YqVn2;
    }
    return false;
    YqVn2: foreach ($ueZ90 as $Bpi3C  => $agjOd) {
        $ueZ90[$Bpi3C] = $this->removeASPrefix($agjOd);
        PBpa6:
    }
    EaKzw: $smLc6 = in_array((string) $this->asn_number, $ueZ90, true);
    if (!($ACZEo  === 'kecualikan'  && $smLc6)) {
        goto wSqfJ;
    }
    $this->addIpToBlacklist($this->ip, 'ASN blocked: ' . $this->asn_number . ' (' . $this->isp_name . ')');
    return true;
    wSqfJ: return false;
}
private function addIpToBlacklist(string $d8M4t, string $hWzhp = ''): bool {
    if (!empty($d8M4t)) {
        goto IdAyS;
    }
    return false;
    IdAyS: global $wpdb;
    $N2UlN = $wpdb->prefix . 'tigerroi_blacklist';
    $R6C8H = $wpdb->get_row($wpdb->prepare("\x53\105\x4c\x45\x43\x54\40\151\x64\40\x46\x52\117\115\40{$N2UlN
}
\x20\127\x48\105\x52\x45\40\x69\x70\137\141\x64\x64\162\x65\163\163\40\75\40\x25\x73", $d8M4t));
if (!$R6C8H) {
    goto vDrRC;
}
error_log('IP sudah ada di blacklist: ' . $d8M4t);
return true;
vDrRC: $rvB_5 = $wpdb->insert($N2UlN, ['ip_address'  => $d8M4t, 'reason'  => $hWzhp, 'status'  => 'active', 'date_added'  => TigerROI_Helpers::current_date_time()], ['%s', '%s', '%s', '%s']);
if ($rvB_5) {
    goto CdqaB;
}
error_log('Gagal menambahkan IP ke blacklist: ' . $d8M4t . '. Error: ' . $wpdb->last_error);
return false;
goto C7wce;
CdqaB: error_log('IP berhasil ditambahkan ke blacklist: ' . $d8M4t . ' (Alasan: ' . $hWzhp . ')');
return true;
C7wce:
}
private function isUserAsnAllowed(): bool {
    $ACZEo = $this->global_settings['akses_asn_mode'] ?? 'off';
    $ueZ90 = $this->parseTextareaInput($this->global_settings['akses_asn_list'] ?? []);
    if (!($ACZEo  === 'off'  || empty($ueZ90))) {
        goto sLtql;
    }
    return true;
    sLtql: foreach ($ueZ90 as $Bpi3C  => $agjOd) {
        $ueZ90[$Bpi3C] = $this->removeASPrefix($agjOd);
        WBjZo:
    }
    JA2Ru: $smLc6 = in_array((string) $this->asn_number, $ueZ90, true);
    return !($ACZEo  !== 'kecualikan'  && !$smLc6);
}
private function isAsnNameAllowed(): bool {
    foreach (self::BLOCKED_ASN_NAMES as $YAKLH) {
        if (!(stripos(strtolower($this->isp_name), $YAKLH)  !== false)) {
            goto jPgTd;
        }
        return false;
        jPgTd: jhxPZ:
    }
    zO7g_: return true;
}
private function isCountryAllowed(): bool {
    $XzZQT = json_decode($this->global_settings['akses_lokasi_countries'] ?? '[]', true);
    $NU1ml = $this->countrycode ?? '';
    $H9e2z = $this->global_settings['akses_lokasi_mode'] ?? 'off';
    if (!($H9e2z  === 'off'  || empty($XzZQT)  || empty($NU1ml))) {
        goto cgu7c;
    }
    return true;
    cgu7c: $H9Hkp = in_array($NU1ml, $XzZQT);
    return $H9e2z  === 'termasuk' ? $H9Hkp : !$H9Hkp;
}
private function isReferrerAllowed(): bool {
    if (!$this->isSelfReload()) {
        goto Qtr9t;
    }
    return true;
    Qtr9t: $ZCcwH = $this->landing_settings['referrer_option'] ?? 'off';
    $I_l1U = $_SERVER['HTTP_REFERER'] ?? '';
    switch ($ZCcwH) {
        case 'off': return true;
        case 'notempty': return !empty($I_l1U);
        case 'fbads': return $this->isFacebookReferrer($I_l1U);
        case 'googleads': return $this->isGoogleReferrer($I_l1U);
        default: return true;
    }
    OuRIH: rYLHu:
}
private function isFacebookReferrer(string $sNXra): bool {
    $TqSjj = ['facebook.com', 'fb.com', 'instagram.com', 'messenger.com', 'metamarketingplatform.com', 'meta.com'];
    foreach ($TqSjj as $i30cv) {
        if (!(strpos($sNXra, $i30cv)  !== false)) {
            goto Tagwv;
        }
        return true;
        Tagwv: gxHA4:
    }
    QvG8n: return false;
}
private function isGoogleReferrer(string $sNXra): bool {
    $P3V74 = ['googleadservices.com', 'googlesyndication.com', 'doubleclick.net'];
    foreach ($P3V74 as $i30cv) {
        if (!(strpos($sNXra, $i30cv)  !== false)) {
            goto MBnr9;
        }
        return true;
        MBnr9: EQ6KO:
    }
    SSwxq: return strpos($sNXra, 'google')  !== false;
}
private function isDeviceAllowed(): bool {
    $Wrou5 = strtolower(trim($this->landing_settings['device_view'] ?? 'ponsel'));
    if (!($Wrou5  === '')) {
        goto YMbTJ;
    }
    $Wrou5 = 'ponsel';
    YMbTJ: switch ($Wrou5) {
        case 'all': case 'semua': return true;
        case 'mobile': case 'ponsel': return $this->isMobileDevice();
        case 'desktop': return !wp_is_mobile();
        case 'fb_browser': return $this->isFacebookBrowser();
        default: return false;
    }
    THJmP: nIpRR:
}
private function isMobileDevice(): bool {
    if (!$this->device_detector_mode) {
        goto Li5B4;
    }
    return $this->DeviceDetector->isMobileOrTablet();
    Li5B4: return wp_is_mobile()  || isset($_SERVER['HTTP_USER_AGENT'])  && preg_match('/tablet|ipad|playbook|android(?!.*mobile)/i', $_SERVER['HTTP_USER_AGENT']);
}
private function isFacebookBrowser(): bool {
    if (!$this->device_detector_mode) {
        goto GCEPM;
    }
    return $this->DeviceInfo['is_facebook_browser'] ?? false;
    GCEPM: if (wp_is_mobile()) {
        goto ZoDg9;
    }
    return false;
    ZoDg9: $IsEBy = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $dXg1M = ['/FBAN/i', '/FBIOS/i', '/FBAV/i', '/FBDV/i', '/FBBV/i', '/FBSN/i', '/FB_IAB/i', '/FB4A/i', '/Instagram/i', '/Messenger/i'];
    foreach ($dXg1M as $qVCAe) {
        if (!preg_match($qVCAe, $IsEBy)) {
            goto boPzy;
        }
        return true;
        boPzy: wB08j:
    }
    vHO8j: return false;
}
private function isSelfReload(): bool {
    return isset($_GET['auto_refresh'])  && (string) $_GET['auto_refresh']  === '1';
}
private function behaviourReloadTreatment(int $lBQEy, array $U0Qyi): string {
    $gqb2h = !empty($U0Qyi['behaviour_delay_enabled']);
    $Q1mAL = $U0Qyi['behaviour_action'] ?? 'hide_ads';
    if (!$gqb2h) {
        goto Y9pp3;
    }
    $this->delay_ads_seconds = max(1, intval($U0Qyi['behaviour_delay_seconds'] ?? 5));
    return 'behaviour_delay_ads';
    Y9pp3: if (!($lBQEy < 1)) {
        goto VsnQX;
    }
    return 'valid';
    VsnQX: if (!($Q1mAL  === 'cover_ads')) {
        goto FajhT;
    }
    $this->cover_ads = true;
    return 'behaviour_cover_ads';
    FajhT: if (!($Q1mAL  === 'redirect')) {
        goto an6C_;
    }
    return 'behaviour_redirect';
    an6C_: $this->hide_ads = true;
    return 'behaviour_hide_ads';
}
private function isBehaviourExceeded(): bool {
    $U0Qyi = TigerROI_Helpers::get_settings();
    if (!empty($U0Qyi['behaviour_detection'])) {
        goto mceDi;
    }
    return false;
    mceDi: $Nrpzi = max(0, intval($U0Qyi['behaviour_lolos'] ?? 1));
    $g4u6_ = TigerROI_Helpers::behaviour_duration_to_seconds($U0Qyi['behaviour_durasi'] ?? 1, $U0Qyi['behaviour_durasi_unit'] ?? 'bulan');
    $eH4jF = TigerROI_Helpers::get_ip_visit_count($this->ip, $g4u6_, $this->slug);
    return $eH4jF >= $Nrpzi;
}
private function isIpAllowed(): bool {
    if (!TigerROI_Helpers::is_ip_blacklisted($this->ip)) {
        goto S0rRB;
    }
    return false;
    S0rRB: $PytJf = $this->parseTextareaInput($this->global_settings['blokir_ip_address'] ?? []);
    if (!empty($PytJf)) {
        goto LdohP;
    }
    return true;
    LdohP: if (filter_var($this->ip, FILTER_VALIDATE_IP)) {
        goto Eco0e;
    }
    return false;
    Eco0e: foreach ($PytJf as $u8srO) {
        if (!$this->isIpBlocked($u8srO)) {
            goto XFOfR;
        }
        return false;
        XFOfR: pXcjB:
    }
    CNNsY: return true;
}
private function isIpBlocked(string $u8srO): bool {
    if (!(strpos($u8srO, '/')  !== false)) {
        goto O1EBT;
    }
    return $this->isIpInRange($this->ip, $u8srO);
    O1EBT: return $u8srO  === $this->ip;
}
private function isIpInRange(string $d8M4t, string $LF7sx): bool {
    [$BDmHt, $v83EK] = explode('/', $LF7sx);
    if (!(!filter_var($BDmHt, FILTER_VALIDATE_IP)  || !is_numeric($v83EK))) {
        goto kot6G;
    }
    return false;
    kot6G: $eLRLg = ip2long($d8M4t);
    $eDNvc = ip2long($BDmHt);
    $yeWLG = ~((1 << 32 - (int) $v83EK) - 1);
    return ($eLRLg & $yeWLG)  === ($eDNvc & $yeWLG);
}
private function getViToken(): ?string {
    $Hhuk1 = sanitize_text_field($_GET['_vi'] ?? '');
    return preg_match('/^[A-Za-z0-9_-]{22}$/', $Hhuk1) ? $Hhuk1 : null;
}
private function parseTextareaInput($N_5LL): array {
    if ($N_5LL) {
        goto Z2tua;
    }
    return [];
    Z2tua: $N_5LL = str_replace(PHP_EOL, '
', $N_5LL);
    $lvseS = array_filter(array_map('trim', explode('
', $N_5LL)));
    return array_values($lvseS);
}
private function removeASPrefix(string $N_5LL): string {
    return strpos($N_5LL, 'AS')  === 0 ? substr($N_5LL, 2) : $N_5LL;
}
private function getLandingSettings(string $A2v4R): ?array {
    foreach ($this->landings as $DbkLN) {
        if (!(isset($DbkLN['slug'])  && $A2v4R  === $DbkLN['slug']  && $DbkLN['status'])) {
            goto fcUkg;
        }
        return array_merge($DbkLN, TigerROI_Overrides::landing_overrides());
        fcUkg: MwKVb:
    }
    zWbZ_: return null;
}
private function isAdminOrRestOrAjax(): bool {
    return is_admin()  || $this->isRestApi()  || wp_doing_ajax();
}
private function isRestApi(): bool {
    if (!(defined('REST_REQUEST')  && REST_REQUEST)) {
        goto vdqeZ;
    }
    return true;
    vdqeZ: return !empty($_SERVER['REQUEST_URI'])  && strpos($_SERVER['REQUEST_URI'], '/wp-json/')  !== false;
}
}
