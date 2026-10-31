#!/usr/bin/env python3
"""Build a separate distribution from tracked files plus installed Composer vendor."""
import hashlib, pathlib, subprocess, tempfile, zipfile
ROOT = pathlib.Path(__file__).resolve().parents[2]
TARGET = 'includes/features/class-tigerroi-license.php'
def run(*args):
    return subprocess.check_output(args, cwd=ROOT)
run('php', 'tools/license-build/test-transform.php')
source = ROOT / TARGET
before = hashlib.sha256(source.read_bytes()).hexdigest()
if not (ROOT / 'vendor/autoload.php').is_file():
    raise SystemExit('Install locked production Composer dependencies first.')
files = [p for p in run('git', 'ls-files', '-z').decode().split('\0') if p]
files = [p for p in files if not p.startswith(('.', 'tools/', 'dist/', 'node_modules/', 'vendor/')) and not p.endswith('.zip')]
files += [str(p.relative_to(ROOT)) for p in (ROOT / 'vendor').rglob('*') if p.is_file() and not p.is_symlink() and '.git' not in p.parts]
with tempfile.TemporaryDirectory(prefix='tigerroi-build-') as tmp:
    output = pathlib.Path(tmp) / 'license.php'
    run('php', 'tools/license-build/obfuscate.php', str(source), str(output))
    run('php', '-l', str(output))
    # Execute source and output in isolated PHP processes against mocked WordPress.
    for scenario in ['activate', 'empty', 'network', 'reject', 'cached', 'missing', 'forced', 'deactivate', 'deactivate-missing', 'deactivate-network', 'deactivate-reject', 'invalid', 'validate-network']:
        original = run('php', 'tools/license-build/check.php', str(source), scenario)
        transformed = run('php', 'tools/license-build/check.php', str(output), scenario)
        if original != transformed:
            raise SystemExit('Behavior differs: ' + scenario)
    dest = ROOT / 'dist/tigerroi-license-obfuscated.zip'
    dest.parent.mkdir(exist_ok=True)
    with zipfile.ZipFile(dest, 'w', zipfile.ZIP_DEFLATED) as archive:
        for name in sorted(set(files)):
            path = ROOT / name
            if path.is_symlink() or not path.is_file():
                raise SystemExit('Missing or unsafe package file: ' + name)
            archive.writestr('tigerroi/' + name, output.read_bytes() if name == TARGET else path.read_bytes())
    with zipfile.ZipFile(dest) as archive:
        for name in files:
            expected = output.read_bytes() if name == TARGET else (ROOT / name).read_bytes()
            if archive.read('tigerroi/' + name) != expected:
                raise SystemExit('Package mismatch: ' + name)
if hashlib.sha256(source.read_bytes()).hexdigest() != before:
    raise SystemExit('Source was modified!')
print('PASS: 13 mocked behavior scenarios; ZIP bytes verified; source unchanged.')
print(dest)
