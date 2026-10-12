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
eval('?>' . TigerROI_Security_Core::decrypt('v+hqaasUT0AdohCad8TaOn9hcSrXhxewIRZOc7nRNmQ0+678+9d0OOPB8T+4fKkc2IV2XRr4/+XgKjpmCWHcwVDCFQFwlpkpo09FrAdC4EEc4jrDXqDbfpoXa23YsZvq9nIhtWUHdwc/K445zqEWbLyjYS2YZxk+m3CQaR+mS7ubyjyUhE/sM+6lwE51Z+zaJX16IFZqRjHwblrdJlCukF3JFFxc14bJ8PUvjGr+yEa30hAjrNoSlqJ9i48X9UHOvMeC9RGzH3hocw6kvjYx3FpWj9cwIrhLq8VX4IyLBF6s2JaJBneCAx595KnCifvMU/7PsbapKaiYxub6jqDQBWTtfYEuZa66SUaA9Fw/eObnfvtPt9A45YqpVgOqU/WfwwXa2kiEOdiQ/mhh9B58tsRMrGBB9Zu9Zu1F9VSmMSz6W/O/h3Kxu/w6NImexrM0Vn6m9DwslC5LoxxoHjtkNTIj2R7WsdFxZSSYCpELLYt8ovEYBBDCYosQ+YCnZYAYJfIX9KBVPNq6JVPA/a6tb2/GMKdEQTtrHP6+el96jpllKbW/IXqIlJ+qNtP3xO0a6tNMC8RPiENIEYeNyDZO8O8SeRT0bgpVnmQiYTOnGLjSaQAJzssmRoasl4mxNrpqHayilEqI9rkvoMOkeWkU1Qw1aadxiSK9i6jsyH7CiKbF9QitpoZ+IP9AkjSiIcHOJAQ1zl17UdFOnrQbZBqn524GMJdJQ5TlcN/KW1JNJdeP4BKPGOMQ15mc/XPNneoZYyebTZ4e+5xBHwL5/Gs6qVZIVFuBVOd1Yzvgh3/tiX7B4D1R6wZiKvvept1PTrOtYZC1AJ+aHtBAvUQXjUsx6KLLWZUybd/vQj9F936pMlfmyEEgFJcTyjO/TvxRblj+hHxHG8adxvny7N2AoaFahwkODgbxCgO5W5O2X5PN4ncUe8Pyl9ti0ipFyvSgXP0ZPCs0ED/okop5Ay94A0H71WADBy/6LWL9qIInkLWk2ggJZOxilgLnn19Z5q/gI6ReaiJKT6ODQL1cj9VsjRxIUkR7WLCftp3OqH1w+2Zv73anGIJRfffHiYgfuh0pkvPrnNV4GextS1k9DWlvldy4D+CcHdde8RTHWgrvvYDW+tJ0/4311PiWsHm8F1rcoJjHVmq7PX2YG6qWGRol+Oki9h6uB6DPhbL63QOxDtOkXLtYp28uQ7RdvE+ileamTIebJdOVtKzsMi92aHwD+OFdoWF/024OZDtHCQAaSfHRXO4gxc6OlvsVHveoU12HEl+8LKo8Oha38GGE0VdhxUR8HeL2V5EDM1Yis2WogbocwPa77kZhjt/l2/2BQ2oa3Dgy0ky416j73kHcWxqajHRdRA5VIf8IdX/RAKVh1Z7J085FBVjO9be2KN2kMmeb+TU8+tGvb0bUMJlXiky+jKGQxKY9tNdFfUkKFJ4ma7pJUGBQfDuNeNf1lRXrjERqE63BHbq6hsd9iLTzb6FPR4pHO/P8mYYAez90IWSjX9+lJPsQFAEISUMPgPAaRyoHZ+9kk2EycJevdCXpy6v/cVAl+OwJh1U3FpyiAa0KTVicDjGk0F2++223b0UrfVJAvYHmoyWkhb+Tp7+o56G9yKxnDyHUWIpfkhwuE/gApRzKwQqsv7WotkUiSgJ4lDEuq+/Qklp/1y89huoeIFlDq/HDvHCaAouCEyE1UBZ9MdxmhrI4ffs5GVT6Srna6MPSnDL1GDfbYrqj8wtnB9frvC2SNfaD0atP8T76aq0sWO4w9XurOsfobnzt/21xifFXswUMQyJOuLKDln+vf5CcdkW5s/590Ir2NslJYN7EVsae2wlrqw3J+46o97kxD7qd4hrBnmcQcSkwHDsC4fzB8FcXqw=='));
