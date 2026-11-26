# TP9DPBO2526C1
Model View Presenter (MVP)

# Janji 

Saya Faiz Muhammad Ghazali dengan NIM 2504531 mengerjakan Tugas Praktikum 9 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

---

## Dokumentasi Program (`project/`)

Aplikasi pada folder `project/` merupakan sistem manajemen **Daftar Kandidat Karyawan** dan **Daftar Lowongan Pekerjaan** berbasis PHP dan MySQL yang menerapkan pola arsitektur **Model-View-Presenter (MVP)** edisi **Strict Passive View (*Dumb View*)**.

### 1. Struktur Folder

```
project/
├── index.php                        # Entry point & router modul Kandidat dan Lowongan
├── mvp_db.sql                       # Skrip SQL database mvp_kandidat_db, tabel kandidat & lowongan
├── models/
│   ├── DB.php                       # Wrapper koneksi PDO & eksekusi prepared statement
│   ├── Kandidat.php                 # Entitas domain Kandidat
│   ├── Lowongan.php                 # Entitas domain Lowongan
│   ├── KontrakModel.php             # Interface Model Kandidat
│   ├── KontrakModelLowongan.php     # Interface Model Lowongan
│   ├── TabelKandidat.php            # Implementasi CRUD tabel kandidat
│   └── TabelLowongan.php            # Implementasi CRUD tabel lowongan
├── presenters/
│   ├── KontrakPresenter.php         # Interface Presenter Kandidat
│   ├── KontrakPresenterLowongan.php # Interface Presenter Lowongan
│   ├── PresenterKandidat.php        # Logika presentasi & orkestrasi modul Kandidat
│   └── PresenterLowongan.php        # Logika presentasi & orkestrasi modul Lowongan
├── views/
│   ├── KontrakView.php              # Interface Strict Passive View Kandidat
│   ├── KontrakViewLowongan.php      # Interface Strict Passive View Lowongan
│   ├── ViewKandidat.php             # Renderer template HTML Kandidat
│   └── ViewLowongan.php             # Renderer template HTML Lowongan
└── template/
    ├── skin.html                    # Template halaman daftar kandidat
    ├── form.html                    # Template form tambah/ubah kandidat
    ├── skin_lowongan.html           # Template halaman daftar lowongan
    └── form_lowongan.html           # Template form tambah/ubah lowongan
```

---

### 2. Cara Program Bekerja (Arsitektur MVP Strict Passive View)

Program memisahkan tanggung jawab ke dalam empat lapisan utama:

1. **Entry Point (`index.php`)**
   - Menentukan modul aktif berdasarkan parameter `$_POST['module']` atau `$_GET['module']` (default `kandidat`, atau `lowongan` jika bernilai `'lowongan'`).
   - Menginisialisasi objek Model (`TabelKandidat` / `TabelLowongan`), View (`ViewKandidat` / `ViewLowongan`), dan Presenter (`PresenterKandidat` / `PresenterLowongan`) dengan *dependency injection*.
   - Bertindak sebagai router HTTP yang memisahkan request `POST` (validasi dasar input & aksi CRUD) dan `GET` (menampilkan halaman daftar atau form).
2. **Model (`models/`)**
   - `DB.php` mengelola koneksi database MySQL (`mvp_kandidat_db`) menggunakan **PDO** dengan *prepared statement* (`executeQuery()` dan `getAllResult()`).
   - `TabelKandidat` dan `TabelLowongan` mewarisi `DB` serta mengimplementasikan kontrak masing-masing (`KontrakModel` / `KontrakModelLowongan`).
   - Hasil query dari database dipetakan menjadi objek entitas (`Kandidat` atau `Lowongan`) melalui `mapRowToKandidat()` dan `mapRowToLowongan()`.
3. **Presenter (`presenters/`)**
   - Menjadi penghubung antara Model dan View tanpa bergantung pada implementasi konkret (bergantung pada `KontrakModel` / `KontrakModelLowongan` dan `KontrakView` / `KontrakViewLowongan`).
   - Mengambil data dari Model, menghitung total data, merakit baris HTML `<tr>...</tr>` pada method `buildRowHtml()` (termasuk *escaping* `htmlspecialchars()`, format angka/rupiah, dan badge status), lalu mengirimkannya ke View.
   - Khusus modul Lowongan, `PresenterLowongan` juga merakit `<option>` dropdown status melalui `buildStatusOptionsHtml()` serta menormalisasi nilai status (`Dibuka` / `Ditutup`) melalui `normalizeStatus()` agar View tetap pasif.
   - Mengarahkan ulang (*redirect*) ke halaman daftar (`index.php` atau `index.php?module=lowongan`) setelah operasi `tambah`, `ubah`, atau `hapus` selesai.
4. **Strict Passive View (`views/` & `template/`)**
   - View tidak mengenal entitas domain (`Kandidat` / `Lowongan`), tidak melakukan perulangan (*loop*), tidak menghitung agregat, dan tidak menyimpan logika kondisional domain.
   - `renderDaftar()` dan `renderForm()` hanya membaca file template HTML lalu mengganti *placeholder token* (seperti `{{TABLE_ROWS}}`, `{{TOTAL_DATA}}`, `{{FORM_TITLE}}`, `{{ACTION}}`, `{{STATUS_OPTIONS}}`, dan nilai input form) menggunakan `str_replace()`.

---

### 3. Alur Program

#### A. Alur Request `GET` (Menampilkan Halaman & Form)
1. **Halaman Daftar (`?screen=list` atau tanpa parameter)**
   - Untuk modul Kandidat (`index.php`), entry point memanggil `$presenter->tampilkanKandidat()`. Untuk modul Lowongan (`index.php?module=lowongan`), entry point memanggil `$presenter->tampilkanLowongan()`.
   - Presenter memanggil `$model->getAllKandidat()` (`ORDER BY skorTes DESC, id ASC`) atau `$model->getAllLowongan()` (`ORDER BY id ASC`).
   - Presenter menghitung jumlah data dan merakit seluruh baris `<tr>` via `buildRowHtml()` (atau menampilkan pesan kosong jika belum ada data).
   - Presenter memanggil `$view->renderDaftar($rowsHtml, $totalData)` dan hasilnya di-`echo` ke browser.
2. **Halaman Form Tambah (`?screen=add` atau `?module=lowongan&screen=add`)**
   - Entry point memanggil `$presenter->tampilkanFormKandidat()` atau `$presenter->tampilkanFormLowongan()` tanpa argumen ID.
   - Presenter memanggil `$view->renderForm("Tambah ...", "tambah", ...)` sehingga form tampil kosong dengan `action="tambah"` (dan opsi status default `Dibuka` pada form Lowongan).
3. **Halaman Form Ubah (`?screen=edit&id={id}` atau `?module=lowongan&screen=edit&id={id}`)**
   - Entry point memanggil `$presenter->tampilkanFormKandidat($id)` atau `$presenter->tampilkanFormLowongan($id)`.
   - Presenter mengambil data via `$model->getKandidatById($id)` / `$model->getLowonganById($id)`. Jika data tidak ditemukan (`null`), user diarahkan kembali ke halaman daftar.
   - Jika ditemukan, data diekstrak ke array `$formData` dan dikirim ke `$view->renderForm("Ubah ...", "ubah", ...)` (beserta HTML `<option>` status terpilih untuk modul Lowongan).

#### B. Alur Request `POST` (Operasi CRUD)
Setiap pengiriman form atau klik tombol **Hapus** menggunakan metode `POST` ke `index.php` dengan pola *Post-Redirect-Get* (menyertakan `module=lowongan` pada input tersembunyi untuk modul Lowongan):
1. **Tambah (`action = 'tambah'`)**: Entry point membaca dan memvalidasi input `$_POST` -> memanggil `$presenter->tambahKandidat(...)` / `tambahLowongan(...)` -> Model menjalankan query `INSERT` -> Redirect ke halaman daftar (`index.php` / `index.php?module=lowongan`).
2. **Ubah (`action = 'ubah'`)**: Entry point membaca `id` dan memvalidasi input `$_POST` -> memanggil `$presenter->ubahKandidat(...)` / `ubahLowongan(...)` -> Model menjalankan query `UPDATE ... WHERE id = :id` -> Redirect ke halaman daftar.
3. **Hapus (`action = 'hapus'`)**: Tombol hapus di tabel memicu konfirmasi JavaScript (`confirm(...)`) lalu mengirim `id` via `POST` -> Entry point memanggil `$presenter->hapusKandidat($id)` / `hapusLowongan($id)` -> Model menjalankan query `DELETE ... WHERE id = :id` -> Redirect ke halaman daftar.

#### C. Navigasi Antar Modul
- Pada seluruh halaman modul **Kandidat** (`template/skin.html` dan `template/form.html`), tersedia menu navigasi untuk berpindah ke **Daftar Lowongan** (`index.php?module=lowongan`).
- Pada seluruh halaman modul **Lowongan** (`template/skin_lowongan.html` dan `template/form_lowongan.html`), tersedia menu navigasi untuk kembali ke **Daftar Kandidat** (`index.php`).

---

### 4. Dokumentasi

Didalam MVP ini, ada 2 daftar yang disediakan.
- Kandidat
<img src="Dokumentasi/DaftarKandidat.png" alt="Daftar Kandidat" width="500px"> 

- Lowongan
<img src="Dokumentasi/DaftarLowongan.png" alt="Daftar Lowongan" width="500px"> 

lalu ada fitur CRUD yang dibuat.
- Kandidat
ada form create dan edit
<img src="Dokumentasi/FormKandidat.png" alt="Create Kandidat" width="500px"> 

<img src="Dokumentasi/UbahKandidat.png" alt="Edit Kandidat" width="500px"> 

- Lowongan
ada form create dan edit juga
<img src="Dokumentasi/FormLowongan.png" alt="Create Lowongan" width="500px"> 

<img src="Dokumentasi/UbahLowongan.png" alt="Edit Lowongan" width="500px"> 


serta fitur hapus untuk keduanya

<img src="Dokumentasi/Hapus.png" alt="Hapus" width="500px"> 
