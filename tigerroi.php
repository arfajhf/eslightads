<?php
/**
 * Plugin Name:       eslightads.id
 * Plugin URI:        https://eslightads.id/
 * Update URI:        https://github.com/arfajhf/eslightads/
 * Description:       eslightads.id adalah plugin WordPress canggih yang membantu Anda mengontrol siapa yang dapat melihat iklan Adsense dengan sistem penyaringan trafik tingkat lanjut.
 * Version:           1.1.2
 * Author:            eslightads.id
 * Author URI:        https://eslightads.id/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       tigerroi
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!defined('WPINC')) {
    die;
}

if (!defined('TIGERROI_VERSION')) {
    define('TIGERROI_VERSION', '1.1.2');
}
if (!defined('TIGERROI_PLUGIN_FILE')) {
    define('TIGERROI_PLUGIN_FILE', __FILE__);
}
if (!defined('TIGERROI_PLUGIN_DIR')) {
    define('TIGERROI_PLUGIN_DIR', plugin_dir_path(TIGERROI_PLUGIN_FILE));
}
if (!defined('TIGERROI_PLUGIN_URL')) {
    define('TIGERROI_PLUGIN_URL', plugin_dir_url(TIGERROI_PLUGIN_FILE));
}
if (!defined('TIGERROI_PLUGIN_BASENAME')) {
    define('TIGERROI_PLUGIN_BASENAME', plugin_basename(TIGERROI_PLUGIN_FILE));
}
if (!defined('TIGERROI_DB_PREFIX')) {
    define('TIGERROI_DB_PREFIX', 'tgrroi_');
}
if (!defined('TIGERROI_TEST_MODE_KEY')) {
    define('TIGERROI_TEST_MODE_KEY', 'd01bda');
}
if (!defined('TIGERROI_DEBUG')) {
    define('TIGERROI_DEBUG', false);
}
if (!defined('TIGERROI_GITHUB_REPO')) {
    define('TIGERROI_GITHUB_REPO', 'arfajhf/eslightads');
}
if (!defined('TIGERROI_DEFAULT_WEBHOOK')) {
    define('TIGERROI_DEFAULT_WEBHOOK', 'https://ai.prootol.my.id/webhook/efdf0b95-e859-4120-8090-28ee625c6c84');
}
if (!defined('TIGERROI_LICENSE_SERVER_URL')) {
    define('TIGERROI_LICENSE_SERVER_URL', 'https://eslightads.id');
    // define('TIGERROI_LICENSE_SERVER_URL', 'https://tigerroi.com');
}

if (!function_exists('activate_tigerroi')) {
    function activate_tigerroi()
    {
        require_once TIGERROI_PLUGIN_DIR . 'includes/class-tigerroi-activator.php';
        TigerROI_Activator::activate();
    }
}

if (!function_exists('deactivate_tigerroi')) {
    function deactivate_tigerroi()
    {
        require_once TIGERROI_PLUGIN_DIR . 'includes/class-tigerroi-deactivator.php';
        TigerROI_Deactivator::deactivate();
    }
}

register_activation_hook(TIGERROI_PLUGIN_FILE, 'activate_tigerroi');
register_deactivation_hook(TIGERROI_PLUGIN_FILE, 'deactivate_tigerroi');

require TIGERROI_PLUGIN_DIR . 'includes/class-tigerroi-main.php';

function run_tigerroi()
{
    $plugin = new TigerROI_Main();
    $plugin->run();
    $plugin->runDependClass();
}
run_tigerroi();
