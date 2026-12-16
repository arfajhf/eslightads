#!/usr/bin/env python3
"""Actual PHP-rendered TigerROI executor in Chrome. No external site/ad traffic."""
from http.server import ThreadingHTTPServer,BaseHTTPRequestHandler
from pathlib import Path
import subprocess,tempfile,threading,re,json,html
root=Path(__file__).resolve().parents[1]
subprocess.run(['php','tools/test-tiger-parity.php','/tmp/tiger-governor-fixtures.json'],cwd=root,check=True,stdout=subprocess.DEVNULL)
fixtures={x['name']:x['js'] for x in json.loads(Path('/tmp/tiger-governor-fixtures.json').read_text())};current=''
class Handler(BaseHTTPRequestHandler):
 def log_message(self,*args):pass
 def do_GET(self):
  if self.path=='/app':body='<html><body><script>setInterval(()=>dispatchEvent(new Event("scroll")),1000);'+current+'</script></body></html>'
  elif self.path=='/runner':body='<html><body><iframe src="/app"></iframe><pre id="result"></pre><script>setInterval(()=>{let w=document.querySelector("iframe").contentWindow;document.getElementById("result").textContent=JSON.stringify({path:w.location.pathname,query:w.location.search});},100);</script></body></html>'
  else:body='<html><body>done</body></html>'
  self.send_response(200);self.send_header('Content-Type','text/html');self.end_headers();self.wfile.write(body.encode())
server=ThreadingHTTPServer(('127.0.0.1',0),Handler);threading.Thread(target=server.serve_forever,daemon=True).start()
try:
 for name,active in [('safe',False),('low',True),('nine-low-impressions',True),('manual-zero',True),('manual-custom',True),('off',False),('cap',False),('test-off',True)]:
  current=fixtures[name].replace('https://local.test/landing?auto_refresh=1','/done?auto_refresh=1')
  with tempfile.TemporaryDirectory(prefix='tiger-native-') as profile:
   r=subprocess.run(['google-chrome','--headless','--no-sandbox','--disable-gpu','--disable-background-networking','--no-first-run','--no-default-browser-check','--user-data-dir='+profile,'--dump-dom','--virtual-time-budget=60000',f'http://127.0.0.1:{server.server_port}/runner'],capture_output=True,text=True,timeout=35)
   m=re.search(r'<pre id="result">(.*?)</pre>',r.stdout);d=json.loads(html.unescape(m.group(1))) if m else {}
   assert d.get('path')==('/done' if active else '/app'),(name,d,r.stderr[-200:])
   if active:assert '_arf=1' in d['query'],d
   print('PASS exact TigerROI in Chrome',name,d,flush=True)
finally:server.shutdown();server.server_close()
