<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * eslightads.id Updater
 * (Koneksi ke GitHub repository dinonaktifkan sesuai permintaan)
 */
class TigerROI_Updater {

    public static function github_repo(): string {
        return '';
    }

    public static function resolve_pat(): string {
        return '';
    }

    public function __construct() {
        // Dinonaktifkan: Tidak melakukan request/koneksi ke repository GitHub
        return;
    }
}