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
