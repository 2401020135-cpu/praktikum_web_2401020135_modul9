
# Arsip Dokumen Program Studi (Paket C)

**UAS Praktikum Pemrograman Web (INF11197)**
Fitri Arfiana – 2401020135

## Cara Menjalankan Aplikasi

1. Buat database dengan nama `uas_arsip_dokumen` melalui phpMyAdmin.
2. Jalankan perintah `composer install` untuk memasang kebutuhan Laravel.
3. Salin file `.env.example` menjadi `.env`.
4. Buka file `.env`, lalu sesuaikan `DB_DATABASE=uas_arsip_dokumen`.
5. Jalankan `php artisan key:generate` untuk membuat application key.
6. Jalankan `php artisan migrate --seed` untuk membuat tabel dan mengisi data awal.
7. Jalankan aplikasi dengan perintah `php artisan serve`.
8. Buka `http://127.0.0.1:8000/login` melalui browser.

## Akun untuk Pengujian

- **Admin:** `admin@example.test`
- **Pembaca:** `pembaca@example.test`
- **Password:** Dapat dilihat pada file `database/seeders/UserSeeder.php`.

## Alur MVC

Aplikasi ini menggunakan konsep MVC. Prosesnya dimulai dari `routes/web.php` yang mengatur alamat dan permintaan pengguna. Selanjutnya, `DokumenController` menangani proses yang diminta, kemudian berinteraksi dengan Model `Dokumen` dan `Kategori` untuk mengelola data. Hasilnya ditampilkan melalui View pada folder `resources/views/dokumen`.
