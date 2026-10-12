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
