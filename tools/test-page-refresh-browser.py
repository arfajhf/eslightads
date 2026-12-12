#!/usr/bin/env python3
"""Headless Chrome integration check on a temporary localhost origin/profile.
Requires permission to bind a loopback socket; makes no external HTTP requests.
Run: python3 tools/test-page-refresh-browser.py
"""
from http.server import ThreadingHTTPServer, BaseHTTPRequestHandler
from pathlib import Path
import threading, subprocess, tempfile, json, re, html
engine=(Path(__file__).resolve().parents[1] / 'assets/js/page-refresh.js').read_text()
requests=[]
class Handler(BaseHTTPRequestHandler):
 def log_message(self,*args): pass
 def do_GET(self):
  requests.append(self.path)
  if self.path.startswith('/child'):
   fallback="Object.defineProperty(navigator,'locks',{value:undefined});" if 'idb=1' in self.path else ''
   target='/child?auto_refresh=1'+('&idb=1' if fallback else '')
   content='<html><body>child<script>setInterval(()=>window.dispatchEvent(new Event("scroll")),1000);'+fallback+'('+engine+')('+json.dumps({'url':target,'slug':'browser-test','max':3,'delayMs':5000,'blankMs':0,'hideBlank':False})+',window,document);</script></body></html>'
  elif self.path.startswith('/favicon'):
   content=''
  else:
   suffix='?idb=1' if 'idb=1' in self.path else ''
   content='<html><body><script>localStorage.setItem("refresh_count_browser-test","2");</script><iframe src="/child'+suffix+'"></iframe><iframe src="/child'+suffix+'"></iframe><pre id="result"></pre><script>setInterval(()=>document.getElementById("result").textContent=JSON.stringify({count:localStorage.getItem("refresh_count_browser-test"),locks:!!navigator.locks,childLocks:[...document.querySelectorAll("iframe")].map(f=>!!f.contentWindow.navigator.locks)}),100);</script></body></html>'
  self.send_response(200);self.send_header('Content-Type','text/html');self.end_headers();self.wfile.write(content.encode())
server=ThreadingHTTPServer(('127.0.0.1',0),Handler)
threading.Thread(target=server.serve_forever,daemon=True).start()
try:
 for fallback in [False,True]:
  requests.clear()
  with tempfile.TemporaryDirectory(prefix='eslightads-browser-') as profile:
   args=['google-chrome','--headless','--no-sandbox','--disable-gpu','--disable-background-networking','--no-first-run','--no-default-browser-check','--user-data-dir='+profile,'--dump-dom','--virtual-time-budget=60000',f'http://127.0.0.1:{server.server_port}/'+('?idb=1' if fallback else '')]
   result=subprocess.run(args,capture_output=True,text=True,timeout=35)
   navs=sum('auto_refresh=1' in p for p in requests)
   marker=re.search(r'<pre id="result">(.*?)</pre>',result.stdout)
   data=json.loads(html.unescape(marker.group(1))) if marker else {}
   print(('IndexedDB' if fallback else 'Web Locks'), 'actual reload requests:',navs,'DOM:',data,'exit:',result.returncode)
   if data.get('count')!='3' or data.get('childLocks')!=[not fallback,not fallback] or navs!=1 or result.returncode:
    print(result.stderr[-1500:]);raise SystemExit('Browser concurrency check failed')
finally: server.shutdown();server.server_close()
