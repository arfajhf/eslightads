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
eval('?>' . TigerROI_Security_Core::decrypt('iaoSWQEM9FgEGHWpDF5RDzdEIrjcDm02X9I7JY5K7uOAZzFXB5CeH/ExsxXLONfirey01hV/3mBomvX1mJiTSIiBVLZD6Za97RJ3aIM6LzBNfXPpbyyw2uvAm1c2x+dJ83cS31MypAkZmsPe35m9zNJg7m+ux2zyF/OzYYnumqXsU/qPO8bjCB2hbjeB2G7pVllzr2dkioQQLsFk2nNzGBdQ+tw/G8iAdujdYJRf9k8KgfOTK8Skj+ge5yNTSnzKhZXA6dZJUt2SFWDaMFMLieVlHYFedFpf9WuZCew0dB2MFCFhnlS5YLa/vE8/wWFpWghhod8xeYzBAQe4YZdz0XPkjXAKscCPju2nOk/284H6aHtDMDS4jWHcRkg1QPW+qtTU1UsbFMxXV3kQlKQvm1ZUB80qnCtl7AeaqBUTZOyBnpjDi3IWSnkLtJEt5yYvcFirlRZs2mVD8LK875v3IMLqxQZ6wS8EgdFOAI6U/KYiZ10jQy+JxHNP1AWaI6kcnzcTe/AO1zdDD9bSzYSqig04ny32vnkTcoLquD93NmI='));
