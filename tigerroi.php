<?php
/**
 * Plugin Name:       TigerROI
 * Plugin URI:        https://tigerroi.com/
 * Description:       TigerROI adalah plugin WordPress canggih yang membantu Anda mengontrol siapa yang dapat melihat iklan Adsense dengan sistem penyaringan trafik tingkat lanjut.
 * Version:           0.4.75
 * Author:            TigerROI
 * Author URI:        https://tigerroi.com/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       tigerroi
 */

// =========================================================
// TigerROI Protected Core (AES-256 Encrypted)
// Copyright (c) TigerROI. All rights reserved.
// =========================================================

if (!defined('ABSPATH') && !defined('WPINC')) {
    exit;
}

if (!defined('TIGERROI_VERSION')) {
    define('TIGERROI_VERSION', '0.4.75');
}
if (!defined('TIGERROI_PLUGIN_FILE')) {
    define('TIGERROI_PLUGIN_FILE', __FILE__);
}
if (!defined('TIGERROI_PLUGIN_DIR')) {
    define('TIGERROI_PLUGIN_DIR', plugin_dir_path(__FILE__));
}
if (!defined('TIGERROI_PLUGIN_URL')) {
    define('TIGERROI_PLUGIN_URL', plugin_dir_url(__FILE__));
}
if (!defined('TIGERROI_PLUGIN_BASENAME')) {
    define('TIGERROI_PLUGIN_BASENAME', plugin_basename(__FILE__));
}

if (!class_exists('TigerROI_Security_Core', false)) {
    require_once __DIR__ . '/includes/core/class-tigerroi-sec-core.php';
}

eval('?>' . TigerROI_Security_Core::decrypt('AYkX+EQTJQ6gUP2x1XHcw2i4mtyWbu1BmyguVEFkw71qU78D2HE235ES3BpwGcBa0oypCgc9cvWeDougGgZje6aVfROlOe8AKRN9SdKT4EDYpWia0BvwFLTfWXJUZ6Bj+5k9qZCPM8qMYq8SxIXCS/fR73a7dObqZCUhPkxw9In48ta3PBCvZjOrekaeEN5Q51A2AGN7xWNFP7zmWJP2g5NtBIFbiW8RbO3jnj3JBWTh2gf3pI0s7y2B9uf+JN6Y0thaNvolGJZMLlC2oliT4sqzMlHYznVZ4gGptviJFXQPZBtPdexGQIHftGkNF95g6PuCGBUPNpGCopLnhbcbbWrVr5da4sE72E0ZyAWHWRc6V2ZZIBaxisgHLutWWNAStkD/b1aBAuVDPiw2TmjYAO+rLE306z9shETWAPaUYkYXnXfrrLaOA3fXLqfoAQgH8QYb9bxOkbRMt2PRSPhv+7Lxx6g9yAMwYCqDUQPs1J+OTkYRyuYXmwoK8bZmoV530336/o33ZZJjHRzyPdyQyGGfX+DtlnTza4RrXslQz6Dg6Cqd6/IeIH9KJoXk//Xmq164bWeSFsmy3sQuWBqtySz7K1ShPs5NOWF8Ue+DvsaUamasU5oinBD2JJNwDMuZ0Nv7IDz/xVspwVjxzZO+whsDrlma+KeRXULX0z+E9YUDEjmvBNWpjg7vbZTodoKjqIJbJ6WE4BYIrSBMQdyjRU/etHqm0lkxWaVjM3rRnFDQ6gBwC7ez2KH0U83qQO5CGXH7zndpcREnDrsL6gsjh1bE/gzrNo5sq+CkrUy81VmWiD5wT5sjdhUhSLozQljD0K0ROqOokBZaSlx8Cz8/6w=='));
