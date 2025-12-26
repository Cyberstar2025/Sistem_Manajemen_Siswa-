# 📚 Sistem Manajemen Mahasiswa - CRUD PHP Native

Aplikasi web CRUD (Create, Read, Update, Delete) sederhana menggunakan PHP Native dan MySQL untuk mengelola data mahasiswa. Cocok untuk tugas kuliah dan pembelajaran pemula.

## 📋 Deskripsi

Aplikasi ini adalah sistem manajemen data mahasiswa yang memungkinkan pengguna untuk:

- ➕ **Menambah** data mahasiswa baru
- 👁️ **Melihat** daftar semua mahasiswa
- ✏️ **Mengubah** data mahasiswa yang sudah ada
- 🗑️ **Menghapus** data mahasiswa

## 🚀 Fitur

- ✅ Full CRUD Operations (Create, Read, Update, Delete)
- ✅ Validasi input server-side
- ✅ Desain responsive (mobile-friendly)
- ✅ Konfirmasi sebelum menghapus data
- ✅ Kode lengkap dengan komentar dalam bahasa Indonesia
- ✅ Struktur file yang rapi dan mudah dipahami

## 🛠️ Teknologi

- **Backend:** PHP 7.x / 8.x (Native, tanpa framework)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3
- **Server:** Apache (XAMPP / Laragon)

## 📁 Struktur Folder

```
Tugas Rovi/
│
├── config/
│   └── koneksi.php          # File konfigurasi koneksi database
│
├── assets/
│   └── css/
│       └── style.css        # File CSS untuk styling
│
├── index.php                # Halaman utama (READ - tampil data)
├── tambah.php               # Halaman tambah data (CREATE)
├── edit.php                 # Halaman edit data (UPDATE)
├── hapus.php                # File proses hapus data (DELETE)
├── database.sql             # File SQL untuk membuat database
└── README.md                # Dokumentasi (file ini)
```

## 📊 Struktur Database

**Nama Database:** `db_mahasiswa`

**Nama Tabel:** `mahasiswa`

| Field      | Type         | Keterangan                  |
| ---------- | ------------ | --------------------------- |
| id         | INT(11)      | Primary Key, Auto Increment |
| nim        | VARCHAR(20)  | NIM mahasiswa (unique)      |
| nama       | VARCHAR(100) | Nama lengkap mahasiswa      |
| jurusan    | VARCHAR(50)  | Jurusan mahasiswa           |
| email      | VARCHAR(100) | Email mahasiswa             |
| created_at | TIMESTAMP    | Waktu data dibuat           |

## 🔧 Cara Instalasi

### Prasyarat

- XAMPP atau Laragon terinstall
- Browser modern (Chrome, Firefox, Edge)

### Langkah-langkah

1. **Copy Project ke htdocs**

   ```
   Copy folder "Tugas Rovi" ke:
   - XAMPP: C:\xampp\htdocs\
   - Laragon: C:\laragon\www\
   ```

2. **Jalankan Apache dan MySQL**

   - Buka XAMPP Control Panel / Laragon
   - Start Apache dan MySQL

3. **Buat Database**

   - Buka browser, akses: `http://localhost/phpmyadmin`
   - Klik tab "SQL"
   - Copy semua isi file `database.sql`
   - Paste dan klik "Go" / "Kirim"

4. **Konfigurasi Koneksi Database** (Opsional)

   - Buka file `config/koneksi.php`
   - Sesuaikan jika perlu:
     ```php
     $host = "localhost";
     $username = "root";
     $password = "";          // Kosongkan untuk XAMPP
     $database = "db_mahasiswa";
     ```

5. **Akses Aplikasi**
   - Buka browser
   - Akses: `http://localhost/Tugas Rovi/index.php`
   - Aplikasi siap digunakan! 🎉

## 📖 Cara Menggunakan

### 1️⃣ Melihat Data (READ)

- Buka halaman `index.php`
- Semua data mahasiswa akan ditampilkan dalam tabel

### 2️⃣ Menambah Data (CREATE)

- Klik tombol **"+ Tambah Mahasiswa"**
- Isi semua field yang tersedia:
  - NIM
  - Nama Lengkap
  - Jurusan
  - Email
- Klik tombol **"Simpan"**
- Data akan tersimpan dan kembali ke halaman utama

### 3️⃣ Mengubah Data (UPDATE)

- Pada tabel data, klik tombol **"Edit"** di baris data yang ingin diubah
- Form akan terisi otomatis dengan data yang ada
- Ubah data sesuai kebutuhan
- Klik tombol **"Update"**
- Data akan diperbarui

### 4️⃣ Menghapus Data (DELETE)

- Pada tabel data, klik tombol **"Hapus"** di baris data yang ingin dihapus
- Akan muncul konfirmasi: **"Apakah Anda yakin ingin menghapus data ini?"**
- Klik **"OK"** untuk menghapus, atau **"Cancel"** untuk membatalkan
- Data akan terhapus dari database

## 🔄 Alur Program

```
┌─────────────────────────────────────────────────────┐
│                   index.php                         │
│              (Tampil Semua Data)                    │
│                                                     │
│  ┌─────────────┐  ┌─────────────┐  ┌────────────┐ │
│  │   Tambah    │  │    Edit     │  │   Hapus    │ │
│  └──────┬──────┘  └──────┬──────┘  └─────┬──────┘ │
└─────────┼─────────────────┼────────────────┼────────┘
          │                 │                │
          ▼                 ▼                ▼
   tambah.php          edit.php         hapus.php
   (CREATE)            (UPDATE)          (DELETE)
          │                 │                │
          └─────────┬───────┴────────────────┘
                    ▼
           config/koneksi.php
                    │
                    ▼
              Database MySQL
              (db_mahasiswa)
```

## 📝 Penjelasan File Utama

### 1. `config/koneksi.php`

File ini berisi konfigurasi koneksi ke database MySQL menggunakan **mysqli**. File ini di-_include_ di setiap halaman yang membutuhkan akses database.

### 2. `index.php`

Halaman utama yang menampilkan semua data mahasiswa dalam bentuk tabel. Fitur:

- Menampilkan data dari database
- Tombol tambah data
- Tombol edit dan hapus untuk setiap baris data
- Total jumlah mahasiswa

### 3. `tambah.php`

Halaman untuk menambah data mahasiswa baru. Proses:

- Menampilkan form input
- Validasi input (semua field harus diisi)
- Menyimpan data ke database dengan query INSERT
- Redirect ke index.php setelah berhasil

### 4. `edit.php`

Halaman untuk mengubah data mahasiswa yang sudah ada. Proses:

- Menerima parameter ID dari URL
- Mengambil data berdasarkan ID dengan query SELECT
- Menampilkan form dengan value terisi otomatis
- Menyimpan perubahan dengan query UPDATE
- Redirect ke index.php setelah berhasil

### 5. `hapus.php`

File untuk menghapus data mahasiswa. Proses:

- Menerima parameter ID dari URL
- Menghapus data dengan query DELETE
- Redirect ke index.php setelah berhasil

### 6. `assets/css/style.css`

File CSS yang mengatur tampilan aplikasi. Fitur:

- Desain modern dengan gradient
- Responsive untuk berbagai ukuran layar
- Styling untuk tabel, form, dan button

## ⚠️ Catatan Penting

1. **Keamanan:** Aplikasi ini dibuat untuk pembelajaran dasar. Untuk aplikasi production, tambahkan:

   - Prepared Statements untuk mencegah SQL Injection
   - Validasi input yang lebih ketat
   - Sanitasi output dengan htmlspecialchars()
   - Session management untuk autentikasi

2. **URL Rewriting:** Saat ini aplikasi menggunakan URL standar PHP. Untuk URL yang lebih bersih, bisa menggunakan `.htaccess` (Apache) atau mengimplementasikan routing sederhana.

3. **Validasi:** Aplikasi ini menggunakan validasi dasar. Untuk aplikasi yang lebih robust, tambahkan:
   - Validasi format email
   - Validasi unique NIM
   - Validasi panjang karakter
   - Regex validation

##  Troubleshooting

### Error: "Koneksi database gagal"

**Solusi:**

- Pastikan MySQL sudah running
- Cek username, password, dan nama database di `config/koneksi.php`
- Pastikan database `db_mahasiswa` sudah dibuat

### Error: "Call to undefined function mysqli_connect()"

**Solusi:**

- Pastikan extension mysqli aktif di php.ini
- Buka `php.ini`, cari `;extension=mysqli`, hilangkan tanda `;`
- Restart Apache

### Halaman blank/putih

**Solusi:**

- Aktifkan display errors di php.ini: `display_errors = On`
- Atau tambahkan di awal file PHP:
  ```php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  ```

### CSS tidak muncul

**Solusi:**

- Cek path CSS di file HTML: `assets/css/style.css`
- Pastikan folder assets/css/style.css sudah ada
- Clear browser cache (Ctrl + F5)