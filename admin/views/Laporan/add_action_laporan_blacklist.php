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
