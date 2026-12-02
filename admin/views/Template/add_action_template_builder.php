<?php
    // =========================================================================
    // FILE: tigerroi/admin/views/Template/add_action_template_builder.php
    // =========================================================================

    add_action('admin_footer', function() {
        // Periksa apakah kita berada di halaman yang benar sebelum memuat aset
        $screen = get_current_screen();
        if ( get_plugin_page_hookname('tigerroi-template-builder', 'tigerroi') !== $screen->id ) {
            return;
        }
    ?>
        <script>
            jQuery(document).ready(function($) {
                const apiUrl = '<?php echo esc_url(TIGERROI_PLUGIN_URL . 'api/template_builder/'); ?>';

                // Fungsi untuk memformat status menjadi badge Tailwind
                function formatStatus(status) {
                    if (status === 'published') {
                        return '<span class="inline-flex items-center px-3 py-1 text-sm font-semibold bg-green-600 text-white rounded-full"><svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>Published</span>';
                    }
                    return '<span class="inline-flex items-center px-3 py-1 text-sm font-semibold bg-yellow-500 text-white rounded-full"><svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0v-3a1 1 0 012 0v3zm-1-9a1 1 0 00-1 1v1a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>Draft</span>';
                }

                // Fungsi untuk memuat dan menampilkan data template dalam bentuk kartu
                function loadTemplates() {
                    const grid = $('#template-card-grid');
                    grid.html('<div class="col-span-full text-center py-8 text-gray-400">Memuat data...</div>');

                    fetch(apiUrl + 'read.php')
                        .then(response => response.json())
                        .then(data => {
                            grid.empty();
                            if (data.success && data.data.length > 0) {
                                data.data.forEach(template => {
                                    const editUrl = `<?php echo admin_url('admin.php?page=tigerroi-edit-tb&id='); ?>${template.id}`;
                                    const card = `
                                        <div class="relative border border-gray-700 rounded-xl shadow-lg p-6 flex flex-col transition-all duration-300 transform hover:scale-103 hover:shadow-xl hover:border-yellow-500">
                                            <div class="flex justify-between items-start mb-4">
                                                <img src="${template.icon_url || '<?php echo esc_url(TIGERROI_PLUGIN_URL . 'assets/images/default/icon_url.jpg'); ?>'}"
                                                    alt="Icon ${template.name}"
                                                    class="w-16 h-16 rounded-full object-cover border-2 border-yellow-400 p-1 bg-gray-700">

                                                ${formatStatus(template.status)}
                                            </div>

                                            <h3 class="text-3xl font-extrabold leading-tight mb-4 truncate" title="${template.name}">
                                                ${template.name}
                                            </h3>

                                            <div class="flex items-center space-x-4 text-sm mb-6 mt-2">
                                                <span class="flex items-center">
                                                    <svg class="w-4 h-4 mr-1 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM11 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2h-2zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2h-2z"></path></svg>
                                                    BS: ${template.bootstrap_version}
                                                </span>
                                                <span class="flex items-center">
                                                    <svg class="w-4 h-4 mr-1 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path></svg>
                                                    Dibuat: ${template.created_at}
                                                </span>
                                            </div>

                                            <div class="flex gap-3 justify-end mt-auto pt-4 border-t border-gray-700">
                                                <a href="${editUrl}"
                                                class="flex items-center space-x-1 px-4 py-2 bg-blue-700 !text-white text-sm font-semibold rounded-lg hover:bg-blue-600 transition duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z"></path><path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd"></path></svg>
                                                    <span>Edit</span>
                                                </a>
                                                <button class="ntb-delete-btn flex items-center space-x-1 px-4 py-2 bg-red-700 text-white text-sm font-semibold rounded-lg hover:bg-red-600 transition duration-300 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-opacity-50" data-id="${template.id}">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                                    <span>Hapus</span>
                                                </button>
                                            </div>
                                        </div>
                                    `;
                                    grid.append(card);
                                });
                            } else {
                                grid.html('<div class="col-span-full text-center py-8 text-[#03002C]">Tidak ada template yang ditemukan. Mulai buat template baru! 🚀</div>');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            grid.html('<div class="col-span-full text-center py-8 text-red-400">Gagal memuat data. Silakan coba lagi.</div>');
                        });
                }

                // --- Logika untuk membuka/menutup modal ---
                $('#open-modal-btn').on('click', function() {
                    $('#createTemplateModal').removeClass('hidden').addClass('flex');
                });

                $('#close-modal-btn, #cancel-modal-btn').on('click', function() {
                    $('#createTemplateModal').removeClass('flex').addClass('hidden');
                });

                // --- Logika untuk Upload Ikon (Tetap sama) ---
                $('#upload_icon_button').on('click', () => $('#template_icon_file').click());

                $('#template_icon_file').on('change', function() {
                    if (this.files && this.files[0]) {
                        $('#template_icon').val(this.files[0].name);
                    }
                });

                // --- Logika untuk 'Buat Draft Template' (SEKARANG MENGGUNAKAN FORMDATA) ---
                $('#create-template-form').on('submit', function(e) {
                    e.preventDefault();

                    const $button = $(this).find('button[type="submit"]');
                    const originalButtonText = $button.html();
                    const createApiUrl = '<?php echo esc_url(TIGERROI_PLUGIN_URL . 'api/template_builder/create.php'); ?>';

                    const formData = new FormData();
                    formData.append('name', $('#template_name').val());
                    formData.append('bootstrap_version', $('#bootstrap_version').val());

                    // Menggunakan nama 'icon_file' untuk API PHP
                    if ($('#template_icon_file')[0].files[0]) {
                        formData.append('icon_file', $('#template_icon_file')[0].files[0]);
                    }

                    if (!formData.get('name')) {
                        alert('Nama template tidak boleh kosong.');
                        return;
                    }

                    $button.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Membuat...');
                    $button.prop('disabled', true);

                    fetch(createApiUrl, {
                        method: 'POST',
                        body: formData // Mengirim FormData, bukan JSON. Header Content-Type akan diatur otomatis.
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.data.id) {
                            alert(data.data.message);
                            window.location.href = `<?php echo admin_url('admin.php?page=tigerroi-edit-tb&id='); ?>${data.data.id}`;
                        } else {
                            alert('Gagal! ' + (data.data.message || 'Respons API tidak valid.'));
                            $button.html(originalButtonText).prop('disabled', false);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan. Cek konsol untuk detail.');
                        $button.html(originalButtonText).prop('disabled', false);
                    });
                });

                // --- Logika untuk tombol Hapus per baris ---
                $(document).on('click', '.ntb-delete-btn', function() {
                    if (!confirm('Apakah Anda yakin ingin menghapus template ini?')) {
                        return;
                    }
                    const id = $(this).data('id');
                    fetch(apiUrl + 'delete.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ ids: [id] })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.data.message);
                            loadTemplates(); // Muat ulang data setelah berhasil dihapus
                        } else {
                            alert('Gagal: ' + data.data.message);
                        }
                    });
                });

                // Panggil fungsi untuk memuat data saat halaman pertama kali dibuka
                loadTemplates();
            });
        </script>
    <?php
    });
?>