#!/usr/bin/env python3
"""Build the offline simulator with the current production page-refresh controller."""
from pathlib import Path
import hashlib
root = Path(__file__).resolve().parents[1]
engine = (root / 'assets/js/page-refresh.js').read_text()
template = (root / 'tools/ctr-refresh-simulator.template.html').read_text()
assert '</script' not in engine.lower()
output = template.replace('__CONTROLLER_SOURCE__', engine).replace('__SOURCE_HASH__', hashlib.sha256(engine.encode()).hexdigest())
dest = root / 'dist/ctr-refresh-simulator.html'
dest.write_text(output)
print(dest)
