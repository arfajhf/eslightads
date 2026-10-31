<?php
    $current_ip = TigerROI_Helpers::getRealIpAddr();
    $current_user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
?>

<div class="bg-[#FFFFFF] border border-blue-500 rounded-lg shadow-lg p-6 m-2">
    <span class="text-xl font-semibold mb-4 flex items-center gap-2">
        <span class="dashicons dashicons-location"></span>
        Tes GEO IP
    </span>
    <hr class="border-gray-600 mb-6">

    <form id="ntb-geoip-form" class="space-y-4 md:space-y-0 md:flex md:items-end md:gap-4">
        <div class="flex-1">
            <label for="ip_address" class="block text-sm font-medium mb-1">IP Address</label>
            <input type="text" id="ip_address" name="ip_address" class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-500 focus:outline-none" value="<?= esc_attr($current_ip); ?>">
        </div>

        <div class="flex-grow-[2]">
            <label for="user_agent" class="block text-sm font-medium mb-1">User Agent</label>
            <input type="text" id="user_agent" name="user_agent" class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-4 py-2 focus:ring-2 focus:ring-yellow-500 focus:outline-none" value="<?= esc_attr($current_user_agent); ?>">
        </div>

        <div>
            <button type="submit" class="w-full md:w-auto bg-[#2C7DFB] hover:bg-[#5191f5] text-white font-bold py-2 px-6 rounded-lg flex items-center justify-center gap-2 transition-colors">
                <span class="dashicons dashicons-search"></span> Tes Sekarang
            </button>
        </div>
    </form>

    <div id="ntb-geo-ip-results" class="mt-6 border-t border-blue-500 pt-6" style="display: none;">
        <div class="rounded-lg p-4 mb-6 flex flex-wrap gap-x-6 gap-y-2 text-sm">
            <p><strong>Negara:</strong> <span class="country font-mono">-</span></p>
            <p><strong>ISP:</strong> <span class="isp font-mono">-</span></p>
            <p><strong>OS:</strong> <span class="os font-mono">-</span></p>
            <p><strong>Browser:</strong> <span class="browser font-mono">-</span></p>
            <p><strong>Perangkat:</strong> <span class="device font-mono">-</span></p>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <h4 class="text-lg font-semibold !text-white mb-2 flex items-center gap-2"><span class="dashicons dashicons-location-alt"></span> Database GEO</h4>
                <div id="geo-editor-container" class="rounded-lg overflow-hidden" style="height: 300px; border: 1px solid #4a5568;"></div>
            </div>

            <div>
                <h4 class="text-lg font-semibold !text-white mb-2 flex items-center gap-2"><span class="dashicons dashicons-desktop"></span> Info Perangkat</h4>
                <div id="device-editor-container" class="rounded-lg overflow-hidden" style="height: 300px; border: 1px solid #4a5568;"></div>
            </div>
        </div>
    </div>

    <div id="ntb-loading-indicator" style="display: none;" class="text-center py-10">
        <span class="spinner is-active"></span>
        <p class="text-gray-400 mt-2">Memproses...</p>
    </div>
</div>

<script type="text/javascript">
jQuery(document).ready(function ($) {
    // === BAGIAN BARU: INISIALISASI MONACO EDITOR ===
    var geoEditor = null;
    var deviceEditor = null;

    // Tunggu sampai monaco-editor siap (kita tambahkan class 'monaco-editor-ready' di PHP)
    // Cara yang lebih kokoh adalah dengan interval check
    var monacoReadyCheck = setInterval(function () {
        if (typeof monaco !== 'undefined') {
            clearInterval(monacoReadyCheck); // Hentikan pengecekan

            // Inisialisasi editor untuk GEO
            geoEditor = monaco.editor.create(document.getElementById('geo-editor-container'), {
                value: '{\n    "message": "Hasil GEO akan ditampilkan di sini setelah tes dijalankan."\n}',
                language: 'json',
                theme: 'vs-dark', // Ganti ke 'vs' untuk tema terang
                readOnly: true,
                automaticLayout: true, // Agar responsif
                minimap: { enabled: false } // Sembunyikan minimap
            });

            // Inisialisasi editor untuk Device Info
            deviceEditor = monaco.editor.create(document.getElementById('device-editor-container'), {
                value: '{\n    "message": "Info Perangkat akan ditampilkan di sini setelah tes dijalankan."\n}',
                language: 'json',
                theme: 'vs-dark',
                readOnly: true,
                automaticLayout: true,
                minimap: { enabled: false }
            });
        }
    }, 100); // Cek setiap 100ms

    // === KODE AJAX LAMA DENGAN SEDIKIT MODIFIKASI ===
    const geoip_ajax = {
        ajax_url: '<?php echo admin_url( 'admin-ajax.php' ); ?>',
        nonce: '<?php echo wp_create_nonce( 'ntb_geoip_test_nonce' ); ?>'
    };

    $('#ntb-geoip-form').on('submit', function (e) {
        e.preventDefault();

        var $form = $(this);
        var $resultsWrapper = $('#ntb-geo-ip-results');
        var $loadingIndicator = $('#ntb-loading-indicator');
        var $submitButton = $form.find('button[type="submit"]');

        $loadingIndicator.show();
        $resultsWrapper.hide();
        $submitButton.prop('disabled', true);

        var formData = {
            action: 'tigerroi-test-geo-ip',
            _ajax_nonce: geoip_ajax.nonce,
            ip_address: $('#ip_address').val(),
            user_agent: $('#user_agent').val()
        };

        $.post(geoip_ajax.ajax_url, formData, function(response) {
            if (response.success) {
                // === PERUBAHAN UTAMA: ISI EDITOR, BUKAN <pre> ===
                var formattedGeoJson = JSON.stringify(response.data.geoData, null, 2);
                var formattedDeviceInfo = JSON.stringify(response.data.deviceInfo, null, 2);

                // Gunakan API monaco .setValue() untuk update konten
                if (geoEditor) {
                    geoEditor.setValue(formattedGeoJson);
                }
                if (deviceEditor) {
                    deviceEditor.setValue(formattedDeviceInfo);
                }
                // === AKHIR PERUBAHAN ===

                var geoData = response.data.geoData;
                var deviceInfo = response.data.deviceInfo;
                $resultsWrapper.find('.country').text(geoData.country?.country_name || 'N/A');
                $resultsWrapper.find('.isp').text(geoData.asn?.name || 'N/A');
                $resultsWrapper.find('.os').text(deviceInfo.os?.name || 'N/A');
                $resultsWrapper.find('.browser').text(deviceInfo.client?.name || 'N/A');
                $resultsWrapper.find('.device').text(deviceInfo.device || 'N/A');

                $resultsWrapper.show();
            } else {
                alert('ERROR: ' + response.data.message);
            }
        }).fail(function() {
            alert('Terjadi kesalahan pada server. Silakan coba lagi.');
        }).always(function() {
            $loadingIndicator.hide();
            $submitButton.prop('disabled', false);
        });
    });
});
</script>