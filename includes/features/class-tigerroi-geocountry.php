<?php
if (!defined('ABSPATH')) {
    exit;
}
use MaxMind\Db\Reader;
class TigerROI_GeoCountry {
    private $ip;
    private $logErrorFile;
    public function __construct($R2tVR) {
        $this->ip = $R2tVR;
        $this->logErrorFile = TIGERROI_PLUGIN_DIR . '/logs/errors/geoip_errors.log';
    }
    public function getRecord() {
        if (!(defined('TIGERROI_DEBUG')  && TIGERROI_DEBUG)) {
            goto zIO5X;
        }
        error_log('TigerROI_GeoCountry getRecord ip: ' . $this->ip);
        zIO5X: return ['country'  => $this->getRecordCountry(), 'asn'  => $this->getRecordAsn()];
    }
    private function getRecordAsn() {
        return $this->getRecordFromDatabase($this->ASNDBfile(), 'ASN');
    }
    private function getRecordCountry() {
        return $this->getRecordFromDatabase($this->countryDBfile(), 'Country');
    }
    private function getRecordFromDatabase($PgIEC, $jIuTA) {
        try {
            $UkYxd = new Reader($PgIEC);
            $TgCjy = $UkYxd->get($this->ip);
            $UkYxd->close();
            return $TgCjy;
        }
        catch (Exception $I3n7y) {
            $this->logError($jIuTA, $I3n7y->getMessage());
            return null;
        }
    }
    private function logError($jIuTA, $XvwGr) {
        error_log(sprintf("\45\163\40\x45\x72\x72\x6f\162\x20\146\145\x74\143\150\151\156\147\x20\45\x73\x20\104\x42\40\146\x69\154\x65\40\146\157\x72\x20\111\x50\40\45\x73\72\x20\45\163\xa", date('Y-m-d H:i:s'), $jIuTA, $this->ip, $XvwGr), 3, $this->logErrorFile);
    }
    private function ASNDBfile() {
        return TIGERROI_PLUGIN_DIR . '/database/GeoIp/asn.mmdb';
    }
    private function countryDBfile() {
        return TIGERROI_PLUGIN_DIR . '/database/GeoIp/country.mmdb';
    }
}