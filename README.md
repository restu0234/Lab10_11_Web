# Laporan Praktikum: Aplikasi Modular CRUD Berbasis PHP OOP

## Identitas Praktikum
- **Nama:** Restu Aji Prasetyo
- **NIM:** 312510034
- **Kelas:** I253C
- **Program Studi:** Teknik Informatika
- **Institusi:** Universitas Pelita Bangsa
- **Direktori Proyek:** `/lab10_php_oop`

---

## 1. Tujuan Praktikum
1. Memahami konsep dasar Pemrograman Berorientasi Objek (*Object-Oriented Programming* / OOP) di PHP menggunakan *class*, *property*, *constructor*, dan *method*.
2. Merancang dan membangun basis data serta tabel-tabel pendukung aplikasi (`users`, `artikel`, `kategori`, dan `data_barang`).
3. Mengimplementasikan form input dinamis beserta pemrosesan data dengan metode `POST`.
4. Membangun aplikasi web modular CRUD berbasis pola *front controller* (`index.php`), *layout* terpusat, autentikasi sesi, proteksi rute, serta pembatasan akses data sensitif.

---

## 2. Pengenalan Konsep OOP (`mobil.php`)
Tahap awal praktikum menguji pembuatan *class*, instansiasi objek, serta pemanggilan *method* untuk mengubah nilai properti objek secara dinamis.

![Hasil Eksekusi mobil.php](media/Screenshot_1.png)

- **Keterangan Hasil (`/media/Screenshot_1.png`):**
  - **Mobil pertama:** `Merk: BMW`, `Warna: Biru`, `Harga: Rp 10.000.000`.
  - **Mobil pertama setelah ganti warna:** `Warna` berubah menjadi `Merah` melalui pemanggilan *method* pengubah properti objek.
  - **Mobil kedua:** `Merk: Toyota`, `Warna: Hijau`, `Harga: Rp 250.000.000`.

---

## 3. Pembuatan Basis Data dan Tabel (`latihan_oop`)
Basis data `latihan_oop` dibuat melalui phpMyAdmin dengan *charset* `utf8mb4` beserta tabel pendukung untuk aplikasi modular.

![Query Pembuatan Database dan Tabel](media/Screenshot_2.png)

![Hasil Eksekusi Query SQL di phpMyAdmin](media/Screenshot_3.png)

- **Keterangan Hasil (`/media/Screenshot_2.png` & `/media/Screenshot_3.png`):**
  - Membuat basis data `latihan_oop` (`CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;`).
  - Membuat tabel **`users`** (`id`, `nama`, `email` unik).
  - Membuat tabel **`artikel`** (`id`, `judul`, `kategori`, `status` ENUM `draft`/`publish`, `tag`, `isi`, `created_at`).
  - Membuat tabel **`kategori`** (`id`, `nama_kategori` unik, `keterangan`).

---

## 4. Form Input Dinamis dan Pemrosesan `POST`
Pembuatan form input (`form_input.php`) untuk menerima berbagai tipe input pengguna serta menampilkan hasil pengirimannya melalui `proses_form.php`.

![Form Input Mahasiswa](media/Screenshot_5.png)

![Data yang Diterima (POST)](media/Screenshot_4.png)

- **Keterangan Hasil (`/media/Screenshot_5.png` & `/media/Screenshot_4.png`):**
  - Halaman `form_input.php` menampilkan **Form Input Mahasiswa** dengan input teks, tanggal, email, *password*, *radio button*, *select dropdown*, *checkbox* hobi (`Membaca`, `Coding`, `Traveling`), dan *textarea* alamat.
  - Setelah tombol **Simpan Data** diklik, data dikirim menggunakan metode `POST` ke `proses_form.php` dan ditampilkan kembali dalam daftar **Data yang Diterima (POST)**.

---

## 5. Implementasi Aplikasi Modular PHP — Modul Artikel
Modul artikel terintegrasi ke dalam *layout* utama (`header`, `sidebar`, dan `footer`) dengan rute modular di bawah `/lab10_php_oop/artikel/...`.

### 5.1 Daftar Artikel (Kondisi Awal / Kosong)
![Daftar Artikel Kosong](media/Screenshot_6.png)

- **URL:** `localhost/lab10_php_oop/artikel/index`
- **Keterangan:** Menampilkan tabel **Daftar Artikel** dengan kolom `ID`, `Judul`, `Kategori`, `Status`, `Tag`, `Isi`, dan `Aksi`. Saat belum ada data, tampil pesan `Belum ada data artikel.`.

### 5.2 Form Tambah Artikel
![Form Tambah Artikel](media/Screenshot_7.png)

- **URL:** `localhost/lab10_php_oop/artikel/tambah`
- **Keterangan:** Form input artikel baru dengan field `Judul`, `Kategori` (*dropdown*), `Status` (*radio button*: `Draft`/`Publish`), `Tag` (*checkbox*: `PHP`, `OOP`, `Database`), dan `Isi Artikel` (*textarea*).

### 5.3 Notifikasi Berhasil Menyimpan Artikel
![Notifikasi Artikel Berhasil Disimpan](media/Screenshot_8.png)

- **Keterangan:** Setelah data disubmit, tampil notifikasi sukses **`Artikel berhasil disimpan. Lihat daftar`** di bagian atas form.

### 5.4 Daftar Artikel Setelah Data Ditambahkan
![Daftar Artikel Terisi](media/Screenshot_9.png)

- **URL:** `localhost/lab10_php_oop/artikel/index`
- **Keterangan:** Artikel tersimpan dan muncul pada tabel dengan ID `1`, judul `Dampak Server AI terhadap lingkungan sekitar`, kategori `Teknologi`, status `publish`, tag `Database`, isi artikel lengkap, serta tautan aksi `Ubah | Hapus`.

### 5.5 Form Ubah Artikel & Proses Pembaruan
![Form Ubah Artikel Sebelum Diperbarui](media/Screenshot_10.png)

![Notifikasi Artikel Berhasil Diperbarui](media/Screenshot_11.png)

- **URL:** `localhost/lab10_php_oop/artikel/ubah?id=1`
- **Keterangan (`/media/Screenshot_10.png` & `/media/Screenshot_11.png`):** Form memuat data artikel berdasarkan `id=1` (contoh judul diperbarui menjadi `Bahaya Server AI terhadap lingkungan sekitar`) dan menampilkan notifikasi **`Artikel berhasil diperbarui. Lihat daftar`** setelah disimpan.

### 5.6 Konfirmasi dan Penghapusan Artikel
![Konfirmasi Hapus Artikel](media/Screenshot_12.png)

![Notifikasi Artikel Berhasil Dihapus](media/Screenshot_13.png)

- **URL:** `localhost/lab10_php_oop/artikel/index?hapus=1`
- **Keterangan (`/media/Screenshot_12.png` & `/media/Screenshot_13.png`):** Klik **Hapus** memunculkan dialog konfirmasi `Hapus artikel ini?`. Setelah dikonfirmasi, data terhapus, tampil notifikasi **`Artikel berhasil dihapus.`**, dan tabel kembali menampilkan `Belum ada data artikel.`.

---

## 6. Implementasi Aplikasi Modular PHP — Modul Kategori
Modul kategori mengelola data kategori melalui rute `/lab10_php_oop/kategori/index`, `/lab10_php_oop/kategori/tambah`, dan `/lab10_php_oop/kategori/ubah?id=...`.

### 6.1 Daftar Kategori Awal & Pengisian Form Tambah Kategori
![Daftar Kategori Kosong](media/Screenshot_14.png)

![Form Tambah Kategori Terisi](media/Screenshot_15.png)

![Notifikasi Kategori Berhasil Ditambahkan](media/Screenshot_16.png)

- **Keterangan (`/media/Screenshot_14.png`, `/media/Screenshot_15.png`, & `/media/Screenshot_16.png`):** Halaman `kategori/index` awalnya kosong (`Belum ada data kategori.`). Pada `kategori/tambah`, field `Nama Kategori` (`Pemrograman WEB`) dan `Keterangan` (`saya sedang belajar bagian PHP OOP.`) diisi dan disimpan sehingga memunculkan notifikasi **`Kategori berhasil ditambahkan. Lihat daftar`**.

### 6.2 Daftar Kategori Terisi & Proses Ubah Kategori
![Daftar Kategori Terisi](media/Screenshot_17.png)

![Form Ubah Kategori dan Notifikasi Berhasil Diperbarui](media/Screenshot_18.png)

- **Keterangan (`/media/Screenshot_17.png` & `/media/Screenshot_18.png`):** Kategori ID `1` tampil di tabel daftar kategori, lalu diperbarui keterangannya melalui `kategori/ubah?id=1` menjadi `saya sedang belajar bagian PHP Modular dan OOP.` dengan notifikasi **`Kategori berhasil diperbarui. Lihat daftar`**.

### 6.3 Konfirmasi dan Penghapusan Kategori
![Konfirmasi Hapus Kategori](media/Screenshot_19.png)

![Notifikasi Kategori Berhasil Dihapus](media/Screenshot_20.png)

- **Keterangan (`/media/Screenshot_19.png` & `/media/Screenshot_20.png`):** Klik **Hapus** memunculkan konfirmasi `Hapus kategori ini?` ke `kategori/index?hapus=1`. Setelah dikonfirmasi, data terhapus dan tampil notifikasi **`Kategori berhasil dihapus.`**.

---

## Tugas Integrasi Utama: Implementasi Konsep OOP dan Framework Modular pada Aplikasi Database/CRUD dari Praktikum Sebelumnya

Pada bagian ini, konsep Pemrograman Berorientasi Objek (PHP OOP) dan arsitektur *framework* modular (*front controller*, *routing*, dan *template* terpusat) diintegrasikan penuh dengan basis data dan operasi CRUD dari praktikum sebelumnya ke dalam satu aplikasi **`lab10_php_oop`**.

### 1. Persiapan Basis Data dan Tabel (`latihan1`)
![Struktur Database latihan1](media/Screenshot_21.png)

- **Proses Pengujian & Kode:** Basis data **`latihan1`** digunakan sebagai penyimpanan terpusat yang dikoneksikan melalui class `Database` (`mysqli`) di `class/database.php` dan `config/database.php`. Di dalamnya terdapat tabel **`artikel`**, **`data_barang`**, **`kategori`**, dan **`users`** yang dikelola oleh modul CRUD masing-masing.

---

### 2. Tampilan Awal Modul Data Barang Sebelum Integrasi Sesi
![Tampilan Awal Data Barang](media/Screenshot_22.png)

- **Proses Pengujian & Kode:** Menguji halaman **Data Barang** di dalam *layout* utama (**Aplikasi Modular CRUD (PHP OOP)**) dengan sidebar navigasi (**DATA BARANG**, **MANAJEMEN USER**, dan **KATEGORI**). Ketika `data_barang` kosong, tampilan merender pesan `Belum ada data pada tabel data_barang.` dan tombol **`+ Tambah Barang`**.

---

### 3. Struktur Direktori Proyek Terintegrasi (`lab10_php_oop`)
![Struktur Folder Bagian Atas](media/Screenshot_23.png)

![Struktur Folder Bagian Bawah](media/Screenshot_24.png)

- **Proses Pengujian & Kode (`/media/Screenshot_23.png` & `/media/Screenshot_24.png`):**
  - **`index.php` & `.htaccess`:** *Front controller* utama yang menangani *routing* berbasis *whitelist*, *output buffering* (`ob_start()`), pengecekan rute terproteksi, dan halaman `404`.
  - **`class/database.php`, `class/form.php`, & `class/produk.php`:** Menyediakan koneksi/query database, pembuatan form dinamis, serta implementasi *class* OOP `Produk`.
  - **`config/` & `helpers/functions.php`:** Menyimpan konfigurasi dan fungsi bantuan (`e()`, `formatRupiah()`, `ringkasTeks()`, dan manajemen *flash message*).
  - **`module/` & `modules/`:** Memuat modul `artikel`, `kategori`, `barang`, dan `users`.
  - **`template/` & `views/`:** Memisahkan *layout* (`header.php`, `sidebar.php`, `footer.php`) serta tampilan halaman (`home.php`, `profil.php`, `kontak.php`, `login.php`, `produk_demo.php`, dan `404.php`).

---

### 4. Pengujian Halaman Utama (`Home`)
![Halaman Home](media/Screenshot_25.png)

- **URL:** `localhost/lab10_php_oop/index.php/home`
- **Proses Pengujian & Kode:** Menguji rute `home` melalui `index.php` yang merender `views/home.php` di dalam *layout* terpusat. Sidebar menampilkan status **`Tamu (Belum Login)`** dan tombol **`Login`**, sedangkan konten utama menyediakan tautan cepat ke **`Lihat Profil`**, **`Hubungi Kami`**, dan **`Demo Produk`**.

---

### 5. Pengujian *Class* OOP `Produk` (`Demo Class Produk`)
![Demo Class Produk](media/Screenshot_26.png)

- **URL:** `localhost/lab10_php_oop/index.php/produk/demo`
- **Proses Pengujian & Kode:** Menguji `class/produk.php` yang dipanggil pada `views/produk_demo.php`. Objek diinisialisasi melalui *constructor* (`PRD-01`, `Keyboard Mechanical`, harga `450000`, stok `10`), lalu diubah melalui *method* enkapsulasi (`ubahHarga(425000)` dan `tambahStok(5)`). Hasilnya harga menjadi **`Rp 425.000`** dan stok menjadi **`15`**.

---

### 6. Pengujian Halaman `Profil`
![Halaman Profil](media/Screenshot_27.png)

- **URL:** `localhost/lab10_php_oop/index.php/profil`
- **Proses Pengujian & Kode:** Merender `views/profil.php` di dalam *layout* utama sambil menguji fungsi *helper* untuk pemotongan teks deskripsi singkat dan perhitungan/format Rupiah pada estimasi paket layanan sebesar **`Rp 212.500 (setelah diskon 15%)`**.

---

### 7. Pengujian Halaman `Kontak` dan Validasi Form
![Form Kontak Awal](media/Screenshot_28.png)

![Form Kontak Setelah Validasi Berhasil](media/Screenshot_29.png)

- **URL:** `localhost/lab10_php_oop/index.php/kontak`
- **Proses Pengujian & Kode (`/media/Screenshot_28.png` & `/media/Screenshot_29.png`):** Menguji pengiriman metode `POST` pada `views/kontak.php` untuk field `Nama`, `Email`, dan `Pesan`. Setelah validasi *server-side* berhasil, pesan sukses tampil di bagian atas form dengan nilai input tetap dipertahankan pada form.

---

### 8. Pengujian Rute Terproteksi & Alur Login (Modul Artikel & Kategori)
![Proteksi Rute Tambah Artikel Saat Belum Login](media/Screenshot_40.png)

![Proteksi Rute Tambah Kategori Saat Belum Login](media/Screenshot_31.png)

![Form Tambah Kategori Setelah Login Sebagai tutu](media/Screenshot_32.png)

- **Proses Pengujian & Kode (`/media/Screenshot_40.png`, `/media/Screenshot_31.png`, & `/media/Screenshot_32.png`):**
  - Saat status sesi masih **Tamu (Belum Login)**, mengakses `/lab10_php_oop/artikel/tambah` atau `/lab10_php_oop/kategori/tambah` dialihkan ke `/lab10_php_oop/login` dengan pesan peringatan (`Silakan login terlebih dahulu untuk menambah data artikel/kategori.`) dan menyimpan `intended_page`.
  - Setelah berhasil login sebagai **`tutu`**, sidebar menampilkan kotak **`PENGGUNA AKTIF: tutu`** dan tombol **`Logout`**, lalu rute `/lab10_php_oop/kategori/tambah` dapat diakses langsung.

---

### 9. Pengujian CRUD Modul Kategori dengan Sesi Aktif (`tutu`)
![Form Tambah Kategori Terisi](media/Screenshot_33.png)

![Daftar Kategori Setelah Tambah Data](media/Screenshot_34.png)

![Ubah Kategori dan Notifikasi Berhasil Diperbarui](media/Screenshot_35.png)

![Daftar Kategori dengan Dua Data](media/Screenshot_36.png)

![Konfirmasi Hapus Kategori ID 6](media/Screenshot_37.png)

![Daftar Kategori Setelah Hapus ID 6](media/Screenshot_38.png)

- **Proses Pengujian & Kode (`/media/Screenshot_33.png` s.d. `/media/Screenshot_38.png`):**
  - Menambahkan kategori baru (`Pemrograman WEB Praktikum 10`) pada `kategori/tambah` dan memverifikasinya di `kategori/index` (ID `6`).
  - Memperbarui keterangan kategori ID `6` pada `kategori/ubah?id=6` menjadi `Saya sedang membuat halaman dengan PHP Modular dan OOP` dan melihat hasilnya di daftar kategori (fitur pencarian *real-time* dan info jumlah data juga berfungsi).
  - Menguji penghapusan kategori ID `6` melalui dialog konfirmasi `Hapus kategori ini?` ke `kategori/index?hapus=6` hingga tampil notifikasi **`Kategori berhasil dihapus.`** dan menyisakan data ID `3`.

---

### 10. Pengujian Tampilan Daftar Artikel Terintegrasi
![Daftar Artikel Terintegrasi](media/Screenshot_39.png)

- **URL:** `localhost/lab10_php_oop/artikel/index`
- **Proses Pengujian & Kode:** Memverifikasi halaman **Daftar Artikel** di dalam *layout* terintegrasi yang menampilkan data artikel (ID `7`, `6`, `2`, `1`) beserta kolom `ID`, `Judul`, `Kategori`, `Status`, `Tag`, `Isi`, dan `Aksi` (`Ubah | Hapus`), kotak pencarian tabel, serta indikator jumlah data (`Menampilkan 4 dari 4 data`).

---

### 11. Pengujian Proteksi Rute Pengguna & Proses Login (`tutu`)
![Proteksi Daftar User Saat Belum Login](media/Screenshot_47.png)

![Proteksi Tambah User Saat Belum Login](media/Screenshot_48.png)

![Form Login Terisi Kredensial tutu](media/Screenshot_49.png)

![Daftar Pengguna Setelah Login Sebagai tutu](media/Screenshot_50.png)

- **Proses Pengujian & Kode (`/media/Screenshot_47.png` s.d. `/media/Screenshot_50.png`):**
  - Saat tamu mengakses `/lab10_php_oop/users/index` atau `/lab10_php_oop/users/add`, *front controller* (`index.php`) mengalihkan permintaan ke `/lab10_php_oop/login` dengan pesan peringatan dan menyimpan `intended_page`.
  - Setelah kredensial `tutu` dimasukkan dan diverifikasi, aplikasi menampilkan notifikasi **`Berhasil login sebagai tutu.`** serta membuka tabel **Daftar Pengguna** (`tutu`, `miftah`, `rafly`, `eka`) dengan proteksi agar akun aktif tidak bisa dihapus sendiri.

---

### 12. Pengujian CRUD Modul Artikel dengan Sesi Aktif (`tutu`)
![Form Tambah Artikel Terisi](media/Screenshot_41.png)

![Daftar Artikel Setelah Tambah Data ID 8](media/Screenshot_42.png)

![Form Ubah Artikel ID 8 dan Notifikasi Berhasil Diperbarui](media/Screenshot_43.png)

![Daftar Artikel Setelah Pembaruan ID 8](media/Screenshot_44.png)

![Konfirmasi Hapus Artikel ID 7](media/Screenshot_45.png)

![Daftar Artikel Setelah Hapus ID 7](media/Screenshot_46.png)

- **Proses Pengujian & Kode (`/media/Screenshot_41.png` s.d. `/media/Screenshot_46.png`):**
  - Menambahkan artikel baru (`Pembuatan Halaman Website dengan PHP Modular dan OOP`, kategori `Pemrograman WEB`, status `Draft`, tag `PHP, OOP, Database`) melalui `artikel/tambah` hingga muncul di `artikel/index` sebagai ID `8`.
  - Memperbarui isi artikel ID `8` di `artikel/ubah?id=8` (termasuk pengujian teks berformat Markdown/karakter khusus tanpa merusak *query* maupun *layout*) dan memverifikasi hasilnya pada daftar artikel.
  - Menguji penghapusan artikel ID `7` melalui konfirmasi `Hapus artikel ini?` (`artikel/index?hapus=7`) hingga tampil notifikasi **`Artikel berhasil dihapus.`** dan menyisakan 4 data pada tabel.

---

### 13. Pengujian CRUD Modul Pengguna (`users/add`, `users/index`, & Hapus Akun)
![Pilihan Role pada Form Tambah User Login](media/Screenshot_51.png)

![Form Tambah User Terisi Akun restu](media/Screenshot_52.png)

![Daftar Pengguna Setelah Akun restu Ditambahkan](media/Screenshot_53.png)

![Konfirmasi Hapus Akun eka](media/Screenshot_54.png)

![Daftar Pengguna Setelah Akun eka Dihapus](media/Screenshot_55.png)

![Pencarian Real-Time pada Tabel Daftar Pengguna](media/Screenshot_56.png)

- **Proses Pengujian & Kode (`/media/Screenshot_51.png` s.d. `/media/Screenshot_56.png`):**
  - Saat sesi `tutu` aktif, halaman `/lab10_php_oop/users/add` menampilkan form **Tambah User Login** dengan *input* `Username`, `Password`, dan pilihan `Role` (`admin` / `user`).
  - Setelah akun `restu` disimpan, aplikasi mengalihkan ke `/lab10_php_oop/users/index` dengan notifikasi **`User "restu" berhasil ditambahkan.`** dan menampilkan 5 pengguna.
  - Pengujian penghapusan akun `eka` memunculkan dialog konfirmasi `Hapus akun eka?` lalu menampilkan **`Akun "eka" berhasil dihapus.`** serta menyisakan 4 pengguna.
  - Pencarian *real-time* dengan kata kunci `tu` menyaring tabel menjadi 2 baris (`tutu` dan `restu`).

---

### 14. Pengujian Modul Data Barang, Proteksi Rute & Login Sebagai `restu`
![Daftar Barang Saat Tamu (Belum Login)](media/Screenshot_57.png)

![Proteksi Rute Tambah Barang Saat Belum Login](media/Screenshot_58.png)

![Daftar Barang Setelah Login Sebagai restu](media/Screenshot_59.png)

![Form Tambah Barang dengan Pilihan Kategori](media/Screenshot_60.png)

- **Proses Pengujian & Kode (`/media/Screenshot_57.png` s.d. `/media/Screenshot_60.png`):**
  - Pada `/lab10_php_oop/barang/index` saat status tamu, tabel menampilkan data lengkap (`No`, `Gambar`, `Nama Barang`, `Kategori`, `Harga Jual`, `Harga Beli`, `Stok`, dan `Aksi`), namun aksi ubah/hapus diganti menjadi tautan **`Login untuk Ubah/Hapus`**.
  - Mengakses `/lab10_php_oop/barang/tambah` saat belum login dialihkan ke `/lab10_php_oop/login` dengan pesan peringatan dan menyimpan `intended_page`.
  - Setelah login sebagai **`restu`**, sidebar menampilkan **`PENGGUNA AKTIF: restu`** serta tombol **`Logout`**, dan tautan `Ubah | Hapus` pada tabel barang aktif.
  - Halaman `/lab10_php_oop/barang/tambah` menampilkan form input (`Nama Barang`, `Kategori` dengan opsi `Komputer`, `Elektronik`, `Hand Phone`, `Harga Jual`, `Harga Beli`, `Stok`, dan `File Gambar`) di dalam *layout* yang sama.

---

### 15. Pengujian CRUD Modul Data Barang (Tambah, Ubah + Upload Gambar, & Hapus)
![Form Tambah Barang Terisi](media/Screenshot_61.png)

![Daftar Barang Setelah Penambahan Data](media/Screenshot_62.png)

![Form Ubah Barang dengan Upload Gambar](media/Screenshot_63.png)

![Daftar Barang Setelah Pembaruan Gambar](media/Screenshot_64.png)

![Konfirmasi Hapus Data Barang](media/Screenshot_65.png)

![Daftar Barang Setelah Penghapusan Data](media/Screenshot_66.png)

- **Proses Pengujian & Kode (`/media/Screenshot_61.png` s.d. `/media/Screenshot_66.png`):**
  - Menambahkan data barang baru (`laptop Asus Vivobook 15`, kategori `Komputer`, harga jual `12250000`, harga beli `15500000`, stok `3`) melalui `barang/tambah` tanpa file gambar terlebih dahulu sehingga muncul notifikasi **`Data barang berhasil ditambahkan.`** dengan kolom gambar menampilkan `-`.
  - Memperbarui data barang (`barang/ubah?id=17`) dengan mengunggah file gambar (`3-20-e1662987253972.jpg`). Setelah disimpan, tampil notifikasi **`Data barang berhasil diperbarui.`** dan *thumbnail* gambar langsung tampil pada tabel daftar barang.
  - Menguji penghapusan data barang melalui dialog konfirmasi `Hapus data barang ini?` (`barang/index?hapus=7`) hingga tampil notifikasi **`Data barang berhasil dihapus.`** dan menyisakan 3 data pada tabel.

---

### 16. Pengujian Alur Logout dan Pengakhiran Sesi
![Halaman Home dengan Tombol Logout](media/Screenshot_67.png)

![Dialog Konfirmasi Logout](media/Screenshot_68.png)

![Halaman Login Setelah Logout](media/Screenshot_69.png)

- **Proses Pengujian & Kode (`/media/Screenshot_67.png` s.d. `/media/Screenshot_69.png`):**
  - Dari halaman **Home** (`localhost/lab10_php_oop/index.php/home`), pengguna aktif `restu` menekan tombol **Logout** (`localhost/lab10_php_oop/logout`).
  - Muncul dialog konfirmasi **`Yakin ingin logout?`** sebelum sesi dihapus di sisi server.
  - Setelah dikonfirmasi, aplikasi mengakhiri sesi, mengembalikan status sidebar menjadi **`Tamu (Belum Login)`**, serta mengarahkan ke halaman `/lab10_php_oop/login` dengan pesan **`Anda telah logout.`**.

---

Berikut jawaban untuk pertanyaan-pertanyaan pemahaman berdasarkan konsep PHP OOP dan arsitektur aplikasi modular CRUD (`lab10_php_oop`):

### 1. Perbedaan `class` dan `object` dengan contoh

* **`class`** adalah cetak biru (*blueprint*) atau kerangka yang mendefinisikan struktur (properti/atribut) dan perilaku (*method*/fungsi).
* **`object`** adalah instansiasi nyata dari `class` di memori yang memiliki nilai properti masing-masing.
* **Contoh:** Pada praktikum `mobil.php`, `class Mobil` adalah rancangannya (memiliki properti merk, warna, harga), sedangkan `$mobil1 = new Mobil()` (BMW Biru) dan `$mobil2 = new Mobil()` (Toyota Hijau) adalah *object*-nya.

### 2. Fungsi `constructor` dan kapan `__construct()` dijalankan

* **Fungsi:** Menginisialisasi nilai awal properti, menyiapkan dependensi (seperti koneksi DB), atau menjalankan setup wajib saat objek dibuat.
* **Waktu eksekusi:** Otomatis dijalankan **tepat saat instansiasi objek menggunakan `new`** (sebelum *method* lain dipanggil).

### 3. Perbedaan `public`, `private`, dan `protected`

* **`public`:** Dapat diakses dari mana saja (di dalam *class*, *subclass*, maupun dari luar objek).
* **`private`:** Hanya dapat diakses di dalam *class* tempat properti/method tersebut didefinisikan.
* **`protected`:** Dapat diakses di dalam *class* itu sendiri serta *class* turunannya (*child class* / pewarisan), tetapi tidak dari luar objek.

### 4. Fungsi `$this` di dalam *method* `class`

* `$this` adalah pseudo-variabel yang mereferensikan **instance objek aktif saat ini**. Fungsinya untuk mengakses properti atau *method* milik objek tersebut (misalnya `$this->harga` atau `$this->ubahHarga(...)`) agar tidak tertukar dengan variabel lokal.

### 5. Mengapa *class library* tidak langsung menghasilkan halaman ketika file *class* dibuka

* File *class library* (seperti `class/database.php`, `class/form.php`, atau `class/produk.php`) hanya berisi definisi struktur dan logika yang siap pakai, bukan *output* tampilan atau pemanggilan eksekusi langsung. Halaman baru terbentuk ketika *class* di-`require`/`include`, diinstansiasi, dan *method*-nya dipanggil oleh *controller*/modul atau *view*.

### 6. Alur penggunaan *class* `Form` dari membuat *object* hingga menampilkan form

1. Memuat definisi *class* `Form` (`require_once`).
2. Membuat objek dengan parameter aksi/metode (misalnya `$form = new Form('proses.php', 'POST');`).
3. Mendaftarkan/menambahkan *field* (input teks, *select*, *checkbox*, *textarea*, tombol submit) melalui *method* *builder*.
4. Merender/menampilkan HTML form ke halaman (misalnya `$form->displayForm();` atau `echo $form->render();`).

### 7. Tanggung jawab *class* `Database`

* Mengelola siklus koneksi ke server MySQL/MariaDB (membuka, mengecek error, menutup koneksi).
* Menyediakan antarmuka eksekusi query (select, insert, update, delete) dan helper pengambilan hasil secara konsisten.
* Membantu keamanan akses data (misalnya *escaping*/prepared statement dan penanganan *error* koneksi).

### 8. Mengapa konfigurasi koneksi dipisahkan dari *class* `Database`

* **Keamanan & fleksibilitas:** Kredensial (`host`, `user`, `pass`, `dbname`) mudah diubah per lingkungan (lokal/XAMPP, staging, produksi) tanpa mengubah kode inti *class*.
* **Reusability & separation of concerns:** Class `Database` tetap generik dan bisa dipakai ulang di proyek lain.

### 9. Perbedaan `module` dan `template`

* **`module`:** Menangani logika fitur dan data domain (CRUD artikel, kategori, barang, users, validasi, query DB).
* **`template`:** Menangani kerangka visual dan tata letak bersama (*header*, *sidebar*, *footer*, CSS/layout) agar tampilan halaman konsisten.

### 10. Fungsi `index.php` sebagai *front controller*

* Menjadi **satu pintu masuk** semua request HTTP ke aplikasi.
* Mengatur inisialisasi (*session*, *output buffering*, autoload/require helper & config), *routing*, pengecekan autentikasi/proteksi rute, pemanggilan modul, serta penanganan `404`.

### 11. Bagaimana `.htaccess` meneruskan URL ke `index.php`

* Dengan `RewriteEngine On` dan aturan `mod_rewrite` (misalnya `RewriteCond %{REQUEST_FILENAME} !-f` dan `RewriteCond %{REQUEST_FILENAME} !-d`), request ke URL yang bukan file/folder fisik dialihkan secara internal ke `index.php` (sering kali menyertakan path/query sebagai parameter rute), sehingga URL tetap bersih (`.../kategori/index`).

### 12. Mengapa router perlu *whitelist route*

* Mencegah *arbitrary file inclusion* / *path traversal* (misalnya pengguna mencoba mengakses rute `../../config/database` atau file internal yang tidak seharusnya diekspos).
* Memastikan hanya fitur/halaman yang memang diizinkan dan sudah diverifikasi aksesnya yang dapat diproses.

### 13. Risiko SQL injection dan bagaimana *prepared statement* menguranginya

* **Risiko:** Penyerang menyisipkan potongan sintaks SQL lewat input pengguna untuk memanipulasi query (bypass login, membaca/mengubah/menghapus data, atau merusak tabel).
* **Peran *prepared statement*:** Struktur query dikirim dan dikompilasi terlebih dahulu oleh database, lalu parameter input dikirim terpisah sebagai data (*bound parameters*). Input diperlakukan sebagai nilai literal, bukan perintah SQL yang dapat dieksekusi.

### 14. Alur *request* browser hingga konten modul ditampilkan

1. Browser mengirim request ke URL (misalnya `/lab10_php_oop/barang/index`).
2. Web server/Apache memproses `.htaccess` dan meneruskannya ke `index.php`.
3. `index.php` memulai sesi/config, memparsing rute, dan mencocokkannya dengan *whitelist*.
4. Cek proteksi/autentikasi (jika belum login pada rute terproteksi, redirect ke `/login` dengan menyimpan `intended_page`).
5. Memuat *layout* (`header`/`sidebar`) dan mengeksekusi *module* terkait yang memakai `Database`/OOP untuk mengambil atau memproses data.
6. Hasil dirender ke dalam *layout* (`footer`) lalu dikirim kembali sebagai respons HTML ke browser.


## Kesimpulan
Seluruh tahapan praktikum—mulai dari pengenalan *class* dan objek di PHP (`mobil.php`), pembuatan basis data dan tabel, pemrosesan form dinamis (`POST`), penerapan aplikasi modular CRUD pada artikel dan kategori, hingga integrasi *class* OOP (`Produk`), *routing* terpusat, autentikasi sesi, manajemen pengguna, CRUD data barang dengan unggah gambar, proteksi rute, dan alur logout—telah berhasil diimplementasikan dan diuji pada `/lab10_php_oop`.
```[cite: 63, 64, 65, 66, 67, 68, 69, 70, 71]