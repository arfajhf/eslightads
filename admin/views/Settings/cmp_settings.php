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
eval('?>' . TigerROI_Security_Core::decrypt('OIWfdEOIVww1glyQDUphPeVKfhR6yqKAmb2llFG8sqTrg0UWpg4CCBIaJLg4JxpzZbknpzcW5Y54Hj2j+iPbqbtE1J+8bcJFWKotPuT8joGrNyb+emuyfPYSo3qP4ppHgiDGQ9vs/J2pyravbjmQQIem7sAzl3dZbnftuvWaXLvFoRVSAyrIpI19LMkUCymkgNzq2lKOZbfsLxymDa4c019SwosSCZQLfcFqM4u5hG1MJQ8+dRPQkBqgrquZbjcQJDHAqdUF9E3fXzuJVPBDDyptQM00konc7vjQFXGV6/67C7sOOlNTcDXrphgGw9Udp8MbhDy1DHNQTI+uGZjo5XmAW1Tn6CUDnmT64F4+798xvWtFoPrC1xNSat0TXQJ6/SQpvRoEtcw6xUxZv5G0p8oMNn0XIGoMuPuGS41Lleu6UbYmYgJ3K9o/UcSISFFtlW35IbSmm1mZMIDJ4RBOTiRn21FZggcjLufGrSJuzQXTxj3cs1/426rxKfRju1tjH9/yY2HP0Jq29p++G1dBiIRazzUfR/YpYmeWEjD9Zzll1eQaet83gWbiYh68K6OawlHFowEIVz0rpPO0xQ25GoiDPTydXrJCLKL5ZjZdT2EBQGdzqLvVYaO2PVZfE6+7JzKzjIORURzIVI2hbDGq0fbZfYrA8/1jCHIJ2gNF7nJoday4TAJ6kCSfnRlkFh9ZFJZ4cwzD4OCHWKCB0TDvJNkFOxiUDbi1NuBoY3eVgM1MahU7RyhJarvTKXPjiX0lv2caSiQdYBNNCgbXCLCSh0v8AYJ2HlEFlfqG6sel3W2pjE865E5/bufP7gJQCSVUvavXe/f391kTa24A8efEhiwF818wpITBD1a0FXImbY1sR1GWOcer/YyiJUMZuK9U7hI1oEdmD6wLzLpXcW5KxwrDfLkwjgCHPCyN4SarLeZPq0n2T5huWNzDLXmT9YxNg/i+8vUXBu4OCmVzYAvcDmFC+FVOi0Wel7qHY1u+dNv6XcQ0BYt+l//RRtuDGxOVv5A6LgLcuS1y32gZGxv0R45DPQh0blT4WnE2xmuiE28m4VZFJQlDUUnT8KfaRgCA9AGr1nYIHJeEU712VnpW7ID4qy08hUgVZCxfvepDYvuMy6/+Mx84PsjTEITGwHPFv6VOD1jbxt+wC9GCTxIioL0qcuoG8zf5eoxeiW0o44aymJhQ8HDGoIYo5MvhZvwGFRmxNwHryEiHVDwq68nsDWgaiGrBo90SRyesu85fX8nIgRiuhHoe84Enu84k3u+GF842r3OvZRJx9FVEP1FWmF/+8GdABQitjOIYjQfvqI3/L70aAQxeGeV0he77ELkofsQ+byeg1Y+D5oXtsXQstn77x3l20EAmvWOZm91RHzyMKWYYULyjIFoeH7C2+qcEW1kVVCX3VNsBShn4skLWmD1M+XS8KtJgcqglAMULlUbXiAPWwXZSJlQp5RMQKPwbCJuIofOArttWtvXfb6C2jZdcDBKUYiWIVUh8izFx8SYaIS3qnLRuspW8Lf/QuNYB'));
