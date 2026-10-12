function (C, window, document) {
  // slot_engine=v2 — the seat engine. One function expression: the landing template prints it inline as
  // `(<this file>)(<config json>, window, document)` inside <head>, before the operator's header_code, and
  // tools/test-slot-engine runs the same text against a fake DOM and GPT.
  //
  // ⛔ ES5 ONLY, full-line comments only. The fleet serves old Android WebViews, and the printer strips
  //    lines whose first non-blank characters are `//` (a trailing comment would ship).
  //
  // What it owns, and nothing else:
  //   · display() of OUR in-page slots (inside `.display-ads-container`). Google's own units pass untouched.
  //   · seats: C.seats slots may be live at once. The first C.seats codes are requested at load, in
  //     parallel, exactly as legacy does; codes beyond them and the reserve slots wait in `held`.
  //   · a held slot is released only when a seat is free, nothing else is in flight, its div is at least
  //     half on screen, the tab is visible, no finger is down and the delay/cover layer is not up.
  //   · a seat is freed by the retire block's destroy (`vi:adretire` without `b`), by a refusal that means the
  //     slot can never be retired (`gone`, `oop`), and at once by an empty render.
  //   · after an empty render nothing is released for C.emptyCoolMs (30 s). Emptiness is a property of the
  //     moment, not of the slot: measured 2026-09-17 on 1.2 M in-page renders, a render within 20 s of an
  //     earlier empty one on the same load filled 37-52 %, against 88-99 % otherwise, on every serving
  //     network. Releasing at once would mostly buy another empty request on the same ad unit.
  //   · reserve gates (all off by default): a reserve is released only C.reserveGapMs + rand(0..C.reserveGapJitterMs)
  //     after the last freed seat, leaving the bare background -- which reloads the page on a tap -- open for
  //     that long; with C.reserveOn = 'gesture' it then waits for the visitor's next scroll or touchend, so the
  //     request follows a user action instead of the retire. Codes are never gated this way.
  //   · C.reserveIdleMs (0 = off): a reserve also waits until the visitor has not tapped (touchend/touchcancel)
  //     for that long, counted from the engine's start while there was no tap yet. The last tap restarts it.
  //   · reserve slots (`[data-tgr-reserve]`) have no code: they are defined here, at release, from the ad
  //     unit and sizes of our first own slot that went through display().
  //   · reserve wrappers take no height unless a reserve is in flight or showing an ad (0.4.65). Measured on stage B
  //     cut 1 (visint ASSESSMENT-B-cut1.md §4): the held wrapper (20 px div + 5 px margin) under the dead codes moved
  //     the edge of the page's refresh link 395 -> 421 px and cost 10-16 % of the taps that reload the LP. An empty
  //     box is neither an ad nor the link. The printer emits the wrapper with class tgr-fold (height, margin 0);
  //     the engine unfolds it at release (the div must have a box for GPT to render into) and folds it again when
  //     the reserve renders empty (never refreshed: no impressionViewable; never retired under v2), is destroyed,
  //     leaves the page or fails. A folded wrapper sits exactly where the unfolded one would start, so a held
  //     reserve counts as on screen when its 20 px div WOULD be half on screen there: the same decision 0.4.64 made.
  //     Where the reserve lands is unchanged: the whole background is the refresh link, so no placement avoids it.
  // What it does not own: the life of a slot (retire block), the player, the arm guard, slot refresh.
  //
  // Telemetry: every decision is a `vi:adqueue` event with `eng:'v2'` and `k` (the data-tgr-k column), and
  // is also kept on window.__tgrAdQueue (<= 64) for the beacon to replay when it attaches late.
  // Every row (0.4.66) also carries the finger state the engine decides with: td 1 while touching() holds (a
  // touchstart without its touchend, younger than touchStaleMs), else 0; mt ms since the last touchend or
  // touchcancel (absent before the first one). Stamped last, so a beacon without names for them drops these first.
  //   init   the engine ran: seats, rsv, cool_ms, io (IntersectionObserver present).
  //   release  also carries gap_ms: ms since the last freed seat (the bare-background window it left open), and
  //            ges_ms: ms since the last touchend or scroll (absent before the first one).
  //            A reserve release also carries, read right after its wrapper unfolded (before any creative): wt, wh
  //            (the wrapper's viewport box, px), vh (viewport height), cov (share of the viewport the ad containers
  //            cover, 0.01 steps, capped at 1) and idle_ms (ms since the last tap, or since the engine started).
  //   wrap   googletag.cmd reached the engine: b ok | nodisplay (display() missing, nothing is held).
  //   cool   a release was deferred by the empty-render cooldown, once per cooldown: wait_ms, held.
  //   state  on hide and pagehide, what is still waiting and why: live, held, rsv_held, seen_held,
  //          cool_left, notpl, why (the gate that holds the first waiting slot:
  //          fly | touch | seats | cool | unseen | notpl | gap | gesture | quiet | none | idle).
  //          `quiet` is the reserveIdleMs gate (not `idle`: that already means nothing is waiting); w_quiet is
  //          sent on reserve pages only.
  //   tpl    the reserve template capture on our first own display(): b ok | nosize | noslot, n sizes.
  //          Retried on the next display() until one is ok, so noslot can repeat.
  //          plus w_fly, w_touch, w_seats, w_cool, w_unseen, w_notpl, w_gap, w_gesture: ms a waiting slot spent behind each
  //          gate this visit (tallied at every pump, attributed to the gate that held at the start of the gap).
  //   err    a fault the engine swallowed: at (where), m (message, 32 chars); at most 8 per load.
  // The PHP printer adds `refuse` (b nongpt | noclock | hide) when slot_engine=v2 was asked for and refused.
  try {
    var SEATS = Math.max(1, Math.min(5, +C.seats || 1));
    var RESERVE = +C.reserve > 0;
    var SETTLE_MS = +C.settleMs > 0 ? +C.settleMs : 8000;
    // A touchstart whose touchend never arrives (the WebView handed the gesture to an ad, the app went to
    // the background) must not block releases for the rest of the visit.
    var TOUCH_STALE_MS = +C.touchStaleMs > 0 ? +C.touchStaleMs : 5000;
    var EMPTY_COOL_MS = (C.emptyCoolMs === undefined || C.emptyCoolMs === null || !(+C.emptyCoolMs >= 0)) ? 30000 : +C.emptyCoolMs;
    var RETRY = [60, 180, 400, 700, 1100];
    var RSV_GAP = +C.reserveGapMs > 0 ? Math.min(60000, +C.reserveGapMs) : 0;
    var RSV_JIT = +C.reserveGapJitterMs > 0 ? Math.min(60000, +C.reserveGapJitterMs) : 0;
    var RSV_ON = C.reserveOn === 'gesture' ? 'gesture' : 'timer';
    var RSV_IDLE = +C.reserveIdleMs > 0 ? Math.min(120000, +C.reserveIdleMs) : 0;

    var g = window.googletag = window.googletag || { cmd: [] };
    var P = window.performance;
    var held = [];
    var seat = {};
    var at = {};
    var box = {};
    var live = 0;
    var fly = null;
    var flyT = 0;
    var touchAt = 0;
    var tpl = null;
    var coolUntil = 0;
    var coolT = 0;
    var coolSaid = 0;
    var errs = 0;
    var lastState = '';
    var gateWhy = 'idle';
    var gateAt = -1;
    var waited = { fly: 0, touch: 0, seats: 0, cool: 0, unseen: 0, notpl: 0, gap: 0, gesture: 0 };
    var freeAt = -1;
    var gapNeed = 0;
    var gestAt = -1;
    var gapT = 0;
    var wantGesture = false;
    // ⭐ ALREADY MEANS "gpt.js ARRIVED AND WE WRAPPED display". Set at the top of the g.cmd callback,
    // and deliberately NOT set when g.display is missing (that path emits wrap b='nodisplay'), so
    // `wrapped` is an exact witness to GPT having turned up. It is reported in the exit state as
    // `gptw` because ⛔ `notpl` HAS BEEN NAMING TWO DIFFERENT THINGS: it reads "no template", but
    // the template is cloned from a live GPT slot, so on a load where gpt.js never arrives `notpl`
    // is what the engine reports -- and that is the overwhelming majority of them. Measured
    // 2026-09-19 on the stage D window, three independent instruments agreeing: of loads exiting
    // with `notpl` binding, `wrap b='ok'` fired on 0 of 975 (uae) and 1 of 876 (waplus),
    // `ad_impression.gpt_ready` on 0 of 983 and 1 of 880, and `dwell.gpt_proto` was empty on 987 of
    // 988. They are not visitors who left early: median engine age at the exit row is 31.4 s and
    // dwell p50 is 36 s. Estate-wide, `dwell.gpt_ready` is false on 3.33% to 18.79% of loads
    // depending on network.
    var wrapped = false;
    var bootAt = P && P.now ? P.now() : Date.now();
    var tapAt = -1;
    var quietT = 0;
    if (RESERVE) waited.quiet = 0;

    function now() { return P && P.now ? P.now() : Date.now(); }
    function has(o, k) { return Object.prototype.hasOwnProperty.call(o, k); }
    function el(id) { try { return document.getElementById(id); } catch (e) { return null; } }

    // The kode_iklan column a slot came from (1..5), or 10+N for reserve N; null for anything else.
    function kOf(id) {
      try {
        var e = el(id);
        var w = e && e.closest ? e.closest('[data-tgr-k]') : null;
        return w ? +w.getAttribute('data-tgr-k') : null;
      } catch (e1) { return null; }
    }

    function emit(r, id, x) {
      try {
        var d = { slot: id, r: r, live: live, held: held.length, cap: SEATS, pt: P && P.now ? Math.round(P.now()) : null };
        if (x) { for (var k in x) { if (has(x, k)) d[k] = x[k]; } }
        d.eng = 'v2';
        d.k = typeof id === 'string' ? kOf(id) : null;
        d.td = touching() ? 1 : 0;
        if (tapAt >= 0) d.mt = Math.round(now() - tapAt);
        try { var L = window.__tgrAdQueue = window.__tgrAdQueue || []; if (L.length < 64) L.push(d); } catch (e2) {}
        var ev;
        try { ev = new CustomEvent('vi:adqueue', { detail: d }); }
        catch (e3) { ev = document.createEvent('CustomEvent'); ev.initCustomEvent('vi:adqueue', false, false, d); }
        document.dispatchEvent(ev);
      } catch (e) {}
    }

    // A swallowed fault is still a fault: a broken engine must not read as an idle one.
    function oops(at, e) {
      try {
        if (errs >= 8) return;
        errs++;
        emit('err', null, { at: at, m: String((e && e.message) || e || '').slice(0, 32) });
      } catch (e1) {}
    }

    // Ours = inside one of the plugin's ad containers, decided from the DOM exactly as retire decides it.
    function ours(id) {
      try {
        var e = el(id);
        if (!e) return false;
        var c = document.querySelectorAll('.display-ads-container');
        for (var i = 0; i < c.length; i++) { if (c[i].contains(e)) return true; }
      } catch (e2) {}
      return false;
    }
    function isReserve(id) {
      var e = el(id);
      return !!(e && e.getAttribute && e.getAttribute('data-tgr-reserve'));
    }
    function covered() {
      try { return document.documentElement.classList.contains('tgr-cover-active'); } catch (e) { return false; }
    }
    function touching() { return touchAt > 0 && now() - touchAt < TOUCH_STALE_MS; }

    // At least half of the div inside a real viewport, on a visible tab with no cover drawn over it.
    // ⛔ Both inputs must be real: a viewport that reads 0 and a zero-height box (display:none) are not seen.
    // geo: geometry only, the tab's visibility ignored -- for telemetry (blocker, state), never for a release.
    function seen(id, geo) {
      try {
        var e = el(id);
        if (!e || (!geo && document.hidden) || covered()) return false;
        var h = window.innerHeight || (document.documentElement && document.documentElement.clientHeight) || 0;
        if (!(h > 0)) return false;
        var r = e.getBoundingClientRect();
        if (RESERVE && isReserve(id)) {
          var w = wrapOf(id);
          if (w && folded(w)) { var wt = w.getBoundingClientRect().top; r = { top: wt, bottom: wt + 20, height: 20 }; }
        }
        if (!(r.height > 0)) return false;
        return Math.min(r.bottom, h) - Math.max(r.top, 0) >= r.height * 0.5;
      } catch (e2) { return false; }
    }

    // Reserve wrappers (header): folded = class tgr-fold, no height and no margin.
    function wrapOf(id) {
      try { var e = el(id); return e && e.closest ? e.closest('[data-tgr-k]') : null; } catch (e1) { return null; }
    }
    function folded(w) { try { return w.classList.contains('tgr-fold'); } catch (e) { return false; } }
    function fold(id, on) {
      try { var w = wrapOf(id); if (w) { if (on) w.classList.add('tgr-fold'); else w.classList.remove('tgr-fold'); } } catch (e) {}
    }
    // Share of the viewport under our ad containers (they catch every tap on them), 0..1 in 0.01 steps.
    function coverage() {
      try {
        var vw = window.innerWidth || 0, vh = window.innerHeight || 0, a = 0;
        if (!(vw > 0 && vh > 0)) return null;
        var cs = document.querySelectorAll('.display-ads-container');
        for (var i = 0; i < cs.length; i++) {
          var r = cs[i].getBoundingClientRect();
          a += Math.max(0, Math.min(r.right, vw) - Math.max(r.left, 0)) * Math.max(0, Math.min(r.bottom, vh) - Math.max(r.top, 0));
        }
        return Math.min(1, Math.round(a / (vw * vh) * 100) / 100);
      } catch (e) { return null; }
    }
    function quietAt() { return Math.max(bootAt, tapAt) + RSV_IDLE; }

    // A seat belongs to a slot, not to a count: only a seated id can return one, exactly once.
    function unseat(id) {
      if (!has(seat, 'k:' + id)) return false;
      delete seat['k:' + id];
      live = live > 0 ? live - 1 : 0;
      return true;
    }
    function isHeld(id) {
      for (var i = 0; i < held.length; i++) { if (held[i] === id) return true; }
      return false;
    }

    // Held divs are watched for crossing half visible; a crossing only runs pump(), which still decides.
    var io = null;
    try {
      if (window.IntersectionObserver) {
        io = new window.IntersectionObserver(function (es) {
          for (var i = 0; i < es.length; i++) {
            if (es[i].isIntersecting && es[i].intersectionRatio >= 0.5) { pump(); return; }
          }
        }, { threshold: [0, 0.5] });
      }
    } catch (e0) { io = null; }
    function watch(id) {
      try { var e = el(id); if (io && e) { box['k:' + id] = e; io.observe(e); } } catch (e1) {}
    }
    function unwatch(id) {
      var k = 'k:' + id;
      var w = has(at, k) ? Math.round(now() - at[k]) : null;
      delete at[k];
      try { if (io && box[k]) io.unobserve(box[k]); } catch (e1) {}
      delete box[k];
      return w;
    }
    function hold(id, b) {
      held.push(id);
      at['k:' + id] = now();
      watch(id);
      tally();
      emit('hold', id, b ? { b: b } : null);
    }

    function later() { for (var i = 0; i < RETRY.length; i++) setTimeout(pump, RETRY[i]); }

    // The slot in flight settles exactly once: on its render, on failure, when its div leaves, or after
    // SETTLE_MS. Only then may the next held slot go, because before a creative lands every div is 20 px
    // tall and all of them look visible at once.
    function settle(id, why) {
      if (fly !== id) return;
      fly = null;
      clearTimeout(flyT);
      if (why !== 'render') emit('settle', id, { b: why });
      later();
    }

    // Captured when one of our own slots goes through display(): by the time a reserve is released every
    // slot of ours may already be destroyed, and getSlots() would no longer list it.
    function capture(id) {
      if (tpl) return;
      try {
        var ss = g.pubads().getSlots();
        for (var i = 0; i < ss.length; i++) {
          if (ss[i].getSlotElementId() !== id) continue;
          var z = [], sz = ss[i].getSizes ? ss[i].getSizes() : [];
          for (var j = 0; j < sz.length; j++) {
            var s = sz[j];
            if (s && s.getWidth) z.push([s.getWidth(), s.getHeight()]);
            else if (typeof s === 'string') z.push(s);
          }
          if (z.length) tpl = { p: ss[i].getAdUnitPath(), z: z };
          emit('tpl', id, { b: z.length ? 'ok' : 'nosize', n: z.length });
          return;
        }
        emit('tpl', id, { b: 'noslot' });
      } catch (e1) { oops('capture', e1); }
    }

    // Drop what can never be served: a seated slot whose div left the page returns its seat, a held slot
    // whose div left the page is dropped.
    function sweep() {
      try {
        for (var k in seat) {
          if (has(seat, k) && !el(k.slice(2))) unseat(k.slice(2));
        }
        for (var i = 0; i < held.length; i++) {
          if (el(held[i])) continue;
          var id = held.splice(i, 1)[0];
          i--;
          emit('drop', id, { held_ms: unwatch(id) });
        }
      } catch (e) { oops('sweep', e); }
    }

    // Page order, so the next release is always the highest slot still waiting. Missing divs sort last.
    function byPage(a, b) {
      var x = el(a), y = el(b);
      if (!x || !y) return x ? -1 : (y ? 1 : 0);
      if (x === y) return 0;
      return (x.compareDocumentPosition(y) & 4) ? -1 : 1;
    }

    function pump() {
      try {
        sweep();
        tally();
        if (fly !== null && !el(fly)) settle(fly, 'gone');
        if (fly !== null || touching() || live >= SEATS) return;
        var wait = coolUntil - now();
        if (wait > 0) {
          if (held.length && coolSaid !== coolUntil) { coolSaid = coolUntil; emit('cool', null, { wait_ms: Math.round(wait) }); }
          if (!coolT) coolT = setTimeout(function () { coolT = 0; pump(); }, Math.ceil(wait) + 5);
          return;
        }
        held.sort(byPage);
        for (var i = 0; i < held.length; i++) {
          var cand = held[i];
          if (!seen(cand)) continue;
          var rsv = isReserve(cand);
          if (rsv && !tpl) continue;
          if (rsv) {
            var rg = rsvGate(now());
            if (rg === 'gap') {
              if (!gapT) gapT = setTimeout(function () { gapT = 0; pump(); }, Math.ceil(freeAt + gapNeed - now()) + 5);
              continue;
            }
            if (rg === 'gesture') { wantGesture = true; continue; }
            if (rg === 'quiet') {
              if (!quietT) quietT = setTimeout(function () { quietT = 0; pump(); }, Math.ceil(quietAt() - now()) + 5);
              continue;
            }
          }
          held.splice(i, 1);
          live++;
          seat['k:' + cand] = 1;
          fly = cand;
          flyT = setTimeout((function (id) { return function () { settle(id, 'timeout'); }; })(cand), SETTLE_MS);
          var rx = { held_ms: unwatch(cand) };
          if (freeAt >= 0) rx.gap_ms = Math.round(now() - freeAt);
          // ges_ms: ms since the visitor's last touchend or scroll (absent: none yet), to tune the gesture gate.
          if (gestAt >= 0) rx.ges_ms = Math.round(now() - gestAt);
          if (rsv) {
            fold(cand, false);
            try {
              var rb = wrapOf(cand).getBoundingClientRect();
              rx.wt = Math.round(rb.top);
              rx.wh = Math.round(rb.height);
            } catch (e5) {}
            rx.vh = window.innerHeight || 0;
            rx.cov = coverage();
            rx.idle_ms = Math.round(now() - Math.max(bootAt, tapAt));
          }
          emit('release', cand, rx);
          // ⛔ RE-ARM THE RESERVE GATES ON A RESERVE RELEASE, or the next reserve is judged against THIS
          // one's window -- which this one's own gesture already satisfied. Unreachable while
          // slot_engine_reserve = 1 (a load never holds two reserve codes) and reachable the moment it is 2.
          // ⚠ After the emit, never before: rx.gap_ms is computed from freeAt above and would read 0.
          // Reserve releases only. An ordinary code being released fills a seat rather than freeing one, and
          // moving freeAt there would change the gap stage C was measured on.
          if (rsv) markFree();
          try {
            if (rsv) {
              var sl = g.defineSlot(tpl.p, tpl.z, cand);
              if (!sl) throw new Error('defineSlot');
              sl.addService(g.pubads());
            }
            g.__tgrDisplay(cand);
          } catch (e3) {
            if (rsv) fold(cand, true);
            unseat(cand);
            emit('fail', cand);
            settle(cand, 'fail');
          }
          tally();
          return;
        }
      } catch (e4) { oops('pump', e4); }
    }

    // The retire block announces every destroy and every refusal. Only a destroy (no `b`) or a refusal that
    // means the slot can never be retired frees its seat: `gone` (div left) and `oop` (taller than 480 px).
    // `noown` is not ours and holds no seat. `sched` (0.4.66) only says a click retire was queued: nothing left the
    // page, so it must not even re-run pump().
    document.addEventListener('vi:adretire', function (ev) {
      try {
        var x = (ev && ev.detail) || {};
        if (x.b === 'sched') return;
        if (RESERVE && typeof x.slot === 'string' && (!x.b || x.b === 'gone') && isReserve(x.slot)) fold(x.slot, true);
        if (typeof x.slot === 'string' && (!x.b || x.b === 'gone' || x.b === 'oop') && unseat(x.slot)) {
          emit('free', x.slot, { b: x.b || 'retire' });
          markFree();
          tally();
          if (fly === x.slot) settle(x.slot, 'retired');
        }
        later();
      } catch (e5) { oops('retire', e5); }
    }, false);

    g.cmd.push(function () {
      try {
        if (wrapped) return;
        if (typeof g.display !== 'function') { emit('wrap', null, { b: 'nodisplay' }); return; }
        wrapped = true;
        g.__tgrDisplay = g.display;
        try {
          g.pubads().addEventListener('slotRenderEnded', function (ev) {
            try {
              var id = ev.slot.getSlotElementId();
              if (RESERVE && ev.isEmpty && isReserve(id)) fold(id, true);
              if (ev.isEmpty && ours(id)) coolUntil = now() + EMPTY_COOL_MS;
              if (ev.isEmpty && unseat(id)) { emit('free', id, { b: 'empty', cool_ms: EMPTY_COOL_MS }); markFree(); tally(); later(); }
              settle(id, ev.isEmpty ? 'empty' : 'render');
            } catch (e9) { oops('render', e9); }
          });
        } catch (e10) { oops('listen', e10); }
        // ⛔ display() is called exactly once per decision. A fault in the decision falls through to one plain
        //    call; a throw from display() itself reaches the snippet, after the slot hands its seat back.
        // ⛔ A second display() of a seated slot passes (`dup`); of a held slot it stays queued once.
        g.display = function (id) {
          var seated = false;
          try {
            if (typeof id !== 'string' || !ours(id)) {
              emit('pass', typeof id === 'string' ? id : null, { b: 'foreign' });
            } else {
              if (RESERVE) capture(id);
              if (has(seat, 'k:' + id)) {
                emit('pass', id, { b: 'dup' });
              } else if (isHeld(id)) {
                emit('hold', id, { b: 'dup' });
                return undefined;
              } else if (live < SEATS) {
                live++;
                seat['k:' + id] = 1;
                seated = true;
                emit('pass', id);
              } else {
                hold(id);
                return undefined;
              }
            }
          } catch (e6) { oops('display', e6); }
          if (!seated) return g.__tgrDisplay(id);
          try { return g.__tgrDisplay(id); } catch (e8) { unseat(id); emit('fail', id); throw e8; }
        };
        emit('wrap', null, { b: 'ok' });
      } catch (e7) { oops('wrap', e7); }
    });

    // A freed seat opens the bare-background window; its length is drawn once per freed seat.
    function markFree() {
      freeAt = now();
      gapNeed = RSV_GAP + (RSV_JIT ? Math.floor(Math.random() * (RSV_JIT + 1)) : 0);
    }
    // '' when a reserve may go now, else the reserve gate that holds it.
    function rsvGate(t) {
      if (freeAt >= 0 && (RSV_GAP || RSV_JIT || RSV_ON === 'gesture')) {
        var ready = freeAt + gapNeed;
        if (t < ready) return 'gap';
        if (RSV_ON === 'gesture' && !(gestAt >= ready)) return 'gesture';
      }
      if (RSV_IDLE && t < quietAt()) return 'quiet';
      return '';
    }

    // The first gate holding the waiting slots, in pump's own order; idle when nothing waits.
    // ⛔ Read from geometry (seen(id, true)): on a hidden tab every slot would read unseen, and the exit itself would
    //    be named as the gate -- measured 2026-09-17 (visint analysis/q7): 49 of 80 `unseen` exit gates were that.
    function blocker(t) {
      if (!held.length) return 'idle';
      if (fly !== null) return 'fly';
      if (touching()) return 'touch';
      if (live >= SEATS) return 'seats';
      if (coolUntil > t) return 'cool';
      var anySeen = false, open = false, gate = '';
      for (var i = 0; i < held.length; i++) {
        if (!seen(held[i], true)) continue;
        anySeen = true;
        if (isReserve(held[i])) {
          if (!tpl) { if (!gate) gate = 'notpl'; continue; }
          var rg = rsvGate(t);
          if (rg) { if (gate !== 'gap') gate = rg; continue; }
        }
        open = true;
      }
      if (!anySeen) return 'unseen';
      return open ? 'none' : (gate || 'none');
    }
    function tally() {
      try {
        var t = now();
        if (has(waited, gateWhy) && gateAt >= 0) waited[gateWhy] += t - gateAt;
        gateWhy = blocker(t);
        // A hidden interval belongs to no gate: nothing can be released while the visitor is away.
        gateAt = document.hidden ? -1 : t;
      } catch (e) { oops('tally', e); }
    }

    // What is still waiting when the visitor leaves, and the first gate holding it. Deduplicated: a hide
    // followed by pagehide with nothing changed sends one row.
    function state() {
      try {
        sweep();
        var t = now(), rsvHeld = 0, seenHeld = 0, notpl = 0, i;
        for (i = 0; i < held.length; i++) {
          var rs = isReserve(held[i]);
          if (rs) rsvHeld++;
          if (rs && !tpl) notpl++;
          if (seen(held[i], true)) seenHeld++;
        }
        // The gate and seen_held come from geometry (blocker, seen(id, true)), so a hide names the gate that holds
        // the slot rather than the hide itself, and a pagehide after the hide reads the same.
        tally();
        var why = gateWhy;
        // ⭐ `rwhy` IS THE RESERVE'S OWN VERDICT, UNMASKED. `blocker()` returns the FIRST gate in
        // priority order and checks `seats` BEFORE the reserve's own gates, so on the 41.6% / 42.6%
        // of reserve-holding loads that exit on `seats` nobody can tell what would have blocked next.
        // Every estimate of what freeing a seat would buy is a guess without this. `rsvGate` is pure
        // -- it only reads freeAt, gapNeed, gestAt and the RSV_* config -- so calling it a second
        // time here cannot change what the engine does. Null when no reserve is waiting, so the
        // field never invites a reading about a load that had nothing to release.
        var x = { live: live, rsv_held: rsvHeld, seen_held: seenHeld, cool_left: Math.max(0, Math.round(coolUntil - t)), notpl: notpl, why: why,
                  gptw: wrapped ? 1 : 0, rwhy: rsvHeld ? rsvGate(t) : null };
        for (var g in waited) { if (has(waited, g)) x['w_' + g] = Math.round(waited[g]); }
        var sig = [live, held.length, rsvHeld, seenHeld, notpl, why, wrapped ? 1 : 0, x.rwhy].join('|');
        if (sig === lastState) return;
        lastState = sig;
        emit('state', null, x);
      } catch (e) { oops('state', e); }
    }

    try {
      var cap = { passive: true, capture: true };
      document.addEventListener('touchstart', function () { touchAt = now(); }, cap);
      var up = function () { touchAt = 0; gestAt = tapAt = now(); wantGesture = false; later(); };
      document.addEventListener('touchend', up, cap);
      document.addEventListener('touchcancel', up, cap);
      // Only a reserve waiting for a gesture needs scroll: the flag keeps this listener free otherwise.
      document.addEventListener('scroll', function () { gestAt = now(); if (wantGesture) { wantGesture = false; later(); } }, cap);
      document.addEventListener('visibilitychange', function () { if (document.hidden) state(); else { lastState = ''; touchAt = 0; later(); } }, false);
      // The delay layer lifts on a plain timer in another block, and nothing announces it. Polled until it is
      // gone; the lift itself is the only moment that re-runs pump().
      if (covered()) {
        var coverPoll = setInterval(function () {
          if (covered()) return;
          clearInterval(coverPoll);
          later();
        }, 250);
      }
      if (RESERVE) {
        var queueReserves = function () {
          try {
            var rs = document.querySelectorAll('[data-tgr-reserve]');
            for (var i = 0; i < rs.length; i++) {
              var rid = rs[i].id;
              if (!rid || isHeld(rid) || has(seat, 'k:' + rid)) continue;
              hold(rid, 'reserve');
            }
            later();
          } catch (e2) { oops('reserve', e2); }
        };
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', queueReserves, false);
        else queueReserves();
      }
    } catch (e11) { oops('boot', e11); }
    // Its own try, LAST: a WebView without window.addEventListener must not cost the reserve queue above.
    try { window.addEventListener('pagehide', state, false); } catch (e12) { oops('pagehide', e12); }
    emit('init', null, { seats: SEATS, rsv: +C.reserve > 0 ? +C.reserve : 0, cool_ms: EMPTY_COOL_MS, io: io ? 1 : 0 });
  } catch (e) {}
}
