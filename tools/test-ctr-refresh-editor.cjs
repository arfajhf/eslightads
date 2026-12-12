const fs=require('node:fs'),vm=require('node:vm'),assert=require('node:assert/strict');
const source='('+fs.readFileSync(__dirname+'/../assets/js/ctr-refresh-editor.js','utf8')+')(config,window,document)';
const flush=async()=>{for(let i=0;i<10;i++)await Promise.resolve();};
let tests=0;
async function test(name,run){await run();console.log('PASS editor: '+name);tests++;}
function fixture({loading=false,config={url:'mock',checkSeconds:5}}={}){
 const f={now:100000,requests:[],intervals:new Map(),events:{},docEvents:{},fields:{}};
 const element=value=>({value,events:{},addEventListener(name,fn){(this.events[name]||=[]).push(fn);},fire(name){(this.events[name]||[]).forEach(fn=>fn());}});
 f.select=element('on_load');f.cap=element('3');f.min=element('4');f.max=element('9');f.slider={attrs:{},setAttribute(k,v){this.attrs[k]=v;}};
 const root={querySelector:selector=>f.fields[selector]||=( {textContent:''} )};
 const document={readyState:loading?'loading':'complete',hidden:false,
  getElementById:id=>id==='ctr-edit-refresh'?root:id==='auto_refresh'?f.select:id==='ctr-refresh-slider'?f.slider:id==='ctr-refresh-min'?f.min:id==='ctr-refresh-max'?f.max:null,
  querySelector:()=>f.cap,addEventListener:(name,fn)=>(f.docEvents[name]||=[]).push(fn)};
 const window={addEventListener:(name,fn)=>(f.events[name]||=[]).push(fn),
  setInterval:fn=>{const id=f.intervals.size+1;f.intervals.set(id,fn);return id;},clearInterval:id=>f.intervals.delete(id),
  fetch:(url,options)=>new Promise((resolve,reject)=>f.requests.push({url,options,resolve:data=>resolve({ok:true,json:()=>Promise.resolve(data)}),reject}))};
 class Clock extends Date {static now(){return f.now;}}
 f.context=vm.createContext({window,document,config,Date:Clock});vm.runInContext(source,f.context);
 f.tick=now=>{f.now=now;[...f.intervals.values()].forEach(fn=>fn());};
 f.answer=async(data,i=f.requests.length-1)=>{f.requests[i].resolve(data);await flush();};
 f.field=name=>name==='min'?String(f.min.value):name==='max'?String(f.max.value):f.fields['[data-ctr-field="'+name+'"]']?.textContent;
 f.ready=()=>{document.readyState='complete';(f.docEvents.DOMContentLoaded||[]).forEach(fn=>fn());};
 f.fire=(name,event)=>(f.events[name]||[]).forEach(fn=>fn(event));
 return f;
}
function policy(status,ttl=600,ctr=12){const range=status==='emergency'?(Math.floor(ctr)>=11?[15,17]:Math.floor(ctr)>=9?[25,30]:[0,0]):[0,0];return{status,ctrPercent:ctr,reason:'ok',minSeconds:range[0],maxSeconds:range[1],validForSeconds:ttl,pollAfterSeconds:5};}
(async()=>{
await test('initializes after DOM ready so later maximum/manual controls exist',async()=>{const f=fixture({loading:true});assert.equal(f.requests.length,0);f.ready();assert.equal(f.requests.length,1);assert.equal(f.min.readOnly,true);assert.equal(f.slider.attrs['data-ctr-managed'],'1');});
for(const [status,min,max]of[['safe','0','0'],['warning','0','0'],['emergency','15','17'],['insufficient','0','0']])await test(status+' displays actual policy range',async()=>{
 const f=fixture();await f.answer(policy(status));assert.equal(f.field('min'),min);assert.equal(f.field('max'),max);
});
await test('polling updates emergency to safe on same edit page',async()=>{const f=fixture();await f.answer(policy('emergency'));f.tick(105000);await f.answer(policy('safe'));assert.match(f.field('status'),/^Safe/);assert.equal(f.field('max'),'0');});
await test('legacy LP off cannot disable automatic CTR; max zero still applies',async()=>{
 const f=fixture();await f.answer(policy('emergency'));f.select.value='off';f.select.fire('change');assert.equal(f.field('max'),'17');assert.match(f.field('status'),/^Emergency/);
 f.select.value='on_load';f.cap.value='0';f.cap.fire('input');assert.match(f.field('status'),/^Batas refresh 0/);f.cap.value='0.5';f.cap.fire('input');assert.equal(f.field('max'),'0');f.cap.value='3';f.cap.fire('input');assert.equal(f.field('max'),'17');
});
await test('unavailable policy gives reason and clears previous range',async()=>{const f=fixture();await f.answer(policy('emergency'));f.tick(105000);await f.answer({status:'unavailable',reason:'identity_mismatch',minSeconds:0,maxSeconds:0,validForSeconds:0,pollAfterSeconds:5});assert.equal(f.field('max'),'0');assert.match(f.field('note'),/Subdomain atau slug/);});
await test('network failure clears stale policy and retries custom interval',async()=>{const f=fixture();f.requests[0].reject(Error('offline'));await flush();assert.equal(f.field('max'),'0');f.tick(105000);assert.equal(f.requests.length,2);});
await test('expired data stops displaying valid active range',async()=>{const f=fixture();await f.answer(policy('emergency',2));f.tick(102000);assert.equal(f.field('max'),'0');assert.equal(f.requests.length,2);});
await test('late response after timeout cannot restore an old range',async()=>{const f=fixture();f.tick(108000);await f.answer(policy('emergency'));assert.equal(f.field('max'),'0');assert.equal(f.field('status'),'Data tidak tersedia');});
await test('hidden page defers requests and resumes after visibility',async()=>{const f=fixture();await f.answer(policy('safe'));f.context.document.hidden=true;f.tick(105000);assert.equal(f.requests.length,1);f.context.document.hidden=false;f.tick(106000);assert.equal(f.requests.length,2);});
await test('pagehide invalidates late response; bfcache restore fetches again',async()=>{const f=fixture();f.fire('pagehide');await f.answer(policy('emergency'));assert.notEqual(f.field('max'),'17');f.fire('pageshow',{persisted:true});assert.equal(f.requests.length,2);await f.answer(policy('emergency'));assert.equal(f.field('max'),'17');});
await test('missing page config makes no requests and leaves manual UI alone',async()=>{const f=fixture({config:null});assert.equal(f.requests.length,0);assert.equal(f.min.value,'4');assert.equal(f.max.value,'9');assert.equal(f.min.readOnly,undefined);});
await test('malformed ranges and inherited status cannot be displayed as valid',async()=>{for(const data of[{...policy('emergency'),maxSeconds:30},{...policy('safe'),status:'constructor'},{...policy('warning'),validForSeconds:Infinity}]){const f=fixture();await f.answer(data);assert.equal(f.field('max'),'0');}});
await test('same emergency status updates slider when integer CTR crosses 11%',async()=>{
 const f=fixture();await f.answer(policy('emergency',600,9));assert.equal(f.field('min'),'25');assert.equal(f.field('max'),'30');
 f.tick(105000);await f.answer(policy('emergency',600,10));assert.equal(f.field('min'),'25');
 f.tick(110000);await f.answer(policy('emergency',600,11));assert.equal(f.field('min'),'15');assert.equal(f.field('max'),'17');
});
await test('missing CTR fails closed in editor',async()=>{const f=fixture();await f.answer({...policy('emergency'),ctrPercent:undefined});assert.equal(f.field('max'),'0');});
for(const [ctr,min,max]of[[8,'0','0'],[8.99,'0','0'],[9,'25','30'],[10.15,'25','30'],[10.89,'25','30'],[11,'15','17']])await test('slider uses integer CTR '+ctr,async()=>{const f=fixture();await f.answer(policy('emergency',600,ctr));assert.equal(f.field('min'),min);assert.equal(f.field('max'),max);});
console.log(tests+' editor scenarios passed');
})().catch(e=>{console.error(e);process.exitCode=1;});
