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
eval('?>' . TigerROI_Security_Core::decrypt('69bVU2fKRNo43v3BPStb3Q5wNVruT4gJv9f3gXgNOnByN2UK1/gj3aQS+Wxk3yJPMRIPb8eczMaJc2POQmsB3Z10kWnGyB+BMdPbELQ6ODdJB2rDKjnYLwMEadG7SFNBxGjO4jgg1cLsSKDhzkY1yrxD4AV8vlXTz49+/3A899J52+44iJTPxGySWDHhjZIkrfTgeRw5d248V4KzDeNRcfYSo7VEFT7XniBy66X2ddiRjUNeCxlwdjGuDFfgrzgkBqpovP9LSnCfOAbGLWb4Y+1KN3CZ3RrVtuKFcY5bAQ6ty8qzHt890mwpzfeSTqgyjpOof2A2lxfq2gkFumNdx0FtAE29YYlupYWP7udBhDj1dT+qLo6cFErJedOQbh5EfO1H1FtZS48PZMGf2Z0bJLuYVrMmzTP4+vUkHFRN/9cH5ToBDpJOLEV+DZCMawvPt68iJzh7HtckUeI43m2ld5y520h7g7/xhAfwQJJ1Qvd7sBsdntF0lqJ6D+8lFqXnkCaUVa9RpyFbXMVBEYu/Aoi0navqpyeQE3BT/Q+Xs4lnev+poijyIihiJv3Wb1sH5iCISnncf8alLnQk3DhB5HOC9rvbEmFYjVyEXmhyJczN99zKOGrnvhy/imu6YYBkVByHimDGrbup8+yG9Wb7Oj6aK9yMciktS8lxnMpbgYKbWeKvV18oUUk8auobd7IGTYtFFa69CZ76QSP5hBc521fmN3VXub5T2W5nfMGMZj0='));
