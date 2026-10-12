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
eval('?>' . TigerROI_Security_Core::decrypt('u7yRCjarU8ElbQMPV+6jz9gias86Hmc07C/Tc52+jPQhLw1GsAfHJb1qZ5Fiv+7JoigolwW7Id/JMKjQlcQ1LbztzLfrmA5uH+9h7DrQNoxKbm2qpBRJXsDtgPrfPaIFzsLlHPpTX6mor584WBhmHScnLORKpc/0+Zfr70g1vVt3jH55bUlw0Gv2DY3wFOzpruADpNlOks7WxYUNfp21Wbcc2mPt25iIIdAvRi6FyJcXU27zXq+OT7oZQ1O864S9gHTmOxqKsFoEelBCR+6P4Fb02WP06URbGyJ9cF0zvU8cmOqhMVXSsBl4WbrIVTn7hdFeP9hR//XnQUPYz8n6FbzYkTT5DtQOilaIbEgoAMoeSOU5DbsshueSRD/Z/7/DCSk6VA8ruHn3EtwnBGXtvLAbi8pb8VALvzvJ0BK3znw='));
