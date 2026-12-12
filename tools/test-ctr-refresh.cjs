const assert = require('node:assert/strict');
const {fixture, slot} = require('./test-page-refresh.cjs');
let checks = 0;
async function test(name, fn) { await fn(); checks++; console.log('PASS CTR: ' + name); }
const flush = async () => { for (let i = 0; i < 10; i++) await Promise.resolve(); };
function policy(status, ttl = 600, poll = ttl, ctr = 12) {
    const range = status === 'emergency' ? (Math.floor(ctr) >= 11 ? [15, 17] : Math.floor(ctr) >= 9 ? [25, 30] : [0, 0]) : [0, 0];
    return {status, ctrPercent: ctr, reason: 'fixture', minSeconds: range[0], maxSeconds: range[1], validForSeconds: ttl, pollAfterSeconds: poll};
}
function managed(config = {}, environment = {}, loading = false) {
    const calls = [];
    const fetch = (url, options) => new Promise((resolve, reject) => calls.push({url, options, resolve: data => resolve({ok: true, json: () => Promise.resolve(data)}), reject}));
    const f = fixture({ctr: {url: 'https://local.test/wp-json/tigerroi/v1/ctr-refresh?slug=landing&token=test'}, ...config}, false, loading, new Map(), {fetch, ...environment});
    f.calls = calls;
    f.answer = async (data, i = calls.length - 1) => { calls[i].resolve(data); await flush(); };
    return f;
}
(async () => {
await test('pending policy blocks manual timer AND blank refresh without suppressing slots', async () => {
    const f = managed({blankMs: 1000}); f.slots = [slot('unfilled')];
    f.tick(5000); assert.equal(f.navigations.length, 0); assert.equal(f.context.window.__tgrPageRefreshPending(), false);
    assert.equal(f.calls.length, 1); assert.equal(f.calls[0].options.cache, 'no-store');
});
await test('safe means zero and remains able to fetch next status', async () => {
    const f = managed({delayMs: 1000, blankMs: 1000}); f.slots = [slot('unfilled')]; await f.answer(policy('safe'));
    f.tick(5000); f.tick(30000); assert.equal(f.navigations.length, 0);
    assert.equal(f.context.window.__tgrCTRRefreshStatus.seconds, 0);
    f.tick(600000); assert.equal(f.calls.length, 2);
});
await test('safe and warning both disable refresh, even with a high CTR', async () => {
    const f = managed(); await f.answer(policy('safe', 600, 5));
    f.tick(5000); await f.answer(policy('warning', 600, 600, 20));
    f.fire('scroll'); f.tick(35000); assert.equal(f.navigations.length, 0);
    assert.equal(f.context.window.__tgrCTRRefreshStatus.seconds, 0);
});
await test('emergency uses final interval 15–17 seconds', async () => {
    const f = managed(); await f.answer(policy('emergency'));
    const seconds = f.context.window.__tgrCTRRefreshStatus.seconds; assert.ok(seconds >= 15 && seconds <= 17);
    f.tick(seconds * 1000 - 1); assert.equal(f.navigations.length, 0);
    f.tick(seconds * 1000); assert.equal(f.navigations.length, 1);
});
await test('emergency to warning cancels scheduled navigation and blank trigger', async () => {
    const f = managed({blankMs: 1000}); f.slots = [slot('unfilled')]; await f.answer(policy('emergency', 600, 10));
    f.tick(10000); assert.equal(f.navigations.length, 0); await f.answer(policy('warning'));
    f.fire('scroll'); f.tick(30000); assert.equal(f.navigations.length, 0); assert.equal(f.context.window.__tgrPageRefreshPending(), false);
});
await test('warning to emergency restarts a full interval from status change', async () => {
    const f = managed(); await f.answer(policy('warning', 600, 10));
    f.tick(10000); await f.answer(policy('emergency'));
    const seconds = f.context.window.__tgrCTRRefreshStatus.seconds;
    f.tick(10000 + seconds * 1000 - 1); assert.equal(f.navigations.length, 0);
    f.tick(10000 + seconds * 1000); assert.equal(f.navigations.length, 1);
});
await test('same status update does not continuously restart countdown', async () => {
    const f = managed(); await f.answer(policy('emergency', 600, 10));
    const seconds = f.context.window.__tgrCTRRefreshStatus.seconds;
    f.tick(10000); await f.answer(policy('emergency', 600, 10));
    f.fire('scroll'); f.tick(seconds * 1000); assert.equal(f.navigations.length, 1);
});
await test('expiry blocks navigation and gate even before next timer tick', async () => {
    const f = managed(); await f.answer(policy('emergency', 5));
    f.now = 5000; assert.equal(f.context.window.__tgrPageRefreshPending(), false);
    f.tick(17000); assert.equal(f.navigations.length, 0); assert.equal(f.calls.length, 2);
});
await test('network failure stops instead of falling back to manual refresh', async () => {
    const f = managed(); f.calls[0].reject(new Error('network')); await flush();
    f.tick(10000); assert.equal(f.navigations.length, 0); assert.equal(f.calls.length, 1);
    f.tick(600000); assert.equal(f.calls.length, 2);
});
await test('missing fetch support fails closed', async () => {
    const f = managed({}, {fetch: undefined}); f.tick(10000);
    assert.equal(f.navigations.length, 0); assert.equal(f.context.window.__tgrCTRRefreshStatus.reason, 'fetch_unavailable');
});
await test('timed out requests are ignored even if they complete late', async () => {
    const f = managed(); f.tick(8000); await f.answer(policy('emergency'), 0);
    f.tick(25000); assert.equal(f.navigations.length, 0); assert.equal(f.context.window.__tgrPageRefreshPending(), false);
    f.tick(608000); assert.equal(f.calls.length, 2);
});
await test('transport duration does not extend source expiry', async () => {
    const f = managed(); f.now = 4000; await f.answer(policy('emergency', 5));
    f.tick(5000); assert.equal(f.context.window.__tgrPageRefreshPending(), false); f.tick(21000); assert.equal(f.navigations.length, 0);
});
await test('invalid policy, inherited status name, and insufficient data cannot navigate', async () => {
    for (const p of [policy('insufficient'), policy('unavailable', 0, 60), {...policy('emergency'), maxSeconds: 1}, {...policy('safe'), status: 'constructor'}, {...policy('emergency'), validForSeconds: Infinity}, {...policy('emergency'), pollAfterSeconds: '600'}]) {
        const f = managed({blankMs: 1000}); f.slots = [slot('unfilled')]; await f.answer(p); f.tick(17000); assert.equal(f.navigations.length, 0);
    }
});
await test('pagehide cancels request and bfcache restore refetches', async () => {
    const f = managed(); f.fire('pagehide'); await f.answer(policy('emergency'), 0);
    f.tick(20000); assert.equal(f.navigations.length, 0);
    f.fire('pageshow', {persisted: true}); assert.equal(f.calls.length, 2);
    await f.answer(policy('emergency')); const seconds = f.context.window.__tgrCTRRefreshStatus.seconds;
    f.tick(20000 + seconds * 1000); assert.equal(f.navigations.length, 1);
});
await test('response before window load waits for load before starting delay', async () => {
    const f = managed({}, {}, true); f.ready(); await f.answer(policy('emergency'));
    f.tick(20000); assert.equal(f.navigations.length, 0); f.fire('load');
    const seconds = f.context.window.__tgrCTRRefreshStatus.seconds;
    f.fire('scroll'); f.tick(20000 + seconds * 1000); assert.equal(f.navigations.length, 1);
});
await test('cap is retained in managed mode and is never reset by policy updates', async () => {
    const f = managed({count: 3}); await f.answer(policy('emergency')); f.tick(17000);
    assert.equal(f.navigations.length, 0); assert.equal(f.storage.get('refresh_count_landing'), '3'); assert.equal(f.context.window.__tgrPageRefreshPending(), false);
});
await test('hidden tabs expire decisions but do not poll until visible', async () => {
    const f = managed(); await f.answer(policy('emergency', 5)); f.visibility(true); f.tick(5000);
    assert.equal(f.calls.length, 1); assert.equal(f.context.window.__tgrPageRefreshPending(), false);
    f.visibility(false); f.tick(6000); assert.equal(f.calls.length, 2); assert.equal(f.navigations.length, 0);
});
await test('status change invalidates an outstanding asynchronous navigation lock', async () => {
    const pending = [];
    const f = managed({}, {navigator: {locks: {request: (name, options, callback) => { pending.push(callback); return Promise.resolve(); }}}});
    await f.answer(policy('emergency', 600, 20)); f.tick(17000); assert.equal(pending.length, 1);
    f.tick(20000); await f.answer(policy('safe')); pending[0]({});
    assert.equal(f.navigations.length, 0); assert.equal(f.storage.has('refresh_count_landing'), false);
});
await test('device sleep expires policy even when monotonic clock barely advances', async () => {
    const f = managed(); await f.answer(policy('emergency')); f.wallNow = 601000;
    assert.equal(f.context.window.__tgrPageRefreshPending(), false);
    f.tick(1000); assert.equal(f.calls.length, 2); assert.equal(f.navigations.length, 0);
});
await test('response delivered after sleeping is rejected', async () => {
    const f = managed(); f.wallNow = 20000; await f.answer(policy('emergency'));
    assert.equal(f.context.window.__tgrPageRefreshPending(), false); f.tick(17000); assert.equal(f.navigations.length, 0);
});
await test('five-second same-status polling cannot starve the 25–30s emergency timer', async () => {
    const f = managed(); await f.answer(policy('emergency', 600, 5, 9));
    for (let time = 5000; time <= 25000; time += 5000) {
        f.fire('scroll'); f.tick(time); await f.answer(policy('emergency', 600, 5, 9));
    }
    f.fire('scroll'); f.tick(30000); assert.equal(f.navigations.length, 1);
});
await test('fixed 600-second retry applies when REST connection fails', async () => {
    const f = managed({ctr: {url: 'mock', checkSeconds: 600}});
    f.calls[0].reject(new Error('network')); await flush();
    f.tick(599999); assert.equal(f.calls.length, 1); f.tick(600000); assert.equal(f.calls.length, 2);
});
for (const ctr of [9, 9.99, 10, 10.15, 10.89, 10.9999]) await test('emergency CTR '+ctr+' uses 25–30 seconds', async () => {
    const f = managed(); await f.answer(policy('emergency',600,600,ctr));
    const seconds=f.context.window.__tgrCTRRefreshStatus.seconds; assert.ok(seconds>=25&&seconds<=30);
    f.tick(seconds*1000-1);assert.equal(f.navigations.length,0);f.fire('scroll');f.tick(seconds*1000);assert.equal(f.navigations.length,1);
});
for (const [before,after] of [[8.99,9],[9,8.99],[10.89,11],[11,10.89]]) await test('same emergency status crosses integer band: '+before+' -> '+after,async()=>{
    const f=managed();await f.answer(policy('emergency',600,10,before));f.tick(10000);await f.answer(policy('emergency',600,600,after));
    const seconds=f.context.window.__tgrCTRRefreshStatus.seconds;assert.ok(after>=11?seconds>=15&&seconds<=17:after>=9?seconds>=25&&seconds<=30:seconds===0);
    if(seconds===0){f.fire('scroll');f.tick(40000);assert.equal(f.navigations.length,0);return;}
    f.tick(10000+seconds*1000-1);assert.equal(f.navigations.length,0);f.fire('scroll');f.tick(10000+seconds*1000);assert.equal(f.navigations.length,1);
});
await test('emergency 9 -> 10 stays in same band without resetting timer',async()=>{
    const f=managed();await f.answer(policy('emergency',600,10,9));const seconds=f.context.window.__tgrCTRRefreshStatus.seconds;
    f.tick(10000);await f.answer(policy('emergency',600,600,10));f.fire('scroll');f.tick(seconds*1000);assert.equal(f.navigations.length,1);
});
await test('missing or malformed ctrPercent fails closed',async()=>{
    for(const ctr of [undefined,'12',NaN,-1,101]){const f=managed();await f.answer({...policy('emergency'),ctrPercent:ctr});f.tick(30000);assert.equal(f.navigations.length,0);}
});
for (const ctr of [8,8.99,8.9999]) await test('emergency below 9% remains off: '+ctr,async()=>{
 const f=managed({blankMs:1000});f.slots=[slot('unfilled')];await f.answer(policy('emergency',600,600,ctr));f.fire('scroll');f.tick(30000);
 assert.equal(f.navigations.length,0);assert.equal(f.context.window.__tgrCTRRefreshStatus.seconds,0);
});
await test('10.15 -> 10.89 keeps same band without resetting countdown',async()=>{
 const f=managed();await f.answer(policy('emergency',600,10,10.15));const seconds=f.context.window.__tgrCTRRefreshStatus.seconds;
 f.tick(10000);await f.answer(policy('emergency',600,600,10.89));f.fire('scroll');f.tick(seconds*1000);assert.equal(f.navigations.length,1);
});
console.log(`${checks} CTR browser-controller scenarios passed`);
})().catch(error => { console.error(error); process.exitCode = 1; });
