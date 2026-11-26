# TP9DPBO2526C1
Aplikasi sederhana berbasis web untuk mengelola data **Kandidat** dan **Lowongan**. Aplikasi dibuat menggunakan PHP Native dengan menerapkan arsitektur **MVP (Model-View-Presenter)** sesuai ketentuan Modul 10.

## JANJI

Saya *Vanisha Septiani Auliaputri* dengan *NIM 2510735* mengerjakan Tugas Praktikum 10 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

## Fitur Utama

- **CRUD Kandidat**: menambah, menampilkan, mengubah, dan menghapus data kandidat.
- **CRUD Lowongan**: menambah, menampilkan, mengubah, dan menghapus data lowongan pekerjaan.
- **Routing Menu**: berpindah antara halaman Kandidat dan Lowongan.
- **Interface Contracts**: setiap komponen Model, View, dan Presenter memiliki kontrak.
- **Strict Passive View**: View hanya membaca template HTML dan mengganti placeholder. Pengolahan data tampilan dilakukan oleh Presenter.

## Desain & Struktur Program

Program menggunakan arsitektur MVP yang membagi tanggung jawab menjadi tiga bagian:

1. **Model** bertanggung jawab mengelola data dan berkomunikasi dengan database.
2. **View** bertanggung jawab membaca template HTML dan menampilkan data yang sudah disiapkan Presenter.
3. **Presenter** menjadi penghubung Model dan View, menjalankan logika aplikasi, serta menyiapkan data untuk ditampilkan.

Pada pendekatan **Strict Passive View**, View tidak mengakses Model atau Entity, tidak menggunakan `foreach()` maupun `count()`. Presenter mengambil data dari Model, menghitung jumlah data, dan menyusun baris tabel HTML sebelum dikirim ke View.

### Struktur Folder

```text
TP9DPBO2526C1/
│
├── project/
│   ├── index.php
│   ├── models/
│   │   ├── DB.php
│   │   ├── Kandidat.php
│   │   ├── KontrakModel.php
│   │   ├── TabelKandidat.php
│   │   ├── Lowongan.php
│   │   ├── KontrakModelLowongan.php
│   │   └── TabelLowongan.php
│   │
│   ├── views/
│   │   ├── KontrakView.php
│   │   ├── ViewKandidat.php
│   │   ├── KontrakViewLowongan.php
│   │   └── ViewLowongan.php
│   │
│   ├── presenters/
│   │   ├── KontrakPresenter.php
│   │   ├── PresenterKandidat.php
│   │   ├── KontrakPresenterLowongan.php
│   │   └── PresenterLowongan.php
│   │
│   └── template/
│       ├── skin.html
│       ├── form.html
│       ├── lowongan_daftar.html
│       └── lowongan_form.html
│
├── dokumentasi/
│   └── Demo.mp4
│
├── mvp_db.sql
└── README.md
```

## Alur Program (Program Flow)

1. **Inisialisasi**: pengguna membuka `project/index.php`.
2. **Routing**: sistem membaca parameter URL `?modul=`. Jika `modul=kandidat`, sistem membuka Modul Kandidat. Jika `modul=lowongan`, sistem membuka Modul Lowongan. Halaman default adalah Kandidat.
3. **Read (Tampil Data)**:
   - `index.php` memanggil Presenter sesuai modul yang dipilih.
   - Presenter meminta data kepada Model.
   - Model mengambil data dari database dan mengubah hasilnya menjadi objek Entity.
   - Presenter mengolah data, menghitung total data, dan menyusun baris tabel HTML.
   - View membaca template HTML dan mengganti placeholder dengan data siap tampil dari Presenter.
4. **Create, Update, dan Delete**:
   - Form mengirim data menggunakan metode `POST` ke `index.php`.
   - `index.php` membaca nilai `action` (`tambah`, `ubah`, atau `hapus`) dan memanggil method Presenter yang sesuai.
   - Presenter melakukan validasi dan meminta Model menjalankan operasi database menggunakan prepared statement.
   - Setelah proses berhasil, pengguna diarahkan kembali ke halaman daftar modul terkait.

## Struktur Program

### 1. Folder Utama

- **`project/index.php`**: pintu masuk aplikasi dan pengatur routing. File ini menerima request GET/POST, memilih modul, lalu memanggil Presenter yang sesuai.
- **`mvp_db.sql`**: membuat database `mvp_kandidat_db` beserta tabel `kandidat` dan `lowongan`, serta menyediakan data awal.
- **`README.md`**: berisi penjelasan program, struktur folder, dan alur aplikasi.

### 2. Folder `models/` (Layer Data)

Folder ini berisi class yang mengelola koneksi, data, dan query database.

- **`DB.php`**: mengatur koneksi database menggunakan PDO serta menyediakan method untuk menjalankan query dan mengambil hasilnya.
- **`Kandidat.php` dan `Lowongan.php`**: Entity untuk menampung data masing-masing kandidat dan lowongan.
- **`TabelKandidat.php` dan `TabelLowongan.php`**: mengelola operasi `SELECT`, `INSERT`, `UPDATE`, dan `DELETE` pada tabel masing-masing menggunakan prepared statement.
- **`KontrakModel.php` dan `KontrakModelLowongan.php`**: interface yang menentukan method pengelolaan data yang harus disediakan setiap Model.

### 3. Folder `views/` (Layer Tampilan)

Folder ini bertanggung jawab membaca template HTML dan mengganti placeholder dengan data yang telah disiapkan Presenter.

- **`ViewKandidat.php` dan `ViewLowongan.php`**: membaca template daftar dan form untuk masing-masing modul, lalu mengganti placeholder yang tersedia.
- **`KontrakView.php` dan `KontrakViewLowongan.php`**: interface yang menentukan method untuk menampilkan daftar dan form.

View dibuat pasif: tidak mengakses Model atau Entity, tidak menggunakan `foreach()` dan `count()`, serta tidak mengolah kumpulan data.

### 4. Folder `presenters/` (Layer Logika Aplikasi)

Folder ini menjadi penghubung antara Model dan View. Presenter mengambil data dari Model, menjalankan logika dan validasi, lalu menyiapkan data yang akan ditampilkan.

- **`PresenterKandidat.php` dan `PresenterLowongan.php`**: menangani proses tampil data, menyiapkan form tambah/ubah, memvalidasi input, serta menjalankan operasi tambah, ubah, dan hapus melalui Model. Presenter juga menyusun baris HTML tabel.
- **`KontrakPresenter.php` dan `KontrakPresenterLowongan.php`**: interface yang menentukan method yang harus tersedia pada masing-masing Presenter.

### 5. Folder `template/` (Tampilan HTML)

Folder ini berisi file HTML yang digunakan oleh View.

- **`skin.html` dan `lowongan_daftar.html`**: kerangka halaman daftar data dan tabel untuk Kandidat serta Lowongan.
- **`form.html` dan `lowongan_form.html`**: kerangka form tambah dan ubah data. Placeholder diisi oleh View menggunakan data yang telah disiapkan Presenter.

## Demo

Rekaman demonstrasi program yang menampilkan proses CRUD Kandidat dan Lowongan tersedia di folder `dokumentasi/` dengan nama `Demo.mp4`.
