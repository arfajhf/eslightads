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
eval('?>' . TigerROI_Security_Core::decrypt('LJkxDfMx2Q9YnZpAu9pePnESY14qnas+F20jGqDYqJ3igNzKwLRu8Ygsd8Kg+Dm1PhhlQDiZNKDKzGOoSN6pV0RG26NMpIUbEpSru4YXHEfu1DcSujz6yr+CmG+OF5USWFPDREUM3KyE28tThmTp5XKjDCU2NLK///NmMpRFEZ6YjE8EDWDbCr0ZNO3h8ZHOgLAy3MUdB3v7KqqEsXQWRy03CzOQoW1UVFc37Pw3QbERpVT6bmLo9i73fRcOHDJkzzqoU8GteEPHV6u5Tt9KALEzyiaAqS7eKkLRxh2Mg+GVccvHyWHc2jIvjHxTRqLOyB4dYC1MdQVMQSPAz3lsQdOnZhNkBgR5FrKi6OMjjVxmwWbr8vdN1jNgXS1/fHK3squj+mXMnUsCd2gImw+OZ+pFo5ktD+6s2OEdvZuEcoelhsNkhIKFIm6hXRni3UPoHrssHVoCml07lhxRD0nIc6r0Dm0KJSJHTvQ14hyJw89BDGL6dEhqgR78OPzG+Ya7c25UZCtL244PyQDGY79p/b72WFjHo5U4EXvtMeciVb8iwMtucvpHbK6c19REKfEO+ZbDLEdBH408Lbfhw8rhRmYwDExrVDSFv8BmydmYAJsGsrf6+PBGmSjcexwY/enliQpc+QeYUeb6E3u28h4NsIlUYDpXmNKCnCxgKoEs7EBnaZurVKL/6SI4Hjobm0MjNC6425fdmlF0iW8o8K0tQHXAaOSAzXOmT1IoY5sEuYZAGixjQ57N368dnN9J0tRxkQne6z024PkTA5bfTGclbAKRP+QPeFcx/nMbLyTn2wdJJmfCA1DKsz+7dNcusFyDi9ANbRJdPSkcETMzIg5WQYLC2H4/vGlwOnaq3E0RabMdLJ1tujg0gQzfi/xlm2kgETGU49vWuXZf/xDQTfN9xLMBsfqnJK7XBw34hwakwwhxA5u22AeVBC+rfPJkXmdVaf8lAk66F6RuEd3/zf9s8QAzTxPUCDGueCcNCLoRHcHpw5YNw9Cw14s/H7R7tWAcSiPMBdcbqKLCwjfSD66rMXBf8bvgiw54PXxDX8ThkPzKk9v2/3qHH7LEHkxxzM4d'));
