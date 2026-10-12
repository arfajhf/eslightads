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
eval('?>' . TigerROI_Security_Core::decrypt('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'));
