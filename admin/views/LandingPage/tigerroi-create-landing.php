<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

// =========================================================================
// FILE: tigerroi/admin/views/tigerroi-create-landing.php
// =========================================================================

/**
 * Tampilan untuk halaman admin Buat LP Baru ( Create Landing Page )
 */

add_action('admin_notices', function() {
    $screen = get_current_screen();
    echo '<div class="notice notice-warning is-dismissible"><p>ID Halaman ini adalah: <strong>' . esc_html($screen->id) . '</strong></p></div>';
});

// Menambahkan aset khusus untuk halaman ini
add_action('admin_footer', function () {
    $screen = get_current_screen();
    if ('admin_page_tigerroi-create-landing' !== $screen->id) {
        return;
    }
?>
    <style>
        .ntb-range-slider {
            padding: 10px;
            border: 1px solid #8c8f94;
            border-radius: 4px;
        }
        .ntb-range-slider .slider-track {
            margin: 10px 0;
        }
        .ntb-range-slider .ui-slider {
            background: #e9e9e9;
            border: none;
            height: 6px;
        }
        .ntb-range-slider .ui-slider-range {
            background: #007bff;
        }
        .ntb-range-slider .ui-slider-handle {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #fff;
            border: 2px solid #007bff;
            cursor: pointer;
            top: -6px;
        }
        .ntb-range-slider .slider-inputs {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .ntb-range-slider .range-value-min, .ntb-range-slider .range-value-max {
            width: 60px;
            text-align: center;
        }
        .ntb-range-slider .range-separator {
            font-weight: bold;
        }
        .ntb-form-row .ntb-form-group {
                margin-bottom: 0; /* Hapus margin bawah default */
        }

        .ntb-form-group {
            margin-bottom: 1rem;
        }

        .ntb-form-group label,
        .form-label {
            margin-bottom: 0.5rem;
            display: block;
            font-size: 12px;
            font-weight: 600;
        }

        .select2-container {
            width: 100% !important;
        }
    </style>
    <script>
        jQuery(document).ready(function($) {

            // ===================================================================
            // KODE UNTUK INTERAKSI UI (Slider, Repeater, Toggle, Modal, dll)
            // ===================================================================

            // Inisialisasi Range Sliders
            $(".ntb-range-slider").each(function() {
                const $sliderContainer = $(this);
                const $slider = $sliderContainer.find(".slider-track");
                const $minInput = $sliderContainer.find(".range-value-min");
                const $maxInput = $sliderContainer.find(".range-value-max");
                const minVal = parseInt($minInput.val(), 10);
                const maxVal = parseInt($maxInput.val(), 10);
                const dataMin = parseInt($slider.data('min'), 10);
                const dataMax = parseInt($slider.data('max'), 10);

                $slider.slider({
                    range: true,
                    min: dataMin,
                    max: dataMax,
                    values: [minVal, maxVal],
                    slide: function(event, ui) {
                        $minInput.val(ui.values[0]);
                        $maxInput.val(ui.values[1]);
                    }
                });
            });

            // Sinkronisasi input angka dengan slider
            $('.range-value-min, .range-value-max').on('change', function() {
                const $input = $(this);
                const $sliderContainer = $input.closest('.ntb-range-slider');
                const $slider = $sliderContainer.find('.slider-track');
                let minVal = parseInt($sliderContainer.find('.range-value-min').val(), 10);
                let maxVal = parseInt($sliderContainer.find('.range-value-max').val(), 10);

                if ($input.hasClass('range-value-min') && minVal > maxVal) {
                    minVal = maxVal;
                    $input.val(minVal);
                }
                if ($input.hasClass('range-value-max') && maxVal < minVal) {
                    maxVal = minVal;
                    $input.val(maxVal);
                }

                $slider.slider("values", [minVal, maxVal]);
            });

            // --- START: Logika Tambah/Hapus Input ---
            function addRepeaterField(e) {
                e.preventDefault();
                const $link = $(this);
                const containerId = $link.data('container');
                const $container = $('#' + containerId);
                const fieldName = $link.data('name');
                const placeholder = $link.data('placeholder');
                const acceptType = $link.data('accept');

                const newField = `
                    <div class="input-group flex mt-2">
                        <input type="text" name="${fieldName}[]" class="form-control form-control block w-full p-2 text-gray-900 border rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500" placeholder="${placeholder}">
                        <input type="file" class="ntb-file-input" style="display: none;" accept="${acceptType}">
                        <button class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-1 focus:ring-blue-300 font-medium rounded-l-lg text-sm px-4 py-2 me-1 mb-0 ntb-media-btn" type="button">
                            <span class="dashicons dashicons-cloud-upload"></span>
                        </button>
                        <button class="text-white bg-red-700 hover:bg-red-800 focus:ring-1 focus:ring-red-300 font-medium rounded-r-lg text-sm px-4 py-2 me-0 mb-0 ntb-remove-btn" type="button">
                            <span class="dashicons dashicons-trash"></span>
                        </button>
                    </div>
                `;
                $container.append(newField);
            }

            function removeRepeaterField(e) {
                e.preventDefault();
                $(this).closest('.input-group').remove();
            }

            $('.ntb-add-repeater').on('click', addRepeaterField);
            $(document).on('click', '.ntb-remove-btn', removeRepeaterField);

            // --- END: Logika Tambah/Hapus Input ---

            // --- START: Logika Toggle Advance ---
            $('.ntb-advance-toggle input[type="checkbox"]').on('change', function() {
                const $toggle = $(this);
                const $formGroup = $toggle.closest('.ntb-form-group');
                const $simpleView = $formGroup.find('.ntb-simple-view');
                const $advanceView = $formGroup.find('.ntb-advance-view');

                if ($toggle.is(':checked')) {
                    $simpleView.hide();
                    $advanceView.show();
                } else {
                    $simpleView.show();
                    $advanceView.hide();
                }
            }).change();
            // --- END: Logika Toggle Advance ---

            // --- START: Logika Tombol Upload Media ---
            // Memperbaiki selektor agar lebih spesifik dan berfungsi
            $(document).on('click', '.ntb-media-btn', function(e) {
                e.preventDefault();
                $(this).closest('.input-group').find('.ntb-file-input').click();
            });

            $(document).on('change', '.ntb-file-input', function() {
                const file = this.files[0];
                if (file) {
                    const $textInput = $(this).closest('.input-group').find('.form-control');
                    $textInput.val(file.name);
                }
            });
            // --- END: Logika Tombol Upload Media ---

            // --- START: Logika Tombol Upload Media (BULK) ---
            // Memperbaiki selektor agar lebih spesifik dan berfungsi
            $(document).on('click', '.ntb-bulk-upload-btn', function(e) {
                e.preventDefault();
                $(this).siblings('.ntb-bulk-file-input').click();
            });

            $(document).on('change', '.ntb-bulk-file-input', function() {
                const files = this.files;
                if (files.length > 0) {
                    let fileNames = [];
                    for (let i = 0; i < files.length; i++) {
                        fileNames.push(files[i].name);
                    }
                    const $textarea = $(this).siblings('textarea');
                    $textarea.val(fileNames.join('\n'));
                }
            });
            // --- END: Logika Tombol Upload Media (BULK) ---

            // --- START: Logika Dapatkan URL Artikel dengan Modal ---
                // Perbaikan untuk modal Bootstrap menjadi JS murni dan Tailwind
                const modal = $('#getArticlesModal');
                const getArticlesBtn = $('#ntb-get-articles-btn');
                const submitArticlesBtn = $('#submit-get-articles');
                const articleCountInput = $('#article_count');
                const daftarArtikelTextarea = $('#daftar_artikel');

                // Dapatkan elemen modal dan kontennya
                const modalContent = $('#modal-content');

                // Tambahkan event listener untuk menutup modal saat klik di luar
                modal.on('click', function(event) {
                    // Jika target klik adalah modal itu sendiri, bukan anak-anaknya
                    if (!modalContent.is(event.target) && modalContent.has(event.target).length === 0) {
                        modal.removeClass('flex').addClass('hidden');
                    }
                });

                // Tambahkan event listener untuk tombol tutup
                $('[data-bs-dismiss="modal"]').on('click', function() {
                    modal.removeClass('flex').addClass('hidden');
                });

                // Tambahkan event listener untuk tombol buka modal
                $('#ntb-get-articles-btn').on('click', function(e) {
                    e.preventDefault();
                    modal.removeClass('hidden').addClass('flex');
                });

                // 3. Kirim permintaan AJAX saat tombol di dalam modal diklik
                submitArticlesBtn.on('click', function(e) {
                    e.preventDefault();
                    const originalText = getArticlesBtn.html();
                    const articleCount = articleCountInput.val();

                    // Tutup modal
                    modal.removeClass('flex').addClass('hidden');

                    // Tampilkan status loading
                    getArticlesBtn.html('<span class="spinner is-active" style="float: left; margin-right: 5px;"></span> Memuat...');
                    getArticlesBtn.prop('disabled', true);

                    $.ajax({
                        url: ajaxurl,
                        type: 'POST',
                        data: {
                            action: 'tigerroi_get_published_posts',
                            security: getArticlesBtn.data('nonce'),
                            count: articleCount
                        },
                        success: function(response) {
                            if (response.success) {
                                const urls = response.data.join('\n');
                                daftarArtikelTextarea.val(urls);
                            } else {
                                alert(response.data.message || 'Gagal mengambil data.');
                            }
                        },
                        error: function() {
                            alert('Terjadi kesalahan. Silakan coba lagi.');
                        },
                        complete: function() {
                            // Kembalikan tombol ke keadaan semula
                            getArticlesBtn.html(originalText);
                            getArticlesBtn.prop('disabled', false);
                        }
                    });
                });
            // --- END: Logika Dapatkan URL Artikel ---

            // --- START: Logika Tombol NOS ---
            $('#ntb-nos-btn').on('click', function(e) {
                e.preventDefault();

                $('#auto_refresh').val('auto_safe_ctr').trigger('change');
                // Set Rentang Waktu Refresh Otomatis to 16-20
                $('input[name="ntb_waktu_refresh_max"]').val(20).trigger('change');
                $('input[name="ntb_waktu_refresh_min"]').val(16).trigger('change');

                // Set Rentang Waktu Jeda Video to 0-0
                $('input[name="ntb_jeda_video_min"]').val(0).trigger('change');
                $('input[name="ntb_jeda_video_max"]').val(0).trigger('change');

                // Show visual feedback
                const originalText = $(this).html();
                $(this).html('<span class="dashicons dashicons-saved"></span> NOS Applied!');
                setTimeout(() => {
                    $(this).html(originalText);
                }, 1500);
            });
            // --- END: Logika Tombol NOS ---

            $('#custom-template-builder').select2({
                placeholder: 'Pilih beberapa template',
                allowClear: true
            });

            $('#template').change(function() {
                let template = $(this).val();
                if (template === 'CustomHTML') {
                    $('#custom-template-builder-parent').removeClass('hidden')
                } else {
                    $('#custom-template-builder-parent').addClass('hidden')
                    $('#custom-template-builder').val(null).trigger('change')
                }
            });

            $('select[name="ntb_judul"]').change(function() {
                let value = $(this).val()
                if (value && value === 'auto') {
                    $('#judul_manual').val('')
                    $('#judul_manual').prop('disabled', true)
                }
                if (value && value === 'manual') {
                    $('#judul_manual').val('Watch Now')
                    $('#judul_manual').prop('disabled', false)
                }
            })

            // --- LOGIKA SUBMIT FORM KE API ---
            const $form = $('#ntb-create-lp-form');
            $form.on('submit', function(e) {
                e.preventDefault(); // Mencegah form submit cara lama (reload halaman)

                const $submitButton = $('#ntb-submit-btn');
                const originalButtonText = $submitButton.html();

                let video_urls;
                let universal_image_urls;
                let isBulkVideo = $('#ntb_video_advance').is(':checked');
                let isBulkImage = $('#ntb_gambar_advance').is(':checked');

                if (isBulkVideo) {
                    video_urls = $('textarea[name="ntb_url_video_bulk"]').val();
                    video_urls = video_urls.split('\n').filter(url => url.trim() !== '');
                } else {
                    video_urls = $('input[name="ntb_url_video[]"]').map((_, el) => $(el).val()).get().filter(url => url);
                }

                if (isBulkImage) {
                    universal_image_urls = $('textarea[name="ntb_url_gambar_bulk"]').val();
                    universal_image_urls = universal_image_urls.split('\n').filter(url => url.trim() !== '');
                } else {
                    universal_image_urls = $('input[name="ntb_url_gambar[]"]').map((_, el) => $(el).val()).get().filter(url => url);
                }
                // Tampilkan status loading di tombol
                $submitButton.html('<span class="spinner is-active" style="float: left; margin-top: 4px;"></span> Menyimpan...');
                $submitButton.prop('disabled', true);


                // 1. Kumpulkan semua data dari form
                let custom_template_builder = JSON.stringify($('#custom-template-builder').val() || []);

                const formData = {
                    // Data Umum
                    slug: $('#slug').val(),
                    status: '1', // Default status saat dibuat
                    title: $('#judul_manual').val(),
                    title_option: $('#judul option:selected').val(),
                    template_name: $('#template option:selected').text().trim(),
                    template_file: $('#template').val(), // Mengambil dari atribut 'value' di <option>

                    // Deskripsi & Keywords
                    description_option: $('#deskripsi option:selected').val(),
                    description: $('textarea[name="ntb_deskripsi_manual"]').val() || '',
                    inject_keywords: $('textarea[name="ntb_inject_keywords"]').val(),

                    // Konten & URL
                    post_urls: $('textarea[name="ntb_daftar_artikel"]').val(),
                    video_urls,
                    universal_image_urls,
                    landing_image_urls: '', // Default kosong, bisa diisi jika ada inputnya
                    number_images_displayed: parseInt($('input[name="ntb_jumlah_gambar"]').val(), 10) || 0,

                    // Pengaturan Redirect & Tampilan
                    redirect_post_option: $('#url_pengalihan option:selected').val(),
                    timer_auto_refresh: `${$('input[name="ntb_waktu_refresh_min"]').val()}-${$('input[name="ntb_waktu_refresh_max"]').val()}`,
                    auto_refresh_option: $('#auto_refresh').val(),
                    ctr_threshold_high: $('input[name="ntb_ctr_threshold_high"]').val() || '9.0',
                    ctr_threshold_low: $('input[name="ntb_ctr_threshold_low"]').val() || '5.0',
                    protect_elementor: $('#proteksi_fitur option:selected').val(),
                    referrer_option: $('#kontrol_penujuk option:selected').val(),
                    device_view: $('#tampilan_perangkat option:selected').val(),
                    videos_floating_option: $('#video_melayang option:selected').val(),
                    timer_auto_pause_video: `${$('input[name="ntb_jeda_video_min"]').val()}-${$('input[name="ntb_jeda_video_max"]').val()}`,

                    // Lainnya
                    parameter_key: $('input[name="ntb_param_key"]').val(),
                    parameter_value: $('input[name="ntb_param_value"]').val(),
                    cloaking_url: $('input[name="ntb_cloaking_url"]').val(),
                    custom_html: '', // Default kosong, bisa diisi jika ada inputnya
                    custom_template_builder, // Default '[]'

                    // Field Randomizer (biasanya di-set default)
                    random_template_method: 'random',
                    random_template_file: '[]',
                    random_template_file_afs: '[]',
                    max_refresh: $('input[name="ntb_max_refresh"]').val(),
                };

                console.log('Data yang akan dikirim:', formData);

                // 2. Kirim data ke API menggunakan Fetch
                const apiUrl = '<?php echo esc_url(add_query_arg('security', wp_create_nonce('tigerroi_settings_nonce'), TIGERROI_PLUGIN_URL . 'api/landing_page/create.landing.php')); ?>';

                fetch(apiUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(formData)
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => {
                                throw new Error(err.message || 'Terjadi kesalahan jaringan.');
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        alert('Sukses! ' + data.message);
                        // Arahkan ke halaman utama Landing Page setelah sukses
                        window.location.href = '<?php echo esc_url(admin_url('admin.php?page=tigerroi-landing-page')); ?>';
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Gagal! ' + error.message);
                    })
                    .finally(() => {
                        // Kembalikan tombol ke keadaan semula
                        $submitButton.html(originalButtonText);
                        $submitButton.prop('disabled', false);
                    });
            });
        });
    </script>

    <script>
        jQuery(function($) {
            const slugInput = $('#slug');

            // Pastikan elemen input slug ada
            if (slugInput.length === 0) {
                return;
            }

            // Hanya generate otomatis jika input masih kosong (untuk halaman "Buat Baru")
            if (slugInput.val().trim() !== '') {
                return;
            }

            /**
             * Fungsi baru untuk memeriksa keunikan slug via WordPress AJAX.
             */
            async function isSlugUnique(slug) {
                try {
                    // Siapkan data untuk dikirim
                    const formData = new URLSearchParams();
                    formData.append('action', 'tigerroi_check_slug');
                    formData.append('security', '<?php echo wp_create_nonce("ntb_slug_check_nonce"); ?>');
                    formData.append('slug', slug);

                    // Kirim request ke 'ajaxurl' (variabel global WordPress)
                    const response = await fetch(ajaxurl, {
                        method: 'POST',
                        body: formData
                    });

                    if (!response.ok) {
                        console.error("Network response was not ok for slug check.");
                        return false;
                    }

                    const data = await response.json();

                    // Cek jika AJAX call-nya sendiri sukses, LALU cek data 'unique'
                    return data.success === true && data.data.unique === true;

                } catch (error) {
                    console.error('Error saat memeriksa slug:', error);
                    return false; // Anggap tidak unik jika ada error
                }
            }

            /**
             * Fungsi utama untuk generate dan validasi (tidak berubah)
             */
            async function initializeUniqueSlug() {
                let attempts = 0;
                const maxAttempts = 50;

                slugInput.attr("placeholder", "Membuat slug unik...");

                while (attempts < maxAttempts) {
                    let generatedSlug = Math.random().toString(36).substring(2, 10);

                    let isUnique = await isSlugUnique(generatedSlug);
                    if (isUnique) {
                        console.log(`Slug unik berhasil dibuat: ${generatedSlug}`);
                        slugInput.val(generatedSlug);
                        slugInput.attr("placeholder", "mrSc0li"); // Kembalikan placeholder semula
                        $('#parameter_key').val(getRandomAlphabetForParameter(6))
                        $('#parameter_value').val(getRandomAlphabetForParameter(4))

                        return; // Selesai
                    }
                    attempts++;
                }

                console.error('Gagal membuat slug unik secara otomatis.');
                slugInput.val('gagal-otomatis-' + Date.now());
            }
            function getRandomAlphabetForParameter(length = 4) {
                const letters = 'abcdefghijklmnopqrstuvwxyz';
                let result = '';
                for (let i = 0; i < length; i++) {
                    const randomIndex = Math.floor(Math.random() * letters.length);
                    result += letters[randomIndex];
                }
                return result;
            }
            // Langsung jalankan fungsi utama
            initializeUniqueSlug();
        });
    </script>
<?php
});
?>
<div class="wrap bg-slate-50 text-slate-900 min-h-screen dark:bg-[#020617] dark:text-slate-200 transition-colors duration-300" id="ntb-lp-builder" style="margin: 0px 0px 0px -20px; padding-bottom: 2rem;">

    <!-- Navbar -->
    <?php include TIGERROI_PLUGIN_DIR . "admin/views/Layout/navbar.php"; ?>

    <!-- START: Breadcrumb Kustom -->
    <nav class="flex my-4 mx-5 px-5 py-4 !text-slate-800 dark:!text-slate-300 border border-slate-200/80 dark:border-slate-800/80 rounded-2xl bg-white dark:bg-[#0f172a] shadow-sm transition-colors duration-300" aria-label="Breadcrumb">
        <div class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
            <div aria-current="page">
                <div class="flex items-center">
                    <img src="<?= TIGERROI_PLUGIN_URL . 'assets/images/eslightads-icon.svg';?>" alt="eslightads.id" class="w-5">
                </div>
            </div>
            <div class="inline-flex items-center !text-slate-800 dark:!text-slate-300">
                <svg class="rtl:rotate-180 block w-3 h-3 mx-1 font-bold" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                </svg>
                <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi-landing-page')); ?>" class="inline-flex items-center text-lg font-bold !text-slate-800 dark:!text-slate-200 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                    <svg class="w-6 h-6 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M6 5a2 2 0 0 1 2-2h4.157a2 2 0 0 1 1.656.879L15.249 6H19a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2v-5a3 3 0 0 0-3-3h-3.22l-1.14-1.682A3 3 0 0 0 9.157 6H6V5Z" clip-rule="evenodd"/>
                        <path fill-rule="evenodd" d="M3 9a2 2 0 0 1 2-2h4.157a2 2 0 0 1 1.656.879L12.249 10H3V9Zm0 3v7a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-7H3Z" clip-rule="evenodd"/>
                    </svg>
                    Manajemen
                </a>
            </div>
            <div class="inline-flex items-center !text-slate-800 dark:!text-slate-300">
                <svg class="rtl:rotate-180 block w-3 h-3 mx-1 font-bold" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                </svg>
                <a href="#" class="inline-flex items-center text-lg font-bold !text-indigo-600 dark:!text-indigo-400">
                    <svg class="w-6 h-6 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M5 4a2 2 0 0 0-2 2v1h10.968l-1.9-2.28A2 2 0 0 0 10.532 4H5ZM3 19V9h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Zm9-8.5a1 1 0 0 1 1 1V13h1.5a1 1 0 1 1 0 2H13v1.5a1 1 0 1 1-2 0V15H9.5a1 1 0 1 1 0-2H11v-1.5a1 1 0 0 1 1-1Z" clip-rule="evenodd"/>
                    </svg>
                    Buat LP Baru
                </a>
            </div>
        </div>
    </nav>
    <!-- END: Breadcrumb Kustom -->

    <!-- START: Form Buat LP Baru -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 lg:p-8 mt-4 mx-5 shadow-sm dark:bg-[#0f172a] dark:text-slate-200 dark:border-slate-800/80 transition-colors duration-300">
        <h1 class="text-2xl font-black !text-slate-800 dark:!text-white tracking-tight mb-2">Buat LP Baru</h1>
        <p class="text-sm !text-slate-500 dark:!text-slate-400 mb-6">
            Halaman ini digunakan untuk merakit Landing Page baru beserta payload trafik. Pastikan Anda mengisi semua kolom.<br>
            <span class="inline-block mt-2 bg-amber-100/50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400 text-xs font-bold px-2.5 py-1 rounded-md ring-1 ring-inset ring-amber-500/20">
                Note : Tanda Bintang (*) wajib diisi.
            </span>
        </p>
        <hr class="border-slate-100 dark:border-slate-800/80 mb-6">

        <form method="post" action="" id="ntb-create-lp-form">
            <?php wp_nonce_field('ntb_save_lp_action', 'ntb_save_lp_nonce'); ?>
            <div class="grid grid-cols-1 gap-2 mb-2">
                <div class="ntb-form-group hidden" id="custom-template-builder-parent">
                    <?php
                        global $wpdb;
                        $table_name = $wpdb->prefix. TIGERROI_DB_PREFIX. 'template_builder';
                        $templates = $wpdb->get_results("SELECT id, name FROM $table_name");
                    ?>
                    <label for="custom-template-builder" class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">Custom Template <span class="text-red-600">*</span></label>
                    <select id="custom-template-builder" name="ntb_custom_template_builder" class="bg-slate-50 border border-slate-300 !text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 w-full block p-2.5 dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 dark:focus:ring-indigo-600 transition-colors select2-hidden-accessible" multiple="multiple" data-placeholder="Pilih beberapa template">
                        <?php if ($templates): ?>
                            <?php foreach ($templates as $template): ?>
                                <option value="<?php echo esc_attr($template->id); ?>"><?php echo esc_html($template->name); ?></option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="">No templates available</option>
                        <?php endif; ?>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <!-- Template, URL Pengalihan, Cloaking URL, Kontrol Penujuk, Judul, Judul Manual, Deskripsi, Deskripsi Manual, Tampilan Perangkat, Slug, Parameter, Auto Refresh, Jumlah Gambar Ditampilkan, Video Melayang, Proteksi, Inject-->
                    <div class="grid grid-flow-col grid-rows-8 gap-2">
                        <div>
                            <label for="template" class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">
                                Template <span class="text-red-600">*</span>
                            </label>
                            <select id="template" name="ntb_template" class="bg-slate-50 border border-slate-300 !text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 dark:focus:ring-indigo-600 transition-colors" required>
                                    <option value="UniversalLongScreenshot">Universal (Long screenshot)</option>
                                    <option value="CustomHTML">Custom Template</option>
                                    <option value="FakeHub">FakeHub</option>
                                    <option value="LiveStream">Live Stream</option>
                                    <option value="Netflix">Netflix Home</option>
                                    <option value="NetflixPlayer">Netflix Player</option>
                                    <option value="MoviesHub">MoviesHub</option>
                                    <option value="Movie123">Movie123</option>
                                    <option value="CornHub">CornHub</option>
                                    <option value="Hubtiful">Hubtiful</option>
                                    <option value="SimpleHub">SimpleHub</option>
                                    <option value="YoutubeCloneBootstrap">Youtube Clone (Bootstrap)</option>
                                    <option value="YoutubeCloneMaterialDesign">Youtube Clone (Material Design)</option>
                                    <option value="FikFap">FikFap</option>
                                    <option value="reelsmunkey">Reelsmunkey</option>
                                    <option value="povr">povr</option>
                                    <option value="xvideos">xvideos</option>
                                    <option value="__random__">Random</option>
                                    <option value="__afs__">AFS (AdSense for Search)</option>
                            </select>
                        </div>
                        <div>
                            <label for="url_pengalihan" class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">URL Pengalihan <span class="text-red-600">*</span></label>
                            <select id="url_pengalihan" name="ntb_url_pengalihan" class="bg-slate-50 border border-slate-300 !text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 dark:focus:ring-indigo-600 transition-colors" required>
                                <option value="custom">Gunakan URL dari Daftar Artikel (Acak)</option>
                                <option value="cloaking_url">Gunakan URL Cloaking Utama</option>
                            </select>
                        </div>
                        <div>
                            <label for="cloaking_url" class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">Cloaking URL <span class="text-red-600">*</span></label>
                            <input type="text" id="cloaking_url" name="ntb_cloaking_url" class="bg-slate-50 border border-slate-300 !text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 dark:focus:ring-indigo-600 transition-colors placeholder:text-slate-400" placeholder="https://www.google.com/" autofocus>
                        </div>
                        <div>
                            <label for="kontrol_penujuk" class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">Kontrol Penujuk <span class="text-red-600">*</span></label>
                            <select id="kontrol_penujuk" name="ntb_kontrol_penujuk" class="bg-slate-50 border border-slate-300 !text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 dark:focus:ring-indigo-600 transition-colors" required>
                                <option value="off">Izinkan Semua Trafik</option>
                                <option value="notempty">Hanya Trafik Dengan refferer</option>
                                <option value="fbads">Hanya Facebook Ads</option>
                                <option value="googleads">Hanya Google Ads</option>
                            </select>
                        </div>
                        <div>
                            <label for="judul" class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">Judul <span class="text-red-600">*</span></label>
                            <select id="judul" name="ntb_judul" class="bg-slate-50 border border-slate-300 !text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 dark:focus:ring-indigo-600 transition-colors" required>
                                <option value="auto" selected>Judul Otomatis</option>
                                <option value="manual">Isi Manual (rekomendasi)</option>
                            </select>
                        </div>
                        <div>
                            <label for="judul_manual" class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">Judul Manual</label>
                            <input type="text" id="judul_manual" name="ntb_judul_manual" class="bg-slate-50 border border-slate-300 !text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 dark:focus:ring-indigo-600 transition-colors placeholder:text-slate-400 disabled:opacity-50 disabled:bg-slate-100 dark:disabled:bg-slate-800" placeholder="Watch Now Videos" value="Watch Now Videos">
                        </div>
                        <div>
                            <label for="deskripsi" class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">Deskripsi <span class="text-red-600">*</span></label>
                            <select id="deskripsi" name="ntb_deskripsi" class="bg-slate-50 border border-slate-300 !text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 dark:focus:ring-indigo-600 transition-colors" required>
                                <option value="auto">Deskripsi Otomatis</option>
                                <option value="custom" selected>isi Manual (Rekomendasi)</option>
                            </select>
                        </div>
                        <div>
                            <label for="deskripsi_manual" class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">Deskripsi Manual</label>
                            <textarea id="deskripsi_manual" name="ntb_deskripsi_manual" class="bg-slate-50 border border-slate-300 !text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3 dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 dark:focus:ring-indigo-600 transition-colors placeholder:text-slate-400 disabled:opacity-50 disabled:bg-slate-100 dark:disabled:bg-slate-800" rows="2" placeholder="Tuliskan Deskripsi Manual Disini..."></textarea>
                        </div>
                        <div>
                            <label for="tampilan_perangkat" class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">
                                Tampilan Perangkat <span class="text-red-600">*</span>
                            </label>
                            <select id="tampilan_perangkat" name="ntb_tampilan_perangkat" class="bg-slate-50 border border-slate-300 !text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 dark:focus:ring-indigo-600 transition-colors" required>
                                <option value="semua" >Semua Perangkat (kecuali Bot)</option>
                                <option value="fb_browser">Hanya Browser FB/IG</option>
                                <option value="ponsel" selected>Hanya Ponsel</option>
                                <option value="desktop">Hanya Desktop</option>
                            </select>
                        </div>
                        <div>
                            <label for="slug" class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">Slug <span class="text-red-600">*</span></label>
                            <input type="text" id="slug" name="ntb_slug" class="bg-slate-50 border border-slate-300 !text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 dark:focus:ring-indigo-600 transition-colors placeholder:text-slate-400" placeholder="Membuat slug unik..." required>
                        </div>
                        <div>
                            <label for="parameter" class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">Parameter <span class="text-red-600">*</span></label>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="text" id="parameter_key" name="ntb_param_key" class="bg-slate-50 border border-slate-300 !text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 dark:focus:ring-indigo-600 transition-colors placeholder:text-slate-400" placeholder="target" required>
                                <input type="text" id="parameter_value" name="ntb_param_value" class="bg-slate-50 border border-slate-300 !text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 dark:focus:ring-indigo-600 transition-colors placeholder:text-slate-400" placeholder="200">
                            </div>
                        </div>
                        <div>
                            <label for="auto_refresh" class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">Auto Refresh <span class="text-red-600">*</span></label>
                            <select id="auto_refresh" name="ntb_auto_refresh" class="bg-slate-50 border border-slate-300 !text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 dark:focus:ring-indigo-600 transition-colors" required>
                                <option value="auto_safe_ctr" selected>🛡️ Auto Safe CTR Governor (Rekomendasi: On jika CTR ≥ 9%, Off jika CTR ≤ 5%)</option>
                                <option value="on_load">Manual: Selalu Refresh sesuai rentang waktu</option>
                                <option value="off">Off: Jangan Refresh</option>
                            </select>
                        </div>
                        <div>
                            <label for="jumlah_gambar" class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">Jumlah Gambar Ditampilkan <span class="text-red-600">*</span></label>
                            <input type="number" id="jumlah_gambar" name="ntb_jumlah_gambar" class="bg-slate-50 border border-slate-300 !text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 dark:focus:ring-indigo-600 transition-colors" placeholder="10" value="10" required>
                        </div>
                        <div>
                            <label for="video_melayang" class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">Video Melayang <span class="text-red-600">*</span></label>
                            <select id="video_melayang" name="ntb_video_melayang" class="bg-slate-50 border border-slate-300 !text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 dark:focus:ring-indigo-600 transition-colors" required>
                                <option value="on">On</option>
                                <option value="off">Off</option>
                            </select>
                        </div>
                        <div>
                            <label for="proteksi_fitur" class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">Proteksi inspeksi elemen  <small class="text-[60%] font-medium me-2 px-2.5 py-0.5 rounded-sm bg-red-100 text-red-500 dark:bg-red-500/10 dark:text-red-400"> { Margin of error 1.2% } </small></label>
                            <select id="proteksi_fitur" name="ntb_proteksi_fitur" class="bg-slate-50 border border-slate-300 !text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 dark:focus:ring-indigo-600 transition-colors">
                                <option value="on">Aktifkan (Pause Debugger)</option>
                                <option value="off" selected>Nonaktifkan</option>
                            </select>
                        </div>
                        <div>
                            <label for="inject_keywords" class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">Inject Keywords</label>
                            <textarea id="inject_keywords" name="ntb_inject_keywords" class="bg-slate-50 border border-slate-300 !text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3 dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 dark:focus:ring-indigo-600 transition-colors placeholder:text-slate-400" rows="2" placeholder="Pisahkan dengan koma | keyword1,keyword"></textarea>
                        </div>
                    </div>
                </div>
                <div>
                    <!-- Jeda Video, Refresh Otomatis, URL Video, URL Gambar -->
                    <div>
                        <label class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">Rentang Waktu Jeda Video (0-30 Detik)</label>
                        <div class="ntb-range-slider my-2 ring-1 ring-inset ring-slate-200 dark:ring-slate-700/80 rounded-lg p-2 bg-slate-50/50 dark:bg-slate-800/50">
                            <div class="slider-track" data-min="0" data-max="30"></div>
                            <div class="slider-inputs">
                                <input type="number" name="ntb_jeda_video_min" class="form-control range-value-min bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-700 text-sm dark:text-slate-300 rounded-md" value="10">
                                <span class="range-separator text-slate-400 dark:text-slate-500 flex gap-1 mx-2">
                                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12l4-4m-4 4 4 4"/>
                                    </svg>
                                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4"/>
                                    </svg>
                                </span>
                                <input type="number" name="ntb_jeda_video_max" class="form-control range-value-max bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-700 text-sm dark:text-slate-300 rounded-md" value="15">
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">Rentang Waktu Refresh Otomatis (0-30 Detik)</label>
                        <div class="ntb-range-slider my-2 ring-1 ring-inset ring-slate-200 dark:ring-slate-700/80 rounded-lg p-2 bg-slate-50/50 dark:bg-slate-800/50">
                            <div class="slider-track" data-min="0" data-max="30"></div>
                            <div class="slider-inputs">
                                <input type="number" name="ntb_waktu_refresh_min" class="form-control range-value-min bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-700 text-sm dark:text-slate-300 rounded-md" value="0">
                                <span class="range-separator text-slate-400 dark:text-slate-500 flex gap-1 mx-2">
                                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12l4-4m-4 4 4 4"/>
                                    </svg>
                                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4"/>
                                    </svg>
                                </span>
                                <input type="number" name="ntb_waktu_refresh_max" class="form-control range-value-max bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-700 text-sm dark:text-slate-300 rounded-md" value="0">
                            </div>
                        </div>
                    </div>
                    
                    <?php
                    $cur_sub = $_SERVER['HTTP_HOST'] ?? parse_url(home_url(), PHP_URL_HOST) ?? '';
                    $sub_ctr_data = TigerROI_Helpers::get_subdomain_ctr_status($cur_sub);
                    $sub_ctr_val = number_format(floatval($sub_ctr_data['ctr_percent'] ?? 0), 1);
                    $sub_is_emerg = !empty($sub_ctr_data['is_emergency']);
                    ?>
                    <!-- Kontainer Auto Safe CTR Governor Panel -->
                    <div id="auto-safe-ctr-panel" class="my-4 p-4 bg-slate-50/70 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700 rounded-2xl space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800 dark:text-slate-200 flex items-center gap-1.5">
                                🛡️ Auto Safe CTR Governor
                                <span class="bg-indigo-100 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-300 text-[10px] font-semibold px-2 py-0.5 rounded-full">Rekomendasi</span>
                            </span>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400">Sinkronisasi GAM 1 Jam</span>
                        </div>

                        <!-- Status Badge Realtime Subdomain -->
                        <div class="p-2.5 rounded-xl border flex items-center justify-between text-xs <?= $sub_is_emerg ? 'bg-red-50 dark:bg-red-950/30 border-red-200 dark:border-red-800/50' : 'bg-emerald-50 dark:bg-emerald-950/30 border-emerald-200 dark:border-emerald-800/50' ?>">
                            <span class="text-slate-600 dark:text-slate-300 font-medium">Status CTR GAM Hari Ini:</span>
                            <span class="font-bold <?= $sub_is_emerg ? 'text-red-600 dark:text-red-400' : 'text-emerald-600 dark:text-emerald-400' ?>">
                                <?= $sub_is_emerg ? "🔴 {$sub_ctr_val}% (Emergency: NOS Aktif)" : "🟢 {$sub_ctr_val}% (Aman: Standby)" ?>
                            </span>
                        </div>

                        <!-- Ambang Batas Parameter (Threshold) -->
                        <div class="grid grid-cols-2 gap-3 pt-1">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-700 dark:text-slate-300 mb-1">Nyalakan jika CTR ≥</label>
                                <div class="relative">
                                    <input type="number" step="0.1" name="ntb_ctr_threshold_high" value="9.0" class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-semibold rounded-lg p-2 pr-6 !text-slate-900 dark:!text-slate-200">
                                    <span class="absolute right-2 top-2 text-[11px] text-slate-400 font-bold">%</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-700 dark:text-slate-300 mb-1">Matikan jika CTR ≤</label>
                                <div class="relative">
                                    <input type="number" step="0.1" name="ntb_ctr_threshold_low" value="5.0" class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-semibold rounded-lg p-2 pr-6 !text-slate-900 dark:!text-slate-200">
                                    <span class="absolute right-2 top-2 text-[11px] text-slate-400 font-bold">%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3 mt-6">
                        <button type="button" id="ntb-nos-btn" class="w-full text-white bg-emerald-500 hover:bg-emerald-600 focus:ring-4 focus:ring-emerald-500/30 font-bold rounded-xl text-sm px-5 py-3 focus:outline-none transition-all duration-300 shadow-sm shadow-emerald-500/20 active:translate-y-0.5">
                            NOS KEUN 🚀
                        </button>
                    </div>
                    <div class="mb-4">
                        <label for="max_refresh" class="block mb-2 text-sm font-medium !text-slate-700 dark:!text-slate-300">Maksimal Refresh Otomatis<span class="text-red-600">*</span></label>
                        <input type="number" id="max_refresh" name="ntb_max_refresh" class="bg-slate-50 border border-slate-300 !text-slate-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 dark:focus:ring-indigo-600 transition-colors" placeholder="3" value="3" required>
                    </div>
                    <div class="ntb-form-group bg-slate-50/50 dark:bg-slate-800/20 p-4 rounded-xl border border-slate-200 dark:border-slate-700/80 mb-4">
                        <label class="block mb-3 text-sm font-semibold !text-slate-800 dark:!text-slate-200">Konfigurasi URL Video</label>
                        <div class="ntb-simple-view">
                            <div id="ntb-video-urls-container" class="space-y-2">
                                <div class="input-group flex rounded-xl shadow-sm">
                                    <input type="text" name="ntb_url_video[]" class="form-control block w-full p-2.5 !text-slate-900 border border-slate-300 rounded-l-xl bg-white dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 text-sm focus:ring-indigo-500 focus:border-indigo-500 transition-colors" placeholder="https://example.com/video.mp4">
                                    <input type="file" class="ntb-file-input" style="display: none;" accept="video/*">
                                    <button class="text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-500/30 font-medium rounded-r-xl text-sm px-5 py-2.5 m-0 transition-colors ntb-media-btn" type="button">
                                        <span class="dashicons dashicons-cloud-upload"></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="ntb-advance-view" style="display: none;">
                            <button class="w-full text-indigo-700 bg-indigo-50 hover:bg-indigo-100 hover:text-indigo-800 dark:bg-indigo-500/10 dark:text-indigo-400 dark:hover:bg-indigo-500/20 font-semibold rounded-xl text-sm px-5 py-3 focus:outline-none mb-3 transition-colors ntb-bulk-upload-btn border border-indigo-200 dark:border-indigo-500/20 dashed" type="button"><span class="dashicons dashicons-cloud-upload mr-2"></span> Upload Video Massal</button>
                            <input type="file" class="ntb-bulk-file-input" style="display: none;" accept="video/*" multiple>
                            <textarea name="ntb_url_video_bulk" class="form-control block w-full p-3 !text-slate-900 border border-slate-300 rounded-xl bg-white dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 text-sm focus:ring-indigo-500 focus:border-indigo-500 transition-colors" rows="4" placeholder="Contoh:&#10;https://example.com/video.mp4&#10;https://example.com/video2.mp4"></textarea>
                        </div>

                        <div class="ntb-field-footer mt-4 px-1 flex flex-wrap gap-3 justify-between items-center border-t border-slate-200 dark:border-slate-700 pt-3">
                            <a href="#" class="ntb-add-repeater text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 font-medium text-sm transition-colors flex items-center gap-1" data-container="ntb-video-urls-container" data-name="ntb_url_video" data-placeholder="https://example.com/video.mp4" data-accept="video/*">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg> 
                                Tambah Video
                            </a>
                            <div class="ntb-advance-toggle flex items-center space-x-2 text-sm font-medium !text-slate-600 dark:!text-slate-400">
                                <span class="">Mode Advance</span>
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="checkbox" value="" class="sr-only peer" name="ntb_video_advance" id="ntb_video_advance" checked>
                                    <div class="relative w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-indigo-600"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="ntb-form-group bg-slate-50/50 dark:bg-slate-800/20 p-4 rounded-xl border border-slate-200 dark:border-slate-700/80">
                        <label class="block mb-3 text-sm font-semibold !text-slate-800 dark:!text-slate-200">Konfigurasi URL Gambar <a href="#" class="sample-link ml-2 text-xs font-normal text-indigo-600 dark:text-indigo-400 underlne hover:underline">(Lihat Sample)</a></label>
                        <div class="ntb-simple-view">
                            <div id="ntb-image-urls-container" class="space-y-2">
                                <div class="input-group flex rounded-xl shadow-sm">
                                    <input type="text" name="ntb_url_gambar[]" class="form-control block w-full p-2.5 !text-slate-900 border border-slate-300 rounded-l-xl bg-white dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 text-sm focus:ring-indigo-500 focus:border-indigo-500 transition-colors" placeholder="https://example.com/image.jpg">
                                    <input type="file" class="ntb-file-input" style="display: none;" accept="image/*">
                                    <button class="text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-500/30 font-medium rounded-r-xl text-sm px-5 py-2.5 m-0 transition-colors ntb-media-btn" type="button">
                                        <span class="dashicons dashicons-cloud-upload"></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="ntb-advance-view" style="display: none;">
                            <button class="w-full text-indigo-700 bg-indigo-50 hover:bg-indigo-100 hover:text-indigo-800 dark:bg-indigo-500/10 dark:text-indigo-400 dark:hover:bg-indigo-500/20 font-semibold rounded-xl text-sm px-5 py-3 focus:outline-none mb-3 transition-colors ntb-bulk-upload-btn border border-indigo-200 dark:border-indigo-500/20 dashed" type="button"><span class="dashicons dashicons-cloud-upload mr-2"></span> Upload Image Massal</button>
                            <input type="file" class="ntb-bulk-file-input" style="display: none;" accept="image/*" multiple>
                            <textarea name="ntb_url_gambar_bulk" class="form-control block w-full p-3 !text-slate-900 border border-slate-300 rounded-xl bg-white dark:bg-slate-900 dark:border-slate-700 dark:!text-slate-300 text-sm focus:ring-indigo-500 focus:border-indigo-500 transition-colors" rows="4" placeholder="Contoh:&#10;https://example.com/image1.jpg&#10;https://example.com/image2.jpg"></textarea>
                        </div>
                        <div class="ntb-field-footer mt-4 px-1 flex flex-wrap gap-3 justify-between items-center border-t border-slate-200 dark:border-slate-700 pt-3">
                            <a href="#" class="ntb-add-repeater text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 font-medium text-sm transition-colors flex items-center gap-1" data-container="ntb-image-urls-container" data-name="ntb_url_gambar" data-placeholder="https://example.com/image.jpg" data-accept="image/*">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Tambah Gambar
                            </a>
                            <div class="ntb-advance-toggle flex items-center space-x-2 text-sm font-medium !text-slate-600 dark:!text-slate-400">
                                <span>Mode Advance</span>
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="checkbox" value="" class="sr-only peer" name="ntb_gambar_advance" id="ntb_gambar_advance" checked>
                                    <div class="relative w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-indigo-600"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-2 mt-8 mb-4">
                <div class="ntb-form-group bg-slate-50 border border-slate-200 dark:bg-slate-900 dark:border-slate-800 p-5 rounded-xl">
                    <div class="ntb-field-header flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
                        <label for="daftar_artikel" class="text-sm font-semibold !text-slate-800 dark:!text-slate-200">Daftar URL Artikel <span class="text-red-600">*</span></label>
                        <div class="flex flex-wrap gap-2">
                            <button id="ntb-get-articles-btn" class="inline-flex items-center font-bold focus:outline-none text-white bg-amber-500 hover:bg-amber-600 focus:ring-4 focus:ring-amber-500/30 rounded-lg text-sm px-4 py-2 transition-colors ntb-header-btn shadow-sm" type="button" data-nonce="<?php echo wp_create_nonce('ntb_get_articles_nonce'); ?>">
                                <span class="dashicons dashicons-admin-links mr-1"></span> Dapatkan URL Artikel
                            </button>
                            <button class="inline-flex items-center font-bold focus:outline-none text-indigo-600 bg-indigo-50 hover:bg-indigo-100 dark:text-indigo-400 dark:bg-indigo-500/10 dark:hover:bg-indigo-500/20 focus:ring-4 focus:ring-indigo-500/20 rounded-lg text-sm px-4 py-2 transition-colors ntb-header-btn border border-indigo-200 dark:border-indigo-800/50" type="button">
                                <span class="dashicons dashicons-search mr-1"></span> Dapatkan Link SEO
                            </button>
                        </div>
                    </div>
                    <textarea id="daftar_artikel" name="ntb_daftar_artikel" class="form-control block w-full p-4 !text-slate-900 border border-slate-300 rounded-xl bg-white dark:bg-[#0f172a] dark:border-slate-700 dark:!text-slate-300 text-sm focus:ring-indigo-500 focus:border-indigo-500 transition-colors shadow-inner" rows="6" placeholder="Klik tombol 'Dapatkan URL Artikel' untuk mengisi otomatis..."></textarea>
                </div>
            </div>
            <hr class="border-slate-100 dark:border-slate-800/80 my-6">
            <div class="ntb-form-footer mb-2 mt-6 flex justify-end gap-3">
                <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi-landing-page')); ?>" class="bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 font-bold py-2.5 px-5 rounded-xl flex items-center gap-2 transition-colors shadow-sm">
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m17 16-4-4 4-4m-6 8-4-4 4-4"/>
                    </svg>
                    Batal
                </a>
                <button type="submit" id="ntb-submit-btn" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl flex items-center gap-2 transition-transform transform active:scale-95 shadow-md shadow-indigo-600/20">
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 7V2.221a2 2 0 0 0-.5.365L4.586 6.5a2 2 0 0 0-.365.5H9Z"/>
                        <path fill-rule="evenodd" d="M11 7V2h7a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Zm4.707 5.707a1 1 0 0 0-1.414-1.414L11 14.586l-1.293-1.293a1 1 0 0 0-1.414 1.414l2 2a1 1 0 0 0 1.414 0l4-4Z" clip-rule="evenodd"/>
                    </svg>
                    Simpan Landing Page
                </button>
            </div>
        </form>
    </div>
    <?php include "getArticlesModalLabel.php"; ?>
</div>
<?php
    // Memuat file CSS kustom untuk halaman ini
    include TIGERROI_PLUGIN_DIR . "admin/views/Layout/footer.php";
?>

<script> 
document.addEventListener('DOMContentLoaded', () => {
    const defaultVideos = document.querySelector('textarea[name="ntb_url_video_bulk"]');
    const defaultImages = document.querySelector('textarea[name="ntb_url_gambar_bulk"]');

    defaultVideos.value = Array.from({ length: 51 }, (_, index) => `https://tiktokmodapk.net/WEBM/vid${index + 1}.mp4`).join('\n');
    defaultImages.value = Array.from({ length: 33 }, (_, index) => `https://asset.tigerroi.com/pict/pct${index + 1}.webp`).join('\n');
});
</script>