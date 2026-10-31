<?php

/**
 * The Meta ids a visitor carries, made to exist from the first landing response.
 *
 * The landing template exits before Pixel Cat runs, so a first visit used to leave the landing
 * with no `_fbp` and no `_tgr_eid`: the ids appeared only after a later plain WordPress page.
 * Setting them here puts them on the pageview beacon, on lp.js, and on every later Pixel Cat event.
 *
 *   _tgr_vx   sha256 of the gate's visitor id, verified from `_vx` (TigerROI_Overrides::verify_vx).
 *             The external_id VisitValue sends, so all three surfaces name one person.
 *   _tgr_eid  Pixel Cat's own id, minted here instead of on the first plain page.
 *   _fbp      Meta's browser id in its documented format fb.1.<ms>.<random>; fbevents.js adopts an
 *             existing _fbp instead of writing its own.
 *   _fbc      Meta's click id fb.1.<ms>.<fbclid>, verified from the gate's `_fc`
 *             (TigerROI_Overrides::verify_fc): the landing url never carries the fbclid. Equal to the
 *             fbc VisitValue sends for the same click.
 *
 * Only on hosts with Pixel Cat configured: the ids exist for Meta and nothing else reads them.
 */
class TigerROI_Identity {

    const VX_COOKIE  = '_tgr_vx';
    const EID_COOKIE = '_tgr_eid';
    const FBP_COOKIE = '_fbp';
    const FBC_COOKIE = '_fbc';

    const VX_TTL  = 400 * DAY_IN_SECONDS;  // the gate's own vid cookie lifetime
    const EID_TTL = 2 * YEAR_IN_SECONDS;   // unchanged from Pixel Cat
    const FBP_TTL = 90 * DAY_IN_SECONDS;   // fbevents.js default
    const FBC_TTL = 90 * DAY_IN_SECONDS;   // fbevents.js default

    /** Set the missing ids on this response. Must run before any output. */
    public static function ensure(?string $vx, ?string $fbc = null): void {
        if (!TigerROI_Pixel_Cat::configured()) {
            return;
        }
        if ($vx !== null && preg_match('/^[a-f0-9]{64}$/', $vx) && ($_COOKIE[self::VX_COOKIE] ?? '') !== $vx) {
            self::set(self::VX_COOKIE, $vx, self::VX_TTL);
        }
        self::eid();
        if (!self::valid_fbp($_COOKIE[self::FBP_COOKIE] ?? '')) {
            self::set(self::FBP_COOKIE, self::mint_fbp(), self::FBP_TTL);
        }
        if ($fbc !== null && self::fbclid_of($fbc) !== null
            && self::fbclid_of($_COOKIE[self::FBC_COOKIE] ?? '') !== self::fbclid_of($fbc)) {
            // Kept when it already names this click (keeps the first hit's time, as VisitValue
            // does); replaced when it names another one, as fbevents.js does on a new fbclid.
            self::set(self::FBC_COOKIE, $fbc, self::FBC_TTL, self::registrable_domain());
        }
    }

    /** The fbclid an fbc value carries, or null when it is not one. */
    public static function fbclid_of($fbc): ?string {
        return (is_string($fbc) && preg_match('/^fb\.[0-9]\.[0-9]{10,16}\.([A-Za-z0-9_-]{1,500})(?:\.|$)/D', $fbc, $m)) ? $m[1] : null;
    }

    /**
     * The domain fbevents.js keeps _fbc on (the registrable one, hence "fb.1"), so ours replaces its
     * copy instead of sitting beside it: with two, the older is sent first and wins. '' = host-only.
     */
    public static function registrable_domain(?string $host = null): string {
        $h = strtolower(trim((string) ($host ?? wp_parse_url(home_url(), PHP_URL_HOST))));
        if ($h === '' || strpos($h, '.') === false || filter_var($h, FILTER_VALIDATE_IP)) {
            return '';
        }
        $l = explode('.', $h);
        $n = count($l);
        // two-letter ccTLDs sold under a generic second level (co.uk, com.au, com.pk ...)
        $keep = ($n >= 3 && strlen($l[$n - 1]) === 2 && in_array($l[$n - 2], ['co', 'com', 'net', 'org', 'gov', 'edu', 'ac'], true)) ? 3 : 2;
        return $n >= $keep ? implode('.', array_slice($l, -$keep)) : '';
    }

    /** The gate's hashed visitor id, or null when this browser never brought one. */
    public static function vx(): ?string {
        $v = $_COOKIE[self::VX_COOKIE] ?? '';
        return (is_string($v) && preg_match('/^[a-f0-9]{64}$/', $v)) ? $v : null;
    }

    /** Pixel Cat's id: the cookie when valid, else a fresh one set on this response. */
    public static function eid(): string {
        $v = $_COOKIE[self::EID_COOKIE] ?? '';
        if (is_string($v) && preg_match('/^[a-f0-9]{16,64}$/', $v)) {
            return $v;
        }
        try {
            $v = bin2hex(random_bytes(16));
        } catch (Exception $e) {
            $v = md5(uniqid('rbt', true));
        }
        self::set(self::EID_COOKIE, $v, self::EID_TTL);
        return $v;
    }

    public static function mint_fbp(): string {
        try {
            $r = random_int(1000000000, 2147483647);
        } catch (Exception $e) {
            $r = mt_rand(1000000000, 2147483647);
        }
        return 'fb.1.' . (int) round(microtime(true) * 1000) . '.' . $r;
    }

    public static function valid_fbp($v): bool {
        return is_string($v) && (bool) preg_match('/^fb\.[0-9]\.[0-9]{10,16}\.[0-9A-Za-z_-]{1,64}$/', $v);
    }

    /** Readable by page scripts on purpose: fbevents.js and lp.js read these from document.cookie. */
    private static function set(string $name, string $value, int $ttl, ?string $domain = null): void {
        $_COOKIE[$name] = $value;
        if (headers_sent()) {
            return;
        }
        setcookie($name, $value, [
            'expires'  => time() + $ttl,
            'path'     => defined('COOKIEPATH') && COOKIEPATH ? COOKIEPATH : '/',
            'domain'   => $domain ?? (defined('COOKIE_DOMAIN') ? (string) COOKIE_DOMAIN : ''),
            'secure'   => is_ssl(),
            'httponly' => false,
            'samesite' => 'Lax',
        ]);
    }
}