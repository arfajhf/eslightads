<?php
/**
 * eslightads.id Protected Module (AES-256)
 * Copyright (c) eslightads.id
 */
?>
<div class="bg-[#FFFFFF] border border-blue-500 rounded-lg shadow-lg p-6 m-2">
    <span class="text-xl font-semibold mb-4 flex items-center gap-2">
        <span class="dashicons dashicons-database-export"></span>
        Pemeliharaan Tabel
    </span>
    <hr class="border-gray-600 mb-6">

    <div class="flex flex-wrap gap-4 mb-6">
        <a href="#" class="bg-red-600 hover:bg-red-700 !text-white font-bold py-2 px-4 rounded-lg inline-flex items-center gap-2 transition-colors" id="ntb-log-trafik">
            <span class="dashicons dashicons-trash"></span> Atur Ulang Log Trafik
        </a>
        <a href="#" class="bg-yellow-500 hover:bg-yellow-600 !text-white font-bold py-2 px-4 rounded-lg inline-flex items-center gap-2 transition-colors" id="ntb-article-revision">
            <span class="dashicons dashicons-table-row-delete"></span> Hapus Revisi Artikel
        </a>
        <a href="#" class="bg-green-600 hover:bg-green-700 !text-white font-bold py-2 px-4 rounded-lg inline-flex items-center gap-2 transition-colors" id="ntb-optimize-database">
            <span class="dashicons dashicons-database"></span> Optimalkan Database
        </a>
    </div>

    <div class="overflow-x-auto">
        <table id="ntb-maintenance-table" class="display w-full text-sm text-left" style="width:100%">
            <thead class="text-xs uppercase">
                <tr>
                    <th class="px-6 py-3">Nama Tabel</th>
                    <th class="px-6 py-3">Type</th>
                    <th class="px-6 py-3">Ukuran (MB)</th>
                    <th class="px-6 py-3">Overhead</th>
                    <th class="px-6 py-3">Jumlah Baris</th>
                </tr>
            </thead>
            <tbody>
                </tbody>
        </table>
    </div>
</div>