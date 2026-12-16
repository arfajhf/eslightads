<?php
if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
?>

<?php if ((int)(bool)$this->landing_settings['is_skeleton_preserved']) :?>
<script>
let tie_wrapper = document.getElementById('tie-wrapper');
if (tie_wrapper) {
    tie_wrapper.removeAttribute('id');
}
</script>
<?php endif; ?>

<div class="hidden-text">
    <?php if (!empty($this->landing_settings['inject_keywords'])) :  ?>
        <p>Keyword : <?= $this->landing_settings['inject_keywords'] ?></p>
    <?php endif; ?>
    <?= $this->_description() ?>
</div>
<?php if (isset($this->settings_template_builder['floating_video']) && $this->settings_template_builder['floating_video'] === 'no') : ?>
<script>
const videoCustomHTML = document.querySelector('video');
if (videoCustomHTML) {
    videoCustomHTML.id = 'videoplayer';
    console.info('Override the custom video ID tag to \'videoplayer\'');
}
</script>
<?php endif; ?>
<script>
    const loadurl = <?= wp_json_encode($refresh_url, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const closeVideoButton = document.getElementById('closeButton');
    const video = document.getElementById('videoplayer');
    const playButton = document.getElementById('playButton');
    const videoSpinner = document.getElementById('videoLoadingSpinner');
    const closeAdBtn = document.getElementById('close-pop-button');

<?php if (TigerROI_Helpers::get_option('video_randpos_enabled', true)) : ?>
    // Acak posisi vertikal player kontinu di rentang margin atas%..bawah%. Anchor bottom:0
    // lalu geser via transform (compositor, tanpa reflow). Tinggi player pasti dari awal
    // (aspect-ratio di video-player.php) -> diukur sekali. Min gap 1/3 rentang. resize
    // hanya menjepit (bukan acak ulang) kecuali lebar berubah; jangan pindah saat disentuh
    // atau saat menimpa slot iklan. Trigger: init, auto-pause, resume(vi:adclick).
    // resize fires several times a second while scrolling (mobile URL bar), so nothing
    // reached from there may read geometry or write style.
    (function () {
        var TOP_PCT = <?= intval(TigerROI_Helpers::get_option('video_randpos_top', 10)) ?>;
        var BOTTOM_PCT = <?= intval(TigerROI_Helpers::get_option('video_randpos_bottom', 10)) ?>;
        var MIN_GAP_RATIO = 1 / 3, TOUCH_BLOCK_MS = 1000, RESIZE_DEBOUNCE_MS = 250;
        <?php /*
// ⭐ DO NOT MOVE THE PAGE WHILE THE VISITOR'S TAPS ARE STILL QUEUED. 0 = OFF, and off is
// the default, so this is inert until someone arms it.
//
// MEASURED, not assumed: Google discounts clicks landing within 1 s of the main thread
// un-freezing — in-page, cell-pure, 09-01..09-08, conservation 0,8540 against 0,9967 in
// the flat family and 0,7241 against 0,7620 in the tall one. The class is 17,20% / 13,70%
// of clicks, about 92.360 over eight days. And this page freezes hard: blocking_ms p50
// 1.338 ms against Google's 200 ms "good" bar, 19,8 long tasks per load, p90 longest
// single task over a second.
//
// ⚠ WHAT IS MEASURED AND WHAT IS NOT. That clicks near a freeze are discounted is
// measured. That OUR repositions cause it is NOT — 93-94% of near-shift clicks have no
// reposition within 3 s, and the thing that actually moves the page is GPT resizing a
// slot from placeholder to creative. So this is not a fix for that channel. It is a
// refusal to ADD a layout change at the one moment a queued tap is about to land on it,
// which is the compound failure neither measurement covers alone. It ships OFF and with
// a tape row so it can be judged rather than believed.
        */ ?>
        var BUSY_BLOCK_MS = <?= max(0, min(3000, intval(TigerROI_Helpers::get_option('video_randpos_busy_block_ms', 0)))) ?>;
<?php
// ⭐ MOVE ONLY WHEN THE PLAYER IS ACTUALLY COVERING AN AD, for the named triggers. 'off' is the
// default and emits nothing, so the page stays byte-identical until a row arms it.
// MEASURED 2026-09-16, stylefemale, 3 h: 1.135 ad clicks landed < 1 s after a player move with the
// visitor's tap AFTER the move — a tap aimed at the player that met what the move uncovered. 1.057
// (93 %) followed a move that started from a position covering NO ad, i.e. a move that could not
// protect anything: interval 529 of 535, retire 296 of 354, pause 232 of 242. Retire's real rescues
// (covering → clear, 18,7 % of its moves) all start from a covering position and are kept.
// ⭐ `pause` IS NOW OFFERED, AS `all`, and the sentence this comment used to carry — "deliberately
// not offered: it is the lure, owned by a live experiment (lure_gate_v1)" — was about ARMING it, not
// about shipping it. Checked before changing it: L25 `lure_gate_v1` varies `lure_min_ads`,
// `timer_auto_pause_video` and `ad_stop_hold_for_lure`, and touches this key nowhere, so an unset
// enum member cannot interfere with it. The value is inert until a row sets it.
// ⛔ AND THE MISCLICK REASONING ABOVE DOES NOT CARRY TO `pause` — see the whitelist entry. Taps after
//    a pause move come a median 3.0 s later and 1 in 8,401 meets the misclick definition, so judging
//    `all` on `misclick_per_visitor` would pass vacuously. It is a MOVEMENT change and must be read
//    as one, with `cover_origin_move_per_visitor` carried forward as the guard.
        $_tgr_rp_cover = (string) TigerROI_Helpers::get_option('video_randpos_only_covering', 'off');
        if (!in_array($_tgr_rp_cover, ['retire', 'interval', 'both', 'all'], true)) $_tgr_rp_cover = 'off';
?>
        if (!(BUSY_BLOCK_MS >= 0 && BUSY_BLOCK_MS <= 3000)) BUSY_BLOCK_MS = 0;
        var lastLongTaskAt = 0;
        <?php /*
// ⛔ Wrapped and feature-detected: PerformanceObserver exists everywhere we serve, but
//    the 'longtask' entry type does not (no Safari), and an unsupported type THROWS on
//    observe() rather than returning quietly. A throw here would kill the repositioner
//    IIFE and take the whole floating player with it.
        */ ?>
        try {
            if (BUSY_BLOCK_MS > 0 && typeof PerformanceObserver === 'function') {
                new PerformanceObserver(function (list) {
                    var e = list.getEntries();
                    if (e.length) lastLongTaskAt = Date.now();
                }).observe({ entryTypes: ['longtask'] });
            }
        } catch (e) {}
        // ⛔ JEDA MINIMUM ANTAR PERPINDAHAN, dan retire per-slot yang membuatnya perlu. Jam
        // per-HALAMAN dulu menghancurkan semua slot dalam SATU panggilan destroy() ⇒ satu
        // reposisi. Jam per-slot menghancurkannya satu per satu, jadi tiap slot memicu reposisinya
        // sendiri. Terukur pada uji tangan 2026-09-01 (`4dt264h2cg`): tiga perpindahan berturut
        // pada 33.395 / 33.645 / 33.896 ms — 250 ms terpisah, satu per slot. `pause` dan `retire`
        // juga terlihat mendarat 217 ms terpisah.
        //
        // ⛔ INI TRAILING, BUKAN LEADING, DAN ITU YANG PENTING. Perpindahan yang dihitung pada
        // pemicu PERTAMA membaca tata letak saat dua slot lain masih berdiri, lalu mendarat di
        // ruang yang sedang runtuh. Yang benar adalah menghitung SEKALI, sesudah debunya turun —
        // alasan yang sama kenapa destroy() sudah menunggu iframe-nya benar-benar hilang.
        // Pemicu pertama sesudah masa tenang tetap berpindah SEKETIKA; hanya burst yang digabung.
        var MIN_MOVE_GAP_MS = 700;
        // ⛔⛔⛔ JALUR KLIK MENGALAH, DAN INI PERBAIKAN CACAT — bukan preferensi. Diukur se-armada
        // 2026-09-01 pada 27.191 perpindahan: reposisi yang dipicu KLIK mendarat DI ATAS iklan
        // **93,7%** kali, menutupi median 211 px. Bandingkan jalur `retire`: **9,3%**.
        //
        // Sebabnya urutan, bukan pilihan posisi. Saat pengunjung kembali dari klik iklan, BELUM
        // ADA slot yang dipensiunkan — halaman berada di kondisi paling padat. `nb` mengukurnya:
        // 26 kandidat sama-baiknya pada jalur klik vs 45 pada interval. `pick()` memilih minimum
        // dengan benar; minimumnya saja yang bukan nol. Retire-on-click membebaskan pitanya
        // ~1,8 dtk kemudian (terukur: klik 5.907 ms → retire 7.692 ms), terlambat.
        //
        // ⇒ Jalur klik tidak pernah berpindah di tepi depan. Ia menunggu, dan perpindahan NYATA
        //   mana pun — biasanya `retire` — mendahuluinya dan membatalkannya.
        //
        // ⛔⛔ DAN TESIS ASLINYA TERBANTAH — jendelanya dipendekkan karena itu. Alasan semula:
        //    "jangan pindah ke halaman yang masih penuh, tunggu retire membebaskan ruang".
        //    `ov0` (tutupan di posisi ASAL) mengukurnya begitu ia ada, dan pada 693 perpindahan
        //    se-armada: **NOL** yang memperburuk tutupan — 578 sama, 115 justru membaik, rerata
        //    −3,1 px. Per pemicu pun nol, jalur klik termasuk (33 sampel). Player mendarat di atas
        //    iklan karena iklannya memenuhi layar, BUKAN karena berpindah; posisi yang ia
        //    tinggalkan menutupi sebanyak itu juga.
        //
        // ⇒ Yang tersisa dari mekanisme ini bukan lagi soal tutupan, melainkan JUMLAH GERAKAN —
        //   keluhan yang memang nyata. Jadi ia dipertahankan tapi jendelanya dipangkas: pendahulu
        //   `retire` tiba pada p50 **161 ms**, dan 1.000 ms sudah menangkap ~80% pendahuluan
        //   sementara memotong jeda yang terasa jadi separuh. 2.000 ms adalah tebakan saya dari
        //   SATU uji tangan; 1.000 adalah pilihan dari 229 pendahuluan nyata.
        var CLICK_YIELD_MS = 1000;

        var box = null, boxHeight = 0, lastBottom = null, lastAppliedPx = null, lastTouchAt = 0;
        var lastMoveAt = 0, gapTimer = null, gapWhy = null, yieldTimer = null;
        var lastWidth = window.innerWidth, resizeTimer = null, retryTimer = null, widthDirty = false;

        function ensureBox() {
            if (!box) {
                box = document.querySelector('.my-video');
                if (box) { box.style.top = 'auto'; box.style.bottom = '0px'; }
            }
            return box;
        }
        function measure() { if (ensureBox()) boxHeight = box.offsetHeight; }
        function bounds() {
            var vh = window.innerHeight;
            return { lo: vh * BOTTOM_PCT / 100, hi: vh - vh * TOP_PCT / 100 - boxHeight };
        }
        function adRects() {
            var out = [], nodes = document.querySelectorAll('iframe[id^="google_ads_iframe"], iframe[id^="aswift_"]');
            for (var i = 0; i < nodes.length; i++) {
                var r = nodes[i].getBoundingClientRect();
                if (r.height > 0) out.push(r);
            }
            return out;
        }
        function apply(bottomPx) {
            lastBottom = bottomPx;
            var px = -Math.round(bottomPx);
            if (px === lastAppliedPx) return false; // clamping usually lands on the same pixel
            lastAppliedPx = px;
            box.style.transform = 'translate3d(0,' + px + 'px,0)';
            return true;
        }

        // ⭐ SALURAN NIAT REPOSISI — pola yang sama dengan `vi:adrefresh` di blok refresh, yang
        // sudah didengar beacon (lp.js). Sampai ini ada, reposisi player tidak meninggalkan JEJAK
        // APA PUN: beacon punya 13 sub-kode video dan nol untuk reposisi, jadi pertanyaan "berapa
        // persen reposisi se-armada yang mendarat DI ATAS iklan" tak terjawab, dan satu hari penuh
        // pernah dihabiskan men-debug mekanisme yang tak bisa dilihat siapa pun kecuali mata.
        //
        // Angkanya tidak dihitung ulang untuk laporan ini: `pick()` SUDAH menghitung overlapPx
        // untuk 65 kandidat demi memilih, lalu membuangnya. Yang dilaporkan adalah kandidat yang
        // menang — nol biaya layout tambahan.
        // ⭐ CATATAN LENGKAP, BUKAN CUPLIKAN. Tiap perpindahan posisi yang benar-benar terjadi
        // dilaporkan, DAN tiap pemicu yang DITOLAK juga — sebab tanpa baris penolakan, "fitur
        // tidak pernah jalan" dan "tidak ada yang perlu dipindah" adalah data yang sama persis.
        // Blok refresh di berkas ini sudah belajar itu dengan mahal; reposisi mewarisinya.
        //
        // ⚠ `ov` HANYA ADA DI JALUR `pick`. Jalur clamp sengaja tidak membaca geometri (lihat
        // clampOnly — ia berjalan di dalam resize, yang menyala beberapa kali per detik saat
        // menggulir), jadi di sana overlap TIDAK DIKENAL. Tidak dikenal dilaporkan sebagai
        // ketiadaan field, tidak pernah sebagai nol.
        var REPOS_CAP = 200, reposN = 0;
        var lastRects = [];
        // Apa yang pick() LIHAT saat memilih. Ketiganya sudah dihitung untuk memilih dan lalu
        // dibuang, jadi melaporkannya nol biaya — dan tanpa mereka `y` adalah satu angka tanpa
        // konteks: tak bisa dibedakan "player berhenti di tepi layar karena margin mengalah pada
        // iklan" dari "player memang di situ", padahal itu justru perilaku yang dikirim 09-01.
        var lastLo = null, lastHi = null, lastNb = null;
        function announcePos(bottomPx, ovPx, why, block, fromPx, ovFrom) {
            if (reposN >= REPOS_CAP) return;
            try {
                var d = { r: why, c: ++reposN };
                // Posisi ASAL, supaya jarak tempuh bisa dihitung pembaca dan bukan diasumsikan.
                // null hanya pada reposisi pertama, saat memang belum ada asal.
                d.y0 = fromPx === null || fromPx === undefined ? null : Math.round(fromPx);
                if (block) d.b = block;
                else {
                    d.y = Math.round(bottomPx);
                    d.h = Math.round(boxHeight);
                    d.vh = window.innerHeight;
                    d.n = lastRects.length;
                    // Pita margin yang DIINGINKAN setelan. Kalau `y` jatuh di luar [lo, hi],
                    // itulah "margin mengalah pada tutupan iklan" — terlihat, bukan disimpulkan.
                    d.lo = lastLo === null ? null : Math.round(lastLo);
                    d.hi = lastHi === null ? null : Math.round(lastHi);
                    // Berapa dari 65 kandidat yang sama baiknya: kelegaan yang dimiliki pemilih.
                    // 1 berarti hanya ada satu posisi yang bisa dipakai di seluruh viewport.
                    d.nb = lastNb;
                    if (ovPx !== null) d.ov = Math.round(ovPx);
                    // ⭐ TUTUPAN DI POSISI ASAL, diukur pada rects YANG SAMA. Tanpa ini `ov`
                    // tidak bisa menjawab pertanyaan yang sebenarnya: apakah berpindah membuat
                    // keadaan LEBIH BURUK? Terukur se-armada 2026-09-01, 41,9% perpindahan
                    // mendarat di atas iklan — tapi kalau posisi asalnya juga menimpa sebanyak
                    // itu, berpindah tidak merugikan apa pun dan tak ada yang perlu diperbaiki.
                    // `ov0 < ov` adalah kerugian yang kita timpakan sendiri; itu yang dicari.
                    // Nol biaya layout: rects-nya sudah diukur pick() di tick yang sama.
                    d.ov0 = ovFrom === null || ovFrom === undefined ? null : Math.round(ovFrom);
                }
                <?php /*
// ⭐ `w` — ms yang GERBANG UMPAN tunggu melewati tenggatnya. Diset oleh blok umpan
// (closure lain, jadi lewat `window` seperti seluruh kanal itu) tepat sebelum ia
// memanggil kita.
// ⛔ MENGGAMBARKAN KAPAN UMPAN MENYALA, BUKAN KAPAN PLAYER BERPINDAH. Kalau
//    reposisi `pause`-nya diblokir (touch/gap/busy) lalu dicoba ulang, `w` ikut
//    di baris PENOLAKAN pertama — dan itu benar: di situlah umpannya menyala.
//    Membawanya ke baris perpindahan justru akan memberi tanggal yang salah.
// ⛔ DIKONSUMSI. Tanpa ini reposisi `pause` berikutnya di muat yang sama akan
//    melaporkan ulang tunggu yang sama dan tape membaca dua kali gerbang menggigit.
// ⛔ `0` HARUS bertahan: nol berarti "gerbang menyala seketika", yang berbeda dari
//    ABSEN yang berarti "gerbang mati". Karena itu tesnya `typeof … === 'number'`
//    dan bukan kebenaran nilainya.
                */ ?>
                if (why === "pause" && typeof window.__tgrLureWaitMs === "number") {
                    <?php /*
// `lw`, not `w`: lp.js already spends `w` on the ad_late_frame width and on the
// media `waiting` code, and 4.29.0's session counter had to be renamed off it.
                    */ ?>
                    d.lw = window.__tgrLureWaitMs;
                    window.__tgrLureWaitMs = null;
                }
                // Batasnya TERLIHAT, bukan senyap: baris terakhir menyatakan dirinya terpotong,
                // supaya "tidak ada reposisi lagi" tak pernah tertukar dengan "berhenti melapor".
                if (reposN === REPOS_CAP) d.cap = 1;
                var ev;
                try { ev = new CustomEvent("vi:adreposition", { detail: d }); }
                catch (e1) {
                    ev = document.createEvent("CustomEvent");
                    ev.initCustomEvent("vi:adreposition", false, false, d);
                }
                document.dispatchEvent(ev);
            } catch (e) {}
        }
        // Piksel iklan yang tertutupi player kalau ia berdiri di posisi ini.
        function overlapPx(bottomPx, rects) {
            var top = window.innerHeight - bottomPx - boxHeight, bot = top + boxHeight, sum = 0;
            for (var i = 0; i < rects.length; i++) {
                var o = Math.min(bot, rects[i].bottom) - Math.max(top, rects[i].top);
                if (o > 0) sum += o;
            }
            return sum;
        }
        // Sapu SELURUH viewport, bukan hanya rentang bermargin: margin atas/bawah itu preferensi
        // tampilan, sedangkan menutupi iklan itu soal kebijakan. Kalau satu-satunya ruang bebas ada
        // di tepi layar, margin yang mengalah — bukan sebaliknya.
        function pick() {
            var b = bounds(), rects = adRects();
            lastRects = rects; lastLo = b.lo; lastHi = b.hi; lastNb = null;
            var hiFull = window.innerHeight - boxHeight;
            if (hiFull <= 0) return b.lo;
            var minGap = (b.hi > b.lo ? b.hi - b.lo : hiFull) * MIN_GAP_RATIO;
            var best = [], bestScore = Infinity, i;
            for (i = 0; i <= 64; i++) {
                var cand = hiFull * i / 64;
                // Tumpang tindih mendominasi; di dalam margin cuma pemutus seri.
                var score = overlapPx(cand, rects) * 1000 + ((cand < b.lo || cand > b.hi) ? 1 : 0);
                if (score < bestScore) { bestScore = score; best = [cand]; }
                else if (score === bestScore) best.push(cand);
            }
            lastNb = best.length;
            for (var t = 0; t < 12; t++) {
                var c = best[Math.floor(Math.random() * best.length)];
                if (lastBottom === null || Math.abs(c - lastBottom) >= minGap) return c;
            }
            return best[Math.floor(Math.random() * best.length)];
        }
        // `why` menamai PEMICUNYA — init · pause · click · interval · resize · retire · ext.
        // Tanpa itu, tiap baris di tape terlihat sama dan pertanyaan "reposisi yang mana yang
        // mendarat di atas iklan" tidak bisa dijawab per-mekanisme.
        function reposition(why) {
            if (!ensureBox()) return;
            // One retry chain only; each blocked trigger used to start its own and they
            // survived as long as the visitor kept touching.
            if (Date.now() - lastTouchAt < TOUCH_BLOCK_MS) {
                if (retryTimer === null) {
                    // Alasan pemicu aslinya ikut ke percobaan ulang; kalau tidak, tiap penundaan
                    // sentuhan akan mencuci asal-usulnya jadi "retry" yang tak bisa ditelusuri.
                    retryTimer = setTimeout(function () { retryTimer = null; reposition(why); }, TOUCH_BLOCK_MS);
                }
                announcePos(null, null, why, "touch", lastBottom);
                return;
            }
            <?php /*
// Same shape as the touch block above, and deliberately so: one retry chain, the
// original trigger carried through, and a REFUSAL ROW rather than silence — without
// the row, "blocked because the thread was busy" and "never triggered" are the same
// data. `busy` joins touch/yield/gap in the tape's refusal vocabulary.
            */ ?>
            if (BUSY_BLOCK_MS > 0 && Date.now() - lastLongTaskAt < BUSY_BLOCK_MS) {
                if (retryTimer === null) {
                    retryTimer = setTimeout(function () { retryTimer = null; reposition(why); }, BUSY_BLOCK_MS);
                }
                announcePos(null, null, why, "busy", lastBottom);
                return;
            }
            if (why === "click" && yieldTimer === null) {
                yieldTimer = setTimeout(function () { yieldTimer = null; move("click"); }, CLICK_YIELD_MS);
                announcePos(null, null, why, "yield", lastBottom);
                return;
            }
            if (why === "click") { announcePos(null, null, why, "yield", lastBottom); return; }
            var since = Date.now() - lastMoveAt;
            if (lastMoveAt && since < MIN_MOVE_GAP_MS) {
                // Burst. Simpan pemicu TERAKHIR — dialah yang menjelaskan tata letak akhir — dan
                // hitung sekali saat jendelanya habis. Satu rantai saja, seperti retryTimer.
                gapWhy = why;
                if (gapTimer === null) {
                    gapTimer = setTimeout(function () {
                        gapTimer = null;
                        var w = gapWhy; gapWhy = null;
                        move(w);
                    }, MIN_MOVE_GAP_MS - since);
                }
                // ⛔ Penolakannya adalah BARIS, bukan kesunyian: tanpa ini "burst digabung" dan
                // "pemicunya tidak pernah menyala" adalah data yang sama persis.
                announcePos(null, null, why, "gap", lastBottom);
                return;
            }
            move(why);
        }
        function move(why) {
            if (!boxHeight) measure();
            var y0 = lastBottom;
<?php if ($_tgr_rp_cover !== 'off') : ?>
<?php /* ⛔ A BARE NEW ENUM MEMBER EMITS A SINGLE-VALUE TEST AUTOMATICALLY, WHICH IS WHY `both` NEEDED
    ITS OWN BRANCH AND `all` NEEDS ONE TOO. Without it, `all` would emit `why === "all"` — a string
    no trigger ever passes — and the gate would be delivered, accepted, and match nothing: not off,
    not on, just never true. That is the same silent-inert shape as the helpers coercion, reached by
    a different road. */ ?>
            if (y0 !== null && <?= $_tgr_rp_cover === 'all' ? '(why === "retire" || why === "interval" || why === "pause")' : ($_tgr_rp_cover === 'both' ? '(why === "retire" || why === "interval")' : 'why === ' . wp_json_encode($_tgr_rp_cover)) ?>
                && overlapPx(y0, adRects()) === 0) {
                announcePos(null, null, why, "clear", y0);
                return;
            }
<?php endif; ?>
            var y = pick();
            if (apply(y)) {
                lastMoveAt = Date.now();
                // Perpindahan nyata mendahului klik yang sedang mengalah: pitanya sudah dipilih
                // pada tata letak yang lebih baru daripada yang bisa dilihat klik itu.
                if (yieldTimer !== null) { clearTimeout(yieldTimer); yieldTimer = null; }
                announcePos(y, overlapPx(y, lastRects), why, null, y0,
                            y0 === null ? null : overlapPx(y0, lastRects));
            } else {
                announcePos(null, null, why, "same", y0);
            }
        }
        function clampOnly() {
            // No measure() here: width is 100% and aspect-ratio is locked, so player height
            // cannot change on a height-only resize, and offsetHeight would force layout.
            if (lastBottom === null || !ensureBox()) return;
            var b = bounds();
            var y0 = lastBottom;
            lastLo = b.lo; lastHi = b.hi;
            var y = Math.min(Math.max(lastBottom, b.lo), Math.max(b.lo, b.hi));
            if (apply(y)) announcePos(y, null, "clamp", null, y0);
        }

        // Pemanggil luar (auto-pause, vi:adclick, retire) boleh menamai dirinya sendiri; yang
        // tidak menamai jatuh ke "ext" alih-alih hilang dari catatan.
        window.tgrRandomizeVideoPos = function (why) {
            reposition(typeof why === 'string' && why ? why : 'ext');
        };


        document.addEventListener('touchstart', function () { lastTouchAt = Date.now(); }, { passive: true, capture: true });
        window.addEventListener('resize', function () {
            // Latch the width change: reading only the last event would let a height-only
            // resize swallow a rotation that arrived earlier in the debounce window.
            if (window.innerWidth !== lastWidth) { lastWidth = window.innerWidth; widthDirty = true; }
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
                if (widthDirty) { widthDirty = false; measure(); reposition("resize"); } else { clampOnly(); }
            }, RESIZE_DEBOUNCE_MS);
        });

        measure();
        reposition("init"); // (a) on init
    })();
<?php else : ?>
    window.tgrRandomizeVideoPos = function (why) {}; // pengacakan posisi dimatikan via Settings
<?php endif; ?>

    // ---- ABR / HLS bootstrap (Tahap 3) ----------------------------------
    // Aktif HANYA jika <video> memakai data-hls-src (URL manifest .m3u8).
    // Untuk sumber progresif (.webm/.mp4), src sudah terpasang dan blok ini
    // tidak melakukan apa pun — perilaku identik dengan sebelum ABR.
    // Listener spinner/error di bawah tetap berlaku (hls.js attach ke elemen
    // <video> yang sama dan memicu event media native).
    (function () {
        if (!video) return;
        const hlsSrc = video.getAttribute('data-hls-src');
        if (!hlsSrc) return;

        function _hideBrokenVideo() {
            const c = document.querySelector('.my-video');
            if (c) c.style.display = 'none';
        }

        // Safari / iOS: HLS native, tanpa library tambahan.
        if (video.canPlayType('application/vnd.apple.mpegurl')) {
            video.src = hlsSrc;
            return;
        }

        function startHls() {
            if (typeof Hls === 'undefined' || !Hls.isSupported()) {
                _hideBrokenVideo();
                return;
            }
            const hls = new Hls({
                capLevelToPlayerSize: true, // jangan tarik 720p ke player kecil
                startLevel: 0,              // mulai rendition TERENDAH -> frame pertama cepat, minim buffering awal
                startFragPrefetch: true,    // prefetch fragment pertama saat manifest diparse
                maxBufferLength: 30,        // buffer cukup untuk cegah stall, tanpa over-fetch
                maxMaxBufferLength: 60
            });
            // Error handling tahan-banting: JANGAN bunuh video pada error yang bisa
            // dipulihkan hls.js. Satu segment gagal/timeout (NETWORK) -> muat ulang;
            // MEDIA error -> recover. Sembunyikan hanya bila benar-benar tak pulih.
            let _hlsNetRetry = 0;
            hls.on(Hls.Events.FRAG_LOADED, function () { _hlsNetRetry = 0; });
            hls.on(Hls.Events.ERROR, function (evt, data) {
                if (!data || !data.fatal) return; // non-fatal: hls.js pulih sendiri
                if (data.type === Hls.ErrorTypes.NETWORK_ERROR) {
                    if (_hlsNetRetry++ < 3) {
                        hls.startLoad();       // segment/manifest gagal -> coba lagi
                    } else {
                        try { hls.destroy(); } catch (e) {}
                        _hideBrokenVideo();
                    }
                } else if (data.type === Hls.ErrorTypes.MEDIA_ERROR) {
                    hls.recoverMediaError();
                } else {
                    try { hls.destroy(); } catch (e) {}
                    _hideBrokenVideo();
                }
            });
            hls.on(Hls.Events.MANIFEST_PARSED, function () {
                // Cap kualitas ke <=480p. Player floating selalu kecil; tanpa ini
                // 720p bisa terpicu oleh device pixel ratio tinggi di mobile
                // (capLevelToPlayerSize mengalikan lebar player x DPR) -> boros.
                let cap = -1;
                hls.levels.forEach(function (lvl, i) {
                    if (lvl.height && lvl.height <= 480) cap = i;
                });
                if (cap >= 0) hls.autoLevelCapping = cap;
            });
            hls.loadSource(hlsSrc);
            hls.attachMedia(video);
        }

        if (typeof Hls !== 'undefined') {
            startHls();
        } else {
            const s = document.createElement('script');
            s.src = "<?= TIGERROI_PLUGIN_URL ?>assets/vendor/hls/hls.min.js";
            s.async = true;
            s.onload = startHls;
            s.onerror = _hideBrokenVideo;
            document.head.appendChild(s);
        }
    })();
    // ---- end ABR / HLS bootstrap ----------------------------------------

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

    if (closeVideoButton) {
        closeVideoButton.addEventListener('click', function() {
            var videoElement = document.querySelector('.my-video');

            if (videoElement) {
                videoElement.style.display = 'none';
            }
        });
    }

    if (closeAdBtn) {
        closeAdBtn.addEventListener('click', function() {
            const popAds = document.querySelector('.display-ads-container');
            if (popAds) {
                popAds.style.opacity = '0';
            }
        });
    }

    function togglePlay() {
        if (video) {
            if (video.paused) {
                video.play();
                // Spinner awal sudah selesai saat resume; buffering lanjutan
                // ditangani indikator loading bawaan hls.js, bukan spinner ini.
                if (playButton) playButton.style.display = 'none';
                if (closeVideoButton) closeVideoButton.style.display = 'none';
            } else {
                video.pause();
            }
        }
    }
    if (video) {
        var _vidStarted = false;

        // Spinner tampil sejak awal (default CSS display:flex). Sembunyikan HANYA
        // saat video BENAR-BENAR mulai bergerak (frame pertama diputar), BUKAN saat
        // data siap (`canplay`/`loadeddata`). Ini menghapus jeda "poster diam ~2
        // detik" antara data siap dan playback benar-benar jalan. Inline
        // display:none bersifat permanen (mengalahkan CSS) & tak ada kode yang
        // menampilkannya kembali -> event `waiting` saat buffering HLS tidak
        // memicu spinner ini lagi (buffering ditangani indikator bawaan hls.js).
        function _hideSpinner() {
            if (videoSpinner) videoSpinner.style.display = 'none';
        }

        // `playing`: playback benar-benar dimulai/resume (frame bergerak) -> ini
        // titik yang tepat untuk menghilangkan spinner, tanpa delay.
        video.addEventListener('playing', function() {
            _vidStarted = true;
            _hideSpinner();
            if (playButton) playButton.style.display = 'none';
            if (closeVideoButton) closeVideoButton.style.display = 'none';
        });

        // Jaring pengaman: begitu currentTime maju, video faktanya sedang jalan.
        video.addEventListener('timeupdate', function() {
            if (video.currentTime > 0) {
                _vidStarted = true;
                _hideSpinner();
            }
        });

        // Autoplay muted seharusnya jalan; tapi bila diblokir browser, jangan
        // biarkan spinner berputar selamanya di atas poster. Deteksi penolakan
        // autoplay SECARA EKSPLISIT lewat promise play(): HANYA bila play() ditolak
        // browser kita sembunyikan spinner & tampilkan tombol play manual. Bila
        // play() sukses, spinner tetap sampai `playing`/`timeupdate` yang
        // sesungguhnya — tidak ada lagi timer buta 3 dtk yang menyembunyikan
        // spinner sebelum frame benar-benar bergerak. Gap `canplay`->`playing` di
        // HLS/MSE bisa >1 dtk; itulah sumber "jeda ~3 dtk setelah spinner hilang".
        video.addEventListener('canplay', function() {
            if (_vidStarted) return;
            var _p = video.play();
            if (_p && typeof _p.then === 'function') {
                _p.catch(function() {
                    if (_vidStarted) return; // playback keburu mulai lewat jalur lain
                    _hideSpinner();
                    if (playButton) playButton.style.display = 'flex';
                });
            }
        });

        // Sumber video gagal dimuat (URL mati / format tak didukung): hentikan spinner
        // dan sembunyikan container agar tidak berputar selamanya.
        video.addEventListener('error', function() {
            _hideSpinner();
            var _brokenVideo = document.querySelector('.my-video');
            if (_brokenVideo) _brokenVideo.style.display = 'none';
        });

        // `play` (play() dipanggil, belum tentu sudah bergerak): hanya urus tombol.
        // JANGAN sembunyikan spinner di sini agar spinner tetap tampil sampai
        // frame benar-benar diputar.
        video.addEventListener('play', function() {
            if (playButton) playButton.style.display = 'none';
            if (closeVideoButton) closeVideoButton.style.display = 'none';
        });

        video.addEventListener('pause', function() {
            _hideSpinner();
            // Tampilkan play button dan close button hanya setelah video benar-benar pernah mulai
            if (_vidStarted && playButton) playButton.style.display = 'flex';
            if (_vidStarted && closeVideoButton) closeVideoButton.style.display = 'block';
        });
    }

    <?php
    // Auto-pause. Unchanged: pause once per playback, and reposition on that pause.
    $tgr_pause_ms = intval($this->generateRandomTimer($this->landing_settings['timer_auto_pause_video']));
    // ⭐ AD-AWARE LURE GATE. 0 is OFF and is the default, so the branch below emits the ORIGINAL
    // block byte for byte. The no-op is textual, not merely behavioural -- "it computes the same
    // thing" is an argument, and a diff of the emitted JS is evidence.
    // ⭐ RE-READ, NOT BORROWED. The retire block reads this same key at its own config section far
    // below; this file's house rule (see the refresh block) is that a gate depending on another
    // block's locals breaks silently the day that block is reordered. Re-reading an option is
    // cheap and cannot drift.
    // ⛔ WHY THE LURE BLOCK NEEDS IT AT ALL: the two coordination flags below are only ever READ
    //    by retire, and only when the hold is on. Emitting them unconditionally made the
    //    default-off branch differ from the live 0.4.52 build by three assignments — harmless,
    //    but it broke the one property that makes this release provably inert. With this, the
    //    default branch is byte-identical to what is in production today.
    $tgr_hold_for_lure = (bool) TigerROI_Helpers::get_option('ad_stop_hold_for_lure', false);
    $tgr_lure_min_ads  = intval($this->landing_settings['lure_min_ads'] ?? 0);
    $tgr_lure_wait_max = intval($this->landing_settings['lure_wait_max_ms'] ?? 8000);
    /*
    ⭐⭐⭐ THE PAUSE CAP. `timer_auto_pause_max` stops the lure after the Nth pause that ACTUALLY
    HAPPENED. 0 = unlimited and is the default, so the fragments below are empty strings and the
    emitted JS is byte-identical to the build in production — the same property the hold flags above
    are written to preserve.

    ⛔⛔ THE COUNTER COUNTS PAUSES, NOT FIRINGS, AND THAT IS THE WHOLE CORRECTNESS OF THE KEY.
    `__tgrAP.n` counts DECISION firings: it is incremented before the test below, so it also counts
    the visits where an earlier ad click suppressed the pause ('c') and where the video was already
    paused ('v'). The evidence that priced this cap — an ordinal hazard on the loads that REACHED
    pause k — is defined on pauses. Capping `n` would be a threshold moved to a different quantity
    from the one measured, so the counter is separate and lives INSIDE the `if`, after video.pause().

    ⛔⛔ AND A CAPPED FIRING STILL LEAVES A ROW. If the suppressed case returned early, "the cap is
    working" and "the cap never fired" would be indistinguishable in the tape, and we would have
    deleted a class from the data in order to measure a change to that class. So `__tgrAP` is written
    exactly as before and the capped case gets its own `s` value, 'm', which reaches dwell and clicks
    through lp.js >= 4.59.0 as `ap_s` at no downstream cost and gives the read its numerator.
    ⛔ 'm' sits AFTER 'c' and 'v' in the ternary on purpose: it means "this firing would have paused
       and the cap stopped it", so a firing already suppressed for another reason keeps that reason.

    ⭐ It composes with `lure_min_ads` by construction and needs nothing extra: a pause DELAYED by
    the ad-aware gate and then fired counts, because the counter is incremented where the pause
    happens, and the gate's 250 ms re-polls are not firings and write no `__tgrAP`.
    */
    $tgr_ap_max     = intval($this->landing_settings['timer_auto_pause_max'] ?? 0);
    if ($tgr_ap_max < 0)  $tgr_ap_max = 0;
    if ($tgr_ap_max > 20) $tgr_ap_max = 20;
    /*
    ⛔⛔⛔ NOT ONE OF THESE FRAGMENTS MAY END A LINE IN THE TEMPLATE, AND THAT IS NOT STYLE.
    PHP swallows exactly one newline after `?>`. The first version of this put `<?= $_tgr_ap_inc ?>`
    at the end of the `tgrRandomizeVideoPos("pause"); // (b) on pause` line, so with the key UNSET
    the fragment was empty, the swallowed newline pulled the NEXT line up into that `//` comment,
    and the block's closing brace was commented out: `SyntaxError: Unexpected token ','` on every
    fleet page with a pause band and no cap -- which is the whole estate. It cost every line of JS
    on the page, not just the pause. The cap-SET case parsed, because the fragment opened with its
    own newline, so the suite that tested the cap could not see it; 40 lab tests on the UNSET page
    could, and did.
    => Each fragment now carries its own trailing space and is interpolated MID-LINE, so the empty
       state degrades to plain whitespace and no swallowed newline can ever reach a comment.
    */
    $_tgr_ap_decl = $tgr_ap_max >= 1 ? 'let _apDone = 0; ' : '';
    $_tgr_ap_s    = $tgr_ap_max >= 1 ? "_apDone >= {$tgr_ap_max} ? 'm' : " : '';
    $_tgr_ap_if   = $tgr_ap_max >= 1 ? " && _apDone < {$tgr_ap_max}" : '';
    $_tgr_ap_inc  = $tgr_ap_max >= 1 ? '_apDone++; ' : '';
    if ($tgr_pause_ms > 0 && $tgr_lure_min_ads < 1) : ?>

        if (video) {
            let seconds_pause = <?= $tgr_pause_ms ?>;
            <?= $_tgr_ap_decl ?>let _autoPauseTimer = null;
<?php /*
    ⛔⛔ ARMED MEANS "A LURE IS ACTUALLY PENDING", NOT "THIS PAGE HAS A LURE".
    The first version set this at PARSE time, to tell "has a lure" from "has none". That
    distinction is the wrong one and it would have cost reloads across a third of the live fleet.
    Measured 2026-09-10, 6 h: every masseffect host runs the whole machine normally -- interval
    repositions 17-25k, retire 4-6k, clicks 2-3k -- and fires a lure on 0,1-0,3% of loads, against
    55-79% on stylefemale. The block is emitted there; the video simply never plays, so `play`
    never fires and the timer is never created. A parse-time flag says "armed" on every one of
    those loads, and retire would then hold every slot for the full ceiling waiting for a timer
    that does not exist.
    ⇒ Set it where the timer is actually created, and clear it wherever the timer is cleared.
    ⛔ THIS IS A PHP COMMENT ON PURPOSE. It documents code that is NOT emitted at default, and a
       JS comment here would ship ~1,6 KB to every visitor on every load to explain a mechanism
       that is switched off -- and would break the byte-identity of the default branch against
       the build that is live in production. Documentation belongs in the source, not on the wire.
*/ ?>
            // One timer only: the video loops and can be played from several paths, so
            // without clearing they stack up and fire pause+reposition at random.
            video.addEventListener('play', () => {
                clearTimeout(_autoPauseTimer);
<?php if ($tgr_hold_for_lure) : ?>
                window.__tgrLureArmed = 1;
<?php endif; ?>
                _autoPauseTimer = setTimeout(() => {
<?php /* ⛔ __tgrLureFired is set BEFORE the suppress test below, never inside it. After an ad
    click __tgrSuppressAutoPause is permanently true, so a flag set inside that branch would stay
    false for the rest of the load — and the clicked load is precisely the one where retire must
    STOP holding slots alive. PHP comment for the same reason as above. */ ?>
<?php if ($tgr_hold_for_lure) : ?>
                    window.__tgrLureFired = 1;
<?php endif; ?>
<?php /* ⭐ G1 TELEMETRY, COLLECT-ONLY (0.4.66). The pause decision leaves a row only when it pauses AND
    randpos is on AND the load is under the 200-row reposition cap, so "the timer fired but a click
    suppressed it" and "the video was already paused" were invisible. `__tgrAP` is the outcome of the
    LAST firing, read by lp.js (>= 4.59.0) onto dwell (ap_s ap_t ap_n) and onto clicks (ap_s ap_n):
      s  'p' paused now | 'c' suppressed by an earlier ad click (__tgrSuppressAutoPause, which wins
         over 'v': after a click the suppression is the reason, and fake resume plays the video
         again anyway) | 'v' the video was already paused
      t  performance.now() at the firing, ms, rounded
      n  firings this load (the video loops, so one load can fire many times)
    It reads the same two inputs as the test below, BEFORE it, and writes one global nobody else reads.
    Wrapped: a throw here must never skip the pause. PHP comment so it costs visitors nothing. */ ?>
                    try { var _ap = window.__tgrAP; window.__tgrAP = { s: window.__tgrSuppressAutoPause ? 'c' : video.paused ? 'v' : <?= $_tgr_ap_s ?>'p', t: Math.round(performance.now()), n: (_ap ? _ap.n : 0) + 1 }; } catch (e) {}
                    // video_adclick_resume: after the first ad click, stop auto-pausing
                    if (!video.paused && !window.__tgrSuppressAutoPause<?= $_tgr_ap_if ?>) {
                        video.pause();
                        <?= $_tgr_ap_inc ?>tgrRandomizeVideoPos("pause"); // (b) on pause (auto-pause)
                    }
                }, seconds_pause);
            });
<?php if ($tgr_hold_for_lure) : ?>
            // ⛔ Cleared with the timer. A visitor who pauses the video themselves cancels the
            // lure, so nothing is pending any more and retire must stop waiting for it.
            video.addEventListener('pause', () => { clearTimeout(_autoPauseTimer); window.__tgrLureArmed = 0; });
<?php else : ?>
            video.addEventListener('pause', () => clearTimeout(_autoPauseTimer));
<?php endif; ?>
        }


    <?php elseif ($tgr_pause_ms > 0) : ?>

        if (video) {
            let seconds_pause = <?= $tgr_pause_ms ?>;
            let _lureMinAds   = <?= $tgr_lure_min_ads ?>;
            let _lureWaitMax  = <?= $tgr_lure_wait_max ?>;
            <?= $_tgr_ap_decl ?>let _autoPauseTimer = null;
            let _lureDueAt = 0;
            // ⭐ See the ungated branch for why this is set on `play` and not at parse.
            // Same single-timer discipline as the ungated branch: the video loops and can be
            // played from several paths, so without clearing, timers stack and fire at random.
            video.addEventListener('play', () => {
                clearTimeout(_autoPauseTimer);
                window.__tgrLureArmed = 1;
                _lureDueAt = 0;
                _autoPauseTimer = setTimeout(function tgrLureFire() {
                    // ⛔⛔ THE CEILING IS MEASURED FROM THE DEADLINE, NOT FROM `play`. The first
                    // version of this stamped the origin at `play`, but this callback does not
                    // run until `seconds_pause` ms later — so on the very first evaluation
                    // `now - origin` was already >= seconds_pause, and with the default ceiling
                    // of 8000 ms and any band whose draw is >= 8 s the gate could never hold at
                    // ALL. It was a no-op wearing the shape of a feature. The ceiling means
                    // "wait up to N ms PAST the deadline", so the deadline is the origin.
                    if (!_lureDueAt) _lureDueAt = Date.now();
                    // ⛔ THIS GATE DELAYS. IT NEVER CANCELS.
                    // A load whose ads never arrive still gets its pause once the ceiling
                    // elapses, exactly as it does today. Suppressing instead would delete a
                    // class from the data, and a class deleted from the data cannot be
                    // measured, only assumed.
                    //
                    // ⛔ AND IT FAILS OPEN. window.__viAvSlots is exported by the gate's beacon
                    // (lp.js), which is a SEPARATE artifact on a SEPARATE host with its own
                    // deploy path. If the beacon never loaded, or is an older build, the
                    // accessor is undefined and Infinity makes this branch transparent -- the
                    // lure fires on its normal schedule. A missing export must never be able to
                    // hold the lure back.
                    //
                    // ⭐ WHY VIEWABILITY AND NOT A FRAME COUNT: adAvSlots() counts slots that
                    // each met Google's own Active View bar (>=50% of their pixels for >=1
                    // continuous second). A slot that satisfies it CANNOT be in the refused
                    // class -- slot_visible_s = 0 is where 94.20% of our click shortfall sits,
                    // and a frame that merely EXISTS says nothing about being seen.
                    // ⛔⛔ WRAPPED, AND THE THROW CASE IS THE POINT. `__viAvSlots` is exported by
                    //    a SEPARATE artifact on a SEPARATE host with its own deploy path, and it
                    //    reads GPT and Active-View internals. If it ever throws, an unwrapped call
                    //    escapes this setTimeout callback: no re-poll is scheduled, the pause never
                    //    happens, __tgrLureFired is never set, and __tgrLureArmed stays 1 for the
                    //    rest of the load — so the gate stops DELAYING and starts SUPPRESSING, and
                    //    retire keeps holding slots for a lure that can no longer fire. That is
                    //    exactly what the comment above forbids: a class deleted from the data
                    //    cannot be measured, only assumed.
                    // ⇒ Any failure to READ viewability must read as "no reason to wait".
                    //   Same reasoning as the PerformanceObserver wrap earlier in this file.
                    var seen;
                    try {
                        seen = (typeof window.__viAvSlots === 'function')
                            ? window.__viAvSlots() : Infinity;
                    } catch (e) { seen = Infinity; }
                    if (seen < _lureMinAds && (Date.now() - _lureDueAt) < _lureWaitMax) {
                        _autoPauseTimer = setTimeout(tgrLureFire, 250);
                        return;
                    }
                    // ⭐ TELEMETRY, AND IT SHIPS WITH THE MECHANISM RATHER THAN AFTER IT.
                    // `w` is the ms this gate actually waited past the deadline: 0 means it
                    // fired immediately, a positive number means the gate BIT, and absent means
                    // the gate is off. Without it "the lure waited" can only be inferred from a
                    // shifted distribution, which is not evidence — a mechanism with no tape is
                    // a claim with no witness.
                    window.__tgrLureWaitMs = Date.now() - _lureDueAt;
                    window.__tgrLureFired  = 1;
<?php /* G1: same record as the ungated branch, written only when the gate lets the pause decision run (a
    250 ms re-poll is not a firing). */ ?>
                    try { var _ap = window.__tgrAP; window.__tgrAP = { s: window.__tgrSuppressAutoPause ? 'c' : video.paused ? 'v' : <?= $_tgr_ap_s ?>'p', t: Math.round(performance.now()), n: (_ap ? _ap.n : 0) + 1 }; } catch (e) {}
                    // video_adclick_resume: after the first ad click, stop auto-pausing
                    if (!video.paused && !window.__tgrSuppressAutoPause<?= $_tgr_ap_if ?>) {
                        video.pause();
                        <?= $_tgr_ap_inc ?>tgrRandomizeVideoPos("pause"); // (b) on pause (auto-pause)
                    }
                }, seconds_pause);
            });
            // ⛔ Cleared with the timer. A visitor who pauses the video themselves cancels the
            // lure, so nothing is pending any more and retire must stop waiting for it.
            video.addEventListener('pause', () => { clearTimeout(_autoPauseTimer); window.__tgrLureArmed = 0; });
        }


    <?php endif; ?>

    <?php
    // Periodic repositioning, independent of auto-pause -- the two never blocked each other,
    // and repositioning used to reach the page only as a side effect of the pause, so
    // disabling auto-pause silently disabled it too. "20" or a "10-30" range. Off by default.
    // Same semantics as generateRandomTimer(): "0-0" is the only off switch, min floors at 5s.
    $tgr_iv  = explode('-', TigerROI_Helpers::sanitize_range(TigerROI_Helpers::get_option('video_randpos_interval', '0')));
    $tgr_lo  = (int) $tgr_iv[0];
    $tgr_hi  = (int) end($tgr_iv);
    if ($tgr_lo !== 0 || $tgr_hi !== 0) { $tgr_lo = max($tgr_lo, 5); $tgr_hi = max($tgr_hi, $tgr_lo); }
    if ($tgr_lo > 0 && TigerROI_Helpers::get_option('video_randpos_enabled', true)) : ?>

        // Never touches playback, and reposition() already defers while a finger is down.
        // Redrawn every tick so the cadence is random too, not just the position.
        (function tick() {
            setTimeout(function () {
                tgrRandomizeVideoPos("interval"); // (d) on interval
                tick();
            }, <?= $tgr_lo * 1000 ?> + Math.random() * <?= ($tgr_hi - $tgr_lo) * 1000 ?>);
        })();

    <?php endif; ?>

    <?php if (TigerROI_Helpers::get_option('video_adclick_resume', false) && !empty($this->vi_token)) : ?>
    // Fake resume: pengunjung mengira meng-klik tombol resume padahal iklan.
    // vi:adclick (dari lp.js) mendeteksi klik iklan → tombol seolah merespon:
    // tampilkan loading ~2 dtk (kalau belum), lalu play video & matikan auto-pause.
    document.addEventListener('vi:adclick', function (e) {
        if (!e.detail || e.detail.n !== 1) return; // hanya klik iklan pertama
        window.__tgrSuppressAutoPause = true;      // tidak auto-pause lagi setelah ini
        tgrRandomizeVideoPos("click");             // (c) on resume (vi:adclick)
        var spinning = videoSpinner && videoSpinner.style.display !== 'none';
        if (videoSpinner && !spinning) videoSpinner.style.display = 'flex';
        setTimeout(function () {
            if (videoSpinner) videoSpinner.style.display = 'none';
            if (video) video.play();
            if (playButton) playButton.style.display = 'none';
            if (closeVideoButton) closeVideoButton.style.display = 'none';
        }, 250);
    });
    <?php endif; ?>

    <?php
    // Pensiunkan slot iklan: yang diklik, dan semuanya setelah N detik.
    //
    // Impresi lahir di menit pertama (98,7% slot dimuat <45 dtk, tidak ada refresh sama sekali),
    // sedangkan klik terus datang bermenit-menit. Jadi ekor sesi tidak menghasilkan apa-apa dan
    // hanya menumpuk klik tak sengaja. Tidak ada yang disembunyikan: iklan tampil dan bisa diklik
    // seperti biasa, lalu dihapus. Impresi & viewable-nya sudah terhitung sejak awal.
    //
    // ⛔ Slot yang diklik dipensiunkan SAAT PENGUNJUNG KEMBALI, bukan saat kliknya. Menghancurkan
    //    iframe yang sedang menavigasi bisa memutus click-through — Google sudah menghitung dan
    //    menagih kliknya. Timer juga tidak pernah menembak pada dokumen tersembunyi.
    // ⛔ Tanpa membungkus defineSlot: pakai pubads().getSlots(), API publik, jadi tidak menyentuh
    //    rantai .addService() yang kalau putus mematikan SEMUA iklan di halaman.
    //
    // Tes: tools/test-retire-slots/
    $_tgr_stop_click = (bool) TigerROI_Helpers::get_option('ad_stop_after_click', false);
    $_tgr_stop_secs  = (int)  TigerROI_Helpers::get_option('ad_stop_seconds', 0);
    $_tgr_stop_from_render = (bool) TigerROI_Helpers::get_option('ad_stop_from_render', false);
    $_tgr_stop_ours       = (bool) TigerROI_Helpers::get_option('ad_stop_ours_only', false);
    // ⭐ Where the per-slot countdown starts: at the slot's render (today) or at its first view.
    // ⛔ Only meaningful under the PER-SLOT clock — the page clock is one timer for the whole page,
    //    so "this slot's first view" names nothing there. Ignored, not half-applied, when off.
    $_tgr_stop_clock      = (string) TigerROI_Helpers::get_option('ad_stop_clock', 'render');
    $_tgr_stop_jitter     = (int) TigerROI_Helpers::get_option('ad_stop_jitter_s', 0);
    $_tgr_engine_v2       = $this->slotEngineV2();
    // ⭐ THE OTHER HALF OF THE AD-AWARE LURE. `lure_min_ads` makes the lure wait for the ads;
    // this makes the ads wait for the lure. Both default OFF, so installing the pair is a no-op.
    // ⛔ WITHOUT THIS THE GATE MAKES THINGS WORSE, NOT BETTER. The gate can only ever DELAY the
    //    lure, while the retire clock runs on regardless — so a gated lure is MORE likely to
    //    land on a page whose ads are already destroyed. Measured: 36,1% of pauses already fire
    //    after retire. Shipping `lure_min_ads` without this key would raise that.
    $_tgr_stop_hold_lure  = (bool) TigerROI_Helpers::get_option('ad_stop_hold_for_lure', false);
    $_tgr_stop_hold_max   = (int)  TigerROI_Helpers::get_option('ad_stop_hold_max_ms', 20000);
    // The 20 s floor exists so the PAGE timer cannot fire while slots are still arriving, and 0
    // stays off rather than becoming the most aggressive setting there is.
    // ⛔ That reason is per-PAGE. Under the per-slot clock every slot already gets its own N
    //    counted from its own render, so nothing can be cut short by arriving late, and only
    //    there is the floor lowerable at all.
    // ⛔ Never below a hard 10 s, and that literal lives here rather than in the override table:
    //    an impression is counted at render and Active View needs one continuous second, so 10
    //    is ten times the requirement and still a floor a signed token cannot walk through.
    $_tgr_stop_floor = 20;
    if ($_tgr_stop_from_render) {
        $_tgr_stop_floor_raw = (int) TigerROI_Helpers::get_option('ad_stop_floor_s', 0);
        if ($_tgr_stop_floor_raw > 0) {
            $_tgr_stop_floor = max(10, min(20, $_tgr_stop_floor_raw));
        }
    }
    $_tgr_stop_secs  = $_tgr_stop_secs > 0 ? max($_tgr_stop_floor, $_tgr_stop_secs) : 0;
    // ⛔ THE CLAMP THAT MAKES JITTER SYMMETRIC, and without it the feature quietly lies. A draw
    //    that lands under the floor is raised to the floor, which truncates the bottom of the
    //    range and lifts the mean: at stop 30 with jitter 15 the draw is [15,45] clamped to
    //    [20,45] and the mean moves 30 -> ~31,7. The comment on drawSecs() claims the mean is
    //    preserved so the arm contrast stays valid; that claim is only true once the jitter can
    //    never reach the floor. Bounded here, so the operator cannot get it wrong.
    $_tgr_stop_jitter = $_tgr_stop_secs > 0
        ? max(0, min($_tgr_stop_jitter, $_tgr_stop_secs - $_tgr_stop_floor))
        : 0;
    if (($_tgr_stop_click || $_tgr_stop_secs > 0) && empty($this->hide_ads)) : ?>
    (function () {
        try {
            var g = window.googletag = window.googletag || { cmd: [] };
            var STOP_CLICK = <?= $_tgr_stop_click ? 'true' : 'false' ?>;
            var STOP_SECS  = <?= max(0, $_tgr_stop_secs) ?>;
            var STOP_FROM_RENDER = <?= $_tgr_stop_from_render ? 'true' : 'false' ?>;
            var OURS_ONLY  = <?= $_tgr_stop_ours ? 'true' : 'false' ?>;
            var JITTER_S   = <?= max(0, min(30, $_tgr_stop_jitter)) ?>;
            // ⛔ SECOND FLOOR, a literal here rather than a number emitted by PHP. A floor that
            //    travels the same path it guards is not a floor. `!(x >= y)` also catches NaN.
            var FLOOR_S    = <?= max(10, min(20, $_tgr_stop_floor)) ?>;
            if (!(FLOOR_S >= 10)) FLOOR_S = 10;
            var HOLD_FOR_LURE = <?= $_tgr_stop_hold_lure ? 'true' : 'false' ?>;
            // ⛔ THE CEILING LIVES HERE, IN RETIRE, AND IT CANNOT LIVE ANYWHERE ELSE. The lure's
            //    own ceiling (`lure_wait_max_ms`) does not exist on a page that emits no lure
            //    block at all — and `timer_auto_pause_video` defaults to '0-0', so that is most
            //    pages. A hold whose bound lived in the lure would keep slots alive FOREVER
            //    there. Clamped to a literal ceiling for the same reason FLOOR_S is: a bound
            //    that travels the same path it guards is not a bound.
            var HOLD_MAX_MS = <?= max(0, min(60000, $_tgr_stop_hold_max)) ?>;
            if (!(HOLD_MAX_MS >= 0 && HOLD_MAX_MS <= 60000)) HOLD_MAX_MS = 20000;
            var heldMs = {};          // "k:"+eid -> ms this slot has been deferred, for the tape
            // Defer this slot's destruction? Three conditions, and the FIRST is the one that
            // makes the mechanism safe rather than expensive.
            //      1. A lure must actually be PENDING. `__tgrLureArmed` is set by the lure block
            //      when the timer is CREATED (on `play`) and cleared when it is cleared (on
            //      `pause`) — NOT at parse time. A page whose video never plays is therefore
            //      indistinguishable from a page with no lure, which is correct: for the
            //      purpose of holding a slot they are the same thing. If it is absent there is nothing to wait for,
            //      and a load with no lure must lose no reloads at all — that population is
            //      15,5%-25% of loads depending on the band, and it is exactly the population
            //      that refuted the earlier `ad_stop_trigger=lure` proposal. Waiting on a timer
            //      that was never created is the whole defect that design had.
            //   2. It must not have fired yet.
            //   3. We must still be inside the ceiling, measured PAST the slot's own deadline.
            // ⛔ Read through `window` on purpose: the lure is in a different closure and this
            //    file's house rule (see the refresh block) forbids borrowing another block's
            //    locals — a gate that depends on them breaks silently the day one is reordered.
            function heldForLure(dueMs, nowMs) {
                if (!HOLD_FOR_LURE) return false;
                if (!window.__tgrLureArmed) return false;
                if (window.__tgrLureFired) return false;
                return (nowMs - dueMs) < HOLD_MAX_MS;
            }
            var MAX_INPAGE_H = 480;   // plafon keras tiap slot in-page yang kita punya
            // ⚠ NOT A TUNABLE, AND DELIBERATELY NOT AN OVERRIDE KEY. It is the margin that keeps
            // a billed click from losing its landing page, so it must not be reachable by a
            // signed token that someone can set to 0.
            // ⛔ 15 s, halved from 30 on 2026-09-01, and the comment used to still claim 30. The
            //    margin only ever bites on a document that is STILL VISIBLE, because flush()
            //    returns early while hidden — a visitor who actually left travels the hidden path
            //    and is never timed out by this. So it covers the BLUR case, where focus moved
            //    into the ad frame and no navigation is coming at all.
            var CLICK_SAFE_MS = 15000;
            // ⛔ MONOTONIC. Date.now() moves when the device's wall clock moves — an ordinary NTP
            // correction on Android — and a jump FORWARD would retire a slot before its time,
            // destroying an ad that had not yet been paid for its exposure. Same reasoning, same
            // idiom as the refresh block below.
            var CLK = (window.performance && performance.now)
                ? function () { return performance.now(); }
                : function () { return Date.now(); };
            // Jam per-slot hanya menyala kalau diminta; tanpa kunci ini perilakunya identik
            // dengan sebelumnya (jam per-halaman dari waktu muat).
            var PER_SLOT = STOP_FROM_RENDER && STOP_SECS > 0;
            // ⛔ Gated on PER_SLOT, not just on the key: see the PHP note above.
            var VIEW_CLOCK = PER_SLOT && <?= $_tgr_stop_clock === 'view' ? 'true' : 'false' ?>;
            <?php /* slot_engine=v2 (its predicate already requires the per-slot clock, gated here again anyway). */ ?>
            var ENGINE_V2 = PER_SLOT && <?= $_tgr_engine_v2 ? 'true' : 'false' ?>;
            var watched = {};   // "k:"+element id -> 1, one viewport observer per slot, ever
            var renderAt = {};  // "k:"+element id -> monotonic time of that slot's first render
            var waited = {};    // "k:"+element id -> ms it spent unseen before its clock started
            var dueAt = {};     // "k:"+element id -> waktu monotonik saat slot itu jatuh tempo
            var drawn = {};     // "k:"+element id -> ambang detik yang BENAR-BENAR dipakai slot itu
            // ⛔ CADANGAN UNTUK TAPE, dan ia perlu ada. Di mode halaman, `drawn` diisi saat timer
            //    menembak dengan membaca slots() — yang mengembalikan [] kalau gpt.js belum masuk.
            //    Slot yang menyusul lalu dihancurkan tanpa entri, dan destroy() akan melaporkan
            //    STOP_SECS. Dengan jitter menyala itu ambang yang SALAH: tape akan bersaksi untuk
            //    angka yang tidak pernah dipatuhi timer, yang lebih buruk daripada tidak bersaksi.
            var defaultSecs = STOP_SECS;
            var whyOf = {};     // "k:"+element id -> "click" | "timer", untuk tapenya
            var pending = [];   // slots waiting for a visible document
            // ⛔ KEYS ARE PREFIXED, and that is not decoration. An ad div called "constructor",
            // "toString" or "__proto__" would hit the inherited Object.prototype member instead of
            // a missing entry: `retired[eid]` returns a function, reads as TRUE, and that slot is
            // treated as already retired and NEVER destroyed — while `queued[eid]` blocks the
            // clicked slot from ever entering `pending`. Ad div ids are operator-pasted text
            // across 40+ sites. The refresh block below already guards this; retire did not.
            var queued  = {};   // "k:"+element id -> 1, so one slot cannot enter `pending` twice
            var retired = {};   // "k:"+element id -> 1, so a slot is never destroyed twice
            var allDue  = false;

            function slots() {
                // getSlots() throws if pubads() is not ready yet; the caller runs inside
                // googletag.cmd so it is, but this stays defensive because a throw here would
                // otherwise escape into a visibilitychange handler the page also relies on.
                try { return g.pubads().getSlots() || []; } catch (e) { return []; }
            }

            function destroy(list) {
                if (!list || !list.length) return;
                var ids = [], i;
                for (i = 0; i < list.length; i++) {
                    try { ids.push(list[i].getSlotElementId()); } catch (e) {}
                }
                try { g.destroySlots(list); } catch (e) { return; }
                for (i = 0; i < ids.length; i++) {
                    retired["k:" + ids[i]] = 1;
                    var dk = "k:" + ids[i];
                    announceRetire(ids[i], drawn[dk] === undefined ? defaultSecs : drawn[dk],
                                   whyOf[dk] || "timer");
                }
                // Tunggu iframe-nya benar-benar hilang sebelum reposisi. destroySlots tidak
                // menjamin itu terjadi di task yang sama, dan satu frame terlalu cepat: pick() akan
                // membaca tata letak lama dan mengira pita yang baru kosong masih ditempati.
                // ⛔ TINGGI TIDAK PERNAH NOL. Tiap div slot GPT dirender dengan `min-height: 20px`
                // inline, jadi menunggu tinggi 0 tak pernah terpenuhi — ia hanya jatuh ke timeout.
                // Yang benar-benar hilang adalah IFRAME-nya.
                var tries = 0;
                var wait = setInterval(function () {
                    var still = false;
                    for (var k = 0; k < ids.length; k++) {
                        var el = document.getElementById(ids[k]);
                        if (!el) continue;
                        try { if (el.querySelector('iframe')) { still = true; break; } } catch (e) {}
                    }
                    if (still && ++tries <= 20) return;
                    clearInterval(wait);
                    if (window.tgrRandomizeVideoPos) window.tgrRandomizeVideoPos("retire");
                }, 50);
            }

            function eidOf(s) { try { return s.getSlotElementId(); } catch (e) { return null; } }

            // ⛔⛔⛔ getSlots() MENGEMBALIKAN SLOT YANG BUKAN KITA YANG DEFINISIKAN, dan sampai
            // kunci ini ada, retire menghancurkan semuanya. Auto ads milik Google menyuntikkan
            // unitnya sendiri sebagai `gpt_unit_/<network>/<pub>-tag_N`, dan diukur 2026-09-01
            // pada 48 jam data produksi: tinggi p50 **620–696 px**, maksimum **1.312**, dengan
            // **56–99% di atas plafon in-page 480 px** — sementara SETIAP slot kita berhenti
            // tepat di 480. Itu keluarga out-of-page, dan aturan terdekat menunjuk lurus ke kita:
            //
            //   "Interstitials served via dynamic allocation (for example, Ad Exchange, AdSense,
            //    or Google AdMob) can only be dismissed by the user."
            //    — support.google.com/admanager/answer/10320506
            //
            // Dan kita memang menghancurkannya, terukur: render lewat 30 dtk pada unit
            // `gpt_unit_*` turun 1,44% (control) → 0,89% (s30), ~7,2 SE — pola yang sama persis
            // dengan slot kita sendiri.
            //
            // ⭐ KEDUA GERBANG INI BUKAN RANCANGAN BARU. Blok refresh di berkas yang sama sudah
            // memakainya sebagai gerbang 8a/8b, lengkap dengan tesnya, dan ia menolak bahkan
            // me-REFRESH unit-unit itu — sementara retire menghancurkannya. Ini menyalin yang
            // sudah teruji, bukan menemukan yang baru.
            function ours(el) {
                try {
                    var cs = document.querySelectorAll(".display-ads-container");
                    for (var i = 0; i < cs.length; i++) if (cs[i].contains(el)) return true;
                } catch (e) {}
                return false;   // gagal-tertutup: DOM tak terbaca tidak memensiunkan apa pun
            }
            function outOfPage(sl, el) {
                try {
                    if (typeof sl.getOutOfPage === "function" && sl.getOutOfPage()) return true;
                } catch (e) {}
                try {
                    var r = el.getBoundingClientRect();
                    if (r && r.height > MAX_INPAGE_H) return true;
                } catch (e) { return true; }
                return false;
            }
            // Satu keputusan, dipakai jalur klik MAUPUN jalur jam.
            //
            // ⛔⛔⛔ DAN SETIAP PENOLAKAN DITULIS, sebab gerbang ini GAGAL-TERTUTUP dan itu pedang
            // bermata dua. Kalau sebuah div iklan tidak berada di dalam `.display-ads-container`,
            // slotnya tidak dilindungi — retire-nya MATI di situ. Diukur 2026-09-01 pada 3 hari
            // data: 15 host memakai id yang DITULIS TANGAN (`div-gpt-ad-jewelry-0`, `-care-0`,
            // `-bags-0`), 597.358 render = 35% render kita sendiri, dan apakah div itu di dalam
            // container adalah pertanyaan DOM yang TIDAK BISA dijawab dari basis data.
            //
            // Tanpa baris penolakan, dua keadaan ini menghasilkan tape yang identik:
            //   · gerbangnya bekerja  — unit Google diselamatkan, baris retire berkurang
            //   · retire-nya MATI     — iklan kita dilewati, baris retire berkurang
            // dan yang kedua berharga +18% pendapatan/request. `b` memisahkannya: `noown` pada
            // sebuah `div-gpt-ad-*` berarti IKLAN KITA baru saja kehilangan retire.
            var skipped = {};
            function noteSkip(eid, why) {
                var k = "k:" + eid;
                if (skipped[k]) return;     // sekali per slot, bukan sekali per tick 250 ms
                skipped[k] = 1;
                announceRetire(eid, null, null, why);
            }
            function inScope(sl, eid) {
                if (!OURS_ONLY) return true;
                var el = eid ? document.getElementById(eid) : null;
                if (!el) { noteSkip(eid, "gone"); return false; }
                if (!ours(el)) { noteSkip(eid, "noown"); return false; }
                if (outOfPage(sl, el)) { noteSkip(eid, "oop"); return false; }
                return true;
            }

            // Ambang yang benar-benar dipakai satu slot, dalam detik. ⛔ Pita `retire_spread`
            // bervariasi ANTAR pengunjung, jadi ia tidak berbuat apa pun terhadap keteraturan DI
            // DALAM satu halaman — tiap slot pengunjung itu tetap membawa ambang yang sama persis,
            // dan di bawah jam per-slot itu berarti tiap iklan hidup tepat sama lamanya. Jitter
            // simetris di sekitar STOP_SECS: rata-rata terjaga ⇒ kontras lengan tetap sah,
            // sementara tidak ada dua slot yang mati pada detik yang sama. Berlantai FLOOR_S,
            // lantai yang sama yang dipasang PHP, supaya jitter tak bisa menyeretnya ke bawah.
            // ⛔ PHP sudah memangkas JITTER_S ke (STOP_SECS - FLOOR_S), jadi lantai di sini tidak
            //    pernah menggigit dan rata-ratanya benar-benar terjaga. Ia tetap ada karena lantai
            //    yang hanya dijaga di satu sisi bukan lantai.
            function drawSecs() {
                if (JITTER_S <= 0) return STOP_SECS;
                var v = STOP_SECS + (Math.random() * 2 - 1) * JITTER_S;
                return v < FLOOR_S ? FLOOR_S : v;
            }
            // ⭐ TANPA INI, JITTER TAK BISA DIVERIFIKASI. Penghancuran slot tidak pernah tercatat
            // di mana pun: kita membongkar iklan dan tidak ada satu baris pun menuliskannya, jadi
            // "ambangnya tersebar" adalah klaim tanpa saksi. Nama & pola yang sama dengan
            // `vi:adrefresh` dan `vi:adreposition`; lp.js merekamnya sebagai `ad_retire`.
            function announceRetire(eid, secs, why, block) {
                try {
                    var d = { slot: eid, m: PER_SLOT ? "slot" : "page" };
                    // Dihancurkan ⇒ ambang + alasan. Dilewati ⇒ gerbang yang menolaknya.
                    // ⛔ Tidak pernah keduanya: sebuah baris yang membawa `s` DAN `b` akan
                    //    terbaca sebagai penghancuran yang tak pernah terjadi.
                    if (block) d.b = block;
                    else { d.s = Math.round(secs * 10) / 10; d.r = why; }
<?php /* G2 (0.4.66): a refusal never passes `why`; only the queued click row does, as b:'sched' r:'click'. */ ?>
                    if (block && why) d.r = why;
                    // ⭐ TELEMETRY, SHIPPED WITH THE MECHANISM. `hm` is the ms this slot was
                    // deferred waiting for the lure. Absent means it was never held — so the
                    // hold is observable directly instead of being inferred from a lifetime
                    // distribution that moved. Additive: no existing field changes meaning, and
                    // a row can carry `hm` alongside either `b` or `s`+`r`.
                    // ⛔ AND THE CONTRACT IS ONLY TRUE BECAUSE BOTH CLOCKS RECORD AN ACTUAL
                    //    HOLD. The per-slot path writes heldMs inside collect()'s hold branch;
                    //    the page path writes it only after `_pageHeld` has latched. Gating
                    //    page mode on the KEY instead stamped the 250 ms ticker's own lag onto
                    //    every row on the fleet-default path — the population a canary is made
                    //    of — and a hold that never bit must leave no mark, or there is nothing
                    //    left to measure the mechanism with.
                    var _hm = heldMs["k:" + eid];
                    if (_hm) d.hm = _hm;
                    // ⭐ TELEMETRY SHIPPED WITH THE MECHANISM, same contract as `hm`: `vc` marks a row
                    // whose countdown started at first VIEW, and `vw` is the ms that slot waited off
                    // screen before its clock even began. Absent means the render clock, so the two
                    // arms are separable in the tape without trusting the declaration — and `vw` is
                    // the exposure the old clock was silently spending (3,1 s of screen time against a
                    // 30 s threshold, measured 2026-09-15).
                    if (VIEW_CLOCK) {
                        d.vc = 1;
                        var _vw = waited["k:" + eid];
                        if (_vw !== undefined) d.vw = Math.round(_vw);
                    }
                    var ev;
                    try { ev = new CustomEvent("vi:adretire", { detail: d }); }
                    catch (e1) {
                        ev = document.createEvent("CustomEvent");
                        ev.initCustomEvent("vi:adretire", false, false, d);
                    }
                    document.dispatchEvent(ev);
                } catch (e) {}
            }

            // Slot mana yang layak dihancurkan SEKARANG: yang diklik (`take`), ditambah yang
            // jamnya sudah jatuh tempo. Dikunci per element id, jadi satu slot tak pernah masuk
            // dua kali ke destroySlots() — kegagalan yang dipicu oleh `vi:adclick` yang menyala
            // dua kali untuk satu klik.
            function collect(take) {
                var out = [], seen = {}, i, eid, all, now, d;
                for (i = 0; i < take.length; i++) {
                    eid = eidOf(take[i]);
                    if (!eid || retired["k:" + eid] || seen["k:" + eid]) continue;
                    if (!inScope(take[i], eid)) continue;
                    seen["k:" + eid] = 1; out.push(take[i]);
                }
                if (!allDue && !PER_SLOT) return out;
                all = slots(); now = CLK();
                for (i = 0; i < all.length; i++) {
                    eid = eidOf(all[i]);
                    if (!eid || retired["k:" + eid] || seen["k:" + eid]) continue;
                    if (!allDue) {
                        // ⛔ Slot yang belum pernah render tidak punya jam, dan tidak dihancurkan.
                        d = dueAt["k:" + eid];
                        if (d === undefined || now < d) continue;
                        // ⭐ Held, not skipped. The per-slot ticker keeps running because
                        // `onTick` counts entries in `dueAt` that are not yet in `retired`, so
                        // this slot is re-examined every 250 ms until the lure fires or the
                        // ceiling expires. Recorded per slot, never collapsed to a page-level
                        // release: three slots have three deadlines and three separate jitter
                        // draws, and releasing them together would resynchronise the deaths that
                        // the jitter exists to spread apart.
                        if (heldForLure(d, now)) { heldMs["k:" + eid] = now - d; continue; }
                    }
                    if (!inScope(all[i], eid)) continue;
                    if (!whyOf["k:" + eid]) whyOf["k:" + eid] = "timer";
                    seen["k:" + eid] = 1; out.push(all[i]);
                }
                return out;
            }

            // The click event carries the ad IFRAME's id (lp.js reads document.activeElement),
            // not the slot div's. GPT nests the iframe inside the slot element, so the owner is
            // the slot whose element contains it.
            function slotForIframe(id) {
                var el = id ? document.getElementById(id) : null;
                if (!el) return null;
                var all = slots();
                for (var i = 0; i < all.length; i++) {
                    var c = null;
                    try { c = document.getElementById(all[i].getSlotElementId()); } catch (e) {}
                    if (c && c !== el && c.contains(el)) return all[i];
                }
                return null;
            }

            function flush() {
                if (document.hidden) return;
                var take = pending;
                pending = [];
                queued  = {};
                if (!allDue && !PER_SLOT && !take.length) return;
                // The list is built INSIDE the command queue on purpose. Before gpt.js has
                // loaded there is no pubads(), so slots() would read an empty page, retire
                // nothing, and — on the timer path, which fires once — never try again.
                g.cmd.push(function () {
                    if (document.hidden) return;   // left again while GPT was still loading
                    destroy(collect(take));
                });
            }

            if (STOP_CLICK) {
                document.addEventListener('vi:adclick', function (e) {
                    try {
                        var id = e && e.detail ? e.detail.slot : null;
                        g.cmd.push(function () {
                            var s = slotForIframe(id);
                            // A click we cannot attribute to a slot retires nothing. Falling back
                            // to "destroy everything" on an unattributed click would turn one
                            // mis-read id into the whole page going dark.
                            if (!s) return;
                            var eid = null;
                            try { eid = s.getSlotElementId(); } catch (e) {}
                            // ⛔ `vi:adclick` FIRES TWICE FOR ONE CLICK: once on the click, then
                            // again as reason:"return" when the visitor comes back — same slot,
                            // same `n`, deliberately, so lp.js can report both moments. Without
                            // this the slot enters `pending` twice and reaches destroySlots()
                            // as a duplicate entry.
                            if (!eid || retired["k:" + eid] || queued["k:" + eid]) return;
                            if (!inScope(s, eid)) return;
                            queued["k:" + eid] = 1;
                            whyOf["k:" + eid] = "click";
                            pending.push(s);
<?php /* ⭐ G2 TELEMETRY, COLLECT-ONLY (0.4.66). The click retire used to be silent until its destroy row
    CLICK_SAFE_MS (15 s) later, so "the visitor left within 15 s" and "the retire was never scheduled"
    read the same. This row marks the moment the clicked slot entered `pending`: `b:'sched'` `r:'click'`,
    no `s` (nothing was destroyed). A click that is dropped above (unattributed, already retired or
    queued, refused by inScope — which writes its own once-per-slot refusal) emits nothing new.
    ⛔ `b` is set, so every consumer that frees or closes on a retire reads it as NOT a destroy:
       slot-engine.js (frees on no b | gone | oop, and returns early on sched), the 0.4.58 queue in
       header-script.php (frees on no b | gone, returns early on sched), the arm guard listener below
       (returns early on sched: it closes an active arm on ANY retire row, and schedules shift checks),
       and lp.js (stamps a/vs only when b is absent; names b).
    ⛔ Readers: `r='click'` alone no longer means a destroy. Filter `b IS NULL` for destroys.
    Through announceRetire for its CustomEvent fallback; it bypasses noteSkip's once-per-slot latch
    on purpose, and a slot re-queued after a destroy that did not happen writes a second row. */ ?>
                            announceRetire(eid, null, "click", "sched");
                            // ⛔⛔⛔ ARMED ONLY BY EVIDENCE THE NAVIGATION IS OVER — never by the
                            // click itself. `vi:adclick` also fires on the BLUR path, when focus
                            // moves into the ad iframe while the document is still VISIBLE, and
                            // destroying there would tear down the iframe that is mid-navigation.
                            // Ad Manager "counts the click when it's received, not when the user
                            // is redirected to the click-through URL", and the target-window
                            // setting does not apply to programmatic demand — so we can neither
                            // assume a new tab nor undo a billed click. Two safe arming signals:
                            //   · the document came back (they went somewhere and returned), or
                            //   · CLICK_SAFE_MS elapsed with the page still here, by which point
                            //     any navigation this click was going to start has resolved.
                            setTimeout(function () { flush(); }, CLICK_SAFE_MS);
                        });
                    } catch (err) {}
                }, false);
            }

            if (PER_SLOT) {
                // ── JAM PER-SLOT ──────────────────────────────────────────────────────────────
                // Tiap slot mundur dari `slotRenderEnded` MILIKNYA SENDIRI, bukan dari waktu muat
                // halaman dan bukan dari iklan pertama yang kebetulan tampil lebih dulu.
                //
                // ⛔ SEBABNYA, DIUKUR. Jam per-halaman melanggar tiap slot yang render telat.
                //    48 jam pada lengan control (tanpa timer, jadi tak tersensor): 2,84% slot-render
                //    mendarat di detik 20–30 dan di bawah s30 hidup KURANG DARI 10 DETIK, sementara
                //    0,42 pp lagi dimakan sebelum sempat render. Prinsip yang sama sudah tertulis
                //    untuk refresh beberapa puluh baris di bawah ("THE CLOCK IS PER SLOT, NOT PER
                //    PAGE"); ini menerapkannya pada retire, yang melewatkannya.
                //
                // ⛔ SLOT YANG BELUM RENDER TIDAK PUNYA JAM, DAN TIDAK DIHANCURKAN. Ia tidak berisi
                //    iklan: tak ada impresi untuk dilindungi dan tak ada klik tak sengaja untuk
                //    dicegah, sementara menghancurkannya membuang isian yang sedang di perjalanan.
                //    Mode halaman dulu memaksa jamnya menyala di detik 60 justru untuk slot-slot
                //    ini; 0,22% muat render pertamanya SESUDAH detik 60 dan setiap satu dari mereka
                //    kehilangan impresi yang sudah dibayar untuk diambil. Aturannya bukan disetel
                //    ulang, aturannya dibuang.
                var armed = null;
                function onTick() {
                    // Tersembunyi ⇒ tidak ada yang dihancurkan; visibilitychange yang membangunkan.
                    if (document.hidden) return;
                    var now = CLK(), k, sisa = 0, ada = false;
                    for (k in dueAt) {
                        if (!Object.prototype.hasOwnProperty.call(dueAt, k)) continue;
                        if (retired[k]) continue;
                        sisa++;
                        if (now >= dueAt[k]) ada = true;
                    }
                    // Tidak ada lagi slot yang menunggu jamnya ⇒ matikan ticker. Render berikutnya
                    // menyalakannya lagi, jadi tidak ada interval 250 ms yang hidup sepanjang sesi.
                    if (!sisa) { clearInterval(armed); armed = null; return; }
                    if (ada) flush();
                }
                // ⭐⭐ THE CONVEYOR'S SECOND HALF — start the countdown at the slot's first VIEW.
                //
                // ⛔ THE DEFECT THIS FIXES, MEASURED 2026-09-15 on stylefemale. Every slot's clock
                //    starts at its own render, and all three render within a second of each other, so
                //    the stack dies together: over 20.458 three-retire requests the spread between the
                //    first and the last death is 6,5 s (p50). The third slot DOES rise when the first
                //    is destroyed — and is destroyed itself ~7 s later. Slots that rose reached Active
                //    View 58,1% of the time but held the screen for 3,1 s, against the 30 s their own
                //    threshold promised. A slot is punished for the time it spent where nobody could
                //    see it, and 26,2% of in-page slots never reach Active View at all.
                //
                // ⛔ A SLOT THAT IS NEVER SEEN IS NEVER DESTROYED, AND THAT IS THE POINT. It holds an
                //    impression nobody has looked at and covers nothing; destroying it buys no screen
                //    space and loses the exposure it has not had yet. onTick only counts slots that
                //    have a deadline, so a clockless slot keeps no timer alive.
                //
                // ⛔ 0,5 IS GOOGLE'S OWN BAR FOR EVERY SLOT WE RETIRE. Active View asks 30% for
                //    creatives of 242.500 px or more and 50% below it; our in-page ceiling is 480 px
                //    tall (MAX_INPAGE_H) and the fleet's widest viewport is ~414, so 199.000 px is the
                //    most an in-page slot can be and the large-creative bar is unreachable here. Using
                //    one threshold is therefore exact, not an approximation.
                // ⛔ Without IntersectionObserver (old WebView) this falls back to the render clock
                //    rather than never arming — the same choice the arm guard makes.
                function startClock(eid) {
                    if (dueAt["k:" + eid] !== undefined) return;
                    var r0 = renderAt["k:" + eid];
                    if (r0 !== undefined) waited["k:" + eid] = CLK() - r0;
                    var secs = drawSecs();
                    drawn["k:" + eid] = secs;
                    dueAt["k:" + eid] = CLK() + secs * 1000;
                    if (armed === null) armed = setInterval(onTick, 250);
                }
                <?php /*
                ⛔ HALF ON SCREEN IS NOT SEEN WHILE THE COVER IS UP (0.4.62). Intersection is geometry; the
                   delay/cover layer (`tgr-cover-active` on <html>) is CSS drawn over the ads, and on 44,5% of
                   stylefemale loads it is up for the first seconds. The first view clock took the first
                   crossing and disconnected, so those seconds were spent out of the slot's 30 s with nobody
                   able to see it. A slot that crosses while covered waits in `coverWait` (dropped again if it
                   leaves the screen) and starts when the cover lifts. Polled, not observed: the class is
                   removed by a plain timer in another block, and the 250 ms poll only runs while something
                   waits. Only reached under the view clock, which no fleet row sets.
                */ ?>
                var coverWait = {}, coverPoll = null;
                function covered() { try { return document.documentElement.classList.contains('tgr-cover-active'); } catch (e) { return false; } }
                function coverLifted() {
                    if (covered()) return;
                    for (var k in coverWait) { if (Object.prototype.hasOwnProperty.call(coverWait, k)) { try { coverWait[k].disconnect(); } catch (e) {} delete coverWait[k]; startClock(k.slice(2)); } }
                    clearInterval(coverPoll); coverPoll = null;
                }
                function clockOnView(eid) {
                    var el = document.getElementById(eid);
                    if (!el || !window.IntersectionObserver) { startClock(eid); return; }
                    var io = new IntersectionObserver(function (es) {
                        for (var i = 0; i < es.length; i++) {
                            if (es[i].target !== el) continue;
                            if (!(es[i].isIntersecting && es[i].intersectionRatio >= 0.5)) delete coverWait["k:" + eid];
                            if (!(es[i].isIntersecting && es[i].intersectionRatio >= 0.5)) continue;
                            if (covered()) { coverWait["k:" + eid] = io; if (coverPoll === null) coverPoll = setInterval(coverLifted, 250); continue; }
                            try { io.disconnect(); } catch (e) {}
                            startClock(eid);
                        }
                    }, { threshold: [0, 0.5] });
                    try { io.observe(el); } catch (e) { startClock(eid); }
                }
                function onRender(e) {
                    try {
                        var s = e && e.slot, eid = s ? s.getSlotElementId() : null;
                        if (!eid) return;
                        <?php /* ⛔ UNDER THE SLOT ENGINE AN EMPTY RENDER GETS NO CLOCK (0.4.62). The engine gives its
                           seat back at once; timing it would only destroy, 30 s later, a slot nobody could see and
                           move the player for it (hand test 1b: `retire -r1 s=24.2` on an empty reserve). Legacy
                           and the v1 queue keep the clock: v1 frees seats through retire. */ ?>
                        if (ENGINE_V2 && e.isEmpty) return;
                        // ⛔ Render PERTAMA saja. slotRenderEnded juga menyala untuk tiap refresh,
                        //    dan kalau jamnya di-reset di sana sebuah slot yang di-refresh akan
                        //    hidup selamanya — persis kebalikan dari tujuan fitur ini.
                        // ⛔ The guard stays on `dueAt` for the render clock and on `watched` for the
                        //    view clock: under the view clock `dueAt` is not written until the slot is
                        //    seen, so re-using it here would start a second observer on every refresh.
                        if (renderAt["k:" + eid] === undefined) renderAt["k:" + eid] = CLK();
                        if (VIEW_CLOCK) {
                            if (watched["k:" + eid]) return;
                            watched["k:" + eid] = 1;
                            clockOnView(eid);
                            return;
                        }
                        if (dueAt["k:" + eid] === undefined) startClock(eid);
                    } catch (err) {}
                }
                // ⛔ pubads() belum ada sebelum gpt.js masuk; g.cmd yang menjaminnya. Mendaftar
                //    lebih awal berarti diam-diam kehilangan setiap render.
                g.cmd.push(function () {
                    try { g.pubads().addEventListener('slotRenderEnded', onRender); } catch (err) {}
                });
            } else if (STOP_SECS > 0) {
                // ── JAM PER-HALAMAN (perilaku lama, tak berubah) ──────────────────────────────
                // Satu jam untuk seluruh halaman, dihitung dari waktu muat: semua slot dihancurkan
                // dalam satu tembakan, seberapa pun telat sebagiannya muncul. Keterbatasan itulah
                // yang membuat mode per-slot ada.
                // Satu tarikan untuk seluruh halaman: di mode ini memang hanya ada satu jam, jadi
                // jitter di sini menghaluskan histogram armada tapi TIDAK memberi ragam di dalam
                // satu halaman. Itu justru alasan mode per-slot ada.
                //
                // ⛔ `ad_stop_min_render_s` DIHAPUS 2026-09-01, dan ia salah satu dari dua kunci
                //    yang memulai pekerjaan ini. Ia lantai per-HALAMAN atas iklan PERTAMA, bukan
                //    penjaga per-slot: terukur no-op pada 96,5% muat, dan sepenuhnya digantikan
                //    jam per-slot yang menjamin tiap slot mendapat N detiknya sendiri. Kunci yang
                //    tak boleh dipakai tapi tetap ada di whitelist adalah jebakan bagi orang
                //    berikutnya. Polling render yang hanya melayaninya ikut hilang.
                var pageSecs = drawSecs();
                defaultSecs = pageSecs;     // tape mode halaman bersaksi untuk tarikan yang nyata
                var loadAt = CLK();
                var _pageHeld = 0;   // latched the first time the hold actually deferred this page
                var tick = setInterval(function () {
                    if (CLK() - loadAt < pageSecs * 1000) return;
                    // ⛔ HELD AT THE TICKER, NOT INSIDE collect(). This ticker clears itself one
                    //    line below and calls flush() exactly once, so a slot skipped downstream
                    //    would never be reconsidered. Returning here keeps the 250 ms loop alive
                    //    and re-evaluates the hold on every tick, which is the retry behaviour
                    //    the per-slot path gets for free.
                    var _due = loadAt + pageSecs * 1000;
                    if (heldForLure(_due, CLK())) { _pageHeld = 1; return; }
                    // ⛔ TELEMETRI MODE HALAMAN, dan ia HARUS dihitung DI SINI. `heldMs` di mode
                    //    per-slot diisi oleh collect(), tapi di mode halaman collect() baru
                    //    tercapai SESUDAH penahanannya selesai — jadi tanpa baris ini `hm` tidak
                    //    akan pernah muncul di mode ini. Dan mode ini adalah DEFAULT armada
                    //    (`ad_stop_from_render` default false), jadi lubangnya persis di jalur
                    //    yang paling banyak dipakai.
                    // ⛔ RECORDS AN ACTUAL HOLD, NOT THE TICKER'S OVERSHOOT. The first version
                    //    gated this on the KEY being on, but `CLK() - _due` is the 250 ms ticker's
                    //    lag past the deadline and is > 0 on essentially every tick. With the key
                    //    on and NO lure on the page — the fleet default, since
                    //    timer_auto_pause_video defaults to '0-0' — every page-mode retire row
                    //    would carry a spurious `hm`, breaking the contract that absent means
                    //    never held, in exactly the population the canary will be made of. A hold
                    //    that never bit must leave no mark, or the mechanism is unmeasurable.
                    var _held = _pageHeld ? CLK() - _due : 0;
                    if (_held > 0 && HOLD_FOR_LURE) {
                        var _hs = slots();
                        for (var _i = 0; _i < _hs.length; _i++) {
                            var _he = eidOf(_hs[_i]);
                            if (_he) heldMs["k:" + _he] = _held;
                        }
                    }
                    clearInterval(tick);
                    allDue = true;
                    // Tiap slot yang dipensiunkan tembakan ini memakai ambang halaman yang sama;
                    // dicatat per-slot supaya tapenya berbentuk sama di kedua mode.
                    var all = slots();
                    for (var q = 0; q < all.length; q++) {
                        var qe = eidOf(all[q]);
                        if (qe && drawn["k:" + qe] === undefined) drawn["k:" + qe] = pageSecs;
                    }
                    flush();
                }, 250);
            }

            document.addEventListener('visibilitychange', function () {
                if (!document.hidden) flush();
            }, false);
        } catch (e) {}
    })();
    <?php endif; ?>

    <?php
    // Per-slot fast-click arm guard. For ad_arm_ms of a slot's own active life after its render (and
    // after each viewport re-entry), a transparent div swallows taps, so a click cannot land on an ad
    // barely seen. Stylefemale non-expanded: a click on a slot on screen < 3 s is withdrawn 6,4% vs
    // 0,4% and refused 51,8% vs 13,4% (visint delay-guard-per-slot/impact.sql, origin.sql).
    //
    // ⛔ The absorber lives in OUR wrapper `.display-ads`, sized to the ad frame's box. Google's slot
    //    div is never touched: no child, no style, no property. GPT owns that node and may clear it.
    // ⛔ `.display-ads` is relative (sequential) or absolute (stacked) by our own CSS. If it is ever
    //    static the slot is dropped with b=static rather than restyled, so no layout can move.
    // ⛔ No opacity/visibility/display (CLAUDE.md rule 15), no touch-action: scroll stays native.
    // ⛔ A div takes no focus: a swallowed tap raises no blur, no vi:adclick, no retire-on-click, and
    //    has no anchor ancestor, so it cannot reach $refresh_url.
    // Every decision is dispatched as vi:adarm (beacon ad_arm): cover{why: render|view|shift{dy}|reveal{rv}} · block{tx,ty} ·
    // arm{act_ms,hid_ms,wall_ms,blocks; b:"ceil" when the ceiling closed it rather than the window} ·
    // drop{b}. Default OFF: ad_arm_ms = 0 emits nothing.
    $_tgr_arm_ms    = (int) TigerROI_Helpers::get_option('ad_arm_ms', 0);
    $_tgr_arm_basis = (string) TigerROI_Helpers::get_option('ad_arm_basis', 'render');
    $_tgr_arm_rearm = (string) TigerROI_Helpers::get_option('ad_arm_rearm', 'view');
    // ⭐ THE CONVEYOR'S PROTECTION HALF — re-arm a slot that MOVES while already on screen.
    // `ad_arm_rearm=view` only fires on a 0,5 intersection CROSSING, so a slot promoted from
    // half-visible to fully visible — precisely what destroying the slot above does — arrives under
    // the finger with no guard at all. 0 = off, and off is the default.
    $_tgr_arm_shift = (int) TigerROI_Helpers::get_option('ad_arm_rearm_shift_px', 0);
    // The window of a shift cover; 0 = the same window as every other cover (ad_arm_ms).
    $_tgr_arm_shift_ms = (int) TigerROI_Helpers::get_option('ad_arm_shift_ms', 0);
    // Re-arm what the player uncovers (px of an ad newly exposed by a reposition); 0 = off.
    $_tgr_arm_reveal = (int) TigerROI_Helpers::get_option('ad_arm_rearm_reveal_px', 0);
    // The window of a REVEAL cover only; 0 = inherit the shift window (ad_arm_shift_ms, itself inheriting ad_arm_ms).
    $_tgr_arm_reveal_ms = (int) TigerROI_Helpers::get_option('ad_arm_reveal_ms', 0);
    // ⭐⭐⭐ THE ABSORBER'S UPPER BOUND, and it is a bound on TIME rather than a choice of clock.
    // `ad_arm_basis=visible` only counts a slot's time at >= 50% on screen, so a slot that never
    // reaches that bar accrues nothing and its window NEVER CLOSES — measured on the fleet, 11,0%
    // of render windows (158.929) ended with zero qualifying time. That is not a property of the
    // `visible` clock, it is a window with no closing condition, and the fix belongs here rather
    // than in the choice of basis: a cover lifts at the EARLIER of its own window and this ceiling.
    // ⛔ THE CEILING COUNTS NON-HIDDEN WALL CLOCK, NOT WALL CLOCK. Under `render` the two counted
    //    quantities are then identical by construction (`act` already excludes hidden time), so the
    //    ceiling cannot bind before ad_arm_ms does and this whole mechanism is INERT on the fleet's
    //    current configuration. A raw wall clock would instead lift the cover on a backgrounded tab
    //    and hand the visitor an uncovered slot on their return — a behaviour change dressed as a bound.
    // ⛔ Never below ad_arm_ms (clamped below): a ceiling that cuts the ordinary window is not a
    //    ceiling, it is a shorter window wearing one's name.
    // ⛔ NOT a durable key, and deliberately so — see class-tigerroi-overrides.php. Durability is
    //    for keys that only ever REMOVE a click opportunity; a ceiling only ever ADDS one back. It is
    //    safe to lose on expiry because losing it means falling back to the literal below, which is
    //    the most restrictive value it can take.
    $_tgr_arm_ceiling_ms = (int) TigerROI_Helpers::get_option('ad_arm_ceiling_ms', 0);
    if ($_tgr_arm_ms > 0 && empty($this->hide_ads) && empty($this->cover_ads)) : ?>
    (function () {
        try {
            var g = window.googletag = window.googletag || { cmd: [] };
            // Hard ceiling as a literal: a bound that travels the path it guards is not a bound.
            var ARM_MS = <?= max(0, min(10000, $_tgr_arm_ms)) ?>;
            if (!(ARM_MS > 0 && ARM_MS <= 10000)) return;
            var BASIS = <?= wp_json_encode($_tgr_arm_basis === 'visible' ? 'visible' : 'render') ?>;
            var REARM = <?= wp_json_encode($_tgr_arm_rearm === 'render' ? 'render' : 'view') ?>;
            // ⛔ Literal ceiling for the same reason as ARM_MS, and a floor of 1: a threshold of 0 px
            //    would re-arm on sub-pixel rounding of getBoundingClientRect on every check, which is
            //    an "always cover" switch wearing a shift guard's name.
            var SHIFT_PX = <?= max(0, min(2000, $_tgr_arm_shift)) ?>;
            if (!(SHIFT_PX >= 1 && SHIFT_PX <= 2000)) SHIFT_PX = 0;
            // Literal ceiling as ARM_MS; anything outside 1..10000 inherits ARM_MS.
            var SHIFT_MS = <?= max(0, min(10000, $_tgr_arm_shift_ms)) ?>;
            if (!(SHIFT_MS >= 1 && SHIFT_MS <= 10000)) SHIFT_MS = ARM_MS;
            // Same floor and ceiling as SHIFT_PX, for the same reason.
            var REVEAL_PX = <?= max(0, min(2000, $_tgr_arm_reveal)) ?>;
            if (!(REVEAL_PX >= 1 && REVEAL_PX <= 2000)) REVEAL_PX = 0;
            // Measured 2026-09-17 (visint analysis/q5-reveal-cover.sql): accidental-looking taps under a reveal
            // cover land within 700 ms, deliberate ones after 1.1 s, so the reveal window wants its own length.
            // Literal ceiling as ARM_MS; anything outside 1..10000 inherits SHIFT_MS.
            var REVEAL_MS = <?= max(0, min(10000, $_tgr_arm_reveal_ms)) ?>;
            if (!(REVEAL_MS >= 1 && REVEAL_MS <= 10000)) REVEAL_MS = SHIFT_MS;
            // Literal ceiling as ARM_MS, and the literal is also the DEFAULT: anything outside
            // 1..10000 falls back to 10000 rather than to "no ceiling", so the bound exists on every
            // page that runs this guard, including one whose override was dropped. Then raised to
            // the longest window any cover can take, so it can never cut one short.
            var CEIL_MS = <?= max(0, min(10000, $_tgr_arm_ceiling_ms)) ?>;
            if (!(CEIL_MS >= 1 && CEIL_MS <= 10000)) CEIL_MS = 10000;
            if (CEIL_MS < ARM_MS) CEIL_MS = ARM_MS;
            if (CEIL_MS < SHIFT_MS) CEIL_MS = SHIFT_MS;
            if (CEIL_MS < REVEAL_MS) CEIL_MS = REVEAL_MS;
            var CLK = (window.performance && performance.now)
                ? function () { return performance.now(); }
                : function () { return Date.now(); };
            var S = {};                 // "k:"+eid -> slot state; keys prefixed (see retire)
            var hidden = !!document.hidden;
            var ticking = null;

            function ours(el) {
                try {
                    var cs = document.querySelectorAll(".display-ads-container");
                    for (var i = 0; i < cs.length; i++) if (cs[i].contains(el)) return true;
                } catch (e) {}
                return false;
            }
            function wrapOf(el) {
                for (var n = el.parentNode; n && n.nodeType === 1; n = n.parentNode) {
                    if ((" " + n.className + " ").indexOf(" display-ads ") >= 0) return n;
                }
                return null;
            }
            // isConnected is missing on old WebViews.
            function live(n) {
                return !!(n && n.parentNode && document.documentElement.contains(n));
            }
            // The slot's ad frame, or null when it has none: a retired slot keeps its div (and its height)
            // but not its frame. ⛔ Only a slot WITH a frame is ever re-covered (shift, reveal, view):
            //    measured 2026-09-17, 75% of reveal and 70% of shift covers guarded an empty retired box,
            //    swallowing taps on nothing and inflating every cover count.
            function frame(s) {
                try { return !s.gone && live(s.el) ? s.el.querySelector("iframe") : null; } catch (e) { return null; }
            }
            function emit(eid, r, x) {
                try {
                    var d = { slot: eid, r: r, ms: ARM_MS }, k;
                    if (x) for (k in x) if (Object.prototype.hasOwnProperty.call(x, k)) d[k] = x[k];
                    var ev;
                    try { ev = new CustomEvent("vi:adarm", { detail: d }); }
                    catch (e2) { ev = document.createEvent("CustomEvent"); ev.initCustomEvent("vi:adarm", false, false, d); }
                    document.dispatchEvent(ev);
                } catch (e) {}
            }
            // The ad frame's box in wrapper coordinates; the slot div until a frame exists.
            function place(s) {
                try {
                    var t = (live(s.el) && s.el.querySelector("iframe")) || s.el;
                    var r = t.getBoundingClientRect(), w = s.wrap.getBoundingClientRect(), a = s.a.style;
                    a.left = Math.round(r.left - w.left - s.wrap.clientLeft) + "px";
                    a.top = Math.round(r.top - w.top - s.wrap.clientTop) + "px";
                    a.width = Math.round(r.width) + "px";
                    a.height = Math.round(r.height) + "px";
                } catch (e) {}
            }
            // ── SHIFT GUARD ───────────────────────────────────────────────────────────────────────
            // The ad box's top in VIEWPORT coordinates. The slots are `position: fixed` on this
            // fleet — measured: of 36.571 slots below the fold, 86 ever moved because the visitor
            // scrolled — so a change here is a LAYOUT move (the slot above was destroyed), not the
            // page scrolling underneath. That is exactly the event we must re-arm for, and exactly
            // why the scroll offset must NOT be added in.
            function boxTop(s) {
                try {
                    if (!live(s.el)) return null;
                    var t = s.el.querySelector("iframe") || s.el;
                    return t.getBoundingClientRect().top;
                } catch (e) { return null; }
            }
            // Re-arm every slot whose box jumped at least SHIFT_PX while it was already on screen.
            // ⛔ A COVERED SLOT IS ONLY RE-MEASURED, NEVER RE-COVERED: it is already guarded, and
            //    re-covering would restart its window and hold the tap-block open indefinitely on a
            //    page whose conveyor keeps moving things.
            // ⛔ Nothing is moved, hidden or resized here: the absorber is repositioned over the box
            //    it already guards (place), which is the same call the 100 ms tick already makes.
            function checkShift() {
                if (!SHIFT_PX) return;
                var k, s, t;
                for (k in S) {
                    if (!Object.prototype.hasOwnProperty.call(S, k)) continue;
                    s = S[k];
                    t = frame(s) ? boxTop(s) : null;
                    if (t === null) { s.top = null; continue; }
                    if (s.a) { place(s); s.top = t; continue; }
                    // ⛔ Nothing is under a finger while the page is hidden: the baseline follows the move silently.
                    if (s.top !== null && s.top !== undefined && Math.abs(t - s.top) >= SHIFT_PX
                        && !document.hidden && (BASIS === "render" || s.inView)) {
                        var dy = Math.round(t - s.top);
                        s.top = t;
                        cover(s, "shift", { dy: dy });
                        continue;
                    }
                    s.top = t;
                }
            }
            // The destroy path waits for the iframe to actually leave the DOM before the layout
            // settles (retire polls up to 1 s for exactly that), so one check on the event would
            // measure the OLD geometry. These land on both sides of that settle.
            var shiftTimers = [];
            function scheduleShiftChecks() {
                if (!SHIFT_PX) return;
                var d = [60, 180, 400, 700, 1100], i;
                for (i = 0; i < shiftTimers.length; i++) { try { clearTimeout(shiftTimers[i]); } catch (e) {} }
                shiftTimers = [];
                for (i = 0; i < d.length; i++) shiftTimers.push(setTimeout(checkShift, d[i]));
            }
            function swallow(ev) {
                try { ev.preventDefault(); ev.stopPropagation(); } catch (e) {}
                var s = S["k:" + this.getAttribute("data-eid")];
                if (!s || !s.a) return false;
                s.blocks++;
                var r = s.a.getBoundingClientRect();
                emit(s.eid, "block", {
                    ms: s.ms,
                    since_cover_ms: Math.round(CLK() - s.t0),
                    tx: Math.round(ev.clientX - r.left), ty: Math.round(ev.clientY - r.top),
                    blocks: s.blocks
                });
                return false;
            }
            function account(s, now) {
                var dt = now - s.last;
                s.last = now;
                if (hidden) { s.hid += dt; return; }
                // `wall` is what the ceiling counts and `act` is what the window counts. Under
                // BASIS "render" the two advance together on every tick, which is exactly why the
                // ceiling cannot bind first there.
                s.wall += dt;
                if (BASIS === "render" || s.inView) s.act += dt;
            }
            function cover(s, why, x) {
                var now = CLK();
                if (s.a && !live(s.a)) close(s, "drop", "gone");
                if (!s.a) {
                    if (!s.wrap || !live(s.wrap)) s.wrap = wrapOf(s.el);
                    if (!s.wrap) { emit(s.eid, "drop", { b: "nowrap" }); return; }
                    if (getComputedStyle(s.wrap).position === "static") { emit(s.eid, "drop", { b: "static" }); return; }
                    var a = document.createElement("div");
                    a.className = "tgr-arm";
                    a.setAttribute("data-eid", s.eid);
                    a.style.cssText = "position:absolute;left:0;top:0;width:0;height:0;margin:0;padding:0;border:0;z-index:2;background:transparent";
                    a.addEventListener("click", swallow, true);
                    s.wrap.appendChild(a);
                    s.a = a;
                }
                place(s);
                s.t0 = now; s.last = now; s.act = 0; s.hid = 0; s.wall = 0; s.blocks = 0;
                // A cover restarting an open window takes the new cover's length.
                s.ms = why === "reveal" ? REVEAL_MS : why === "shift" ? SHIFT_MS : ARM_MS;
                var d = { why: why, ms: s.ms }, k;
                if (x) for (k in x) if (Object.prototype.hasOwnProperty.call(x, k)) d[k] = x[k];
                emit(s.eid, "cover", d);
                if (ticking === null) ticking = setInterval(tick, 100);
            }
            function close(s, r, b) {
                var a = s.a;
                s.a = null;
                try { a.removeEventListener("click", swallow, true); if (a.parentNode) a.parentNode.removeChild(a); } catch (e) {}
                var x = { ms: s.ms, since_cover_ms: Math.round(CLK() - s.t0), act_ms: Math.round(s.act), hid_ms: Math.round(s.hid), wall_ms: Math.round(s.wall), blocks: s.blocks };
                if (b) x.b = b;
                emit(s.eid, r, x);
            }
            function tick() {
                var k, s, now = CLK(), open = 0;
                for (k in S) {
                    if (!Object.prototype.hasOwnProperty.call(S, k)) continue;
                    s = S[k];
                    if (!s.a) continue;
                    if (!live(s.a)) { close(s, "drop", "gone"); continue; }
                    account(s, now);
                    if (s.act >= (s.ms || ARM_MS)) { close(s, "arm"); continue; }
                    // The ceiling arms the slot the same way the window does — `arm`, not `drop`:
                    // the cover did its job and lifted, and calling that a failure would put a
                    // completed window in the column that counts absorbers that went away without
                    // ever arming. `b` names which of the two bounds fired.
                    if (s.wall >= CEIL_MS) { close(s, "arm", "ceil"); continue; }
                    place(s);
                    open++;
                }
                if (!open) { clearInterval(ticking); ticking = null; }
            }
            document.addEventListener("visibilitychange", function () {
                var k, now = CLK();
                for (k in S) if (Object.prototype.hasOwnProperty.call(S, k) && S[k].a) account(S[k], now);
                hidden = !!document.hidden;
            }, false);
            // ── REVEAL GUARD ─────────────────────────────────────────────────────────────────────────
            // The player is a full-width box moved only vertically (translate3d on `bottom`), and every
            // move announces itself as vi:adreposition with y0 (old bottom), y (new bottom) and h. Its old
            // rect is therefore known exactly, without reading the player: [vh-y0-h, vh-y0]. An ad under
            // that rect and not under the new one has just been uncovered under the visitor's finger.
            // ⛔ A covered slot is not re-covered (same rule as the shift guard), and a refused move (`b`)
            //    moved nothing. A move is also a layout event, so the shift checks run when SHIFT_PX is on.
            document.addEventListener("vi:adreposition", function (e) {
                try {
                    var d = (e && e.detail) || {};
                    if (d.b) return;
                    if (SHIFT_PX) scheduleShiftChecks();
                    // ⛔ A move while the page is hidden (the interval timer, the return from a click) uncovers nothing
                    //    under a finger; covering it would block the first 2 s after the visitor comes back.
                    if (!REVEAL_PX || document.hidden || typeof d.y !== "number" || typeof d.y0 !== "number" || typeof d.h !== "number") return;
                    var vh = window.innerHeight || 0;
                    if (!(vh > 0)) return;
                    var oT = vh - d.y0 - d.h, oB = vh - d.y0, nT = vh - d.y - d.h, nB = vh - d.y, k, s, t, r, was, still;
                    for (k in S) {
                        if (!Object.prototype.hasOwnProperty.call(S, k)) continue;
                        s = S[k];
                        if (s.a) continue;
                        t = frame(s);
                        if (!t) continue;
                        r = t.getBoundingClientRect();
                        if (!(r.height > 0) || r.bottom <= 0 || r.top >= vh) continue;
                        was = Math.min(oB, r.bottom) - Math.max(oT, r.top);
                        still = Math.max(0, Math.min(nB, r.bottom) - Math.max(nT, r.top));
                        if (was - still >= REVEAL_PX && (BASIS === "render" || s.inView)) cover(s, "reveal", { rv: Math.round(was - still) });
                    }
                } catch (err) {}
            }, false);
            // A creative that resizes itself after its render moves every slot below it, and no retire or
            // render announces that. One observer on our slot divs runs ONE check 120 ms later.
            // ⛔ Not scheduleShiftChecks(): it cancels pending timers, so a creative that animates its own
            //    height would postpone every check — the retire's included — for as long as it animates.
            var ro = null, roT = 0;
            try {
                if (SHIFT_PX && window.ResizeObserver) ro = new ResizeObserver(function () {
                    if (!roT) roT = setTimeout(function () { roT = 0; checkShift(); }, 120);
                });
            } catch (err) { ro = null; }
            document.addEventListener("vi:adretire", function (e) {
<?php /* G2 (0.4.66): a queued click retire (b:'sched') destroyed nothing: no close, no shift checks. */ ?>
                if (e && e.detail && e.detail.b === "sched") return;
                try { var s = S["k:" + (e && e.detail && e.detail.slot)]; if (s) { if (s.a) close(s, "drop", "retire"); if (!(e.detail && e.detail.b)) s.gone = true; } } catch (err) {}
                // ⭐ A retire is the conveyor's own shift: the slot below rises into the space. Every
                // other cause of an in-viewport move (a creative resizing itself, the anchor) lands on
                // the same checks, because they measure geometry rather than trusting the trigger.
                try { scheduleShiftChecks(); } catch (err) {}
            }, false);
            function watch(s) {
                // No IntersectionObserver (old WebView): count the slot as in view, or visible basis never arms.
                if (!window.IntersectionObserver) { s.inView = true; return; }
                if (s.io === s.el) return;
                s.io = s.el;
                s.inView = false; s.out = false;
                var io = new IntersectionObserver(function (es) {
                    for (var i = 0; i < es.length; i++) {
                        if (es[i].target !== s.el) continue;
                        var v = es[i].isIntersecting && es[i].intersectionRatio >= 0.5;
                        if (s.a) account(s, CLK());
                        if (v && !s.inView && s.out && REARM === "view" && frame(s)) { s.inView = true; cover(s, "view"); }
                        s.inView = v;
                        if (!v) s.out = true;
                        // Keep the shift baseline honest: a slot that just crossed the bar has a new
                        // box, and comparing a later move against a pre-crossing top would re-arm on
                        // the crossing itself — which REARM=view already handles.
                        if (SHIFT_PX) s.top = boxTop(s);
                    }
                }, { threshold: [0, 0.5] });
                try { io.observe(s.el); } catch (e) {}
            }
            function onRender(e) {
                try {
                    var sl = e && e.slot, eid = sl ? sl.getSlotElementId() : null;
                    if (!eid || e.isEmpty) return;
                    var el = document.getElementById(eid);
                    if (!el || !ours(el)) return;
                    var s = S["k:" + eid];
                    if (!s) s = S["k:" + eid] = { eid: eid, a: null, wrap: null, io: null, inView: BASIS === "render", out: false, blocks: 0, top: null };
                    if (s.el !== el) { s.el = el; s.wrap = null; s.top = null; }
                    s.gone = false;
                    watch(s);
                    if (ro && s.ro !== el) { s.ro = el; try { ro.observe(el); } catch (err) {} }
                    cover(s, "render");
                    // A render is also a layout event for every slot below this one.
                    if (SHIFT_PX) { s.top = boxTop(s); scheduleShiftChecks(); }
                } catch (err) {}
            }
            g.cmd.push(function () {
                try { g.pubads().addEventListener("slotRenderEnded", onRender); } catch (err) {}
            });
        } catch (e) {}
    })();
    <?php endif; ?>

    <?php
    // Refresh ad slots: ask Google for a new creative in a slot that has ALREADY earned its
    // impression and is still being looked at.
    //
    // ⛔ BOUND TO A DECLARATION. The owner declared TIME-BASED refresh at a 30 s minimum
    //    (Inventory -> Inventory rules -> Publisher declarations). Google's rule
    //    (admanager/answer/6286179): time-based and event-based = 30 s, user-action = no minimum.
    //
    // ⛔ THE CLOCK IS PER SLOT, NOT PER PAGE, and it is MONOTONIC. Each slot's interval runs from
    //    its OWN slotRenderEnded. A page-level timer breaches on any slot that rendered late; a
    //    wall clock breaches on any device whose time jumps forward (measured: an NTP correction
    //    of 60 s fired a refresh 5 real seconds after the render).
    //
    // ⛔ No defineSlot wrapping. Uses pubads().getSlots() and refresh(), public API, so it never
    //    touches the .addService() chain that kills every ad on the page if it breaks.
    //
    // Full spec: DESIGN-ad-refresh.md §11 (visint repo). Tests: tools/test-refresh-slots/
    //
    // ⛔ THREE MECHANISMS ON THIS PAGE CAN CANCEL THIS ONE, so the guard below refuses to arm
    //    rather than produce an arm that renders exactly what the control renders:
    //      · cover_ads      — the cover layer is never revealed, so the ads are permanently
    //                         invisible and every refresh would be an unseeable impression.
    //      · ad_stop_seconds at or below the refresh interval — retire destroys every slot
    //                         before the first refresh is ever due.
    //      · timer_auto_refresh — the page RELOADS, which resets the per-session cap to zero and
    //                         turns a bounded feature into an unbounded one.
    $_tgr_refresh_secs  = (int) TigerROI_Helpers::get_option('ad_refresh_seconds', 0);
    $_tgr_refresh_max   = (int) TigerROI_Helpers::get_option('ad_refresh_max', 0);
    // The floor is the declared minimum plus our own headroom — see DECLARED_MIN_S below.
    // Applied HERE and again in JS. 0 still means off.
    $_tgr_refresh_floor = 30 + 3;
    $_tgr_refresh_secs  = $_tgr_refresh_secs > 0 ? max($_tgr_refresh_floor, $_tgr_refresh_secs) : 0;
    // Retire empties the page, so anything at or under the refresh interval empties it before the
    // first refresh is ever due. ⛔ These keys are re-read here rather than borrowed from the
    // retire block above: a gate that depends on another block's locals breaks silently the day
    // that block is reordered, and this one guards a filed declaration.
    $_tgr_refresh_stop  = (int) TigerROI_Helpers::get_option('ad_stop_seconds', 0);
    $_tgr_refresh_fromr = (bool) TigerROI_Helpers::get_option('ad_stop_from_render', false);
    $_tgr_refresh_retire_floor   = 20;
    if ($_tgr_refresh_fromr) {
        $_tgr_refresh_retire_floor_raw = (int) TigerROI_Helpers::get_option('ad_stop_floor_s', 0);
        if ($_tgr_refresh_retire_floor_raw > 0) {
            $_tgr_refresh_retire_floor = max(10, min(20, $_tgr_refresh_retire_floor_raw));
        }
    }
    $_tgr_refresh_stop  = $_tgr_refresh_stop > 0 ? max($_tgr_refresh_retire_floor, $_tgr_refresh_stop) : 0;
    // ⛔⛔⛔ COMPARE AGAINST THE SHORTEST DRAW, NEVER THE CENTRE. `ad_stop_jitter_s` draws a fresh
    //    threshold PER SLOT while this gate is evaluated ONCE for the whole page. At stop 36 with
    //    jitter 6 some slots draw 30 — under the 33 s refresh floor — and a gate reading only the
    //    centre would enable refresh for a page where those slots are destroyed before their
    //    refresh is due. Subtracting the jitter makes the page-level gate safe for a per-slot
    //    draw, which is why no cross-block per-slot coupling is needed here.
    $_tgr_refresh_jit   = (int) TigerROI_Helpers::get_option('ad_stop_jitter_s', 0);
    $_tgr_refresh_jit   = $_tgr_refresh_stop > 0
        ? max(0, min($_tgr_refresh_jit, $_tgr_refresh_stop - $_tgr_refresh_retire_floor))
        : 0;
    $_tgr_refresh_stop_min = $_tgr_refresh_stop > 0 ? $_tgr_refresh_stop - $_tgr_refresh_jit : 0;
    $_tgr_refresh_on    = $_tgr_refresh_secs > 0
        && $_tgr_refresh_max > 0
        && empty($this->hide_ads)
        && empty($this->cover_ads)
        && ($_tgr_refresh_stop_min === 0 || $_tgr_refresh_stop_min > $_tgr_refresh_secs)
        && empty($tgr_should_refresh);
    if ($_tgr_refresh_on) : ?>
    (function () {
        try {
            // Defence in depth against a template being included twice: two copies would each
            // refresh the same slot on their own clock and produce a sub-30 s interval.
            if (window.__tgrRefresh) return;
            window.__tgrRefresh = 1;
            var g = window.googletag = window.googletag || { cmd: [] };

            // ⛔ WHY THE FLOOR IS 33 AND NOT 30. 30 s is Google's number, filed in the
            // declaration. The 3 s is ours: timers drift and mobile browsers throttle them.
            // Under-declare, never over-declare — longer than the real rate is safe, shorter is
            // the violation.
            var DECLARED_MIN_S = 30;
            var HEADROOM_S     = 3;
            var FLOOR_MS       = (DECLARED_MIN_S + HEADROOM_S) * 1000;

            var EVERY_MS = <?= max($_tgr_refresh_floor, $_tgr_refresh_secs) ?> * 1000;
            var MAX_PER  = <?= max(0, $_tgr_refresh_max) ?>;
            // ⛔ SECOND FLOOR, from literals here rather than emitted by PHP. A floor that travels
            // the same path it guards is not a floor. The `!(x >= y)` form also catches NaN.
            if (!(EVERY_MS >= FLOOR_MS)) EVERY_MS = FLOOR_MS;

            // ⛔ MONOTONIC. Date.now() moves when the device's wall clock moves — an ordinary NTP
            // correction on Android — and every one of those movements is a potential breach of a
            // declaration we filed. performance.now() cannot be adjusted. The fallback exists only
            // for engines without it and re-opens the hazard there; nothing we serve is one.
            var CLK =
                window.performance && performance.now
                    ? function () { return performance.now(); }
                    : function () { return Date.now(); };

            // ⚠ NOT TUNABLE, and deliberately NOT override keys — same reason as CLICK_SAFE_MS in
            // the retire block: safety margins, not experiment parameters.
            var TOUCH_GUARD_MS = 1000;   // a touch this recent holds that slot back
            var TOUCH_PAD_PX   = 48;     // "on OR NEAR": a finger is wider than one pixel
            var TICK_MS        = 2000;   // how often eligibility is re-evaluated
            var PAINT_STALE_MS = 1000;   // no frame this long ⇒ the page is not on screen
            var MIN_ON_SCREEN  = 0.5;    // ActiveView's own bar, not one pixel
            var MAX_INPAGE_H   = 480;    // the hard ceiling on every in-page slot we own

            // ⛔ NOT A PLAIN OBJECT LITERAL. A slot element id equal to an Object.prototype key
            // ("constructor", "toString", "__proto__") would return the inherited member instead
            // of a record: x.n would be undefined, the cap comparison false, and the slot would
            // refresh without limit. Ad div ids are operator-pasted text across 40+ sites.
            var S = {};
            function st(eid) {
                var k = "k:" + eid;
                return S[k] || (S[k] = { r: 0, v: 0, c: 0, n: 0, b: {} });
            }

            var fingers   = 0;
            var lastTouch = null;   // { t, x, y }; x/y null means "somewhere, unknown"
            var lastPaint = CLK();
            var bootAt    = CLK();

            function slots() {
                // getSlots() throws before pubads() exists. An empty list makes the next tick try
                // again — which is why this block needs no g.cmd queue, unlike retire, which fires
                // once and so must not read an empty page.
                try { return g.pubads().getSlots() || []; } catch (e) { return []; }
            }
            function eidOf(s) { try { return s.getSlotElementId(); } catch (e) { return null; } }

            // ── the intent channel ─────────────────────────────────────────────────────────
            // Announced BEFORE refresh() so the intent survives a refresh that throws, and
            // announced for BLOCKS too (once per slot per reason). Without the block reports, a
            // gate that over-blocks and a page with nothing eligible are the same data — and this
            // project has already published one null that turned out to be an arm that never ran.
            function announce(eid, n, why) {
                try {
                    var d = { slot: eid, c: n };
                    if (why) d.b = why;
                    var ev;
                    try {
                        ev = new CustomEvent("vi:adrefresh", { detail: d });
                    } catch (e1) {
                        ev = document.createEvent("CustomEvent");
                        ev.initCustomEvent("vi:adrefresh", false, false, d);
                    }
                    document.dispatchEvent(ev);
                } catch (e) {}
            }
            function blocked(x, eid, why) {
                if (!x.b[why]) { x.b[why] = 1; announce(eid, x.n, why); }
            }

            // ── gate 5: touch ──────────────────────────────────────────────────────────────
            // ⛔⛔⛔ AND ITS KNOWN BLIND SPOT. Swapping a creative under a descending finger is the
            // textbook accidental click, and Google's accidental-click policy names OUR layout
            // family. But a touch that BEGINS INSIDE a cross-origin ad iframe never reaches this
            // document at all — our own instrument measured 58,91% touch blindness with ads
            // present vs 0,26% without. So this listener protects the surface AROUND the slot and
            // is blind on the slot itself, which is the inverse of what the gate is for.
            // Three signals are stacked because no single one closes it:
            //   · document touches      — the surface around the slot
            //   · focus inside the slot — the ONE signal that crosses the iframe boundary
            //   · a recent scroll       — a finger on an unscrollable ad still scrolls the parent,
            //                             which is exactly the gesture touchstart misses
            function onTouch(e) {
                try {
                    var l = e.touches || [];
                    fingers = l.length || 0;
                    // ⛔ On touchend/touchcancel the finger that just LEFT is in changedTouches and
                    // never in touches. Preferring touches[0] there records a DIFFERENT, possibly
                    // far-away finger with a fresh timestamp, and releases the slot it just left.
                    var ct = e.changedTouches && e.changedTouches[0];
                    var lift = e.type === "touchend" || e.type === "touchcancel";
                    var t = (lift && ct) || l[0] || ct;
                    lastTouch = t
                        ? { t: CLK(), x: t.clientX, y: t.clientY }
                        : { t: CLK(), x: null, y: null };
                } catch (err) {
                    // ⛔ FAIL CLOSED. Every other catch in this block that guards safety does the
                    // same. An unreadable touch event must hold refreshes back, not release them:
                    // an unknown position is treated as NEAR for the guard window.
                    lastTouch = { t: CLK(), x: null, y: null };
                }
            }
            document.addEventListener("touchstart",  onTouch, { capture: true, passive: true });
            document.addEventListener("touchend",    onTouch, { capture: true, passive: true });
            document.addEventListener("touchcancel", onTouch, { capture: true, passive: true });
            // The parent scrolls even when the finger is on an ad. Cheap, and the only one of the
            // three that sees a gesture the iframe swallowed.
            var lastScroll = 0;
            window.addEventListener(
                "scroll",
                function () { lastScroll = CLK(); },
                { capture: true, passive: true },
            );

            function touchedNear(el) {
                if (lastTouch && CLK() - lastTouch.t < TOUCH_GUARD_MS) {
                    if (lastTouch.x === null || lastTouch.y === null) return true;
                    var r;
                    // An unreadable box counts as NEAR.
                    try { r = el.getBoundingClientRect(); } catch (e) { return true; }
                    if (!r) return true;
                    if (
                        lastTouch.x >= r.left - TOUCH_PAD_PX && lastTouch.x <= r.right  + TOUCH_PAD_PX &&
                        lastTouch.y >= r.top  - TOUCH_PAD_PX && lastTouch.y <= r.bottom + TOUCH_PAD_PX
                    ) return true;
                }
                return CLK() - lastScroll < TOUCH_GUARD_MS;
            }
            // The one signal that crosses the iframe boundary: if focus is inside this slot, a
            // finger has already engaged it.
            function focusInside(el) {
                try {
                    var a = document.activeElement;
                    return !!(a && a !== el && el.contains && el.contains(a));
                } catch (e) { return true; }
            }

            // ── gate 4: on screen, and actually visible ────────────────────────────────────
            // Read from the rect at decision time, not from an IntersectionObserver entry, which
            // can be a frame stale. Distinct from gate 2: was seen ≠ is on screen.
            function onScreen(el) {
                var r;
                try { r = el.getBoundingClientRect(); } catch (e) { return false; }
                if (!r || !(r.width > 1 && r.height > 1)) return false;
                var vh = window.innerHeight || 0, vw = window.innerWidth || 0;
                if (!(r.right > 0 && r.left < vw)) return false;
                // ⛔ NOT "one pixel showing". A slot 99% scrolled off passes an intersection test
                // and then starts its new impression at ~0% viewability, which is the very damage
                // gate 2 forgoes revenue to avoid.
                var shown = Math.min(r.bottom, vh) - Math.max(r.top, 0);
                return shown / r.height >= MIN_ON_SCREEN;
            }
            // ⛔ GEOMETRY IS NOT VISIBILITY. cover_ads parks the ads behind a permanent layer and
            // the close button sets the CONTAINER's opacity to 0 — in both cases the rect is
            // unchanged and an intersection test still says "on screen".
            //
            // ⛔⛔ BUT COMPUTED OPACITY CANNOT BE THE TEST, AND MEASURING IT COST US THE FEATURE.
            // `.display-ads-container` carries `--container-ads-opacity`, which is 0% in production
            // BY DESIGN and forced to 100% only under test_mode. Walking ancestors on computed
            // opacity therefore refused every slot on every production page. Measured on the same
            // host, same token, same 60 s setting, 2026-08-29: test mode fired 5 refreshes, prod
            // mode fired ZERO and reported `i` on every intent. A gate that cannot pass in
            // production is not a safeguard, it is an off switch.
            //
            // ⭐ THE CLOSE BUTTON IS STILL HONOURED, and this is the whole reason the check moved
            // rather than vanished. It writes `style.opacity = '0'` INLINE on the container
            // (footer-script.php:280), while the by-design production value arrives from the
            // stylesheet. Inline is therefore the exact signature of "a human dismissed these ads",
            // and it is the only inline opacity writer that touches our container — the other two
            // target Google's vignette and anchor, which this block already refuses as not ours.
            // Refreshing ads somebody closed would be an impression nobody can see, on accounts
            // already under an IVT sanction.
            function dismissed(el) {
                try {
                    for (var n = el, d = 0; n && n.nodeType === 1 && d < 12; n = n.parentNode, d++) {
                        var inline = n.style && n.style.opacity;
                        if (inline !== "" && inline != null && parseFloat(inline) <= 0.5) return true;
                    }
                    return false;
                } catch (e) { return false; }
            }
            function seeable(el) {
                try {
                    if (!window.getComputedStyle) return false;
                    if (dismissed(el)) return false;
                    for (var n = el, d = 0; n && n.nodeType === 1 && d < 12; n = n.parentNode, d++) {
                        var cs = getComputedStyle(n);
                        if (!cs) return false;
                        if (cs.display === "none" || cs.visibility === "hidden") return false;
                    }
                    return true;
                } catch (e) { return false; }
            }

            // ── gate 8a: only the ads this plugin rendered ─────────────────────────────────
            // ⛔ getSlots() RETURNS SLOTS WE DID NOT DEFINE. Google's own anchor arrives as an
            // <ins id="gpt_unit_…"> injected at body level, 96 px tall — short enough to sail past
            // the height test in gate 8b, and invisible to getOutOfPage(), which does not appear
            // anywhere in Google's published GPT surface and may simply not exist. Refreshing it
            // is out of scope three ways: it is not the inventory under test; refresh() on an
            // anchor is documented only for anchors the publisher defined and displayed first,
            // which this one was not by us; and it is the AdSense-linked unit, whose placement
            // policy on auto-refresh reads more strictly than Ad Manager's declaration path.
            // display-ads.php is the only thing in this plugin that renders an ad, and it always
            // wraps them in .display-ads-container. Outside that container the slot is not ours.
            function ours(el) {
                try {
                    var cs = document.querySelectorAll(".display-ads-container");
                    for (var i = 0; i < cs.length; i++) if (cs[i].contains(el)) return true;
                } catch (e) {}
                return false;   // fail closed: an unreadable DOM refreshes nothing
            }

            // ── gate 8b: never the out-of-page family ──────────────────────────────────────
            // DESIGN §11.6: the interstitial is "the one place Google's disposition is written
            // down against us" — a dynamically-allocated interstitial "can only be dismissed by
            // the user". getSlots() returns those too, and an anchor slot is pinned in view so
            // gate 4 passes trivially. Two independent tests, both failing toward "skip".
            function outOfPage(s, el) {
                try {
                    if (typeof s.getOutOfPage === "function" && s.getOutOfPage()) return true;
                } catch (e) {}
                try {
                    var r = el.getBoundingClientRect();
                    if (r && r.height > MAX_INPAGE_H) return true;
                } catch (e) { return true; }
                return false;
            }

            // ── gate 6: already clicked ────────────────────────────────────────────────────
            function markClicked(el) {
                if (!el) return;
                var all = slots();
                for (var i = 0; i < all.length; i++) {
                    var eid = eidOf(all[i]);
                    var c = eid ? document.getElementById(eid) : null;
                    if (c && c !== el && c.contains(el)) { st(eid).c = 1; return; }
                }
            }
            document.addEventListener("vi:adclick", function (e) {
                try {
                    var id = e && e.detail ? e.detail.slot : null;
                    markClicked(id ? document.getElementById(id) : null);
                } catch (err) {}
            }, false);
            // ⛔ vi:adclick comes from lp.js. Without the beacon, gate 6 is BLIND. The second path
            // is independent: focus moving into an ad iframe is the same signal lp.js reads
            // (basis "blur", ~94% of clicks). ⚠ It over-fires — an app switch while the ad frame
            // holds focus marks the slot clicked with no click — which costs revenue, never
            // safety, and shows up as `b:"c"` in the intent stream rather than as silence.
            window.addEventListener("blur", function () {
                try {
                    var a = document.activeElement;
                    if (a && a.tagName === "IFRAME") markClicked(a);
                } catch (err) {}
            }, true);

            // ── gate 3b: the page is actually painting ─────────────────────────────────────
            // document.hidden is a promise made by the host app. An Android WebView keeps timers
            // running unless the host pauses it, and if FB4A ever leaves one ticking while it is
            // off screen, gate 3 leaks and we manufacture impressions with nobody present. A frame
            // callback is host-independent: browsers stop delivering it when nothing is painted.
            function paintTick() {
                lastPaint = CLK();
                try { window.requestAnimationFrame(paintTick); } catch (e) {}
            }
            try {
                if (window.requestAnimationFrame) window.requestAnimationFrame(paintTick);
                else lastPaint = Infinity;   // no rAF ⇒ this gate abstains rather than blocks
            } catch (e) { lastPaint = Infinity; }

            // ── gates 1 & 2: per-slot clock, and viewability per CYCLE ─────────────────────
            g.cmd.push(function () {
                try {
                    var p = g.pubads();
                    p.addEventListener("slotRenderEnded", function (e) {
                        var eid = eidOf(e.slot);
                        if (!eid) return;
                        var x = st(eid);
                        x.r = CLK();
                        // ⛔ RESET, not sticky. Every cycle must prove itself seen before it may be
                        // refreshed again; sticky, one viewable impression at second 5 licenses a
                        // slot for the whole session.
                        // ⇒ DELIBERATE side effect: an empty render never fires impressionViewable,
                        //   so an unfilled slot is never refreshed. Google's own guidance says
                        //   refreshing never-viewable slots "can significantly lower your ActiveView
                        //   rate".
                        x.v = 0;
                    });
                    p.addEventListener("impressionViewable", function (e) {
                        var eid = eidOf(e.slot);
                        if (eid) st(eid).v = 1;
                    });
                } catch (err) {}
            });

            function tick() {
                // gate 3: a refresh in a backgrounded tab manufactures impressions no human can
                // see. That is the shape automated-traffic enforcement looks for, and we are
                // already under an IVT sanction. Hard, no exceptions.
                if (document.hidden) return;
                if (CLK() - lastPaint > PAINT_STALE_MS) return;
                // A finger anywhere on the glass means a gesture is in progress.
                if (fingers > 0) return;

                var all = slots();
                var t = CLK();
                for (var i = 0; i < all.length; i++) {
                    var s = all[i], eid = eidOf(s);
                    if (!eid) continue;
                    var x = st(eid);
                    if (x.n >= MAX_PER) { blocked(x, eid, "n"); continue; }        // 7  cap
                    if (x.c) { blocked(x, eid, "c"); continue; }                   // 6  clicked
                    // ⛔ x.r === 0 means we never saw this slot render — our listener attached
                    // after it did — so we do not know when its creative was delivered, and
                    // guessing here means guessing against the declaration. Reported once the slot
                    // is old enough that the silence is a finding rather than a wait.
                    if (!x.r) {
                        if (t - bootAt > EVERY_MS) blocked(x, eid, "r");
                        continue;
                    }
                    if (t - x.r < EVERY_MS) continue;                              // 1  the floor
                    if (!x.v) { blocked(x, eid, "v"); continue; }                  // 2  viewable
                    var el = document.getElementById(eid);
                    if (!el) { blocked(x, eid, "e"); continue; }                   // 8  still there
                    if (!ours(el)) { blocked(x, eid, "x"); continue; }             // 8a not ours
                    if (outOfPage(s, el)) { blocked(x, eid, "o"); continue; }      // 8b out-of-page
                    if (!seeable(el)) { blocked(x, eid, "i"); continue; }          // 4b visible
                    if (!onScreen(el)) { blocked(x, eid, "s"); continue; }         // 4  on screen
                    if (focusInside(el)) { blocked(x, eid, "f"); continue; }       // 5b engaged
                    if (touchedNear(el)) { blocked(x, eid, "t"); continue; }       // 5  touch

                    x.n++;
                    // ⛔ Both advanced NOW, not on the next slotRenderEnded. A refresh that renders
                    // nothing would otherwise be eligible again on the very next tick (the clock),
                    // and would keep spending the cap on a viewability licence earned once (the
                    // flag) — measured at 3 further refreshes on one licence before this line.
                    x.r = t;
                    x.v = 0;
                    x.b = {};
                    announce(eid, x.n, null);
                    // ⛔ ONE SLOT, IN AN EXPLICIT ARRAY. The argument-less form refreshes EVERY slot
                    // on the page, breaching gate 1 for anything that rendered late and gate 4 for
                    // everything off screen.
                    try { g.pubads().refresh([s]); } catch (err) {}
                    // One slot per tick: several at once is one request burst and one blurred audit
                    // trail. The next slot is eligible two seconds from now anyway.
                    return;
                }
            }
            setInterval(tick, TICK_MS);
        } catch (e) {}
    })();
    <?php endif; ?>

    var i = 0;

    function move() {
        if (i == 0) {
            i = 1;
            var elem = document.getElementById("myBar");
            if (!elem) {
                return;
            }
            var width = 10;
            var id = setInterval(frame, 50);

            function frame() {
                if (width >= 100) {
                    clearInterval(id);
                    i = 0;
                    const video = document.getElementById("videoplayer");
                    if (video) {
                        video.play();
                    }
                } else {
                    width++;
                    elem.style.width = width + "%";
                    elem.innerHTML = width + "%";
                }
            }
        }
    }

    window.onload = function() {
        move();
    };
</script>

<?php if (!empty($this->global_settings['sembunyikan_vinyet']) && (int) $this->global_settings['sembunyikan_vinyet'] === 1) : ?>
    <script>
        window.addEventListener('hashchange', function() {
            if (location.hash === '#google_vignette') {
                document.querySelectorAll('[data-vignette-loaded="true"]').forEach(el => {
                    el.style.opacity = '0';
                });
            }
        });
    </script>
<?php endif; ?>

<?php if (!empty($this->global_settings['sembunyikan_anchor']) && (int) $this->global_settings['sembunyikan_anchor'] === 1) : ?>
    <script>
        window.onload = () => {
            setTimeout(() => {
                document.querySelectorAll('[data-anchor-shown="true"]').forEach(el => {
                    el.style.opacity = '0';
                });
            }, 1000);
        };
    </script>
<?php endif; ?>


<script>
    // ── Hide blank slots & refresh-on-blank (uses ins[data-ad-status], tetap dipertahankan) ──
    function checkUnfilledAdsense() {
        const adSlots = document.querySelectorAll('.display-ads-container ins.adsbygoogle');
        let unfilledCount = 0;
        adSlots.forEach((slot, index) => {
            const status = slot.getAttribute('data-ad-status');
            if (status === 'unfilled') {
                unfilledCount++;
                const wrapperDiv = slot.closest('.display-ads');
                <?php if (!empty($this->global_settings['hide_element_blank_ads']) && (int) $this->global_settings['hide_element_blank_ads'] === 1) : ?>
                    if (wrapperDiv) wrapperDiv.remove();
                <?php endif; ?>
            }
        });
        <?php if (isset($this->global_settings['refresh_blank']) && intval($this->global_settings['refresh_blank']) > 0) : ?>
            if (adSlots.length > 0 && unfilledCount === adSlots.length) {
                if (canRefresh()) {
                    refreshCount++;
                    setTimeout(function() {
                        window.location.href = "<?= $refresh_url; ?>" + TGR_REFRESH_MARK;
                    }, <?= intval($this->global_settings['refresh_blank']) * 1000 ?>);
                }
            }
        <?php endif; ?>
    }

    // ── Hitung tayangan iklan: AdSense (data-ad-status) + Ad Manager (data-load-complete) ──
    <?php if ($this->save_log && !empty($this->traffic_id)) { ?>
    (function() {
        const _ajaxUrl = "<?= esc_url(TigerROI_Helpers::beacon_url()) ?>";
        const _logId   = <?= (int)$this->traffic_id ?>;
        const _token   = "<?= esc_js(TigerROI_Helpers::beacon_token($this->traffic_id)) ?>";
        let   _sent    = false;
        let   _grace, _debounce, _fallback, _poller;

        const _selIns = '.display-ads-container ins.adsbygoogle';

        // AdSense: slot berhasil tampil (data-ad-status="filled" di-set oleh Google)
        function _adsenseFilled()    { return document.querySelectorAll(_selIns + '[data-ad-status="filled"]').length; }
        // AdSense: slot yang sudah dapat respons apapun dari Google
        function _adsenseResponded() { return document.querySelectorAll(_selIns + '[data-ad-status]').length; }
        // AdSense: total slot di halaman
        function _adsenseTotal()     { return document.querySelectorAll(_selIns).length; }

        // Ad Manager: iframe yang berhasil load iklan (data-load-complete="true")
        function _admanagerFilled()  {
            return document.querySelectorAll('iframe[id^="google_ads_iframe_"][data-load-complete="true"]').length;
        }

        // Offerwall / Vignette: iframe aswift_* yang TIDAK di dalam ins.adsbygoogle
        // (offerwall tidak punya wrapper ins, beda dengan AdSense reguler)
        function _offerwallFilled() {
            var count = 0;
            document.querySelectorAll('iframe[id^="aswift_"][data-load-complete="true"]').forEach(function(el) {
                if (!el.closest('ins.adsbygoogle')) count++;
            });
            return count;
        }

        // Total dari semua sumber
        function _totalFilled() { return _adsenseFilled() + _admanagerFilled() + _offerwallFilled(); }

        function _send(count) {
            if (_sent || _logId <= 0) return;
            _sent = true;
            clearTimeout(_grace);
            navigator.sendBeacon(_ajaxUrl, new URLSearchParams({
                a:  's',
                id: _logId,
                v:  count,
                t:  _token
            }));
        }

        function _check() {
            if (_sent) return;
            const total     = _adsenseTotal();
            const responded = _adsenseResponded();

            // Semua slot AdSense sudah dapat respons → grace 1.5 detik untuk Ad Manager selesai
            if (total > 0 && responded >= total) {
                clearTimeout(_grace);
                _grace = setTimeout(function() {
                    if (_sent) return;
                    _observer.disconnect();
                    clearInterval(_poller);
                    clearTimeout(_fallback);
                    _send(_totalFilled());
                }, 1500);
            }
        }

        const _observer = new MutationObserver(function() {
            clearTimeout(_debounce);
            _debounce = setTimeout(_check, 250);
        });

        _observer.observe(document.documentElement, {
            childList:       true,
            subtree:         true,
            attributes:      true,
            attributeFilter: ['data-ad-status', 'data-load-complete']
        });

        // Polling 2 detik — safety net & handle kasus Ad Manager saja (tanpa ins.adsbygoogle)
        _poller = setInterval(_check, 2000);

        // Fallback: 12 detik — ads selalu load dari T=0 (cover layer mode)
        _fallback = setTimeout(function() {
            _observer.disconnect();
            clearInterval(_poller);
            clearTimeout(_debounce);
            clearTimeout(_grace);
            _send(_totalFilled());
        }, 12000);

        // Kirim saat user meninggalkan halaman
        window.addEventListener('pagehide', function() {
            _observer.disconnect();
            clearInterval(_poller);
            clearTimeout(_debounce);
            clearTimeout(_fallback);
            clearTimeout(_grace);
            _send(_totalFilled());
        });
    })();

    (function() {
        var _ckAjax  = "<?= esc_url(TigerROI_Helpers::beacon_url()) ?>";
        var _ckLogId = <?= (int)$this->traffic_id ?>;
        var _ckToken = "<?= esc_js(TigerROI_Helpers::beacon_token($this->traffic_id)) ?>";

        function _isAdFrame(el) {
            return el && el.tagName === 'IFRAME' && /^(aswift_|google_ads_iframe_)/.test(el.id || '');
        }

        var _adFocused = false;

        function _ckSend() {
            if (_ckLogId <= 0) return;
            var a = document.activeElement;
            if (!_isAdFrame(a)) return;   // fokus bukan di ad iframe → bukan klik iklan
            if (_adFocused) return;        // re-fire sesi fokus yang sama → suppress
            _adFocused = true;
            navigator.sendBeacon(_ckAjax, new URLSearchParams({
                a:  'c',
                id: _ckLogId,
                t:  _ckToken
            }));
        }

        function _releaseAdFocus() {
            if (_adFocused && !_isAdFrame(document.activeElement)) _adFocused = false;
        }

        window.addEventListener('blur',  function() { setTimeout(_ckSend, 0); });
        window.addEventListener('focus', function() { setTimeout(_releaseAdFocus, 0); });

        document.addEventListener('visibilitychange', function() {
            if (document.hidden) { _ckSend(); }
            else { setTimeout(_releaseAdFocus, 0); }
        });

        window.addEventListener('pagehide', function() { _ckSend(); });
    })();
    <?php } ?>

    function autoScrollLikeHuman(config = {}) {
        const settings = {
            minStep: config.minStep || 20,
            maxStep: config.maxStep || 40,
            minDelay: config.minDelay || 100,
            maxDelay: config.maxDelay || 300,
            pauseChance: config.pauseChance || 0.07,
            pauseExtraDelay: config.pauseExtraDelay || 2000,
            scrollUpChance: config.scrollUpChance || 0.1,
        };

        let currentPosition = window.scrollY;
        const maxScroll = document.body.scrollHeight - window.innerHeight;

        function scrollStep() {
            if (currentPosition >= maxScroll) return;

            const scrollUp = Math.random() < settings.scrollUpChance;
            const step = Math.floor(Math.random() * (settings.maxStep - settings.minStep + 1)) + settings.minStep;

            if (scrollUp) {
                currentPosition -= Math.floor(Math.random() * 20) + 10;
                currentPosition = Math.max(0, currentPosition);
            } else {
                currentPosition += step;
            }

            window.scrollTo({
                top: currentPosition,
                behavior: 'smooth'
            });

            let delay = Math.floor(Math.random() * (settings.maxDelay - settings.minDelay + 1)) + settings.minDelay;

            if (Math.random() < settings.pauseChance) {
                delay += settings.pauseExtraDelay;
            }

            setTimeout(scrollStep, delay);
        }

        scrollStep();
    }

    window.addEventListener('DOMContentLoaded', () => {
        setTimeout(checkUnfilledAdsense, 5000);


        <?php if (!empty($this->global_settings['auto_scroll']) && (int) $this->global_settings['auto_scroll'] === 1) : ?>
            setTimeout(() => {
                autoScrollLikeHuman({
                    minStep: 30,
                    maxStep: 60,
                    minDelay: 50,
                    maxDelay: 150,
                    pauseChance: 0.03,
                    scrollUpChance: 0.05
                });
            }, 1000);
        <?php endif; ?>
    });
</script>
<?php if (intval($this->delay_ads_seconds ?? 0) > 0 && empty($this->cover_ads)) : ?>
<script>
setTimeout(function() {
    var _wrap = document.getElementById('tgr-delay-ads-wrap');
    if (_wrap) {
        _wrap.classList.remove('tgr-behind-cover');
    }
    // Restore the video the instant the ads become clickable again: the 191 suppression is only
    // wanted while the cover is up. Permanent cover_ads never reaches here, so it stays inert.
    try { document.documentElement.classList.remove('tgr-cover-active'); } catch (e) {}
}, <?= intval($this->delay_ads_seconds) * 1000 ?>);
</script>
<?php endif; ?>
<?php if (!empty($this->vi_token) && $this->traffic_id > 0) : ?>
<?php
// The pageview beacon goes to beacon.php (SHORTINIT) instead of admin-ajax.php. Measured on the
// stylefemale origin 2026-09-02: the admin-ajax handler cost 133,7 ms of CPU per call, almost all
// of it booting WordPress and the four active plugins to read one row and POST it onward.
//
// ⚠ ONE ROLLOUT GUARD. `vi_ts` is written into the session by the redirect, so a page rendered
// from a session the PREVIOUS build wrote does not have it. The gate measures render latency as
// ts_sent - ts, so sending 0 would not merely lose a number — it would plant a 1,7-billion-ms
// outlier in the series. Those few visits keep using the admin-ajax handler, which reads the
// transient and still holds the real arrival time. The window closes when the sessions expire.
$_tgr_vi_fast = ((int) $this->vi_ts) > 0;
$_tgr_vi_url  = $_tgr_vi_fast
    ? TigerROI_Helpers::beacon_url()
    : (($this->global_settings['home_url'] ?? home_url()) . '/wp-admin/admin-ajax.php');
$_tgr_vi_body = $_tgr_vi_fast
    ? [
        'a'  => 'f',
        'id' => (int) $this->traffic_id,
        't'  => TigerROI_Helpers::vi_beacon_token($this->traffic_id, (string) $this->vi_token, (int) $this->vi_ts),
        'vi' => (string) $this->vi_token,
        'ts' => (int) $this->vi_ts,
    ]
    : [
        'action' => 'tigerroi-vi-fingerprint',
        'id'     => (int) $this->traffic_id,
    ];

// TWO BLOCKS, DELIBERATELY. Until 2026-09-09 the pageview was born inside the thumbmark callback,
// so jsdelivr, ThumbmarkJS and sendBeacon all had to succeed before the fleet learned the origin
// had served a page -- and the lone .catch() covered the import, not get(). Measured over 11h
// (n=49.848 served visits), 1,15% showed the page and the ads but lost the pageview.
//
// Thumbmark is not slow: p50 0,04 s past the first lp.js event (p90 1,15, p99 5,30). What fails is
// the chain that never resolves, so the fix is a deadline, not an optimisation.
//
// ⚠ The sender stays in its own ES5 block, ahead of the import: `import()` is a syntax error on the
// old Android WebViews this fleet still serves, and that kills the whole block at parse time.
//
// One send only. Resending on a late fingerprint would add ~2,3% more requests to beacon.php, and
// php-fpm occupancy is the origin's cliff. The price, measured: at a 3 s deadline 2,31% of visits
// send an empty fingerprint (2 s -> 4,43%, 5 s -> 1,09%). Cheap, because visitor-identity does not
// use it -- every resolve run since 09-05 reports rows_changed = 0.
?>
<script>
(function () {
    if (window.__tgrViSend) { return; }

    var _viUrl   = <?= json_encode(esc_url($_tgr_vi_url)) ?>;
    var _viBody  = <?= json_encode($_tgr_vi_body) ?>;
    var _viFpKey = <?= json_encode($_tgr_vi_fast ? 'fp' : 'fingerprint') ?>;
    var _viSent  = false;

    // Latch only once the browser has actually queued it. sendBeacon returns false when its queue
    // is full or the body is over the cap, and latching on a refusal would drop the pageview in
    // silence -- the failure this block exists to remove.
    function _viSend(fp, why) {
        if (_viSent) { return; }
        try {
            var p = new URLSearchParams(_viBody);
            p.append(_viFpKey, fp || '');
            p.append('fs', why);
            _viSent = navigator.sendBeacon(_viUrl, p) !== false;
        } catch (e) {}
    }
    window.__tgrViSend = _viSend;

    setTimeout(function () { _viSend('', 'timeout'); }, 3000);

    // Both events, deliberately. visibilitychange covers backgrounding, pagehide covers navigation
    // and bfcache, and neither stands in for the other on the WebViews this fleet still serves --
    // a visitor tapping straight off the page is exactly the cohort being recovered here.
    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'hidden') { _viSend('', 'hide'); }
    });
    window.addEventListener('pagehide', function () { _viSend('', 'hide'); });
})();
</script>
<script>
(function () {
    var send = window.__tgrViSend;
    if (!send) { return; }
    import('https://cdn.jsdelivr.net/npm/@thumbmarkjs/thumbmarkjs/dist/thumbmark.umd.js').then(
        function () {
            // Two handlers, not one trailing .catch: a rejecting get() (canvas or AudioContext
            // blocked) was the common failure and the old .catch sat only on the import.
            new ThumbmarkJS.Thumbmark().get().then(
                function (tm) { send(tm && tm.thumbmark, 'tm'); },
                function () { send('', 'err'); }
            );
        },
        function () { send('', 'err'); }
    );
})();
</script>
<?php endif; ?>

<?php if (!empty($this->vi_token) && !empty($this->vi_gate_host) && TigerROI_Helpers::get_option('vi_gate_enabled', true)) : ?>
<?php
// Beacon VISINT dimuat dari gate (lp.js), bukan lagi di-inline di plugin.
// - Host per-domain via $this->vi_gate_host (go.{root-domain}) — same-site dengan LP → arrival ~99.9%.
//   Jangan disatukan ke satu host global.
// - data-vi WAJIB: permalink WP me-redirect & membuang query string, skrip tak bisa andalkan ?_vi=.
// - Posisi tetap SETELAH tag AdSense (footer) & kondisi injeksi tetap sama seperti sebelumnya.
// - async dipertahankan agar tidak menahan render halaman.
// data-tid = tgrroi_logs.id for THIS render, handed to the beacon so a load can be joined back
// to the server-side row the LP already writes for every page it serves — including the reload
// hops, which are the only place those are recorded at all (see /manage/logs).
// ⚠ 0 when simpan_log is off, and the beacon must treat it as absent rather than as an id.
// The beacon's own load id is what separates loads; this only bridges to the log.
// ⛔ No data-ar / data-arf (0.4.63, removed 0.4.64): stripInternalParams() 302s auto_refresh and _arf away before
//    this render, so both were absent on every load. Reloads are counted from the beacon's L per request.
// data-lp / data-tpl / data-vid: what THIS render served, for joining click withdrawals to the page Google saw
// (visint IVT investigation, 2026-09-17): the landing slug, the display template actually included (a
// __random__ landing draws one per render) and the index of the video picked from video_urls. Computed by
// PHP for this render, so unlike the query markers they cannot be stripped before lp.js reads them.
// Absent, never empty, when unknown. Beacon 4.57.0 copies them onto `session` as lp / tpl / vid.
$_tgr_page = (is_string($this->slug) && $this->slug !== '' ? ' data-lp="' . esc_attr(substr($this->slug, 0, 80)) . '"' : '')
    . (is_string($this->rendered_template) && $this->rendered_template !== '' ? ' data-tpl="' . esc_attr(substr($this->rendered_template, 0, 64)) . '"' : '')
    . (is_int($this->selected_video_index) ? ' data-vid="' . (int) $this->selected_video_index . '"' : '');
printf(
    '<script src="%s/lp.js" data-vi="%s"%s%s async></script>',
    esc_url($this->vi_gate_host),
    esc_attr($this->vi_token),
    ((int) $this->traffic_id) > 0 ? ' data-tid="' . esc_attr((string) (int) $this->traffic_id) . '"' : '',
    $_tgr_page
);
?>
<?php endif; ?>

<?php
if ((int)(bool)$this->landing_settings['is_skeleton_preserved']) {
    get_sidebar();
    get_footer();
}
?>
