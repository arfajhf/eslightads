#!/usr/bin/env python3
"""Publish the verified ZIP using GitHub CLI; never move tags or replace assets."""
import json
import os
import pathlib
import re
import subprocess

ROOT = pathlib.Path(__file__).resolve().parents[2]

def version(source):
    header = re.search(r'^\s*\* Version:\s*(\S+)', source, re.M)
    constant = re.search(r"define\('TIGERROI_VERSION',\s*'([^']+)'\)", source)
    if not header or not constant or header[1] != constant[1]:
        raise ValueError('Plugin header and TIGERROI_VERSION must match')
    if not re.fullmatch(r'\d+\.\d+\.\d+', header[1]):
        raise ValueError('Expected a stable version such as 0.4.76')
    return header[1]

def gh(*args):
    return subprocess.check_output(['gh', *args], text=True)

def main():
    repo = os.environ['GITHUB_REPOSITORY']
    if repo != 'arfajhf/eslightads' or os.environ.get('GITHUB_REF') != 'refs/heads/main':
        raise SystemExit('Release restricted to arfajhf/eslightads main')
    sha = os.environ['GITHUB_SHA']
    ver = version((ROOT / 'tigerroi.php').read_text())
    tag = 'v' + ver
    asset = ROOT / 'dist/tigerroi-license-obfuscated.zip'
    if not asset.is_file():
        raise SystemExit('Verified ZIP missing')
    # Listing with --paginate fails on authentication/network errors instead of
    # interpreting them as an absent release.
    pages = json.loads(gh('api', '--paginate', '--slurp', f'repos/{repo}/releases?per_page=100'))
    existing = next((r for page in pages for r in page if r['tag_name'] == tag), None)
    if existing:
        if existing['draft']:
            raise SystemExit('Existing draft requires review; no assets overwritten: ' + tag)
        if not any(a['name'] == asset.name for a in existing['assets']):
            raise SystemExit('Existing release lacks the distribution ZIP; review manually: ' + tag)
        print('Release already exists; left unchanged: ' + existing['html_url'])
        return
    refs = json.loads(gh('api', f'repos/{repo}/git/matching-refs/tags/{tag}'))
    ref = next((r for r in refs if r['ref'] == 'refs/tags/' + tag), None)
    if ref:
        obj = ref['object']
        while obj['type'] == 'tag':
            obj = json.loads(gh('api', f"repos/{repo}/git/tags/{obj['sha']}"))['object']
        if obj['type'] != 'commit' or obj['sha'] != sha:
            raise SystemExit('Existing tag points to another commit; bump plugin version: ' + tag)
    notes = ROOT / 'dist/release-notes.md'
    notes.write_text(f'eslightads.id {ver}\n\nDownload `tigerroi-license-obfuscated.zip` under Assets to install the plugin.\n\nAll PHP files under includes/ use conservative string obfuscation; four license methods additionally rename local variables.\nBuild commit: {sha}\n\nGitHub-generated Source code archives contain the original repository source, not the distribution build.\n')
    # Draft first so upload failures do not publish a release without the ZIP.
    gh('release', 'create', tag, str(asset), '--repo', repo, '--target', sha,
       '--title', 'eslightads.id ' + ver, '--notes-file', str(notes), '--draft')
    gh('release', 'edit', tag, '--repo', repo, '--draft=false')
    print('Published: https://github.com/' + repo + '/releases/tag/' + tag)

if __name__ == '__main__':
    main()
