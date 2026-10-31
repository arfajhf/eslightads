<?php
/**
 * eslightads.id Protected Module (AES-256)
 * Copyright (c) eslightads.id
 */
?>
<!-- Modal  -->
<div id="getArticlesModal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div id="modal-content" class="bg-[#03002C] rounded-lg shadow-lg p-6 max-w-sm w-full border-2 border-[#110B5F]">
        <div class="flex justify-between items-center pb-3">
            <span class="text-white text-xl font-bold">Atur Jumlah URL Artikel</span>
            <button type="button" class="text-white" data-bs-dismiss="modal" aria-label="Close">
                <span class="text-2xl">&times;</span>
            </button>
        </div>
        <div class="my-4">
            <form id="get-articles-form">
                <div class="mb-3">
                    <label for="article_count" class="block mb-2 text-sm font-medium text-white">Jumlah URL yang akan diambil</label>
                    <input type="number" class="w-full px-3 py-2 text-sm text-gray-900 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" id="article_count" name="article_count" value="100" min="1">
                    <small class="block mt-2 text-xs text-gray-400">Masukkan -1 untuk mengambil semua artikel yang diterbitkan.</small>
                </div>
            </form>
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded" data-bs-dismiss="modal">Tutup</button>
            <button type="button" class="bg-blue-700 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded" id="submit-get-articles">Dapatkan URL</button>
        </div>
    </div>
</div>