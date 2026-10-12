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
