# Kawan-KRS

**Kawan-KRS** adalah aplikasi berbasis web untuk mendukung pengelolaan Kartu Rencana Studi (KRS), bimbingan akademik, dan administrasi akademik.

Aplikasi ini menyediakan beberapa portal berdasarkan hak akses pengguna, yaitu Mahasiswa, Dosen Pembimbing Akademik, Admin Akademik, dan Super Admin.

## Fitur Utama

### 1. Mahasiswa
- Dashboard mahasiswa.
- Pengelolaan riwayat nilai.
- Generator paket mata kuliah.
- Simulasi IPK.
- Pemilihan paket mata kuliah.
- Finalisasi rencana studi.

### 2. Dosen Pembimbing Akademik
- Dashboard dosen.
- Melihat detail mahasiswa.
- Memberikan catatan bimbingan akademik.
- Menyetujui rencana studi mahasiswa.

### 3. Admin Akademik
- Dashboard administrasi.
- Pengelolaan data mata kuliah.
- Pengelolaan biaya semester.
- Manajemen pengguna.

### 4. Super Admin
- Dashboard super administrator.
- Manajemen pengguna.
- Pemantauan audit log aktivitas sistem.

## Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| Backend | PHP 8.3+ |
| Framework | Laravel 13 |
| Frontend Build Tool | Vite 8 |
| CSS Framework | Tailwind CSS 4 |
| Backend Dependency Manager | Composer |
| Frontend Dependency Manager | npm / pnpm |
| Database | SQLite |
| AI Provider | Google Gemini |

## Persyaratan Sistem

Pastikan perangkat telah memiliki:
- PHP 8.3 atau lebih baru.
- Composer.
- Node.js dan npm.
- pnpm (opsional, jika menggunakan pnpm).
- Git.

## Instalasi dan Konfigurasi

### 1. Clone Repository

```bash
git clone https://github.com/dimasaprasetyo/kawan-krs-php.git
cd kawan-krs-php
```

### 2. Install Dependencies

Install dependency backend:

```bash
composer install
```

Install dependency frontend menggunakan pnpm:

```bash
pnpm install
```

Atau gunakan npm:

```bash
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Untuk Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Untuk Linux/macOS:

```bash
cp .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Konfigurasi Database

Aplikasi menggunakan SQLite sebagai database bawaan.

Pastikan file `database/database.sqlite` tersedia. Jika belum tersedia, buat file tersebut terlebih dahulu.

```bash
php artisan migrate
```

Untuk mengisi data awal aplikasi, jalankan:

```bash
php artisan db:seed
```

### 6. Jalankan Aplikasi

Jalankan server backend:

```bash
php artisan serve
```

Jalankan frontend menggunakan terminal terpisah:

```bash
pnpm dev
```

Atau jika menggunakan npm:

```bash
npm run dev
```

Buka aplikasi melalui browser:

http://127.0.0.1:8000

## Konfigurasi Integrasi AI

Aplikasi menyediakan konfigurasi integrasi AI menggunakan Google Gemini.

Konfigurasi dapat diatur melalui file `.env`:

```env
LLM_PROVIDER=gemini
LLM_API_KEY=your_api_key
LLM_MODEL=gemini-2.5-flash
```

Ganti `your_api_key` dengan API key milik sendiri apabila fitur integrasi AI digunakan.

**Catatan:** Jangan mengunggah API key atau informasi rahasia ke repository publik.

## Dokumentasi API

API menggunakan autentikasi dan pembatasan akses berdasarkan role pengguna.

### Mahasiswa

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/mahasiswa/study-plans` | Melihat data rencana studi |
| GET | `/api/mahasiswa/grade-histories` | Melihat riwayat nilai |
| POST | `/api/mahasiswa/generate-paket` | Menghasilkan paket mata kuliah |
| POST | `/api/mahasiswa/simulasi-ipk` | Melakukan simulasi IPK |

### Dosen Pembimbing Akademik

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/dosen/mahasiswa/{studentId}/catatan` | Melihat catatan bimbingan mahasiswa |

### Admin Akademik

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/admin/dashboard` | Mengambil data dashboard |
| GET | `/api/admin/mata-kuliah` | Mengambil data mata kuliah |
| GET | `/api/admin/biaya-semester` | Mengambil data biaya semester |
| GET | `/api/admin/users` | Mengambil data pengguna |

### Super Admin

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/superadmin/dashboard` | Mengambil data dashboard |
| GET | `/api/superadmin/audit-logs` | Mengambil data audit log |

## Menjalankan Pengujian

Untuk menjalankan pengujian aplikasi, gunakan perintah:

```bash
php artisan test
```

## Lisensi

Proyek ini menggunakan lisensi MIT. Lihat file `LICENSE` pada repository untuk informasi lebih lanjut.