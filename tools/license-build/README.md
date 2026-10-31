# Selective license distribution build

This pipeline produces `dist/tigerroi-license-obfuscated.zip`; it never rewrites
plugin sources, commits, pushes source changes, or installs the ZIP. After a successful CI build,
a separate job creates a version tag and publishes the ZIP in GitHub Releases.
Source pushed to GitHub remains readable: use a private source repository.

## Scope

Only bodies of these methods in `TigerROI_License` are transformed:

- `perform_activation`
- `validate_license`
- `perform_validate_license`
- `perform_deactivation`

The dependency-free PHP tokenizer renames local variables deterministically and
removes comments/reduces whitespace inside those bodies. Parameters, signatures,
strings, hook names, and all bytes outside those bodies remain intact. This is
light obfuscation, not encryption or tamper protection. No AES/eval/loader is added.
This deliberately does not use YAK Pro: exact method selection is implemented
with a narrow, fail-closed transformer for the current four methods.

Unsupported nested functions, dynamic variable constructs, includes and eval
inside targets abort the build. Changes to method structure require review of
the transformer and tests. Arbitrary future PHP constructs are not guaranteed.

## Run locally

Requires PHP 8.2+, tokenizer, Python 3 and the locked production Composer vendor.
If dependencies are missing, run Composer install using the flags in the workflow.

```sh
php tools/license-build/test-transform.php
python3 tools/license-build/build.py
```

The package contains tracked non-hidden plugin files and installed vendor files.
Build tooling, GitHub workflows, dotfiles and previous ZIPs are excluded. A local
build uses current working files, including uncommitted edits to tracked files;
untracked plugin files must be added to Git before they enter the package.
Review vendor contents before distributing a local build. CI uses composer.lock.

## GitHub Actions

`.github/workflows/build-license.yml` runs on push to `main`, or manually, only
in `arfajhf/eslightads`. Change that explicit identity if the intended repository
changes. It installs locked dependencies without scripts/plugins, verifies the
transformation, builds the ZIP, and uploads an artifact retained for 14 days.
The build job has read-only repository permissions. A separate release job has
`contents: write` to create the version tag and release.
Download the artifact and extract it to obtain the installable plugin ZIP.

Checks compare original and transformed behavior in 13 isolated mocked scenarios
and verify every ZIP member against its intended bytes. All external responses,
WordPress options/cache and database calls in the behavior harness are mocked;
no license server or production database is contacted. This does not replace
WordPress integration/staging tests. CI targets PHP 8.2; local checks use the
installed PHP. Existing plugin behavior (including data clearing on invalid
licenses/deactivation) is preserved, not redesigned by this build.

## Automatic tags and Releases

After a successful build on main, the release job reads the plugin header version
and TIGERROI_VERSION; both must match a stable three-part version (e.g. 0.4.76).
It creates v0.4.76 at the exact built commit and attaches the verified ZIP to a
GitHub Release. No PAT is needed: the job uses the built-in GITHUB_TOKEN.
Repository rules must permit that token to create the version tag/release.

Bump BOTH version fields for each new release. The first run can release the
current version if no release exists. A published release with the named ZIP is
left unchanged on subsequent pushes using the same version. An existing tag on
another commit or a draft release stops publication for manual review. Tags are
never moved and assets are never overwritten. Upload happens while draft; only
a successful upload is followed by publication. If interrupted, inspect the draft
before retrying. Manual workflow runs outside main cannot publish.

Download `tigerroi-license-obfuscated.zip` in Release Assets, not the automatic
Source code ZIP/tar.gz: those contain the original source at the tag. Releases
follow repository visibility; use a private source repo if source is confidential.
The release does not enable the currently disabled WordPress updater.
