const fs=require('node:fs'),vm=require('node:vm'),assert=require('node:assert/strict');
const source='('+fs.readFileSync(__dirname+'/../assets/js/ctr-refresh-editor.js','utf8')+')(config,window,document)';
let checks=0;
function fixture(ctr=12,impressions=1000,mode='auto_safe_ctr',saved=[4,9]){
 const el=value=>({value,events:{},addEventListener(k,fn){this.events[k]=fn;},fire(k){this.events[k]?.();}});
 const f={select:el(mode),cap:el('3'),min:el(4),max:el(9),savedMin:el(saved[0]),savedMax:el(saved[1]),fields:{},slider:{setAttribute(k,v){this[k]=v;}}};
 const root={querySelector:s=>f.fields[s]||=( {textContent:''} )};
 const document={readyState:'complete',getElementById:id=>({'ctr-edit-refresh':root,'auto_refresh':f.select,'ctr-refresh-slider':f.slider,'ctr-refresh-min':f.min,'ctr-refresh-max':f.max}[id]),querySelector:s=>s.includes('ntb_max_refresh')?f.cap:s.includes('_min')?f.savedMin:f.savedMax};
 const config={snapshot:{ctr_percent:ctr,is_emergency:ctr>=8.5&&impressions>=50}};
 vm.runInNewContext(source,{config,window:{},document});
 return f;
}
function check(name,fn){fn();checks++;console.log('PASS governor editor: '+name);}
for(const [ctr,imp,active]of[[8,1000,false],[8.49,1000,false],[8.5,50,true],[8.99,49,false],[9,49,true],[10,1000,true],[11,1000,true]])check('boundary '+ctr+' / '+imp,()=>{const f=fixture(ctr,imp);assert.equal(f.min.value,active?10:0);assert.equal(f.max.value,active?14:0);assert.equal(f.min.readOnly,true);});
check('manual follows saved range and unlocks slider',()=>{const f=fixture(8,1000,'on_load',[25,30]);assert.equal(f.min.value,25);assert.equal(f.max.value,30);assert.equal(f.slider['data-ctr-managed'],'0');assert.equal(f.min.readOnly,false);});
check('mode switches preserve manual backup',()=>{const f=fixture();f.select.value='on_load';f.select.fire('change');assert.equal(f.min.value,4);f.savedMin.value=16;f.savedMax.value=20;f.select.value='off';f.select.fire('change');assert.equal(f.min.value,0);f.select.value='auto_safe_ctr';f.select.fire('change');assert.equal(f.min.value,10);f.select.value='on_load';f.select.fire('change');assert.equal(f.min.value,16);assert.equal(f.max.value,20);});
check('manual 0 explains runtime fallback',()=>{const f=fixture(8,1000,'on_load',[0,0]);assert.match(f.fields['[data-ctr-field="note"]'].textContent,/16–20/);assert.equal(f.min.value,0);});
check('cap zero is explained',()=>{const f=fixture();f.cap.value=0;f.cap.fire('change');assert.match(f.fields['[data-ctr-field="note"]'].textContent,/Batas refresh 0/);});
console.log(checks+' governor editor scenarios passed');
