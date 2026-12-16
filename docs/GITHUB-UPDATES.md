# Update plugin dari GitHub public

Repository: https://github.com/arfajhf/eslightads
Updater: `includes/core/class-tigerroi-updater.php`.

## Alur release

1. Naikkan `Version` pada header `tigerroi.php` dan konstanta `TIGERROI_VERSION` ke angka yang sama.
2. Commit semua file runtime baru yang diperlukan, bukan hanya file yang sudah tracked.
3. Push perubahan yang sudah direview ke `main`.
4. Workflow `.github/workflows/build-license.yml` memasang dependency produksi, memverifikasi build, lalu menerbitkan Release stabil `v<versi>` dengan asset `tigerroi-license-obfuscated.zip`.
5. Pastikan Actions sukses dan asset ZIP tersedia di Release yang baru.
6. WordPress dengan updater ini memeriksa pembaruan berkala. Admin juga bisa memilih **Check for updates** pada baris plugin.

Updater hanya menerima Release stabil yang sudah published, dengan tiga bagian versi (contoh `1.0.7`) dan asset bernama tepat `tigerroi-license-obfuscated.zip` dari repository di atas. Source code ZIP otomatis GitHub, tag saja, branch terbaru, draft, prerelease, nama ZIP lain, serta ketidaksesuaian versi header/tag tidak menjadi update yang diterima.

Tidak ada GitHub PAT yang disimpan atau dikirim. Pemeriksaan update memakai library Plugin Update Checker yang sudah menjadi dependency produksi. Jadwal pemeriksaan default library adalah 12 jam; **Check for updates** dapat dipakai untuk tes tanpa menunggu jadwal.

## Pemasangan awal (bootstrap)

Versi lama yang updater-nya dinonaktifkan tidak bisa mengambil fitur updater sendiri. Pasang paket bootstrap sekali lewat **Upload Plugin → Replace current with uploaded**, kemudian bersihkan cache.

Paket lokal `dist/eslightads-1.0.6-testing-updater.zip` berisi updater baru tetapi masih bernomor 1.0.6. Paket ini dibuat sebelum kode dinaikkan ke 1.0.7. Dengan paket awal itu terpasang, Release v1.0.7 nantinya menjadi pembaruan yang bisa diuji melalui WordPress.

Jangan deactivate/delete lalu install ulang pada situs berdata penting: deactivator proyek saat ini menghapus tabel fitur. Selalu siapkan backup sebelum mengganti plugin.

## Pemasangan otomatis

Pada **Plugins → Installed Plugins**, aktifkan **Enable auto-updates** untuk eslightads.id jika ingin pemasangan otomatis. Jika tidak, pembaruan tetap muncul dan admin dapat memilih **Update now**.

Integrasi ini tidak memaksa auto-update semua plugin, tidak memanggil deactivator secara manual, dan tidak mengubah pengaturan CTR/lisensi sebagai bagian dari proses cek update. Mekanisme instalasi dan jadwal auto-update tetap milik WordPress, termasuk kebutuhan WP-Cron/pemicu hosting.

## Status verifikasi akun

Repo sudah public dan Release v1.0.6 beserta asset distribusi dikonfirmasi secara read-only.
Tes lokal menggunakan pemilihan Release/asset PUC yang asli dengan respons GitHub tiruan. Build distribusi diverifikasi di salinan Git sementara, termasuk dependency dan updater hasil obfuscation.

Belum melakukan push, menerbitkan v1.0.7, atau menguji instalasi update pada WordPress aktif.
Alur CTR terbaru mengikuti governor TigerROI dengan tabel snapshot WordPress. Lihat docs/CTR-GOVERNOR.md; scheduler background versi lama sudah dipensiunkan.
