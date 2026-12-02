<?php
// =========================================================================
// FILE: tigerroi/admin/views/Maintenance/add_action_maintenance.php
// FUNGSI: Menangani logika backend, aset, dan persiapan variabel untuk halaman maintenance.
// =========================================================================

add_action("admin_footer", function () {
    $screen = get_current_screen();
    if (get_plugin_page_hookname('tigerroi-maintenance', 'tigerroi') !== $screen->id) {
        return;
    }
    ?>
 
    <!-- DataTables CSS & JS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.33.0/min/vs/loader.min.js"></script> -->

    <script>
    jQuery(document).ready(function($) {
        // Nonce for AJAX security
        var maintNonce = '<?php echo wp_create_nonce(
            "tigerroi_maintenance_nonce",
        ); ?>';
          

        // Initialize DataTable for Pemeliharaan Tabel (Maintenance Tables list)
        var maintTable = $('#ntb-maintenance-table').DataTable({
            ajax: {
                url: ajaxurl,
                type: 'POST',
                data: function() {
                  return { action: 'tigerroi_maint_tables', security: maintNonce };
                },
                dataSrc: function(json) {
                  if (!json.success || !json.data) return [];
                  return json.data.tables || [];
                }
            },
            columns: [
                { data: 'name' },
                { data: 'engine' },
                { data: 'size' },
                { data: 'overhead' },
                {
                    data: 'rows',
                    render: function(data, type, row) {
                        if (type === 'display') {
                            return row.rows_approx
                                ? '<span title="Estimasi (InnoDB, tabel besar)">~' + data.toLocaleString() + '</span>'
                                : data.toLocaleString();
                        }
                        return data;
                    }
                }
            ],
            pageLength: 20,
            searching: false,
            info: false,
            lengthChange: false
        });

        function showLoadingIndicator(button) {
            $(button).prop('disabled', true).css('cursor', 'not-allowed').text('Loading...');
        }

        function hideLoadingIndicator(button, originalText) {
            $(button).prop('disabled', false).css('cursor', 'pointer').text(originalText);
        }

        function handleAjaxRequest(action, button, confirmMessage) { // Hapus parameter pesan statis
            if (!confirm(confirmMessage)) return;

            // Simpan teks asli tombol sebelum loading
            var originalText = $(button).text();
            showLoadingIndicator(button);

            $.post(ajaxurl, { action: action, security: maintNonce }, function(resp) {
                hideLoadingIndicator(button, originalText); // Gunakan variabel yang disimpan

                if (resp.success) {
                    // Gunakan pesan dari server jika ada, jika tidak, gunakan pesan default
                    alert(resp.data.message || 'Operasi berhasil diselesaikan.');
                    maintTable.ajax.reload();
                } else {
                    // Gunakan pesan error dari server jika ada
                    alert(resp.data.message || 'Operasi gagal.');
                }
            }).fail(function() {
                hideLoadingIndicator(button, originalText);
                alert('Terjadi kesalahan koneksi ke server.');
            });
        }

        // Button: Atur Ulang Log Trafik
        $('#ntb-log-trafik').on('click', function(e) {
            e.preventDefault();
            handleAjaxRequest('tigerroi_maint_reset_traffic', this, 'Yakin ingin mereset log trafik?');
        });

        // Button: Hapus Revisi Artikel
        $('#ntb-article-revision').on('click', function(e) {
            e.preventDefault();
            handleAjaxRequest('tigerroi_maint_del_revisions', this, 'Yakin ingin menghapus semua revisi artikel?');
        });

        // Button: Optimalkan Database
        $('#ntb-optimize-database').on('click', function(e) {
            e.preventDefault();
            handleAjaxRequest('tigerroi_maint_optimize', this, 'Yakin ingin mengoptimalkan database?');
        });
    });
    </script>
<?php
});