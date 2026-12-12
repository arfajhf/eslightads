function (C, window, document) {
    function initialize() {
        var root = document.getElementById('ctr-edit-refresh');
        if (!C || !root || window.__tgrCTREditor) return;
        window.__tgrCTREditor = true;
        var select = document.getElementById('auto_refresh');
        var cap = document.querySelector('input[name="ntb_max_refresh"]');
        var slider = document.getElementById('ctr-refresh-slider');
        var minInput = document.getElementById('ctr-refresh-min');
        var maxInput = document.getElementById('ctr-refresh-max');
        if (slider) slider.setAttribute('data-ctr-managed', '1');
        [minInput, maxInput].forEach(function (input) { if (input) input.readOnly = true; });
        var policy = null, until = 0, nextPoll = 0, checkedAt = 0;
        var pending = null, generation = 0, suspended = false, timer = null;
        var reason = 'waiting';
        var retry = Math.max(5, Math.min(600, +C.checkSeconds || 600)) * 1000;
        var labels = {safe: 'Safe', warning: 'Warning', emergency: 'Emergency', insufficient: 'Impresi belum cukup'};
        var reasons = {
            waiting: 'Mengambil keputusan API untuk LP ini.',
            expired: 'Data kedaluwarsa; refresh halaman dihentikan sampai ada data valid.',
            request_failed: 'Gagal membaca keputusan plugin. Mencoba lagi sesuai interval cek API.',
            timeout: 'Permintaan keputusan terlalu lama. Mencoba lagi sesuai interval cek API.',
            invalid_policy: 'Format keputusan plugin tidak valid; refresh halaman dihentikan.',
            api_error: 'Endpoint API gagal diakses dari server WordPress.',
            invalid_json: 'Respons endpoint bukan JSON yang valid.',
            identity_mismatch: 'Subdomain atau slug pada JSON berbeda dari LP ini.',
            stale_data: 'Timestamp data API sudah kedaluwarsa.',
            status_mismatch: 'Status CTR tidak sesuai angka CTR dan threshold.',
            invalid_time: 'Timestamp API tidak valid.',
            invalid_numbers: 'Angka CTR, impresi, atau threshold tidak valid.',
            invalid_thresholds: 'Threshold API tidak valid.',
            checking: 'Server sedang mengambil data API; menunggu keputusan berikutnya.'
        };
        function field(name, text) {
            var element = root.querySelector('[data-ctr-field="' + name + '"]');
            if (element) element.textContent = text;
        }
        function applyRange(range) {
            if (minInput) minInput.value = range[0];
            if (maxInput) maxInput.value = range[1];
            if (slider && window.jQuery) {
                var track = window.jQuery(slider).find('.slider-track');
                if (track.hasClass('ui-slider')) { track.slider('values', range); track.slider('disable'); }
            }
        }
        function render() {
            var fresh = policy && Date.now() < until;
            var range = fresh ? [policy.minSeconds, policy.maxSeconds] : [0, 0];
            var status = fresh ? labels[policy.status] : (reason === 'waiting' ? 'Menunggu API…' : 'Data tidak tersedia');
            var note = fresh ? (policy.status === 'safe' || policy.status === 'warning' ? labels[policy.status] + ': refresh halaman nonaktif.'
                : policy.status === 'emergency' && Math.floor(policy.ctrPercent) < 9 ? 'CTR belum mencapai 9%; refresh halaman nonaktif.'
                : policy.status === 'insufficient' ? 'Impresi belum mencapai minimum; refresh halaman nonaktif.'
                : 'Timer LP mengikuti rentang ini selama batas refresh belum habis dan syarat aktivitas terpenuhi.')
                : (reasons[reason] || 'Keputusan API tidak tersedia; refresh halaman dihentikan.');
            if (fresh && cap && !(Math.floor(Number(cap.value)) > 0)) {
                range = [0, 0]; note = 'Maksimal Refresh Otomatis harus lebih dari 0. Status API: ' + labels[policy.status] + '.';
                status = 'Batas refresh 0';
            }
            field('status', status + (fresh ? ' · CTR ' + policy.ctrPercent + '%' : ''));
            applyRange(range);
            field('note', note);
            field('updated', checkedAt ? 'Pemeriksaan terakhir: ' + new Date(checkedAt).toLocaleTimeString() : '');
        }
        function stopPolicy(why) { policy = null; until = 0; reason = why; render(); }
        function cancel() {
            generation++;
            if (pending && pending.controller) pending.controller.abort();
            pending = null;
        }
        function tick() {
            if (suspended) return;
            var now = Date.now();
            if (policy && now >= until) { stopPolicy('expired'); nextPoll = 0; }
            if (pending && now - pending.started >= 8000) {
                cancel(); stopPolicy('timeout'); nextPoll = now + retry;
            }
            if (pending || now < nextPoll || document.hidden) return;
            if (!window.fetch) { stopPolicy('request_failed'); nextPoll = now + retry; return; }
            var id = ++generation, started = now;
            var controller = window.AbortController ? new window.AbortController() : null;
            pending = {started: started, controller: controller};
            var options = {cache: 'no-store', credentials: 'omit'};
            if (controller) options.signal = controller.signal;
            function failed() {
                if (id !== generation || suspended) return;
                pending = null; stopPolicy('request_failed'); nextPoll = Date.now() + retry;
            }
            try {
                window.fetch(C.url, options).then(function (response) {
                    if (!response.ok) throw new Error('HTTP');
                    return response.json();
                }).then(function (data) {
                    if (id !== generation || suspended) return;
                    pending = null;
                    if (Date.now() - started >= 8000) throw new Error('timeout');
                    if (!data || typeof data.pollAfterSeconds !== 'number' || !isFinite(data.pollAfterSeconds)) throw new Error('policy');
                    checkedAt = Date.now();
                    nextPoll = checkedAt + Math.max(1, Math.min(600, data.pollAfterSeconds)) * 1000;
                    var validCTR = typeof data.ctrPercent === 'number' && isFinite(data.ctrPercent)
                        && data.ctrPercent >= 0 && data.ctrPercent <= 100;
                    var range = validCTR && data.status === 'emergency' ? (Math.floor(data.ctrPercent) >= 11 ? [15, 17] : Math.floor(data.ctrPercent) >= 9 ? [25, 30] : [0, 0])
                        : validCTR && ['safe', 'warning', 'insufficient'].indexOf(data.status) >= 0 ? [0, 0] : null;
                    if (!range || data.minSeconds !== range[0] || data.maxSeconds !== range[1]
                        || typeof data.validForSeconds !== 'number' || !isFinite(data.validForSeconds)
                        || data.validForSeconds <= 0 || data.validForSeconds > 600) {
                        stopPolicy(typeof data.reason === 'string' ? data.reason : 'invalid_policy'); return;
                    }
                    until = started + data.validForSeconds * 1000;
                    if (until <= Date.now()) { stopPolicy('expired'); return; }
                    nextPoll = Math.min(nextPoll, until);
                    policy = data; reason = 'ok'; render();
                }).catch(failed);
            } catch (e) { failed(); }
        }
        [select, cap].forEach(function (element) {
            if (element) { element.addEventListener('change', render); element.addEventListener('input', render); }
        });
        window.addEventListener('pagehide', function () {
            suspended = true; cancel(); window.clearInterval(timer); timer = null;
        });
        window.addEventListener('pageshow', function (event) {
            if (!event || !event.persisted) return;
            suspended = false; stopPolicy('waiting'); nextPoll = 0;
            if (timer === null) timer = window.setInterval(tick, 1000);
            tick();
        });
        render(); timer = window.setInterval(tick, 1000); tick();
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initialize, {once: true});
    else initialize();
}
