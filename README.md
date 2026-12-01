# LAB10 PHP OOP — Praktikum Pemrograman Web

## 1. Deskripsi Praktikum

Praktikum 10 membahas Object-Oriented Programming (OOP) pada PHP dan pengembangan aplikasi menggunakan framework modular. Materi meliputi pembuatan class dan object, penggunaan class library, pembuatan form dinamis, koneksi database, integrasi form dengan database, routing, template, dan CRUD artikel.

Praktikum ini bertujuan agar program PHP dapat dibuat lebih terstruktur, mudah dikembangkan, dan dapat menggunakan kembali class yang telah dibuat.

---

## 2. Tujuan Praktikum

1. Memahami konsep Class dan Object pada PHP.
2. Memahami property, method, constructor, dan visibility.
3. Membuat class Mobil dan class Mahasiswa.
4. Membuat class Form untuk menghasilkan berbagai jenis input.
5. Membuat koneksi database menggunakan class Database.
6. Mengintegrasikan Form dengan Database.
7. Memahami routing, template, dan modularisasi aplikasi.
8. Mengimplementasikan CRUD artikel.
9. Memahami penggunaan halaman 404 untuk URL yang tidak ditemukan.

---

## 3. Perangkat yang Digunakan

- Windows
- XAMPP
- Apache
- MySQL/MariaDB
- PHP
- Visual Studio Code
- Browser Google Chrome

---

## 4. Langkah-Langkah Pengerjaan Praktikum

### Langkah 1 — Membuat Folder Project

1. Buka folder XAMPP.
2. Masuk ke direktori `htdocs`.
3. Buat folder baru dengan nama `lab10_php_oop`.
4. Buka folder tersebut menggunakan Visual Studio Code.
5. Siapkan file dan folder yang diperlukan untuk praktikum.

Lokasi project:

`C:\xampp\htdocs\lab10_php_oop`
<img width="1920" height="1080" alt="Screenshot (245)" src="https://github.com/user-attachments/assets/67c07dcf-c18e-411e-b409-2e28621dbb69" />


### Langkah 2 — Membuat Class Mobil

1. Buat file `mobil.php`.
2. Buat class `Mobil`.
3. Tambahkan property warna, merk, dan harga.
4. Gunakan visibility `private`.
5. Buat constructor `__construct()` untuk mengisi nilai awal.
6. Buat method `gantiWarna()` untuk mengubah warna mobil.
7. Buat method `tampilkanInfo()` untuk menampilkan informasi mobil.
8. Buat object menggunakan keyword `new`.
9. Jalankan file melalui browser.

URL pengujian:

`http://localhost/lab10_php_oop/mobil.php`
<img width="1920" height="1080" alt="Screenshot (246)" src="https://github.com/user-attachments/assets/e358edb3-b951-4370-893a-6531ed6cd3d8" />


Hasil pengujian: Class Mobil digunakan untuk membuat object mobil dengan data berbeda dan menampilkan informasi mobil.

### Langkah 3 — Latihan 1 Class Mahasiswa

1. Buat file `mahasiswa.php`.
2. Buat class `Mahasiswa`.
3. Tambahkan property NIM, nama, dan program studi.
4. Buat constructor untuk mengisi data mahasiswa.
5. Buat method `tampilkanData()`.
6. Buat method `ubahProgramStudi()`.
7. Buat tiga object mahasiswa dengan data berbeda.
8. Tampilkan data masing-masing mahasiswa.
9. Uji perubahan program studi pada salah satu object.

URL pengujian:

`http://localhost/lab10_php_oop/mahasiswa.php`
<img width="1920" height="1080" alt="Screenshot (246)" src="https://github.com/user-attachments/assets/0995e737-2afc-4724-80d5-97a8b9390854" />


Hasil pengujian: Setiap object mahasiswa memiliki data masing-masing. Perubahan data pada satu object tidak otomatis mengubah object lainnya.

### Langkah 4 — Membuat Class Form

1. Buat folder `class`.
2. Buat file `Form.php` di dalam folder tersebut.
3. Buat class `Form`.
4. Tambahkan property untuk menyimpan field, action, dan tombol submit.
5. Buat constructor untuk menentukan action form dan nama tombol.
6. Buat method `addField()` untuk menambahkan input.
7. Buat method `displayForm()` untuk menampilkan form.
8. Tambahkan dukungan jenis input text, password, textarea, select, radio, dan checkbox.
9. Gunakan class Form pada file `form_input.php`.
10. Uji seluruh jenis input melalui browser.

URL pengujian:

`http://localhost/lab10_php_oop/form_input.php`
<img width="1920" height="1080" alt="Screenshot (244)" src="https://github.com/user-attachments/assets/6c4ae9c1-9559-4777-a6ff-5580dac2a44c" />


Hasil pengujian: Form dapat menampilkan berbagai jenis input HTML melalui class Form.

### Langkah 5 — Konfigurasi dan Koneksi Database

1. Buka XAMPP Control Panel.
2. Aktifkan Apache dan MySQL.
3. Buka phpMyAdmin.
4. Import file database SQL.
5. Pastikan database `latihan_oop` berhasil dibuat.
6. Pastikan tabel `users` dan `artikel` tersedia.
7. Buat file `config.php` untuk menyimpan konfigurasi database.
8. Buat file `class/Database.php`.
9. Buat class Database untuk mengelola koneksi database.
10. Uji koneksi melalui file `test_koneksi.php`.

URL pengujian:

`http://localhost/lab10_php_oop/test_koneksi.php`
<img width="1920" height="1080" alt="Screenshot (247)" src="https://github.com/user-attachments/assets/aa740a17-ad41-4e39-890e-d1034db539a2" />


Hasil pengujian: PHP dapat terhubung ke database MySQL/MariaDB melalui class Database.

### Langkah 6 — Integrasi Form dengan Database

1. Buat file `form_user.php`.
2. Muat class Form dan Database menggunakan `require_once`.
3. Buat form input nama dan email.
4. Gunakan method POST untuk mengirim data.
5. Lakukan validasi nama dan email.
6. Gunakan class Database untuk menyimpan data.
7. Tampilkan pesan berhasil atau gagal.
8. Uji pengiriman data melalui browser.
9. Periksa data yang tersimpan pada tabel `users` di phpMyAdmin.

URL pengujian:

`http://localhost/lab10_php_oop/form_user.php`
<img width="1920" height="1080" alt="Screenshot (248)" src="https://github.com/user-attachments/assets/565aea55-198c-4bfb-8ae3-fa4250a29e35" />


Hasil pengujian: Form dapat digunakan untuk memasukkan data pengguna dan menyimpan data ke database.

### Langkah 7 — Routing, Template, dan CRUD Artikel

1. Buat folder `module/artikel`.
2. Buat halaman `index.php` untuk menampilkan daftar artikel.
3. Buat halaman tambah artikel.
4. Buat halaman ubah artikel.
5. Siapkan template header, sidebar, dan footer.
6. Buat `index.php` utama sebagai front controller.
7. Buat sistem routing untuk menentukan halaman berdasarkan URL.
8. Buat file `.htaccess` untuk mengatur URL rewrite.
9. Daftarkan route artikel pada router.
10. Uji halaman daftar artikel.
11. Uji penambahan artikel.
12. Uji pengubahan artikel.
13. Uji halaman yang tidak ditemukan.

URL pengujian:

- `http://localhost/lab10_php_oop/artikel/index`
  <img width="1920" height="1080" alt="Screenshot (249)" src="https://github.com/user-attachments/assets/1d7d1c4c-1334-4de8-bd69-b33b56941a35" />
- `http://localhost/lab10_php_oop/artikel/tambah`
  <img width="1920" height="1080" alt="Screenshot (250)" src="https://github.com/user-attachments/assets/051ef193-3119-4017-b852-4b72f1f2c7e7" />
- `http://localhost/lab10_php_oop/artikel/ubah`
- <img width="1920" height="1080" alt="Screenshot (251)" src="https://github.com/user-attachments/assets/518255c6-7fa2-4cab-aab9-f383fc492c38" />


Hasil pengujian: Routing digunakan untuk mengarahkan URL ke halaman modul artikel, sedangkan template digunakan untuk menyatukan tampilan aplikasi.

### Langkah 8 — Pengujian Halaman 404

1. Pastikan routing telah berjalan.
2. Buka URL halaman yang tidak terdaftar.
3. Gunakan URL `/admin/rahasia`.
4. Pastikan router tidak menampilkan halaman modul yang tidak terdaftar.
5. Pastikan aplikasi menampilkan pesan 404.

URL pengujian:

`http://localhost/lab10_php_oop/admin/rahasia`
<img width="1920" height="1080" alt="Screenshot (252)" src="https://github.com/user-attachments/assets/86c6bd2e-8d4e-4193-b2c5-10e9d54f40d8" />


Hasil pengujian: URL yang tidak terdaftar pada routing akan menghasilkan halaman 404 atau halaman tidak ditemukan.

---

## 5. Daftar URL Pengujian Praktikum

| No | URL | Materi |
|---|---|---|
| 1 | `localhost/lab10_php_oop/mobil.php` | Class Mobil |
| 2 | `localhost/lab10_php_oop/mahasiswa.php` | Latihan 1 Class Mahasiswa |
| 3 | `localhost/lab10_php_oop/form_input.php` | Class Form dan berbagai jenis input |
| 4 | `localhost/lab10_php_oop/test_koneksi.php` | Koneksi Database |
| 5 | `localhost/lab10_php_oop/form_user.php` | Integrasi Form dan Database |
| 6 | `localhost/lab10_php_oop/artikel/index` | Routing, template, dan CRUD artikel |
| 7 | `localhost/lab10_php_oop/admin/rahasia` | Pengujian halaman 404 |

---

## 6. Pertanyaan Pemahaman

### 1. Jelaskan perbedaan class dan object dengan contoh.

Class adalah cetak biru atau rancangan untuk membuat object. Object merupakan hasil nyata dari class yang memiliki data dan perilaku.

Contoh:

```php
class Mobil {
    public $merk = "Toyota";
}

$mobil = new Mobil();
```

Class `Mobil` merupakan cetak biru, sedangkan `$mobil` adalah object yang dibuat dari class tersebut.

### 2. Apa fungsi constructor dan kapan `__construct()` dijalankan?

Constructor berfungsi untuk memberikan nilai awal pada property object. Method `__construct()` dijalankan secara otomatis ketika object dibuat menggunakan keyword `new`.

### 3. Jelaskan perbedaan public, private, dan protected.

- `public`: dapat diakses dari luar maupun dalam class.
- `private`: hanya dapat diakses dari class yang mendeklarasikannya.
- `protected`: dapat diakses dari class itu sendiri dan class turunannya.

### 4. Apa fungsi `$this` di dalam method class?

`$this` digunakan untuk merujuk pada object yang sedang digunakan di dalam class. `$this` dapat digunakan untuk mengakses property dan method milik object tersebut.

Contoh:

```php
$this->warna = $warna;
```

Kode tersebut digunakan untuk mengisi property warna milik object saat ini.

### 5. Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?

Class library berisi definisi class, property, dan method. File tersebut berfungsi sebagai pustaka kode yang digunakan oleh file aplikasi lain. Class library tidak menghasilkan tampilan halaman kecuali terdapat kode yang secara khusus menjalankan output.

### 6. Jelaskan alur penggunaan class Form dari membuat object hingga menampilkan form.

Alurnya adalah:

1. Memanggil file class Form menggunakan `require_once`.
2. Membuat object Form menggunakan keyword `new`.
3. Menambahkan field menggunakan method `addField()`.
4. Menentukan nama, label, jenis input, dan pilihan input.
5. Memanggil method `displayForm()`.
6. Form HTML ditampilkan pada browser.

### 7. Apa tanggung jawab class Database?

Class Database bertanggung jawab mengelola koneksi ke database serta operasi data seperti menjalankan query, membaca data, menambahkan data, mengubah data, dan menghapus data.

### 8. Mengapa konfigurasi koneksi dipisahkan dari class Database?

Konfigurasi koneksi dipisahkan agar pengaturan host, username, password, dan nama database lebih mudah dikelola. Pemisahan ini membuat program lebih terstruktur dan memudahkan perubahan konfigurasi tanpa harus mengubah seluruh class Database.

### 9. Apa perbedaan module dan template?

Module berisi fitur atau halaman aplikasi, misalnya daftar artikel, tambah artikel, dan ubah artikel.

Template berisi komponen tampilan yang digunakan bersama, misalnya header, sidebar, dan footer.

### 10. Apa fungsi index.php sebagai front controller?

`index.php` berfungsi sebagai gerbang utama aplikasi. File ini menerima request, membaca URL, menentukan route, dan mengarahkan request ke modul yang sesuai.

### 11. Bagaimana .htaccess meneruskan URL ke index.php?

`.htaccess` menggunakan aturan URL rewrite melalui Apache. URL yang tidak mengarah pada file atau direktori fisik dapat diteruskan ke `index.php` sehingga router dapat menentukan halaman yang diminta.

### 12. Mengapa router perlu whitelist route?

Whitelist route digunakan untuk membatasi URL yang boleh diakses. Router hanya menjalankan halaman yang telah didaftarkan sehingga mengurangi risiko akses ke file yang tidak seharusnya dijalankan.

### 13. Apa risiko SQL injection dan bagaimana prepared statement membantu menguranginya?

SQL injection adalah serangan yang memanfaatkan input pengguna untuk memanipulasi perintah SQL.

Prepared statement membantu mengurangi risiko tersebut dengan memisahkan perintah SQL dari nilai input. Input diperlakukan sebagai parameter data, bukan sebagai bagian dari perintah SQL.

### 14. Jelaskan alur request browser hingga konten modul ditampilkan.

Alur aplikasi adalah:

1. Browser mengirim request URL.
2. Apache menerima request.
3. `.htaccess` menerapkan URL rewrite.
4. Request diteruskan ke `index.php`.
5. Router membaca URL dan menentukan route.
6. Aplikasi memuat template.
7. Router menjalankan modul yang sesuai.
8. Modul menghasilkan konten HTML.
9. Template menampilkan layout halaman.
10. Hasil HTML dikirim kembali ke browser.

---

## 7. Kesimpulan Praktikum

Praktikum PHP OOP dan Framework Modular memberikan pemahaman mengenai pembuatan aplikasi PHP menggunakan konsep Object-Oriented Programming. Class dan object membantu mengelompokkan data serta perilaku program, sedangkan class library memungkinkan kode digunakan kembali.

Class Form digunakan untuk membuat input secara dinamis, dan class Database digunakan untuk mengelola koneksi serta operasi database. Integrasi kedua class tersebut memungkinkan aplikasi menerima input dan menyimpan data pengguna.

Routing, module, dan template membantu membangun aplikasi dengan struktur yang lebih terorganisasi. Front controller digunakan sebagai gerbang utama, routing menentukan halaman yang ditampilkan, module mengelola fitur, dan template menyatukan tampilan.

Dengan menerapkan konsep tersebut, aplikasi PHP menjadi lebih terstruktur, mudah dikembangkan, dan lebih mudah dipelihara.

---

## 8. Kendala dan Solusi

| Kendala | Solusi |
|---|---|
| File PHP tidak dapat dibuka | Memastikan Apache berjalan dan URL menggunakan localhost. |
| Class tidak ditemukan | Memeriksa lokasi file dan penggunaan `require_once`. |
| Koneksi database gagal | Memeriksa konfigurasi database dan memastikan MySQL berjalan. |
| Data tidak tersimpan | Memeriksa input POST, query, dan struktur tabel. |
| URL routing tidak berjalan | Memeriksa `.htaccess`, `mod_rewrite`, dan konfigurasi Apache. |
| Halaman menampilkan 404 | Memeriksa route yang terdaftar pada router. |

---

## 9. Penutup

Praktikum 10 telah disusun untuk mempelajari PHP OOP, penggunaan class library, form dinamis, database, integrasi form dengan database, routing, template, dan CRUD artikel.

Seluruh proses praktikum dilakukan melalui XAMPP, Visual Studio Code, PHP, MySQL/MariaDB, dan browser.

Repository: **Lab10Web**

