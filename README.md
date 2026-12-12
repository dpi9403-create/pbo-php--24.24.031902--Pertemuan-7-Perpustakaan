# Perpustakaan • Praktikum PBO 07

Simulasi peminjaman satu buku tanpa database. Data contoh dibuat ulang setiap program dijalankan.

## Menjalankan di Laragon

Gunakan PHP 8.0 atau lebih baru, Composer 2 dan Git. Buka Terminal Laragon di folder yang berisi composer.json. Jalankan perintah berikut secara berurutan.

```sh
composer install
php index.php
```

Jika folder berada di C:\laragon\www\perpustakaan, nyalakan Apache lalu buka http://localhost/perpustakaan/ untuk melihat hasil di browser. Baris terakhir akan menampilkan Siti meminjam buku "Laskar Pelangi".

## Cara kerja

- Composer memetakan namespace App\ ke src/ melalui PSR-4. Contohnya, App\Models\Buku dimuat dari src/Models/Buku.php. Hanya vendor/autoload.php yang dimuat di index.php. Setiap kelas ditemukan otomatis.
- Buku dan Anggota menggunakan trait Timestampable di src/Traits. Konstruktor memanggil touch() untuk mengisi createdAt. getCreatedAt() mengembalikan waktu tersebut sebagai string. Jika touch() dipanggil lagi, nilainya diperbarui.
- Layanan Peminjaman menerima objek Anggota dan Buku lalu menyusun keterangan peminjaman.
- Git mengabaikan vendor/ melalui .gitignore. Composer membuatnya kembali saat instalasi menggunakan composer.lock.

## Mengirim ke GitHub

Pertahankan folder tersembunyi .git saat mengekstrak ZIP. Buat repositori kosong bernama perpustakaan di GitHub tanpa README, lisensi, atau .gitignore tambahan. Ganti USERNAME dengan nama akun GitHub sendiri.

```sh
git log --oneline
git remote add origin https://github.com/USERNAME/perpustakaan.git
git push -u origin main
```

Masuk ke GitHub bila diminta. Periksa riwayat commit di GitHub dan salin tautan repositori untuk dikumpulkan. Pastikan dosen memiliki akses.
