<?php
// Read-only policy preview for this saved slug. It never writes timer_auto_refresh.
$ctr_edit_config = TigerROI_CTR_Refresh::preview((string) ($data['slug'] ?? ''), $data);
?>
<div id="ctr-edit-refresh" <?php echo $ctr_edit_config === null ? 'hidden' : ''; ?> class="text-xs mt-2 text-slate-600 dark:text-slate-400">
    <p data-ctr-field="status" role="status" aria-live="polite">Menunggu API…</p>
    <p data-ctr-field="note">Mengambil keputusan untuk slug <?php echo esc_attr($data['slug'] ?? ''); ?>.</p>
    <p data-ctr-field="updated"></p>
    <p>Mode otomatis memakai snapshot CTR saat halaman dibuka (cache 5 menit). Mode manual memakai timer tersimpan; 0 memakai 16–20 detik.</p>
</div>
<script>
(<?php echo file_get_contents(TIGERROI_PLUGIN_DIR . 'assets/js/ctr-refresh-editor.js'); ?>)(<?php echo wp_json_encode($ctr_edit_config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, window, document);
</script>
