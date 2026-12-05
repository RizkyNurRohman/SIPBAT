# PANDUAN PASANG — Sistem Apotek Puskesmas (Tahap 2–12)

## 0. Wajib sebelum mulai
1. Backup database (export SQL dari HeidiSQL/phpMyAdmin).
2. `git init && git add . && git commit -m "backup sebelum pengembangan"` di folder project.

## 1. Salin file
Ekstrak ZIP, lalu salin isi folder ini ke ROOT project Laravel (gabungkan folder: app, config,
database, public, resources). Tidak ada file lama yang ditimpa kecuali `config/apotek.php`
(jika Anda pernah memakai paket sebelumnya).
`routes-web-tambahan.php` BUKAN untuk disalin ke folder routes — isinya ditempel manual (langkah 4).

## 2. Install package (Laragon Terminal, di folder project)
    composer require simplesoftwareio/simple-qrcode barryvdh/laravel-dompdf maatwebsite/excel milon/barcode
Jika composer menolak karena versi PHP, kirim pesan errornya.
Library JS (Bootstrap, ikon, Chart.js, scanner) sudah ada di public/vendor — tidak perlu internet.

## 3. Konfigurasi .env  (SESUAIKAN nama kolom dengan tabel obat Anda)
    APOTEK_NAMA="Puskesmas ..."
    APOTEK_PJ="Nama Kepala Apotek"
    APOTEK_BASE_URL=http://192.168.1.10:8000      # IP LAN komputer server Anda
    APOTEK_TABLE_OBAT=obat
    APOTEK_K_NAMA=nama_obat
    APOTEK_K_KODE=kode_obat
    APOTEK_KOLOM_STOK=stok
    APOTEK_KOLOM_STOK_MIN=stok_minimum
    APOTEK_K_KATEGORI_LAMA=kategori               # kolom teks kategori lama (jika ada)
Cek nama kolom asli:  `php artisan tinker` → `Schema::getColumnListing('obat')`

## 4. Daftarkan middleware & route
a) `app/Http/Kernel.php` → di `$middlewareAliases` tambahkan:
       'role' => \App\Http\Middleware\CekRole::class,
b) Tempel isi `routes-web-tambahan.php` (tanpa baris `<?php` pertama) ke BAGIAN BAWAH `routes/web.php`.
   Pastikan `use` di bagian atas tidak bentrok dengan yang sudah ada.

## 5. Migrasi (JANGAN migrate:fresh)
    php artisan config:clear
    php artisan migrate
Ini menambah kolom/tabel baru saja, membuat QR token + barcode untuk obat lama,
membuat "BATCH-AWAL" agar total stok lama tetap sama, dan menjadikan user dengan id terkecil sebagai admin.

## 6. Jalankan agar bisa diakses HP
Cara termudah (kamera HP butuh HTTPS — lihat bagian 7):
    ipconfig                       (catat IPv4, mis. 192.168.1.10)
    php artisan serve --host=0.0.0.0 --port=8000
Buka di HP (Wi-Fi sama): http://192.168.1.10:8000/apotek
Jika tidak bisa dibuka: izinkan port 8000 di Windows Firewall (Inbound Rule TCP 8000).
Ubah APOTEK_BASE_URL sesuai IP lalu `php artisan config:clear`.
PENTING: PWA & service worker mengasumsikan aplikasi berada di root domain (bukan subfolder /apotek/public).

## 7. Kamera HP butuh HTTPS (aturan browser)
Opsi A (paling cepat, Android Chrome): di HP buka `chrome://flags/#unsafely-treat-insecure-origin-as-secure`,
  isi `http://192.168.1.10:8000`, Enable, relaunch Chrome.
Opsi B: aktifkan SSL di Laragon (Menu → Apache → SSL) dan pasang sertifikat Laragon di HP, atau pakai
  tunnel lokal HTTPS (mis. Cloudflare Tunnel / ngrok — memerlukan internet saat dipakai).
Tanpa HTTPS, halaman /apotek/scan-obat tetap bisa dipakai lewat tombol "Scan dari foto" atau ketik kode.
(Kamera bawaan HP biasa — aplikasi Kamera — bisa memindai QR tanpa HTTPS lalu membuka link-nya.)

## 8. Checklist pengujian
[ ] Login → buka /apotek: dashboard muncul, angka sesuai data.
[ ] Master Obat: tambah, edit, cari (ketik tanpa reload), filter, urut. Hapus obat berriwayat → diarsipkan.
[ ] Stok Masuk: tanggal ED wajib masa depan; stok & batch naik; ada baris di Riwayat Mutasi.
[ ] Stok Keluar: coba jumlah > stok → ditolak. Dua batch ED berbeda → yang paling dekat ED keluar duluan.
[ ] Stok Opname: Mulai → ubah angka fisik (+/−, ketik) → stok sistem BELUM berubah → Selesaikan (Admin/Kepala)
    → stok berubah, mutasi jenis "opname" tercatat. Klik Selesaikan kedua kali → ditolak.
[ ] Label: pilih beberapa obat, ukuran 50×30 → cetak/PDF. Scan hasil cetak dengan HP.
[ ] Scan QR dari HP → login → halaman detail dengan NAMA OBAT besar di atas.
[ ] Laporan: unduh PDF dan Excel tiap jenis; buka file-nya.
[ ] Role: login sebagai Petugas → menu Laporan/Pengguna tidak ada dan URL langsung → 403.
[ ] Layar HP: tabel berubah jadi kartu, bottom navigation tampil, bisa "Add to Home screen".

## 9. Yang BELUM ada / perlu Anda ketahui jujur
- Kode ini BELUM dijalankan terhadap project Anda (hanya diperiksa sintaks PHP-nya). Kemungkinan perlu
  penyesuaian nama kolom/layout; kirimkan pesan error apa adanya agar saya perbaiki.
- Halaman Profil & Pengaturan Aplikasi belum dibuat (nama apotek diatur lewat .env).
- Fitur lama (Master Obat, Riwayat Transaksi, dll.) tidak diubah; versi baru ada di prefix /apotek.
  Riwayat Mutasi baru mencatat transaksi sejak migrasi; tabel transaksi lama tidak dimigrasi otomatis.
- Jika tabel obat lama punya kolom NOT NULL tanpa default selain yang dipetakan, "Tambah Obat" akan error;
  kirim hasil `SHOW CREATE TABLE obat;` agar saya sesuaikan.
- Validasi memakai $request->validate() di controller (bukan class FormRequest terpisah).
- Opname diselesaikan oleh Admin/Kepala; Petugas hanya mengisi stok fisik.
- Logo: letakkan file di public/img/logo.png agar muncul di PDF laporan.
- Tampilan font memakai font sistem (offline), bukan Plus Jakarta Sans.
