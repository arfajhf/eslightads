#!/usr/bin/env python3
"""Build a standalone uploadable replica with its own panel password, no WordPress changes."""
from pathlib import Path
import subprocess, secrets, zipfile, hashlib
root=Path(__file__).resolve().parents[1]
password=secrets.token_urlsafe(18)
hashed=subprocess.check_output(['php','-r','echo password_hash($argv[1], PASSWORD_DEFAULT);',password],text=True)
php=(root/'tools/fixtures/ctr-replica.php').read_text().replace('__PANEL_PASSWORD_HASH__',hashed)
dest=root/'dist/ctr-replica.php'
dest.write_text(php)
readme=f'''REPLIKA ENDPOINT CTR + PANEL MANUAL (2026-12-12)

CATATAN: plugin build otomatis memakai endpoint dash.eslightads.id tetap;
paket replika ini adalah alat testing terpisah untuk build sebelumnya.

Paket ini pengganti API tiruan sebelumnya: nilainya bisa diubah lewat panel,
sementara URL API yang dimasukkan ke plugin tetap sama.

UPLOAD
1. Upload HANYA ctr-replica.php ke folder publik subdomain PHP testing.
   Boleh di folder publik wptest.eslightads.id, atau subdomain staging lain.
   Jangan upload README ini: berisi password panel.
2. Buka https://wptest.eslightads.id/ctr-replica.php?panel=1
   (sesuaikan domain/path dengan lokasi upload).
3. Password panel build ini:
   {password}
   Simpan password ini secara privat. PHP menyimpan hash, bukan password asli.
4. Isi impresi, klik, threshold, minimum impresi, masa berlaku, dan mode.
   Klik Simpan. Folder tempat PHP harus dapat ditulis oleh user PHP hosting.
   File ctr-replica-state.php dibuat otomatis untuk menyimpan nilai.
   Tidak perlu database, WordPress loader, plugin tambahan, atau API key.

HUBUNGKAN KE PLUGIN
Pada Pengaturan > Plugin > Auto Refresh berdasarkan CTR, masukkan:
https://wptest.eslightads.id/ctr-replica.php
JANGAN memasukkan ?panel=1 atau password ke pengaturan plugin.
Aktifkan kontrol CTR. Pada LP aktifkan Auto Refresh Saat Load dan batas > 0.
Bersihkan page cache setelah mengubah mode, lalu buka ulang LP testing.
Plugin otomatis menambahkan subdomain dan slug. API mengembalikan identitas itu.
Jika PHP di-upload ke domain lain, pakai URL domain lain tersebut di pengaturan.

TES CEPAT
Sebelum menghubungkan plugin, atur masa berlaku data menjadi 60 detik.
Default 600 detik meniru API asli yang diperbarui setiap 10 menit.
Dengan threshold warning 6%, emergency 8%, minimum impresi 50:
- Impresi 1000, klik 40  => 4%, safe, timer 0.
- Impresi 1000, klik 70  => 7%, warning, timer 0.
- Impresi 1000, klik 89  => 8.9%, emergency, timer 0.
- Impresi 1000, klik 100 => 10%, emergency, timer 10-14 detik.
- Impresi 1000, klik 109 => 10.9%, emergency, timer 10-14 detik.
- Impresi 1000, klik 110 => 11%, emergency, timer 10-14 detik.
Bagian desimal diabaikan, bukan dibulatkan naik.
- Impresi 20, klik 2 => sampel belum cukup, refresh mati.
Klik Simpan setiap mengubah data. CTR dan status dihitung otomatis.
Tidak perlu mengganti URL plugin setiap kali mengganti angka di panel.

PENTING TENTANG CACHE
Plugin tetap memakai keputusan yang tersimpan sampai masa berlaku lamanya
habis. Mengubah angka atau TTL pada replika tidak membatalkan cache plugin.
Kalau sebelumnya memakai 600 detik, tunggu hingga 10 menit sekali itu;
setelah plugin mengambil TTL 60 detik, perubahan berikutnya lebih cepat terbaca.
Refresh halaman tetap mengikuti guard aktivitas, visibility, dan batas counter.
Jika counter refresh_count_<slug> sudah habis, reset hanya key testing itu
untuk memulai tes baru. Slot iklan memiliki pengaturan terpisah.
Mode Data kedaluwarsa dan HTTP 503 tersedia untuk menguji kegagalan.
Jangan memakai data tiruan ini pada traffic produksi.

FILE DATA
ctr-replica-state.php menyimpan JSON dengan awalan PHP exit; akses HTTP langsung
ke file data tidak menampilkan isinya. Penulisan dilakukan secara atomik.
Semua LP yang memakai endpoint ini mendapatkan angka tiruan yang sama.
Endpoint JSON tidak perlu login; panel edit menggunakan password, session,
dan token CSRF. Login habis setelah 30 menit tidak aktif.
Tidak menghubungi server luar dan tidak membaca/mengubah database WordPress.

VERIFIKASI LOKAL
37 pemeriksaan HTTP lokal lolos: login/logout, CSRF, penyimpanan file,
penggantian data pada URL tetap, dan pembacaan oleh validator plugin asli.

BELUM DI-UPLOAD
Paket hanya dibuat di lokal; pengguna meng-upload sendiri ke hosting testing.
'''
(root/'dist/CTR-REPLICA.txt').write_text(readme)
archive=root/'dist/ctr-replica.zip'
with zipfile.ZipFile(archive,'w',zipfile.ZIP_DEFLATED) as z:
    z.write(dest,dest.name)
    z.write(root/'dist/CTR-REPLICA.txt','CTR-REPLICA.txt')
with zipfile.ZipFile(archive) as z:
    assert z.testzip() is None
    assert z.read(dest.name)==dest.read_bytes()
Path(str(archive)+'.sha256').write_text(hashlib.sha256(archive.read_bytes()).hexdigest()+'  '+archive.name+'\n')
print('Built and verified:',archive)
print('Password is in dist/CTR-REPLICA.txt; do not upload that document.')
