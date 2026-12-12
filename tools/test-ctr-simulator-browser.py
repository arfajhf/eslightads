#!/usr/bin/env python3
"""Exercise the standalone offline artifact in actual Chrome, without any HTTP server."""
from pathlib import Path
import tempfile, subprocess, re, html, hashlib
root=Path(__file__).resolve().parents[1]
source=(root/'dist/ctr-refresh-simulator.html').read_text()
assert hashlib.sha256((root/'assets/js/page-refresh.js').read_bytes()).hexdigest() in source
assert "connect-src 'none'" in source
cases=[('safe',None,0),('warning',None,0),('emergency',None,2),('emergency_low',None,2),('emergency_below',None,0),('insufficient',None,0),('stale',None,0),('mismatch',None,0),('failure',None,0),('safe','emergency',2),('emergency','safe',0)]
for initial,next_status,expected in cases:
    with tempfile.TemporaryDirectory(prefix='ctr-offline-browser-') as tmp:
        path=Path(tmp)/'simulator.html'
        automation=''
        if next_status:
            automation='<script>window.addEventListener("load",()=>setTimeout(()=>{document.getElementById("scenario").value="'+next_status+'";document.getElementById("advance").click();},100));</script>'
        path.write_text(source.replace('</body>',automation+'</body>'))
        result=subprocess.run(['google-chrome','--headless','--no-sandbox','--disable-gpu','--disable-background-networking','--no-first-run','--no-default-browser-check','--user-data-dir='+str(Path(tmp)/'profile'),'--dump-dom','--virtual-time-budget=4000',path.as_uri()+'?scenario='+initial],capture_output=True,text=True,timeout=25)
        match=re.search(r'id="count">(.*?)</strong>',result.stdout)
        error=re.search(r'id="error"[^>]*>(.*?)</p>',result.stdout)
        count=html.unescape(match.group(1)) if match else ''
        assert result.returncode==0 and count==str(expected)+' / 2' and error and not error.group(1),(initial,next_status,count,error.group(1) if error else 'no DOM',result.stderr[-600:])
        print('PASS offline Chrome:',initial,('-> '+next_status if next_status else ''),'count:',count)
print('PASS: embedded production source hash and offline CSP verified')
