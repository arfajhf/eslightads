#!/usr/bin/env python3
"""Build a separate distribution from tracked files plus installed Composer vendor."""
import hashlib, pathlib, subprocess, tempfile, zipfile
ROOT = pathlib.Path(__file__).resolve().parents[2]
TARGET = 'includes/features/class-tigerroi-license.php'
def run(*args):
    return subprocess.check_output(args, cwd=ROOT)
run('php', 'tools/license-build/test-transform.php')
run('php', 'tools/license-build/test-includes.php')
source = ROOT / TARGET
originals = {str(p.relative_to(ROOT)): p.read_bytes() for p in (ROOT / 'includes').rglob('*.php')}
before = {name: hashlib.sha256(data).hexdigest() for name, data in originals.items()}
if not (ROOT / 'vendor/autoload.php').is_file():
    raise SystemExit('Install locked production Composer dependencies first.')
files = [p for p in run('git', 'ls-files', '-z').decode().split('\0') if p]
files = [p for p in files if not p.startswith(('.', 'tools/', 'dist/', 'node_modules/', 'vendor/')) and (not p.endswith('.zip') or p.startswith('assets/install/'))]
# Installation archives are runtime assets, not previous distribution builds.
if 'assets/install/jannah.zip' not in files:
    raise SystemExit('Required installation asset missing: assets/install/jannah.zip')
files += [str(p.relative_to(ROOT)) for p in (ROOT / 'vendor').rglob('*') if p.is_file() and not p.is_symlink() and '.git' not in p.parts]
with tempfile.TemporaryDirectory(prefix='tigerroi-build-') as tmp:
    transformed_files = {}
    for name in sorted(originals):
        if name not in files:
            raise SystemExit('Untracked includes PHP file must be added before packaging: ' + name)
        transformed = pathlib.Path(tmp) / name
        transformed.parent.mkdir(parents=True, exist_ok=True)
        run('php', 'tools/license-build/obfuscate-includes.php', str(ROOT / name), str(transformed), name)
        run('php', '-l', str(transformed))
        transformed_files[name] = transformed.read_bytes()
    output = pathlib.Path(tmp) / TARGET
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
            archive.writestr('tigerroi/' + name, transformed_files[name] if name in transformed_files else path.read_bytes())
    with zipfile.ZipFile(dest) as archive:
        for name in files:
            expected = transformed_files[name] if name in transformed_files else (ROOT / name).read_bytes()
            if archive.read('tigerroi/' + name) != expected:
                raise SystemExit('Package mismatch: ' + name)
if any(hashlib.sha256((ROOT / name).read_bytes()).hexdigest() != digest for name, digest in before.items()):
    raise SystemExit('Source was modified!')
print(f'PASS: {len(originals)} includes PHP files transformed/linted; 13 mocked license scenarios; ZIP verified; sources unchanged.')
print(dest)
