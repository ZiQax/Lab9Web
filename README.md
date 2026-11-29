<p align="center">
  <img src="img/image-1.png" alt="Logo Universitas Pelita Bangsa" width="180">
</p>

<h1 align="center">Laporan Hasil Praktikum 8 — Pemrograman Web: Modularisasi PHP</h1>

<p align="center">
  <strong>Nama:</strong> Angga Qomaruzzaman &nbsp;|&nbsp;
  <strong>NIM:</strong> 312510158 &nbsp;|&nbsp;
  <strong>Kelas:</strong> I.25.3C<br>
  <strong>Universitas Pelita Bangsa</strong>
</p>

---

## Daftar Isi
1. [Persiapan Direktori & Percobaan `include` vs `require_once`](#1-persiapan-direktori--percobaan-include-vs-require_once)
   - [Analisis Detail Error pada Gambar](#analisis-detail-error-pada-gambar)
2. [Membuat Template Layout Modular dengan PHP](#2-membuat-template-layout-modular-dengan-php)
3. [Implementasi `Function` & Sentralisasi `helpers.php`](#3-implementasi-function--sentralisasi-helpersphp)
4. [Struktur Direktori Aplikasi & Routing dengan Whitelist](#4-struktur-direktori-aplikasi--routing-dengan-whitelist)
5. [Integrasi dengan Aplikasi Database (CRUD) Praktikum Sebelumnya](#5-integrasi-dengan-aplikasi-database-crud-praktikum-sebelumnya)
6. [Tantangan Mandiri](#6-tantangan-mandiri)
7. [Dokumentasi Git & Push ke GitHub (`Lab9Web`)](#7-dokumentasi-git--push-ke-github-lab9web)
8. [Jawaban Pertanyaan Pemahaman](#8-jawaban-pertanyaan-pemahaman)

---

## 1. Persiapan Direktori & Percobaan `include` vs `require_once`

### 1.1 Membuat Folder Kerja
Membuat direktori `lab9_php_modular` di dalam *docroot* web server (`C:\laragon\www\htdocs\Lab9Web\lab9_php_modular`).

![Membuat folder lab9_php_modular](img/image-2.png)

### 1.2 Membuat `pesan.php` dan `include-uji.php`
Membuat file `pesan.php` yang berisi perintah cetak teks sederhana, kemudian memanggilnya dari `include-uji.php` menggunakan pernyataan `include`.

* **Kode `pesan.php`:**
  ![Kode pesan.php](img/image-3.png)

* **Kode `include-uji.php`:**
  ![Kode include-uji.php](img/image-5.png)

* **Hasil Eksekusi Normal di Browser:**
  ![Output normal include-uji.php](img/image-4.png)

---

### Analisis Detail Error pada Gambar

Pada praktikum ini dilakukan pengujian untuk mengamati perbedaan perilaku PHP ketika file yang dipanggil tidak ditemukan (dengan mengubah nama `pesan.php` menjadi `pesen.php` atau salah mengetik nama file menjadi `psan.php`).

![Perubahan nama file menjadi pesen.php](img/image-6.png)

#### A. Error pada `include` (`Warning` — Eksekusi Tetap Berjalan)
![Error Warning pada include](img/image-8.png)

* **Pesan Error:**
  ```text
  Warning: include(C:\laragon\www\htdocs\Lab9Web\lab9_php_modular/pesan.php): Failed to open stream: No such file or directory in C:\laragon\www\htdocs\Lab9Web\lab9_php_modular\include-uji.php on line 4
  Warning: include(): Failed opening 'C:\laragon\www\htdocs\Lab9Web\lab9_php_modular/pesan.php' for inclusion (include_path='.;C:/laragon/etc/php/pear') in C:\laragon\www\htdocs\Lab9Web\lab9_php_modular\include-uji.php on line 4
  ```
* **Penjelasan Teknis:**
  1. **Penyebab:** File `pesan.php` tidak ditemukan di direktori tujuan karena nama filenya telah diubah menjadi `pesen.php`.
  2. **Dampak Eksekusi:** Konstruksi `include` hanya menghasilkan pesan peringatan bertipe **`Warning`** (*non-fatal error*). Interpreter PHP **tidak menghentikan program** dan tetap mengeksekusi baris kode di bawahnya (`echo "Sesudah pemanggilan<br>";`).

#### B. Error pada `require_once` (`Fatal error` — Eksekusi Langsung Berhenti)
![Kode salah panggil psan.php dengan require_once](img/image-9.png)
![Fatal error pada require_once](img/image-7.png)

* **Pesan Error:**
  ```text
  Warning: require_once(C:\laragon\www\htdocs\Lab9Web\lab9_php_modular/psan.php): Failed to open stream: No such file or directory in C:\laragon\www\htdocs\Lab9Web\lab9_php_modular\include-uji.php on line 4
  Fatal error: Uncaught Error: Failed opening required 'C:\laragon\www\htdocs\Lab9Web\lab9_php_modular/psan.php' (include_path='.;C:/laragon/etc/php/pear') in C:\laragon\www\htdocs\Lab9Web\lab9_php_modular\include-uji.php:4 Stack trace: #0 {main} thrown in C:\laragon\www\htdocs\Lab9Web\lab9_php_modular\include-uji.php on line 4
  ```
* **Penjelasan Teknis:**
  1. **Penyebab:** Pada baris ke-4 file `include-uji.php`, pemanggilan file sengaja ditulis salah menjadi `require_once __DIR__ . '/psan.php';` (*typo* dari `pesan.php`).
  2. **Dampak Eksekusi:** Ketika file target gagal dimuat, `require_once` (maupun `require`) memicu **`Fatal error: Uncaught Error: Failed opening required ...`** beserta *stack trace*. Seluruh eksekusi skrip PHP **langsung dihentikan total** pada baris ke-4, sehingga perintah `echo "Sesudah pemanggilan<br>";` di baris ke-5 tidak pernah dijalankan.

| Aspek | `include` | `require` / `require_once` |
| :--- | :--- | :--- |
| **Jenis Error jika File Hilang** | `Warning` (*E_WARNING*) | `Warning` + `Fatal error` (*E_COMPILE_ERROR*) |
| **Baris Kode Setelahnya** | **Tetap dijalankan** | **Berhenti total** (tidak dijalankan) |
| **Penggunaan Ideal** | Komponen opsional / non-kritis | File inti (koneksi database, konfigurasi, *header*/*footer*) |

---

## 2. Membuat Template Layout Modular dengan PHP

### 2.1 Struktur File Awal
Memisahkan kerangka tampilan (`header.php`, `footer.php`, `style.css`) dari halaman konten (`home.php`, `about.php`, `kontak.php`).

![Struktur file awal](img/image-10.png)

### 2.2 Implementasi Kode Template & Halaman
* **Membuat `header.php`:**
  ![Kode header.php](img/image-11.png)

* **Membuat `footer.php`:**
  ![Kode footer.php](img/image-12.png)

* **Membuat `home.php`:**
  ![Kode home.php](img/image-13.png)

* **Membuat `about.php`:**
  ![Kode about.php](img/image-14.png)

* **Membuat `style.css`:**
  ![Kode style.css](img/image-15.png)

### 2.3 Hasil Tampilan & Analisis Hasil
* **Tampilan Halaman Home (`home.php`):**
  ![Tampilan Halaman Home](img/image-16.png)

* **Tampilan Halaman Tentang (`about.php`):**
  ![Tampilan Halaman About](img/image-17.png)

* **Uji Perubahan Menu Navigasi di `header.php`:**
  Mengubah label navigasi menjadi `Beranda`, `About`, dan `Kontak`.
  ![Perubahan teks navigasi](img/image-18.png)
  ![Hasil tampilan setelah navigasi diubah](img/image-19.png)

* **Ringkasan Analisis:**
  * Bagian yang digunakan bersama di semua halaman adalah **header, navigasi, dan footer**.
  * Mengubah teks label pada `<nav>` tidak menyebabkan error karena hanya berupa teks tampilan HTML tanpa validasi rute khusus.
  * Konten utama tidak diletakkan di dalam `header.php` karena sifat konten selalu berubah dinamis mengikuti halaman yang diakses pengguna.
  * Manfaat utama `require_once` adalah efisiensi pemeliharaan kode (*maintainability*), menghindari duplikasi kode, dan mencegah error akibat pemanggilan file ganda.

---

## 3. Implementasi `Function` & Sentralisasi `helpers.php`

### 3.1 Fungsi Konversi Suhu (`KonversiCelciusToFahrenheit`)
Fungsi mengembalikan hasil perhitungan suhu dari Celcius ke Fahrenheit dengan rumus $(C \times \frac{9}{5}) + 32$.

* **Kode `func.php`:**
  ![Kode func.php](img/image-21.png)
* **Output Browser:**
  ![Output KonversiCelciusToFahrenheit](img/image-20.png)

### 3.2 Fungsi Predikat Nilai (`KonversiStatusNilai`)
Fungsi mengevaluasi rentang nilai mahasiswa (`>= 80` = `A`, `>= 70` = `B`, selainnya = `C`).

* **Kode Fungsi Predikat Nilai:**
  ![Kode KonversiStatusNilai](img/image-23.png)
* **Output Browser:**
  ![Output KonversiStatusNilai](img/image-22.png)

### 3.3 Fungsi Total Belanja (`hitungTotalBelanja`)
Fungsi menghitung total pembayaran dari perkalian `$harga * $jumlah` dan memformatnya ke dalam format Rupiah.

* **Kode `funcTb.php`:**
  ![Kode funcTb.php](img/image-25.png)
* **Output Browser:**
  ![Output hitungTotalBelanja](img/image-24.png)

### 3.4 Memindahkan Seluruh Fungsi ke `helpers.php`
Seluruh fungsi digabungkan ke dalam satu file `helpers.php` lalu dipanggil dari dua halaman berbeda (`home.php` dan `about.php`).

* **Kode `helpers.php`:**
  ![Kode helpers.php](img/image-27.png)
* **Hasil Pemanggilan di Halaman `home.php`:**
  ![Pemanggilan helpers.php di home.php](img/image-26.png)
* **Hasil Pemanggilan di Halaman `about.php`:**
  ![Pemanggilan helpers.php di about.php](img/image-28.png)

---

## 4. Struktur Direktori Aplikasi & Routing dengan Whitelist

### 4.1 Penataan Struktur Direktori
Menata proyek modular ke dalam direktori `assets/`, `config/`, `helpers/`, `modules/`, `views/`, dan entry point tunggal `index.php`.

![Struktur direktori project](img/image-29.png)

### 4.2 Implementasi Router Whitelist & Halaman Modul
Router membaca parameter URL `$_GET['page']` (contoh: `http://localhost/project/index.php?page=user/list`), memvalidasi terhadap daftar `$routes` yang diizinkan (*whitelist*), dan menampilkan halaman `views/404.php` jika rute tidak terdaftar.

* **Implementasi Router di `index.php`:**
  ![Implementasi router dengan whitelist](img/image-30.png)
* **Contoh Modul (`modules/user/list.php` & `add.php`):**
  ![Contoh file modul user](img/image-31.png)
* **Halaman Error (`views/404.php`):**
  ![Halaman 404.php](img/image-32.png)

### 4.3 Pengujian Rute Valid & Rute Tidak Terdaftar
1. **Akses Default Dashboard (`http://localhost/project/index.php`):**
   ![Tampilan Dashboard default](img/image-33.png)

2. **Akses Daftar Pengguna (`?page=user/list`):**
   ![URL user/list](img/image-34.png)
   ![Tampilan modul Data Pengguna](img/image-35.png)
   ![Tampilan Dashboard Data Barang](img/image-36.png)

3. **Akses Form Tambah Pengguna (`?page=user/add`):**
   ![URL user/add](img/image-37.png)
   ![Tampilan form Tambah Pengguna](img/image-38.png)

4. **Pengujian Rute Tidak Terdaftar (`?page=admin/rahasia`), Parameter Salah (`?page=page`), dan Parameter Kosong (`?page=`):**
   Aplikasi menangani permintaan dengan aman dengan mengembalikan status HTTP `404` dan merender `views/404.php` tanpa mengekspos struktur file server.
   ![URL admin/rahasia](img/image-40.png)
   ![Tampilan halaman 404](img/image-39.png)
   ![URL page=page](img/image-42.png)
   ![Tampilan uji parameter](img/image-41.png)
   ![URL page kosong](img/image-43.png)

---

## 5. Integrasi dengan Aplikasi Database (CRUD) Praktikum Sebelumnya

### 5.1 Refaktorisasi Struktur Proyek CRUD
Menyalin proyek CRUD barang dari praktikum sebelumnya ke folder `project` dan memecahnya ke dalam direktori `assets`, `config`, `helpers`, `modules`, dan `views`.

![Folder project](img/image-44.png)
![Subdirektori modular](img/image-45.png)

### 5.2 Pemisahan Koneksi Database, Views, Helpers, dan Modul
* **Konfigurasi Database (`config/database.php`):**
  Dimuat menggunakan `require_once __DIR__ . '/../config/database.php';` untuk mencegah koneksi ganda.
  ![Koneksi database modular](img/image-47.png)

* **Template `views/header.php` dan `views/footer.php`:**
  ![views/header.php](img/image-48.png)
  ![views/footer.php](img/image-46.png)

* **Fungsi Bantuan Umum (`helpers/functions.php`):**
  Berisi fungsi sanitasi XSS `e($text)`, format mata uang `formatRupiah()`, penanda opsi terpilih `isSelect()`, dan validasi input `wajibDiisi()`.
  ![helpers/functions.php](img/image-49.png)

* **Pengelompokan Modul CRUD (`modules/user/`):**
  ![Struktur modules/user](img/image-50.png)

### 5.3 Penyesuaian Tautan & Pengujian Fitur CRUD
Seluruh tautan navigasi dan aksi (`Tambah Barang`, `Ubah`, `Hapus`) disesuaikan menggunakan pola `index.php?page=...`. Hasil pengujian menunjukkan tampilan *header* dan *footer* konsisten di seluruh halaman **Data Barang**, **Tambah Barang**, dan **Ubah Barang**.

---

## 6. Tantangan Mandiri

1. **Menu Aktif (*Active Navigation*):**
   Menambahkan fungsi helper `setActive($targetRoutes, $currentRoute)` di `helpers/functions.php` untuk memberikan class `active` secara otomatis pada tombol navigasi yang sedang dibuka.
2. **Pesan Flash CRUD (*Flash Message*):**
   Membuat fungsi `setFlash($type, $message)` berbasis `$_SESSION['flash']` untuk menampilkan notifikasi sukses (misalnya *"Data barang berhasil dihapus."*) maupun pesan error setelah operasi CRUD.
3. **Pembatasan Akses & Autentikasi Pengguna:**
   Mendaftarkan rute terproteksi ke dalam array `$protectedRoutes` (`dashboard`, `user/list`, `user/add`, `user/edit`, `user/delete`) pada `index.php`, serta menambahkan modul `auth/login.php` dan `auth/logout.php` lengkap dengan validasi input form.
4. **URL Rewrite dengan `.htaccess`:**
   Mengaktifkan `mod_rewrite` Apache melalui file `.htaccess` sehingga URL dapat diakses secara bersih tanpa menulis `index.php?page=`:
   ```apache
   <IfModule mod_rewrite.c>
       RewriteEngine On

       # Abaikan rewrite jika request mengarah ke file atau folder fisik (CSS, JS, gambar)
       RewriteCond %{REQUEST_FILENAME} !-f
       RewriteCond %{REQUEST_FILENAME} !-d

       # Arahkan seluruh permintaan rute ke index.php?page=...
       RewriteRule ^(.*)$ index.php?page=$1 [QSA,L]
   </IfModule>
   ```

---

## 7. Dokumentasi Git & Push ke GitHub (`Lab9Web`)

1. Membuat repositori baru di GitHub dengan nama **`Lab9Web`** (`github.com/ZiQax/Lab9Web`).
2. Melakukan *clone* repositori ke direktori lokal `C:/laragon/www/htdocs`:
   ```bash
   git clone https://github.com/ZiQax/Lab9Web.git
   ```
3. Masuk ke direktori `Lab9Web`, menambahkan seluruh file proyek (`lab9_php_modular/`), melakukan *commit*, dan mengunggahnya ke branch `main`:
   ```bash
   git add .
   git commit -m "new:feat"
   git push origin main
   ```

---

## 8. Jawaban Pertanyaan Pemahaman

1. **Pengertian modularisasi program dan manfaatnya:**
   Modularisasi adalah teknik memecah kode program yang besar menjadi bagian-bagian kecil yang terpisah dan independen berdasarkan fungsinya. Manfaatnya meliputi:
   * Mempermudah pemeliharaan dan pelacakan error (*maintainability*);
   * Memungkinkan kode digunakan ulang di berbagai halaman (*reusability*);
   * Membuat struktur proyek lebih rapi dan memudahkan kolaborasi tim.
2. **Perbedaan `include` dan `require` saat file tidak ditemukan:**
   `include` hanya memunculkan pesan peringatan (`Warning`) dan skrip PHP tetap melanjutkan eksekusi baris kode berikutnya, sedangkan `require` memicu kesalahan fatal (`Fatal error`) yang langsung menghentikan seluruh eksekusi program.
3. **Alasan penggunaan `require_once` untuk konfigurasi database:**
   `require_once` menjamin file koneksi database hanya dimuat satu kali dalam satu siklus eksekusi sehingga mencegah pembuatan koneksi ganda atau error deklarasi ulang, sekaligus memastikan program langsung berhenti jika file konfigurasi tersebut hilang.
4. **Perbedaan parameter, argumen, dan nilai `return`:**
   * **Parameter:** Variabel penampung yang ditulis saat mendefinisikan fungsi.
   * **Argumen:** Nilai nyata yang dikirimkan ketika fungsi dipanggil.
   * **Nilai `return`:** Hasil akhir yang dikembalikan oleh fungsi agar dapat disimpan ke variabel atau diolah lebih lanjut.
5. **Alasan pemisahan `header` dan `footer` dari konten halaman:**
   Menghindari penulisan ulang kode HTML yang berulang di setiap halaman (seperti tag `<head>`, pemanggilan CSS, dan menu navigasi), menjaga konsistensi tata letak, serta memudahkan pembaruan tampilan cukup dari satu file saja.
6. **Fungsi `index.php` pada pola routing:**
   Berperan sebagai *front controller* (pintu masuk tunggal) yang menerima semua permintaan URL, mengecek pembatasan akses (*login*), memetakan parameter rute ke file modul atau *view* yang sesuai, serta menyusun kerangka halaman secara utuh.
7. **Alasan router menggunakan *whitelist* rute:**
   Membatasi agar aplikasi hanya memuat daftar rute dan file yang resmi terdaftar, sehingga mencegah akses ilegal ke file internal sistem dan memastikan rute yang tidak valid diarahkan dengan aman ke halaman `404 Not Found`.
8. **Risiko menggabungkan input `page` langsung ke path `require`:**
   Membuka celah keamanan **Local File Inclusion (LFI)** dan **Directory Traversal** (misalnya lewat manipulasi URL `../`), yang memungkinkan penyerang membaca file sensitif di server (seperti kredensial database atau file konfigurasi sistem) maupun mengeksekusi skrip berbahaya.