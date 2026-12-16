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
        var savedMin = document.querySelector('input[name="ntb_waktu_refresh_min"]');
        var savedMax = document.querySelector('input[name="ntb_waktu_refresh_max"]');
        function field(name, value) {
            var el = root.querySelector('[data-ctr-field="' + name + '"]');
            if (el) el.textContent = value;
        }
        function render() {
            var mode = select ? select.value : 'auto_safe_ctr';
            var auto = mode === 'auto_safe_ctr';
            var snapshot = C.snapshot || {};
            var ctr = Number(snapshot.ctr_percent) || 0;
            var active = !!snapshot.is_emergency || ctr >= (typeof C.thresholdHigh === 'number' ? C.thresholdHigh : 9);
            var manual = [Number(savedMin && savedMin.value) || 0, Number(savedMax && savedMax.value) || 0];
            var range = auto ? (active ? [10, 14] : [0, 0]) : mode === 'off' ? [0, 0] : manual;
            var disabled = mode !== 'on_load';
            if (slider) slider.setAttribute('data-ctr-managed', disabled ? '1' : '0');
            if (minInput) { minInput.readOnly = disabled; minInput.value = range[0]; }
            if (maxInput) { maxInput.readOnly = disabled; maxInput.value = range[1]; }
            if (slider && window.jQuery) {
                var track = window.jQuery(slider).find('.slider-track');
                if (track.hasClass('ui-slider')) { track.slider('values', range); track.slider(disabled ? 'disable' : 'enable'); }
            }
            var text = auto ? (active ? 'Emergency' : 'Safe') + ' · CTR ' + ctr + '%' : mode === 'off' ? 'Off' : 'Manual';
            var note = auto ? 'Snapshot CTR saat halaman dibuka; cache 5 menit. Muat ulang untuk membaca snapshot berikutnya.'
                : mode === 'off' ? 'Timer refresh utama dimatikan.' : 'Mengikuti timer tersimpan. Jika 0–0, timer pengganti 16–20 detik digunakan saat LP dibuka.';
            if (cap && Number(cap.value) <= 0) note += ' Batas refresh 0: halaman tidak akan refresh.';
            field('status', text); field('note', note);
        }
        [select, cap, savedMin, savedMax].forEach(function (el) { if (el) el.addEventListener('change', render); });
        render();
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initialize, {once: true});
    else initialize();
}
