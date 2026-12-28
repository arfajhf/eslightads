#!/usr/bin/env python3
"""Package local runtime changes without staging, committing, or pushing them."""
from pathlib import Path
import subprocess, zipfile, hashlib, tempfile, re, argparse
root=Path(__file__).resolve().parents[1]
parser=argparse.ArgumentParser()
parser.add_argument('--label',default='ctr',choices=['ctr','updater','cmp-removal'])
args=parser.parse_args()
source=(root/'tigerroi.php').read_text()
header=re.search(r'^\s*\* Version:\s*(\S+)',source,re.M)
constant=re.search(r"define\('TIGERROI_VERSION',\s*'([^']+)'\)",source)
assert header and constant and header[1]==constant[1], 'Plugin versions must match'
version=header[1]
tracked=subprocess.check_output(['git','ls-files','-z'],cwd=root).decode().split('\0')
deleted=set(subprocess.check_output(['git','ls-files','--deleted','-z'],cwd=root).decode().split('\0'))
files={n for n in tracked if n and n not in deleted and not n.startswith(('.', 'tools/', 'dist/', 'node_modules/', 'vendor/')) and (not n.endswith('.zip') or n.startswith('assets/install/'))}
files.update(['includes/features/class-tigerroi-ctr-refresh.php','admin/views/LandingPage/ctr-refresh-status.php','assets/js/ctr-refresh-editor.js'])
files.update(str(p.relative_to(root)) for p in (root/'vendor').rglob('*') if p.is_file() and '.git' not in p.parts)
required=['vendor/autoload.php','assets/install/jannah.zip','assets/js/page-refresh.js','includes/features/class-tigerroi-ctr-refresh.php','admin/views/LandingPage/ctr-refresh-status.php','assets/js/ctr-refresh-editor.js']
assert all(n in files for n in required)
dest=root/f'dist/eslightads-{version}-testing-{args.label}.zip'
with tempfile.TemporaryDirectory(prefix='eslightads-package-') as tmp:
    built=Path(tmp)/dest.name
    with zipfile.ZipFile(built,'w',zipfile.ZIP_DEFLATED) as z:
        for name in sorted(files):
            p=root/name
            if p.is_symlink() or not p.is_file():raise RuntimeError('Unsafe/missing runtime file: '+name)
            z.write(p,'tigerroi/'+name)
    with zipfile.ZipFile(built) as z:
        assert z.testzip() is None
        assert len(z.namelist())==len(files)
        for name in files:assert z.read('tigerroi/'+name)==(root/name).read_bytes(),name
        assert b'ntb_ctr_threshold_high' in z.read('tigerroi/admin/views/LandingPage/tigerroi-edit-landing.php')
        assert b'TGR_REFRESH_MARK' in z.read('tigerroi/templates/includes/footer-script.php')
        assert 'tigerroi/admin/views/Settings/ctr_refresh.php' not in z.namelist()
        assert b'https://devdash.eslightads.id/api/public/ctr-today' in z.read('tigerroi/includes/features/class-tigerroi-ctr-refresh.php')
        assert b'CHECK_SECONDS = 300' in z.read('tigerroi/includes/features/class-tigerroi-ctr-refresh.php')
        assert b'wp_unschedule_hook' in z.read('tigerroi/includes/class-tigerroi-deactivator.php')
        assert b'ctr_snapshots' in z.read('tigerroi/includes/core/class-tigerroi-schema.php')
        assert not any('replica' in n or 'SIMULATOR' in n for n in z.namelist())
    dest.write_bytes(built.read_bytes())
Path(str(dest)+'.sha256').write_text(hashlib.sha256(dest.read_bytes()).hexdigest()+'  '+dest.name+'\n')
print('Verified',len(files),'runtime files; ZIP:',dest)
