function (C, window, document) {
    // Printed inline by footer-script.php; tested directly with a virtual clock.
    if (window.__tgrPageRefresh) return;
    window.__tgrPageRefresh = true;
    var clock = window.performance && window.performance.now
        ? function () { return window.performance.now(); }
        : function () { return Date.now(); };
    var start = clock(), lastActivity = start, blankSince = null;
    var delay = Math.max(0, +C.delayMs || 0), blankDelay = Math.max(0, +C.blankMs || 0);
    var max = Math.max(0, Math.min(100, Math.floor(+C.max || 0)));
    var refreshKey = 'refresh_count_' + C.slug;
    var nextAttempt = null;
    var navigated = false, suspended = false, touchAt = null, timer = null;
    var claiming = false, storageReady = null, epoch = 0, database = null;
    var nav = window.navigator || {};
    window.__tgrPageRefreshPending = function () {
        try { return delay > 0 && max > 0 && writableStorage() && readCount() < max; }
        catch (e) { storageReady = false; return false; }
    };
    if (!C.hideBlank && (max === 0 || (delay === 0 && blankDelay === 0))) return;

    function readCount() {
        var raw = window.localStorage.getItem(refreshKey);
        // Predator's first-load initializer could store/produce NaN. Treat it as zero.
        return raw !== null && /^\d+$/.test(raw) ? Number(raw) : 0;
    }
    function writableStorage() {
        if (storageReady !== null) return storageReady;
        try {
            if (!(nav.locks && nav.locks.request) && !window.indexedDB) return (storageReady = false);
            // Probe a separate key: never overwrite a live counter outside the lock.
            var probe = refreshKey + ':probe:' + Math.random().toString(36).slice(2);
            window.localStorage.setItem(probe, '1');
            if (window.localStorage.getItem(probe) !== '1') return (storageReady = false);
            window.localStorage.removeItem(probe);
            return (storageReady = true);
        } catch (e) { return (storageReady = false); }
    }
    function eligible() {
        var now = clock();
        return !navigated && !suspended && !document.hidden && document.visibilityState !== 'hidden'
            && max > 0 && now - start >= 5000 && now - lastActivity < 30000
            && !(touchAt !== null && now - touchAt < 5000);
    }
    function navigate(expectedEpoch, periodic) {
        if (epoch !== expectedEpoch || !eligible()) return;
        // A lock may be acquired after an ad has filled. Recheck blank-only requests.
        if (!periodic) {
            var slots = document.querySelectorAll('.display-ads-container ins.adsbygoogle');
            if (!slots.length) return;
            for (var i = 0; i < slots.length; i++) {
                if (slots[i].getAttribute('data-ad-status') !== 'unfilled') return;
            }
        }
        var count = readCount();
        if (count >= max) return;
        window.localStorage.setItem(refreshKey, String(count + 1));
        if (readCount() !== count + 1) { storageReady = false; return; }
        navigated = true;
        window.clearInterval(timer);
        timer = null;
        window.location.assign(C.url);
    }
    function claim(periodic) {
        if (claiming || !writableStorage()) return;
        claiming = true;
        var expectedEpoch = epoch;
        if (nav.locks && nav.locks.request) {
            try {
                nav.locks.request(refreshKey, { ifAvailable: true }, function (lock) {
                    try { if (lock) navigate(expectedEpoch, periodic); }
                    catch (e) { storageReady = false; }
                    finally { claiming = false; }
                }).catch(function () { claiming = false; storageReady = false; });
            } catch (e) { claiming = false; storageReady = false; }
            return;
        }
        // IndexedDB readwrite transactions serialize tabs on older browsers without Web Locks.
        // The counter remains in localStorage, using Predator's key and lifetime.
        function transact(db) {
            if (epoch !== expectedEpoch) { claiming = false; return; }
            try {
                var tx = db.transaction('refresh', 'readwrite');
                tx.oncomplete = function () { claiming = false; };
                tx.onerror = tx.onabort = function () { claiming = false; storageReady = false; };
                tx.objectStore('refresh').get(refreshKey).onsuccess = function () {
                    try { navigate(expectedEpoch, periodic); }
                    catch (e) { storageReady = false; }
                };
            } catch (e) { claiming = false; storageReady = false; }
        }
        if (database) { transact(database); return; }
        try {
            var request = window.indexedDB.open('tigerroi-page-refresh', 1);
            request.onupgradeneeded = function () { request.result.createObjectStore('refresh'); };
            request.onerror = request.onblocked = function () { claiming = false; storageReady = false; };
            request.onsuccess = function () {
                if (epoch !== expectedEpoch || suspended || storageReady === false) {
                    request.result.close();
                    claiming = false;
                    return;
                }
                database = request.result;
                database.onversionchange = function () { database.close(); database = null; };
                transact(database);
            };
        } catch (e) { claiming = false; storageReady = false; }
    }

    function active() { lastActivity = clock(); }
    ['mousemove', 'scroll', 'keydown', 'click', 'touchstart'].forEach(function (name) {
        window.addEventListener(name, active, { passive: true });
    });
    window.addEventListener('touchstart', function () { touchAt = clock(); }, { passive: true });
    ['touchend', 'touchcancel'].forEach(function (name) {
        window.addEventListener(name, function () { touchAt = null; active(); }, { passive: true });
    });
    window.addEventListener('pagehide', function () {
        suspended = true;
        epoch++;
        window.clearInterval(timer);
        timer = null;
        // Open database connections can prevent older browsers from caching the page.
        if (database) { database.close(); database = null; }
    });
    window.addEventListener('pageshow', function (event) {
        suspended = false;
        if (navigated || (event && event.persisted)) {
            epoch++;
            navigated = false;
            claiming = false;
            storageReady = null;
            start = lastActivity = clock();
            blankSince = touchAt = null;
            nextAttempt = null;
            loaded();
        }
        begin();
    });

    function tick() {
        if (navigated || suspended) return;
        var now = clock();
        var due = nextAttempt !== null && now >= nextAttempt;
        if (due) nextAttempt = now + delay;
        if (document.hidden || document.visibilityState === 'hidden') return;
        var slots = document.querySelectorAll('.display-ads-container ins.adsbygoogle');
        var empty = slots.length > 0;
        var wrappers = [], blanks = [];
        for (var i = 0; i < slots.length; i++) {
            var unfilled = slots[i].getAttribute('data-ad-status') === 'unfilled';
            if (!unfilled) empty = false;
            if (C.hideBlank) {
                var wrapper = slots[i].closest('.display-ads');
                if (wrapper) {
                    var index = wrappers.indexOf(wrapper);
                    if (index < 0) { index = wrappers.length; wrappers.push(wrapper); blanks.push(true); }
                    if (!unfilled) blanks[index] = false;
                }
            }
        }
        // Hide only wrappers whose own slots are all empty; restore them on refill.
        for (var j = 0; j < wrappers.length; j++) {
            var box = wrappers[j];
            if (blanks[j]) {
                if (box.__tgrBlankDisplay === undefined) box.__tgrBlankDisplay = box.style.display || '';
                box.style.display = 'none';
            } else if (box.__tgrBlankDisplay !== undefined) {
                box.style.display = box.__tgrBlankDisplay;
                delete box.__tgrBlankDisplay;
            }
        }
        if (empty) { if (blankSince === null) blankSince = now; }
        else blankSince = null;

        if (!eligible()) return;
        var blankDue = blankDelay > 0 && blankSince !== null && now - blankSince >= blankDelay;
        if (!due && !blankDue) return;
        claim(due);
    }
    function begin() {
        if (timer !== null) return;
        timer = window.setInterval(tick, 1000);
        tick();
    }
    function loaded() {
        if (delay > 0 && nextAttempt === null) nextAttempt = clock() + delay;
    }
    if (document.readyState === 'complete') loaded();
    else window.addEventListener('load', loaded);
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', begin);
    else begin();
}
