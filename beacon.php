<?php
/**
 * Visitor telemetry beacon — deliberately does NOT boot WordPress.
 *
 * ⛔ WHY THIS FILE EXISTS. The three visitor beacons (duration, show-ads, ad-click) are
 * plain column writes on one row of the logs table, keyed by primary key. Routed through
 * admin-ajax.php they each cost a full WordPress boot — wp-settings, every active plugin,
 * the theme, and this plugin's own 13-class bootstrap — before a single line of the
 * handler runs. Measured on the stylefemale origin 2026-09-02:
 *
 *   admin-ajax.php + full boot   ~119 ms of PHP
 *   bare wp-load.php              ~58 ms
 *   SHORTINIT (this file)          ~6 ms
 *
 * On that same box admin-ajax was 75-80% of ALL requests (121.785 in the 17:00Z hour of
 * 09-01, 34/s), of which 98.207 were duration pings alone. At ~119 ms each that is ~4,0
 * CPU-seconds per wall second on an 8-core machine — half the host, spent booting
 * WordPress to write an integer.
 *
 * SHORTINIT gives us $wpdb and the wp-config constants and stops before plugins and the
 * theme. That is everything these three writes need and nothing they don't.
 *
 * ⛔ The admin-ajax handlers in class-tigerroi-ajax.php MUST STAY. Pages rendered before
 * this file shipped still post to them, and so does any page served from a cache.
 *
 * ⚠ NOT obfuscated at build time, on purpose: yakpro-po rewrites string literals, and the
 * SQL and the salt lookup here are literals. There is no secret in this file to protect —
 * the HMAC key is read from wp-config at runtime.
 */

// Not a WordPress page: no theme, no plugins, no hooks.
define('SHORTINIT', true);

// wp-content/plugins/tigerroi/beacon.php -> plugins -> wp-content -> docroot
$tgr_wp_load = dirname(__DIR__, 3) . '/wp-load.php';
if (!is_readable($tgr_wp_load)) {
    http_response_code(500);
    exit;
}
require_once $tgr_wp_load;

/** @var wpdb $wpdb */
global $wpdb;
if (!isset($wpdb) || !is_object($wpdb)) {
    http_response_code(500);
    exit;
}

// Mirrors the constant in tigerroi.php. Defined again here because the plugin bootstrap
// that normally defines it is exactly what this file is avoiding.
if (!defined('TIGERROI_DB_PREFIX')) {
    define('TIGERROI_DB_PREFIX', 'tgrroi_');
}

/**
 * Per-row write token.
 *
 * ⛔ This closes a hole rather than adding one. The admin-ajax handlers take `id` straight
 * from the client with no nonce and no ownership check, so any visitor can rewrite
 * visit_duration, show_ads or ad_clicks on ANY log row by enumerating integers. Binding the
 * token to the row means a page can only write the visit it was rendered for.
 *
 * No expiry: the token authorises writes to one visit's own row, so a replay can only
 * rewrite numbers that visit already owned. An expiry would instead risk silently dropping
 * telemetry from any page held in a cache.
 */
function tgr_beacon_token($log_id)
{
    $key = defined('AUTH_SALT') && AUTH_SALT !== '' ? AUTH_SALT : (defined('NONCE_SALT') ? NONCE_SALT : '');
    if ($key === '') {
        return '';
    }
    return substr(hash_hmac('sha256', 'tgr-beacon|' . (int) $log_id, $key), 0, 16);
}

/**
 * Token for the pageview beacon (`a=f`).
 *
 * ⛔ PAIRED WITH TigerROI_Helpers::vi_beacon_token(). Change one, change the other.
 *
 * Signs the visitor token and arrival time as well as the row: this action does not write the
 * row, it sends a report to the gate, so the row token alone would not stop a visitor pointing
 * their pageview at another visitor's `vi` or backdating `ts`.
 */
function tgr_vi_token($log_id, $vi, $ts)
{
    $key = defined('AUTH_SALT') && AUTH_SALT !== '' ? AUTH_SALT : (defined('NONCE_SALT') ? NONCE_SALT : '');
    if ($key === '') {
        return '';
    }
    return substr(hash_hmac('sha256', 'tgr-vi|' . (int) $log_id . '|' . $vi . '|' . (int) $ts, $key), 0, 16);
}

/**
 * Gate base URL, as https://host with no trailing slash.
 *
 * ⛔ MIRRORS TigerROI_LandingManager::resolveViGateHost() — including the default host, which
 * the gate ties its visitor cookie to. The `tigerroi_vi_gate_host` filter is deliberately NOT
 * honoured here: SHORTINIT runs no plugins, so no filter could have been registered anyway, and
 * pretending otherwise would be worse than saying so.
 */
function tgr_vi_gate_host()
{
    $settings = get_option('tigerroi_settings', []);
    $host = is_array($settings) ? (string) ($settings['vi_gate_host'] ?? '') : '';

    $host = strtolower(trim($host));
    $host = preg_replace('#^https?://#', '', $host);
    $host = preg_replace('#[/:].*$#', '', (string) $host);

    if ($host === '' || !preg_match('/^(?=.{1,253}$)[a-z0-9]([a-z0-9-]*[a-z0-9])?(\.[a-z0-9]([a-z0-9-]*[a-z0-9])?)+$/', $host)) {
        return '';
    }

    return 'https://' . $host;
}

$tgr_action = isset($_POST['a']) ? (string) $_POST['a'] : '';
$tgr_id     = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$tgr_token  = isset($_POST['t']) ? (string) $_POST['t'] : '';

// Everything below answers 204 no matter what. The client is a sendBeacon that cannot read
// the response, and a talkative error page would only add bytes to 30 million requests.
http_response_code(204);
header_remove('Content-Type');

if ($tgr_id <= 0 || $tgr_action === '' || $tgr_token === '') {
    exit;
}

// `f` reports to the gate rather than writing the row, so it is signed over the row AND the
// two values it carries from the client. Every other action still writes its own row and keeps
// the row-only token unchanged.
$tgr_vi = isset($_POST['vi']) ? (string) $_POST['vi'] : '';
$tgr_ts = isset($_POST['ts']) ? (int) $_POST['ts'] : 0;

$tgr_expected = $tgr_action === 'f'
    ? tgr_vi_token($tgr_id, $tgr_vi, $tgr_ts)
    : tgr_beacon_token($tgr_id);

if ($tgr_expected === '' || !hash_equals($tgr_expected, $tgr_token)) {
    exit;
}

$tgr_table = $wpdb->prefix . TIGERROI_DB_PREFIX . 'logs';

switch ($tgr_action) {
    // Visit duration, in seconds. Every ping overwrites the same column, so only the last
    // value is ever read; the cap here just refuses nonsense.
    case 'd':
        $tgr_duration = isset($_POST['v']) ? (int) $_POST['v'] : 0;
        if ($tgr_duration < 1 || $tgr_duration > 86400) {
            exit;
        }
        $wpdb->update($tgr_table, ['visit_duration' => $tgr_duration], ['id' => $tgr_id], ['%d'], ['%d']);
        break;

    // Number of ad slots that actually rendered in the visitor's browser.
    case 's':
        $tgr_count = isset($_POST['v']) ? (int) $_POST['v'] : 0;
        if ($tgr_count < 0 || $tgr_count > 100) {
            exit;
        }
        $wpdb->update($tgr_table, ['show_ads' => $tgr_count], ['id' => $tgr_id], ['%d'], ['%d']);
        break;

    // Ad click. Increment, because the page can legitimately report more than one.
    case 'c':
        $wpdb->query(
            $wpdb->prepare("UPDATE `{$tgr_table}` SET `ad_clicks` = `ad_clicks` + 1 WHERE `id` = %d", $tgr_id)
        );
        break;

    // VISINT pageview: the browser fingerprinted itself, so tell the gate this visit actually
    // rendered. This is the fleet's origin-health signal — `arrival` says the gate handed the
    // visitor over, `pageview` says the origin got a page into the browser — so it must keep
    // going THROUGH the origin. Sending it browser-to-gate would be cheaper still and would
    // also destroy the only instrument that sees the origin fall over.
    //
    // ⚠ Reads the row instead of the `tgrroi_vi_` transient the admin-ajax handler uses.
    // Measured under SHORTINIT on the origin 2026-09-02: the first Redis call of the request
    // costs 19-46 ms to open (object cache init), while this row read is 0,34 ms — and MySQL
    // sits at 0,20 core while Redis is the contended resource.
    // ⚠ NO FINGERPRINT GUARD HERE. Until 2026-09-09 this read `if ($tgr_vi === '' || $tgr_fp === '')`,
    // which put the fleet's only origin-health signal behind jsdelivr, thumbmark and sendBeacon --
    // none of them the origin's. Measured over 11h of production (n=49.848 served visits), 1,15%
    // showed the page AND the ads but had the pageview discarded right here; 195 of the 206 in a
    // 6h sample carried an `ad_impression`.
    //
    // The `fingerprint` key must still be sent when empty: visitor-identity filters on
    // `payload ? 'fingerprint'`, so dropping the key drops that row's regdom/country/_fbp too.
    // tgr_vi_token() signs (log_id, vi, ts) and never covered fp, so nothing here loosens auth.
    case 'f':
        $tgr_fp = isset($_POST['fp']) ? (string) $_POST['fp'] : '';
        if ($tgr_vi === '') {
            exit;
        }

        // Why this beacon fired: 'tm' fingerprint obtained, 'timeout' the CDN chain never finished,
        // 'hide' the visitor left first, 'err' import or get() rejected. A jsdelivr outage now
        // reads as a rise in fp_src='err' instead of as every domain reporting ORIGIN LP ROBOH.
        $tgr_fs = isset($_POST['fs']) ? preg_replace('/[^a-z]/', '', (string) $_POST['fs']) : '';

        $tgr_row = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT `slug`, `status`, `ip_address`, `country_code` FROM `{$tgr_table}` WHERE `id` = %d",
                $tgr_id
            ),
            ARRAY_A
        );
        if (!$tgr_row) {
            exit;
        }

        $tgr_body = json_encode([
            'source'  => 'php',
            'kind'    => 'pageview',
            'payload' => [
                'slug'        => $tgr_row['slug'],
                'status'      => $tgr_row['status'],
                'ip'          => $tgr_row['ip_address'],
                'country'     => $tgr_row['country_code'],
                'domain'      => strtolower(preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? ''))),
                'fingerprint' => $tgr_fp,
                'fp_src'      => $tgr_fs,
                'cookies'     => $_COOKIE,
                'ts'          => $tgr_ts,
                'ts_sent'     => (int) round(microtime(true) * 1000),
            ],
        ]);

        // The visitor's connection is already answered (204 above), so nothing here is on the
        // page's critical path — but the worker is, so the timeouts are short and deliberate.
        $gate_host = tgr_vi_gate_host();
        if (!empty($gate_host)) {
            $tgr_ch = curl_init($gate_host . '/cb/' . rawurlencode($tgr_vi));
            curl_setopt_array($tgr_ch, [
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $tgr_body,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 2,
                CURLOPT_TIMEOUT        => 3,
                CURLOPT_FOLLOWLOCATION => false,
            ]);
            curl_exec($tgr_ch);
            curl_close($tgr_ch);
        }
        break;
}

exit;
