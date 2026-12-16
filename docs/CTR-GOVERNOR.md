# TigerROI governor dengan snapshot CTR WordPress

Versi lokal 1.1.3 mengimpor blok governor dan blank-refresh dari referensi TigerROI yang diberikan pengguna. Blok eksekutor diverifikasi byte-identik melalui `tools/test-tiger-parity.php`, termasuk pembandingan hasil render PHP untuk kombinasi mode, threshold, impresi, kuota, dan test mode.

## Alur data

1. Helper mencari hasil cache 300 detik untuk subdomain + slug, seperti TigerROI.
2. Pada cache miss, helper membaca tabel `{prefix}tgrroi_ctr_snapshots`.
3. Bila snapshot belum ada atau perlu diperbarui, plugin GET endpoint tetap `https://devdash.eslightads.id/api/public/ctr-today?subdomain=...&slug=...`, menyimpan snapshot ke tabel WordPress, lalu membacanya kembali. Governor menerima baris database, bukan payload HTTP langsung. Badge admin yang meminta CTR tanpa slug diselesaikan dari snapshot LP tersimpan pada subdomain tersebut (pemakaian satu subdomain/satu LP).
4. Snapshot memuat CTR, impresi, klik, status, identitas, metadata timestamp dashboard, dan waktu pengambilan server. Timestamp dashboard disimpan sebagai informasi; tidak memblokir keputusan.
5. Hasil governor disimpan dalam transient 5 menit. Tidak ada background polling atau webhook. Pembaruan terjadi pada render berikutnya setelah cache habis. Job CTR versi lama dibersihkan saat init setelah update.

Ini adalah perbedaan sumber data yang diminta: database TigerROI/Supabase diganti tabel WordPress yang diisi endpoint dashboard. Tidak memakai kredensial atau fallback DB TigerROI. Timeout HTTPS 4 detik, tanpa redirect. Jika endpoint/penyimpanan gagal, hasil aman/0 disimpan di cache 5 menit; snapshot DB terakhir tidak dihapus.

## Perilaku referensi yang dipertahankan

- `auto_safe_ctr`: helper `is_emergency` jika impresi >=50 dan CTR >=8.5. Eksekutor menyala jika `is_emergency` **atau** CTR >= threshold tinggi (default 9). Cabang threshold tinggi tidak memeriksa impresi kembali. Timer 10–14 detik.
- `on_load`: manual mengikuti timer tersimpan, 0 memakai 16–20 detik.
- `off`: timer utama mati. Refresh iklan kosong tetap pengaturan terpisah, sama seperti referensi.
- Threshold rendah (default 5) disimpan/ditampilkan seperti referensi, tetapi tidak dipakai oleh kode keputusan referensi. Tidak ditambahkan hysteresis baru.
- Countdown setelah `window.load`; syarat tab aktif, aktivitas 30 detik dan dwell >5 detik. Retry memakai alur timeout referensi, tanpa lock antartab/touch guard tambahan dari mesin lama.
- Test mode bypass aktivitas/dwell dan memberi kuota minimal 6 seperti referensi.
- Kuota refresh berasal dari hitungan log server per IP/slug selama 1800 detik, dibawa melalui session. `_arf=1` menandai refresh aktual. LocalStorage tidak lagi dipakai untuk kuota LP.
- Refresh slot mengikuti gate `empty($tgr_should_refresh)` dari referensi.

## Pengaturan dan upgrade

Schema versi 2 menambahkan tabel snapshot dan kolom threshold tinggi/rendah pada LP. Tidak mengubah/menghapus angka atau pilihan LP lama. Nilai lama `on_load` berarti manual; pilih `auto_safe_ctr` di edit LP bila ingin governor otomatis. LP baru default governor.

Form create/edit menggunakan dropdown, slider manual, panel CTR dan threshold dari referensi. Bersihkan page cache setelah update supaya script lama tidak tersaji. Gunakan Upload/Replace atau updater; deactivator lama proyek menghapus tabel fitur, jadi jangan deactivate/delete untuk mengganti paket.

Scope kesamaan adalah governor CTR dan mesin refresh yang tersambung, bukan seluruh plugin, sumber data eksternal, atau kondisi lingkungan server. Tidak ada push/publish atau instalasi ke WordPress aktif selama pekerjaan lokal ini.
