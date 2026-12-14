# 05 — Standar Coding dan Konvensi Proyek

Dokumen ini menjadi acuan baku (*single source of truth*) selama tahap development KawanKRS agar seluruh struktur database, folder MVC, dan pola Service tetap konsisten dengan arsitektur referensi (`compro-backend`).

---

## 1. Konvensi Penamaan Bahasa
- Seluruh nama **tabel, kolom, Model, Controller, Service, Request, Resource, dan variabel kode** menggunakan **Bahasa Inggris** (`snake_case` untuk database, `PascalCase` untuk class, `camelCase` untuk method/variabel).
- Teks antarmuka pengguna (*UI copy*), label form, dan pesan validasi/notifikasi tetap menggunakan **Bahasa Indonesia** sesuai dokumen SKPL & DPPL.

---

## 2. Konvensi Prefix Tabel & Pengelompokan Modul
Setiap tabel wajib menggunakan prefix sesuai modulnya (kecuali tabel bawaan Laravel seperti `sessions`, `cache`, `jobs`, `password_reset_tokens`):

| Prefix | Nama Modul | Folder MVC (`Model`, `Service`, `Controller`, `Request`, `Resource`, `View`) | Cakupan Tabel |
| :--- | :--- | :--- | :--- |
| `auth_` | Autentikasi & Profil Pengguna | `Auth/` | `auth_users`, `auth_roles`, `auth_user_details`, `auth_student_profiles` |
| `mst_` | Master Data Akademik & Tarif | `Master/` | `mst_faculties`, `mst_majors`, `mst_courses`, `mst_course_prerequisites`, `mst_tuition_rates` |
| `trx_` | Transaksi & Aktivitas Studi | `Transaction/` | `trx_grade_histories`, `trx_study_plans`, `trx_study_plan_items`, `trx_advising_notes` |
| `sys_` | Sistem & Audit | `System/` | `sys_audit_logs` |

---

## 3. Konvensi Audit Trail & Kolom Waktu (Epoch)
- **Semua tabel utama** (kecuali pivot table, opsional jika dibutuhkan) wajib memiliki kolom audit trail berikut melalui Blueprint Macro:
  - `id` (primary key auto-increment)
  - `uuid` (`uuid`, unique, diisi `Str::uuid7()`)
  - `is_active` (`integer`, default `1`)
  - `version` (`integer`, default `0`, naik +1 setiap update)
  - `created_by`, `updated_by`, `deleted_by` (`integer`, nullable) → macro `$table->userFootprints()`
  - `created_at`, `updated_at` (`integer`, nullable, **epoch**) → macro `$table->epochTimestamps()`
  - `deleted_at` (`integer`, nullable, **epoch**) → macro `$table->epochSoftDeletes()`
  - Unique constraint ramah soft-delete → macro `$table->uniqueSoftDelete(...)`
- **Semua kolom yang berhubungan dengan waktu** (seperti `email_verified_at`, `finalized_at`, `approved_at`) disimpan dalam format **epoch (`integer`)**.
- Kolom yang sifatnya sekadar informasi/label (seperti `cohort` angkatan `2021`, `academic_year` `2024/2025`) boleh menggunakan `string` atau `integer` biasa.
- Pada Eloquent Model: `public $timestamps = false;` karena `created_at`, `updated_at`, dan `deleted_at` dikelola secara eksplisit sebagai epoch oleh Trait `Audit`.

---

## 4. Konvensi Service Layer (Base Service vs Service Lanjutan)
Seluruh logika bisnis wajib ditempatkan di dalam `app/Services/{Module}/`. Controller hanya bertugas menerima Request, memanggil Service, lalu mengembalikan View / Redirect / JSON Resource.

Semua Service mewarisi `App\Services\DefaultService` dan mengimplementasikan `App\Services\ServiceInterface`, dengan format respons standar:
```php
[
    'response_code' => 200,
    'error' => null,
    'message' => '...',
    'data' => ...,
]
```

### A. Base Service (Operasi Atomik 1 Entitas / 1 Tabel)
Diletakkan di subfolder entitasnya, misal `app/Services/Auth/User/`, `app/Services/Auth/UserDetail/`:
- **`Store{Entity}Service`** — Menyimpan 1 record baru ke tabel entitas.
- **`Update{Entity}Service`** — Memperbarui 1 record di tabel entitas.
- **`Get{Entity}Service`** — Mengambil daftar/detail record (mendukung filter & paginasi).
- **`Delete{Entity}Service`** — Soft-delete record entitas.
- **`Add{Pivot}Service`** & **`Remove{Pivot}Service`** — Khusus untuk tabel pivot.

### B. Service Lanjutan / Orchestrator (Memanggil Beberapa Base Service)
Diletakkan di root modulnya, misal `app/Services/Auth/`:
- Penamaan orkestrasi CRUD lintas tabel: **`Create{Entity}Service`**, **`Edit{Entity}Service`**, **`Remove{Entity}Service`**.
- Penamaan aksi domain khusus: **`DoLoginService`**, **`DoLogoutService`**, **`RegisterUserService`**, **`GenerateStudyPlanService`**, dsb.
- Saat memanggil Base Service dari dalam Service Lanjutan, kirim parameter kedua `$subService = true` agar seluruh langkah berjalan dalam **1 transaksi database (`DB::beginTransaction`)** milik Service Lanjutan.

---

## 5. Aturan Khusus Modul Auth & User
- **`auth_users`** hanya menyimpan kebutuhan login: `email`, `password`, `email_verified_at`, `remember_token`, dan kolom audit trail.
- **`auth_roles`** menyimpan daftar peran (`mahasiswa`, `dosen`, `admin`, `superadmin`). RBAC sementara berbasis `role_id` (belum memakai tabel permissions).
- **`auth_user_details`** menyimpan profil umum user (`user_id`, `role_id`, `faculty_id`, `major_id`, `identifier` NIM/NIP, `full_name`, `phone_number`).
- **`auth_student_profiles`** memisahkan data akademik khusus mahasiswa (`user_id`, `advisor_id`, `cohort`, `current_semester`, `gpa`, `passed_credits`, `target_credits`, `active_credits`, `academic_status`, `graduation_prospect`, `track`).
- **Login**: Hanya menggunakan **Email & Password**.
- **Registrasi (`/register`)**: Dibatasi khusus untuk **Mahasiswa** (akun Dosen PA, Admin, dan Super Admin dikelola oleh Admin/Super Admin).
- **Master Fakultas & Prodi Awal**: Seeder awal fokus pada **Fakultas Teknik Informatika** — **S1 PJJ Informatika**, dengan struktur master tabel yang siap diperluas ke fakultas/prodi lain.
