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
eval('?>' . TigerROI_Security_Core::decrypt('xeF/UKFc5mqSC+H2DSp1BVNnoohwQ3mLOD2DV8u9X3+etTv/2T2d5jG6chL2OVgcZG8wEOTb+CJb5B3hK8UPTroJiMEtx2bJ+aoPBxl4/A8OeozF7OBMYikN53nibGl/HrirfP1T5Y8TrMnqbUT7jm0Di1qvRrr3twQwS8o2vXNAZye+TsfS7UN2HkmT5JkpXqIGPGo4Ajw2o7Y8leQ8fiM9Zw1uodLw/GjWbY29ecO3sXumA/U5S5jsaqcq+xZFCfNg1+dutx6Zgz51AbXEi3E3X8MtjVDHP/DUCHJJZw0GSC0Ho7ivn0dDZNg5ml6Vw6FNeyQiBZjdg6h7C3z+VTp4ic12zS66DnIISmGJjTCeQ5v7h7Va9IgpnWU2RdswatZX0oX+qYm42Vk+/Ma61Rwi7VoAPKq6JT/9Um9d80GvM1x/hPBOJYYZ3ph6G0xOizsWKx/XD25WlSmFVjF5ZiaaHiArnlzPtxHz7cNjwvDWU/NIh5rtGasNT9OTB/osUrEhb6BNK8/nv6Q3fEjyfbFx/C7Q2Uq6dnOsGIcs0+bUy4Cl9kQjGk9gp8Hj2G4lJvYUYihUegzn9W7XPP5RsYaOzWVYEcQuTDQ+iG/wtaqcemmfPtPFI1BxfxjLWd10PbPOkztikPl9NrMZGOUdWPrrSxWtWhodUU8x7lzwTUB+n4sT10ZTZLfod64iFHQddonYRN7R7b0hr/qkbmp4nVwtwhztR1hN8/ahgx+a9n9ByQ+AhOhyIZALNRfb4yMupqlMBvPWtZGLVLi0puZgG2UenQaV2EUKbpmVJOa8mxeYOZdTjW0HiqcJgBU52tQYhaPkdGSxmz7hUFKUPoaTFHYNx733DIoSujmMXaXvslMfdipK4tFXEfomTUGqchA24Z4qoeEqlLh6iTCNyFcKWyUcqPyQMmHGZ0XECFyZ7+M3Wbkmi2zPWGweOfGRr6ZU'));
