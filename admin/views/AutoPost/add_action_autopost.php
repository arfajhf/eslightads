<?php
// =========================================================================
// FILE: tigerroi/admin/views/AutoPost/add_action_autopost.php
// FUNGSI: Menangani SEMUA logika frontend untuk halaman Auto Post.
// VERSI: Dirombak untuk proses real-time.
// =========================================================================

// Menambahkan aset khusus untuk halaman ini
add_action('admin_footer', function () {
    $screen = get_current_screen();
    if (get_plugin_page_hookname('tigerroi-auto-post', 'tigerroi') !== $screen->id) {
        return;
    }
?>
    <!-- Aset (CSS/JS) dari CDN -->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css"> -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script> -->
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"> -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/notify/0.4.2/notify.min.js"></script>

    <script type="text/javascript">
        // [PERBAIKAN] Ganti 'const' menjadi 'var' untuk menghindari konflik
        var tigerroi_data = {
            pluginUrl: '<?php echo esc_url(TIGERROI_PLUGIN_URL); ?>', // Pastikan konstanta ini ada
            nonce: '<?php echo wp_create_nonce("tigerroi_autopost_nonce"); ?>'
        };

        jQuery(document).ready(function($) {

            // =========================================================================
            // FUNGSI-FUNGSI BANTU
            // =========================================================================

            function showNotification(message, type) {
                $.notify(message, {
                    className: type,
                    globalPosition: 'bottom right',
                    autoHideDelay: 5000
                });
            }

            // [PERBAIKAN] Fungsi log baru yang terinspirasi dari kode lo
            function appendLog(message, type = 'info') {
                // [PERBAIKAN UTAMA] Sesuaikan ID dengan HTML lo
                const $logContainer = $('#log-output');
                if (!$logContainer.length) return;

                // Jika ini pesan pertama, siapkan kontainer ul
                if ($logContainer.find('ul.list-group').length === 0) {
                    $logContainer.html('<ul class="list-group" style="max-height: 300px; overflow-y: auto;"></ul>');
                }

                const $ul = $logContainer.find('ul.list-group');

                const itemClass = {
                    success: 'list-group-item-success',
                    error: 'list-group-item-danger',
                    info: 'list-group-item-info'
                } [type];

                const logEntry = `<li class="list-group-item ${itemClass}">${message}</li>`;
                $ul.append(logEntry);
                // Auto-scroll ke log terbaru
                $ul.scrollTop($ul[0].scrollHeight);
            }

            function updateSliderLabel(sliderId, labelId, textTemplate) {
                const slider = $('#' + sliderId);
                const label = $('#' + labelId);
                if (!slider.length || !label.length) return;

                function updateText() {
                    const value = slider.val();
                    const newText = textTemplate.replace('{value}', value);
                    label.text(newText);
                }
                slider.on('input', updateText);
                updateText();
            }

            // =========================================================================
            // INISIALISASI & EVENT HANDLER UI
            // =========================================================================

            updateSliderLabel('multi_thread', 'multi_thread_label', 'Multi-thread ({value} thread)');
            updateSliderLabel('upaya_percobaan', 'upaya_percobaan_label', 'Upaya Percobaan ({value}x Upaya Percobaan)');
            updateSliderLabel('delay', 'delay_label', 'Delay ({value} second)');

            $('#add-api-key-link').on('click', function(e) {
                e.preventDefault();
                const newField = `
                    <div class="input-group mt-2">
                        <input type="text" class="form-control" name="kunci_api[]" placeholder="Kunci API">
                        <button class="btn btn-danger remove-api-key" type="button"><i class="fas fa-trash"></i></button>
                    </div>`;
                $('#api-keys-container').append(newField);
            });

            $(document).on('click', '.remove-api-key', function() {
                $(this).closest('.input-group').remove();
            });

            // Logika untuk modal "Generate Keywords"
            const modal = $('#generateKeywordsModal');

            // Event untuk membuka modal
            $('[data-bs-target="#generateKeywordsModal"]').on('click', function() {
                const $apiKeySelector = $('#api_key_selector');
                $apiKeySelector.empty();
                const $apiKeys = $('input[name="kunci_api[]"]');
                if ($apiKeys.length === 0 || $apiKeys.first().val().trim() === '') {
                    $apiKeySelector.append($('<option>', {
                        value: '',
                        text: 'Harap isi Kunci API di halaman utama!'
                    }));
                    $apiKeySelector.prop('disabled', true);
                    $('#generate-keywords-submit').prop('disabled', true);
                } else {
                    $apiKeySelector.prop('disabled', false);
                    $('#generate-keywords-submit').prop('disabled', false);
                    $apiKeys.each(function() {
                        const apiKey = $(this).val().trim();
                        if (apiKey) {
                            const shortKey = apiKey.substring(0, 4) + '...' + apiKey.substring(apiKey.length - 4);
                            $apiKeySelector.append($('<option>', {
                                value: apiKey,
                                text: `Gunakan: ${shortKey}`
                            }));
                        }
                    });
                }
                modal.removeClass('hidden').addClass('flex');
            });

            // Event untuk tombol close dan cancel
            $('[data-bs-dismiss="modal"]').on('click', function() {
                modal.removeClass('flex').addClass('hidden');
            });



            $(document).on('click', '#generate-keywords-submit', function() {
                const total = $('#total_keyword').val();
                const keyword = $('#base_keyword').val();
                const apiKey = $('#api_key_selector').val();
                const modalElement = document.getElementById('generateKeywordsModal');
                const modal = $('#generateKeywordsModal');

                const submitButton = $(this);

                if (!keyword || !apiKey) {
                    showNotification('Harap pilih Kunci API dan masukkan Kata Kunci Dasar.', 'error');
                    return;
                }

                submitButton.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Generating...');

                $.ajax({
                        url: tigerroi_data.pluginUrl + 'api/autoPost/keyword.auto.php',
                        type: 'POST',
                        data: {
                            security: tigerroi_data.nonce,
                            api_key: apiKey,
                            base_keyword: keyword,
                            total_keyword: total,
                            language: $('#bahasa').val() || 'English'
                        },
                        dataType: 'json'
                    })
                    .done(function(response) {
                        const data = response.data || {};
                        const message = data.message;
                        if (response.success && data.keywords) {
                            showNotification(message, 'success');
                            $('#kata_kunci').val(data.keywords);
                            $('#generateKeywordsModal').removeClass('flex').addClass('hidden');
                        } else {
                            showNotification(message || 'Gagal membuat kata kunci.', 'error');
                        }
                    })
                    .fail(function(response) {
                        const msg = response.responseJSON?.data?.message || 'Koneksi ke server gagal saat membuat kata kunci.';
                        showNotification(msg, 'error');
                    })
                    .always(function() {
                        submitButton.prop('disabled', false).html('<i class="fas fa-check"></i> Submit');
                    });
            });
            // =========================================================================
            // HANDLER PENGIRIMAN FORM UTAMA
            // =========================================================================
            // toggle fitur gambar
            $('#fitur_gambar').on('change', function() {
                console.info('Fitur gambar toggled');
                if($('#fitur_gambar').is(':checked')) {
                    // $('#kedalaman_artikel').val('Oasis of knowledge (L4)').prop('disabled', true);
                    console.log('Fitur gambar diaktifkan. Kedalaman artikel akan disetel ke ')
                } else {
                    // $('#kedalaman_artikel').prop('disabled', false);
                    console.log('Fitur gambar dinonaktifkan. Kedalaman artikel dapat diubah.')
                }
            });

            // tonggel fitur tag otomatis
            $('#tag_otomatis').on('change', function() {
                console.info('Fitur tag otomatis toggled');
                if($('#tag_otomatis').is(':checked')) {
                    // $('#kedalaman_artikel').val('Oasis of knowledge (L4)').prop('disabled', true);
                    console.log('Fitur tag otomatis diaktifkan. Kedalaman artikel akan disetel ke ')
                } else {
                    // $('#kedalaman_artikel').prop('disabled', false);
                    console.log('Fitur tag otomatis dinonaktifkan. Kedalaman artikel dapat diubah.')
                }
            });

            $('#validateApiKey').on('click', function() {
                let api_key = $('input[name="kunci_api[]"]').val().trim();
                console.info('your api key:', api_key)
                if (!api_key) {
                    showNotification('Kunci API tidak boleh kosong!.', 'error');
                    return;
                }

                const submitButton = $(this);
                submitButton.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> ');

                $('#log-output').html('<ul class="list-group" style="max-height: 300px; overflow-y: auto;"></ul>');
                appendLog(`Please wait while we confirm your API key.`, 'info');

                $.ajax({
                        url: tigerroi_data.pluginUrl + 'api/autoPost/api-key-validate.php',
                        type: 'POST',
                        data: {
                            security: tigerroi_data.nonce,
                            api_key: api_key,
                        },
                        dataType: 'json'
                    })
                    .done(function(response) {
                        const data = response.data || {};
                        const message = data.message;
                        if (response.success) {
                            appendLog(message, 'success');
                        } else {
                            appendLog(message, 'error');
                        }
                    })
                    .fail(function(response) {
                        const msg = response.responseJSON?.data?.message || 'Koneksi ke server gagal.';
                        appendLog(msg, 'error');
                    })
                    .always(function() {
                        submitButton.prop('disabled', false).html('<i class="fas fa-sync-alt"></i>');
                    });

            })
            $('#autoPostForm').submit(function(e) {
                e.preventDefault();
                const $form = $(this);
                const $submitButton = $form.find('#btn-post');
                const originalButtonHtml = $submitButton.html();

                // 1. Ambil semua data dan validasi
                let keywords = $('#kata_kunci').val().trim().split('\n').filter(k => k.trim() !== '');
                const apiKey = $('input[name="kunci_api[]"]').val().trim();
                if (!apiKey || keywords.length === 0) {
                    showNotification('Kunci API dan Kata Kunci tidak boleh kosong.', 'error');
                    return;
                }

                $submitButton.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Memproses...');
                $('#log-output').html('<ul class="list-group" style="max-height: 300px; overflow-y: auto;"></ul>');

                const maxThreads = parseInt($('#multi_thread').val(), 10) || 1;
                const maxRetries = parseInt($('#upaya_percobaan').val(), 10) || 3;
                let activeThreads = 0;
                let keywordIndex = 0;
                let successCount = 0;
                const totalKeywords = keywords.length;

                appendLog(`Memulai proses dengan <strong>${maxThreads}</strong> thread dan maksimal <strong>${maxRetries}</strong> upaya percobaan.`, 'info');


                function removeKeywordFromTextarea(keywordToRemove) {
                    const currentKeywords = $('#kata_kunci').val().split('\n');
                    const updatedKeywords = currentKeywords.filter(k => k.trim() !== keywordToRemove.trim());
                    $('#kata_kunci').val(updatedKeywords.join('\n'));
                }


                function processKeyword(keyword, index, retryCount = 0) {
                    if (retryCount === 0) {
                        appendLog(`( antrian #${index + 1} ) Memulai: "${keyword}"...`, 'info');
                    }

                    let formData = $form.serializeArray();
                    formData = formData.filter(item => item.name !== 'kata_kunci' && item.name !== 'multi_thread' && item.name !== 'upaya_percobaan');
                    formData.push({ name: 'kata_kunci', value: keyword });
                    formData.push({ name: 'security', value: tigerroi_data.nonce });
                    formData.push({ name: 'fitur_gambar', value: $('#fitur_gambar').is(':checked') ? '1' : '0' });
                    formData.push({ name: 'tag_otomatis', value: $('#tag_otomatis').is(':checked') ? '1' : '0' });
                    formData.push({ name: 'bypass_ai', value: $('input[name="bypass_ai"]:checked').val() });
                    formData.push({ name: 'keyword_index', value: index });

                    $.ajax({
                        url: tigerroi_data.pluginUrl + 'api/autoPost/index.auto.php',
                        type: 'POST',
                        data: $.param(formData),
                        dataType: 'json'
                    })

.done(function(response) {
    if (response && response.success && response.data && response.data.job_id) {
        const jobId = response.data.job_id;
        appendLog(`Job diterima (ID: ${jobId}). Menunggu hasil...`, 'info');

        // poll job status
        // renderedLogs / lastStage: log kini ditulis progresif oleh server, jadi
        // tiap poll hanya boleh merender baris BARU — bukan seluruh array.
        let renderedLogs = 0;
        let lastStage = '';
        (function poll(jobId, attempt = 0) {
            $.ajax({
                url: tigerroi_data.pluginUrl + 'api/autoPost/job_status.auto.php',
                method: 'GET',
                data: { job_id: jobId, security: tigerroi_data.nonce },
                dataType: 'json',
                timeout: 30000
            }).done(function(res) {
                if (res && res.success && res.data) {
                    const job = res.data;
                    // append only log lines we have not shown yet
                    if (Array.isArray(job.logs) && job.logs.length > renderedLogs) {
                        job.logs.slice(renderedLogs).forEach(l => appendLog(l, 'info'));
                        renderedLogs = job.logs.length;
                    }
                    // umumkan perpindahan tahap sekali saja
                    if (job.stage && job.stage !== lastStage && job.status === 'running') {
                        lastStage = job.stage;
                        appendLog(`⏳ [${job.progress || 0}%] ${job.stage_label || job.stage}`, 'info');
                    }
                    if (job.status === 'done') {
                        const final = job.final || {};
                        successCount++;
                        appendLog(final.message || 'Selesai', 'success');
                        // if (final.permalink) {
                        //     appendLog(`<a href="${final.permalink}" target="_blank">${final.permalink}</a>`, 'info');
                        // }
                        removeKeywordFromTextarea(keyword);
                        activeThreads--;
                        launchNextWorker();
                        return;
                    } else if (job.status === 'failed') {
                        const final = job.final || {};
                        const reason = job.stalled
                            ? 'Job berhenti tanpa kabar (stalled) — proses di server kemungkinan dihentikan (timeout/OOM).'
                            : (final.message || job.message || 'Proses gagal');
                        appendLog(reason, 'error');
                        activeThreads--;
                        launchNextWorker();
                        return;
                    } else {
                        // still running -> retry
                        const backoff = Math.min(2000 + attempt * 500, 8000);
                        setTimeout(() => poll(jobId, attempt + 1), backoff);
                    }
                } else {
                    // job not found yet, retry a few times
                    const backoff = Math.min(1000 + attempt * 500, 5000);
                    setTimeout(() => poll(jobId, attempt + 1), backoff);
                }
            }).fail(function() {
                const backoff = Math.min(1000 + attempt * 500, 5000);
                setTimeout(() => poll(jobId, attempt + 1), backoff);
            });
        })(jobId, 0);

    } else {
        // fallback: original behavior if no job_id returned
        if (response.success) {
            successCount++;
            appendLog(response.data?.message, 'success');
            removeKeywordFromTextarea(keyword);
        } else {
            appendLog(response.data?.message || 'Gagal memproses', 'error');
        }
        activeThreads--;
        launchNextWorker();
    }
})

                    .fail(function(jqXHR) {
                        if (retryCount < maxRetries) {
                            const nextAttempt = retryCount + 1;
                            appendLog(`Gagal memproses "${keyword}". Mencoba lagi... (Upaya ke-${nextAttempt})`, 'info');
                            setTimeout(() => {
                                processKeyword(keyword, index, nextAttempt);
                            }, 2000);
                        } else {
                            const errorMsg = jqXHR.responseJSON?.data?.log || `Gagal total memproses "${keyword}" setelah ${maxRetries} upaya.`;
                            appendLog(errorMsg, 'error');
                            activeThreads--;
                            launchNextWorker();
                        }
                    });
                }

                function launchNextWorker() {
                    if (keywordIndex >= totalKeywords && activeThreads === 0) {
                        const finalMessage = `Proses selesai. ${successCount} dari ${totalKeywords} artikel berhasil dibuat.`;
                        showNotification(finalMessage, 'success');
                        appendLog(`<strong>${finalMessage}</strong>`, 'info');
                        $submitButton.prop('disabled', false).html(originalButtonHtml);
                        return;
                    }

                    while (activeThreads < maxThreads && keywordIndex < totalKeywords) {
                        const currentIndex = keywordIndex;
                        const currentKeyword = keywords[currentIndex];

                        keywordIndex++;
                        activeThreads++;

                        const delay = parseInt($('#delay').val(), 10) * 1000;
                        setTimeout(() => {
                            processKeyword(currentKeyword, currentIndex, 0);
                        }, delay * currentIndex);
                    }
                }

                launchNextWorker();
            });
            $('#status_artikel').on('change', function() {
                if ($(this).val() === 'penjadwalan') {
                    $('#penjadwalan').prop('disabled', false);
                } else {
                    $('#penjadwalan').prop('disabled', true);
                }
            });

        });
    </script>
<?php
});

// Mengambil data pengguna untuk dropdown
$users = get_users(['fields' => ['ID', 'display_name']]);

// Mengambil kategori untuk dropdown
$categories = get_categories(['hide_empty' => false]);
?>