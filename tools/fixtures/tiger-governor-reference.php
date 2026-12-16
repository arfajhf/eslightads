    // behaviour shaping optimization
    let tabActive = true;
    let lastActivity = Date.now();
    let lastRefresh = Date.now();

    // ⭐ THE HOP COUNT IS SERVER-SIDE NOW, AND THAT IS WHY THERE IS NO CONSENT GATE HERE.
    // This used to live in `localStorage.refresh_count_<slug>` -- the only client-side storage the
    // LP wrote. It was non-essential storage, so on EEA traffic it needed consent before it was
    // written, and guarding it meant a TCF listener, a poll, and a fail-open budget wrapped around
    // a counter. Counting the same hops in the request log removes the value, the permission
    // question and the guard together: what is never stored needs no permission to store it.
    //
    // ⛔ IT ALSO REPAIRS A CAP THAT COULD NEVER RESET. The browser counter was incremented on every
    // refresh and cleared by nothing at all, so a browser that once reached max_refresh on a slug
    // had refresh disabled there permanently, across sessions and days -- silently, and differently
    // for every visitor, which is also why the mechanism was impossible to observe. The server
    // window is explicit: `TigerROI_Helpers::REFRESH_HOP_WINDOW_SECONDS`, currently 30 minutes.
    // max_refresh is a LOOP BREAKER, not a lifetime quota -- it exists to stop one page reloading
    // itself in the visit happening now, and p90 active time is ~4 minutes.
    //
    // ⚠ Costs nothing: get_ip_counts() returns visits and hops from ONE query over the index range
    // validateTraffic() already scans, and is memoised for the request.
    let refreshCount = <?= (int) ($this->refresh_hops ?? 0) ?>;

    // ⛔ THE CAP MUST NOT COUNT NAVIGATION. `auto_refresh=1` is on every <a href> in the display
    // templates as well as on a real refresh, so counting it alone would let a visitor who taps
    // three category chips exhaust max_refresh and silently lose auto-refresh for the next half
    // hour. The browser counter this replaced never had that problem: it was incremented only by
    // the two refresh paths below. `_arf=1` restores that distinction -- `auto_refresh=1` still
    // means "not a new visit" and covers both, while `_arf=1` means "the page refreshed itself"
    // and is what get_ip_counts() counts.
    const TGR_REFRESH_MARK = "&_arf=1";

    const maxRefresh = "<?= $this->landing_settings['max_refresh']; ?>";
    const sessionStart = Date.now();

    // Listen for user activity events
    ["mousemove", "scroll", "keydown", "click", "touchstart"].forEach(evt => {
        window.addEventListener(evt, () => {
            lastActivity = Date.now();
        });
    });

    // Track when tab becomes active/inactive
    document.addEventListener("visibilitychange", () => {
        tabActive = document.visibilityState === "visible";
    });

    function isUserActive() {
        return (Date.now() - lastActivity) < 30000; // idle limit 30 seconds
    }

    function sessionDuration() {
        return (Date.now() - sessionStart) / 1000;
    }

    function canRefresh() {
        const isTestMode = <?= (isset($_GET['test_mode']) && defined('TIGERROI_TEST_MODE_KEY') && $_GET['test_mode'] === TIGERROI_TEST_MODE_KEY) ? 'true' : 'false' ?>;
        if (isTestMode) {
            // Pada Test Mode, izinkan refresh tanpa harus menunggu interaksi mouse aktif
            // Pada mode darurat atau test, izinkan reload minimal hingga 5-6 kali
            const effectiveMax = (+maxRefresh > 0) ? Math.max(+maxRefresh, 6) : 6;
            return tabActive && (refreshCount < effectiveMax);
        }
        return (
            tabActive && // Tab must be visible
            isUserActive() && // User must be active
            sessionDuration() > 5 && // At least 5 seconds elapsed
            refreshCount < +maxRefresh // Haven't exceeded max refresh limit
        );
    }

    <?php
    $is_test_mode = (isset($_GET['test_mode']) && defined('TIGERROI_TEST_MODE_KEY') && $_GET['test_mode'] === TIGERROI_TEST_MODE_KEY) 
                 || (isset($_GET['test_refresh']) && $_GET['test_refresh'] === '1');

    $tgr_refresh_opt = $this->landing_settings['auto_refresh_option'] ?? 'auto_safe_ctr';
    $tgr_auto_refresh_ms = (int) $this->generateRandomTimer($this->landing_settings['timer_auto_refresh'] ?? '0');
    $tgr_should_refresh = false;
    $tgr_reason = '';

    // Ambil data status CTR untuk domain dan slug landing page saat ini
    $subdomain_current = $_SERVER['HTTP_HOST'] ?? parse_url(home_url(), PHP_URL_HOST) ?? '';
    $subdomain_current = strtolower(trim(preg_replace('/:\d+$/', '', $subdomain_current)));
    $current_slug = strtolower(trim($this->slug ?? ''));
    $ctr_info = TigerROI_Helpers::get_subdomain_ctr_status($subdomain_current, $current_slug);

    $ctr_val = floatval($ctr_info['ctr_percent'] ?? 0);
    $threshold_high = floatval($this->landing_settings['ctr_threshold_high'] ?? 9.0);
    $threshold_low  = floatval($this->landing_settings['ctr_threshold_low'] ?? 5.0);

    if ($is_test_mode) {
        // 1. Prioritas Pengujian: Saat dibuka via URL Bypass Mod (test_mode), paksa refresh aktif untuk verifikasi!
        $tgr_should_refresh = true;
        if ($tgr_auto_refresh_ms <= 0) {
            $tgr_auto_refresh_ms = rand(16, 20) * 1000;
        }
        $tgr_reason = "Test Mode Aktif (URL Bypass Mod)";
    } elseif ($tgr_refresh_opt === 'auto_safe_ctr') {
        // 2. Mode Cerdas: Auto Safe CTR Governor
        if (!empty($ctr_info['is_emergency']) || $ctr_val >= $threshold_high) {
            $tgr_should_refresh = true;
            // Mode Emergency: Gunakan interval lebih cepat (10-14 detik) untuk memompa impresi darurat
            $tgr_auto_refresh_ms = rand(10, 14) * 1000;
            $tgr_reason = "CTR Tinggi ({$ctr_val}% >= {$threshold_high}%) - Governor Menyelamatkan CTR";
        } else {
            $tgr_reason = "CTR Aman ({$ctr_val}% < {$threshold_high}%) - Refresh Dimatikan Demi Keamanan Akun";
        }
    } elseif ($tgr_refresh_opt === 'on_load' || ($tgr_refresh_opt !== 'off' && $tgr_auto_refresh_ms > 0)) {
        // 3. Mode Manual Selalu Refresh
        $tgr_should_refresh = true;
        if ($tgr_auto_refresh_ms <= 0) {
            $tgr_auto_refresh_ms = rand(16, 20) * 1000;
        }
        $tgr_reason = "Manual Refresh Aktif";
    }
    ?>

    <?php if ($tgr_should_refresh && $tgr_auto_refresh_ms > 0) : ?>
    // ── Auto Safe CTR Governor / NOS KEUN Auto Refresh Executor ──
    (function () {
        const _refreshDelayMs = <?= (int) $tgr_auto_refresh_ms ?>;
        const _refreshReason = "<?= esc_js($tgr_reason) ?>";
        let _refreshGovernorTimer = null;

        console.log("%c[TigerROI Governor 🚀] REFRESH AKTIF! Alasan: " + _refreshReason + ". Halaman akan refresh dalam " + (_refreshDelayMs / 1000).toFixed(1) + " detik...", "background: #059669; color: white; padding: 4px 10px; border-radius: 6px; font-weight: bold; font-size: 12px;");

        function _executeGovernorRefresh() {
            if (_refreshGovernorTimer) clearTimeout(_refreshGovernorTimer);
            _refreshGovernorTimer = setTimeout(function () {
                if (canRefresh()) {
                    refreshCount++;
                    const _targetRefreshUrl = ("<?= htmlspecialchars_decode($refresh_url); ?>").replace(/&amp;/g, '&') + TGR_REFRESH_MARK;
                    console.log("%c[TigerROI Governor] Melakukan auto-refresh sekarang ke: " + _targetRefreshUrl, "color: #10b981; font-weight: bold;");
                    window.location.href = _targetRefreshUrl;
                } else if (tabActive) {
                    console.warn("[TigerROI Governor] Syarat canRefresh() belum terpenuhi, mencoba lagi dalam 3 detik...");
                    _refreshGovernorTimer = setTimeout(_executeGovernorRefresh, 3000);
                }
            }, _refreshDelayMs);
        }

        if (document.readyState === 'complete') {
            _executeGovernorRefresh();
        } else {
            window.addEventListener('load', _executeGovernorRefresh);
        }
    })();
    <?php else : ?>
    console.log("%c[TigerROI Governor 🛡️] Auto refresh STANDBY (TIDAK AKTIF). Alasan: <?= esc_js($tgr_reason ?: 'Mode Off / CTR Aman') ?>", "background: #2563eb; color: white; padding: 4px 10px; border-radius: 6px; font-weight: bold; font-size: 11px;");
    <?php endif; ?>

