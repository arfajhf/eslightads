// Run after: php tools/test-page-refresh.php /tmp/eslightads-refresh-render
const fs = require('node:fs');
const vm = require('node:vm');
const assert = require('node:assert/strict');
const path = require('node:path');
const html = fs.readFileSync(path.join(process.argv[2] || '/tmp/eslightads-refresh-render', 'on_load.html'), 'utf8');
const marker = html.indexOf('// Defence in depth against a template');
const start = html.lastIndexOf('(function () {', marker);
const end = html.indexOf('    })();', html.indexOf('setInterval(tick, TICK_MS);', marker)) + '    })();'.length;
assert.ok(start >= 0 && end > start, 'rendered slot engine found');
const source = html.slice(start, end);
let now = 100, pending = true, refreshed = 0, ticks = [], listeners = {};
const box = {nodeType: 1, style: {opacity: ''}, parentNode: null, contains: el => el === slotElement};
const slotElement = {
    nodeType: 1, style: {opacity: ''}, parentNode: box, contains: () => false,
    getBoundingClientRect: () => ({top: 0, bottom: 100, left: 0, right: 300, width: 300, height: 100}),
};
const slot = {getSlotElementId: () => 'test-slot'};
const pubads = {getSlots: () => [slot], addEventListener: (name, fn) => {listeners[name] = fn;}, refresh: () => {refreshed++;}};
const window = {
    __tgrPageRefreshPending: () => pending,
    performance: {now: () => now}, innerHeight: 600, innerWidth: 800,
    googletag: {cmd: {push: fn => fn()}, pubads: () => pubads},
    addEventListener() {}, getComputedStyle: () => ({display: 'block', visibility: 'visible'}),
};
const document = {hidden: false, activeElement: null, addEventListener() {}, dispatchEvent() {},
    getElementById: () => slotElement, querySelectorAll: () => [box]};
const context = vm.createContext({window, document, performance: window.performance,
    getComputedStyle: window.getComputedStyle, setInterval: fn => ticks.push(fn)});
vm.runInContext(source, context);
assert.equal(ticks.length, 1, 'slot engine initializes while page refresh is pending');
assert.equal(typeof listeners.slotRenderEnded, 'function', 'GPT listeners stay attached');
listeners.slotRenderEnded({slot}); listeners.impressionViewable({slot});
now = 50100; ticks[0]();
assert.equal(refreshed, 0, 'pending page refresh suppresses eligible slot');
pending = false; ticks[0]();
assert.equal(refreshed, 1, 'exhausted quota or storage failure releases the existing slot engine');
pending = true; now = 100100;
listeners.slotRenderEnded({slot}); listeners.impressionViewable({slot}); now = 150100; ticks[0]();
assert.equal(refreshed, 1, 'restored page quota suppresses slots again');
document.hidden = true; pending = false; ticks[0]();
assert.equal(refreshed, 1, 'visibility guard still applies after transition');
console.log('PASS: rendered slot engine initializes, tracks GPT, and dynamically follows page-refresh quota/storage');
