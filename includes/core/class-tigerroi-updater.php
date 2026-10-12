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
eval('?>' . TigerROI_Security_Core::decrypt('LrmAT/dYG2vULLlZF1qe44RKnD2EvYOBGmIeNLOFnuFlGDiUkBcyqz1aaigWztFQwyORcbvQrqKbuMeYLIsXw9JQEEf4tHPDQBg+Vs0ljRyWWeXp1YOZ0ClLFZNyyQie1gBkrhz53wxOfvIEbeHQplXYwXkODsgQQiZgIpIo++iW5T44qyVvncoiwqqIjjjUzbkxHNjAR6u5Zqk++Lso99sCMxT6As5K/yOzLwF8qM/7+Weo6yA7Vog20251cLzb+CH3axxgu5dhFchAepbka7ogPrma9thUA9JsmFE0JpPgHWInJlTEqrvGHosIQyZIKJT6l6ZvENMvMN8rU+aa8Ciq+uLCuDgaIeXqNka/0R2+SPVgxK5n2zchc1H69qrKSctIPQFZzc5GGVBHLrTEnQ=='));
