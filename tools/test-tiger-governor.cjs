const fs=require('node:fs'),vm=require('node:vm'),assert=require('node:assert/strict');
const file='/tmp/tiger-governor-fixtures.json';
const fixtures=JSON.parse(fs.readFileSync(file,'utf8'));
function run(js,{ready='complete',hidden=false}={}){
 let now=0,id=0;const timers=new Map(),events={},docEvents={},navigations=[];
 const window={addEventListener(k,fn){(events[k]||=[]).push(fn);},location:{set href(v){navigations.push(v);}}};
 const document={readyState:ready,visibilityState:hidden?'hidden':'visible',addEventListener(k,fn){(docEvents[k]||=[]).push(fn);}};
 class Clock extends Date{static now(){return now;}}
 const ctx=vm.createContext({window,document,Date:Clock,console:{log(){},warn(){}},setTimeout(fn,delay){const n=++id;timers.set(n,{fn,time:now+delay});return n;},clearTimeout(n){timers.delete(n);}});
 vm.runInContext(js,ctx);
 const f={navigations,fire(k){for(const fn of events[k]||[])fn();},visibility(v){document.visibilityState=v;for(const fn of docEvents.visibilitychange||[])fn();},advance(t){let limit=100;while(limit--){const due=[...timers].filter(([,x])=>x.time<=t).sort((a,b)=>a[1].time-b[1].time)[0];if(!due)break;now=due[1].time;timers.delete(due[0]);due[1].fn();}now=t;}};
 return f;
}
let checks=0;
for(const fixture of fixtures){
 const active=['low','nine-low-impressions','high','manual-zero','manual-custom','test-off','emergency-overrides-high'].includes(fixture.name);
 const f=run(fixture.js);f.advance(1000);assert.equal(f.navigations.length,0);f.advance(30000);
 assert.equal(f.navigations.length,active?1:0,fixture.name);
 if(active)assert.ok(f.navigations[0].endsWith('&_arf=1'));
 checks++;
}
const active=fixtures.find(x=>x.name==='high').js;
let f=run(active,{ready:'loading'});f.advance(30000);assert.equal(f.navigations.length,0);f.fire('load');f.fire('scroll');f.advance(45000);assert.equal(f.navigations.length,1);checks++;
f=run(active);f.visibility('hidden');f.advance(20000);assert.equal(f.navigations.length,0);checks++;
console.log(checks+' exact TigerROI executor scenarios passed');
