# Smart Financial

Aplikasi web untuk mencatat keuangan pribadi, dibuat dengan PHP native tanpa framework.

## A. Project Overview

| Item | Keterangan |
|---|---|
| Nama proyek | Smart Financial |
| Deskripsi | Mencatat pemasukan dan pengeluaran, melihat ringkasan bulanan, dan menelusuri riwayat perubahan |
| Tujuan | Proyek latihan untuk memahami MVC, pemrograman prosedural, database, dan keamanan web dasar |
| Jenis | Web application |
| Status | Fitur utama selesai dibuat; dokumentasi dan penyempurnaan berlangsung |
| Peran | Pengembang tunggal (backend, frontend, database), belajar dengan bantuan AI |

## B. Technology Stack

| Kategori | Teknologi |
|---|---|
| Backend | PHP 8.4 (native), PDO |
| Database | MySQL 8.4 |
| Frontend | HTML, CSS, JavaScript (Fetch API) |
| Grafik | Chart.js 4.4.1 (CDN) |
| Server pengembangan | PHP built-in server |
| Tools | Git, GitHub, VS Code, PowerShell |

## C. Programming Paradigm

**Procedural programming.** Program disusun sebagai fungsi-fungsi dengan data berupa variabel dan array.

- Nama fungsi diberi awalan (`auth`, `user`, `transaksi`, `riwayat`) karena fungsi PHP bersifat global.
- PDO dipakai sebagai object bawaan PHP, tetapi kode aplikasi tidak memakai class buatan sendiri.
- JavaScript di browser berjalan berdasarkan event, misalnya saat bulan diganti.

## D. Software Architecture

**Model-View-Controller (MVC)** dalam model client-server.

| Bagian | Tanggung jawab |
|---|---|
| Model | Aturan bisnis dan perintah SQL |
| View | Tampilan |
| Controller | Menerima request, memanggil Model, memilih tanggapan |

```mermaid
flowchart LR
    B[Browser] --> I[public/index.php] --> R[Router] --> C[Controller]
    C --> M[Model] --> D[(MySQL)]
    C --> V[View] --> B
    C -- JSON --> B
```

### Rendering

| Bagian | Metode |
|---|---|
| Register, login, transaksi | SSR |
| Ringkasan dan grafik Beranda | CSR lewat `GET /api/beranda` |
| Tabel History | CSR lewat `GET /api/riwayat` |

### Struktur folder

```
public/        index.php (front controller), css/, js/
controllers/   auth.php, beranda.php, transaksi.php, riwayat.php
models/        user.php, transaksi.php, riwayat.php
views/         auth/, beranda/, transaksi/, riwayat/, layout/
core/          router.php, helpers.php
config/        database.php
database/      schema.sql
routes.php     daftar semua route
```

### Daftar route

| Metode dan alamat | Fungsi |
|---|---|
| `GET /` | Halaman awal |
| `GET, POST /register` | Membuat akun |
| `GET, POST /login` | Masuk |
| `POST /logout` | Keluar |
| `GET /beranda`, `GET /api/beranda` | Beranda dan datanya |
| `GET /transaksi`, `POST /transaksi` | Daftar dan tambah |
| `GET /transaksi/tambah` | Form tambah |
| `GET, POST /transaksi/ubah` | Ubah |
| `POST /transaksi/hapus` | Hapus |
| `GET /riwayat`, `GET /api/riwayat` | History dan datanya |

## E. Database Design

DBMS: MySQL, database `smart_financial` (utf8mb4). Skema lengkap ada di `database/schema.sql`.

```mermaid
erDiagram
    user ||--o{ transaksi : memiliki
    transaksi |o--o{ riwayat : dicatat
    user {
        int id PK
        varchar username UK
        varchar password
        timestamp dibuat_pada
    }
    transaksi {
        int id PK
        int user_id FK
        date tanggal
        varchar keterangan
        enum jenis
        decimal nominal
        timestamp dibuat_pada
        timestamp diubah_pada
    }
    riwayat {
        int id PK
        int transaksi_id FK
        varchar keterangan_transaksi
        enum aksi
        varchar kolom_diubah
        varchar nilai_lama
        varchar nilai_baru
        timestamp dibuat_pada
    }
```

- `nominal` memakai `DECIMAL(15,2)` dan harus lebih dari 0.
- Akun yang masih punya transaksi tidak bisa dihapus (`ON DELETE RESTRICT`).
- Saat transaksi dihapus, `riwayat.transaksi_id` menjadi `NULL`. Kolom `keterangan_transaksi` menyimpan salinan nama agar riwayat tetap terbaca.

## F. Core Features

- **Autentikasi:** satu akun saja, login dengan username dan password, logout.
- **Transaksi:** tambah, lihat per bulan, ubah, dan hapus dengan konfirmasi.
- **Ringkasan:** total pemasukan, pengeluaran, saldo (boleh minus), dan grafik batang.
- **History:** mencatat tambah, ubah (nilai lama dan baru per kolom), dan hapus.

## G. Development Practices

### Version control
Satu branch per pekerjaan (`feature/`, `fix/`, `docs/`, `chore/`), Pull Request ke `main`, dan Conventional Commits.

### Validasi
Data diperiksa di Model: kolom wajib, format tanggal, panjang teks, jenis transaksi, dan nominal.

### Keamanan

| Penerapan | Melindungi dari |
|---|---|
| Prepared statement | SQL injection |
| `htmlspecialchars` dan `textContent` | XSS |
| `password_hash` dan `password_verify` | Kebocoran password asli |
| CSRF token pada form POST | Permintaan palsu dari situs lain |
| `session_regenerate_id` saat login | Session fixation |
| Cookie `HttpOnly` dan `SameSite=Lax` | Pencurian dan penyalahgunaan cookie |
| Akun database hanya `SELECT, INSERT, UPDATE, DELETE` | Kerusakan struktur database |
| `.env` tidak di-commit | Kebocoran kredensial |

### Error handling
Router menampilkan 404 untuk alamat tak dikenal, API mengembalikan JSON dengan status error, dan CSRF token yang salah ditolak dengan 403.

### Testing
Pengujian dilakukan manual di browser. Belum ada automated test.

| Skenario | Hasil yang diharapkan |
|---|---|
| Register saat akun sudah ada | Diarahkan ke login |
| Password salah | Pesan error tampil |
| Halaman terlindungi tanpa login | Diarahkan ke login |
| Tambah, ubah, hapus transaksi | Daftar, total, dan History berubah |
| Token CSRF diubah | Ditolak (403) |

## Cara Menjalankan

Kebutuhan: PHP 8.4 (ekstensi `pdo_mysql`, `mbstring`) dan MySQL 8.4.

1. Clone repository:
   ```powershell
   git clone https://github.com/TonggiSimanjuntak/smart-financial.git
   cd smart-financial
   ```
2. Sebagai root MySQL, buat database dan akun aplikasi (ganti password):
   ```sql
   CREATE DATABASE smart_financial CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'smart_financial'@'localhost' IDENTIFIED BY 'ganti-password';
   GRANT SELECT, INSERT, UPDATE, DELETE ON smart_financial.* TO 'smart_financial'@'localhost';
   SOURCE database/schema.sql;
   ```
3. Salin `.env.example` menjadi `.env`, lalu isi password:
   ```powershell
   Copy-Item .env.example .env
   ```
4. Jalankan server, lalu buka `http://localhost:8000`:
   ```powershell
   php -S localhost:8000 -t public public/index.php
   ```

## Keterbatasan

- Hanya satu pengguna, tanpa reset password, kategori, dan ekspor.
- Belum ada pembatasan percobaan login.
- Pesan login membedakan username dan password yang salah, sehingga username bisa ditebak.
- Grafik membutuhkan koneksi internet.
- Cek login dan pengambilan data form masih ditulis berulang.
