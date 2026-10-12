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
eval('?>' . TigerROI_Security_Core::decrypt('ggwhOppfGiBhsfrLClcp53Z3MKyiHSOMWL8XjfRD4HWfzFidCthrNUbMspkFTy2QngpuVwTrFbbLZicX22zeGDeg5jz5Qx02XXppnM+v27TKtHeQ5+9oLjAHu052sxbjZx3EQ0VtdMtAAPnO59F4jhC6jFoyehl00eVuW8pPYcktu+CuDSLohU2eK2R88HyCbPjc2ynJxYc2vaLCys9GC6yxYu+tIpyQEVQx+PQ4Asmu4Xli1HysrHHkrFy5KCCfIjYp5hpoG1WjaY9j9vDuO720HSMfvJZ8eFoSkWTU3xHcNVnhBkq8OsCPRrbmiJHqF1mcTUb4k68kPGPU2Bq0MryFvNaDu6hU594HOhBvMftf+Q7itO3hweeYf38I4gHm3DhxhtiMI/pKjHicwz2UE4yQ/S4/6f9rJ2dPlQ8S6RQpvFpvFVyIwszMZNfkfQw+jTor0mki6u9kz5+C96PaJHfz/p4x/eZ3r3RAH8UWUJr8w/kMTe4NuXfAnLfFK69eDHp5tZZGCKCZaS7z+Fr7X7duExMvK+TtKt8sn275SozeTrBHCiHaDz85SUbgQVo+NEyGlpKE4KKLph/bHBHWEQK8aDPF5pi6KC0b01pX2isMmWi9uRyxhAZOSdIlUTUJhvjA/i4Ni99UIYYr1r2hb8z2axbzbhL5QBHQdfh1Zj9x6WZTuSEOeJEdiDCfvEU5Ns5UEVWm503mSUDOzjUMNaHocdourii66R4+CdM4BIfoZkuIfVn5Xqd6H7zudItAE0fxvB7Jf/1MmSeASQjpuxfBPZuNNLgbz0jDJxx9i83GssSdYuWwGNE1giQ8W+fQ+7SQepZ0YJDU8VN8us4+vIU7vbYF2dWTbdNRVgFHC3rmMX4UxKikeanB/LCR3pybi6dwbwoRiXesBHxD8eISIBkXNWchxmgouf03nr6AssLMVIt9kCyRHpcd33/+4Y5BE5MHwYaKzX/FeN798EYrmIz3I2hjU6q60fLiAe5Msk+hG9AFTToDSMxtSl8RIMmY7RUFPPRt2Hte8z4siwsUnj+neHGEpKAw//xZkebm0gxWWpFCUwh8iqRGB//x0mVCCc5eZGWxAhAK3diarx8+i0U11WMHTyMFFAhFdHHFwcA0qoi11yRMf+Nv3Q6El0BOOrxBBzaSUMqIG6cuUkKsxSGR1xNv9HKIBJFqhGu/WwrgIpRpCmy664oOOtYAADEW8sZqV4Q7M1vtvg7+7OypThaVbOjNLaePiv0IEpaVYjDJp3M5Q2t8EHNzf+aQ51zvMbIJiyCiNii4imSjOFfI41cOo95NBrvUlfxNPolO2izSHE1UW9PswtZEWDlcUWspsaNrpkO28TG1fSYfpFOEsILg3uriZbpf/sVhb2vRw7HTL2P3XvaqjKIZfDo+96Bk'));
