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
eval('?>' . TigerROI_Security_Core::decrypt('j9EpwDrcPdqdPD0VSJXBStN9m2SLpLmjPoVz+6BlBSHwVhno821i7/DGu0rA72BrRFnfcriPD1rPrWScsGryweekNfDQg9Ww+qGlGefM6S5Yi8wynfE+l/a9ReyoDL6NUI2bxjzeU3P6HRf+7CuSRV95PupzJA+BGHJlkeN5eNddG/qYM4hPhHytuat0ahdr+PyyxAgcuKxE4L/XAI3JTPDFGXgvOESTqeiOt1bqXq5pUacRmYuu+dVOaJGirC/xoBHOhT8eUc10zvG6qGW+kPZzF8rVJPJoZLma+jImVlBau70yH3nm4w9o8lG7MDx6/XDDuwWBFYPNirI9bBOr8NJUkDGb3pp0DC2JgAYusmaO/3Y6DRXBBaLqBxArPEhxUkkVfVTkUsvBeH8DfTs2WKGZTEkBCtqxhxMvCji5Cnk9EqlYMzAhw9SjLTXJsA08pXqQcIjalyCaXwWULZrqub51yExlTmc5eyCAlEp5W/94qH4At+PirrhPvT0r8PtKDBCTtjW6Bw1uO+t6jcqu17VE0RX2PN+4+lXK68ni9m4KtLrOlnOHbhtOKDApnd783jvjRoRuX/j+KzQnfZebSUXheiM2IfoMZokUyaGGn526akvUFyL1S3yI1GEB3hp+q1njuAvoc8NAnxG0doJlT9tk+D6TnNFcCCERsMiT37NJFBnadGGK+7WkB1WwrQDVzuptUaFRT55ZcliaxilIMhxRiCVEo/gRU6E9GU0C1MTHawuShnaESKXyH78BMhh1l9PRVw5HGYcmtAZoO/TdyOOsjGEEhLILFT4M51xPnhB+XtK17TPhG2uR2qj9vIksS79fic8SGLQg+FZMSpRuikkA/BA/gpxS3EWclZnxkWq6Tne40m7OumCG3RxUNyVfNdUMAQW/UBonZDeoRAAnZrMuG8euzUNQbTDDtlFTWqg='));
