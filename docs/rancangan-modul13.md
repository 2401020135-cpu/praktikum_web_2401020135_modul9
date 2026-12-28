# Rancangan Modul 13: Katalog Buku Laboratorium

## 1. Kebutuhan Pengguna

Aplikasi katalog buku laboratorium memiliki dua jenis pengguna, yaitu admin dan pembaca. Admin bertugas mengelola data buku, sedangkan pembaca hanya dapat melihat dan mencari buku yang tersedia.

| Pengguna | Masalah                                                   | Kebutuhan                                                                                                                |
| -------- | --------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------ |
| Admin    | Kesulitan mencari buku karena daftar buku semakin banyak. | Dapat mencari buku berdasarkan judul dan memilih kategori, serta tetap bisa menambah, mengubah, dan menghapus data buku. |
| Pembaca  | Membutuhkan waktu untuk menemukan buku yang dicari.       | Dapat mencari dan memfilter buku berdasarkan judul atau kategori tanpa bisa mengubah data.                               |

## 2. Hak Akses Pengguna

Setiap pengguna memiliki hak akses yang berbeda. Admin dapat mengelola seluruh data buku, sedangkan pembaca hanya memiliki akses untuk melihat dan mencari buku.

| Fitur                          | Admin | Pembaca |
| ------------------------------ | ----- | ------- |
| Login dan logout               | Ya    | Ya      |
| Melihat daftar buku            | Ya    | Ya      |
| Mencari buku berdasarkan judul | Ya    | Ya      |
| Memfilter berdasarkan kategori | Ya    | Ya      |
| Menambah buku                  | Ya    | Tidak   |
| Mengubah buku                  | Ya    | Tidak   |
| Menghapus buku                 | Ya    | Tidak   |

Pembaca tidak diperbolehkan mengakses halaman tambah, ubah, dan hapus buku. Jika pembaca mencoba membuka halaman tersebut secara langsung melalui URL, sistem harus menolak akses dengan status 403.

## 3. Skema Data

Rancangan aplikasi menggunakan tiga tabel yang sudah tersedia dari Modul 12, yaitu users, kategoris, dan bukus.

| Tabel     | Atribut                         | Keterangan                                                                                       |
| --------- | ------------------------------- | ------------------------------------------------------------------------------------------------ |
| users     | id, name, email, password, role | Menyimpan data pengguna dan jenis perannya. Email harus unik dan role berisi admin atau pembaca. |
| kategoris | id, nama                        | Menyimpan kategori buku. Nama kategori tidak boleh sama.                                         |
| bukus     | id, kode, judul, kategori_id    | Menyimpan data buku. Kode harus unik dan kategori_id terhubung dengan tabel kategoris.           |

Relasi antara tabel kategoris dan bukus adalah one-to-many, yaitu satu kategori dapat memiliki beberapa buku, sedangkan satu buku hanya terhubung dengan satu kategori.

## 4. Alur MVC Pencarian Buku

Pencarian buku dirancang menggunakan alur MVC Laravel agar proses pencarian dan penampilan data dapat berjalan sesuai hak akses pengguna.

1. Pembaca memasukkan kata kunci Laravel melalui halaman daftar buku. Permintaan dikirim menggunakan GET /buku?cari=Laravel.
2. BukuController@index menerima permintaan dan memeriksa input pencarian.
3. Model Buku mengambil data buku berdasarkan judul dengan memanfaatkan relasi Kategori.
4. Hasil pencarian ditampilkan melalui halaman resources/views/buku/index.blade.php. Jika kata kunci Laravel digunakan, buku yang ditampilkan adalah BK002 (Belajar Laravel).
5. Tampilan pembaca tidak menyediakan tombol atau kolom untuk mengubah dan menghapus buku.
6. Jika pembaca mencoba membuka halaman /buku/create, middleware auth dan can:kelola-buku akan membatasi akses sehingga sistem memberikan respons 403.

## 5. Backlog Modul 14

Berikut rencana pekerjaan yang akan dilakukan pada Modul 14. Setiap pekerjaan disusun berdasarkan urutan agar lebih mudah dikerjakan dan diperiksa.

| No. | Rencana Pekerjaan                                                                            | Hasil yang Diharapkan                                              |
| --- | -------------------------------------------------------------------------------------------- | ------------------------------------------------------------------ |
| 1   | Menambahkan validasi pencarian dengan batas maksimal 100 karakter dan memeriksa kategori_id. | Input yang tidak sesuai ditolak oleh sistem.                       |
| 2   | Mengatur BukuController@index agar dapat mencari dan memfilter buku menggunakan Eloquent.    | Pencarian Laravel hanya menampilkan BK002.                         |
| 3   | Mengubah tampilan Blade untuk menambahkan kolom pencarian dan filter kategori.               | Admin dan pembaca mendapatkan tampilan sesuai hak aksesnya.        |
| 4   | Melakukan pengujian CRUD admin, pembatasan akses pembaca, dan relasi kategori.               | Semua fungsi berjalan sesuai rancangan.                            |
| 5   | Menyimpan perubahan melalui Git dan menyusun laporan praktikum.                              | Perubahan tersimpan dalam repository dan tersedia bukti pengujian. |

## 6. Kriteria Penerimaan

Kriteria penerimaan digunakan untuk memastikan fitur yang direncanakan sudah sesuai dengan kebutuhan pengguna.

- K1: Jika pembaca mencari buku menggunakan kata kunci Laravel, sistem hanya menampilkan BK002 (Belajar Laravel) tanpa kolom Aksi.
- K2: Jika admin mencari buku menggunakan kata kunci Laravel, sistem menampilkan BK002 beserta tombol Ubah dan Hapus.
- K3: Jika pengguna memilih kategori Pemrograman, sistem menampilkan BK001 (Dasar PHP) dan BK002 (Belajar Laravel).
- K4: Jika kolom pencarian dikosongkan, sistem menampilkan seluruh data buku.
- K5: Jika pembaca mencoba membuka halaman /buku/create secara langsung melalui URL, sistem menolak akses dengan status 403.
- K6: Jika pengguna memasukkan kata kunci lebih dari 100 karakter atau memilih kategori yang tidak tersedia, sistem menolak input tersebut.
