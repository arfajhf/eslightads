#!/usr/bin/env python3
"""Actual Chrome/fetch/lifecycle checks, isolated loopback server and profile only."""
from http.server import ThreadingHTTPServer, BaseHTTPRequestHandler
from pathlib import Path
from urllib.parse import urlparse, parse_qs
import threading, subprocess, tempfile, json, re, html
engine = (Path(__file__).resolve().parents[1] / 'assets/js/page-refresh.js').read_text()
# Test-only observation of native lock scheduling under Chrome virtual time.
engine = engine.replace('var due = nextAttempt', 'window.__test = {now:now,nextAttempt:nextAttempt,start:start,lastActivity:lastActivity,claiming:claiming,until:policyUntil}; var due = nextAttempt')
requests, polls = [], {}
class Handler(BaseHTTPRequestHandler):
    def log_message(self, *args): pass
    def do_GET(self):
        parsed = urlparse(self.path)
        case = parse_qs(parsed.query).get('case', ['safe'])[0]
        requests.append(self.path)
        mime, code = 'text/html', 200
        if parsed.path == '/policy':
            polls[case] = polls.get(case, 0) + 1
            state = 'safe' if case == 'transition' and polls[case] == 1 else ('emergency' if case in ['transition', 'low', 'ten', 'up', 'down', 'below', 'fraction', 'eleven', 'activate'] else case)
            ctr = {'low':9, 'ten':10, 'below':8.99, 'fraction':10.89, 'eleven':11}.get(case,12)
            if case=='up':ctr=10.89 if polls[case]==1 else 11
            if case=='down':ctr=11 if polls[case]==1 else 10.89
            if case=='activate':ctr=8.99 if polls[case]==1 else 9
            low, high = ((15,17) if int(ctr)>=11 else (25,30)) if state=='emergency' and int(ctr)>=9 else (0,0)
            ttl = 2 if case == 'transition' and polls[case] == 1 else 600
            poll = 5 if case in ['up', 'down', 'activate'] else ttl
            body = json.dumps(dict(status=state, ctrPercent=ctr, reason='fixture', minSeconds=low, maxSeconds=high, validForSeconds=ttl, pollAfterSeconds=poll))
            mime = 'application/json'
            if case == 'failure': code = 503
        elif parsed.path == '/app':
            config = dict(url='/done?case=' + case, slug=case, max=1, delayMs=5000, blankMs=1000, hideBlank=False, ctr=dict(url='/policy?case=' + case))
            body = '<html><body><div class="display-ads-container"><ins class="adsbygoogle" data-ad-status="unfilled"></ins></div><script>setInterval(()=>window.dispatchEvent(new Event("scroll")),1000);(' + engine + ')(' + json.dumps(config) + ',window,document);</script></body></html>'
        elif parsed.path == '/runner':
            body = '<html><body><iframe src="/app?case=' + case + '"></iframe><pre id="result"></pre><script>const statuses=new Set();setInterval(()=>{let f=document.querySelector("iframe").contentWindow;let s=f.__tgrCTRRefreshStatus;if(s)statuses.add(s.status);document.getElementById("result").textContent=JSON.stringify({count:localStorage.getItem("refresh_count_' + case + '"),statuses:[...statuses],path:f.location.pathname,pending:f.__tgrPageRefreshPending&&f.__tgrPageRefreshPending(),policy:s,now:f.performance.now(),ready:f.document.readyState,hidden:f.document.hidden,trace:f.__test});},100);</script></body></html>'
        else: body = '<html><body>done</body></html>'
        self.send_response(code); self.send_header('Content-Type', mime); self.send_header('Cache-Control', 'no-store'); self.end_headers(); self.wfile.write(body.encode())
server = ThreadingHTTPServer(('127.0.0.1', 0), Handler)
threading.Thread(target=server.serve_forever, daemon=True).start()
try:
    for case in ['safe', 'warning', 'emergency', 'below', 'low', 'ten', 'fraction', 'eleven', 'activate', 'up', 'down', 'transition', 'failure']:
        requests.clear()
        with tempfile.TemporaryDirectory(prefix='eslightads-ctr-browser-') as profile:
            result = subprocess.run(['google-chrome', '--headless', '--no-sandbox', '--disable-gpu', '--disable-background-networking', '--no-first-run', '--no-default-browser-check', '--user-data-dir=' + profile, '--dump-dom', '--virtual-time-budget=90000', f'http://127.0.0.1:{server.server_port}/runner?case={case}'], capture_output=True, text=True, timeout=40)
            marker = re.search(r'<pre id="result">(.*?)</pre>', result.stdout)
            data = json.loads(html.unescape(marker.group(1))) if marker else {}
            navigations = sum(p.startswith('/done?') for p in requests)
            expected = 1 if case in ['emergency', 'low', 'ten', 'fraction', 'eleven', 'activate', 'up', 'down', 'transition'] else 0
            assert result.returncode == 0 and navigations == expected, (case, data, requests, result.stderr[-500:])
            assert data.get('count') == ('1' if expected else None), (case, data)
            assert (polls.get(case, 0) >= 2 if case in ['up', 'down', 'activate'] else polls.get(case) == (2 if case == 'transition' else 1)), (case, polls, requests)
            if case == 'transition': assert 'safe' in data['statuses'] and 'emergency' in data['statuses'], data
            print('PASS actual Chrome:', case, 'navigations:', navigations, 'polls:', polls[case], 'DOM:', data)
finally:
    server.shutdown(); server.server_close()
