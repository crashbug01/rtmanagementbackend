# Sistem Manajemen Kas & Iuran RT - Backend API

Repositori ini berisi kode sumber backend berbasis API untuk aplikasi manajemen iuran warga dan keuangan kas. Dibangun menggunakan Laravel dan diamankan dengan Laravel Sanctum.

## 🛠️ Prasyarat (Prerequisites)

Sebelum memulai instalasi, pastikan Anda sudah memasang perangkat lunak berikut di komputer Anda:

- PHP >= 8.2
- Composer
- MySQL atau MariaDB
- Web Server / Development tools (seperti XAMPP, Laragon, atau Herd)

## 🚀 Panduan Instalasi

Ikuti langkah-langkah berikut untuk menjalankan server backend di lingkungan lokal Anda:

### 1. Klon Repositori

```bash
git clone [https://github.com/username/nama-repo-backend.git](https://github.com/username/nama-repo-backend.git)
cd nama-repo-backend
```

### 2. Instal Dependensi PHP

```bash
composer install
```

### 3. Konfigurasi Environment File

Salin file .env.example menjadi .env:

```
cp .env.example .env
```

Buka file .env yang baru dibuat, lalu sesuaikan konfigurasi database:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=root
DB_PASSWORD=
```

Pastikan juga konfigurasi aplikasi dan URL SPA (React) Anda sudah benar untuk menangani CORS:

```
APP_URL=http://localhost:8000
FRONTEND_URL=http://localhost:5173
```

(Catatan: Sesuaikan FRONTEND_URL jika React Anda tidak berjalan di port 5173).

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Jalankan Migrasi Database & Seeders

Buat database baru di MySQL dengan nama yang sesuai di file .env, lalu jalankan perintah berikut untuk membuat tabel dan data awal:

```bash
php artisan migrate --seed
```

### 6. Jalankan Server Lokal

```bash
php artisan serve
```

Secara bawaan, backend API Anda sekarang akan berjalan dan dapat diakses di URL: http://localhost:8000

## 🔒 Autentikasi API

Proyek ini menggunakan Laravel Sanctum untuk sistem autentikasi token.

Setiap request yang membutuhkan autentikasi wajib menyertakan header:
Authorization: Bearer <your_token>

Pastikan header Accept: application/json selalu disertakan pada setiap request dari frontend.

## 📌 Endpoint Utama API

Semua endpoint di bawah ini menggunakan prefiks `/api`. Endpoint terproteksi memerlukan header `Authorization: Bearer <token_anda>`.

### 🔓 Rute Publik (Tanpa Autentikasi)

- `POST /api/login` - Autentikasi pengguna / masuk ke sistem.
- `GET /api/unauthorized` - Endpoint pengalihan bawaan jika token tidak valid atau kosong (HTTP Status `401`).

### 🔒 Rute Terproteksi (Siklus Middleware `auth:sanctum`)

#### 👤 Autentikasi & Sesi

- `POST /api/logout` - Menghapus token aktif dan keluar dari sistem.
- `GET /api/user` - Mengambil data profil pengguna yang sedang login.

#### 🏠 Manajemen Rumah (Houses)

- `GET /api/houses` - Mengambil semua data unit rumah.
- `POST /api/houses` - Menambahkan unit rumah baru.
- `GET /api/houses/{id}` - Melihat detail unit rumah spesifik.
- `PUT|PATCH /api/houses/{id}` - Memperbarui data kode/identitas rumah.
- `DELETE /api/houses/{id}` - Menghapus data unit rumah.
- `POST /api/houses/{id}/assign` - Menghubungkan/menempatkan warga ke dalam rumah.
- `POST /api/houses/{id}/empty` - Mengosongkan status hunian rumah.

#### 👥 Manajemen Warga (Residents)

- `GET /api/residents` - Mengambil semua daftar data warga.
- `POST /api/residents` - Mendaftarkan data warga baru.
- `GET /api/residents/{id}` - Melihat detail data warga spesifik.
- `PUT|PATCH /api/residents/{id}` - Memperbarui data profil warga.
- `DELETE /api/residents/{id}` - Menghapus data warga dari sistem.

#### 💰 Pembayaran Iuran (Payments)

- `GET /api/payments` - Mengambil riwayat pembayaran iuran warga.
- `POST /api/payments` - Mencatat transaksi pembayaran iuran baru.
- `GET /api/payments/{id}` - Melihat detail slip iuran spesifik.
- `PUT|PATCH /api/payments/{id}` - Memperbarui nominal atau data pembayaran iuran.
- `DELETE /api/payments/{id}` - Menghapus riwayat data pembayaran.

#### 📉 Pengeluaran Kas (Expenses)

- `GET /api/expenses` - Mengambil daftar pengeluaran keuangan kas.
- `POST /api/expenses` - Mencatat data pengeluaran kas baru.
- `GET /api/expenses/{id}` - Melihat detail data pengeluaran spesifik.
- `PUT|PATCH /api/expenses/{id}` - Memperbarui rekaman data pengeluaran.
- `DELETE /api/expenses/{id}` - Menghapus rekaman data pengeluaran.

#### 📊 Laporan Grafik & Ringkasan (Dashboard)

- `GET /api/dashboard/summary` - Mengambil data agregasi total kas, iuran lunas, iuran belum lunas, dan statistik pengeluaran untuk halaman utama.
