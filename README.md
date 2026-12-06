# Lab10Web - PHP OOP dan Framework Modular

**Nama:** Kanaya Tabitha Sely Selovena
**NIM:** 312510086
**Mata Kuliah:** Pemrograman Web - Praktikum 10

## Deskripsi
Aplikasi PHP OOP modular dengan class library Form dan Database, front controller (`index.php`),
routing whitelist, template bersama, URL rewrite (`.htaccess`), dan CRUD modul artikel.

## Kebutuhan Perangkat
PHP 8+, Apache (XAMPP/Laragon) dengan mod_rewrite, MySQL/MariaDB, Visual Studio Code, browser.

## Instalasi
1. Salin folder project ke `htdocs` dengan nama `lab10_php_oop`.
2. Jalankan Apache dan MySQL.
3. Import `database.sql` (membuat database `latihan_oop`, tabel `users` dan `artikel`).
4. Sesuaikan `config.php` dengan database lokal.
5. Pastikan `mod_rewrite` aktif dan `AllowOverride All`.
6. Buka `http://localhost/lab10_php_oop/artikel/index`.

## Konfigurasi Database
File `config.php`: host `localhost`, user `root`, password kosong, database `latihan_oop`.

## Struktur Folder
```
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php
├── database.sql
├── mobil.php, mahasiswa.php, produk.php
├── form_input.php, terima.php, form_user.php, tes_db.php
├── class/    (Database.php, Form.php)
├── module/artikel/ (index.php, tambah.php, ubah.php)
└── template/ (header.php, sidebar.php, footer.php)
```

## Daftar Route
| Route | Fungsi |
|---|---|
| /artikel/index | Daftar dan hapus artikel |
| /artikel/tambah | Tambah artikel |
| /artikel/ubah?id=N | Ubah artikel |
| selain itu | 404 |

## Langkah Pengujian
1. Buka /artikel/index, daftar tampil.
2. Tambah artikel (uji juga dengan tanda kutip ' dan ").
3. Ubah artikel, lalu hapus artikel.
4. Kosongkan judul/isi, harus muncul pesan error tanpa menghilangkan input.
5. Buka /admin/rahasia, harus tampil 404.

## Kendala dan Solusi
| Kendala | Solusi |
|---|---|
| URL bersih menghasilkan 404 Apache | Aktifkan mod_rewrite, AllowOverride All, sesuaikan RewriteBase |
| Warning: headers already sent saat redirect | Tambahkan ob_start() di awal index.php dan ob_end_flush() di akhir |
| Class not found | Gunakan require_once __DIR__ . '/class/...' |
| Koneksi database gagal | Periksa config.php dan pastikan MySQL berjalan |
| CSS tidak tampil di URL bersih | Gunakan path absolut |

## Jawaban Pertanyaan Pemahaman

1. **Perbedaan class dan object.**
   Class adalah cetak biru yang mendefinisikan property dan method. Object adalah instance nyata dari class yang dibuat dengan operator `new`. Contoh: `Mobil` adalah class, sedangkan `$mobilA = new Mobil();` dan `$mobilB = new Mobil("Hijau", "Toyota", 250000000);` adalah dua object berbeda dengan data masing-masing.

2. **Fungsi constructor dan kapan `__construct()` dijalankan.**
   Constructor berfungsi memberi nilai awal pada property saat object dibuat. `__construct()` dijalankan otomatis tepat ketika object dibuat dengan `new`, tanpa perlu dipanggil manual.

3. **Perbedaan public, private, dan protected.**
   - `public`: dapat diakses dari dalam dan luar class.
   - `private`: hanya dapat diakses dari class yang mendeklarasikannya.
   - `protected`: dapat diakses dari class itu sendiri dan class turunannya.

4. **Fungsi `$this` di dalam method class.**
   `$this` adalah referensi ke object yang sedang menjalankan method. Dengan `$this->warna`, method mengakses property milik object tersebut, sehingga setiap object mengelola datanya sendiri.

5. **Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka.**
   File class hanya berisi deklarasi (definisi) class. Kode di dalamnya baru dijalankan setelah file dimuat dengan `require_once`, object dibuat dengan `new`, dan method dipanggil. Karena itu file class aman dipakai ulang oleh banyak halaman.

6. **Alur penggunaan class Form dari membuat object hingga menampilkan form.**
   1. Muat file dengan `require_once __DIR__ . '/class/Form.php';`
   2. Buat object: `$form = new Form("simpan.php", "Simpan Data");`
   3. Tambahkan field dengan `$form->addField(...)` untuk setiap input.
   4. Tampilkan form dengan `$form->displayForm();`

7. **Tanggung jawab class Database.**
   Class Database mengelola koneksi ke database dan menjalankan operasi data (select, insert, update, delete). Dengan begitu halaman aplikasi tidak perlu menulis kode koneksi dan query berulang, dan penanganan error serta prepared statement terpusat di satu tempat.

8. **Mengapa konfigurasi koneksi dipisahkan dari class Database.**
   - Class dapat dipakai ulang di lingkungan berbeda tanpa diubah.
   - Host, username, password, dan nama database mudah diganti hanya di `config.php`.
   - Kredensial dapat dikecualikan dari repository publik (misalnya lewat `.gitignore`).

9. **Perbedaan module dan template.**
   Module adalah halaman atau fitur aplikasi yang dikelompokkan per topik (misalnya `module/artikel/`), isinya berbeda-beda. Template adalah komponen layout bersama (`header.php`, `sidebar.php`, `footer.php`) yang membungkus semua modul agar tampilan konsisten.

10. **Fungsi `index.php` sebagai front controller.**
    Semua request masuk lewat satu pintu, yaitu `index.php`. File ini memuat class library, membaca URL, menentukan route, memasang template, menjalankan modul yang sesuai, dan menampilkan halaman 404 untuk route yang tidak terdaftar.

11. **Cara `.htaccess` meneruskan URL ke `index.php`.**
    `RewriteEngine On` mengaktifkan rewrite. Dua `RewriteCond` (`!-f` dan `!-d`) memastikan permintaan bukan file atau direktori yang benar-benar ada. Lalu `RewriteRule ^(.*)$ index.php/$1 [QSA,L]` meneruskan path ke `index.php` sebagai `PATH_INFO`, sehingga URL cukup `/artikel/tambah` tanpa menulis `index.php`. Flag `QSA` mempertahankan query string, dan `L` menghentikan pemrosesan aturan berikutnya.

12. **Mengapa router perlu whitelist route.**
    Whitelist hanya mengizinkan route yang terdaftar untuk dijalankan. Jika path file dibentuk langsung dari input URL tanpa validasi, penyerang dapat memanggil file yang tidak direncanakan (misalnya `../config.php`). Route di luar whitelist otomatis menghasilkan 404.

13. **Risiko SQL injection dan bagaimana prepared statement mengurangi risikonya.**
    SQL injection terjadi saat input pengguna digabung langsung ke string SQL, sehingga penyerang dapat mengubah query untuk membaca, mengubah, atau menghapus data. Contoh: input `' OR '1'='1` pada query `WHERE nama='$nama'` mengembalikan seluruh data. Prepared statement mengirim struktur query terlebih dahulu dan nilai dikirim terpisah lewat `bind_param`, sehingga input selalu diperlakukan sebagai data, bukan perintah SQL.

14. **Alur request browser hingga konten modul ditampilkan.**
    1. Browser mengirim request, misalnya `/lab10_php_oop/artikel/tambah`.
    2. Apache menerapkan aturan `.htaccess` dan meneruskan request ke `index.php`.
    3. `index.php` memuat class library, membaca `PATH_INFO`, dan memilih route dari whitelist.
    4. `template/header.php` (beserta sidebar) dimuat.
    5. Modul (`module/artikel/tambah.php`) dijalankan dengan memakai `Form.php` dan `Database.php`.
    6. `template/footer.php` dimuat, lalu respons HTML dikirim ke browser.
