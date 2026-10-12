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
eval('?>' . TigerROI_Security_Core::decrypt('8GHmTFiEHY5riBCmNP/6qkDpMl+9Si0e9hFoFbBUQALA+4jovetdTFk4Tp49m5oM+DBJfNy8dQtUFgtX2ShszRPQ6YCWWBrCPwz8Fxk8DAhofAUKqlyXhI3eCKXABkjFcTiSj1TCaxzeuALHR8MvGOPI5V+uOp2biCDKgKpYar7Gv6KNE8VkZfV8EUQDmhvVU7Ujoy8RnQGiT5WoP4HXoAvKYeorpdl3TgVMqpgQkNZs296WvHEwGMilB4y8v0nQ2cWj52jv7FCVDJqsTCIZmD+NQ9Ib+kUaf3vj/B7w2mm51zAYsl2jdyu7cZB4Epy0xydmmZ6eMD5jtnO04raAWi8dW28ZdZU8OaCNaXdqgN0oF1yqMrpCobl1OYjGyvW6ZbRTFcOXXIJTKSC2nQg4qSdCoYaoQnfmUXf0PpFSxgA1iechqRd7KGlkIy9mc2EzuPhq7jWGJnftYdRQYDJkFWalwz7LUlH5qdHgn9toFsK86Sun2+5gyMmOSu2v5sLD/DJH0tqPdEailuQtGfQxa1WRCkm5LNE/4NebWO8jD6W+CCv4K3obpaP3rfWtHXEkX64te3DMLVUMuttFbgGMuooP6dN/YlmlcEFHpXLrMXPWcJmfzyQAkYt5zg+oGAuLTjovcaKIMCU9Azxt9VfMKKpcUEZsvd3eRNPBwa/OP9YRikR9/TgeNCQnVZkgzPx0+XUuPV4irDnTeUl6ElSEMZUQR6isUP5B3GihN2LvNZ74ZHfqXkMvQ8TWDx9foyQvjoLurosgDH8o/oLeoziBmzo19CUct4idQtzhCtEaOYVyW+eQEnxPyRmxrDqtgnmrFZBqJdIrgkcFqgwtIt2jvkf9kn+rbKR3i5bxoywzJo7UbAjXzn+hcF5fklTRY5Ix0YwMDIzt/kSY78p3P4mvcY5DfufxtOAyjBpO7YkfraAOxlb7budPfyvSfrZBHARlrQHlvc4aqPqsedSlRWfLcuEUMT8OiKoxYia/nVNtFmXRU1uOQhTFB+QA/UK4E1DaWWCtTquqHS1zDF0gLWfsAXLeUzOqCCSJ1cn6mE1VvkFOw1aP1pXxQHjNnsj7HOWXq3flJlVpWco7jNzxWLPMB4iwFTliul88rqS4rigyyYXJASMz3wddSclsiV68Ig2++vN8Yn1wKzBQiVXSV+Ja07zlCxRW3fCgG/B1e3l83vp7sbjnYvIP8cb4I/0nMBm2mLsmKnTJRICo5KYDg9zMYdcMAgtJsnUFk3YLaXB/aSwD1ArjI7UdnKydhK/HWqNm5zGAMWfYAVrKbBzN9h30sNSUB3nmx4db1fB2N87WEaPrPwtzOelzIWb7U1dnJsHwly2IPf8gHQ6+z+YmF7GG3IwHZoIQpxvQ+Wz8i461zXdUmWihG8ePm569gCDCrIDNXjv8/OUXEFOSgp1juwpvVPVVSOZvWrsyvlfTAvv9NUcf4bZE3zVlA2EDUKnLPEIkR6HYtRexFllmCn2eefNl18ZrsuEw6TnPpx3jQ0Qi9nxr+fWun+3qtxPcAdCxMz046BGw80Fv8yNmIADISd3HWsw9GbxUYCGvClbRjqvzebe+LUPlEloHs8+o/GaEGhsdycqlHYSt5TCLzDaqfrl4JEu1yEQ0ync8HyJjiFi2QkdTi6Mjbp98sctlmlNfZwzncfN8pLrxUeYrTybGqkcg6gNLMUEHDSV/BN6w0Fx03ZY='));
