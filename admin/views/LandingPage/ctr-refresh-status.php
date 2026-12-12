<?php
// Read-only policy preview for this saved slug. It never writes timer_auto_refresh.
$ctr_edit_config = TigerROI_CTR_Refresh::browser_config((string) ($data['slug'] ?? ''), ['auto_refresh_option' => 'on_load']);
?>
<div id="ctr-edit-refresh" <?php echo $ctr_edit_config === null ? 'hidden' : ''; ?> class="text-xs mt-2 text-slate-600 dark:text-slate-400">
    <p data-ctr-field="status" role="status" aria-live="polite">Menunggu API…</p>
    <p data-ctr-field="note">Mengambil keputusan untuk slug <?php echo esc_attr($data['slug'] ?? ''); ?>.</p>
    <p data-ctr-field="updated"></p>
    <p>Slider otomatis mengikuti CTR dari dashboard. Detik akhir dipilih acak saat LP berjalan.</p>
</div>
<script>
(<?php echo file_get_contents(TIGERROI_PLUGIN_DIR . 'assets/js/ctr-refresh-editor.js'); ?>)(<?php echo wp_json_encode($ctr_edit_config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, window, document);
</script>
