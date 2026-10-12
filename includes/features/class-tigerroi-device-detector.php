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
