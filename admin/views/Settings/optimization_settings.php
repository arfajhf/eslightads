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
