<?php
if (!defined('ABSPATH')) {
    exit;
}
class TigerROI_Overrides {
    const PARAM = '_rc';
    const MAX_LEN = 2048;
    const SKEW = 120;
    const VX_PARAM = '_vx';
    const FC_PARAM = '_fc';
    const WHITELIST = ['bhv'  => ['v', 'enum', ['off', 'hide_ads', 'cover_ads', 'delay', 'redirect']], 'behaviour_delay_seconds'  => ['s', 'int', 1, 60], 'behaviour_redirect_url'  => ['s', 'url'], 'video_adclick_resume'  => ['s', 'bool'], 'video_randpos_enabled'  => ['s', 'bool'], 'video_randpos_top'  => ['s', 'int', 0, 100], 'video_randpos_bottom'  => ['s', 'int', 0, 100], 'video_randpos_interval'  => ['s', 'range'], 'gpt_sizes'  => ['s', 'sizes'], 'ad_expansion_off_vw'  => ['s', 'vwbands'], 'cmp_referrer_policy'  => ['s', 'enum', ['strict-origin-when-cross-origin', 'no-referrer']], 'ad_stop_after_click'  => ['s', 'bool'], 'ad_stop_seconds'  => ['s', 'int', 0, 900], 'ad_stop_from_render'  => ['s', 'bool'], 'ad_stop_ours_only'  => ['s', 'bool'], 'ad_stop_jitter_s'  => ['s', 'int', 0, 30], 'ad_stop_floor_s'  => ['s', 'int', 0, 20], 'video_randpos_busy_block_ms'  => ['s', 'int', 0, 3000], 'video_randpos_only_covering'  => ['s', 'enum', ['off', 'retire', 'interval', 'both', 'all']], 'ad_stop_hold_for_lure'  => ['s', 'bool'], 'ad_stop_hold_max_ms'  => ['s', 'int', 0, 60000], 'ad_refresh_seconds'  => ['s', 'int', 0, 900], 'ad_refresh_max'  => ['s', 'int', 0, 20], 'reload_carry_vi'  => ['s', 'bool'], 'duration_ping_seconds'  => ['s', 'int', 0, 900], 'duration_ping_max'  => ['s', 'int', 0, 64], 'lure_min_ads'  => ['l', 'int', 0, 3], 'lure_wait_max_ms'  => ['l', 'int', 0, 20000], 'timer_auto_pause_max'  => ['l', 'int', 0, 20], 'timer_auto_pause_video'  => ['l', 'range'], 'timer_auto_refresh'  => ['l', 'range'], 'max_refresh'  => ['l', 'int', 0, 100], 'ad_arm_ms'  => ['s+', 'int', 0, 10000], 'ad_arm_basis'  => ['s+', 'enum', ['render', 'visible']], 'ad_arm_rearm'  => ['s+', 'enum', ['render', 'view']], 'ad_arm_rearm_shift_px'  => ['s+', 'int', 0, 2000], 'ad_arm_shift_ms'  => ['s+', 'int', 0, 10000], 'ad_arm_rearm_reveal_px'  => ['s+', 'int', 0, 2000], 'ad_arm_reveal_ms'  => ['s+', 'int', 0, 10000], 'ad_arm_ceiling_ms'  => ['s', 'int', 0, 10000], 'ad_slot_queue'  => ['s', 'int', 0, 5], 'ad_stop_clock'  => ['s', 'enum', ['render', 'view']], 'ad_slots_max'  => ['s', 'int', 0, 5], 'slot_engine'  => ['s', 'enum', ['legacy', 'v2']], 'slot_engine_reserve'  => ['s', 'int', 0, 3], 'slot_engine_empty_cool_ms'  => ['s', 'int', 0, 120000], 'slot_engine_reserve_gap_ms'  => ['s', 'int', 0, 60000], 'slot_engine_reserve_gap_jitter_ms'  => ['s', 'int', 0, 60000], 'slot_engine_reserve_on'  => ['s', 'enum', ['timer', 'gesture']], 'slot_engine_reserve_idle_ms'  => ['s', 'int', 0, 120000], 'pv_gate'  => ['p', 'enum', ['off', 'render', 'dwell3', 'dwell10', 'render_dwell3']], 'pv_gate_fallback'  => ['p', 'int', 3, 120]];
    private static $blob = null;
    private static $verdict = null;
    private static $settings = [];
    private static $landing = [];
    private static $pixel = [];
    private static $applied = [];
    private static $rejected = [];
    private static $error = '';
    private static $durable = false;
    private static function secret(): string {
        return (string) base64_decode('MTJhMjMxYmU1N2FlYzUyNjQ2OWNjMzc1MmUxZDc2NzVkMTVlZGJlOWI5ZjljMTI5ZTBiYzdiN2FiYmIxZWMwMw==', true);
    }
    public static function verify_vx($rABM8, ?int $dJmb2 = null): ?string {
        if (!(!is_string($rABM8)  || !preg_match('/^([a-f0-9]{64})\\.([0-9]{1,12})\\.([A-Za-z0-9_-]{22})$/', $rABM8, $nETMF))) {
            goto TAw0K;
        }
        return null;
        TAw0K: $D_Ums = self::secret();
        if (!($D_Ums  === '')) {
            goto zyIB6;
        }
        return null;
        zyIB6: $TBYwB = self::host(wp_parse_url(home_url(), PHP_URL_HOST));
        $hhoyw = self::b64url_encode(substr(hash_hmac('sha256', 'vx1|' . $nETMF[1] . '|' . $nETMF[2] . '|' . $TBYwB, $D_Ums, true), 0, 16));
        if (!(!hash_equals($hhoyw, $nETMF[3])  || (int) $nETMF[2] + self::SKEW < ($dJmb2 ?? time()))) {
            goto mC2ry;
        }
        return null;
        mC2ry: return $nETMF[1];
    }
    public static function verify_fc($rABM8, ?int $dJmb2 = null): ?string {
        if (!(!is_string($rABM8)  || strlen($rABM8) > 600  || !preg_match('/^([A-Za-z0-9_-]{1,500})\\.([0-9]{10,16})\\.([0-9]{1,12})\\.([A-Za-z0-9_-]{22})$/D', $rABM8, $nETMF))) {
            goto sTfiq;
        }
        return null;
        sTfiq: $D_Ums = self::secret();
        if (!($D_Ums  === '')) {
            goto IMVBn;
        }
        return null;
        IMVBn: $TBYwB = self::host(wp_parse_url(home_url(), PHP_URL_HOST));
        $hhoyw = self::b64url_encode(substr(hash_hmac('sha256', 'fc1|' . $nETMF[1] . '|' . $nETMF[2] . '|' . $nETMF[3] . '|' . $TBYwB, $D_Ums, true), 0, 16));
        if (!(!hash_equals($hhoyw, $nETMF[4])  || (int) $nETMF[3] + self::SKEW < ($dJmb2 ?? time()))) {
            goto G3CDl;
        }
        return null;
        G3CDl: return 'fb.1.' . $nETMF[2] . '.' . $nETMF[1];
    }
    public static function from_request(): ?string {
        $cgvmJ = $_GET[self::PARAM] ?? null;
        return is_string($cgvmJ)  && $cgvmJ  !== ''  && strlen($cgvmJ) <= self::MAX_LEN ? $cgvmJ : null;
    }
    public static function boot(?string $cgvmJ): void {
        self::$blob = $cgvmJ;
        self::$verdict = null;
        self::$settings = [];
        self::$landing = [];
        self::$pixel = [];
        self::$applied = [];
        self::$rejected = [];
        self::$error = '';
        self::$durable = false;
        if (!($cgvmJ  === null)) {
            goto RGOSD;
        }
        return ;
        RGOSD: $FEAiJ = self::verify($cgvmJ);
        if ($FEAiJ['ok']) {
            goto aosek;
        }
        self::$error = $FEAiJ['err'];
        if (!($FEAiJ['err']  === 'exp'  && !empty($FEAiJ['o'])  && (int) TigerROI_Helpers::get_option('ad_arm_ms', 0)  === 0)) {
            goto KUgT_;
        }
        self::$durable = true;
        self::apply($FEAiJ['o'], true);
        KUgT_: if (empty(self::$settings)) {
            goto u7DYU;
        }
        TigerROI_Helpers::clear_settings_cache();
        u7DYU: return ;
        aosek: self::apply($FEAiJ['o']);
        if (empty(self::$settings)) {
            goto wVTuB;
        }
        TigerROI_Helpers::clear_settings_cache();
        wVTuB:
    }
    private static function verify(string $cgvmJ): array {
        $BjmQ5 = strrpos($cgvmJ, '.');
        if (!($BjmQ5  === false)) {
            goto RzqXl;
        }
        return ['ok'  => false, 'err'  => 'fmt'];
        RzqXl: $z7gxg = substr($cgvmJ, 0, $BjmQ5);
        $hhoyw = substr($cgvmJ, $BjmQ5 + 1);
        if (!(!preg_match('#^[A-Za-z0-9_-]+$#', $z7gxg)  || !preg_match('#^[A-Za-z0-9_-]{22}$#', $hhoyw))) {
            goto BKPN6;
        }
        return ['ok'  => false, 'err'  => 'fmt'];
        BKPN6: $D_Ums = self::secret();
        if (!($D_Ums  === '')) {
            goto g6kqI;
        }
        return ['ok'  => false, 'err'  => 'nosecret'];
        g6kqI: $GQi0B = self::b64url_encode(substr(hash_hmac('sha256', $z7gxg, $D_Ums, true), 0, 16));
        if (hash_equals($GQi0B, $hhoyw)) {
            goto MU2I4;
        }
        return ['ok'  => false, 'err'  => 'sig'];
        MU2I4: $lKJZT = json_decode(self::b64url_decode($z7gxg), true);
        if (!(!is_array($lKJZT)  || empty($lKJZT['o'])  || !is_array($lKJZT['o']))) {
            goto oUw8A;
        }
        return ['ok'  => false, 'err'  => 'fmt'];
        oUw8A: if (!(self::host((string) ($lKJZT['d'] ?? ''))  !== self::host(wp_parse_url(home_url(), PHP_URL_HOST)))) {
            goto vx6XK;
        }
        return ['ok'  => false, 'err'  => 'host'];
        vx6XK: if (!((int) ($lKJZT['e'] ?? 0) + self::SKEW < time())) {
            goto SxYZt;
        }
        return ['ok'  => false, 'err'  => 'exp', 'o'  => $lKJZT['o']];
        SxYZt: return ['ok'  => true, 'err'  => '', 'o'  => $lKJZT['o']];
    }
    private static function apply(array $I0gCN, bool $PfLmB = false): void {
        foreach ($I0gCN as $s70sL  => $rABM8) {
            $iNg84 = is_string($s70sL) ? self::WHITELIST[$s70sL] ?? null : null;
            if (!($PfLmB  && (!$iNg84  || !self::durable($iNg84)))) {
                goto tr7K5;
            }
            goto elxZR;
            tr7K5: $jUpFz = $iNg84 ? self::cast($iNg84, $rABM8) : null;
            if (!($jUpFz  === null)) {
                goto MZKK1;
            }
            if ($PfLmB) {
                goto iCXbV;
            }
            self::$rejected[] = is_string($s70sL) ? $s70sL : '?';
            iCXbV: goto elxZR;
            MZKK1: $nHAjs = self::layer($iNg84);
            if ($nHAjs  === 'v') {
                goto Gp9GP;
            }
            if ($nHAjs  === 's') {
                goto VPeC6;
            }
            if ($nHAjs  === 'p') {
                goto VaVzd;
            }
            self::$landing[$s70sL] = $jUpFz;
            goto yqE2Z;
            Gp9GP: self::$verdict = $jUpFz;
            goto yqE2Z;
            VPeC6: self::$settings[$s70sL] = $jUpFz;
            goto yqE2Z;
            VaVzd: self::$pixel[$s70sL] = $jUpFz;
            yqE2Z: self::$applied[] = $s70sL;
            elxZR:
        }
        lVhhr:
    }
    private static function layer(array $iNg84): string {
        return $iNg84[0][0];
    }
    private static function durable(array $iNg84): bool {
        return strlen($iNg84[0]) > 1  && $iNg84[0][1]  === '+';
    }
    private static function cast(array $iNg84, $rABM8) {
        switch ($iNg84[1]) {
            case 'bool': if (!(is_bool($rABM8)  || is_int($rABM8))) {
                goto Dk5J6;
            }
            return $rABM8 ? 1 : 0;
            Dk5J6: return in_array($rABM8, ['0', '1'], true) ? (int) $rABM8 : null;
            case 'int': if (!(!is_int($rABM8)  && !(is_string($rABM8)  && preg_match('/^\\d{1,6}$/', $rABM8)))) {
                goto wQzI3;
            }
            return null;
            wQzI3: return max($iNg84[2], min($iNg84[3], (int) $rABM8));
            case 'enum': return in_array($rABM8, $iNg84[2], true) ? $rABM8 : null;
            case 'range': if (!(!is_string($rABM8)  || !preg_match('/^(\\d{1,3})(?:-(\\d{1,3}))?$/', $rABM8, $nETMF))) {
                goto Uk6uZ;
            }
            return null;
            Uk6uZ: $V0QO6 = min(60, (int) $nETMF[1]);
            $v2Nf9 = isset($nETMF[2])  && $nETMF[2]  !== '' ? min(60, (int) $nETMF[2]) : $V0QO6;
            return $V0QO6 . '-' . $v2Nf9;
            case 'sizes': return is_string($rABM8) ? TigerROI_Helpers::sanitize_sizes($rABM8) ?: null : null;
            case 'vwbands': return is_string($rABM8) ? TigerROI_Helpers::sanitize_vw_bands($rABM8) ?: null : null;
            case 'url': $qm_VW = is_string($rABM8) ? esc_url_raw(trim($rABM8), ['http', 'https']) : '';
            return $qm_VW  !== ''  && wp_parse_url($qm_VW, PHP_URL_HOST) ? $qm_VW : null;
            default: return null;
        }
        OBteV: L2lcw:
    }
    public static function security_overrides(): array {
        return self::$settings;
    }
    public static function landing_overrides(): array {
        return self::$landing;
    }
    public static function pixel_overrides(): array {
        return self::$pixel;
    }
    public static function verdict(): ?string {
        return self::$verdict;
    }
    public static function blob(): ?string {
        return empty(self::$applied) ? null : self::$blob;
    }
    public static function arrival_report(array $TmMq_): array {
        $HKviV = ['src'  => 'default'];
        foreach (self::WHITELIST as $s70sL  => $iNg84) {
            $nHAjs = self::layer($iNg84);
            if ($nHAjs  === 's') {
                goto KNlYA;
            }
            if ($nHAjs  === 'l') {
                goto gMjGi;
            }
            goto wnrBh;
            KNlYA: $HKviV[$s70sL] = TigerROI_Helpers::get_option($s70sL);
            goto wnrBh;
            gMjGi: $HKviV[$s70sL] = $TmMq_[$s70sL] ?? null;
            wnrBh: fBDuv:
        }
        OxZR8: if (!(self::$blob  === null)) {
            goto w5PR3;
        }
        return $HKviV;
        w5PR3: if (!(self::$error  !== '')) {
            goto GDIx2;
        }
        $HKviV['err'] = self::$error;
        if (!(self::$durable  && !empty(self::$applied))) {
            goto ZtRJ5;
        }
        $HKviV['dur'] = self::$applied;
        ZtRJ5: return $HKviV;
        GDIx2: $HKviV['src'] = 'override';
        $HKviV['keys'] = self::$applied;
        if (!(self::$verdict  !== null)) {
            goto SsjMq;
        }
        $HKviV['bhv'] = self::$verdict;
        SsjMq: if (empty(self::$rejected)) {
            goto RCStL;
        }
        $HKviV['rej'] = self::$rejected;
        RCStL: return $HKviV;
    }
    private static function host($TBYwB): string {
        return (string) preg_replace('#^www\\.#', '', strtolower(trim((string) $TBYwB)));
    }
    private static function b64url_encode(string $rABM8): string {
        return rtrim(strtr(base64_encode($rABM8), '+/', '-_'), '=');
    }
    private static function b64url_decode(string $PZiyp): string {
        return (string) base64_decode(strtr($PZiyp, '-_', '+/'), true);
    }
}