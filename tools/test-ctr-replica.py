#!/usr/bin/env python3
"""Actual HTTP, auth, file persistence, and plugin-validator integration on localhost only."""
from pathlib import Path
import tempfile, subprocess, socket, time, urllib.request, urllib.parse, urllib.error, http.cookiejar, json, re
root=Path(__file__).resolve().parents[1]
checks=0
def check(name,ok):
    global checks
    assert ok,name
    checks+=1;print('PASS:',name)
password=re.search(r'Password panel build ini:\n   (\S+)',(root/'dist/CTR-REPLICA.txt').read_text()).group(1)
validator=root/'includes/features/class-tigerroi-ctr-refresh.php'
def plugin_policy(data):
    code='define("ABSPATH","/tmp/");require $argv[1];$d=json_decode(stream_get_contents(STDIN),true);echo json_encode(TigerROI_CTR_Refresh::validate($d,"wptest.eslightads.id","lp-test",time()));'
    result=subprocess.run(['php','-r',code,str(validator)],input=json.dumps(data),text=True,capture_output=True,check=True)
    return json.loads(result.stdout)
with tempfile.TemporaryDirectory(prefix='ctr-replica-http-') as temp:
    folder=Path(temp);(folder/'ctr-replica.php').write_bytes((root/'dist/ctr-replica.php').read_bytes())
    with socket.socket() as sock:sock.bind(('127.0.0.1',0));port=sock.getsockname()[1]
    server=subprocess.Popen(['php','-S',f'127.0.0.1:{port}','-t',temp],stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL)
    base=f'http://127.0.0.1:{port}/ctr-replica.php'
    client=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
    def request(path='',data=None):
        req=urllib.request.Request(base+path,data=urllib.parse.urlencode(data).encode() if data is not None else None)
        try:
            with client.open(req,timeout=3) as r:return r.status,r.read().decode(),r.headers
        except urllib.error.HTTPError as r:return r.code,r.read().decode(),r.headers
    def csrf(body):return re.search(r'name="csrf" value="([a-f0-9]+)"',body).group(1)
    query='?subdomain=wptest.eslightads.id&slug=lp-test'
    try:
        for i in range(50):
            try:status,body,headers=request(query);break
            except urllib.error.URLError:time.sleep(.05)
        else:raise AssertionError('PHP server failed to start')
        check('default JSON consumed by real plugin validator',status==200 and plugin_policy(json.loads(body))['status']=='safe')
        check('public endpoint does not start session, and cannot be cached',headers.get('Set-Cookie') is None and 'no-store' in headers.get('Cache-Control',''))
        status,body,_=request('?panel=1');token=csrf(body)
        check('panel requires login',status==200 and 'name="password"' in body and 'id="metrics-form"' not in body)
        data=dict(impressions=1000,clicks=70,warning_percent=6,emergency_percent=8,min_impressions=50,ttl_seconds=60,mode='valid',save=1)
        status,body,_=request('?panel=1',dict(data,csrf=token))
        check('anonymous save rejected',status==403 and not (folder/'ctr-replica-state.php').exists())
        status,body,_=request('?panel=1',dict(login=1,password='wrong',csrf=token))
        check('wrong password rejected',status==401)
        status,body,_=request('?panel=1',dict(login=1,password=password,csrf=token));token=csrf(body)
        check('correct password opens panel',status==200 and 'id="metrics-form"' in body)
        status,body,_=request('?panel=1',dict(data,csrf='bad'))
        check('authenticated save requires CSRF',status==403 and not (folder/'ctr-replica-state.php').exists())
        for clicks,expected,interval in [(70,'warning',0),(80,'emergency',0),(89,'emergency',0),(90,'emergency',25),(100,'emergency',25),(109,'emergency',25),(110,'emergency',15),(40,'safe',0)]:
            status,body,_=request('?panel=1',dict(data,clicks=clicks,csrf=token))
            _,raw,_=request(query);snapshot=json.loads(raw);policy=plugin_policy(snapshot)
            check('panel save updates same endpoint to '+expected,status==200 and snapshot['clicks']==clicks and policy['status']==expected and policy['minSeconds']==interval)
            check('TTL matches panel and permits fast testing',policy['validForSeconds']<=60 and snapshot['next_check_seconds']==60)
        _,body,_=request('?panel=1');check('saved values persist after new panel request','value="40"' in body)
        with urllib.request.urlopen(f'http://127.0.0.1:{port}/ctr-replica-state.php') as r:check('state file cannot disclose JSON over HTTP',r.read()==b'')
        status,_,_=request('?panel=1',dict(data,clicks=1001,csrf=token));_,body,_=request(query)
        check('invalid metrics rejected without overwriting',status==400 and json.loads(body)['clicks']==40)
        request('?panel=1',dict(data,impressions=20,clicks=2,csrf=token));_,body,_=request(query)
        check('low impression count stops real plugin policy',plugin_policy(json.loads(body))['status']=='insufficient')
        request('?panel=1',dict(data,impressions=0,clicks=0,csrf=token));_,body,_=request(query)
        check('zero impressions avoid division error',json.loads(body)['ctr_percent']==0 and plugin_policy(json.loads(body))['status']=='insufficient')
        request('?panel=1',dict(data,warning_percent=10,emergency_percent=20,csrf=token));_,body,_=request(query)
        check('manual thresholds drive classification',plugin_policy(json.loads(body))['status']=='safe')
        request('?panel=1',dict(data,mode='stale',csrf=token));_,body,_=request(query)
        check('stale mode rejected by real plugin',plugin_policy(json.loads(body))['reason']=='stale_data')
        request('?panel=1',dict(data,mode='error',csrf=token));status,body,_=request(query)
        check('error mode returns actual HTTP 503',status==503)
        request('?panel=1',dict(data,csrf=token))
        (folder/'ctr-replica-state.php').write_text('corrupt')
        status,_,_=request(query);check('corrupt data fails closed',status==503)
        status,body,_=request('?panel=1',dict(data,csrf=token));status_api,raw,_=request(query)
        check('panel can restore corrupt data',status==200 and status_api==200 and json.loads(raw)['clicks']==70)
        status,body,_=request('?panel=1',dict(logout=1,csrf=token))
        check('logout locks panel without blocking public JSON',status==200 and 'name="password"' in body and request(query)[0]==200)
        status,_,_=request('?subdomain[]=bad&slug=lp-test');check('array identity rejected',status==400)
        status,_,_=request(query,dict(unexpected='post'));check('API rejects non-GET',status==405)
        check('no database or WordPress bootstrap needed',sorted(p.name for p in folder.iterdir())==['ctr-replica-state.php','ctr-replica.php'])
    finally:server.terminate();server.wait(timeout=5)
print(f'{checks} actual HTTP replica checks passed')
