<?php
if (!defined('ABSPATH')) {
    exit;
}
use DeviceDetector\DeviceDetector;
\DeviceDetector\Parser\Device\AbstractDeviceParser::setVersionTruncation(\DeviceDetector\Parser\Device\AbstractDeviceParser::VERSION_TRUNCATION_NONE);
class TigerROI_WPDeviceCache  implements \DeviceDetector\Cache\CacheInterface {
    private bool $w3tc_active = false;
    private array $fallback_cache = [];
    public function __construct() {
        if (!function_exists('wp_cache_get')) {
            goto h3tFD;
        }
        $this->w3tc_active = true;
        h3tFD:
    }
    public function fetch(string $kLXHn): mixed {
        if (!$this->w3tc_active) {
            goto lm5td;
        }
        return wp_cache_get($kLXHn, 'device_detector');
        lm5td: return $this->fallback_cache[$kLXHn] ?? null;
    }
    public function contains(string $kLXHn): bool {
        if (!$this->w3tc_active) {
            goto VeyER;
        }
        return wp_cache_get($kLXHn, 'device_detector')  !== false;
        VeyER: return isset($this->fallback_cache[$kLXHn]);
    }
    public function save(string $kLXHn, mixed $vlSBB, int $ihXDD = 2592000): bool {
        if (!$this->w3tc_active) {
            goto jRZ3g;
        }
        return wp_cache_set($kLXHn, $vlSBB, 'device_detector', $ihXDD);
        jRZ3g: $this->fallback_cache[$kLXHn] = $vlSBB;
        return true;
    }
    public function delete(string $kLXHn): bool {
        if (!$this->w3tc_active) {
            goto ZUAVA;
        }
        return wp_cache_delete($kLXHn, 'device_detector');
        ZUAVA: unset($this->fallback_cache[$kLXHn]);
        return true;
    }
    public function flushAll(): bool {
        if (!$this->w3tc_active) {
            goto Jca9p;
        }
        return wp_cache_flush();
        Jca9p: $this->fallback_cache = [];
        return true;
    }
}
class TigerROI_DeviceDetector {
    private \DeviceDetector\DeviceDetector $dd;
    private array $deviceInfo;
    private string $userAgent;
    public function __construct($qztCB = null) {
        $this->userAgent = $qztCB ?? $_SERVER['HTTP_USER_AGENT'] ?? '';
        $fn2jA = \DeviceDetector\ClientHints::factory($_SERVER);
        $ovRhU = $this->resultCacheKey($fn2jA);
        if (!($ovRhU  !== null)) {
            goto d6PDX;
        }
        $yTGef = wp_cache_get($ovRhU, 'tgr_device_info');
        if (!is_array($yTGef)) {
            goto Vw7cp;
        }
        $this->deviceInfo = $yTGef;
        return ;
        Vw7cp: d6PDX: $this->dd = new \DeviceDetector\DeviceDetector($this->userAgent, $fn2jA);
        $this->dd->setCache(new TigerROI_WPDeviceCache());
        $this->dd->parse();
        $this->deviceInfo = $this->extractDeviceInfo();
        if (!($ovRhU  !== null)) {
            goto UhTLQ;
        }
        wp_cache_set($ovRhU, $this->deviceInfo, 'tgr_device_info', DAY_IN_SECONDS);
        UhTLQ:
    }
    private function resultCacheKey(\DeviceDetector\ClientHints $fn2jA): ?string {
        if (!(!function_exists('wp_cache_get')  || $this->userAgent  === '')) {
            goto dZQ2R;
        }
        return null;
        dZQ2R: return md5($this->userAgent . '|' . serialize($fn2jA));
    }
    private function extractDeviceInfo(): array {
        return ['is_bot'  => $this->dd->isBot(), 'bot_info'  => $this->dd->getBot(), 'client'  => $this->dd->getClient(), 'os'  => $this->dd->getOs(), 'device'  => $this->dd->getDeviceName(), 'brand'  => $this->dd->getBrandName(), 'model'  => $this->dd->getModel(), 'user_agent'  => $this->userAgent, 'is_smartphone'  => $this->dd->isSmartphone(), 'is_feature_phone'  => $this->dd->isFeaturePhone(), 'is_tablet'  => $this->dd->isTablet(), 'is_phablet'  => $this->dd->isPhablet(), 'is_console'  => $this->dd->isConsole(), 'is_portable_media'  => $this->dd->isPortableMediaPlayer(), 'is_car_browser'  => $this->dd->isCarBrowser(), 'is_tv'  => $this->dd->isTV(), 'is_smart_display'  => $this->dd->isSmartDisplay(), 'is_smart_speaker'  => $this->dd->isSmartSpeaker(), 'is_camera'  => $this->dd->isCamera(), 'is_wearable'  => $this->dd->isWearable(), 'is_peripheral'  => $this->dd->isPeripheral(), 'is_browser'  => $this->dd->isBrowser(), 'is_feed_reader'  => $this->dd->isFeedReader(), 'is_mobile_app'  => $this->dd->isMobileApp(), 'is_pim'  => $this->dd->isPIM(), 'is_library'  => $this->dd->isLibrary(), 'is_media_player'  => $this->dd->isMediaPlayer(), 'is_facebook_browser'  => $this->isFacebookBrowser()];
    }
    public function isHumanUser(): bool {
        return !$this->deviceInfo['is_bot']  && !$this->deviceInfo['is_library']  && !$this->deviceInfo['is_feed_reader']  && !$this->deviceInfo['is_media_player']  && ($this->deviceInfo['is_browser']  || $this->deviceInfo['is_mobile_app']);
    }
    public function isBot(): bool {
        return $this->deviceInfo['is_bot']  || $this->deviceInfo['is_library']  || $this->deviceInfo['is_feed_reader']  || $this->deviceInfo['is_media_player']  || !($this->deviceInfo['is_browser']  || $this->deviceInfo['is_mobile_app']);
    }
    public function isMobileOrTablet(): bool {
        if (!($this->deviceInfo['is_bot']  || $this->deviceInfo['is_library']  || $this->deviceInfo['is_feed_reader']  || $this->deviceInfo['is_media_player'])) {
            goto rHrD9;
        }
        return false;
        rHrD9: if (!($this->deviceInfo['is_smartphone']  || $this->deviceInfo['is_tablet']  || $this->deviceInfo['is_phablet'])) {
            goto caK_1;
        }
        return true;
        caK_1: $sLPLo = ['/Mobile/i', '/Android.*Mobile/i', '/iPhone/i', '/iPad/i', '/iPod/i', '/BlackBerry/i', '/Windows Phone/i', '/Opera Mini/i', '/Opera Mobi/i'];
        foreach ($sLPLo as $KFtvG) {
            if (!preg_match($KFtvG, $this->userAgent)) {
                goto RpIrN;
            }
            return true;
            RpIrN: ZD0Cw:
        }
        nAbFS: return false;
    }
    public function isFacebookBrowser(): bool {
        $VJtHD = $this->deviceInfo['client'] ?? [];
        if (!(isset($VJtHD['name'])  && stripos($VJtHD['name'], 'Facebook')  !== false)) {
            goto oPKsW;
        }
        return true;
        oPKsW: $PXs1k = ['/FBAN/i', '/FBIOS/i', '/FBAV/i', '/FBDV/i', '/FBBV/i', '/FBSN/i', '/FB_IAB/i', '/FB4A/i', '/Instagram/i', '/Messenger/i'];
        foreach ($PXs1k as $KFtvG) {
            if (!preg_match($KFtvG, $this->userAgent)) {
                goto dVgb0;
            }
            return true;
            dVgb0: EXk_V:
        }
        NWNcO: return false;
    }
    public function isDesktop(): bool {
        return $this->deviceInfo['device']  === 'desktop';
    }
    public function getDeviceInfo(): array {
        return $this->deviceInfo;
    }
}