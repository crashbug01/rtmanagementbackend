# RT Management - Backend API

REST API untuk mengelola administrasi lingkungan RT: data warga, rumah dan riwayat huniannya, iuran bulanan maupun tahunan, pengeluaran kas, serta ringkasan arus kas per tahun.

Repositori ini adalah sisi server. Antarmuka webnya ada di [rtmanagementfrontend](https://github.com/crashbug01/rtmanagementfrontend).

## Latar Belakang

Pencatatan kas RT yang dilakukan manual sering menyulitkan saat harus menjawab pertanyaan sederhana: siapa yang menempati sebuah rumah, iuran mana yang belum lunas, dan berapa saldo kas tahun ini. API ini menyimpan semua data tersebut secara terstruktur dan menerapkan aturan iurannya di server.

## Fitur

- **Autentikasi token** dengan Laravel Sanctum (login dan logout).
- **Data warga**, termasuk unggah foto KTP (JPG atau PNG, maksimal 2 MB), status tetap atau kontrak, nomor telepon, dan status pernikahan.
- **Data rumah** dengan penempatan dan pengosongan penghuni. Setiap pergantian tercatat sebagai riwayat hunian.
- **Iuran kebersihan dan satpam**, bisa dibayar per bulan atau sekaligus satu tahun.
- **Pengeluaran kas** dengan operasi tambah, lihat, ubah, dan hapus.
- **Ringkasan dashboard** berisi pemasukan, pengeluaran, dan saldo untuk setiap bulan dalam satu tahun.

## Aturan Iuran

| Jenis iuran | Nominal minimum per bulan agar berstatus lunas |
| ----------- | ---------------------------------------------- |
| Satpam      | Rp100.000                                      |
| Kebersihan  | Rp15.000                                       |

- Pembayaran tahunan dibagi rata menjadi 12 catatan bulanan, lalu status tiap bulan ditentukan dari hasil pembagian tersebut.
- Status dihitung ulang ketika nominal pembayaran diubah.
- Dashboard hanya menghitung pembayaran berstatus `lunas` sebagai pemasukan.

## Teknologi

| Bagian        | Teknologi                                |
| ------------- | ---------------------------------------- |
| Bahasa        | PHP 8.3                                  |
| Framework     | Laravel 13                               |
| Autentikasi   | Laravel Sanctum 4                        |
| ORM           | Eloquent                                 |
| Database      | MySQL atau MariaDB (SQLite juga bisa)    |
| Dependensi    | Composer                                 |

## Keahlian yang Diterapkan

- Perancangan REST API dengan resource routing Laravel.
- Pemodelan relasi database, termasuk riwayat hunian antara rumah dan warga.
- Migration dan seeder untuk skema serta data contoh yang bisa diulang.
- Validasi request di sisi server.
- Pengelolaan unggahan berkas melalui Laravel Storage.
- Autentikasi berbasis token untuk aplikasi frontend yang terpisah.
- Agregasi data keuangan untuk kebutuhan visualisasi.

## Struktur Data

```mermaid
erDiagram
    HOUSES ||--o{ HOUSE_HISTORIES : memiliki
    RESIDENTS ||--o{ HOUSE_HISTORIES : menempati
    HOUSES ||--o{ PAYMENTS : ditagih
    RESIDENTS ||--o{ PAYMENTS : membayar
    EXPENSES {
        string keterangan
        decimal jumlah
        date tanggal_pengeluaran
    }
```

Penghuni aktif sebuah rumah adalah riwayat yang `tanggal_selesai`-nya masih kosong.

## Instalasi

### Prasyarat

- PHP 8.3 atau lebih baru
- Composer
- MySQL atau MariaDB (misalnya melalui Laragon, XAMPP, atau Herd)

### Langkah

1. Klon repositori dan pasang dependensi.

   ```bash
   git clone https://github.com/crashbug01/rtmanagementbackend.git
   cd rtmanagementbackend
   composer install
   ```

2. Siapkan berkas environment.

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Buat database baru, lalu sesuaikan `.env`. Contoh bawaan memakai SQLite, jadi ubah bagian berikut jika menggunakan MySQL.

   ```env
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=rtmanagement
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Jalankan migrasi beserta data contoh, lalu buat tautan storage agar foto KTP dapat diakses.

   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. Jalankan server.

   ```bash
   php artisan serve
   ```

API tersedia di `http://localhost:8000/api`.

### Akun Demo

| Email                    | Password      |
| ------------------------ | ------------- |
| `admin@rtmanagement.com` | `password123` |

Akun ini dibuat oleh seeder untuk keperluan pengembangan lokal. Ganti sebelum aplikasi dipakai di server publik.

Seeder juga mengisi 20 warga, 20 rumah, riwayat hunian, serta contoh pembayaran dan pengeluaran tahun 2026.

## Penggunaan API

Kirim header `Accept: application/json` pada setiap request. Selain login, semua endpoint di bawah memerlukan `Authorization: Bearer <token>`.

### Login

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@rtmanagement.com","password":"password123"}'
```

Nilai `token` pada respons dipakai untuk request berikutnya.

### Daftar Endpoint

| Method    | Endpoint                  | Keterangan                              |
| --------- | ------------------------- | --------------------------------------- |
| POST      | `/api/login`              | Masuk dan mendapatkan token             |
| POST      | `/api/logout`             | Menghapus token aktif                   |
| GET       | `/api/user`               | Data pengguna yang sedang login         |
| GET, POST | `/api/residents`          | Daftar dan tambah warga                 |
| GET, PUT  | `/api/residents/{id}`     | Detail dan ubah data warga              |
| DELETE    | `/api/residents/{id}`     | Hapus warga tanpa riwayat               |
| GET, POST | `/api/houses`             | Daftar dan tambah rumah                 |
| GET       | `/api/houses/{id}`        | Detail rumah beserta riwayat penghuni   |
| PUT       | `/api/houses/{id}`        | Ubah kode rumah                         |
| DELETE    | `/api/houses/{id}`        | Hapus rumah                             |
| POST      | `/api/houses/{id}/assign` | Tempatkan warga di rumah                |
| POST      | `/api/houses/{id}/empty`  | Kosongkan rumah                         |
| GET, POST | `/api/payments`           | Daftar dan catat pembayaran             |
| GET, PUT  | `/api/payments/{id}`      | Detail dan ubah nominal pembayaran      |
| DELETE    | `/api/payments/{id}`      | Hapus pembayaran                        |
| GET, POST | `/api/expenses`           | Daftar dan catat pengeluaran            |
| GET, PUT  | `/api/expenses/{id}`      | Detail dan ubah pengeluaran             |
| DELETE    | `/api/expenses/{id}`      | Hapus pengeluaran                       |
| GET       | `/api/dashboard/summary`  | Ringkasan kas, parameter opsional `year` |

Menghapus rumah juga menghapus riwayat hunian dan pembayaran yang terkait. Warga yang sudah memiliki riwayat hunian atau pembayaran tidak dapat dihapus (respons 409).

### Contoh Pembayaran Tahunan

`POST /api/payments`

```json
{
  "house_id": 1,
  "resident_id": 1,
  "jenis_iuran": "satpam",
  "tipe_pembayaran": "tahunan",
  "jumlah": 1200000,
  "tahun": 2026,
  "tanggal_bayar": "2026-01-05"
}
```

Untuk pembayaran bulanan, gunakan `"tipe_pembayaran": "bulanan"` dan sertakan `bulan` (1 sampai 12).

## Struktur Proyek

```text
app/Http/Controllers/API/   Logika endpoint
app/Models/                 Model Eloquent dan aturan status iuran
database/migrations/        Skema database
database/seeders/           Data contoh
routes/api.php              Definisi rute API
```
