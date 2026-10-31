<?php
// =========================================================================
// FILE: tigerroi/admin/views/Laporan/tigerroi-laporan-blacklist.php
// FUNGSI: Menampilkan laporan IP Blacklist dengan filter dan statistik
// =========================================================================

// Check license - redirect to license page if inactive
if (!TigerROI_Helpers::is_license_active()) {
    wp_safe_redirect(admin_url('admin.php?page=tigerroi-lisensi'));
    exit;
}

// Memuat logika dan persiapan variabel
include "add_action_laporan_blacklist.php";
$plugin = TigerROI_Helpers::get_settings();
$plugin_name  = $plugin['plugin_name'] ?? 'eslightads.id';
?>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<div class="wrap bg-slate-50 text-slate-900 min-h-screen dark:bg-[#020617] dark:text-slate-200 transition-colors duration-300" id="ntb-lp-builder" style="margin: 0px 0px 0px -20px; padding-bottom: 2rem;">
    <?php include TIGERROI_PLUGIN_DIR . "admin/views/Layout/navbar.php"; ?>

    <!-- Main Content Panel -->
    <div class="bg-white text-slate-800 border-2 border-slate-200/60 rounded-2xl p-6 lg:p-8 mt-4 mx-5 lg:mx-auto max-w-[1400px] w-full shadow-sm dark:bg-[#0f172a] dark:text-slate-200 dark:border-slate-800/80 transition-colors duration-300 space-y-8">
        <!-- START: Hero Header -->
        <div class="flex items-center justify-between gap-5 pb-6 border-b border-slate-100 dark:border-slate-800/80">
            <div class="flex items-center gap-5">
                <div class="flex-shrink-0 w-16 h-16 rounded-2xl shadow-lg flex items-center justify-center ring-4 ring-rose-50 dark:ring-rose-900/30" style="background: linear-gradient(135deg, #e11d48, #9f1239);">
                    <svg class="w-8 h-8 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M9 7V2.221a2 2 0 0 0-.5.365L4.586 6.5a2 2 0 0 0-.365.5H9Zm2 0V2h7a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Zm-1 9a1 1 0 1 0-2 0v2a1 1 0 1 0 2 0v-2Zm2-5a1 1 0 0 1 1 1v6a1 1 0 1 1-2 0v-6a1 1 0 0 1 1-1Zm4 4a1 1 0 1 0-2 0v3a1 1 0 1 0 2 0v-3Z" clip-rule="evenodd"/></svg>
                </div>
                <div>
                    <h1 class="text-3xl lg:text-4xl font-extrabold text-slate-800 dark:text-white tracking-tight mb-1">Laporan Blacklist IP</h1>
                    <p class="text-slate-500 dark:text-slate-400 text-base">Pantau dan kelola riwayat pemblokiran alamat IP di dalam situs Anda.</p>
                </div>
            </div>
            <button id="btn-sync-blacklist" class="flex-shrink-0 bg-amber-500 hover:bg-amber-600 text-white font-semibold py-2 px-5 rounded-xl flex items-center gap-2 shadow transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Sync dari Log
            </button>
        </div>
        <!-- END: Hero Header -->

        <!-- STATISTIK CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5">
            <?php foreach ($stat_cards as $card): ?>
                <div class="rounded-2xl p-6 shadow-sm hover:-translate-y-1 transition-transform duration-300 <?= esc_attr($card['color_class']);?> relative overflow-hidden group">
                    <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity transform translate-x-4 -translate-y-4 scale-150 pointer-events-none text-current">
                        <?= $card['svg']; ?>
                    </div>
                    <div class="flex items-start justify-between relative z-10">
                        <div>
                            <p class="text-xs font-bold opacity-70 uppercase tracking-widest mb-1"><?php echo esc_html($card['label']); ?></p>
                            <h3 class="text-3xl lg:text-4xl font-black tracking-tight"><?php echo esc_html($card['value']); ?></h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 <?= esc_attr($card['icon_class'] ?? 'bg-slate-100 dark:bg-slate-800'); ?>">
                            <?= $card['svg']; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- FILTER SECTION -->
        <!-- FILTER SECTION -->
        <div class="bg-slate-50 border border-slate-200 dark:bg-slate-800/40 dark:border-slate-700/50 rounded-2xl p-6 lg:p-8 shadow-inner">
            <span class="text-xl font-bold mb-6 flex items-center gap-2 text-slate-800 dark:text-white"><svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg> Filter Laporan</span>
            <form action="" method="post">
                <div class="flex flex-wrap items-end gap-5">
                    <div class="flex-1 min-w-[150px]">
                        <label for="statusF" class="block text-sm font-semibold text-slate-800 dark:text-white mb-2">Status</label>
                        <select class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all dark:bg-[#0f172a] dark:border-slate-600 dark:text-slate-200 dark:focus:ring-indigo-500 shadow-sm font-medium" id="statusF" name="statusf">
                            <option value="all" selected>Semua Status</option>
                            <option value="active">Aktif</option>
                            <option value="inactive">Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="flex-1 min-w-[150px]">
                        <label for="reasonF" class="block text-sm font-semibold text-slate-800 dark:text-white mb-2">Alasan</label>
                        <select class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all dark:bg-[#0f172a] dark:border-slate-600 dark:text-slate-200 dark:focus:ring-indigo-500 shadow-sm font-medium" id="reasonF" name="reasonf">
                            <option value="all" selected>Semua Alasan</option>
                            <option value="ASN blocked">ASN Blocked</option>
                            <option value="Manual">Manual</option>
                            <option value="Other">Lainnya</option>
                        </select>
                    </div>
                    <div class="flex-1 min-w-[220px]">
                        <label for="daterange" class="block text-sm font-semibold text-slate-800 dark:text-white mb-2">Rentang Tanggal</label>
                        <div class="relative">
                            <input type="text" id="daterange" style="padding-left: 3rem;" class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl pr-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all dark:bg-[#0f172a] dark:border-slate-600 dark:text-slate-200 dark:focus:ring-indigo-500 shadow-sm font-medium" name="daterange">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-3 w-full xl:w-auto mt-2 xl:mt-0">
                        <button class="flex-1 xl:flex-none bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 px-6 rounded-xl flex items-center justify-center gap-2 transition-all shadow-sm focus:ring-4 focus:ring-indigo-300 dark:focus:ring-indigo-800" name="apply" aria-label="Terapkan Filter">
                           <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg> Terapkan
                        </button>
                        <button class="flex-1 xl:flex-none bg-white text-slate-700 hover:bg-slate-100 border border-slate-300 dark:bg-slate-700 dark:text-slate-200 dark:hover:bg-slate-600 dark:border-slate-600 font-medium py-2.5 px-6 rounded-xl flex items-center justify-center gap-2 transition-all shadow-sm focus:ring-4 focus:ring-slate-200 dark:focus:ring-slate-800" name="reset" type="button" onclick="location.href='<?php echo admin_url('admin.php?page=tigerroi-blacklist'); ?>'">
                           <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg> Reset
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- DATA TABLE -->
        <!-- DATA TABLE -->
        <div class="bg-white border border-slate-200 dark:bg-[#1e293b] dark:border-slate-700/80 rounded-2xl shadow-sm overflow-hidden p-6 lg:p-8">
            <span class="text-xl font-bold mb-6 flex items-center gap-2 text-slate-800 dark:text-white"><svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg> Data Blacklist IP</span>
            <div class="overflow-x-auto custom-scrollbar">
                <table id="blacklist-table" class="display compact w-full text-sm text-left text-slate-600 dark:text-slate-300" style="width:100%">
                    <thead class="text-xs text-slate-700 uppercase bg-slate-50 dark:bg-slate-800/50 dark:text-slate-300 border-b border-slate-200 dark:border-slate-700">
                        <tr>
                            <th class="px-4 py-3 rounded-tl-lg font-bold">ID</th>
                            <th class="px-4 py-3 font-bold">Alamat IP</th>
                            <th class="px-4 py-3 font-bold">Alasan</th>
                            <th class="px-4 py-3 font-bold">Status</th>
                            <th class="px-4 py-3 font-bold">Tanggal Ditambahkan</th>
                            <th class="px-4 py-3 rounded-tr-lg font-bold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/50"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.dataTables_wrapper .dataTables_filter input {
    border-radius: 0.5rem;
    border: 1px solid #e2e8f0;
    padding: 0.25rem 0.75rem;
    outline: none;
    font-size: 0.875rem;
}
.dataTables_wrapper .dataTables_filter input:focus {
    border-color: #6366f1;
    box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2);
}
.dark .dataTables_wrapper .dataTables_filter input {
    background: #0f172a;
    border-color: #475569;
    color: #f1f5f9;
}
.dataTables_length select {
    border-radius: 0.5rem;
    border: 1px solid #e2e8f0;
    padding: 0.25rem 2rem 0.25rem 0.5rem;
    font-size: 0.875rem;
}
.dark .dataTables_length select {
    background: #0f172a;
    border-color: #475569;
    color: #f1f5f9;
}
table.dataTable.no-footer {
    border-bottom: 2px solid #e2e8f0;
    margin-top: 10px;
}
.dark table.dataTable.no-footer {
    border-bottom: 2px solid #1e293b;
}
table.dataTable tbody tr {
    background-color: transparent !important;
}
table.dataTable tbody tr:hover {
    background-color: rgba(241, 245, 249, 0.5) !important;
}
.dark table.dataTable tbody tr:hover {
    background-color: rgba(30, 41, 59, 0.5) !important;
}
table.dataTable tbody td {
    padding: 0.75rem 1rem !important;
    vertical-align: middle;
}
.dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
    background: #6366f1 !important;
    color: white !important;
    border: 1px solid #6366f1;
    border-radius: 0.5rem;
}
.dataTables_wrapper .dataTables_paginate .paginate_button {
    border-radius: 0.5rem;
    margin: 0 2px;
}
.dark .dataTables_wrapper .dataTables_paginate .paginate_button {
    color: #cbd5e1 !important;
}
.truncate {
    max-width: 150px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: inline-block;
}
.custom-scrollbar::-webkit-scrollbar {
    height: 8px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 4px;
}
.dark .custom-scrollbar::-webkit-scrollbar-track {
    background: #0f172a;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
.dark .custom-scrollbar::-webkit-scrollbar-thumb {
    background: #475569;
}
</style>

<script>
jQuery(document).ready(function($) {
    // Initialize Date Range Picker
    var daterangepicker = $('#daterange').daterangepicker({
        startDate: moment().startOf('day'),
        endDate: moment().endOf('day'),
        autoApply: false,
        locale: {
            format: 'DD/MM/YYYY',
            separator: ' - ',
            applyLabel: 'Terapkan',
            cancelLabel: 'Batal',
            fromLabel: 'Dari',
            toLabel: 'Hingga',
            customRangeLabel: 'Custom',
            weekLabel: 'W',
            daysOfWeek: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
            monthNames: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
            firstDay: 1
        },
        ranges: {
            'Hari Ini': [moment(), moment()],
            'Kemarin': [moment().subtract(1, 'day'), moment().subtract(1, 'day')],
            '7 Hari Terakhir': [moment().subtract(6, 'day'), moment()],
            '30 Hari Terakhir': [moment().subtract(29, 'day'), moment()],
            'Bulan Ini': [moment().startOf('month'), moment().endOf('month')],
            'Bulan Lalu': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
    });

    // Format the display to show date range in the expected format
    daterangepicker.on('apply.daterangepicker', function(ev, picker) {
        var startDate = picker.startDate.format('YYYY-MM-DD');
        var endDate = picker.endDate.format('YYYY-MM-DD');

        // If same day, just show the day name or date
        if (startDate === endDate) {
            if (startDate === moment().format('YYYY-MM-DD')) {
                $(this).val('Today');
            } else if (startDate === moment().subtract(1, 'day').format('YYYY-MM-DD')) {
                $(this).val('Yesterday');
            } else if (startDate === moment().subtract(6, 'day').format('YYYY-MM-DD') && endDate === moment().format('YYYY-MM-DD')) {
                $(this).val('Last 7 days');
            } else {
                $(this).val(startDate + ' - ' + endDate);
            }
        } else {
            $(this).val(startDate + ' - ' + endDate);
        }
    });

    // Set initial value
    $('#daterange').val('Hari Ini');

    // Initialize DataTable (server-side)
    var blacklistTable = $('#blacklist-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: ajaxurl,
            type: 'POST',
            data: function(d) {
                d.action = 'tigerroi_blacklist_datatable';
                d.nonce = '<?php echo wp_create_nonce('tigerroi_blacklist'); ?>';
                d.statusf = $('#statusF').val();
                d.reasonf = $('#reasonF').val();

                var daterangeVal = $('#daterange').val();
                if (daterangeVal === 'Hari Ini') {
                    d.daterange = 'Today';
                } else if (daterangeVal === 'Kemarin') {
                    d.daterange = 'Yesterday';
                } else if (daterangeVal === '7 Hari Terakhir') {
                    d.daterange = 'Last 7 days';
                } else if (daterangeVal === '30 Hari Terakhir') {
                    d.daterange = 'Last 30 days';
                } else {
                    d.daterange = daterangeVal;
                }
            }
        },
        columns: [
            { data: 'id' },
            { data: 'ip_address' },
            { data: 'reason' },
            { data: 'status', orderable: false },
            { data: 'date_added' },
            { data: 'actions', orderable: false, searchable: false }
        ],
        order: [[4, 'desc']],
        lengthMenu: [10, 25, 50, 100]
    });

    // Apply filters
    $(document).on('submit', 'form', function(e) {
        e.preventDefault();
        blacklistTable.ajax.reload();
    });

    // Toggle IP Status (delegated)
    $(document).on('click', '.btn-toggle-status', function() {
        var ip = $(this).data('ip');
        var status = $(this).data('status');
        var newStatus = status === 'active' ? 'inactive' : 'active';

        $.post(ajaxurl, {
            action: 'tigerroi_toggle_blacklist_status',
            ip: ip,
            status: newStatus,
            nonce: '<?php echo wp_create_nonce('tigerroi_blacklist'); ?>'
        }, function(response) {
            if (response.success) {
                blacklistTable.ajax.reload(null, false);
            } else {
                alert('Gagal mengubah status: ' + response.data);
            }
        }).fail(function() { alert('Error: Gagal mengubah status IP'); });
    });

    // Delete IP (delegated)
    $(document).on('click', '.btn-delete-ip', function() {
        if (!confirm('Yakin hapus IP ini?')) { return; }
        var ip = $(this).data('ip');

        $.post(ajaxurl, {
            action: 'tigerroi_delete_blacklist_ip',
            ip: ip,
            nonce: '<?php echo wp_create_nonce('tigerroi_blacklist'); ?>'
        }, function(response) {
            if (response.success) {
                blacklistTable.ajax.reload(null, false);
            } else {
                alert('Gagal menghapus IP: ' + response.data);
            }
        }).fail(function() { alert('Error: Gagal menghapus IP'); });
    });

    // Sync blacklist dari logs (behaviour + ASN detection)
    $('#btn-sync-blacklist').on('click', function() {
        var $btn = $(this).prop('disabled', true).text('Syncing...');

        $.post(ajaxurl, {
            action: 'tigerroi_sync_blacklist',
            nonce: '<?php echo wp_create_nonce('tigerroi_blacklist'); ?>'
        }, function(response) {
            if (response.success) {
                var d = response.data;
                alert('Sync selesai!\n• Behaviour (3x detik sama): ' + d.inserted_behaviour + ' IP baru\n• ASN Group (3 IP/ASN/detik): ' + d.inserted_asn_group + ' IP baru\nTotal: ' + d.total_inserted + ' IP ditambahkan.');
                blacklistTable.ajax.reload(null, false);
            } else {
                alert('Sync gagal: ' + (response.data || 'Unknown error'));
            }
        }).fail(function() {
            alert('Error: Gagal koneksi ke server');
        }).always(function() {
            $btn.prop('disabled', false).html('<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Sync dari Log');
        });
    });
});
</script>

<?php
// Memuat footer
include TIGERROI_PLUGIN_DIR . "admin/views/Layout/footer.php";
?>