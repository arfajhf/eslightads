<?php
/**
 * TigerROI Protected Module (AES-256)
 * Copyright (c) TigerROI
 */
if (!defined('ABSPATH') && !defined('WPINC')) { exit; }
if (!class_exists('TigerROI_Security_Core', false)) {
    $secPath = dirname(__DIR__, 2) . '/includes/core/class-tigerroi-sec-core.php';
    if (!file_exists($secPath)) {
        $secPath = dirname(__DIR__) . '/class-tigerroi-sec-core.php';
    }
    if (!file_exists($secPath)) {
        $secPath = defined('TIGERROI_PLUGIN_DIR') ? TIGERROI_PLUGIN_DIR . 'includes/core/class-tigerroi-sec-core.php' : __DIR__ . '/class-tigerroi-sec-core.php';
    }
    if (file_exists($secPath)) {
        require_once $secPath;
    }
}
eval('?>' . TigerROI_Security_Core::decrypt('zlKufHXwiiWPMY7J8WHcN6NJWGGJouR3IOjofAMV5KmNR7u6FzeuDmEbbMhxZqcwcTof0uVGRYZx/wdzRFxGZEz9urBzOJ+P1jMuD/8dIQxSpxBM+5ECGwKvds+pc6A70IqBI7pw3kVpo7IX77g4DlWPWNcsSkGM/mBIhbK2hCN9nYhqL8AZm98TM1ShHPlc1Imb7HJAfeZP5Ec2UzlewKt+9ERqNA/dOXXdeC+O8zlzGtglbPCmmUpAiJWoekqBAdZf0d4WPNG5Xbqv0isM3fes2uos7X0nwXG0foTwFhIQzpOHae8mkx2BLw37sl5s06WlAMuL2hMuN3duaMiM2fxSYR2kS5471RBj0whrhV5JUrC/TqkoT4LBcmfi1QJBl2PMb7vxYb4uIF7GPNT6Fw=='));
