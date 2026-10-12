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
eval('?>' . TigerROI_Security_Core::decrypt('uDxfpmAYrWyZxVzbjvjFt4AU6jXhBjjrNcJ6b//uGVDPfDTBXhI79nuB5Xi9++H4gUfaVgh4LmFfvl89GMf51lXZtoCEAqyTJSfIJSdw7TDKRPsnITz7AMYwE0Vw/JgswDHK8xVknyNyozSlAD0lzBmiMuHBOvx51OvFPomPKXglH2oGE7/wcz0fmmD9T3JIvQMYziKO2Uv99XpY5BWRgIwzCh24m3jFQy6gj+6catiLcpOGYpwGMF2qUo65rpYDOyZmEmCOI3Fh5qrRoyGnrd6/00sYGvQqsnWH6b5Em7FhxyatFkCMY7KnwMOWGi3OX9cw85mAcJzlPmEfAUBPCnP6LCkwzzKyM8X25ls4QFyO/Rq1GywL2/JM/LOGVa8WZEo4ytDcMdeBdBx45WyNh8I4aaDX+IcYA2gG1cCu/jqHUpljAY+MYvx4sdnikyGYP3fGyrYrospyIQNHOpT6533g8az2N9bmFsg096m5MOjJYAul5R0VBsemRptjhY6OhqrvHkdx1NucBCJ7y1VIYbtMdOxRBzTG7PhnYTisnnQGfgK2XQx9GZ2gMrv/qsuvPjHq9lB2Ci2ZHigeyvthMk/HBljtfSv0BBK+w/g/z9W2WyQw8SPtxbqdM7+CPHkF1lfSzoZzEzw2FzyocXrDNQOVl2bXIfhXz6kucO3NNnuAQDc93buHLNr+KfDpgC8ikrp7hRqm1ByOrgj6CUQ0IKToA4psalEYBCfXNMitSK58uzPgWgaU5pit9qV/1SA6q4WTW2kD2DJYt0mSB7+o8JyBoLIJJRja91vfrP5uZ6SNuh4LRxsdzO5Bfmyyiya7VaX5YOi/+e8Ykb2gl6mA1eBkj1gWgRMMdqHo/HolIB50Fueen2jY9QaN1wnOmod6yMHg/ih3ILIvV5taOwlZrKbxdeWFfnrrqyoMo/NkWj7OnzNhf9kqgKGsSs4gS0XKW2Zs9r3V5z7Tz+e3rrQe2rOCjoZutPnrqr1td2w/Vm++7oaqHY7wWrT86Bmudpmlwz0I0vkCyXN7erBCN+pfKleWD88Vk+clb3UwmQZk0uAd3koMJrGmSPabdkWEFf6wp5VjYB0QMXHSWNLgVygFT/FzDBMlTk656XUzT+0RAAScfWTkxkNLJ6AN8AaTFZOc8m11yNCC4lX7NgrX3y5plYP22IKEbBWQj3okx6g0JYw+yv+NG36Z590rCCkbW/lHLGzs3XD9rZuMY4/xNAhWELFwsxlNT0WtIR6C+0C7+6MBo72stetJrFBWn0FTQB2w0m3l6B1mQ8h+57pI+SU8lRb+wO3oKuPEYfUBdAzfUQzPvv2lOqJZGM0wfhCd/VtkK2YbunjOt01kgIgwj6EsTHdCCGxNAt8f0wSVuufAPoSQUc8WGn8sM0SHBkz5B71uzVK0p+rspAE6Q7MKc31WSh/8IFIx/XtSOVFa+KMswo18Igh+dJ9QgAOk1Fo6ScWYy6116nT0El0OFbiSxTBjoKyX0gNBnba+nf47mqLNzJUsKdAXIGdcuVcOEHQsTtJLGbR2TEu/px3wmH0tlCOHkPStW69U7FSEExq6I6SopCouBigjZj0eTwAPtgq4jyyz4ye+pw7bSvggwXTiy6uDqtqMrej3SEmjz4SsxbnYj9djuJ6KxaTGI+hTo/IQ9gws5lWpTXKbNTq5C0WS1vsN9XzXX4FI3qozchpYAuWBg8tscxK3zJ+PEFAkmxuGV4qwUzVNej6guuA6JsNDBaK3U4h7xK3yNY+XSkFSBqbjPjlzBfHSzwk52yQyZWlNHlSodVMjq1ZN3Zykho5SHdn/varI9GBKMnya0UnYpbRv4bl2XUuGhZrLqimWHYjUi5LgwsElJcF72kYf2F2WXCp1thZN3lpPGRdRHw8YyDTzubN/66C0xfhO7AD1aQTsuKLs1u1vMPhjaMLQ/wd+csiDFqYnAsQYOcNcK4jyA0XGRzY='));
