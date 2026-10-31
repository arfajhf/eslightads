<?php
// =========================================================================
// FILE: tigerroi/admin/views/Beranda/add_action_beranda.php
// =========================================================================

    // Menambahkan JavaScript khusus untuk halaman Beranda
    add_action('admin_footer', function() {
        // Hanya jalankan skrip di halaman beranda
        $screen = get_current_screen();
        if ('toplevel_page_tigerroi' !== $screen->id) {
            return;
        }
    ?>
    <script>
        jQuery(document).ready(function($) {
            const apiUrl = '<?php echo esc_url(TIGERROI_PLUGIN_URL . 'api/beranda/dashboard.php'); ?>';

            fetch(apiUrl)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const stats = data.data.stats;
                        const recentLps = data.data.recent_lps;

                        // Update kartu statistik
                        $('#total-lp-value').text(stats.total_lp);
                        $('#active-lp-value').text(stats.active_lp);
                        // Anda bisa update placeholder lain di sini jika API sudah mendukungnya
                        $('#total-autopost-value').text(stats.total_autopost);
                        // $('#total-laporan-value').text(stats.total_laporan);

                        // Update tabel aktivitas terbaru
                        const tbody = $('#recent-lps-tbody');
                        tbody.empty(); // Kosongkan pesan "Memuat data..."

                        if (recentLps.length > 0) {
                            recentLps.forEach(lp => {
                                const statusClass = lp.status === '1' ? 'ntb-status-active' : 'ntb-status-inactive';
                                const statusText = lp.status === '1' ? 'Aktif' : 'Tidak Aktif';
                                const editUrl = `<?php echo esc_url(admin_url('admin.php?page=tigerroi-edit-lp&id=')); ?>${lp.id}`;
                                
                                const row = `

                                    <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600">
                                        <th scope="row" class="px-3 py-4 font-medium whitespace-nowrap text-white">
                                            <strong><a class="!text-red-400" href="${editUrl}">${lp.title || '(Tanpa Judul)'}</a></strong><br>
                                            <small><?= home_url() ?>/${lp.slug}?${lp.parameter_key}=${lp.parameter_value}</small>
                                        </th>
                                        <td class="px-6 py-4">
                                            <span class="text-xs font-medium me-2 px-2.5 py-0.5 rounded-sm bg-yellow-900 text-yellow-300">${lp.template_name}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="${statusClass}">${statusText}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            ${lp.created_at}
                                        </td>
                                        
                                    </tr>
                                `;
                                tbody.append(row);
                            });
                        } else {
                            tbody.append('<tr><td colspan="4">Belum ada aktivitas.</td></tr>');
                        }
                    } else {
                        console.error('Gagal mengambil data dasbor:', data.data.message);
                        $('#recent-lps-tbody').find('td').text('Gagal memuat data.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    $('#recent-lps-tbody').find('td').text('Terjadi kesalahan jaringan.');
                });
        });
    </script>
    <?php
    });
?>