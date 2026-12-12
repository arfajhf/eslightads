<?php
// =========================================================================
// FILE: tigerroi/includes/class-tigerroi-deactivator.php
// =========================================================================

/**
 * Dijalankan selama deaktivasi plugin
 *
 * @package    Ntbksense
 * @subpackage Ntbksense/includes
 * @author     Nama Anda <email@example.com>
 */
class TigerROI_Deactivator {

    /**
     * Metode singkat yang dijalankan selama deaktivasi plugin.
     *
     * @since    1.0.0
     */
    public static function deactivate() {
        global $wpdb;
        wp_unschedule_hook('tigerroi_ctr_sync_event');
        wp_unschedule_hook('tigerroi_ctr_sync_batch');
        delete_option('tigerroi_ctr_sync_cursor');
        delete_option('tigerroi_ctr_sync_worker');
        
        $table_names = array(
            $wpdb->prefix . TIGERROI_DB_PREFIX . 'ads_settings',
            $wpdb->prefix . TIGERROI_DB_PREFIX . 'landings',
            $wpdb->prefix . TIGERROI_DB_PREFIX . 'logs',
            $wpdb->prefix . TIGERROI_DB_PREFIX . 'template_builder',
            $wpdb->prefix . TIGERROI_DB_PREFIX . 'behaviour',
            $wpdb->prefix . 'tigerroi_blacklist',
        );

        foreach ( $table_names as $table_name ) {
            $wpdb->query( "DROP TABLE IF EXISTS {$table_name}" );
        }


        // de-activate license 
        TigerROI_License::perform_deactivation();

        // Menghapus jadwal cron yang dibuat oleh plugin.
        // Ini adalah praktik yang baik untuk mencegah tugas yatim piatu (orphaned tasks).
        wp_clear_scheduled_hook('tigerroi_auto_post_event');
        wp_clear_scheduled_hook('tigerroi_behaviour_cleanup_event');
        $timestamp = wp_next_scheduled('tigerroi_license_validate_event');
        if ($timestamp) {
            wp_unschedule_event($timestamp, 'tigerroi_license_validate_event');
        }
        // Membersihkan aturan rewrite.
        flush_rewrite_rules();
    }
}
?>
