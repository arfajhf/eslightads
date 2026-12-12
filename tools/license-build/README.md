# Includes obfuscation distribution build

The build creates `dist/tigerroi-license-obfuscated.zip` separately. The asset
name is retained for compatibility, but its scope now covers ALL PHP files under
`includes/`, recursively (currently 28). Plugin source files are never rewritten.
No build script commits, pushes, or installs the plugin. After push to main,
GitHub Actions builds the ZIP and a separate job publishes a versioned Release.

## Transformations

Every includes PHP file uses the dependency-free PHP tokenizer to:

- Represent single-quoted, single-line string literals using equivalent hexadecimal
  escapes in double-quoted literals. Actual hook/key/string values are unchanged.
- Strip ordinary comments and reduce whitespace, preserving newline counts.
- Preserve class/function/method/variable names, signatures, docblocks, inline HTML,
  interpolated strings, existing double-quoted literals, heredoc and nowdoc.

This is conservative obfuscation, not AES encryption or tamper protection. There
is no added eval, decoder, or hosting loader requirement. Identifiers remain
readable, and escape sequences can be decoded. __halt_compiler aborts the build.
A canonical-token invariant verifies equivalent literal representations and that
all other non-trivia tokens remain intact for each whole-file transformation.

Additionally, ONLY these TigerROI_License method bodies rename local variables:
perform_activation, validate_license, perform_validate_license, perform_deactivation.
Their parameters/signatures remain intact. Nested scopes, dynamic variables,
includes and eval inside these four targets abort the build. Changes to those
methods may require updating the transformer and tests. No YAK Pro is installed.

All files outside includes/ are packaged byte-for-byte, including vendor, assets,
admin and templates. Original source at the tag remains readable: use a private
source repository if that source must not be public.

## Local build

Requires PHP 8.2+, tokenizer, Python 3 and installed locked production Composer
dependencies. If missing, use the Composer install command from the workflow.

```sh
python3 tools/license-build/build.py
```

The build checks transformer boundaries and a representative PHP fixture, lints
every transformed includes PHP file, compares source/transformed results in 13
mocked license scenarios, verifies ZIP member bytes, and hashes includes sources
to ensure they stay unchanged. WordPress/network/database behavior is mocked;
these checks do not replace full WordPress integration tests. CI uses PHP 8.2;
local checks use the installed PHP.

The ZIP contains tracked, non-hidden plugin files plus installed vendor contents.
Build tools, workflows, dotfiles and previous ZIPs are excluded. Tracked ZIPs
under assets/install/ are retained as runtime installation assets; missing
assets/install/jannah.zip aborts the build. Local builds use
current tracked working files. Untracked includes PHP files fail the build until
added to Git. CI installs composer.lock without scripts/plugins. Review installed
vendor contents before distributing a local build.

## Actions and automatic Releases

`.github/workflows/build-license.yml` runs on main push or manual dispatch, only
in arfajhf/eslightads. The build has read-only permissions. The release job uses
contents:write via GITHUB_TOKEN, and only publishes from main. Repository rules
must permit this token to create tags/releases.

Both the plugin header Version and TIGERROI_VERSION must match a three-part
stable version. A successful build creates v<version> at the built commit and
publishes the verified ZIP. Each new release requires bumping BOTH fields.
Existing published releases with the ZIP are left unchanged. Existing drafts or
tags pointing at another commit stop publication for manual review. Assets are
uploaded while draft, then the release is published. Tags/assets are not replaced.

IMPORTANT: If v1.0.0 is already published, pushing this broader transformation
without a version bump will only update the Actions artifact, NOT that Release.
Bump the version for a new release; this task does not change plugin versions.

Download tigerroi-license-obfuscated.zip under Release Assets, not GitHub's
Source code archives (which contain the original repository). An Actions artifact
is also retained for 14 days. Release visibility follows the repository. The
WordPress updater now checks public stable Releases and requires the exact
`tigerroi-license-obfuscated.zip` asset. It does not use branch/tag source ZIPs.
WordPress native auto-update opt-in remains unchanged. See `docs/GITHUB-UPDATES.md`.
