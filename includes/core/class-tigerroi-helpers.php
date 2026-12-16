<?php
if (!defined('ABSPATH')) {
    exit;
}
class TigerROI_Helpers {
    private static $settings_cache = null;
    public static function get_settings() {
        if (!(self::$settings_cache  === null)) {
            goto zXpJf;
        }
        $ulAGf = get_option('tigerroi_settings', []);
        $raw_logo = $ulAGf['plugin_logo'] ?? '';
        if (!empty($raw_logo) && filter_var($raw_logo, FILTER_VALIDATE_URL) && stripos($raw_logo, 'RabbitROI') === false && stripos($raw_logo, 'TigerROI') === false) {
            $E3zrS = $raw_logo;
        } else {
            $E3zrS = TIGERROI_PLUGIN_URL . 'assets/images/eslightads-logo.svg';
        }
        $display_name = trim((string) ($ulAGf['plugin_name'] ?? ''));
        if ($display_name === '' || in_array(strtolower($display_name), ['tigerroi', 'rabbitroi', 'eslightads'], true)) {
            $display_name = 'eslightads.id';
        }
        self::$settings_cache = ['plugin_name'  => $display_name, 'plugin_logo'  => $E3zrS, 'locale'  => $ulAGf['plugin_language'] ?? '', 'hidden_login_form'  => !empty($ulAGf['hidden_login_form']), 'url_login'  => $ulAGf['url_login'] ?? 'custom-login', 'aksi_login'  => $ulAGf['aksi_login'] ?? '403', 'test_mode_behaviour'  => in_array($ulAGf['test_mode_behaviour'] ?? '', ['bypass', 'respect_behaviour']) ? $ulAGf['test_mode_behaviour'] : 'bypass', 'vi_gate_enabled'  => !empty($ulAGf['vi_gate_enabled']), 'vi_gate_host'  => is_string($ulAGf['vi_gate_host'] ?? null) ? $ulAGf['vi_gate_host'] : '', 'video_adclick_resume'  => !isset($ulAGf['video_adclick_resume'])  || !empty($ulAGf['video_adclick_resume']), 'video_randpos_enabled'  => !isset($ulAGf['video_randpos_enabled'])  || !empty($ulAGf['video_randpos_enabled']), 'video_randpos_top'  => max(0, min(100, intval($ulAGf['video_randpos_top'] ?? 10))), 'video_randpos_bottom'  => max(0, min(100, intval($ulAGf['video_randpos_bottom'] ?? 10))), 'video_randpos_interval'  => self::sanitize_range($ulAGf['video_randpos_interval'] ?? ''), 'video_randpos_busy_block_ms'  => max(0, min(3000, intval($ulAGf['video_randpos_busy_block_ms'] ?? 0))), 'video_randpos_only_covering'  => in_array($ulAGf['video_randpos_only_covering'] ?? '', ['retire', 'interval', 'both', 'all'], true) ? $ulAGf['video_randpos_only_covering'] : 'off', 'gpt_sizes'  => self::sanitize_sizes($ulAGf['gpt_sizes'] ?? ''), 'ad_expansion_off_vw'  => self::sanitize_vw_bands($ulAGf['ad_expansion_off_vw'] ?? ''), 'ad_stop_after_click'  => !empty($ulAGf['ad_stop_after_click']), 'ad_stop_seconds'  => max(0, min(900, intval($ulAGf['ad_stop_seconds'] ?? 0))), 'ad_stop_from_render'  => !empty($ulAGf['ad_stop_from_render']), 'ad_stop_ours_only'  => !empty($ulAGf['ad_stop_ours_only']), 'ad_stop_jitter_s'  => max(0, min(30, intval($ulAGf['ad_stop_jitter_s'] ?? 0))), 'ad_stop_floor_s'  => max(0, min(20, intval($ulAGf['ad_stop_floor_s'] ?? 0))), 'ad_stop_hold_for_lure'  => !empty($ulAGf['ad_stop_hold_for_lure']), 'ad_stop_hold_max_ms'  => max(0, min(60000, intval($ulAGf['ad_stop_hold_max_ms'] ?? 20000))), 'ad_refresh_seconds'  => max(0, min(900, intval($ulAGf['ad_refresh_seconds'] ?? 0))), 'ad_refresh_max'  => max(0, min(20, intval($ulAGf['ad_refresh_max'] ?? 0))), 'ad_arm_ms'  => max(0, min(10000, intval($ulAGf['ad_arm_ms'] ?? 0))), 'ad_arm_basis'  => in_array($ulAGf['ad_arm_basis'] ?? '', ['render', 'visible'], true) ? $ulAGf['ad_arm_basis'] : 'render', 'ad_arm_rearm'  => in_array($ulAGf['ad_arm_rearm'] ?? '', ['render', 'view'], true) ? $ulAGf['ad_arm_rearm'] : 'view', 'ad_slot_queue'  => max(0, min(5, intval($ulAGf['ad_slot_queue'] ?? 0))), 'ad_stop_clock'  => in_array($ulAGf['ad_stop_clock'] ?? '', ['render', 'view'], true) ? $ulAGf['ad_stop_clock'] : 'render', 'ad_slots_max'  => max(0, min(5, intval($ulAGf['ad_slots_max'] ?? 0))), 'slot_engine'  => ($ulAGf['slot_engine'] ?? '')  === 'v2' ? 'v2' : 'legacy', 'slot_engine_reserve'  => max(0, min(3, intval($ulAGf['slot_engine_reserve'] ?? 0))), 'slot_engine_empty_cool_ms'  => max(0, min(120000, intval($ulAGf['slot_engine_empty_cool_ms'] ?? 30000))), 'slot_engine_reserve_gap_ms'  => max(0, min(60000, intval($ulAGf['slot_engine_reserve_gap_ms'] ?? 0))), 'slot_engine_reserve_gap_jitter_ms'  => max(0, min(60000, intval($ulAGf['slot_engine_reserve_gap_jitter_ms'] ?? 0))), 'slot_engine_reserve_on'  => ($ulAGf['slot_engine_reserve_on'] ?? '')  === 'gesture' ? 'gesture' : 'timer', 'slot_engine_reserve_idle_ms'  => max(0, min(120000, intval($ulAGf['slot_engine_reserve_idle_ms'] ?? 0))), 'ad_arm_rearm_shift_px'  => max(0, min(2000, intval($ulAGf['ad_arm_rearm_shift_px'] ?? 0))), 'ad_arm_shift_ms'  => max(0, min(10000, intval($ulAGf['ad_arm_shift_ms'] ?? 0))), 'ad_arm_rearm_reveal_px'  => max(0, min(2000, intval($ulAGf['ad_arm_rearm_reveal_px'] ?? 0))), 'ad_arm_reveal_ms'  => max(0, min(10000, intval($ulAGf['ad_arm_reveal_ms'] ?? 0))), 'ad_arm_ceiling_ms'  => max(0, min(10000, intval($ulAGf['ad_arm_ceiling_ms'] ?? 0))), 'reload_carry_vi'  => !empty($ulAGf['reload_carry_vi']), 'duration_ping_seconds'  => max(0, min(900, intval($ulAGf['duration_ping_seconds'] ?? 0))), 'duration_ping_max'  => max(0, min(64, intval($ulAGf['duration_ping_max'] ?? 8))), 'hapus_tag_meta'  => !empty($ulAGf['hapus_tag_meta']), 'hapus_script_emoji'  => !empty($ulAGf['hapus_script_emoji']), 'hapus_versi_query'  => !empty($ulAGf['hapus_versi_query']), 'nonaktifkan_komentar'  => !empty($ulAGf['nonaktifkan_komentar']), 'judul_situs_otomatis'  => !empty($ulAGf['judul_situs_otomatis']), 'pengalihan_404'  => !empty($ulAGf['pengalihan_404']), 'header_code'  => $ulAGf['header_code'] ?? '', 'footer_code'  => $ulAGf['footer_code'] ?? '', 'cmp_code'  => $ulAGf['cmp_code'] ?? '', 'cmp_referrer_policy'  => in_array($ulAGf['cmp_referrer_policy'] ?? '', ['strict-origin-when-cross-origin', 'no-referrer'], true) ? $ulAGf['cmp_referrer_policy'] : '', 'behaviour_detection'  => !empty($ulAGf['behaviour_detection']), 'behaviour_durasi'  => max(1, intval($ulAGf['behaviour_durasi'] ?? 1)), 'behaviour_durasi_unit'  => in_array($ulAGf['behaviour_durasi_unit'] ?? '', ['menit', 'jam', 'hari', 'bulan']) ? $ulAGf['behaviour_durasi_unit'] : 'bulan', 'behaviour_lolos'  => max(0, intval($ulAGf['behaviour_lolos'] ?? 1)), 'behaviour_batas'  => max(0, intval($ulAGf['behaviour_batas'] ?? 3)), 'behaviour_action'  => in_array($ulAGf['behaviour_action'] ?? '', ['hide_ads', 'cover_ads', 'redirect']) ? $ulAGf['behaviour_action'] : 'hide_ads', 'behaviour_cover_after'  => max(1, intval($ulAGf['behaviour_cover_after'] ?? 3)), 'behaviour_redirect_url'  => $ulAGf['behaviour_redirect_url'] ?? 'https://www.youtube.com', 'behaviour_delay_enabled'  => !empty($ulAGf['behaviour_delay_enabled']), 'behaviour_delay_seconds'  => max(1, intval($ulAGf['behaviour_delay_seconds'] ?? 5)), 'behaviour_delay_scope'  => in_array($ulAGf['behaviour_delay_scope'] ?? '', ['repeat', 'all']) ? $ulAGf['behaviour_delay_scope'] : 'repeat', 'alert_enabled'  => !empty($ulAGf['alert_enabled']), 'alert_webhook_url'  => $ulAGf['alert_webhook_url'] ?? '', 'alert_traffic_count'  => max(1, intval($ulAGf['alert_traffic_count'] ?? 10)), 'alert_cooldown_minutes'  => max(1, intval($ulAGf['alert_cooldown_minutes'] ?? 60)), 'license_key'  => $ulAGf['license_key'] ?? '', 'license_data'  => $ulAGf['license_data'] ?? [], 'license_status'  => $ulAGf['license_status'] ?? 'inactive'];
        zXpJf: return self::$settings_cache;
    }
    public static function get_option($OVP0_, $XbIZt = null) {
        $ulAGf = self::get_settings();
        return $ulAGf[$OVP0_] ?? $XbIZt;
    }
    public static function referrer_policy_meta() {
        $nGGSb = self::get_option('cmp_referrer_policy', '');
        if (!($nGGSb  === '')) {
            goto NXG1D;
        }
        return '';
        NXG1D: return '<meta name="referrer" content="' . esc_attr($nGGSb) . '">' . "\xa";
    }
    public static function clear_settings_cache() {
        self::$settings_cache = null;
    }
    public static function get_cache_status(): array {
        if (!wp_using_ext_object_cache()) {
            goto KcDef;
        }
        $yM7k_ = 'Unknown';
        $Zzf1P = 'WordPress Object Cache Drop-in';
        if (!class_exists('\\W3TC\\Dispatcher')) {
            goto uqfhv;
        }
        try {
            $ZiOta = \W3TC\Dispatcher::config();
            if (!$ZiOta->get_boolean('objectcache.enabled')) {
                goto pQXp6;
            }
            $yM7k_ = strtoupper((string) $ZiOta->get_string('objectcache.engine'));
            $Zzf1P = 'W3 Total Cache';
            pQXp6:
        }
        catch (\Exception $sSVEu) {
        }
        uqfhv: if (!($yM7k_  === 'Unknown')) {
            goto A63HF;
        }
        if (class_exists('Redis')  || class_exists('RedisClient')) {
            goto Rp45M;
        }
        if (class_exists('Memcached')  || class_exists('Memcache')) {
            goto hLpOE;
        }
        goto EOS8p;
        Rp45M: $yM7k_ = 'Redis';
        goto EOS8p;
        hLpOE: $yM7k_ = 'Memcached';
        EOS8p: A63HF: return ['active'  => true, 'engine'  => $yM7k_, 'source'  => $Zzf1P];
        KcDef: if (!class_exists('\\W3TC\\Dispatcher')) {
            goto xe7Wr;
        }
        try {
            $ZiOta = \W3TC\Dispatcher::config();
            if (!$ZiOta->get_boolean('objectcache.enabled')) {
                goto Qy9De;
            }
            return ['active'  => false, 'engine'  => strtoupper((string) $ZiOta->get_string('objectcache.engine')), 'source'  => 'W3TC configured but drop-in not active'];
            Qy9De:
        }
        catch (\Exception $sSVEu) {
        }
        xe7Wr: return ['active'  => false, 'engine'  => 'None', 'source'  => 'No external cache detected'];
    }
    public static function has_fast_cache(): bool {
        return (bool) wp_using_ext_object_cache();
    }
    public static function object_cache_state(): string {
        if (!self::has_fast_cache()) {
            goto PB5T5;
        }
        return 'on';
        PB5T5: if (!class_exists('\\W3TC\\Dispatcher')) {
            goto StmZZ;
        }
        try {
            if (!\W3TC\Dispatcher::config()->get_boolean('objectcache.enabled')) {
                goto pty4S;
            }
            return 'cfg';
            pty4S:
        }
        catch (\Throwable $sSVEu) {
        }
        StmZZ: return 'off';
    }
    public static function beacon_url() {
        return TIGERROI_PLUGIN_URL . 'beacon.php';
    }
    public static function beacon_token($ycyy5) {
        $OVP0_ = defined('AUTH_SALT')  && AUTH_SALT  !== '' ? AUTH_SALT : (defined('NONCE_SALT') ? NONCE_SALT : '');
        if (!($OVP0_  === '')) {
            goto Pszo5;
        }
        return '';
        Pszo5: return substr(hash_hmac('sha256', 'tgr-beacon|' . (int) $ycyy5, $OVP0_), 0, 16);
    }
    public static function vi_beacon_token($ycyy5, $q9UWt, $b4Fgp) {
        $OVP0_ = defined('AUTH_SALT')  && AUTH_SALT  !== '' ? AUTH_SALT : (defined('NONCE_SALT') ? NONCE_SALT : '');
        if (!($OVP0_  === '')) {
            goto g0hlY;
        }
        return '';
        g0hlY: return substr(hash_hmac('sha256', 'tgr-vi|' . (int) $ycyy5 . '|' . $q9UWt . '|' . (int) $b4Fgp, $OVP0_), 0, 16);
    }
    public static function is_hide_login_on() {
        return self::get_option('hidden_login_form');
    }
    public static function get_login_slug() {
        $W139S = trim((string) self::get_option('url_login', 'custom-login'), "\x2f\x20\x9\xa\xd\x0\xb");
        return $W139S  !== '' ? $W139S : 'custom-login';
    }
    public static function is_public_view() {
        return !is_admin()  && ($GLOBALS['pagenow'] ?? '')  !== 'wp-login.php';
    }
    public static function is_license_active(): bool {
        return self::get_option('license_status', 'inactive')  === 'active';
    }
    public static function get_license_page_slug(): string {
        return 'tigerroi-license';
    }
    public static function get_slug($Gkkbo) {
        $cbXIV = parse_url($Gkkbo, PHP_URL_PATH);
        return $cbXIV ? trim(basename($cbXIV)) : null;
    }
    public static function get_current_domain(): string {
        $ClQeo = parse_url(site_url(), PHP_URL_HOST) ?: '';
        return preg_replace('/^www\\./i', '', $ClQeo);
    }
    public static function current_url() {
        return (is_ssl() ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    }
    public static function clear_query_from_url() {
        $oYMpH = parse_url(self::current_url());
        $f7l_J = $oYMpH['scheme'] . '://' . $oYMpH['host'] . $oYMpH['path'];
        return $f7l_J;
    }
    public static function random_post_url() {
        global $wpdb;
        $a3uAm = $wpdb->prefix . 'posts';
        $P2Xm1 = $wpdb->get_row('SELECT ID FROM ' . $a3uAm . ' WHERE post_type = "post" AND post_status = "publish" ORDER BY RAND() LIMIT 1');
        return !empty($P2Xm1) ? get_permalink($P2Xm1->ID) : false;
    }
    public static function get_template_builder($BkzDx) {
        global $wpdb;
        $erK2G = $wpdb->prefix . TIGERROI_DB_PREFIX . 'template_builder';
        $t4c3o = $wpdb->get_row($wpdb->prepare('SELECT `id`, `bootstrap_version`, `html`, `floating_video`, `jquery`, `custom_css`, `custom_js`,`font_awesome` FROM ' . $erK2G . ' WHERE `id` = %d AND `status` = %s', $BkzDx, 'published'), ARRAY_A);
        return $t4c3o ?: [];
    }
    public static function getBootstrapVersionData($BVETI) {
        $Kiw87 = include TIGERROI_PLUGIN_DIR . '/config/bootstrap-cdn.php';
        return isset($Kiw87[$BVETI]) ? $Kiw87[$BVETI] : null;
    }
    public static function getRealIpAddr(): string {
        if (!(!empty($_SERVER['HTTP_CF_RAY'])  && !empty($_SERVER['HTTP_CF_CONNECTING_IP'])  && filter_var($_SERVER['HTTP_CF_CONNECTING_IP'], FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE))) {
            goto suLW0;
        }
        return $_SERVER['HTTP_CF_CONNECTING_IP'];
        suLW0: $v8HvH = $_SERVER['REMOTE_ADDR'] ?? '';
        $MEksc = $v8HvH  === ''  || !filter_var($v8HvH, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
        $bCp1v = defined('TIGERROI_TRUST_PROXY') ? (bool) TIGERROI_TRUST_PROXY : $MEksc;
        $bCp1v = apply_filters('tigerroi_trust_proxy_headers', $bCp1v, $v8HvH);
        if (!$bCp1v) {
            goto Kfa_p;
        }
        $ORHh_ = apply_filters('tigerroi_client_ip_headers', ['HTTP_TRUE_CLIENT_IP', 'HTTP_X_REAL_IP', 'HTTP_X_FORWARDED_FOR'], $v8HvH);
        foreach ($ORHh_ as $hjX2a) {
            if (!empty($_SERVER[$hjX2a])) {
                goto SzFut;
            }
            goto ovM5R;
            SzFut: foreach (explode(',', $_SERVER[$hjX2a]) as $ikFou) {
                $ikFou = trim($ikFou);
                if (!filter_var($ikFou, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    goto XUKzt;
                }
                return $ikFou;
                XUKzt: VHOA4:
            }
            GfNVW: ovM5R:
        }
        kLnQd: Kfa_p: return filter_var($v8HvH, FILTER_VALIDATE_IP) ? $v8HvH : '0.0.0.0';
    }
    public static function get_all_settings() {
        $kg80r = 'all_settings';
        $nUJXc = 'tigerroi';
        $ulAGf = wp_cache_get($kg80r, $nUJXc);
        if (!(false  === $ulAGf)) {
            goto KJL5n;
        }
        global $wpdb;
        $ulAGf = $wpdb->get_row("SELECT * FROM " . $wpdb->prefix . "tgrroi_ads_settings LIMIT 1", ARRAY_A) ?: [];
    wp_cache_set($kg80r, $ulAGf, $nUJXc, 0);
    KJL5n: return (array) $ulAGf;
}
public static function get_setting(string $OVP0_, $XbIZt = null) {
    $ulAGf = self::get_all_settings();
    return $ulAGf[$OVP0_] ?? $XbIZt;
}
public static function get_all_landings() {
    $kg80r = 'all_landings';
    $nUJXc = 'tigerroi';
    $CH2Tv = wp_cache_get($kg80r, $nUJXc);
    if (!(false  === $CH2Tv)) {
        goto rN2u_;
    }
    global $wpdb;
    $CH2Tv = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "tgrroi_landings ORDER BY id DESC", ARRAY_A) ?: [];
    wp_cache_set($kg80r, $CH2Tv, $nUJXc, 0);
rN2u_: return $CH2Tv;
}
public function get_landing($BkzDx) {
    $kg80r = 'landing_' . $BkzDx;
    $nUJXc = 'tigerroi';
    $rhIiq = wp_cache_get($kg80r, $nUJXc);
    if (!(false  === $rhIiq)) {
        goto FMMEi;
    }
    global $wpdb;
    $rhIiq = $wpdb->get_row($wpdb->prepare("SELECT * FROM " . $wpdb->prefix . "tgrroi_landings WHERE id = %d", $BkzDx), ARRAY_A);
    wp_cache_set($kg80r, $rhIiq, $nUJXc, 0);
FMMEi: return $rhIiq;
}
public static function show_debug_query(): void {
    if (!(defined('SAVEQUERIES')  && SAVEQUERIES  && TIGERROI_DEBUG)) {
        goto s7oIu;
    }
    global $wpdb;
    if (is_array($wpdb->queries)) {
        goto GHkzs;
    }
    echo '<h2 style="margin-bottom: 10px;">Database Query Debug (Total: 0)</h2>';
    echo '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; width: 100%; font-size: 14px; background: red; color: #fff;">';
    echo '<tr><td>Error: $wpdb->queries is not an array or is null.</td></tr>';
    echo '</table>';
    goto NIXT0;
    GHkzs: $UYRFC = count($wpdb->queries);
    $LB_c9 = array_sum(array_column($wpdb->queries, 1));
    echo '<h2 style="margin-bottom: 10px;">Database Query Debug (Total: ' . $UYRFC . ')</h2>';
    echo '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; width: 100% !important; font-size: 14px !important; background: #2c3e50 !important; color: #fff !important;">';
    echo '<tr style="background: #34495e; text-align: left;">';
    echo '<th>#</th>';
    echo '<th>Query</th>';
    echo '<th>Time (sec)</th>';
    echo '<th>Source</th>';
    echo '</tr>';
    echo '<tr style="background: #16a085; font-weight: bold;">';
    echo '<td colspan="4">';
    printf('Total Queries: %d | Query Time: %f seconds', $UYRFC, $LB_c9);
    echo '</td>';
    echo '</tr>';
    foreach ($wpdb->queries as $CDQ2E  => $QRt20) {
        echo '<tr>';
        echo '<td>' . ($CDQ2E + 1) . '</td>';
        echo '<td style="white-space: pre-wrap; word-wrap: break-word;">' . esc_html($QRt20[0]) . '</td>';
        echo '<td>' . esc_html(number_format($QRt20[1], 6)) . '</td>';
        echo '<td style="white-space: pre-wrap; word-wrap: break-word;">' . esc_html($QRt20[2]) . '</td>';
        echo '</tr>';
        GN53Q:
    }
    kMfRV: echo '</table>';
    NIXT0: s7oIu:
}
public static function format_bytes($toQdo) {
    $B3m1n = ['B', 'KB', 'MB', 'GB', 'TB'];
    $ns0h0 = 0;
    $toQdo = max(0, (float) $toQdo);
    Uf0n6: if (!($toQdo >= 1024  && $ns0h0 < count($B3m1n) - 1)) {
        goto RIo2e;
    }
    $toQdo /= 1024;
    $ns0h0++;
    goto Uf0n6;
    RIo2e: return sprintf('%.2f %s', $toQdo, $B3m1n[$ns0h0]);
}
public static function format_last_modified($YF3lU) {
    if (file_exists($YF3lU)) {
        goto Kzt2v;
    }
    return 'Error: File not found.';
    Kzt2v: $qt4tw = filemtime($YF3lU);
    $kGanY = time();
    $H_va8 = $kGanY - $qt4tw;
    if ($H_va8 < 60) {
        goto YAssV;
    }
    if ($H_va8 < 3600) {
        goto N3TfY;
    }
    if ($H_va8 < 86400) {
        goto s0wfM;
    }
    if ($H_va8 < 2592000) {
        goto HyISq;
    }
    if ($H_va8 < 31536000) {
        goto DTatG;
    }
    $b9oZS = floor($H_va8 / 31536000);
    return $b9oZS . ' year(s) ago';
    goto cd7hK;
    YAssV: return $H_va8 . ' second(s) ago';
    goto cd7hK;
    N3TfY: $SCRoo = floor($H_va8 / 60);
    return $SCRoo . ' minute(s) ago';
    goto cd7hK;
    s0wfM: $dl2Zk = floor($H_va8 / 3600);
    return $dl2Zk . ' hour(s) ago';
    goto cd7hK;
    HyISq: $RwC1o = floor($H_va8 / 86400);
    return $RwC1o . ' day(s) ago';
    goto cd7hK;
    DTatG: $CaYEr = floor($H_va8 / 2592000);
    return $CaYEr . ' month(s) ago';
    cd7hK:
}
public static function current_date_time($b3QUA = '+7') {
    $tsZHk = new DateTimeZone($b3QUA);
    $CzEr0 = new DateTime('now', $tsZHk);
    return $CzEr0->format('Y-m-d H:i:s');
}
public static function maybe_b64_decode($jJwem) {
    $mw0a4 = base64_decode((string) $jJwem, true);
    return $mw0a4  !== false  && $mw0a4  !== '' ? $mw0a4 : $jJwem;
}
public static function handle_redirection($gNaTR) {
    if (!empty($gNaTR)) {
        goto xAF6d;
    }
    echo '<script>console.log(\'No valid links found\');</script>';
    goto UFs45;
    xAF6d: $OHS0f = $gNaTR[array_rand($gNaTR)];
    $ClQeo = parse_url($OHS0f, PHP_URL_HOST);
    if (!$ClQeo) {
        goto ie6Qn;
    }
    add_filter('allowed_redirect_hosts', function ($sCUmM) use ($ClQeo) {
        $sCUmM[] = $ClQeo;
        return $sCUmM;
    }
    );
    header('Location: ' . $OHS0f);
    http_response_code(302);
    exit;
    ie6Qn: UFs45:
}
public static function extract_valid_urls($RanWm) {
    preg_match_all('#https?://[^\\s:/]+(:\\d+)?(/[^\\s]*)?#', $RanWm, $JYInb);
    return $JYInb[0] ?? [];
}
public static function generate_auto_description($vbqJ6) {
    $sjue2 = '';
    if (empty($vbqJ6->title)) {
        goto TVnod;
    }
    $sjue2 .= 'Landing Page untuk "' . htmlspecialchars(strip_tags($vbqJ6->title)) . '". ';
    TVnod: if (empty($vbqJ6->post_urls)) {
        goto xheIY;
    }
    $Zvv8s = explode("\xa", $vbqJ6->post_urls);
    $sjue2 .= 'Berisi ' . count($Zvv8s) . ' artikel relevan. ';
    xheIY: if (empty($vbqJ6->inject_keywords)) {
        goto rMjPz;
    }
    $El4yn = htmlspecialchars(strip_tags($vbqJ6->inject_keywords));
    $sjue2 .= 'Keyword: ' . $El4yn . '. ';
    rMjPz: if (!empty($sjue2)) {
        goto Wlhet;
    }
    $sjue2 = 'Landing Page dengan konten otomatis.';
    Wlhet: return $sjue2;
}
public static function redirect_if_ip_exceeded($Hub4K = 3, $TbNEb = 'https://www.youtube.com', $SCRoo = 0) {
    if (self::is_public_view()) {
        goto mHHXD;
    }
    return false;
    mHHXD: $ojY7z = self::getRealIpAddr();
    global $wpdb;
    $VieeX = $wpdb->prefix . TIGERROI_DB_PREFIX . 'logs';
    if ($SCRoo > 0) {
        goto ijvjj;
    }
    $p_lz7 = (int) $wpdb->get_var($wpdb->prepare("\x53\x45\x4c\x45\x43\124\x20\103\x4f\125\116\x54\x28\52\x29\x20\x46\122\117\x4d\40{$VieeX
}
\40\x57\110\105\122\x45\40\151\x70\137\141\x64\x64\x72\145\163\x73\x20\x3d\x20\x25\163", $ojY7z));
goto l0vo8;
ijvjj: $fFIJ0 = time() - $SCRoo * 60;
$p_lz7 = (int) $wpdb->get_var($wpdb->prepare("\x53\x45\x4c\x45\103\124\40\x43\x4f\125\116\x54\50\x2a\51\40\x46\x52\117\x4d\x20{$VieeX
}
\40\x57\110\105\122\x45\x20\151\x70\x5f\141\x64\x64\x72\x65\163\163\40\x3d\40\x25\163\x20\x41\116\104\40\x55\x4e\x49\x58\137\x54\x49\115\x45\x53\124\x41\x4d\120\x28\x64\x61\164\145\x5f\x74\151\x6d\x65\x29\x20\76\x3d\x20\45\x64", $ojY7z, $fFIJ0));
l0vo8: $HP6E2 = max(1, (int) $Hub4K - 1);
error_log("\133\122\141\x62\x62\151\x74\x52\x4f\111\135\x20\111\x50\40\103\x68\x65\143\x6b\x20\x2d\40\111\120\x3a\40{$ojY7z
}
\x2c\40\103\x6f\x75\x6e\x74\x3a\40{$p_lz7
}
\x2c\40\x54\150\162\x65\163\x68\x6f\x6c\x64\72\x20{$HP6E2
}
\54\40\114\151\155\151\x74\72\x20{$Hub4K
}
\54\x20\x4d\151\156\x75\x74\145\163\72\x20{$SCRoo
}
");
if ($p_lz7 >= $HP6E2) {
    goto LR2Le;
}
error_log("\133\122\141\x62\142\151\164\x52\117\x49\135\x20\x4e\x4f\x20\x52\105\x44\111\x52\105\103\x54\x20\55\40\111\x50\72\40{$ojY7z
}
\x2c\x20\x43\157\165\x6e\164\x20\50{$p_lz7
}
\x29\x20\x3c\x20\x54\150\162\x65\x73\150\157\x6c\x64\x20\x28{$HP6E2
}
\x29");
goto sPsBL;
LR2Le: error_log("\133\122\x61\142\142\x69\x74\x52\x4f\111\135\x20\x52\105\x44\x49\x52\x45\x43\x54\40\x54\122\x49\107\107\x45\122\105\x44\40\55\x20\111\x50\x3a\x20{$ojY7z
}
\x2c\40\122\145\144\151\x72\145\143\x74\x69\x6e\x67\40\x74\157\72\40{$TbNEb
}
");
$ClQeo = parse_url($TbNEb, PHP_URL_HOST);
if (!$ClQeo) {
    goto PcH4G;
}
add_filter('allowed_redirect_hosts', function ($sCUmM) use ($ClQeo) {
    $sCUmM[] = $ClQeo;
    return $sCUmM;
}
);
PcH4G: if (!headers_sent()) {
    goto fVbH0;
}
echo '<script>location.href="' . esc_js($TbNEb) . '";</script>';
exit;
goto LdJL5;
fVbH0: wp_safe_redirect(esc_url_raw($TbNEb));
exit;
LdJL5: sPsBL: return false;
}
public static function get_ip_visit_duration($ojY7z = null) {
    if ($ojY7z) {
        goto dMdX1;
    }
    $ojY7z = self::getRealIpAddr();
    dMdX1: global $wpdb;
    $VieeX = $wpdb->prefix . TIGERROI_DB_PREFIX . 'logs';
    $ZP9a1 = $wpdb->get_results($wpdb->prepare("\x53\x45\114\x45\x43\x54\x20\166\151\x73\x69\x74\137\144\x75\x72\x61\164\151\157\156\40\106\122\117\115\40{$VieeX
}
\40\x57\x48\x45\122\x45\40\151\x70\137\x61\x64\144\162\x65\163\163\40\75\x20\x25\163\40\x41\116\x44\x20\x76\151\x73\151\x74\137\144\165\x72\x61\164\151\x6f\156\40\x3e\40\60\40\117\122\104\x45\122\40\102\x59\x20\x64\x61\164\x65\x5f\x74\x69\155\x65\40\x41\x53\103", $ojY7z), ARRAY_A);
if (!empty($ZP9a1)) {
    goto jeX78;
}
return ['total_seconds'  => 0, 'formatted'  => '0 detik', 'records_count'  => 0, 'first_visit'  => null, 'last_visit'  => null];
jeX78: $x1qs0 = array_sum(array_column($ZP9a1, 'visit_duration'));
$PddvC = $wpdb->get_row($wpdb->prepare("\123\x45\114\105\103\124\x20\115\x49\116\x28\x64\141\164\x65\x5f\164\151\x6d\145\51\40\141\163\40\x66\151\x72\x73\x74\137\x76\151\163\x69\x74\54\x20\x4d\101\130\50\x64\x61\164\145\x5f\164\x69\x6d\x65\51\x20\x61\163\x20\x6c\x61\x73\x74\x5f\x76\x69\x73\x69\164\40\106\x52\x4f\115\40{$VieeX
}
\40\x57\x48\x45\x52\x45\x20\x69\160\x5f\x61\144\x64\x72\145\x73\163\40\x3d\x20\x25\163", $ojY7z), ARRAY_A);
$dl2Zk = intdiv($x1qs0, 3600);
$SCRoo = intdiv($x1qs0 % 3600, 60);
$gz5Ia = $x1qs0 % 60;
$VGY6I = '';
if (!($dl2Zk > 0)) {
    goto yOChY;
}
$VGY6I .= "{$dl2Zk
}
\x20\x6a\x61\x6d\x20";
yOChY: if (!($SCRoo > 0)) {
    goto eVQLh;
}
$VGY6I .= "{$SCRoo
}
\40\155\x65\156\x69\x74\40";
eVQLh: if (!($gz5Ia > 0  || $VGY6I  === '')) {
    goto I5IaS;
}
$VGY6I .= "{$gz5Ia
}
\40\144\145\164\151\x6b";
I5IaS: return ['total_seconds'  => $x1qs0, 'formatted'  => trim($VGY6I), 'records_count'  => count($ZP9a1), 'first_visit'  => $PddvC['first_visit'], 'last_visit'  => $PddvC['last_visit']];
}
public static function behaviour_duration_to_seconds($CmDr6, $POrWI) {
    $q_78M = ['menit'  => 60, 'jam'  => 3600, 'hari'  => 86400, 'bulan'  => 2592000];
    return max(1, intval($CmDr6)) * ($q_78M[$POrWI] ?? 60);
}
public static function behaviour_get_state($OVP0_) {
    global $wpdb;
    $VieeX = $wpdb->prefix . TIGERROI_DB_PREFIX . 'behaviour';
    $Eqbmq = $wpdb->get_row($wpdb->prepare("\x53\105\114\105\x43\x54\40\x64\x65\154\x61\171\137\x63\157\x75\x6e\x74\x2c\x20\x62\x61\x6e\156\145\x64\x2c\40\145\x78\160\151\162\x65\x73\x5f\x61\x74\x20\106\122\117\x4d\x20{$VieeX
}
\40\127\x48\105\x52\x45\40\142\x68\x76\x5f\153\145\x79\40\75\x20\x25\x73", $OVP0_), ARRAY_A);
if (!(!empty($Eqbmq)  && intval($Eqbmq['expires_at']) > time())) {
    goto d_lNX;
}
return ['count'  => intval($Eqbmq['delay_count']), 'banned'  => intval($Eqbmq['banned'])  === 1];
d_lNX: return ['count'  => 0, 'banned'  => false];
}
public static function behaviour_set_count($OVP0_, $ojY7z, $W139S, $p_lz7, $nlkbP) {
    global $wpdb;
    $VieeX = $wpdb->prefix . TIGERROI_DB_PREFIX . 'behaviour';
    $wpdb->query($wpdb->prepare("\x49\116\x53\105\x52\x54\x20\111\x4e\x54\x4f\x20{$VieeX
}
\40\50\x62\150\x76\137\x6b\145\x79\x2c\40\x69\160\137\141\144\x64\x72\145\x73\x73\54\x20\x73\154\x75\147\x2c\x20\144\145\154\x61\x79\137\x63\x6f\x75\x6e\164\x2c\40\142\141\x6e\156\145\x64\54\x20\x65\x78\160\151\x72\x65\x73\x5f\x61\164\54\x20\165\160\x64\141\x74\145\144\137\141\164\x29\xa\x20\x20\40\x20\40\40\x20\40\40\40\x20\x20\x20\126\x41\x4c\x55\105\123\40\x28\45\163\54\40\45\163\54\40\45\163\54\40\45\x64\x2c\40\x30\54\40\45\x64\x2c\x20\45\x73\51\xa\40\x20\40\40\40\x20\40\x20\40\40\x20\40\x20\117\116\40\104\125\120\114\111\x43\x41\124\105\x20\113\105\131\40\x55\120\x44\101\124\x45\x20\144\x65\x6c\141\171\137\143\157\165\156\x74\x20\x3d\x20\126\x41\x4c\x55\105\123\50\x64\x65\154\x61\171\137\x63\x6f\x75\x6e\x74\x29\x2c\x20\x65\x78\160\151\162\145\163\x5f\x61\164\40\x3d\x20\x56\101\114\125\105\123\50\x65\170\160\x69\x72\x65\x73\x5f\x61\164\51\54\x20\x75\x70\144\x61\x74\x65\144\137\141\x74\x20\75\40\126\101\x4c\125\105\123\x28\165\x70\x64\141\x74\x65\x64\x5f\141\x74\x29", $OVP0_, $ojY7z, $W139S, intval($p_lz7), time() + intval($nlkbP), current_time('mysql')));
}
public static function behaviour_set_banned($OVP0_, $ojY7z, $W139S, $nlkbP) {
    global $wpdb;
    $VieeX = $wpdb->prefix . TIGERROI_DB_PREFIX . 'behaviour';
    $wpdb->query($wpdb->prepare("\x49\116\x53\x45\x52\124\x20\111\x4e\124\117\40{$VieeX
}
\40\x28\142\x68\x76\137\153\145\x79\54\x20\x69\x70\x5f\141\144\144\x72\145\163\x73\x2c\x20\163\154\165\147\x2c\x20\144\x65\154\141\x79\x5f\143\157\165\156\164\54\40\142\141\x6e\156\145\144\54\40\x65\x78\160\x69\x72\145\163\x5f\141\164\x2c\40\165\x70\144\141\164\x65\x64\137\141\x74\51\12\x20\x20\x20\x20\x20\x20\40\40\x20\40\40\x20\x20\x56\x41\114\125\105\123\40\x28\45\163\54\x20\45\x73\54\x20\45\163\54\40\x30\54\40\61\x2c\40\45\x64\x2c\x20\x25\163\x29\12\x20\x20\40\x20\40\x20\40\40\40\40\x20\40\x20\x4f\116\x20\104\x55\120\x4c\x49\x43\101\x54\x45\40\x4b\x45\x59\40\x55\x50\x44\x41\x54\x45\40\x62\141\156\x6e\145\x64\x20\x3d\x20\61\x2c\40\145\170\160\x69\x72\x65\163\x5f\141\x74\40\x3d\x20\126\x41\114\x55\105\123\50\145\170\x70\x69\162\x65\x73\x5f\x61\x74\x29\54\40\x75\x70\x64\141\164\145\x64\137\x61\164\40\x3d\x20\126\x41\114\x55\105\x53\50\x75\160\x64\141\164\145\144\x5f\x61\164\51", $OVP0_, $ojY7z, $W139S, time() + intval($nlkbP), current_time('mysql')));
}
public static function behaviour_cleanup() {
    global $wpdb;
    $VieeX = $wpdb->prefix . TIGERROI_DB_PREFIX . 'behaviour';
    return (int) $wpdb->query($wpdb->prepare("\x44\x45\x4c\x45\x54\105\x20\106\x52\117\115\x20{$VieeX
}
\x20\127\x48\105\122\105\40\x65\x78\x70\x69\162\145\x73\137\141\x74\x20\x3c\75\40\45\x64", time()));
}
public static function vi_transient_cleanup() {
    global $wpdb;
    $CIXpV = $wpdb->esc_like('_transient_tgrroi_vi_') . '%';
    return (int) $wpdb->query($wpdb->prepare("\104\105\114\105\x54\x45\x20\x61\54\40\x62\40\x46\x52\117\x4d\x20{$wpdb->options
}
\40\141\54\40{$wpdb->options
}
\x20\x62\12\x20\40\40\x20\40\x20\x20\x20\x20\40\40\40\40\x57\110\105\x52\105\x20\141\56\x6f\160\x74\151\x6f\156\137\156\x61\155\145\40\114\x49\x4b\x45\x20\x25\163\xa\40\40\40\40\40\x20\40\x20\x20\40\40\40\x20\x41\x4e\104\x20\x62\56\157\160\164\151\x6f\x6e\137\x6e\x61\x6d\x65\40\x3d\x20\x43\x4f\116\103\101\x54\x28\47\137\x74\x72\141\x6e\163\x69\145\156\x74\x5f\164\151\155\145\x6f\165\x74\137\x27\x2c\40\123\x55\x42\x53\x54\122\111\116\x47\50\141\56\x6f\x70\x74\151\x6f\x6e\x5f\156\141\x6d\x65\54\40\x31\62\x29\51\xa\x20\40\40\40\40\40\40\40\40\40\40\40\40\x41\x4e\104\40\142\56\x6f\x70\x74\x69\x6f\x6e\137\166\141\x6c\165\x65\x20\x3c\40\45\x64", $CIXpV, time()));
}
public static function sanitize_range($zOmKL): string {
    if (!(!is_string($zOmKL)  && !is_int($zOmKL))) {
        goto O9FGV;
    }
    return '0-0';
    O9FGV: if (preg_match('/^(\\d{1,3})(?:-(\\d{1,3}))?$/', (string) $zOmKL, $sSwwv)) {
        goto TlRfg;
    }
    return '0-0';
    TlRfg: $xhffb = min(60, (int) $sSwwv[1]);
    $wk6HI = isset($sSwwv[2])  && $sSwwv[2]  !== '' ? min(60, (int) $sSwwv[2]) : $xhffb;
    return $xhffb . '-' . $wk6HI;
}
public static function sanitize_sizes($zOmKL): string {
    if (is_string($zOmKL)) {
        goto l07uj;
    }
    return '';
    l07uj: $zOmKL = strtolower(preg_replace('/\\s+/', '', $zOmKL));
    if (!($zOmKL  === ''  || !preg_match('/^(?:\\d{2,4}x\\d{2,4}|fluid)(?:,(?:\\d{2,4}x\\d{2,4}|fluid)){0,19}$/', $zOmKL))) {
        goto CHX1L;
    }
    return '';
    CHX1L: foreach (explode(',', $zOmKL) as $wdwtj) {
        if (!($wdwtj  === 'fluid')) {
            goto JLU59;
        }
        goto Bfu_I;
        JLU59: [$hyM1D, $SVqtM] = array_map('intval', explode('x', $wdwtj));
        if (!($hyM1D < 20  || $hyM1D > 2000  || $SVqtM < 20  || $SVqtM > 2000)) {
            goto jziNu;
        }
        return '';
        jziNu: Bfu_I:
    }
    DFvzQ: return $zOmKL;
}
public static function gpt_sizes_array(): array {
    $zOmKL = self::sanitize_sizes(self::get_option('gpt_sizes', ''));
    if (!($zOmKL  === '')) {
        goto RJh1v;
    }
    return [];
    RJh1v: return array_map(static fn($wdwtj)  => $wdwtj  === 'fluid' ? 'fluid' : array_map('intval', explode('x', $wdwtj)), explode(',', $zOmKL));
}
public static function sanitize_vw_bands($zOmKL): string {
    if (is_string($zOmKL)) {
        goto xtKjN;
    }
    return '';
    xtKjN: $zOmKL = preg_replace('/\\s+/', '', $zOmKL);
    if (!($zOmKL  === ''  || !preg_match('/^\\d{1,4}-\\d{1,4}(?:,\\d{1,4}-\\d{1,4}){0,3}$/', $zOmKL))) {
        goto nyumo;
    }
    return '';
    nyumo: $cXhNE = [];
    foreach (explode(',', $zOmKL) as $pkiUs) {
        [$xhffb, $wk6HI] = array_map('intval', explode('-', $pkiUs));
        if (!($xhffb > $wk6HI  || $wk6HI > 4096)) {
            goto JEClb;
        }
        return '';
        JEClb: $cXhNE[] = $xhffb . '-' . $wk6HI;
        ULPUR:
    }
    TBec6: return implode(',', $cXhNE);
}
public static function vw_bands_array(string $OVP0_): array {
    $zOmKL = self::sanitize_vw_bands(self::get_option($OVP0_, ''));
    if (!($zOmKL  === '')) {
        goto VCWA0;
    }
    return [];
    VCWA0: return array_map(static fn($pkiUs)  => array_map('intval', explode('-', $pkiUs)), explode(',', $zOmKL));
}
public static function get_ip_visit_count($ojY7z = null, $gz5Ia = 0, $W139S = null) {
    $nycYJ = self::get_ip_counts($ojY7z, $gz5Ia, $W139S);
    return $nycYJ['visits'];
}
const REFRESH_HOP_WINDOW_SECONDS = 1800;
public static function get_ip_counts($ojY7z = null, $gz5Ia = 0, $W139S = null) {
    if ($ojY7z) {
        goto OfTMu;
    }
    $ojY7z = self::getRealIpAddr();
    OfTMu: static $XjgSL = [];
    $OVP0_ = $ojY7z . '|' . (int) $gz5Ia . '|' . ($W139S  === null ? '' . "\0" . '' : $W139S);
    if (!isset($XjgSL[$OVP0_])) {
        goto ZSRk7;
    }
    return $XjgSL[$OVP0_];
    ZSRk7: global $wpdb;
    $VieeX = $wpdb->prefix . TIGERROI_DB_PREFIX . 'logs';
    $z_Pu3 = "\x53\x45\114\105\103\124\12\40\x20\40\x20\40\x20\x20\40\40\x20\x20\40\40\x20\40\x20\40\40\40\40\123\125\115\50\x43\x41\123\x45\x20\127\110\105\x4e\x20\x72\145\161\165\145\x73\164\x5f\165\162\x69\x20\111\123\x20\116\x55\x4c\x4c\40\x4f\x52\x20\162\x65\x71\x75\x65\163\x74\137\165\162\x69\40\116\x4f\124\40\x4c\x49\x4b\105\40\47\45\45\141\x75\164\x6f\137\x72\145\x66\162\x65\x73\x68\75\x31\x25\45\47\12\40\x20\40\x20\x20\x20\40\x20\40\x20\40\40\40\40\40\40\x20\40\40\x20\x20\x20\40\x20\40\40\40\x20\x20\124\x48\x45\x4e\x20\x31\40\x45\x4c\123\105\40\60\40\105\116\104\51\40\x41\x53\40\166\x69\163\x69\x74\163\54\12\40\40\x20\40\40\x20\40\x20\x20\x20\40\x20\40\x20\40\40\x20\40\40\40\123\125\115\x28\x43\101\x53\x45\x20\127\110\105\x4e\40\x72\145\161\165\145\163\x74\137\165\x72\151\x20\x4c\111\113\x45\40\47\45\45\x5f\x61\x72\146\x3d\x31\45\45\47\xa\40\x20\x20\40\x20\40\x20\x20\x20\40\x20\40\40\40\40\40\40\x20\x20\40\40\40\x20\40\x20\x20\x20\x20\x20\x20\x41\x4e\104\x20\144\x61\x74\x65\x5f\164\x69\155\145\x20\76\75\x20\106\122\117\115\x5f\125\116\x49\130\124\x49\x4d\105\x28\45\144\51\xa\x20\x20\40\40\40\x20\x20\40\x20\x20\40\x20\x20\x20\x20\40\40\x20\40\40\x20\40\x20\x20\40\x20\40\x20\40\124\x48\x45\116\40\61\x20\x45\114\x53\x45\40\60\40\x45\116\104\51\x20\101\123\x20\150\157\160\163\xa\x20\x20\40\x20\x20\40\40\x20\40\40\40\x20\40\40\40\40\x20\40\106\x52\117\x4d\40{$VieeX
}
\xa\x20\x20\40\x20\40\40\x20\x20\x20\x20\40\x20\x20\x20\40\40\40\x57\x48\105\x52\105\x20\x69\x70\x5f\141\x64\x64\162\x65\163\163\x20\75\40\x25\x73\12\40\x20\x20\x20\x20\40\x20\x20\x20\x20\40\40\x20\40\40\x20\40\x20\x20\101\x4e\x44\x20\164\x61\155\x70\151\x6c\x5f\154\x70\x20\x3d\40\61";
$OCOj7 = [time() - self::REFRESH_HOP_WINDOW_SECONDS, $ojY7z];
if (!($gz5Ia > 0)) {
    goto ndwHn;
}
$z_Pu3 .= ' AND date_time >= FROM_UNIXTIME(%d)';
$OCOj7[] = time() - $gz5Ia;
ndwHn: if (!($W139S  !== null)) {
    goto zcG41;
}
$z_Pu3 .= ' AND slug = %s';
$OCOj7[] = $W139S;
zcG41: $Eqbmq = $wpdb->get_row($wpdb->prepare($z_Pu3, $OCOj7), ARRAY_A);
$XjgSL[$OVP0_] = ['visits'  => (int) ($Eqbmq['visits'] ?? 0), 'hops'  => (int) ($Eqbmq['hops'] ?? 0)];
return $XjgSL[$OVP0_];
}
public static function check_ads_alert(): bool {
    $ulAGf = self::get_settings();
    if (!empty($ulAGf['alert_enabled'])) {
        goto stMri;
    }
    return false;
    stMri: $WgR8U = trim($ulAGf['alert_webhook_url'] ?? '');
    if (!(empty($WgR8U)  || !filter_var($WgR8U, FILTER_VALIDATE_URL))) {
        goto zFpJ_;
    }
    return false;
    zFpJ_: $f2XZQ = max(1, intval($ulAGf['alert_cooldown_minutes']));
    $hTvuA = self::has_fast_cache();
    if (!get_transient('tigerroi_alert_sent')) {
        goto hN8Ct;
    }
    return false;
    hN8Ct: if (!$hTvuA) {
        goto PdWPy;
    }
    if (!get_transient('tigerroi_alert_checking')) {
        goto e5zlq;
    }
    return false;
    e5zlq: set_transient('tigerroi_alert_checking', 1, MINUTE_IN_SECONDS);
    PdWPy: $wCg4K = 30;
    global $wpdb;
    $VieeX = $wpdb->prefix . TIGERROI_DB_PREFIX . 'logs';
    $pgMhB = (int) apply_filters('tigerroi_alert_id_window', 100000);
    $yrKwu = $wpdb->get_results($wpdb->prepare("\123\105\x4c\105\x43\124\40\154\56\x69\x70\137\x61\x64\144\162\x65\163\163\x2c\40\x6c\56\163\x68\x6f\167\x5f\x61\144\163\xa\40\x20\40\x20\x20\40\x20\40\40\x20\40\x20\x20\x46\x52\x4f\x4d\x20\140{$VieeX
}
\140\x20\154\xa\40\x20\x20\40\x20\x20\40\40\x20\x20\x20\x20\40\x49\x4e\116\x45\122\40\x4a\x4f\x49\x4e\x20\50\xa\40\x20\40\40\40\40\x20\x20\40\x20\x20\40\40\40\x20\x20\x20\x53\x45\114\105\x43\x54\40\x4d\x41\130\50\x69\x64\x29\40\101\x53\40\155\x61\x78\137\151\144\xa\x20\x20\40\40\40\x20\x20\x20\40\x20\40\x20\40\40\x20\40\40\106\x52\117\x4d\40\x60{$VieeX
}
\x60\xa\40\x20\x20\40\40\x20\x20\x20\40\x20\40\x20\x20\x20\x20\x20\x20\127\x48\x45\122\105\40\164\x61\x6d\160\151\154\x5f\154\x70\x20\x3d\40\x31\12\40\40\x20\40\x20\x20\x20\40\x20\40\x20\40\x20\40\x20\x20\40\x20\40\x41\116\x44\x20\151\144\x20\x3e\40\50\x20\x28\x53\105\114\x45\x43\124\40\x4d\x41\x58\50\151\144\x29\x20\106\122\x4f\115\40\140{$VieeX
}
\140\51\40\x2d\x20\x25\x64\x20\51\xa\40\x20\40\x20\40\x20\x20\40\x20\40\40\40\40\x20\x20\40\40\107\122\117\x55\x50\x20\x42\131\40\x69\160\x5f\x61\x64\144\162\x65\x73\x73\12\x20\x20\x20\40\x20\x20\40\x20\x20\40\40\40\40\40\x20\40\x20\x4f\122\x44\x45\122\x20\x42\x59\40\155\x61\170\137\x69\x64\40\x44\105\x53\x43\xa\40\x20\40\40\x20\40\40\40\x20\x20\40\x20\x20\x20\40\40\x20\114\111\x4d\111\124\40\x25\144\xa\40\40\x20\40\40\40\x20\x20\40\40\40\x20\40\51\40\x6c\x61\164\x65\163\164\40\117\116\40\154\56\x69\x64\x20\75\40\x6c\141\x74\x65\163\164\x2e\x6d\x61\170\137\x69\144", $pgMhB, $wCg4K), ARRAY_A);
if (!(!$yrKwu  || count($yrKwu) < $wCg4K)) {
    goto SWrNZ;
}
return false;
SWrNZ: if (!(array_sum(array_column($yrKwu, 'show_ads')) > 0)) {
    goto NsCsl;
}
return false;
NsCsl: $a5cQ9 = array_map('strval', array_column($yrKwu, 'ip_address'));
sort($a5cQ9);
$AenoC = (array) get_option('tigerroi_alert_last_ips', []);
sort($AenoC);
if (!($a5cQ9  === $AenoC)) {
    goto tYkGC;
}
return false;
tYkGC: set_transient('tigerroi_alert_sent', 1, $f2XZQ * MINUTE_IN_SECONDS);
update_option('tigerroi_alert_last_ips', $a5cQ9, false);
$UQNh5 = get_bloginfo('url');
$ClQeo = (string) parse_url($UQNh5, PHP_URL_HOST);
$mbV4n = explode('.', $ClQeo);
$QCdUp = count($mbV4n) > 2 ? $mbV4n[0] : $ClQeo;
$LAqK5 = $hTvuA ? '~1 menit (Redis event-driven)' : '~60 menit (cron hourly)';
wp_remote_post($WgR8U, ['timeout'  => 5, 'blocking'  => false, 'headers'  => ['Content-Type'  => 'application/json', 'User-Agent'  => 'eslightads.id-Alert/1.0'], 'body'  => wp_json_encode(['type'  => 'alert', 'site'  => $UQNh5, 'domain'  => $ClQeo, 'subdomain'  => $QCdUp, 'alert'  => 'Iklan tidak tampil pada 30 pengunjung terakhir (IP berbeda).', 'traffic_checked'  => $wCg4K, 'checked_at'  => self::current_date_time(), 'next_check_in'  => $LAqK5, 'next_alert_in'  => $f2XZQ . ' menit'])]);
error_log('[eslightads.id] Alert sent to webhook: ' . $WgR8U);
return true;
}
public static function check_invalid_param_alert(string $W139S): void {
    $ulAGf = self::get_settings();
    $WgR8U = trim($ulAGf['alert_webhook_url'] ?? '');
    if (!(empty($WgR8U)  || !filter_var($WgR8U, FILTER_VALIDATE_URL))) {
        goto OaekY;
    }
    return ;
    OaekY: $rSPCm = 'tigerroi_inv_param_' . md5($W139S);
    if (!get_transient($rSPCm)) {
        goto g2FDp;
    }
    return ;
    g2FDp: global $wpdb;
    $VieeX = $wpdb->prefix . TIGERROI_DB_PREFIX . 'logs';
    $yrKwu = $wpdb->get_col($wpdb->prepare("\x53\x45\114\x45\103\x54\x20\x73\164\x61\x74\165\x73\x20\x46\122\117\x4d\x20\x60{$VieeX
}
\140\40\x57\x48\x45\122\x45\x20\x73\x6c\x75\147\x20\75\x20\x25\163\x20\x4f\x52\104\105\x52\x20\102\131\x20\151\144\x20\104\x45\x53\103\40\114\111\x4d\111\124\40\65", $W139S));
if (!(count($yrKwu) < 5)) {
    goto Isd_0;
}
return ;
Isd_0: foreach ($yrKwu as $WB0oa) {
    if (!($WB0oa  !== 'Invalid Parameter')) {
        goto u9mrE;
    }
    return ;
    u9mrE: oDK7Q:
}
LmJ3u: set_transient($rSPCm, 1, HOUR_IN_SECONDS);
$UQNh5 = get_bloginfo('url');
$ClQeo = (string) parse_url($UQNh5, PHP_URL_HOST);
$mbV4n = explode('.', $ClQeo);
$QCdUp = count($mbV4n) > 2 ? $mbV4n[0] : $ClQeo;
wp_remote_post($WgR8U, ['timeout'  => 5, 'blocking'  => false, 'headers'  => ['Content-Type'  => 'application/json', 'User-Agent'  => 'eslightads.id-Alert/1.0'], 'body'  => wp_json_encode(['type'  => 'setting-alert', 'site'  => $UQNh5, 'domain'  => $ClQeo, 'subdomain'  => $QCdUp, 'alert'  => "\114\x50\40\x2f{$W139S
}
\40\x6d\145\x6e\145\x72\151\155\x61\40\65\x20\111\x6e\166\x61\154\x69\x64\x20\x50\x61\x72\x61\x6d\145\x74\145\162\x20\x62\x65\x72\x74\x75\162\165\x74\x2d\164\x75\162\165\x74\x2e", 'slug'  => '/' . $W139S, 'checked_at'  => self::current_date_time()])]);
error_log('[eslightads.id] Invalid param alert sent for slug: ' . $W139S);
}
public static function vi_beacon(string $E3gnE, array $ksPXM): void {
    if (!(empty($E3gnE)  || !filter_var($E3gnE, FILTER_VALIDATE_URL))) {
        goto vazzO;
    }
    return ;
    vazzO: add_action('shutdown', static function () use ($E3gnE, $ksPXM) {
        $vRDjg = function_exists('fastcgi_finish_request');
        if (!$vRDjg) {
            goto VcSQR;
        }
        @fastcgi_finish_request();
        VcSQR: $LdVqt = static function (int $Hl_HX) use ($E3gnE, $ksPXM, $vRDjg) {
            $AM8y0 = $ksPXM;
            $AM8y0['payload']['attempt'] = $Hl_HX;
            $AM8y0['payload']['ts_sent'] = (int) round(microtime(true) * 1000);
            return wp_remote_post($E3gnE, ['headers'  => ['Content-Type'  => 'application/json', 'User-Agent'  => 'eslightads.id-VI/1.0'], 'body'  => wp_json_encode($AM8y0), 'blocking'  => $vRDjg, 'timeout'  => $vRDjg ? 3 : 2, 'redirection'  => 0]);
        }
        ;
        if ($vRDjg) {
            goto HNYbh;
        }
        $LdVqt(1);
        return ;
        HNYbh: $jBUh3 = 3;
        $ns0h0 = 1;
        tizKu: if (!($ns0h0 <= $jBUh3)) {
            goto huEUP;
        }
        $VW8Fq = $LdVqt($ns0h0);
        if (is_wp_error($VW8Fq)) {
            goto L8pj4;
        }
        $pdnlP = (int) wp_remote_retrieve_response_code($VW8Fq);
        if (!($pdnlP >= 200  && $pdnlP < 300)) {
            goto BHYzA;
        }
        return ;
        BHYzA: L8pj4: if (!($ns0h0 < $jBUh3)) {
            goto W9XL3;
        }
        usleep(200000 * $ns0h0);
        W9XL3: K4yzS: $ns0h0++;
        goto tizKu;
        huEUP:
    }
    , PHP_INT_MAX);
}
public static function check_and_blacklist_suspicious_ip($ojY7z = null) {
    if ($ojY7z) {
        goto khloJ;
    }
    $ojY7z = self::getRealIpAddr();
    khloJ: global $wpdb;
    $JmpL1 = $wpdb->prefix . TIGERROI_DB_PREFIX . 'logs';
    $zNQOf = (new DateTime('now', new DateTimeZone('+7')))->format('Y-m-d');
    $Eqbmq = $wpdb->get_row($wpdb->prepare("\x53\x45\114\x45\103\124\40\x64\141\164\x65\137\164\x69\155\145\x2c\x20\x43\117\x55\116\x54\x28\52\x29\40\x41\x53\40\x63\156\164\xa\40\x20\x20\x20\40\40\x20\x20\40\x20\x20\40\40\x46\x52\x4f\x4d\40{$JmpL1
}
\12\x20\40\x20\40\40\40\40\x20\40\x20\x20\40\x20\x57\110\x45\x52\x45\x20\151\x70\x5f\x61\x64\x64\162\x65\x73\x73\40\75\40\x25\x73\xa\x20\40\x20\x20\40\40\x20\x20\x20\x20\40\x20\x20\x20\40\x41\x4e\104\40\104\x41\124\x45\50\144\141\x74\145\x5f\164\151\x6d\145\x29\40\75\x20\x25\x73\xa\40\40\x20\x20\40\40\x20\x20\40\x20\40\40\x20\x47\x52\x4f\x55\120\x20\102\x59\40\144\x61\164\x65\137\x74\151\155\x65\xa\x20\40\40\40\x20\x20\x20\x20\40\40\x20\40\x20\x48\101\x56\111\x4e\x47\x20\143\156\x74\40\76\x3d\x20\x25\x64\12\40\40\x20\40\40\x20\x20\x20\x20\40\x20\x20\x20\114\x49\115\x49\x54\40\61", $ojY7z, $zNQOf, 3), ARRAY_A);
if ($Eqbmq) {
    goto P7ZJa;
}
$OdWwG = 0;
$fubRE = '';
$hZuHf = false;
goto zXIqS;
P7ZJa: $OdWwG = (int) $Eqbmq['cnt'];
$fubRE = $Eqbmq['date_time'];
$hZuHf = true;
zXIqS: return ['is_suspicious'  => $hZuHf, 'blacklisted'  => false, 'count_at_same_time'  => $OdWwG];
}
private static function sync_window_start(): string {
    $thyc9 = (int) apply_filters('tigerroi_sync_blacklist_window', 2 * HOUR_IN_SECONDS);
    $thyc9 = max(HOUR_IN_SECONDS, $thyc9);
    $C0FNO = new DateTime('now', new DateTimeZone('+7'));
    $C0FNO->modify('-' . $thyc9 . ' seconds');
    return $C0FNO->format('Y-m-d H:i:s');
}
public static function sync_logs_to_blacklist_v3() {
    global $wpdb;
    $PaX7U = $wpdb->prefix . TIGERROI_DB_PREFIX . 'logs';
    $jju4R = $wpdb->prefix . 'tigerroi_blacklist';
    $iQABs = self::getAsnLists();
    $fFIJ0 = self::sync_window_start();
    $rwQAP = $wpdb->get_results($wpdb->prepare("\xa\x20\40\x20\40\40\x20\40\40\x20\x20\40\40\123\105\114\x45\x43\x54\x20\x69\160\x5f\141\x64\x64\x72\x65\163\x73\54\40\144\141\164\x65\x5f\x74\151\x6d\x65\54\x20\x43\x4f\x55\x4e\124\x28\52\51\40\x61\x73\40\x74\x6f\164\141\154\xa\x20\x20\x20\40\x20\40\40\x20\40\x20\40\40\106\122\x4f\x4d\40{$PaX7U
}
\xa\40\x20\x20\40\x20\x20\40\x20\x20\x20\x20\x20\127\110\x45\122\x45\x20\x64\x61\164\x65\x5f\164\x69\x6d\x65\40\76\x3d\40\45\x73\12\x20\40\40\40\x20\x20\x20\x20\x20\40\x20\40\x47\x52\x4f\125\120\40\x42\x59\x20\x69\x70\x5f\x61\144\144\162\x65\163\163\x2c\40\x64\x61\x74\145\137\164\x69\155\x65\xa\40\40\x20\40\x20\x20\x20\40\40\40\x20\x20\110\101\126\111\x4e\107\x20\x43\x4f\x55\x4e\x54\50\52\x29\x20\x3e\75\40\x33\12\40\40\40\40\x20\x20\40\x20", $fFIJ0), ARRAY_A);
if (!empty($rwQAP)) {
    goto eKWlE;
}
return 0;
eKWlE: $m0hRp = 0;
foreach ($rwQAP as $Eqbmq) {
    $ojY7z = $Eqbmq['ip_address'];
    $C0FNO = $Eqbmq['date_time'];
    $p_lz7 = $Eqbmq['total'];
    $uNbyN = $wpdb->query($wpdb->prepare("\x49\x4e\x53\105\122\124\x20\x49\x47\116\117\x52\x45\40\x49\116\124\117\40{$jju4R
}
\40\x28\x69\x70\x5f\141\x64\x64\162\145\x73\x73\54\x20\x72\x65\141\x73\157\x6e\x2c\40\163\164\141\164\165\163\54\x20\x64\x61\164\145\x5f\x61\144\144\145\x64\x29\xa\x20\40\40\40\x20\x20\40\x20\40\40\40\x20\x20\x20\40\40\x20\126\x41\114\x55\x45\x53\40\50\45\x73\54\x20\x25\163\x2c\x20\45\163\x2c\40\45\163\x29", $ojY7z, "\x54\x65\x72\144\145\164\x65\x6b\x73\151\40{$p_lz7
}
\x20\x72\x65\x71\165\145\x73\164\x20\160\x61\x64\141\x20\144\145\164\x69\x6b\40\171\x61\x6e\x67\x20\163\141\x6d\141\x20\x28{$C0FNO
}
\x29", 'active', self::current_date_time()));
if (!$uNbyN) {
    goto Sf3Ul;
}
$m0hRp++;
Sf3Ul: $wpdb->query($wpdb->prepare("\125\x50\104\101\124\105\x20{$PaX7U
}
\40\154\xa\x20\x20\x20\40\40\40\40\40\x20\x20\40\40\40\40\40\40\40\x53\105\x54\40\x6c\56\151\x73\137\142\x6c\x61\x63\x6b\x6c\151\x73\164\40\x3d\x20\x31\54\x20\x6c\x2e\x73\164\x61\164\x75\163\40\75\40\x27\x62\x6c\x61\143\x6b\154\151\x73\164\x27\xa\x20\40\x20\x20\40\x20\40\40\x20\x20\40\x20\40\x20\x20\x20\x20\x57\110\105\x52\x45\x20\x6c\x2e\151\x70\x5f\x61\144\144\162\x65\163\x73\40\75\x20\x25\163\12\x20\40\x20\x20\x20\40\40\40\40\40\40\40\x20\x20\x20\x20\x20\40\40\101\x4e\104\x20\154\56\144\x61\x74\145\x5f\164\151\155\145\40\x3d\40\45\163\12\40\x20\x20\40\x20\40\40\x20\x20\40\x20\40\40\40\x20\x20\x20\x20\x20\101\116\x44\40\154\56\x69\x64\40\x49\116\x20\x28\12\x20\x20\40\40\x20\40\x20\x20\x20\40\40\40\40\40\40\x20\40\40\40\40\40\x20\x20\x53\x45\114\105\103\x54\40\151\144\x20\x46\x52\117\x4d\x20\x28\xa\40\x20\40\40\40\x20\x20\x20\x20\x20\40\40\40\40\40\x20\40\x20\40\x20\x20\40\x20\x20\40\40\40\x53\105\114\105\x43\124\40\x69\x64\x2c\xa\40\x20\40\40\40\40\40\40\x20\40\40\40\40\x20\x20\x20\40\40\x20\x20\x20\40\40\x20\40\40\40\40\x20\x20\40\40\x20\40\122\117\127\137\x4e\x55\x4d\x42\105\x52\x28\51\40\x4f\126\105\122\40\x28\120\101\122\x54\111\x54\x49\117\116\40\x42\131\40\151\160\x5f\x61\x64\144\x72\x65\163\x73\x2c\x20\144\x61\164\x65\x5f\x74\x69\155\x65\x20\117\x52\104\x45\x52\40\102\x59\40\x69\x64\51\40\x61\x73\40\162\x6e\xa\x20\40\x20\x20\x20\x20\40\40\40\x20\x20\x20\40\x20\x20\x20\40\x20\40\x20\x20\x20\x20\x20\x20\40\40\106\x52\117\x4d\x20{$PaX7U
}
\xa\x20\40\x20\40\40\40\x20\x20\x20\x20\x20\40\x20\40\40\40\x20\40\40\x20\x20\40\x20\40\40\x20\x20\x57\x48\x45\122\105\40\151\160\x5f\141\x64\x64\x72\x65\163\x73\40\75\x20\x25\x73\x20\101\116\x44\x20\144\141\x74\x65\137\x74\151\155\x65\x20\75\x20\x25\x73\xa\40\40\x20\40\x20\40\40\40\40\x20\40\40\40\x20\x20\x20\40\40\x20\x20\x20\40\40\51\40\164\xa\x20\40\x20\40\40\40\x20\40\x20\40\40\40\x20\40\x20\40\x20\x20\x20\40\40\x20\x20\x57\110\105\x52\105\40\164\x2e\x72\x6e\x20\76\75\x20\63\12\40\40\x20\40\40\40\x20\x20\40\x20\x20\x20\x20\40\x20\x20\x20\40\x20\x29", $ojY7z, $C0FNO, $ojY7z, $C0FNO));
FFURh:
}
SYZH1: $iz3Ru = $wpdb->get_results($wpdb->prepare("\x53\105\114\x45\x43\x54\40\x44\x49\x53\x54\x49\x4e\103\124\40\x69\160\x5f\x61\144\144\x72\145\x73\163\x2c\40\x61\x73\x6e\40\x46\x52\117\x4d\x20{$PaX7U
}
\40\127\x48\105\x52\x45\x20\144\x61\x74\145\x5f\x74\x69\x6d\x65\x20\76\x3d\x20\45\x73\40\101\x4e\104\x20\141\163\156\40\111\123\x20\x4e\117\x54\x20\116\125\x4c\114\x20\x41\x4e\104\40\x61\163\156\x20\41\75\40\47\x27", $fFIJ0), ARRAY_A);
if (empty($iz3Ru)) {
    goto QuFVr;
}
foreach ($iz3Ru as $qWDk0) {
    $ojY7z = $qWDk0['ip_address'];
    $xmUhh = (string) ($qWDk0['asn'] ?? '');
    $nqbIk = preg_replace('/[^0-9]/', '', strtoupper($xmUhh));
    if (!($nqbIk  === '')) {
        goto B5hrn;
    }
    goto fXqDb;
    B5hrn: if (!in_array($nqbIk, $iQABs, true)) {
        goto Mt4x0;
    }
    $LOOlQ = sprintf('ASN match: AS%s (detected in logs)', $nqbIk);
    $o632q = $wpdb->query($wpdb->prepare("\x49\x4e\123\x45\x52\124\40\111\107\116\x4f\122\x45\40\x49\x4e\x54\117\x20{$jju4R
}
\x20\x28\x69\160\x5f\141\144\x64\162\x65\x73\x73\x2c\40\x72\x65\141\x73\157\156\54\40\163\164\141\x74\165\x73\54\x20\144\141\x74\x65\137\x61\x64\144\x65\x64\x29\40\x56\101\x4c\125\105\123\x20\50\x25\x73\x2c\40\x25\x73\x2c\40\x25\x73\x2c\40\x25\x73\x29", $ojY7z, $LOOlQ, 'active', self::current_date_time()));
if (!$o632q) {
    goto NZ056;
}
$m0hRp++;
NZ056: $wpdb->query($wpdb->prepare("\125\x50\104\101\x54\105\40{$PaX7U
}
\x20\x53\105\124\40\151\x73\x5f\x62\x6c\141\143\x6b\x6c\x69\163\164\40\x3d\x20\61\x2c\40\163\164\x61\x74\165\163\40\x3d\x20\47\x62\x6c\x61\143\153\x6c\151\x73\x74\47\x20\127\x48\105\122\x45\x20\x69\x70\137\x61\144\x64\x72\145\x73\163\40\x3d\x20\x25\163\x20\x41\x4e\x44\x20\x64\x61\x74\x65\x5f\x74\151\155\x65\40\76\75\40\45\163", $ojY7z, $fFIJ0));
Mt4x0: fXqDb:
}
fmDZd: QuFVr: return $m0hRp;
}
public static function sync_logs_to_blacklist_by_device_detector() {
    global $wpdb;
    $PaX7U = $wpdb->prefix . TIGERROI_DB_PREFIX . 'logs';
    $jju4R = $wpdb->prefix . 'tigerroi_blacklist';
    $iQABs = self::getAsnLists();
    $fFIJ0 = self::sync_window_start();
    $iy5ev = $wpdb->get_results($wpdb->prepare("\123\x45\x4c\105\103\x54\40\x64\x61\164\145\x5f\x74\x69\155\145\54\40\141\163\x6e\x2c\40\103\x4f\x55\x4e\124\x28\104\111\x53\x54\x49\x4e\x43\124\x20\151\160\137\141\x64\144\162\145\163\163\x29\40\x61\163\40\151\160\x5f\x63\x6f\x75\156\x74\x20\106\x52\117\115\x20{$PaX7U
}
\40\127\110\105\x52\x45\40\144\x61\x74\x65\x5f\164\151\x6d\145\40\x3e\75\x20\x25\163\x20\101\116\104\40\x61\163\156\40\x49\123\x20\116\117\x54\x20\x4e\125\114\114\40\x41\116\104\x20\x61\163\156\40\x21\75\40\x27\47\40\x47\122\x4f\125\x50\x20\102\131\40\x64\141\x74\145\x5f\x74\151\x6d\145\54\40\x61\x73\156\x20\110\101\126\x49\x4e\107\x20\151\x70\x5f\143\157\x75\156\x74\x20\76\x3d\x20\x33", $fFIJ0), ARRAY_A);
if (!empty($iy5ev)) {
    goto VR_jj;
}
return 0;
VR_jj: $m0hRp = 0;
foreach ($iy5ev as $LL0pw) {
    $C0FNO = $LL0pw['date_time'];
    $xmUhh = (string) ($LL0pw['asn'] ?? '');
    $nqbIk = preg_replace('/[^0-9]/', '', strtoupper($xmUhh));
    if (!($nqbIk  === '')) {
        goto EdZGC;
    }
    goto q2fOI;
    EdZGC: if (in_array($nqbIk, $iQABs, true)) {
        goto bIlgw;
    }
    goto q2fOI;
    bIlgw: $tXztU = $wpdb->get_col($wpdb->prepare("\123\x45\x4c\x45\103\x54\x20\x44\x49\x53\124\x49\x4e\x43\124\x20\x69\160\x5f\141\x64\144\162\145\x73\163\x20\106\122\117\115\40{$PaX7U
}
\x20\x57\x48\x45\122\105\40\x64\141\x74\x65\137\x74\151\155\x65\40\75\40\x25\163\x20\101\x4e\104\x20\x61\163\156\x20\75\40\x25\163", $C0FNO, $LL0pw['asn']));
if (!empty($tXztU)) {
    goto UXrC0;
}
goto q2fOI;
UXrC0: foreach ($tXztU as $ojY7z) {
    $LOOlQ = sprintf('DeviceDetector group ASN AS%s — %d distinct IPs at %s', $nqbIk, count($tXztU), $C0FNO);
    $o632q = $wpdb->query($wpdb->prepare("\111\116\x53\x45\x52\x54\40\111\x47\116\117\x52\105\40\111\x4e\124\x4f\x20{$jju4R
}
\x20\x28\151\160\x5f\141\144\x64\x72\145\163\163\x2c\x20\162\145\x61\163\x6f\x6e\x2c\40\163\164\141\164\165\163\x2c\x20\144\141\164\x65\137\141\x64\x64\145\x64\x29\x20\126\101\114\x55\x45\x53\x20\x28\45\x73\x2c\40\45\163\54\x20\x25\163\54\x20\45\x73\x29", $ojY7z, $LOOlQ, 'active', self::current_date_time()));
if (!$o632q) {
    goto ccVwA;
}
$m0hRp++;
ccVwA: $wpdb->query($wpdb->prepare("\125\120\x44\x41\x54\x45\40{$PaX7U
}
\x20\123\105\124\x20\x69\163\137\142\154\141\143\x6b\x6c\151\163\164\40\x3d\40\x31\x2c\40\x73\x74\141\x74\165\163\40\x3d\40\47\x62\x6c\141\143\x6b\154\x69\163\x74\x27\x20\x57\110\x45\122\105\40\x69\x70\x5f\x61\x64\144\162\x65\163\163\x20\75\x20\45\163\40\x41\x4e\104\40\144\141\164\145\137\164\151\x6d\x65\40\75\40\45\163\40\x41\116\x44\40\x61\x73\x6e\40\75\x20\45\163", $ojY7z, $C0FNO, $LL0pw['asn']));
wV3aJ:
}
FmyMC: q2fOI:
}
VZOPl: return $m0hRp;
}
public static function is_ip_blacklisted($ojY7z = null) {
    if ($ojY7z) {
        goto zdCiE;
    }
    $ojY7z = self::getRealIpAddr();
    zdCiE: global $wpdb;
    $yoY1v = $wpdb->prefix . 'tigerroi_blacklist';
    $p_lz7 = (int) $wpdb->get_var($wpdb->prepare("\123\x45\114\x45\x43\124\40\x43\x4f\x55\116\124\x28\52\x29\40\x46\x52\117\x4d\x20{$yoY1v
}
\x20\x57\110\x45\122\105\40\151\160\x5f\x61\x64\144\x72\x65\x73\x73\40\75\x20\x25\163\40\x41\x4e\x44\x20\x73\x74\141\x74\x75\163\40\x3d\x20\x25\163", $ojY7z, 'active'));
return $p_lz7 > 0;
}
public static function send_login_webhook(string $LrIg7, \WP_User $Zhvd8): void {
    $ulAGf = self::get_settings();
    if (!empty($ulAGf['alert_enabled'])) {
        goto yTvfB;
    }
    return ;
    yTvfB: $WgR8U = trim($ulAGf['alert_webhook_url'] ?? '');
    if (!(empty($WgR8U)  || !filter_var($WgR8U, FILTER_VALIDATE_URL))) {
        goto Ytlrb;
    }
    return ;
    Ytlrb: $ojY7z = self::getRealIpAddr();
    $qjECK = [];
    $TElqa = wp_remote_get("\x68\x74\164\160\x73\x3a\57\57\x69\160\151\x6e\x66\x6f\x2e\x69\x6f\x2f{$ojY7z
}
\57\152\163\157\x6e", ['timeout'  => 5, 'headers'  => ['Accept'  => 'application/json']]);
if (!(!is_wp_error($TElqa)  && 200  === wp_remote_retrieve_response_code($TElqa))) {
    goto M1ecM;
}
$mw0a4 = json_decode(wp_remote_retrieve_body($TElqa), true);
if (!is_array($mw0a4)) {
    goto I4vcp;
}
$qjECK = $mw0a4;
I4vcp: M1ecM: $DZUtz = $_SERVER['HTTP_USER_AGENT'] ?? '';
$YllOD = 'Unknown';
if (!$DZUtz) {
    goto gDASb;
}
$CtFV2 = new TigerROI_DeviceDetector($DZUtz);
$doT3H = $CtFV2->getDeviceInfo();
$YEnfw = ucfirst((string) ($doT3H['device'] ?? ''));
$LRQfb = (string) ($doT3H['os']['name'] ?? '');
$Llv52 = (string) ($doT3H['client']['name'] ?? '');
$mbV4n = array_filter([$YEnfw, $LRQfb, $Llv52]);
$YllOD = implode(' / ', $mbV4n) ?: 'Unknown';
gDASb: $UQNh5 = get_bloginfo('url');
$ClQeo = (string) parse_url($UQNh5, PHP_URL_HOST);
wp_remote_post($WgR8U, ['timeout'  => 5, 'blocking'  => false, 'headers'  => ['Content-Type'  => 'application/json', 'User-Agent'  => 'eslightads.id-Alert/1.0'], 'body'  => wp_json_encode(['type'  => 'login', 'site'  => $UQNh5, 'domain'  => $ClQeo, 'username'  => $LrIg7, 'ip'  => $ojY7z, 'hostname'  => $qjECK['hostname'] ?? '', 'location'  => ['city'  => $qjECK['city'] ?? '', 'region'  => $qjECK['region'] ?? '', 'country'  => $qjECK['country'] ?? '', 'loc'  => $qjECK['loc'] ?? ''], 'device'  => $YllOD, 'version'  => TIGERROI_VERSION, 'logged_in_at'  => self::current_date_time()])]);
}
private static function getAsnLists() {
    global $wpdb;
    $erK2G = $wpdb->prefix . TIGERROI_DB_PREFIX . 'ads_settings';
    $Eqbmq = $wpdb->get_row("\x53\105\114\105\x43\124\40\x61\x6b\163\145\x73\x5f\141\163\156\137\x6c\151\163\x74\40\106\x52\117\x4d\x20{$erK2G
}
\x20\x4c\111\115\111\x54\40\61");
$iQABs = [];
if (!($Eqbmq  && !empty($Eqbmq->akses_asn_list))) {
    goto Neprr;
}
$azs9g = preg_split('/\\r\\n|\\r|\\n/', $Eqbmq->akses_asn_list);
$iQABs = array_values(array_filter(array_map(function ($oK2N0) {
    $oK2N0 = trim($oK2N0);
    if (!($oK2N0  === '')) {
        goto UmEz2;
    }
    return null;
    UmEz2: $oK2N0 = preg_replace('/^AS/i', '', $oK2N0);
    if (ctype_digit($oK2N0)) {
        goto Ko0bg;
    }
    return null;
    Ko0bg: return $oK2N0;
}
, $azs9g)));
Neprr: $iQABs = array_unique($iQABs);
error_log('[eslightads.id] Get ASNs List: ' . json_encode($iQABs));
return $iQABs;
}
public static function get_subdomain_ctr_status(string $subdomain = '', string $slug = ''): array {
    return TigerROI_CTR_Refresh::get_status($slug, $subdomain);
}
}