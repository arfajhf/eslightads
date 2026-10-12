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
