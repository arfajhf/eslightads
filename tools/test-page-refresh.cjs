const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');
const source = '(' + fs.readFileSync(path.join(__dirname, '../assets/js/page-refresh.js'), 'utf8') + ')(config, window, document);';
let checks = 0;
function test(name, run) { run(); checks++; console.log('PASS: ' + name); }
const lockManagers = new WeakMap();
function fixture(config = {}, hidden = false, loading = false, storage = new Map(), environment = {}) {
    const slug = config.slug || 'landing';
    if (config.count !== undefined) storage.set('refresh_count_' + slug, String(config.count));
    const f = { now: 0, slots: [], navigations: [], intervals: new Map(), events: {}, docEvents: {} };
    const on = (events, name, fn) => (events[name] ||= []).push(fn);
    if (!lockManagers.has(storage)) {
        const held = new Set();
        lockManagers.set(storage, { request(name, options, callback) {
            if (held.has(name)) return Promise.resolve(callback(null));
            held.add(name);
            try { return Promise.resolve(callback({name})); } finally { held.delete(name); }
        }});
    }
    const window = {
        navigator: { locks: lockManagers.get(storage) },
        localStorage: {getItem: key => storage.get(key) ?? null, setItem: (key, value) => storage.set(key, value), removeItem: key => storage.delete(key)},
        URL, performance: { now: () => f.now },
        location: { href: 'https://local.test/post', assign: url => f.navigations.push(url) },
        addEventListener: (name, fn) => on(f.events, name, fn),
        setInterval: fn => { const id = f.intervals.size + 1; f.intervals.set(id, fn); return id; },
        clearInterval: id => f.intervals.delete(id),
        ...environment,
    };
    const document = {
        hidden, visibilityState: hidden ? 'hidden' : 'visible', readyState: loading ? 'loading' : 'complete',
        querySelectorAll: () => f.slots,
        addEventListener: (name, fn) => on(f.docEvents, name, fn),
    };
    f.storage = storage;
    f.context = vm.createContext({ window, document, Date: {now: () => f.wallNow === undefined ? f.now : f.wallNow}, config: { url: 'https://local.test/landing?auto_refresh=1', delayMs: 10000, blankMs: 0, max: 3, slug, hideBlank: false, ...config } });
    vm.runInContext(source, f.context);
    f.tick = time => { f.now = time; [...f.intervals.values()].forEach(fn => fn()); };
    f.fire = (name, event) => (f.events[name] || []).forEach(fn => fn(event));
    f.visibility = value => { document.hidden = value; document.visibilityState = value ? 'hidden' : 'visible'; };
    f.ready = () => (f.docEvents.DOMContentLoaded || []).forEach(fn => fn());
    return f;
}
function slot(status) {
    const s = { status, wrapper: { style: {} }, getAttribute: () => s.status, closest: () => s.wrapper };
    return s;
}
test('timer waits until due, marks refresh, and navigates once', () => {
    const f = fixture(); f.tick(9999); assert.equal(f.navigations.length, 0);
    f.tick(10000); f.tick(20000); assert.equal(f.navigations.length, 1);
    assert.equal(new URL(f.navigations[0]).searchParams.get('auto_refresh'), '1');
    assert.equal(f.storage.get('refresh_count_landing'), '1');
});
test('zero timer disables periodic refresh', () => { const f = fixture({delayMs: 0}); f.tick(20000); assert.equal(f.navigations.length, 0); });
test('max zero and exhausted caps stop navigation', () => {
    for (const c of [{max: 0}, {count: 3}, {count: 4}]) { const f = fixture(c); f.tick(10000); assert.equal(f.navigations.length, 0); }
});
test('last remaining hop is allowed', () => { const f = fixture({count: 2}); f.tick(10000); assert.equal(f.navigations.length, 1); });
test('initially hidden tab does not refresh', () => { const f = fixture({}, true); f.tick(10000); assert.equal(f.navigations.length, 0); });
test('hiding a tab after timer start defers navigation', () => {
    const f = fixture(); f.tick(9000); f.visibility(true); f.tick(10000); assert.equal(f.navigations.length, 0);
    f.visibility(false); f.tick(11000); assert.equal(f.navigations.length, 0); f.tick(20000); assert.equal(f.navigations.length, 1);
});
test('idle page waits for user activity', () => {
    const f = fixture({delayMs: 40000}); f.tick(40000); assert.equal(f.navigations.length, 0);
    f.tick(79000); f.fire('scroll'); f.tick(80000); assert.equal(f.navigations.length, 1);
});
test('minimum dwell includes exact five-second boundary', () => {
    const f = fixture({delayMs: 5000}); f.tick(4999); assert.equal(f.navigations.length, 0);
    f.tick(5000); assert.equal(f.navigations.length, 1);
});
test('late unfilled ads are detected and get their full delay', () => {
    const f = fixture({delayMs: 0, blankMs: 3000}); f.tick(5000); f.slots = [slot('unfilled')];
    f.tick(7000); f.tick(9999); assert.equal(f.navigations.length, 0);
    f.tick(10000); assert.equal(f.navigations.length, 1);
});
test('pending or filled slots prevent blank refresh', () => {
    for (const status of [null, 'filled']) {
        const f = fixture({delayMs: 0, blankMs: 1000}); f.slots = [slot('unfilled'), slot(status)];
        f.tick(1000); f.tick(10000); assert.equal(f.navigations.length, 0);
    }
});
test('a slot filling cancels blank refresh countdown', () => {
    const f = fixture({delayMs: 0, blankMs: 4000}); const s = slot('unfilled'); f.slots = [s];
    f.tick(1000); s.status = 'filled'; f.tick(5000); assert.equal(f.navigations.length, 0);
});
test('hidden blank slots remain observable', () => {
    const f = fixture({delayMs: 0, blankMs: 1000, hideBlank: true}); const s = slot('unfilled'); f.slots = [s];
    f.tick(1000); assert.equal(s.wrapper.style.display, 'none'); f.tick(5000); assert.equal(f.navigations.length, 1);
});
test('periodic and blank triggers share one navigation', () => {
    const f = fixture({blankMs: 9000}); f.slots = [slot('unfilled')]; f.tick(1000); f.tick(10000);
    assert.equal(f.navigations.length, 1);
});
test('URL follows server URL without requiring browser URL API', () => {
    const f = fixture({url: 'https://local.test/landing?auto_refresh=1&campaign=a%26b%3D2#video'}); f.context.window.URL = undefined; f.tick(10000);
    const u = new URL(f.navigations[0]); assert.equal(u.searchParams.get('campaign'), 'a&b=2');
    assert.deepEqual(u.searchParams.getAll('_arf'), []); assert.equal(u.hash, '#video');
});
test('active touch defers navigation and touchend releases it', () => {
    const f = fixture(); f.tick(9000); f.fire('touchstart'); f.tick(10000); assert.equal(f.navigations.length, 0);
    f.fire('touchend'); f.tick(11000); assert.equal(f.navigations.length, 0); f.tick(20000); assert.equal(f.navigations.length, 1);
});
test('pagehide suspends and pageshow resumes', () => {
    const f = fixture(); f.fire('pagehide'); f.tick(10000); assert.equal(f.navigations.length, 0);
    f.fire('pageshow'); f.tick(11000); assert.equal(f.navigations.length, 1);
});
test('initialization after DOM ready and duplicate invocation are safe', () => {
    const f = fixture(); vm.runInContext(source, f.context); assert.equal(f.intervals.size, 1);
    f.tick(10000); assert.equal(f.navigations.length, 1);
});
test('initialization before DOM ready waits and only starts once', () => {
    const f = fixture({}, false, true); assert.equal(f.intervals.size, 0);
    f.ready(); f.ready(); assert.equal(f.intervals.size, 1); f.tick(10000); assert.equal(f.navigations.length, 0);
    f.fire('load'); f.tick(19000); assert.equal(f.navigations.length, 0); f.tick(20000); assert.equal(f.navigations.length, 1);
});
test('fully disabled controller does not poll', () => {
    const f = fixture({delayMs: 0, blankMs: 0}); assert.equal(f.intervals.size, 0);
});
test('exhausted cap still allows hiding blank slots without reloading', () => {
    const f = fixture({count: 3, hideBlank: true}); const s = slot('unfilled'); f.slots = [s];
    f.tick(10000); assert.equal(s.wrapper.style.display, 'none'); assert.equal(f.navigations.length, 0);
});
test('fresh browser refreshes on first visit without NaN', () => {
    const f=fixture(); f.tick(10000); assert.equal(f.storage.get('refresh_count_landing'), '1');
});
test('counter persists across reloads and stops at cap', () => {
    const storage=new Map();
    for(let i=0;i<4;i++) {const f=fixture({},false,false,storage); f.tick(10000); assert.equal(f.navigations.length,i<3?1:0);}
    assert.equal(storage.get('refresh_count_landing'),'3');
});
test('separate slugs have independent counters', () => {
    const storage=new Map([['refresh_count_other','3']]); const f=fixture({},false,false,storage);
    f.tick(10000); assert.equal(f.navigations.length,1);
});
test('legacy NaN is recovered', () => {
    const f=fixture({},false,false,new Map([['refresh_count_landing','NaN']]));
    f.tick(10000); assert.equal(f.storage.get('refresh_count_landing'),'1');
});
test('latest counter from another tab is respected', () => {
    const f=fixture(); f.storage.set('refresh_count_landing','3'); f.tick(10000); assert.equal(f.navigations.length,0);
});
test('blocked storage cannot cause an unbounded reload loop', () => {
    const f=fixture(); f.context.window.localStorage.setItem=()=>{throw Error('blocked')};
    f.tick(10000); assert.equal(f.navigations.length,0);
});
test('filled slots recover their original display', () => {
    const f=fixture({delayMs:0,hideBlank:true});const s=slot('unfilled');s.wrapper.style.display='flex';f.slots=[s];
    f.tick(1000);assert.equal(s.wrapper.style.display,'none');s.status='filled';f.tick(2000);assert.equal(s.wrapper.style.display,'flex');
});
test('slot refresh gate follows the browser cap', () => {
    const f=fixture();assert.equal(f.context.window.__tgrPageRefreshPending(),true);
    f.storage.set('refresh_count_landing','3');assert.equal(f.context.window.__tgrPageRefreshPending(),false);
});
test('disabled page timer does not suppress slot refresh', () => {
    const f=fixture({delayMs:0});assert.equal(f.context.window.__tgrPageRefreshPending(),false);
});
test('mixed slots sharing a wrapper remain visible in either DOM order', () => {
    for (const reverse of [false,true]) {
        const f=fixture({delayMs:0,hideBlank:true});const a=slot('unfilled'),b=slot('filled');b.wrapper=a.wrapper;
        f.slots=reverse?[b,a]:[a,b];f.tick(1000);assert.notEqual(a.wrapper.style.display,'none');
    }
});

test('back/forward cache restarts the timer and keeps the persisted counter', () => {
    const f=fixture(); f.tick(10000); assert.equal(f.navigations.length,1);
    f.fire('pagehide'); f.tick(20000); f.fire('pageshow',{persisted:true});
    assert.equal(f.intervals.size,1); f.tick(29999); assert.equal(f.navigations.length,1);
    f.tick(30000); assert.equal(f.navigations.length,2); assert.equal(f.storage.get('refresh_count_landing'),'2');
});
test('back/forward cache respects an already exhausted counter', () => {
    const f=fixture({count:2}); f.tick(10000); f.fire('pagehide'); f.tick(20000);
    f.fire('pageshow',{persisted:true}); f.tick(30000); assert.equal(f.navigations.length,1);
});
test('read-only storage releases the slot-refresh gate', () => {
    const f=fixture(); f.context.window.localStorage.setItem=()=>{throw Error('read only')};
    assert.equal(f.context.window.__tgrPageRefreshPending(),false);
    f.tick(10000); assert.equal(f.navigations.length,0);
});
test('storage failure after a successful probe also releases slot refresh', () => {
    const f=fixture();assert.equal(f.context.window.__tgrPageRefreshPending(),true);
    f.context.window.localStorage.setItem=()=>{throw Error('quota')};
    f.tick(10000);assert.equal(f.context.window.__tgrPageRefreshPending(),false);
});
test('interleaved tabs cannot both claim the last remaining refresh', () => {
    const shared=new Map([['refresh_count_landing','2']]);
    const a=fixture({},false,false,shared), b=fixture({},false,false,shared);let injected=false;
    const write=a.context.window.localStorage.setItem;
    a.context.window.localStorage.setItem=(key,value)=>{
        if(key==='refresh_count_landing'&&!injected){injected=true;b.tick(10000)} write(key,value);
    };
    a.tick(10000);assert.equal(a.navigations.length+b.navigations.length,1);
    assert.equal(shared.get('refresh_count_landing'),'3');
});
test('a rejected lock disables page refresh without blocking slot refresh', () => {
    const f=fixture();f.context.window.navigator.locks.request=()=>{throw Error('denied')};
    f.tick(10000);assert.equal(f.context.window.__tgrPageRefreshPending(),false);assert.equal(f.navigations.length,0);
});
test('stale asynchronous lock callbacks cannot navigate after pagehide', () => {
    const f=fixture(),callbacks=[];
    f.context.window.navigator.locks={request:(name,opt,fn)=>{callbacks.push(fn);return Promise.resolve();}};
    f.tick(10000);f.fire('pagehide');callbacks.shift()({name:'lock'});
    assert.equal(f.navigations.length,0);assert.equal(f.storage.get('refresh_count_landing'),undefined);
});
test('blank-only lock callbacks recheck filled ads', () => {
    const f=fixture({delayMs:0,blankMs:1000}),callbacks=[],s=slot('unfilled');f.slots=[s];
    f.context.window.navigator.locks={request:(name,opt,fn)=>{callbacks.push(fn);return Promise.resolve();}};
    f.tick(1000);f.tick(5000);s.status='filled';callbacks.shift()({});assert.equal(f.navigations.length,0);
});
function fakeIndexedDB() {
    const tasks=[], queue=[];let running=false,upgraded=false,closed=0;
    function pump(){if(running||!queue.length)return;running=true;const tx=queue.shift();tasks.push(()=>{
        tx.request.onsuccess(); if(tx.oncomplete)tx.oncomplete();running=false;pump();
    });}
    return { api:{open(){const request={};tasks.push(()=>{
        let isClosed=false;
        request.result={createObjectStore(){},close(){isClosed=true;closed++},transaction(){
            if(isClosed)throw Error('connection closed');
            const tx={objectStore(){return {get(){return tx.request={}}}}};queue.push(tx);pump();return tx;
        }};
        if(!upgraded){upgraded=true;request.onupgradeneeded();}request.onsuccess();
    });return request;}},drain(){while(tasks.length)tasks.shift()();},closed:()=>closed };
}
test('IndexedDB fallback serializes interleaved tabs without Web Locks', () => {
    const shared=new Map([['refresh_count_landing','2']]),idb=fakeIndexedDB();
    const a=fixture({},false,false,shared),b=fixture({},false,false,shared);
    for(const f of [a,b]){delete f.context.window.navigator.locks;f.context.window.indexedDB=idb.api;}
    a.tick(10000);b.tick(10000);idb.drain();
    assert.equal(a.navigations.length+b.navigations.length,1);assert.equal(shared.get('refresh_count_landing'),'3');
});
test('late IndexedDB opens are closed after pagehide', () => {
    const f=fixture(),idb=fakeIndexedDB();delete f.context.window.navigator.locks;f.context.window.indexedDB=idb.api;
    f.tick(10000);f.fire('pagehide');idb.drain();assert.equal(f.navigations.length,0);assert.equal(idb.closed(),1);
});
test('without any cross-tab lock mechanism refresh fails closed', () => {
    const f=fixture();delete f.context.window.navigator.locks;
    f.tick(10000);assert.equal(f.navigations.length,0);assert.equal(f.context.window.__tgrPageRefreshPending(),false);
});
console.log(`${checks} page-refresh scenarios passed`);

module.exports = {fixture, slot};
