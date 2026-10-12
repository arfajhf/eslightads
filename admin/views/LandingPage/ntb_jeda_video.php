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
eval('?>' . TigerROI_Security_Core::decrypt('I1uEJKR+Bqi2ThoaZ7iZYezPgIM53gQOwZ8vNSO+nz8l7xClGtF2edZ1py0fGRXhl9Z3N0AF6KkUvs0+Iu3FVhrQzZM+wUKLc2AWU2WTMzxoXZ7nGL/hQi79dnwbsqjxikIzO3nuqAQVgMefFgjPKYsPaaBKQX01Ut9VOFfTm9UypOjKN8LY/Pi7YEmIrefh9bBUkcZqJMjcrvOVLtjeYGNtbR5FHQmg9iVnkJ0AWnn9xO/UFnt8oJK1Snme1LXr6NdOaTfmfYVRgXbKadmkL7hB/TWX7j7fP6BaVgnkeMYAUTdNk9vO71ODi6OOUsBw7ZLgdwOxMmEI/VB37c2ia4RXzS3tnF1cwch2eVr5FH9UnNhe5iuAUQW05/WnybqITFHXLQVx/BjrZtSODhYhBNnkXxCFvc10PbphCIiSD2U='));
