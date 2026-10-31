<?php

/**
 * Handles Facebook Hybrid Tracking: Browser Pixel + Server-Side Conversions API (CAPI).
 *
 * Supports multiple Pixel configurations (each with Pixel ID, API Token, Test Code)
 * AND multiple independent Event Rules (each with its own event name + trigger).
 *
 * Deduplication strategy (Meta best practices):
 *   1. Browser and CAPI send the SAME number of events wherever the server can be sure
 *      the browser event will fire (PageView + page_visit / matching exact_url rules).
 *   2. Every event carries an event_id. The SAME event_id is used on the browser
 *      (fbq eventID) and the server (CAPI event_id) — this is the primary dedup key.
 *   3. One external_id on BOTH browser (advanced matching) and server: sha256 of the gate's
 *      visitor id (`_tgr_vx`, TigerROI_Identity), the same value VisitValue sends. fbevents.js
 *      passes a 64-hex value through unhashed and CAPI sends it as is, so both sides match.
 *      Without it the browser falls back to `_tgr_eid`, which fbevents.js HASHES; CAPI therefore
 *      sends sha256(eid) too, plus the raw eid it sent before 0.4.72 so Meta links old to new.
 *   4. CAPI responses are logged when a Test Code is configured or TIGERROI_DEBUG is on,
 *      so silent delivery failures (the usual cause of a 0% dedup rate) become visible.
 */
class TigerROI_Pixel_Cat {

    /** Meta standard events selectable per rule. */
    const ALLOWED_EVENTS = [
        'PageView', 'ViewContent', 'Lead', 'Purchase',
        'AddToCart', 'CompleteRegistration', 'Contact', 'Search',
        'InitiateCheckout', 'AddPaymentInfo', 'Subscribe',
    ];

    const EXTERNAL_ID_COOKIE = '_tgr_eid';

    private $settings;
    private $pixels;
    private $rules;               // normalised array of ['event','trigger','trigger_value']
    private $external_id;         // stable per-visitor raw id (shared browser + server)
    private $vx;                  // sha256(gate vid), 64 hex, or null (TigerROI_Identity::vx)
    private $event_id_pageview;   // dedicated event_id for the base PageView
    private $pv_gate_ts;          // when this page was rendered; signed with the event_id
    private $pv_gate_pid = 0;     // the post the page rendered; signed too, so the gate pass can rebuild content_*
    private $rule_event_ids = []; // rule index => dedicated event_id
    private $custom_data = [];    // content_* params derived from the current post (shared browser + server)
    private $pixel_printed = false; // inject_browser_pixel() ran for this response (wp_head OR tigerroi_lp_head)
    private $source_url = '';     // page the event belongs to; '' means "the current request url"

    public function __construct() {
        $this->settings = $this->load_settings();

        if (empty($this->settings['is_active'])) {
            return;
        }

        $this->pixels = $this->resolve_pixels();
        $this->rules  = $this->resolve_rules();

        if (empty($this->pixels)) {
            return;
        }

        // ⛔⛔⛔ TWO MORE HOOKS, FOR THE PAGE THE PAID VISITOR ACTUALLY SEES. Found 2026-09-21 after
        // three gate releases: the PAID landing never had this pixel at all. The landing manager
        // renders the display template at template_redirect priority 1 and exit()s; init_tracking
        // at the default 10 never ran there, and the display templates print their own <head>
        // without wp_head(), so inject_browser_pixel never ran there either. Every browser event,
        // every render-time CAPI event and every gate release only ever reached the theme's
        // article pages -- the paid landing sent NOTHING, and Meta's landing page view for our
        // clicks was being derived from the worker's VisitValue CAPI event two hours later.
        // Measured: LPV per click did not move through any gate change, and the pixel's PageView
        // never exceeded ~20 % of VisitValue. So the landing manager announces the render it is
        // about to do, before any output (tigerroi_lp_before_render: ids minted, after-response
        // hook registered), and the display templates print the pixel through tigerroi_lp_head
        // from header-script.php, which every one of them includes. ⛔ NOT template_redirect at
        // priority 0: that would also run on the pass route's 302 hop and, with the gate off,
        // send a CAPI PageView for a response no visitor ever saw.
        // ⛔ Both landing hooks run only when the gate is on for THIS visit (stored or `_rc`): with the
        // gate off the paid landing stays exactly as 0.4.74 served it, no pixel and no CAPI.
        add_action('template_redirect', array($this, 'init_tracking'));
        add_action('tigerroi_lp_before_render', array($this, 'init_tracking_landing'));
        add_action('wp_head', array($this, 'inject_browser_pixel'), 1);
        add_action('tigerroi_lp_head', array($this, 'inject_browser_pixel_landing'), 1);
        // The gate's CAPI recovery is answered by THIS object: it already holds the resolved
        // pixels and their tokens, and re-resolving them in the API class would be a second
        // copy of that logic with its own way of going stale.
        add_action('rest_api_init', array($this, 'register_pv_gate_route'));
    }

    /** The paid landing's init: only behind the gate. */
    public function init_tracking_landing() {
        if ($this->pv_gate() === 'off') {
            return;
        }
        $this->init_tracking();
    }

    /** The paid landing's pixel: only behind the gate. */
    public function inject_browser_pixel_landing() {
        if ($this->pv_gate() === 'off') {
            return;
        }
        $this->inject_browser_pixel();
    }

    /** Whether this host has an active pixel, without constructing the tracker. */
    public static function configured(): bool {
        $s = get_option('tigerroi_pixel_cat_settings', null);
        if ($s === null) {
            $s = get_option('ntb_pixel_cat_settings', []);
        }
        if (!is_array($s) || empty($s['is_active'])) {
            return false;
        }
        if (!empty($s['pixels']) && is_array($s['pixels'])) {
            foreach ($s['pixels'] as $p) {
                if (!empty($p['pixel_id'])) {
                    return true;
                }
            }
            return false;
        }
        return !empty($s['pixel_id']);
    }

    /**
     * Loads settings, migrating from old ntb_pixel_cat_settings key if needed.
     */
    private function load_settings(): array {
        $settings = get_option('tigerroi_pixel_cat_settings', null);

        if ($settings === null) {
            $old = get_option('ntb_pixel_cat_settings', []);
            if (!empty($old)) {
                update_option('tigerroi_pixel_cat_settings', $old);
                delete_option('ntb_pixel_cat_settings');
            }
            return is_array($old) ? $old : [];
        }

        return is_array($settings) ? $settings : [];
    }

    /**
     * Returns a normalised array of pixel configs.
     * Handles the new multi-pixel format and the old single-pixel format.
     */
    private function resolve_pixels() {
        if (!empty($this->settings['pixels']) && is_array($this->settings['pixels'])) {
            return array_values(array_filter($this->settings['pixels'], function($p) {
                return !empty($p['pixel_id']);
            }));
        }

        if (!empty($this->settings['pixel_id'])) {
            return [[
                'pixel_id'  => $this->settings['pixel_id'],
                'api_token' => $this->settings['api_token'] ?? '',
                'test_code' => $this->settings['test_code'] ?? '',
            ]];
        }

        return [];
    }

    /**
     * Returns a normalised array of event rules.
     *
     * New format: settings['rules'] = [ ['event','trigger','trigger_value'], ... ].
     * Legacy fallback: a single rule synthesised from settings['event'/'trigger'/'trigger_value'].
     * Rules whose event is not a known Meta standard event are dropped.
     */
    private function resolve_rules(): array {
        $raw = [];

        if (!empty($this->settings['rules']) && is_array($this->settings['rules'])) {
            $raw = $this->settings['rules'];
        } elseif (!empty($this->settings['event'])) {
            $raw = [[
                'event'         => $this->settings['event'],
                'trigger'       => $this->settings['trigger'] ?? 'page_visit',
                'trigger_value' => $this->settings['trigger_value'] ?? '',
            ]];
        }

        $rules = [];
        foreach ($raw as $r) {
            $event = $r['event'] ?? '';
            if (!in_array($event, self::ALLOWED_EVENTS, true)) {
                continue;
            }
            $rules[] = [
                'event'         => $event,
                'trigger'       => $r['trigger'] ?? 'page_visit',
                'trigger_value' => $r['trigger_value'] ?? '',
            ];
        }

        return $rules;
    }

    /**
     * Generate event IDs and fire CAPI events.
     *
     * The base PageView is always mirrored (browser auto-fires it; server sends the twin).
     * For each configured rule, CAPI mirrors the event ONLY when the server can be certain
     * the browser event will fire (page_visit, or exact_url that matches the current URL).
     * Delay / scroll / click / hover triggers are browser-only — firing them server-side
     * speculatively would over-report when visitors bounce before the trigger condition.
     */
    public function init_tracking() {
        if (!$this->should_load_pixel()) {
            return;
        }
        // Reached from template_redirect on theme pages and from tigerroi_lp_before_render on
        // the paid landing; the ids are minted once per response whichever fires first.
        if (!empty($this->event_id_pageview)) {
            return;
        }

        // The ids stay HERE, before any output: eid() may set a cookie, and the browser snippet
        // printed later in wp_head reads the same event_ids. Only the sending moves.
        $this->external_id       = $this->get_external_id();
        $this->vx                = TigerROI_Identity::vx();
        $this->custom_data       = $this->build_custom_data();
        $this->event_id_pageview = $this->generate_event_id('pv');
        $this->pv_gate_ts        = time();
        $this->pv_gate_pid       = is_singular() ? (int) get_queried_object_id() : 0;

        foreach ($this->rules as $i => $rule) {
            // ⛔ Behind the gate every rule id is DERIVED from the PageView id, not drawn fresh:
            // the gate pass carries one signed id, and the server must be able to name the twin of
            // every browser event from it alone. Random ids would have to travel in the beacon and
            // be signed one by one. See pv_gate_rule_eid().
            $this->rule_event_ids[$i] = $this->pv_gate() === 'off'
                ? $this->generate_event_id('ev')
                : self::pv_gate_rule_eid($this->event_id_pageview, $i);
        }

        // ⛔ CAPI GOES OUT AFTER THE RESPONSE, NOT HERE. wp_remote_post 'blocking' => false is not
        // fire-and-forget: WordPress's curl transport waits for Meta's answer up to the timeout. Sent
        // here it sat in front of the first byte of every page on a Pixel Cat host, once per event
        // per pixel. Measured from the same datacenter 2026-09-20, article pages vs a host without
        // Pixel Cat on the same server: +282/+314 ms (one pixel, two events), +845 ms (two pixels).
        // Nothing to send (no pixel has a token): no hook, so the response is left alone.
        foreach ($this->pixels as $pixel) {
            if (!empty($pixel['api_token'])) {
                // Last, after wp_ob_end_flush_all (priority 1) and every other shutdown callback
                // that may still print: output after the request is finished is discarded.
                add_action('shutdown', array($this, 'send_capi_after_response'), PHP_INT_MAX);
                break;
            }
        }
    }

    /**
     * @internal shutdown callback registered by init_tracking().
     *
     * FPM / LiteSpeed finish the visitor's response first. Without either (mod_php) the page is
     * pushed out with flush(), so CAPI no longer holds the first byte; the connection itself stays
     * open until CAPI returns there. Same payloads, same event_ids, same timeout as before.
     */
    public function send_capi_after_response(): void {
        if (function_exists('fastcgi_finish_request')) {
            @fastcgi_finish_request();
        } elseif (function_exists('litespeed_finish_request')) {
            @litespeed_finish_request();
        } else {
            while (ob_get_level() > 0 && @ob_end_flush()) {
            }
            @flush();
        }
        $this->send_capi_all();
    }

    private function send_capi_all(): void {
        foreach ($this->pixels as $pixel) {
            if (empty($pixel['api_token'])) {
                continue;
            }

            // ⛔⛔⛔ WITH THE GATE ON, THE SERVER SENDS NOTHING AT RENDER TIME. NOTHING.
            //
            // The first gate held only PageView here and let the rule events (ViewContent on this
            // fleet) go out as before. Measured 2026-09-21: Meta's landing-page-view count did not
            // move at all when the gate cut PageView by 77 % -- LPV per click 0.647 -> 0.645 --
            // because Meta credits the landing from ANY pixel event on the destination (PageView,
            // PixelInitialized or ViewContent; that rule is Meta's). A ViewContent sent from here
            // for every bounce IS the landing page view, just under another name. So a gate that
            // holds one event and releases the rest is not a gate; it is a delay on one column of
            // a report. Every event this request would have sent now waits for the gate pass and
            // goes out from handle_pv_gate_passed(), with the same ids, so Meta still deduplicates.
            // The value events (VisitValue, Purchase) never came from here; they come from the
            // worker with full identity and are untouched.
            if ($this->pv_gate() !== 'off') {
                return;
            }
            $this->send_capi_event($pixel, 'PageView', $this->event_id_pageview);

            foreach ($this->rules as $i => $rule) {
                // 'PageView' rules are already covered by the base PageView above.
                if ($rule['event'] === 'PageView') {
                    continue;
                }
                if ($this->server_can_confirm($rule)) {
                    $this->send_capi_event($pixel, $rule['event'], $this->rule_event_ids[$i], $this->custom_data);
                }
            }
        }
    }

    /**
     * The landing-view gate: which engagement condition PageView waits for.
     *
     * ⛔ WHY THIS EXISTS AND WHY IT IS ON *PageView* SPECIFICALLY -- 2026-09-21.
     *
     * Meta's "Landing Page View" is not an event we send. It is a metric Meta DERIVES from the
     * PageView that fires on the destination after an ad click, and the rule is Meta's -- it is not
     * editable. The only thing we control is when PageView exists at all. So gating PageView is
     * the only way to change what LANDING_PAGE_VIEWS optimisation actually chases.
     *
     * Measured over 539,928 ad visits in 12 hours before this was built (dwell from request_loads,
     * renders from request_ad_renders, value from vv_event):
     *
     *   gate              fires on   avg value   share of ALL value captured
     *   (none, today)       100%        39.4              100%
     *   stay >= 3s          70.6%       53.0               95.0%
     *   stay >= 10s         65.7%       54.5               90.9%
     *   stay >= 30s         45.5%       52.6               60.7%   <- WORSE on both axes
     *   >= 1 ad rendered    64.0%       58.4               94.8%   <- best
     *
     * Two things that table settles. A rendered ad is the strongest gate we can observe from the
     * page, and pushing dwell harder BACKFIRES: past ~10s the surviving visits are not worth more,
     * they are merely fewer, and 30s throws away 39% of the value to buy nothing.
     *
     * @return string 'off'|'render'|'dwell3'|'dwell10'
     */
    private function pv_gate(): string {
        $g = $this->gate_setting('pv_gate') ?? 'off';
        return in_array($g, self::pv_gate_modes(), true) ? $g : 'off';
    }

    /** A gate setting for this visit: the `_rc` override (layer 'p') over the stored option. */
    private function gate_setting(string $key) {
        $o = class_exists('TigerROI_Overrides') ? TigerROI_Overrides::pixel_overrides() : [];
        return array_key_exists($key, $o) ? $o[$key] : ($this->settings[$key] ?? null);
    }

    /**
     * Milliseconds of VISIBLE dwell after which PageView fires anyway.
     *
     * ⛔ In 'render' mode this is a FALLBACK, not the gate, and it is not optional: about one page
     * load in six carries no gpt.js at all (ASN-dependent). Without a fallback those visitors could
     * never produce a PageView, the arm's landing-page-view count would collapse toward zero, and
     * Meta would read that as an ad that does not work rather than a page that never reported.
     * A silent blackout is a worse failure than a slightly loose gate.
     */
    private function pv_gate_ms(): int {
        switch ($this->pv_gate()) {
            case 'dwell3':
            case 'render_dwell3':
                return 3000;
            case 'dwell10':
                return 10000;
            default:
                $s = (int) ($this->gate_setting('pv_gate_fallback') ?? 15);
                return max(3, min(120, $s)) * 1000;
        }
    }

    /**
     * Visible dwell after which a REQUIRED render stops being required.
     *
     * ⛔ A required signal that can never arrive is a signal that loses the visit forever. About
     * one load in six never receives gpt.js at all (blocked, or the ASN never reaches Google), so
     * a visitor who genuinely read the page would be dropped for a reason that has nothing to do
     * with engagement -- the opposite of what this gate is for. After this much visible dwell the
     * render requirement is released and the gate opens on dwell alone.
     */
    private function pv_gate_cap_ms(): int {
        // ⛔⛔ NO RELEASE IN render_dwell3 (beta.10). Measured 2026-09-21 on brands, first 2,012 gated
        // fires on the paid landing: 316 fired on the cap ('c'), and 265 of those (84 %) had rendered
        // NO in-page impression by the worker's count and were worth 1 IDR on average -- half of them
        // stayed 2+ minutes on a page that never showed an ad. The "one load in six" the cap was
        // written for is exactly that population: no gpt.js, no ad, no revenue. Releasing the render
        // requirement told Meta those were landing page views, 13.6 % of everything the browser
        // pixel said, all of it worthless, and it is the signal OPT-LPV2 learns from. The worker's
        // VisitValue gate never releases (n_imps_inpage >= 1 AND active_s >= 3), so the two halves
        // now say the same thing. A rendered-but-unreported visit is not lost: the worker still sends
        // its VisitValue event with event_time = the click, and Meta books the view from that.
        if ($this->pv_gate() === 'render_dwell3') {
            return 0;
        }
        $s = (int) ($this->gate_setting('pv_gate_fallback') ?? 15);
        $cap = max(3, min(120, $s)) * 1000;
        // Never at or below the dwell the mode already demands, or it would release the render
        // requirement in the same tick the dwell passes and the AND would mean nothing.
        return max($cap, $this->pv_gate_ms() + 1000);
    }

    /**
     * Signature proving this site issued $eid for a gated PageView on this page render.
     *
     * ⛔ WITHOUT THIS the recovery endpoint books a landing page view for any event_id anyone
     * posts. The id is uniqid() at render time so the server cannot re-derive it later -- it is
     * signed instead, with the site's own salts, and only an id this site issued verifies.
     */
    /**
     * Every gate mode this build can actually serve.
     *
     * ⛔ THIS LIST IS THE ONE. It used to be written out separately in pv_gate(), in the admin view
     * and TWICE in the management API, and on 2026-09-21 that drift turned the gate OFF on a live
     * host: the API did not know `render_dwell3`, and its whitelist falls back to 'off', so asking
     * for a mode the host could not serve silently disarmed a running experiment. Anything that
     * validates a mode reads it from here.
     */
    public static function pv_gate_modes(): array {
        return array('render', 'dwell3', 'dwell10', 'render_dwell3');
    }

    // The mode is signed too: a gate switched on by `_rc` is not in the stored settings, and the
    // pass arrives on a second request that carries no `_rc`. '' = a pass printed before 0.4.75.
    public static function pv_gate_sig(string $eid, int $ts, int $pid = 0, string $mode = ''): string {
        return wp_hash('tgr_pv_gate|' . $eid . '|' . $ts . '|' . $pid . ($mode === '' ? '' : '|' . $mode));
    }

    /**
     * The event_id of rule $i on the page whose PageView id is $eid. Deterministic on purpose: the
     * browser prints it into fbq() and the gate-pass handler recomputes it for the CAPI twin, so
     * the two agree without the id ever travelling. Not a secret -- an event_id is a dedup key,
     * and the pass itself is what the signature protects.
     */
    public static function pv_gate_rule_eid(string $eid, int $i): string {
        return 'ev_' . substr(hash('sha256', 'tgr_pv_gate_rule|' . $eid . '|' . $i), 0, 24);
    }

    /**
     * How long a signed gate pass stays acceptable.
     *
     * ⛔ THE SIGNATURE ALONE DOES NOT STOP REPLAY. It proves the id is ours; it does not stop the
     * visitor who holds one valid (eid, sig) from posting it a thousand times, and each post costs
     * us a PHP worker and a blocking call to Meta. Meta deduplicates on event_id so no data is
     * corrupted, but the work is real and this origin is already known to shed pages under load.
     * Binding the signature to a timestamp bounds that to one short window, statelessly -- a
     * single-use check would need a write per gate pass, which on a host whose object-cache drop-in
     * can be missing means a DATABASE write per landing, and the cure would cost more than the
     * disease. The gate opens seconds to a minute after load, so ten minutes is generous.
     */
    const PV_GATE_TTL = 600;

    /** @internal rest_api_init callback registered by the constructor. */
    public function register_pv_gate_route() {
        register_rest_route('tigerroi/v1', '/pv-gate-passed', array(
            'methods'             => 'POST',
            'callback'            => array($this, 'handle_pv_gate_passed'),
            // Visitors call this, not operators: the signature is the authorisation.
            'permission_callback' => '__return_true',
        ));
    }

    /**
     * The browser reporting that the landing view gate opened.
     *
     * ⭐ WHY THIS EXISTS. With the gate on, the server cannot send PageView while rendering the
     * page -- at that moment it does not know whether the visitor will engage -- so the CAPI twin
     * was simply dropped, and a gated PageView became browser-only. That is a real loss: no
     * recovery for blocked or restricted browsers, and a weaker match than the server can manage.
     * The browser knows the instant the gate opens, so it tells us, and we send the twin with full
     * identity. Same event_id as the browser's, so Meta deduplicates rather than double-counts.
     */
    public function handle_pv_gate_passed(WP_REST_Request $request) {
        $mode = (string) $request->get_param('m');
        if ($mode === '' && $this->pv_gate() === 'off') {
            // Gate off means the browser and CAPI already fired PageView unconditionally.
            return new WP_REST_Response(array('success' => true, 'sent' => 0), 200);
        }
        if ($mode !== '' && !in_array($mode, self::pv_gate_modes(), true)) {
            return new WP_REST_Response(array('success' => false), 403);
        }
        $eid = (string) $request->get_param('eid');
        $sig = (string) $request->get_param('sig');
        $ts  = (int) $request->get_param('ts');
        $pid = (int) $request->get_param('pid');
        $age = time() - $ts;
        // ⛔ Check freshness BEFORE the hash so a flood of stale replays is refused on an integer
        // compare rather than a hash, and never reaches the call to Meta.
        if ($ts <= 0 || $age > self::PV_GATE_TTL || $age < -60) {
            return new WP_REST_Response(array('success' => false, 'error' => 'stale'), 403);
        }
        if ($eid === '' || $sig === '' || !hash_equals(self::pv_gate_sig($eid, $ts, $pid, $mode), $sig)) {
            return new WP_REST_Response(array('success' => false), 403);
        }
        // Identity comes from the visitor's cookies, which this request carries exactly as the
        // page render did -- so the twin matches on the same person. The content_* params come
        // from the signed post id: this request has no queried object of its own.
        $this->external_id = $this->get_external_id();
        $this->vx          = TigerROI_Identity::vx();
        $this->custom_data = $pid > 0 ? $this->custom_data_for_post($pid) : [];
        // The permalink comes from the SIGNED post id, so a caller cannot point our events at a
        // url it chose. Empty permalink (post gone) falls back to the current url, as before.
        $this->source_url  = $pid > 0 ? (string) get_permalink($pid) : '';
        $sent = 0;
        foreach ($this->pixels as $pixel) {
            if (empty($pixel['api_token'])) {
                continue;
            }
            $this->send_capi_event($pixel, 'PageView', $eid);
            $sent++;
            // Every rule the render would have mirrored, now that the visit has earned it. Only
            // 'page_visit' can be confirmed from here: server_can_confirm() compares exact_url
            // against the CURRENT url, and the current url is this endpoint. Those stay
            // browser-only behind the gate, as every non-page_visit trigger already was.
            foreach ($this->rules as $i => $rule) {
                if ($rule['event'] === 'PageView' || $rule['trigger'] !== 'page_visit') {
                    continue;
                }
                $this->send_capi_event($pixel, $rule['event'], self::pv_gate_rule_eid($eid, $i), $this->custom_data);
                $sent++;
            }
        }
        return new WP_REST_Response(array('success' => true, 'sent' => $sent), 200);
    }

    /**
     * Whether the server can be certain a rule's browser event will fire on this request.
     */
    private function server_can_confirm(array $rule): bool {
        switch ($rule['trigger']) {
            case 'page_visit':
                return true;
            case 'exact_url':
                $target  = rtrim($rule['trigger_value'] ?? '', '/');
                $current = rtrim(home_url(add_query_arg(null, null)), '/');
                return ($target !== '' && $current === $target);
            default:
                return false;
        }
    }

    /**
     * Builds the content_* custom_data derived from the current post/page, mirroring what
     * catalog-aware pixel plugins send for ViewContent (content_ids, content_type,
     * content_name, content_category). Returns [] on non-singular views.
     * The same array is sent to the browser (fbq params) and the server (CAPI custom_data).
     */
    private function build_custom_data(): array {
        if (!is_singular()) {
            return [];
        }

        $post_id = get_queried_object_id();
        if (!$post_id) {
            return [];
        }
        return $this->custom_data_for_post((int) $post_id);
    }

    /** The content_* params for a given post; the gate-pass handler has no queried object. */
    private function custom_data_for_post(int $post_id): array {
        if ($post_id <= 0 || !get_post($post_id)) {
            return [];
        }

        $data = [
            'content_ids'  => [(string) $post_id],
            'content_type' => 'product',
            'content_name' => html_entity_decode(wp_strip_all_tags(get_the_title($post_id)), ENT_QUOTES, 'UTF-8'),
        ];

        // Categories (posts only) → comma-separated names
        $cats = get_the_category($post_id);
        if (!empty($cats) && !is_wp_error($cats)) {
            $names = array_filter(wp_list_pluck($cats, 'name'));
            if (!empty($names)) {
                $data['content_category'] = implode(', ', $names);
            }
        }

        /**
         * Filter the content parameters before they are sent to the browser + CAPI.
         * Use this to inject a real product ID, value, currency, etc.
         *
         * @param array $data    The content_* parameters.
         * @param int   $post_id The current post/page ID.
         */
        return (array) apply_filters('tigerroi_pixel_custom_data', $data, $post_id);
    }

    /**
     * uniqid()-based event_id, shared between the browser fbq eventID and the CAPI event_id.
     * Generated once per request in init_tracking() and read again in inject_browser_pixel()
     * on the same object instance, guaranteeing both sides use an identical value.
     */
    private function generate_event_id(string $prefix): string {
        return uniqid($prefix . '_', true);
    }

    /**
     * Returns a stable per-visitor external_id, persisted in a first-party cookie.
     * The same raw value is emitted to the browser (advanced matching) and the server
     * (user_data.external_id) so Meta can match them as a secondary dedup key.
     */
    private function get_external_id(): string {
        return TigerROI_Identity::eid();
    }

    /**
     * Determines if Pixel/CAPI should run on the current page
     */
    private function should_load_pixel() {
        $target_type    = $this->settings['pages'] ?? 'all';
        $target_ids_raw = $this->settings['target_ids'] ?? '';

        $ids = [];
        if (!empty($target_ids_raw)) {
            $ids = array_map('intval', array_map('trim', explode(',', $target_ids_raw)));
        }

        switch ($target_type) {
            case 'front_page':        return is_front_page() || is_home();
            case 'blog_page':         return is_home();
            case 'specific_posts':    return is_single($ids);
            case 'specific_pages':    return is_page($ids);
            case 'specific_category': return is_category($ids) || (is_single() && has_category($ids));
            case 'specific_tag':      return is_tag($ids) || (is_single() && has_tag($ids));
            case 'all': default:      return true;
        }
    }

    /**
     * Sends a single Server-Side Conversions API event.
     * Graph API v26.0 — latest version (released 29 Jul 2026).
     * client_ip_address, client_user_agent, fbp and fbc are sent raw (not hashed) per Meta spec.
     * external_id is sent as sha256 (Meta does not hash CAPI values; fbevents.js does hash the browser's).
     */
    private function send_capi_event(array $pixel, string $event_name, string $event_id, array $custom_data = []) {
        $pixel_id  = $pixel['pixel_id'];
        $token     = $pixel['api_token'];
        $test_code = $pixel['test_code'] ?? '';

        // Use centralised IP detection (handles CF, X-Forwarded-For, etc.)
        $ip = TigerROI_Helpers::getRealIpAddr();

        $user_data = [
            'client_user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
        ];

        // Only send client_ip_address when it is a real PUBLIC IP. A private/reserved/shared
        // proxy IP (or the 0.0.0.0 fallback) is what triggers Meta's "IP associated with
        // multiple users" error, so we omit it rather than poison attribution — external_id,
        // fbp and fbc still carry the match.
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            $user_data['client_ip_address'] = $ip;
        }

        // external_id: the unified id first, then eid as the browser hashes it, then the raw eid
        // earlier releases sent (transition, so Meta links the old id to the new one).
        $ext = [];
        if (!empty($this->vx)) {
            $ext[] = $this->vx;
        }
        if (!empty($this->external_id)) {
            $eid   = strtolower(trim($this->external_id));
            $ext[] = hash('sha256', $eid);
            $ext[] = $eid;
        }
        if (!empty($ext)) {
            $user_data['external_id'] = $ext;
        }

        // fbp — raw cookie value, never hashed
        if (!empty($_COOKIE['_fbp'])) {
            $user_data['fbp'] = sanitize_text_field($_COOKIE['_fbp']);
        }

        // fbc — a fbclid on THIS request is the click that brought the visitor and wins over a
        // cookie left by an earlier one (fbevents.js applies the same precedence).
        if (!empty($_GET['fbclid'])) {
            // Format: fb.{subdomainIndex}.{creationTimeMs}.{fbclid}
            $user_data['fbc'] = 'fb.1.' . round(microtime(true) * 1000) . '.' . sanitize_text_field($_GET['fbclid']);
        } elseif (!empty($_COOKIE['_fbc'])) {
            $user_data['fbc'] = sanitize_text_field($_COOKIE['_fbc']);
        }

        $event = [
            'event_name'       => $event_name,
            'event_time'       => time(),
            'event_id'         => $event_id,
            // ⭐ THE GATE PASS ARRIVES ON A REST ROUTE, AND THE ROUTE IS NOT THE PAGE.
            //    handle_pv_gate_passed() is a second request to /wp-json/tigerroi/v1/pv-gate-passed,
            //    so the current url is that endpoint — and the server twin of a deduplicated pair was
            //    reporting the endpoint while the browser twin reported the article. Meta's 24-hour
            //    activity sample on 2026-09-21 showed 86 of 100 PageViews sourced at the route.
            //    The signed post id carries the real page, so the twins agree again.
            'event_source_url' => $this->source_url !== '' ? $this->source_url : home_url(add_query_arg(null, null)),
            'action_source'    => 'website',
            'user_data'        => $user_data,
        ];

        // content_* params (ViewContent etc.) — matches the browser fbq params for this event
        if (!empty($custom_data)) {
            $event['custom_data'] = $custom_data;
        }

        $payload = ['data' => [$event]];

        if (!empty($test_code)) {
            $payload['test_event_code'] = $test_code;
        }

        $url = "https://graph.facebook.com/v26.0/{$pixel_id}/events?access_token={$token}";

        // Block and log the response only when debug mode is explicitly on.
        //
        // ⛔ A configured Test Code MUST NOT imply blocking. It is a payload field, and one left
        // behind after QA is invisible — but it pinned a php-fpm worker for the whole Facebook
        // round-trip on every render. Measured 2026-09-01: 4 of 9 hosts had a test code set,
        // 67.487 blocking round-trips at ~40 ms RTT. That burns almost no CPU, which is exactly
        // why it hid: it inflates the worker pool and turns overload into queueing.
        $debug = (defined('TIGERROI_DEBUG') && TIGERROI_DEBUG);

        $response = wp_remote_post($url, [
            'body'     => json_encode($payload),
            'headers'  => ['Content-Type' => 'application/json'],
            'blocking' => $debug,
            'timeout'  => $debug ? 10 : 1,
        ]);

        if ($debug) {
            $this->log_capi_response($pixel_id, $event_name, $event_id, $response);
        }
    }

    /**
     * Logs a CAPI response (or transport error) to the PHP error log for diagnosis.
     */
    private function log_capi_response($pixel_id, $event_name, $event_id, $response) {
        if (is_wp_error($response)) {
            error_log(sprintf(
                '[eslightads.id Pixel] CAPI %s (pixel %s, id %s) transport error: %s',
                $event_name, $pixel_id, $event_id, $response->get_error_message()
            ));
            return;
        }

        $code = wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);
        error_log(sprintf(
            '[eslightads.id Pixel] CAPI %s (pixel %s, id %s) HTTP %s: %s',
            $event_name, $pixel_id, $event_id, $code, $body
        ));
    }

    /**
     * Outputs the Browser-Side JavaScript for all configured pixels and rules.
     *
     * Every fbq() call includes its dedicated eventID so Facebook can match and
     * deduplicate against the corresponding CAPI event. external_id is passed at init
     * for advanced matching. fbq('track') fires to all initialised pixels.
     */
    public function inject_browser_pixel() {
        if (!$this->should_load_pixel()) {
            return;
        }
        // Two hooks can reach here (wp_head on theme pages, tigerroi_lp_head on the display
        // templates); the pixel is printed once per response whichever fires first.
        // Gate off: exactly 0.4.74 -- printed on every wp_head, with or without ids (a skeleton
        // landing calls wp_head before init_tracking and still got its ungated pixel).
        $gated = $this->pv_gate() !== 'off';
        if ($gated && $this->pixel_printed) {
            return;
        }
        // ⛔ NO IDS, NO PIXEL, AND SAY SO. A pixel printed with an empty event id would sign an
        // empty gate pass that the route refuses -- a visit silently lost. init_tracking runs
        // before any template (template_redirect, or tigerroi_lp_before_render on the paid
        // landing); if it did not, an HTML comment is the trace that the pixel was skipped.
        if ($gated && empty($this->event_id_pageview)) {
            echo "<!-- tgr-pixel: no ids (init_tracking did not run) -->\n";
            return;
        }
        $this->pixel_printed = true;

        $event_id_pageview = esc_js($this->event_id_pageview ?? '');
        // The unified id when present (64 hex: fbevents.js sends it unhashed, equal to CAPI's
        // first external_id); else the eid, which fbevents.js hashes to CAPI's second one.
        $external_id_js    = esc_js($this->vx ?: ($this->external_id ?? ''));

        $pixel_ids_js  = [];
        $noscript_tags = '';
        foreach ($this->pixels as $pixel) {
            $pid            = esc_js($pixel['pixel_id']);
            $pixel_ids_js[] = "'" . $pid . "'";
            // ⛔ The <noscript> beacon is an UNGATED PageView. A visitor without JS would walk
            // straight past the gate through it, so it goes away entirely when the gate is on --
            // a no-JS visitor cannot produce an engagement signal we are able to observe anyway.
            if ($this->pv_gate() === 'off') {
                $noscript_tags .= '<noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=' . esc_attr($pixel['pixel_id']) . '&ev=PageView&noscript=1" /></noscript>' . "\n";
            }
        }
        $pixel_ids_array = '[' . implode(', ', $pixel_ids_js) . ']';

        ?>
        <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');

        var tigerPixelIDs = <?php echo $pixel_ids_array; ?>;
        var tigerExternalId = '<?php echo $external_id_js; ?>';
<?php if ($this->pv_gate() === 'off'): ?>
        tigerPixelIDs.forEach(function(pid) {
            // external_id via advanced matching; see $external_id_js for which id and why.
            fbq('init', pid, tigerExternalId ? { external_id: tigerExternalId } : {});
        });

        // PageView uses its own dedicated event ID — matches CAPI's PageView event.
        // fbq('track') fires to all initialized pixels (fbq('trackAll') is undocumented).
        fbq('track', 'PageView', {}, { eventID: '<?php echo $event_id_pageview; ?>' });

        document.addEventListener("DOMContentLoaded", function() {
            <?php foreach ($this->rules as $i => $rule): ?>
                <?php $this->render_rule_js($rule, $this->rule_event_ids[$i] ?? ''); ?>
            <?php endforeach; ?>
        });
<?php else: ?>
        // ⛔⛔⛔ GATED: THE PIXEL IS SILENT UNTIL THE VISITOR ENGAGES. Not "PageView is silent" --
        // the pixel. It is not initialised, no event is tracked, no rule listener is armed,
        // until fire(). Meta derives its landing page view from ANY pixel event on the destination
        // (PageView, PixelInitialized or ViewContent -- Meta's rule, not ours), so a gate that
        // holds one event while the others speak is no gate at all. Measured 2026-09-21: with only
        // PageView held, LPV per click stayed 0.647 -> 0.645 through a 77 % cut in PageView.
        // Everything the pixel says about this visit is said from inside fire(), or never.
        (function () {
            var NEED = <?php echo (int) $this->pv_gate_ms(); ?>;
            var CAP  = <?php echo (int) $this->pv_gate_cap_ms(); ?>;
            var EID  = '<?php echo $event_id_pageview; ?>';
            var TS   = <?php echo (int) $this->pv_gate_ts; ?>;
            var PID  = <?php echo (int) $this->pv_gate_pid; ?>;
            var MODE = '<?php echo esc_js($this->pv_gate()); ?>';
            var SIG  = '<?php echo esc_js(self::pv_gate_sig($this->event_id_pageview, $this->pv_gate_ts, $this->pv_gate_pid, $this->pv_gate())); ?>';
            var EP   = '<?php echo esc_js(rest_url('tigerroi/v1/pv-gate-passed')); ?>';
            var fired = false, acc = 0, last = document.hidden ? 0 : Date.now(), timer = null;
            // beta.8 -- THE SECOND CLOCK, and the record of both. Measured 2026-09-20/21 on brands:
            // under every dwell mode the pixel reported 13-22 % of VisitValue while the beacon put
            // 97,7 % of the same visits at >= 3 s visible -- and under `render` alone, which never
            // consults the timer, the pixel reported ~100 %. Same page, same visitors, same
            // document.hidden. The only piece that differs is this accumulator, so its clock is
            // not trusted alone any more: a frame callback is credited too, capped at 100 ms per
            // frame so a resumed page cannot bank the hidden stretch, and it stops delivering when
            // nothing is painted, which is the host-independent reading of "visible". The dwell
            // signal is met when EITHER clock reaches NEED. Which one did, and how far each got,
            // is written to window.__tgrPG so the beacon (lp.js pgRead) can carry it out of every
            // visit -- fired or not -- and the 13-22 % has a per-visit explanation instead of a theory.
            var accF = 0, lastF = 0, ticks = 0, why = '', T0 = Date.now();
            window.__tgrPG = { f: 0, b: '', a: 0, r: 0, n: 0, h: document.hidden ? 1 : 0, w: null };
            function pg() {
                var g = window.__tgrPG;
                g.a = acc; g.r = accF; g.n = ticks; g.h = document.hidden ? 1 : 0;
            }
            // A signal this mode requires starts UNMET; one it does not require starts met. So the
            // same fire() serves every mode and the mode is expressed once, here, not in branches.
            var okDwell  = <?php echo $this->pv_gate() === 'render' ? 'true' : 'false'; ?>;
            var okRender = <?php echo in_array($this->pv_gate(), array('render', 'render_dwell3'), true) ? 'false' : 'true'; ?>;

            function fire() {
                if (fired || !okDwell || !okRender) { return; }
                fired = true;
                if (timer) { clearInterval(timer); timer = null; }
                pg();
                window.__tgrPG.f = 1;
                window.__tgrPG.b = why;
                window.__tgrPG.w = Date.now() - T0;
                tigerPixelIDs.forEach(function(pid) {
                    // external_id via advanced matching; see $external_id_js for which id and why.
                    fbq('init', pid, tigerExternalId ? { external_id: tigerExternalId } : {});
                });
                fbq('track', 'PageView', {}, { eventID: EID });
                // The rules, armed only now. A delayed or scroll trigger counts from the gate
                // pass, not from load: it is derived from an engaged visit or it is nothing.
                <?php foreach ($this->rules as $i => $rule): ?>
                    <?php $this->render_rule_js($rule, $this->rule_event_ids[$i] ?? ''); ?>
                <?php endforeach; ?>
                // ⭐ CAPI RECOVERY -- see handle_pv_gate_passed(). The server sent NOTHING while
                // rendering the page because it did not yet know the visitor would engage. Now it
                // does, and sends every twin with the same ids, so Meta deduplicates.
                try {
                    var body = JSON.stringify({ eid: EID, sig: SIG, ts: TS, pid: PID, m: MODE });
                    if (navigator.sendBeacon) {
                        navigator.sendBeacon(EP, new Blob([body], { type: 'application/json' }));
                    } else {
                        fetch(EP, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: body,
                            keepalive: true,
                            credentials: 'same-origin'
                        });
                    }
                } catch (err) {}
            }

            // ⛔ VISIBLE dwell only. Wall-clock would pass the gate for a background tab the
            // visitor never looked at, which is the exact visit the gate exists to exclude.
            //
            // ⛔ THE ACCUMULATOR READS `last`, NOT `document.hidden`. `last` is non-zero exactly
            // while the page has been visible since the previous tick, so it already carries the
            // state the elapsed time belongs to. Testing document.hidden instead drops the final
            // stretch on every hide -- visibilitychange fires when the page is ALREADY hidden, so
            // the up-to-1s of real visible time before it is thrown away, every single time.
            function tick() {
                var now = Date.now();
                ticks++;
                if (last) { acc += now - last; }
                last = document.hidden ? 0 : now;
                if (acc >= NEED) { okDwell = true; }
                // See pv_gate_cap_ms(): CAP is 0 in render_dwell3 -- a visit that never renders an ad
                // never fires from the browser; the worker's VisitValue still speaks for it if it did.
                if (CAP && acc >= CAP) { okRender = true; why = 'c'; } else { why = 't'; }
                pg();
                fire();
            }
            document.addEventListener('visibilitychange', tick);
            timer = setInterval(tick, 1000);
            // The frame clock. Delivered only while the page paints; a delta over 100 ms is a gap
            // in delivery (hidden, throttled, or a stalled main thread), not visible time.
            function frame() {
                if (fired) { return; }
                var now = Date.now();
                if (lastF) { accF += Math.min(now - lastF, 100); }
                lastF = now;
                if (accF >= NEED) { okDwell = true; }
                if (CAP && accF >= CAP) { okRender = true; why = 'c'; } else { why = 'r'; }
                pg();
                fire();
                if (!fired) { window.requestAnimationFrame(frame); }
            }
            try { if (window.requestAnimationFrame) { window.requestAnimationFrame(frame); } } catch (err) {}

<?php if (in_array($this->pv_gate(), array('render', 'render_dwell3'), true)): ?>
            // First NON-EMPTY render. An empty slot is a slot that asked and got nothing --
            // the visitor saw no ad, so it is not the signal we are gating on.
            window.googletag = window.googletag || { cmd: [] };
            window.googletag.cmd.push(function () {
                try {
                    window.googletag.pubads().addEventListener('slotRenderEnded', function (e) {
                        if (!e.isEmpty) { okRender = true; why = 'g'; pg(); fire(); }
                    });
                } catch (err) {}
            });
<?php endif; ?>
        })();
<?php endif; ?>
        </script>
        <?php echo $noscript_tags; ?>
        <?php
    }

    /**
     * Emits the browser-side fbq('track') snippet for one rule, wired to its trigger.
     * Each rule fires with its own eventID (the twin of the CAPI event_id when mirrored).
     */
    private function render_rule_js(array $rule, string $event_id) {
        $event       = esc_js($rule['event']);
        $trigger     = $rule['trigger'];
        $trigger_val = esc_js($rule['trigger_value'] ?? '');
        $eid         = esc_js($event_id);

        // 'PageView' rules are already fired above as the base PageView.
        if ($rule['event'] === 'PageView') {
            return;
        }

        // content_* params — identical to the CAPI custom_data for this event.
        // wp_json_encode escapes slashes + unicode, so it is safe to embed inside <script>.
        $params_js = !empty($this->custom_data) ? wp_json_encode($this->custom_data) : '{}';

        $fire = "fbq('track', '{$event}', {$params_js}, { eventID: '{$eid}' });";
        ?>
        (function() {
            var eventName  = '<?php echo $event; ?>';
            var triggerVal = '<?php echo $trigger_val; ?>';
            <?php switch ($trigger):
                case 'page_visit': ?>
                    <?php echo $fire; ?>
                    <?php break;

                case 'delay_3s': ?>
                    setTimeout(function() { <?php echo $fire; ?> }, 3000);
                    <?php break;

                case 'delay_10s': ?>
                    setTimeout(function() { <?php echo $fire; ?> }, 10000);
                    <?php break;

                case 'scroll_50': ?>
                    var fired = false;
                    window.addEventListener('scroll', function() {
                        if (fired) return;
                        var scrollPercent = (window.scrollY + window.innerHeight) / document.body.scrollHeight * 100;
                        if (scrollPercent > 50) { <?php echo $fire; ?> fired = true; }
                    });
                    <?php break;

                case 'exact_url': ?>
                    if (window.location.href === triggerVal || window.location.href === triggerVal + '/') {
                        <?php echo $fire; ?>
                    }
                    <?php break;

                case 'click_element': ?>
                    document.querySelectorAll(triggerVal).forEach(function(el) {
                        el.addEventListener('click', function() { <?php echo $fire; ?> });
                    });
                    <?php break;

                case 'hover_element': ?>
                    document.querySelectorAll(triggerVal).forEach(function(el) {
                        el.addEventListener('mouseover', function() {
                            if (!el.dataset.pixelFired) { <?php echo $fire; ?> el.dataset.pixelFired = 'true'; }
                        });
                    });
                    <?php break;

                case 'url_click': ?>
                    Array.from(document.getElementsByTagName('a')).forEach(function(link) {
                        if (link.href.indexOf(triggerVal) !== -1) {
                            link.addEventListener('click', function() { <?php echo $fire; ?> });
                        }
                    });
                    <?php break;
            endswitch; ?>
        })();
        <?php
    }
}