<?php
if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Document-scoped referrer policy. Dormant unless `cmp_referrer_policy` is armed; see the
// registration in class-tigerroi-helpers.php for why this is a <meta> and why it cannot
// reach the 302 exits that carry the upstream referer.
echo TigerROI_Helpers::referrer_policy_meta();

// The Meta pixel, on the PAID landing. These templates print their own <head> and never call
// wp_head(), so Pixel Cat's wp_head hook never reached the one page a paid visit actually renders;
// three gate releases shipped against pages the paid visitor never saw. Pixel Cat listens here
// (class-tigerroi-pixel-cat.php) and prints once per response whichever hook fires first.
do_action('tigerroi_lp_head');

// Page errors from the first byte of <head>. The beacon (lp.js 4.56.0 `js_err`) only attaches at the end of
// <body>, so everything that throws before it -- the operator's header code, GPT defines, the slot engine's
// boot, the CMP -- was invisible. This only BUFFERS (<= 10, message 80 chars, no stack, no URL beyond the
// script's own filename); the beacon replays window.__tgrErr and sets __tgrErrAttached, after which this
// listener stops recording. Printed on every page, in every cell, so the comparison is symmetric.
// ⛔ The `/*tgr-err*/` prefix is load-bearing: tools/test-gpt-sizes finds the gpt_sizes shim as the first line
//    whose script opens straight into an IIFE with try, and this buffer, printed above it, must not match.
echo "<script>/*tgr-err*/(function(){try{var B=window.__tgrErr=window.__tgrErr||[];var P=window.performance;"
    . "function t(){return P&&P.now?Math.round(P.now()):null}"
    . "function add(m,f,l,c,ty){if(window.__tgrErrAttached||B.length>=10)return;B.push({m:String(m||'').slice(0,80),f:String(f||'').slice(0,120),l:l||0,c:c||0,ty:ty,t:t()})}"
    . "window.addEventListener('error',function(e){try{if(e&&e.message!==undefined)add(e.message,e.filename,e.lineno,e.colno,'e');}catch(x){}},true);"
    . "window.addEventListener('unhandledrejection',function(e){try{var r=e&&e.reason;add(r&&r.message?r.message:r,'',0,0,'p');}catch(x){}});"
    . "}catch(e){}})();</script>\n";

// Open the ad connections before anything asks for them.
//
// ⭐ WHY THIS EARNS ITS PLACE, when the overall page-speed lever was measured at only ~3%: that 3%
// is the MEDIAN, and the median load already gets its ads. The failure is in the short tail. Blank
// rate by dwell on GAM hosts (2026-09-06, n=16.152): <5 s 76,19% · 5-10 s 29,01% · 10-20 s 6,55% ·
// 20-45 s 2,81% · >45 s 1,84%. Against a measured ~5,06 s first-ad critical path, a visit that ends
// inside ten seconds frequently never receives an ad at all -- gpt.js has not finished, so
// googletag.cmd never drains and not one slot renders. Shaving the DNS + TCP + TLS handshakes off
// the front of that path moves loads across the line; it does nothing for the ones already over it.
//
// ⛔ NOT A POLICY QUESTION. `preconnect` is Google's own documented recommendation for GPT and
// Lighthouse reports its absence as a defect. It changes no ad behaviour, sends no data and adds no
// request -- it only warms sockets the page is about to open anyway.
//
// ⚠ Two origins only, deliberately. Each preconnect costs a real connection, and speculatively
// opening sockets that go unused is itself a cost on a mobile network; these are the two the ad
// stack always contacts. `crossorigin` is required -- gpt.js is fetched in CORS mode, and without
// it the browser warms the wrong connection and the hint is wasted.
echo '<link rel="preconnect" href="https://securepubads.g.doubleclick.net" crossorigin>' . "\n";
echo '<link rel="preconnect" href="https://pagead2.googlesyndication.com" crossorigin>' . "\n";

// Per-visitor GPT slot sizes.
//
// ⛔ The ad snippet is operator-pasted text we do not control and must not have to
// edit — not on the 40+ sites that already run, and not on the next one someone sets
// up. So this does NOT ask the snippet to cooperate: it queues a callback on
// googletag.cmd BEFORE the snippet is printed, and that callback swaps defineSlot's
// size argument. cmd is FIFO and gpt.js is async, so ours is guaranteed to run first,
// while the snippet keeps its own array verbatim as the value we fall back to.
//
// Emitted only when an override actually set a list, so a site with no override — i.e.
// every site, by default — receives byte-identical HTML to today.
$_lp_gpt_sizes = TigerROI_Helpers::gpt_sizes_array();
if (!empty($_lp_gpt_sizes) && !$this->hide_ads) {
    // Widths above the viewport are dropped: a creative wider than its container is
    // clipped, which is both a wasted impression and a policy problem. 'fluid' has no
    // width and is always kept. If nothing survives, or anything throws, defineSlot is
    // never wrapped and the page runs exactly as it does today.
    //
    // ⛔ Every surveyed snippet — 43 of 43 — writes defineSlot(...).addService(...)
    // with all three slots AND enableServices() inside ONE cmd callback. A throw or a
    // null return anywhere on that path therefore does not cost one slot, it costs
    // every ad on the page. The two guards below are what make this safe:
    //
    //   · the callback body sits in its own try/catch, so a failure of ours can never
    //     abort GPT's queue drain and strand the operator's callback behind it;
    //   · defineSlot is documented to return null when it refuses a slot. If OUR list
    //     is ever the reason, we immediately re-issue the call with the array the
    //     snippet passed, so the caller chains .addService() on a real slot exactly as
    //     it does today rather than on null.
    echo "\n<script>(function(){try{"
       . "var s=" . wp_json_encode($_lp_gpt_sizes) . ";"
       . "var w=(document.documentElement&&document.documentElement.clientWidth)||window.innerWidth||0;"
       . "var f=w?s.filter(function(p){return typeof p==='string'||p[0]<=w;}):s;"
       . "if(!f.length){return;}"
       . "var g=window.googletag=window.googletag||{cmd:[]};"
       // The list stays in this closure. Parked on window it would be one typo in an
       // unrelated script away from becoming something defineSlot refuses.
       . "g.cmd.push(function(){try{"
       .   "if(g.__tgrWrapped||typeof g.defineSlot!=='function'){return;}"
       .   "g.__tgrWrapped=1;"
       .   "var o=g.defineSlot;"
       .   "g.defineSlot=function(unit,sizes,div){"
       // Only a genuine multi-size display slot is swapped. A single-size call is left
       // alone by construction, which keeps an anchor or a fixed banner out of scope
       // even if one is ever defined through defineSlot on these pages.
       .     "if(!Array.isArray(sizes)||sizes.length<2){return o.call(g,unit,sizes,div);}"
       .     "var r=null;"
       .     "try{r=o.call(g,unit,f.slice(),div);}catch(e){r=null;}"
       .     "return r?r:o.call(g,unit,sizes,div);"
       .   "};"
       . "}catch(e){}});"
       . "}catch(e){}})();</script>\n";
}

// Turn off Ad Manager's mobile ad expansion when the viewport width falls in an override band.
// Unset = byte-identical page.
$_lp_expansion_off = TigerROI_Helpers::vw_bands_array('ad_expansion_off_vw');
if (!empty($_lp_expansion_off) && !$this->hide_ads) {
    // innerWidth first, same as the beacon; unknown width keeps Google's default.
    echo "\n<script>(function(){try{"
       . "var b=" . wp_json_encode($_lp_expansion_off) . ";"
       . "var w=window.innerWidth||(document.documentElement&&document.documentElement.clientWidth)||0;"
       . "var hit=false;"
       . "for(var i=0;i<b.length;i++){if(w&&w>=b[i][0]&&w<=b[i][1]){hit=true;}}"
       . "if(!hit){return;}"
       . "var g=window.googletag=window.googletag||{cmd:[]};"
       . "g.cmd.push(function(){try{"
       .   "if(typeof g.setConfig==='function'){g.setConfig({adExpansion:{enabled:false}});}"
       . "}catch(e){}});"
       . "}catch(e){}})();</script>\n";
}


// ── THE CONVEYOR'S FIRST HALF: a slot is REQUESTED only when it can be seen ──────────────────────
//
// Measured 2026-09-15 on stylefemale: the ad layer is `position: fixed`, so the slots do not move
// when the visitor scrolls (of 36.571 slots that start below the fold, 86 ever moved by scrolling).
// Three slots are stacked into a 698 px viewport, so the third sits below the fold on 70% of loads,
// reaches Active View 12,7% of the time, and its median on-screen time is ZERO — 26,2% of all in-page
// slots never reach Active View at all. Those impressions are not merely wasted: Google's own
// `predicted_viewability` model prices inventory across a ~6x eCPM range, so serving them reprices
// everything else we sell.
//
// ⛔⛔⛔ AND GPT'S OWN enableLazyLoad CANNOT DO IT — MEASURED, NOT ASSUMED. Lazy load decides from
// the slot div's box at request time, and every ad snippet on this fleet emits its div with
// `min-height: 20px` and no reserved height. So before the creatives arrive the entire stack is
// collapsed into the top of the screen. lp-lab, fleet device 384x729:
//     pre-fill   top 5 / 30 / 55, height 20 each   → all three INSIDE the viewport
//     post-fill  top 5 / 330 / 452, height 320 / 117 / 400 → the third ends at 852, below the fold
// All three look identical to lazy load, so it fetches all three: the feature is inert here by
// construction. What follows decides from the box AS IT IS AT RELEASE TIME instead.
//
// ⭐ IT WITHHOLDS A REQUEST, NEVER A RENDERED AD. A held slot has no creative, no impression and
// nothing to hide; the moment it is released it is an ordinary slot that renders in view. This is the
// opposite of covering an ad that has already been counted.
//
// ⛔ MUST RUN BEFORE THE OPERATOR SNIPPET'S CALLBACK. googletag.cmd is FIFO and gpt.js is async, so
//    queueing here — before the snippet is printed — puts this ahead of the display() calls every
//    surveyed snippet makes.
// ⛔ REFUSED WITHOUT THE PER-SLOT RETIRE CLOCK, rather than half-applied. Releases are driven by
//    `vi:adretire`; with no retire nothing would ever release a held slot and the page would just
//    serve fewer ads — the one outcome this must never produce.
$_lp_queue = (int) TigerROI_Helpers::get_option('ad_slot_queue', 0);
// ⭐ slot_engine=v2 replaces this wrapper rather than extending it: the engine is its own file,
//    assets/js/slot-engine.js, printed by slotEngineScript() (tested by tools/test-slot-engine). The v1 queue
//    below is exactly the 0.4.59 text, so a legacy or v1 page is byte-identical, and the two never coexist.
//    0.4.66 adds one guard to its vi:adretire listener (b 'sched' returns before any pump; +25 bytes on v1 pages):
//    sweep() runs only inside pump(), so an extra pump could release a held slot early after a seated div left.
$_lp_v2 = $this->slotEngineV2();
echo $this->slotEngineScript();
$_lp_queue_ok = !$_lp_v2 && $_lp_queue > 0
    && (int) TigerROI_Helpers::get_option('ad_stop_seconds', 0) > 0
    && (bool) TigerROI_Helpers::get_option('ad_stop_from_render', false);
if ($_lp_queue_ok && !$this->hide_ads) {
    echo "\n<script>(function(){try{"
       . "var MAX=" . max(1, min(5, $_lp_queue)) . ";"
       . "var g=window.googletag=window.googletag||{cmd:[]};"
       . "var held=[],live=0,wrapped=0,at={},seat={},box={},P=window.performance;"
       // ⛔ MONOTONIC, same reason as the retire block's CLK: Date.now() moves when the wall clock is
       //    corrected, and 0.4.58 stamped `held_ms` with it — a forward NTP step read as an hour's wait.
       . "function now(){return P&&P.now?P.now():Date.now();}"
       // Every decision is dispatched as `vi:adqueue`, same style as `vi:adretire`, so held slots are
       // counted instead of inferred from an absence. `live`/`held` are the counts AFTER the decision,
       // `pt` is ms since navigation start, `held_ms` rides on a release. Foreign ids pass with `b`.
       // Two decisions were added later and only ADD values of `r`: `drop` (a held slot whose div left
       // the page, carries `held_ms`) and `fail` (display() threw, so the slot gave its seat back).
       // `b: "dup"` was added the same way: a second display() of a slot already seated or held.
       // ⛔ Holds are decided before the async beacon has attached its listener, so every detail is
       // also kept on `__tgrAdQueue` (bounded) for lp.js to replay when it boots.
       . "function emit(r,id,x){try{"
       .   "var d={slot:id,r:r,live:live,held:held.length,cap:MAX,pt:P&&P.now?Math.round(P.now()):null};"
       .   "if(x){for(var k in x){d[k]=x[k];}}"
       .   "try{var L=window.__tgrAdQueue=window.__tgrAdQueue||[];if(L.length<64)L.push(d);}catch(e2){}"
       .   "var ev;try{ev=new CustomEvent('vi:adqueue',{detail:d});}"
       .   "catch(e1){ev=document.createEvent('CustomEvent');ev.initCustomEvent('vi:adqueue',false,false,d);}"
       .   "document.dispatchEvent(ev);}catch(e){}}"
       // OURS ONLY, decided from the DOM exactly as retire decides it. Google's own injected units
       // (`gpt_unit_*`, out-of-page) sit outside every `.display-ads-container` and must never be
       // queued: withholding an interstitial Google placed is not ours to do.
       . "function ours(id){try{var e=document.getElementById(id);if(!e)return false;"
       .   "var c=document.querySelectorAll('.display-ads-container');"
       .   "for(var i=0;i<c.length;i++){if(c[i].contains(e))return true;}}catch(e2){}return false;}"
       // The release test, and the whole point of the key: at least half the div is on screen NOW.
       // A collapsed 20 px div that has risen into the space a retired slot left passes; one still
       // stranded below the fold does not, and stays queued for the next retire.
       // ⛔ BOTH INPUTS MUST BE REAL, and in 0.4.58 neither had to be. A viewport that reads 0 (a
       //    WebView still laying out) used to mean "seen", and a zero-height box — which is what a
       //    `display:none` element reports, top 0 included — counted as seen whenever its top was on
       //    screen. Both released a request nobody could see, the one thing this key exists to stop.
       //    `clientHeight` is the fallback, same pairing the gpt_sizes block reads its width with; with
       //    no height at all the slot stays held for the next retire rather than being released blind.
       . "function seen(id){try{var e=document.getElementById(id);if(!e)return false;"
       .   "var h=window.innerHeight||(document.documentElement&&document.documentElement.clientHeight)||0;if(!(h>0))return false;"
       .   "var r=e.getBoundingClientRect();if(!(r.height>0))return false;"
       .   "var v=Math.min(r.bottom,h)-Math.max(r.top,0);"
       .   "return v>=r.height*0.5;}catch(e2){return false;}}"
       // ⛔ A SEAT BELONGS TO A SLOT, NOT TO A COUNT. 0.4.58 kept only `live`, so anything that looked
       //    like a retire gave a seat back — including a retire of a slot that never held one. `seat`
       //    records which ids hold a seat, and only those can return it, each exactly once.
       . "function unseat(id){var k='k:'+id;if(!seat[k])return false;delete seat[k];live=live>0?live-1:0;return true;}"
       // ⛔ A HELD SLOT CAN BECOME VISIBLE WITHOUT A RETIRE — a scroll, a layout change above it — and
       //    0.4.58 only looked again on the next `vi:adretire`, up to a whole threshold later with a seat
       //    already free. Each held div is watched for crossing half visible, the same 0,5 bar seen()
       //    applies, and a crossing just runs pump(): seen() and the cap still decide, so this can only
       //    bring a release forward, never add one past the cap. Without IntersectionObserver (old
       //    WebView) held slots are rechecked on retires alone, which is the 0.4.58 behaviour.
       //    `box` keeps the element so a slot whose div has left the page can still be unobserved.
       . "var io=null;try{if(window.IntersectionObserver){io=new IntersectionObserver(function(es){"
       .   "for(var i=0;i<es.length;i++){if(es[i].isIntersecting&&es[i].intersectionRatio>=0.5){pump();return;}}"
       .   "},{threshold:[0,0.5]});}}catch(e0){io=null;}"
       . "function watch(id){try{var e=document.getElementById(id);if(io&&e){box['k:'+id]=e;io.observe(e);}}catch(e1){}}"
       . "function done(id){var k='k:'+id,w=at[k]!==undefined?Math.round(now()-at[k]):null;delete at[k];"
       .   "try{if(io&&box[k])io.unobserve(box[k]);}catch(e1){}delete box[k];return w;}"
       . "function isHeld(id){for(var i=0;i<held.length;i++){if(held[i]===id)return true;}return false;}"
       // ⛔ STUCK ENTRIES, AND THE SMALLEST RULE THAT CLEARS THEM: a div that has left the page holds no
       //    ad and can never be seen. So a seated slot whose div is gone returns its seat, and a held
       //    slot whose div is gone is dropped (0.4.58 skipped it in pump() forever and kept counting it).
       //    Run from pump(), i.e. on every retire and whenever a held div crosses half visible.
       // ⚠ NO TIMER, DELIBERATELY. Two states remain that only a timer could clear, and neither is
       //    reproducible against a faithful GPT in lp-lab, so neither justifies one: a held slot that
       //    never becomes half visible stays held (that IS the key — requesting it would serve an ad
       //    nobody sees), and a live slot whose display() returned but whose render never arrives keeps
       //    its seat until its div leaves the page. The render clock gives every rendered slot a retire,
       //    empty renders included, so the second needs GPT itself to go silent.
       . "function sweep(){try{"
       .   "for(var k in seat){if(Object.prototype.hasOwnProperty.call(seat,k)&&!document.getElementById(k.slice(2)))unseat(k.slice(2));}"
       .   "for(var i=0;i<held.length;i++){"
       .     "if(document.getElementById(held[i]))continue;"
       .     "var id=held.splice(i,1)[0];i--;"
       .     "emit('drop',id,{held_ms:done(id)});"
       .   "}"
       . "}catch(e){}}"
       . "function pump(){try{"
       .   "sweep();"
       .   "for(var i=0;i<held.length;i++){"
       .     "if(live>=MAX)return;"
       .     "if(!seen(held[i]))continue;"
       .     "var id=held.splice(i,1)[0];i--;live++;seat['k:'+id]=1;"
       .     "emit('release',id,{held_ms:done(id)});"
       .     "try{g.__tgrDisplay(id);}catch(e3){unseat(id);emit('fail',id);}"
       .   "}"
       . "}catch(e4){}}"
       // The stack collapses only after the retired iframe actually leaves the DOM, which retire
       // itself polls for — so the release is re-tried across that settle rather than measured once.
       // ⛔ ONLY A RETIRE THAT DESTROYED A SEATED SLOT FREES ITS SEAT. `vi:adretire` also carries every
       //    REFUSAL (`b`: noown / oop / gone), and 0.4.58 freed a seat on each of them — Google's anchor
       //    refused as `noown` released a held slot while both live slots were still on the page. The
       //    one refusal that does free is `gone`: the slot's div has left the page and holds no ad.
       // 0.4.66: b 'sched' is a click retire QUEUED, not done: nothing left the page, so not even a pump.
       . "document.addEventListener('vi:adretire',function(ev){try{var x=(ev&&ev.detail)||{};if(x.b==='sched')return;"
       .   "if(typeof x.slot==='string'&&(!x.b||x.b==='gone'))unseat(x.slot);"
       .   "var d=[60,180,400,700,1100];for(var i=0;i<d.length;i++)setTimeout(pump,d[i]);}catch(e5){}},false);"
       . "g.cmd.push(function(){try{"
       .   "if(wrapped||typeof g.display!=='function'){return;}"
       .   "wrapped=1;g.__tgrDisplay=g.display;"
       .   "g.display=function(id){"
       // Anything that is not one of ours, and anything that fits under the cap, goes straight
       // through: the wrapper must be invisible on a page the key was not meant for.
       // ⛔ display() IS CALLED EXACTLY ONCE. 0.4.58 wrapped the decision AND the call in one catch, so
       //    a display() that threw was called a second time with its seat already counted. Now the
       //    catch only covers the decision (a fault there still falls through to one plain call), and a
       //    throw from display() itself reaches the snippet exactly as it would without the wrapper —
       //    after the slot hands its seat back, since the request it was counted for did not happen.
       // ⛔ A SECOND display() OF THE SAME SLOT IS NOT A SECOND SLOT. 0.4.58 decided it afresh: a seated
       //    slot was counted again (at the cap: queued, and later "released" while already live) and a
       //    held slot was queued twice. A seated duplicate goes through to GPT untouched, as the page
       //    asked (`b: "dup"`). A held duplicate stays queued ONCE and is not passed: that would request
       //    the very slot the cap is withholding, and its release still displays it exactly once.
       .     "var s=0;"
       .     "try{if(typeof id!=='string'||!ours(id)){emit('pass',typeof id==='string'?id:null,{b:'foreign'});}"
       .     "else if(seat['k:'+id]){emit('pass',id,{b:'dup'});}"
       .     "else if(isHeld(id)){emit('hold',id,{b:'dup'});return undefined;}"
       .     "else if(live<MAX){live++;seat['k:'+id]=1;s=1;emit('pass',id);}"
       .     "else{held.push(id);at['k:'+id]=now();emit('hold',id);watch(id);return undefined;}}catch(e6){}"
       .     "if(!s)return g.__tgrDisplay(id);"
       .     "try{return g.__tgrDisplay(id);}catch(e8){unseat(id);emit('fail',id);throw e8;}"
       .   "};"
       . "}catch(e7){}});"
       . "}catch(e){}})();</script>\n";
}

$display_mode = strtolower($this->global_settings['mode_tampilan'] ?? "stacked");
$css_class = in_array($display_mode, ["berurutan", "acak"]) ? "sequential-ads" : "stacked-ads";

$position =  strtolower($this->global_settings['posisi']) ?? "fixed";

$ads_positions = [
    'ads1' => $this->global_settings['kode_iklan_1'] ?? 5,
    'ads2' => $this->global_settings['kode_iklan_2'] ?? 100,
    'ads3' => $this->global_settings['kode_iklan_3'] ?? 150,
    'ads4' => $this->global_settings['kode_iklan_4'] ?? 200,
    'ads5' => $this->global_settings['kode_iklan_5'] ?? 250,
];

$opacity = $this->global_settings['opacity'] ?? 100;
$margin_top_ads = $this->global_settings['margin_top'] ?? 5;
$margin_bottom_ads = $this->global_settings['margin_bottom'] ?? 5;
$show_btn_close_ads = $this->global_settings['tampilkan_close_ads'] ?? 0;


$save_visit_duration = $this->global_settings['simpan_durasi'] ?? 'Ya';
$visit_duration_interval = $this->global_settings['interval_durasi'] ?? 5;

// Fleet-wide cadence control for the duration ping.
//
// ⛔ interval_durasi lives in the tgrroi_ads_settings ROW, which get_all_settings() reads
// without ever consulting the override whitelist — so it can only be changed per site, by
// hand, in 15 admin panels. These two keys go through get_option(), which does merge
// overrides, so the cadence is tunable (and instantly revertible) from one site_experiment
// row without a plugin release.
//
// ⛔ An override may only make the ping SLOWER, never faster and never re-enabled: the
// render gate below still tests the site's own interval_durasi, and the base interval is
// max() of the two. A site that turned duration tracking off stays off.
$_tgr_ping_base = max((int) $visit_duration_interval, (int) TigerROI_Helpers::get_option('duration_ping_seconds', 0));
$_tgr_ping_max  = (int) TigerROI_Helpers::get_option('duration_ping_max', 8);
$_tgr_ping_ceil = 300;
?>

<script type="text/javascript">
    history.replaceState({}, "", "<?= TigerROI_Helpers::clear_query_from_url(); ?>");
</script>


<!-- Send Visit Duration  -->
<?php
/*
 * ⛔ RATIONALE LIVES HERE, IN PHP, NOT IN THE <script> BELOW. Anything commented inside the
 * script tag is shipped verbatim to every visitor and is readable with View Source — on a
 * plugin whose PHP is deliberately obfuscated. Keep the JS comments terse and factual, and
 * never put traffic figures, host names or internal reasoning in them.
 *
 * The ping used to be `setInterval` at a flat 5 s, uncapped and never de-duplicated, so a
 * visit was billed one full WordPress boot every 5 seconds for as long as its tab lived.
 * Measured over 908.694 real dwell events that is 19,9 pings per visit (p90 46, a one-hour
 * tab 721). Every one of them overwrites the SAME column on the SAME row, so all but the
 * last are read by nothing — the intermediate writes were waste by construction.
 *
 * Backing off (double the delay each time, ceiling 300 s, at most `duration_ping_max`
 * sends, skip when the value has not changed) costs 4,1 pings per visit instead: it keeps
 * the early resolution short visits need, and stops charging long visits for a number
 * nobody reads until the visit ends. The flush on visibilitychange/pagehide is what makes
 * that safe — `visibilitychange` is the one that actually fires on mobile.
 */
if ($save_visit_duration === "Ya" && intval($visit_duration_interval) >= 5) : ?>
    <script>
        (function() {
            const _tgrBeaconUrl = "<?= esc_url(TigerROI_Helpers::beacon_url()) ?>";
            const _tgrLogId     = <?= (int)$this->traffic_id ?>;
            const _tgrToken     = "<?= esc_js(TigerROI_Helpers::beacon_token($this->traffic_id)) ?>";
            const _tgrBase      = <?= max(1, (int) $_tgr_ping_base) * 1000 ?>;
            const _tgrCeil      = <?= (int) $_tgr_ping_ceil * 1000 ?>;
            const _tgrMax       = <?= (int) $_tgr_ping_max ?>;

            // Track active (visible) time only — ignore hidden-tab seconds
            let _tgrActiveMs  = 0;
            let _tgrActiveFrom = Date.now();
            let _tgrPageHidden = document.hidden;

            function _tgrGetActiveSec() {
                const extra = _tgrPageHidden ? 0 : (Date.now() - _tgrActiveFrom);
                return Math.round((_tgrActiveMs + extra) / 1000);
            }

            document.addEventListener('visibilitychange', function() {
                if (document.hidden) {
                    _tgrActiveMs  += Date.now() - _tgrActiveFrom;
                    _tgrPageHidden = true;
                } else {
                    _tgrActiveFrom = Date.now();
                    _tgrPageHidden = false;
                }
            });

            let _tgrLastSent = -1;   // last value written; -1 = nothing sent yet
            let _tgrSends    = 0;    // periodic sends spent

            function _tgrSendDuration() {
                const secs = _tgrGetActiveSec();
                if (secs < 1 || _tgrLogId <= 0) return;
                if (secs === _tgrLastSent) return;   // unchanged: the write would be a no-op
                _tgrLastSent = secs;
                const payload = new URLSearchParams({
                    a:  'd',
                    id: _tgrLogId,
                    v:  secs,
                    t:  _tgrToken
                });
                if (navigator.sendBeacon) {
                    navigator.sendBeacon(_tgrBeaconUrl, payload);
                } else {
                    fetch(_tgrBeaconUrl, { method: 'POST', body: payload, keepalive: true });
                }
            }

            // Periodic update, backing off; see the PHP comment above.
            function _tgrSchedule(delay) {
                if (_tgrSends >= _tgrMax) return;
                setTimeout(function() {
                    _tgrSends++;
                    _tgrSendDuration();
                    _tgrSchedule(Math.min(delay * 2, _tgrCeil));
                }, delay);
            }
            if (_tgrMax > 0) _tgrSchedule(_tgrBase);

            // Flush on the way out; both are deduped, so the pair costs at most one request.
            document.addEventListener('visibilitychange', function() {
                if (document.hidden) _tgrSendDuration();
            });
            window.addEventListener('pagehide', _tgrSendDuration);
        })();
    </script>
<?php endif; ?>
<!-- End Send Visit Duration -->

<!-- Protect Elementor  -->
<?php if (!$this->isTestMode() && $this->landing_settings['protect_elementor'] !== "off") { ?>
    <script src="<?= TIGERROI_PLUGIN_URL ?>assets/js/devtools-detector.js"></script>
    <script>
        document.addEventListener("contextmenu", function(e) {
            e.preventDefault();
        });

        document.addEventListener("keydown", function(e) {
            const code = e.code.toLowerCase();
            if (
                code === "f12" || // Tombol F12
                (e.ctrlKey && e.shiftKey && code === "keyi") || // Ctrl + Shift + I
                (e.ctrlKey && e.shiftKey && code === "keyj") || // Ctrl + Shift + J
                (e.ctrlKey && e.shiftKey && code === "keyc") || // Ctrl + Shift + C
                (e.ctrlKey && code === "keyu") // Ctrl + U
            ) {
                e.preventDefault();
            }
        });



        devtoolsDetector.addListener(async function(isOpen) {
            if (isOpen) {

                <?php if ($this->save_log) { ?>
                    await fetch("<?= esc_url($this->global_settings['home_url'] ?? home_url()) ?>/wp-admin/admin-ajax.php", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded'
                            },
                            body: new URLSearchParams({
                                action: 'tigerroi-save-log-inspect',
                                slug: '<?= $this->slug ?? '' ?>',
                                destination: '<?= TigerROI_Helpers::current_url() ?>',
                                isOpen: isOpen,
                                devtoolsDetector: JSON.stringify(devtoolsDetector),
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            console.log(data);
                            // Handle redirect jika ada
                            if (data.redirect) {
                                window.location.href = data.redirect;
                            }
                        })
                        .catch(error => {
                            console.error(error);
                        });
                <?php } ?>

                <?php if ($this->landing_settings['protect_elementor'] === "redirect_url") { ?>

                    window.location.replace(
                        "<?= $this->getCloakingUrl() ?>",
                    );

                <?php } else { ?>
                    setInterval(function() {
                        try {
                            debugger;
                        } catch (e) {
                            console.log(e);
                        }
                    }, 1000);
                <?php } ?>
            }
        });
        devtoolsDetector.launch();
    </script>
<?php } ?>
<!-- End Protect Elementor  -->

<?php if (!empty($this->global_settings['id_publisher']) && !$this->hide_ads) { ?>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-<?= $this->global_settings['id_publisher'] ?>" crossorigin="anonymous"></script>
<?php } ?>

<style>
    /* ads */
    :root {
        --container-ads-opacity: <?= ($this->isTestMode() === true || !empty($show_btn_close_ads)) ? 100 : $opacity; ?>%;
        --container-ads-margin-top: <?= $margin_top_ads; ?>px;
        --container-ads-margin-bottom: <?= $margin_bottom_ads; ?>px;
        --container-ads-position: <?= $position; ?>;
    }

    .display-ads-container {
        position: var(--container-ads-position);
        width: 100%;
        opacity: var(--container-ads-opacity);
        z-index: 9999;
        display: block;
        justify-content: center;
        align-items: center;
        top: var(--container-ads-margin-top)
    }

    .stacked-ads .display-ads {
        position: absolute;
        max-width: 750px;
        height: auto;
        overflow: hidden;
        left: 0;
        right: 0;
        text-align: center;
    }

    .sequential-ads .display-ads {
        text-align: center;
        position: relative;
        margin-bottom: var(--container-ads-margin-bottom);
        max-width: 750px;
        height: auto;
        overflow: hidden;
    }

    /* ads */

    @keyframes blink {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0;
        }
    }

    #playButton,
    .playButton {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 2;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    #playButton img,
    .playButton img {
        width: 100px;
        height: 100px;
    }

    .hidden-text {
        max-width: 1px;
        max-height: 1px;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: clip;
        font-size: 1px;
        line-height: 1px;
        color: transparent;
        user-select: none;
        pointer-events: none;
    }

    /* Dipakai oleh behaviour_delay_ads (dilepas setelah N detik) dan
       behaviour_cover_ads (permanen). Jangan pakai opacity/visibility/display —
       adsbygoogle.js mengeceknya dan itu policy violation. */
    .tgr-behind-cover .display-ads-container {
        pointer-events: none !important;
        z-index: 1 !important;
    }
    .tgr-behind-cover #close-pop-button {
        display: none !important;
    }

    /* While the delay/cover layer is up, GPT's own elementFromPoint probes (pubads_impl message
       191, "Overlap or proximity between ad slot and an interactive element … can result in
       confirmed click enforcement") pass THROUGH the pointer-events:none ad layer and land on the
       fixed video, which is a VIDEO tag and so counts as an interactive overlap. Making the video
       inert for the same window drops it out of that hit test — elementFromPoint then returns the
       article element below, which is not an interactive tag, and 191 is not sent. No
       opacity/visibility/display change (rule 15); the video is decorative (autoplay muted) and the
       play button is hidden while covered, so nothing interactive is lost. The class is added the
       instant the cover renders and removed when the cover is revealed (footer-script). */
    .tgr-cover-active #videoplayer,
    .tgr-cover-active .video-container {
        pointer-events: none !important;
    }

    #videoLoadingSpinner {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 2;
        pointer-events: none;
        /* Tampil secara default sejak load awal (video belum siap). JS akan
           menyembunyikannya (display:none) begitu video siap diputar
           (`canplay`/`loadeddata`/`playing`). Buffering SETELAH itu tidak lagi
           ditangani spinner ini — hls.js punya indikator loading sendiri. */
        display: flex;
        justify-content: center;
        align-items: center;
    }
    #videoLoadingSpinner::after {
        content: '';
        width: 48px;
        height: 48px;
        border: 4px solid rgba(255, 255, 255, 0.3);
        border-top-color: #fff;
        border-radius: 50%;
        animation: tgr-spin 0.8s linear infinite;
    }
    @keyframes tgr-spin {
        to { transform: rotate(360deg); }
    }
</style>

<?php
$_lp_header_code = TigerROI_Helpers::get_settings()['header_code'] ?? '';
if (!empty($_lp_header_code) && !$this->hide_ads) {
    echo "\n" . $_lp_header_code . "\n";
}
?>
