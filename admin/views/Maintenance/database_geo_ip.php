<?php
/**
 * eslightads.id Protected Module (AES-256)
 * Copyright (c) eslightads.id
 */
?>
<div class="bg-[#FFFFFF] border border-blue-500 rounded-lg shadow-lg p-6 m-2">
    <span class="text-xl font-semibold mb-4 flex items-center gap-2">
        <span class="dashicons dashicons-database"></span>
        Database GEO IP
    </span>
    <hr class="border-gray-600 mb-6">

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase">
                <tr>
                    <th scope="col" class="px-6 py-3">Nama Database</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3">Fungsi</th>
                    <th scope="col" class="px-6 py-3">Ukuran</th>
                    <th scope="col" class="px-6 py-3">Terakhir Diperbaharui</th>
                    <th scope="col" class="px-6 py-3">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $fileCountry = TIGERROI_PLUGIN_DIR . "/database/GeoIp/country.mmdb";
                    $fileAsn = TIGERROI_PLUGIN_DIR . "/database/GeoIp/asn.mmdb";
                    $fileCountryExists = file_exists($fileCountry);
                    $fileAsnExists = file_exists($fileAsn);
                ?>

                <tr class="border-b border-gray-700 hover:bg-gray-200/50">
                    <td class="px-6 py-4 font-mono">country.mmdb</td>
                    <td class="px-6 py-4">
                        <?php if ($fileCountryExists) : ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500 !text-white">
                                <span class="dashicons dashicons-yes-alt mr-1"></span> Tersedia
                            </span>
                        <?php else : ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500 !text-white">
                                <span class="dashicons dashicons-no-alt mr-1"></span> Tidak Tersedia
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">Country DB</td>
                    <td class="px-6 py-4"><?php if ($fileCountryExists) { echo TigerROI_Helpers::format_bytes(filesize($fileCountry)); } else { echo 'N/A'; } ?></td>
                    <td class="px-6 py-4"><?php if ($fileCountryExists) { echo TigerROI_Helpers::format_last_modified($fileCountry); } else { echo 'N/A'; } ?></td>
                    <td class="px-6 py-4">
                        <?php if ($fileCountryExists) : ?>
                            <button class="update-geo-db-button bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2 px-3 rounded-lg flex items-center gap-1 transition-colors" data-dbname="country">
                                <span class="dashicons dashicons-update-alt"></span> Perbarui
                            </button>
                        <?php endif; ?>
                    </td>
                </tr>

                <tr class="border-b border-gray-700 hover:bg-gray-200/50">
                    <td class="px-6 py-4 font-mono">asn.mmdb</td>
                    <td class="px-6 py-4">
                        <?php if ($fileAsnExists) : ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500 !text-white">
                                <span class="dashicons dashicons-yes-alt mr-1"></span> Tersedia
                            </span>
                        <?php else : ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500 !text-white">
                                <span class="dashicons dashicons-no-alt mr-1"></span> Tidak Tersedia
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">ISP DB, ASN DB</td>
                    <td class="px-6 py-4"><?php if ($fileAsnExists) { echo TigerROI_Helpers::format_bytes(filesize($fileAsn)); } else { echo 'N/A'; } ?></td>
                    <td class="px-6 py-4"><?php if ($fileAsnExists) { echo TigerROI_Helpers::format_last_modified($fileAsn); } else { echo 'N/A'; } ?></td>
                    <td class="px-6 py-4">
                        <?php if ($fileAsnExists) : ?>
                            <button class="update-geo-db-button bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2 px-3 rounded-lg flex items-center gap-1 transition-colors" data-dbname="asn">
                                <span class="dashicons dashicons-update-alt"></span> Perbarui
                            </button>
                        <?php endif; ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>


<script type="text/javascript">
jQuery(document).ready(function ($) {

    // Definisikan variabel AJAX URL dan Nonce langsung menggunakan PHP.
    // Ini menggantikan fungsi wp_localize_script
    const tigerroi_ajax = {
        ajax_url: '<?php echo admin_url( 'admin-ajax.php' ); ?>',
        nonce: '<?php echo wp_create_nonce( 'tigerroi_update_geo_db_nonce' ); ?>'
    };

    // Ketika tombol dengan class .update-geo-db-button di-klik
    $('.update-geo-db-button').on('click', function (e) {
        e.preventDefault(); // Mencegah aksi default

        var $button = $(this);
        var dbName = $button.data('dbname'); // Ambil nama db dari atribut 'data-dbname'

        // Simpan teks/HTML asli tombol
        var originalText = $button.html();

        // Beri feedback visual ke user
        $button.prop('disabled', true).html('<span class="dashicons dashicons-update spin" style="margin-top:4px;"></span> Memperbarui...');

        // Siapkan data untuk dikirim ke backend
        var data = {
            action: 'tigerroi-update-geo-db',     // Nama action AJAX kita
            _ajax_nonce: tigerroi_ajax.nonce, // Nonce keamanan dari variabel di atas
            db_name: dbName                        // Nama database yang mau diupdate
        };

        // Kirim AJAX request
        $.post(tigerroi_ajax.ajax_url, data, function (response) {
            if (response.success) {
                alert(response.data.message);
                location.reload();
            } else {
                alert('ERROR: ' + response.data.message);
                $button.prop('disabled', false).html(originalText);
            }
        }).fail(function() {
            alert('Terjadi kesalahan pada server. Silakan coba lagi.');
            $button.prop('disabled', false).html(originalText);
        });
    });
});
</script>