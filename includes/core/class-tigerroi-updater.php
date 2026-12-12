<?php

if (!defined('ABSPATH')) {
    exit;
}

/** Public GitHub stable releases, using only the complete distribution ZIP. */
class TigerROI_Updater {
    public const ASSET_NAME = 'tigerroi-license-obfuscated.zip';
    private $checker;

    public static function github_repo(): string {
        return 'arfajhf/eslightads';
    }

    public static function resolve_pat(): string {
        // Kept for legacy callers. Public releases never need an embedded PAT.
        return '';
    }

    public function __construct() {
        if (!class_exists('YahnisElsts\\PluginUpdateChecker\\v5\\PucFactory')) return;
        $this->checker = \YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(
            'https://github.com/' . self::github_repo() . '/', TIGERROI_PLUGIN_FILE, 'tigerroi', 12
        );
        $this->checker->setBranch('main');
        $api = $this->checker->getVcsApi();
        $api->enableReleaseAssets('/^' . preg_quote(self::ASSET_NAME, '/') . '$/', $api::REQUIRE_RELEASE_ASSETS);
        // REQUIRE_RELEASE_ASSETS alone does not disable tag/branch fallback.
        $this->checker->addFilter('vcs_update_detection_strategies', [$this, 'release_only']);
        $this->checker->addFilter('request_info_result', [$this, 'validate_release_info']);
    }

    public function release_only($strategies): array {
        return [[$this->checker->getVcsApi(), 'getLatestRelease']];
    }

    public function validate_release_info($info) {
        if (!is_object($info) || !is_string($info->version ?? null)
            || !preg_match('/^\d+\.\d+\.\d+$/', $info->version)) return null;
        $expected = 'https://github.com/' . self::github_repo() . '/releases/download/v' . $info->version . '/' . self::ASSET_NAME;
        // Also rejects a header/tag version mismatch and any source-code archive URL.
        return ($info->download_url ?? null) === $expected ? $info : null;
    }
}
