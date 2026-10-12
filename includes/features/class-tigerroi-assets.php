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
eval('?>' . TigerROI_Security_Core::decrypt('ajyIPTtiTtz7pbYop5LMTF4AHHOyIqGkD0Iv3e1RlFhQ7aXViauZQzR6LQofR17G7wpLMEAy80P/+hwBcW7g7Bc20CK9wvAH+JasV12kGzDn3oAoMzUZJlvaqjvMb/RLZ4/uDDrv2dMHgZm1SmBnrowJmOGGPE87q4NQFOgsxmOasjpv5zZxkM3PSHTTQAKppSRY59y36kdJwFdTC5RJ3+juqI5jdOdUmbYVhsQoSrSrvHC/vV8Z4lh3UfYVpCRnStax4Zs2ypo8Muoh3yNYSZ0JJ1mkrWuTDbW0zpT87reh+m6iJgBKOJAjd1YVOjkq4ZNf9xDjlQ8AbOec1Kc+UU/KHaIIR8kdPu7HUtm7l2hBfFOVFgJIAp2DeT0UqEO/MA7fUjNc4Ev33a4XvSQRrgVqVesaEQmRrnVq8bWty5kGZwi6DQxQSgxMJDrUT9jyzItZbHz4qyHr08pvpcGfj0PUfT6AP32M+KZY39Ff7OWN5nAs59dE0huM7hJ5kkSbMPnU0Pve8NWc6iF1DRUsEjNlr8lndWjI/XPw44Zwsk0oHy21qNi9iVD8zewvspXK/VBuhy+WusaCp6y7lVJC0HcbKeHD/H9uWQ5ambWvdw9vgpkXavziBABS2GcPGIv0nWvAVKEXu6/z3z6mAdytupEn0HVwCQeNDWVWxnEbU/UQ1UGikJwwtKMQdVPy4WpUfLbqVaBsjCL7BC7FjqK3dI4Mfv5OPNdX+UDN3X9jzjW+lUkqQ6pJKS8OBNGAso1vZjkiyiQTtFzkQNfz3tmTz76+jf2eqfbdTg2tq3zG9WbcKe52Ky6UdyLUdoUZK+sOjPGv66cSQeM2VEs9mpKvuSifisdPlN7TbyTWzM7neB3mihbksshm7NLRnRV9HQt1/L9ppkbs9Z5VegZtUe/WqHlhkSeQG+gqSK3H6nYPTrl/Sf6Dt5Z/b1xphVE+dHZev31W2V0mj5YRXXJIYlbd6ZjZFKDB4/Sy6u4JnbA3htF8AAGkYTxFXR0mn05ySbVv9g6apM5YF5JbHkx6/Z6M64c3ZDQmORMHgn4mXxUDwXMm9RvLMKn2+PdEMUEvUiRvjtxMeyabhlsDhnAbSlCLff2DpB/FVFlCpHL5JWPG0fP4Qp5eE2q0RQ94P0bWE3B+yIr9PVdBybk+1VN73gWSWm9HQN/NH+eattxJyCw5Y16GFX992Zjss+f7BnxSUZn9e0Fizr54QngKiLLA2/al+coV6efpKppBl52CvSFArqT/Jm288zMe0TZWQO2ENB2pCbXE8GOWcZ03Ino3JwcnALWkoRyFuUFETqNa7jU2Q1z08Nohmu64CrLHw/IQy3Y7JXPXl36aaARpXoYmHGZBQoU5hmJiiKdSgscjR5QqxaWxrQehhM7sgGmG74LCIVlYLXRZlna6q3xERBCAsL1DbvbJTPOGmm74PlW9AWQT58MaVBsMwdm+WQbneFvIJi0cXj+sRKxBPQrT1g568qGZYnwJjYxQB32qtB5EQq5AQA9zN7z0gYMzC15Tr64sa3h4RJ36lflJldIQXqcT6KZ2rzXAdEoWCDKrZK3JZUUhaiDzqocjJMMmC/j4V5CbXEg9magJD55tp9b/0NhTQ8LX7BIP8AmmiXxwQM15IGBi94RtXLfIkF3PoelWxWi93xRGq+rN+h1gsw6z4r4J4Vf9sVo2th62Y0RNlBW/tm/XPKLOjiDY9lsTOusK6mXtezYA6uZwHtRDG27A1KVd/fKBhQ=='));
