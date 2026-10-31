<?php
// =========================================================================
// FILE: tigerroi/admin/views/tigerroi-maintenance.php
// FUNGSI: Menampilkan dan mengelola halaman maintenance.
// =========================================================================

// Memasukkan file yang berisi logika untuk maintenance
include "add_action_maintenance.php";
$plugin = TigerROI_Helpers::get_settings();
$plugin_name  = $plugin['plugin_name'] ?? 'eslightads.id';
?>
<div class="wrap pb-2 bg-[#c6cbf7]" id="ntb-lp-builder" style="margin: 0px 0px 0px -20px;">
    <?php include TIGERROI_PLUGIN_DIR . "admin/views/Layout/navbar.php"; ?>

    <nav class="flex m-2 px-5 py-3 text-[#03002C] border border-blue-500 rounded-lg bg-[#FFFFFF]" aria-label="Breadcrumb">
        <div class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
            <div aria-current="page">
                <div class="flex items-center">
                    <img src="<?= TIGERROI_PLUGIN_URL . 'assets/images/eslightads-icon.svg';?>" alt="eslightads.id" class="w-5">
                </div>
            </div>
            <div class="inline-flex items-center text-[#03002C]">
                <svg class="rtl:rotate-180 block w-3 h-3 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                </svg>
                <a href="<?php echo esc_url(admin_url('admin.php?page=tigerroi')); ?>" class="inline-flex items-center text-lg font-medium !text-[#03002C]">
                    <svg class="w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M11.293 3.293a1 1 0 0 1 1.414 0l6 6 2 2a1 1 0 0 1-1.414 1.414L19 12.414V19a2 2 0 0 1-2 2h-3a1 1 0 0 1-1-1v-3h-2v3a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2v-6.586l-.293.293a1 1 0 0 1-1.414-1.414l2-2 6-6Z" clip-rule="evenodd"/>
                    </svg>
                    Beranda
                </a>
            </div>
            <div class="inline-flex items-center text-[#03002C]">
                <svg class="rtl:rotate-180 block w-3 h-3 mx-1 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                </svg>
                <a href="#" class="inline-flex items-center text-lg font-medium !text-[#03002C]">
                     <svg class="w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 7.205c4.418 0 8-1.165 8-2.602C20 3.165 16.418 2 12 2S4 3.165 4 4.603c0 1.437 3.582 2.602 8 2.602ZM12 22c4.963 0 8-1.686 8-2.603v-4.404c-.052.032-.112.06-.165.09a7.75 7.75 0 0 1-.745.387c-.193.088-.394.173-.6.253-.063.024-.124.05-.189.073a18.934 18.934 0 0 1-6.3.998c-2.135.027-4.26-.31-6.3-.998-.065-.024-.126-.05-.189-.073a10.143 10.143 0 0 1-.852-.373 7.75 7.75 0 0 1-.493-.267c-.053-.03-.113-.058-.165-.09v4.404C4 20.315 7.037 22 12 22Zm7.09-13.928a9.91 9.91 0 0 1-.6.253c-.063.025-.124.05-.189.074a18.935 18.935 0 0 1-6.3.998c-2.135.027-4.26-.31-6.3-.998-.065-.024-.126-.05-.189-.074a10.163 10.163 0 0 1-.852-.372 7.816 7.816 0 0 1-.493-.268c-.055-.03-.115-.058-.167-.09V12c0 .917 3.037 2.603 8 2.603s8-1.686 8-2.603V7.596c-.052.031-.112.059-.165.09a7.816 7.816 0 0 1-.745.386Z"/>
                    </svg>
                    Maintenance
                </a>
            </div>
        </div>
    </nav>
    <div class="bg-[#FFFFFF] border border-blue-500 rounded-lg shadow-lg p-6 m-2">
        <?php include "database_geo_ip.php"; ?>

        <?php include "pemeliharaan_tabel.php"; ?>

        <?php include "tes_geo_ip.php"; ?>
    </div>
</div>

<?php
    // Memuat stylesheet global (jika masih diperlukan)
    // include TIGERROI_PLUGIN_DIR . "admin/views/Layout/stylesheets.php";
    include TIGERROI_PLUGIN_DIR . "admin/views/Layout/footer.php";
?>