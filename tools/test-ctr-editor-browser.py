#!/usr/bin/env python3
"""Actual rendered edit controls in Chrome, API mocked offline, no live site access."""
from pathlib import Path
import subprocess,tempfile,re,json,html,sys
fixture=Path('/tmp/ctr-editor-preview.html')
assert fixture.is_file(),'First run php tools/test-ctr-refresh.php /tmp/ctr-settings-render.html /tmp/ctr-editor-preview.html'
jquery=Path('/tmp/ctr-editor-jquery.js').read_text()
ui=Path('/tmp/ctr-editor-jquery-ui.js').read_text()
assert '</script' not in jquery.lower() and '</script' not in ui.lower()
edit=(Path(__file__).resolve().parents[1]/'admin/views/LandingPage/tigerroi-edit-landing.php').read_text()
a=edit.index('// Inisialisasi Range Sliders'); b=edit.index('// Logika Tambah/Hapus Input',a)
init=edit[a:b]
css_start=edit.index('.ntb-range-slider {');css_end=edit.index('.ntb-form-row .ntb-form-group',css_start)
slider_css=edit[css_start:css_end]+'.ui-slider{position:relative}.ui-slider-handle{position:absolute;z-index:2;display:block;margin-left:-7px}.ui-slider-range{position:absolute;z-index:1;height:100%;top:0}'
original=fixture.read_text()
libraries='<script>'+jquery+'</script><script>'+ui+'</script><script>jQuery(function($){'+init+'});</script>'
original=original.replace('<script>\nlet calls=0;','<style>'+slider_css+'</style>'+libraries+'<script>\nlet calls=0;')
original=original.replace('manualMax:document.querySelector(\'[name="ntb_waktu_refresh_max"]\').value,calls', 'manualMax:document.querySelector(\'[name="ntb_waktu_refresh_max"]\').value,sliderValues:jQuery(\'#ctr-refresh-slider .slider-track\').slider(\'values\'),sliderDisabled:jQuery(\'#ctr-refresh-slider .slider-track\').slider(\'option\',\'disabled\'),readOnly:document.getElementById(\'ctr-refresh-min\').readOnly,calls')
for case,expected in [('emergency',('Emergency','15','17')),('below',('Emergency','0','0')),('fraction',('Emergency','25','30')),('eleven',('Emergency','15','17')),('low',('Emergency','25','30')),('ten',('Emergency','25','30')),('up',('Emergency','15','17')),('down',('Emergency','25','30')),('warning',('Warning','0','0')),('transition',('Safe','0','0')),('off',('Emergency','15','17')),('failure',('Data tidak tersedia','0','0')),('manual',('Menunggu API…','6','11')),('preset',('Emergency','15','17'))]:
    if '--preview' in sys.argv and case!='low':continue
    with tempfile.TemporaryDirectory(prefix='ctr-editor-chrome-') as profile:
        rendered=original
        if case=='manual':
            rendered=re.sub(r'(\}\s*\)\()(\{[^\n]+\})(, window, document\);)',r'\1null\3',rendered)
            automation="jQuery('#ctr-refresh-min').val(6).trigger('change');jQuery('#ctr-refresh-max').val(11).trigger('change');"
        elif case=='preset':
            automation="jQuery('input[name=ntb_waktu_refresh_min]').val(16).trigger('change');jQuery('input[name=ntb_waktu_refresh_max]').val(20).trigger('change');"
        else: automation=''
        if automation:rendered=rendered.replace('</body>','<script>window.addEventListener("load",()=>setTimeout(()=>{'+automation+'},200));</script></body>')
        path=Path(profile)/'editor.html';path.write_text(rendered)
        args=['google-chrome','--headless','--no-sandbox','--disable-gpu','--disable-background-networking','--no-first-run','--no-default-browser-check','--user-data-dir='+str(Path(profile)/'profile'),'--window-size=1100,1000','--dump-dom','--virtual-time-budget=8000']
        if case=='low':args+=['--screenshot=/tmp/ctr-editor-preview.png']
        result=subprocess.run(args+[path.as_uri()+'?case='+case],capture_output=True,text=True,timeout=30)
        match=re.search(r'<pre id="result">(.*?)</pre>',result.stdout)
        data=json.loads(html.unescape(match.group(1))) if match else {}
        assert result.returncode==0 and (data.get('status','').split(' · ')[0],data.get('min'),data.get('max'))==expected,(case,data,result.stderr[-400:])
        saved=('6','11') if case=='manual' else ('16','20') if case=='preset' else ('4','9')
        assert (data['manualMin'],data['manualMax'])==saved,(case,data)
        assert data['sliderValues']==[int(expected[1]),int(expected[2])],(case,data)
        assert data['sliderDisabled']==(case!='manual') and data['readOnly']==(case!='manual'),(case,data)
        print('PASS real jQuery slider:',case,data)
