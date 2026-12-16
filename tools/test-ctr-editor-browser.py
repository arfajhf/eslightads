#!/usr/bin/env python3
"""Actual TigerROI-style form controls: native manual slider and governor options."""
from pathlib import Path
import subprocess,tempfile,re,json,html
root=Path(__file__).resolve().parents[1]
jquery=Path('/tmp/ctr-editor-jquery.js').read_text();ui=Path('/tmp/ctr-editor-jquery-ui.js').read_text()
s=(root/'admin/views/LandingPage/tigerroi-edit-landing.php').read_text();a=s.index('// Inisialisasi Range Sliders');b=s.index('// Logika Tambah/Hapus Input',a);init=s[a:b]
for mode in ['auto_safe_ctr','on_load','off']:
 with tempfile.TemporaryDirectory(prefix='tiger-native-editor-') as directory:
  p=Path(directory)/'index.html';subprocess.run(['php','tools/render-tiger-editor.php',mode,str(p)],cwd=root,check=True,capture_output=True)
  rendered=p.read_text().replace('</head>','<script>'+jquery+'</script><script>'+ui+'</script><script>jQuery(function($){'+init+'});</script></head>')
  action='''<pre id="result"></pre><script>jQuery(function($){setTimeout(function(){$('[name="ntb_waktu_refresh_min"]').val(6).trigger('change');$('[name="ntb_waktu_refresh_max"]').val(11).trigger('change');let t=$('.ntb-range-slider .slider-track').first();document.getElementById('result').textContent=JSON.stringify({mode:$('#auto_refresh').val(),values:t.slider('values'),disabled:t.slider('option','disabled'),high:$('[name="ntb_ctr_threshold_high"]').val(),low:$('[name="ntb_ctr_threshold_low"]').val(),text:document.body.textContent});},100);});</script>'''
  p.write_text(rendered.replace('</body>',action+'</body>'))
  r=subprocess.run(['google-chrome','--headless','--no-sandbox','--disable-gpu','--disable-background-networking','--no-first-run','--no-default-browser-check','--user-data-dir='+directory+'/profile','--dump-dom','--virtual-time-budget=5000',p.as_uri()],capture_output=True,text=True,timeout=30)
  m=re.search(r'<pre id="result">(.*?)</pre>',r.stdout);d=json.loads(html.unescape(m.group(1))) if m else {}
  assert d.get('mode')==mode and d.get('values')==[6,11] and d.get('disabled')==False and d.get('high')=='9' and d.get('low')=='5' and '12.0%' in d.get('text',''),(mode,d,r.stderr[-200:])
  print('PASS native TigerROI controls',mode,'manual slider 6–11; thresholds 9/5; SQL badge 12.0%',flush=True)
