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
eval('?>' . TigerROI_Security_Core::decrypt('mLDO20cUukDyPphQX/Gvoug286DDcl/I3/p2cf4E71pms7uSxFmQJBs/dPXjStvHxirzHmxmYXrBN2NJ5r02v+FTr0EgzYdP+/+MqUZu+KoNhiiv28aGHgVHhj4b+FttIXwnmM6KEepE9Q1ifSw6cCVNKniJJRZolhWJ5H1kfo50xsZq4p7SvrTQRpgEb+G0Mva0ICdJtIhrgFZOI5Vura/JRs6b7vMykmpphfzxAF5B5YwSL3RG9OUTk0NWWfKSVPz/cZo/lFo3WOGGH49Pt0pWlROSRqFqSUGq0wlchDXP92zzfvXaakc2rK5Jh771ZwRAWo4N9NSVH5ArW3jmDQiooMLVLNXH4uZWSY1yJhyuvB1u4CO9JwK2Bbl+9IY9LQGb59VEXT6yAayCh8FD1TKDjbtGfUmxqP7+bxGUyrbGsLwI1Qcxm4FwCfhRDiGTj3WZZKj8KyG4bWGas3LmyTod3nbdfbYVOGwIhbFqVgUq36nhy6kjyPpqLga6rPzrqUkH9MTNnSVgvQGtE2HE0rgJ0fmp2jjQeEd8RydRZGeuNgv/GmeuAlOASme10zbWGPEATa1GY0TbfqFvssm6qzG6qBgWibiqFQBaSG5cGLM+ykGHS5FX+YqLXOYroWqjKzB1eaSuaOK3fWcWFM3pbErJ1b5aZCX5NqCCcCQmyqRmXADgUw50zzjVkflZiIxwceTHa1OMRmnVE7U9nC90cB6prurPUlHJyRaAwslbogTeQFskG2wY/QuiWyLsOyZ+OZOIsD9fmPHjIa0+MVP01djGVymYXh3LhU/VsEXON40x3EF2aYPmP2fQ7LnfzqAPIwwc23vEwKSP3SGSw/68n+1CHKmMX5AuUaTDG3zoaSWDFaOi9EfdhdGRqBOE76m5iQEn5DXLMaJDttbwpcKlYFRwfS1zusSWMh9+Ks0mqA23pWTuBBWBaSe1Guiur4LgmPoYSf+HeNy0CeU3MHVSn/kER5BvTUWozZ8F+GmKz3wUJbkdk7HdUfekPdgnkpaC'));
