# 03 — Skema Database (PostgreSQL)

Database utama proyek menggunakan **PostgreSQL** (`kawankrs`) dengan konvensi penamaan **Bahasa Inggris**, **prefix per modul** (`auth_`, `mst_`, `trx_`, `sys_`), serta kolom **audit trail & waktu berbasis epoch (`integer`)**.

---

## 1. Kolom Audit Trail Standar (Di Semua Tabel Utama)
Setiap tabel utama (kecuali tabel pivot opsional) memiliki kolom standar berikut:
- `id` (`bigserial` PK)
- `uuid` (`uuid`, unique)
- `is_active` (`integer`, default `1`)
- `version` (`integer`, default `0`)
- `created_by`, `updated_by`, `deleted_by` (`integer`, nullable)
- `created_at`, `updated_at`, `deleted_at` (`integer` epoch, nullable)

---

## 2. Diagram Relasi Entitas (ERD)

```mermaid
erDiagram
    auth_users ||--|| auth_user_details : "has detail"
    auth_users ||--o| auth_student_profiles : "has student profile"
    auth_users ||--o{ auth_student_profiles : "advisor_id (Dosen PA)"
    auth_roles ||--o{ auth_user_details : "role_id"
    mst_faculties ||--o{ mst_majors : "faculty_id"
    mst_faculties ||--o{ auth_user_details : "faculty_id"
    mst_majors ||--o{ auth_user_details : "major_id"

    mst_majors ||--o{ mst_courses : "major_id"
    mst_courses ||--o{ mst_course_prerequisites : "course_id / prerequisite_course_id"
    mst_majors ||--o{ mst_tuition_rates : "major_id"

    auth_users ||--o{ trx_grade_histories : "user_id"
    mst_courses ||--o{ trx_grade_histories : "course_id"
    auth_users ||--o{ trx_study_plans : "user_id"
    trx_study_plans ||--o{ trx_study_plan_items : "study_plan_id"
    mst_courses ||--o{ trx_study_plan_items : "course_id"
    auth_users ||--o{ trx_advising_notes : "student_id / advisor_id"
    auth_users ||--o{ sys_audit_logs : "user_id"
```

---

## 3. Daftar Tabel per Modul

### Modul `auth_` (Autentikasi & Profil Pengguna)
| Tabel | Deskripsi | Kolom Utama (di luar Audit Trail) |
| :--- | :--- | :--- |
| `auth_users` | Khusus kredensial login & verifikasi akun. | `email` (unique soft delete), `email_verified_at` (epoch int), `password`, `remember_token` |
| `auth_roles` | Master peran pengguna (`mahasiswa`, `dosen`, `admin`, `superadmin`). | `name`, `code` (unique soft delete), `description` |
| `auth_user_details` | Profil umum pengguna, peran, serta relasi fakultas & prodi. | `user_id` (FK), `role_id` (FK), `faculty_id` (FK nullable), `major_id` (FK nullable), `identifier` (NIM/NIP, unique soft delete), `full_name`, `phone_number` (nullable) |
| `auth_student_profiles` | Data akademik khusus pengguna dengan role Mahasiswa. | `user_id` (FK), `advisor_id` (FK `auth_users` nullable), `cohort` (string, mis. `2021`), `current_semester` (int), `gpa` (decimal 3,2), `passed_credits` (int), `target_credits` (int), `active_credits` (int), `academic_status` (string), `graduation_prospect` (string), `track` (string) |

### Modul `mst_` (Master Data)
| Tabel | Deskripsi | Kolom Utama (di luar Audit Trail) |
| :--- | :--- | :--- |
| `mst_faculties` | Master Fakultas (seeder awal: *Fakultas Teknik Informatika*). | `code` (unique soft delete), `name`, `description` |
| `mst_majors` | Master Program Studi (seeder awal: *S1 PJJ Informatika*). | `faculty_id` (FK), `code` (unique soft delete), `name`, `degree` (S1/S2/D3), `target_credits` (default 144) |
| `mst_courses` | Katalog mata kuliah kurikulum. | `major_id` (FK), `code` (unique soft delete), `name`, `credits` (SKS), `recommended_semester`, `type` (`mandatory`/`elective`), `category`, `description` |
| `mst_course_prerequisites` | Pivot prasyarat antar mata kuliah (tanpa audit trail penuh, cukup `course_id`, `prerequisite_course_id`, `min_grade`). | `course_id` (FK), `prerequisite_course_id` (FK), `min_grade` |
| `mst_tuition_rates` | Master tarif biaya tetap & biaya per SKS per semester/jalur. | `major_id` (FK), `academic_year`, `track`, `fixed_fee`, `credit_fee` |

### Modul `trx_` (Transaksi Akademik)
| Tabel | Deskripsi | Kolom Utama (di luar Audit Trail) |
| :--- | :--- | :--- |
| `trx_grade_histories` | Riwayat transkrip nilai mahasiswa. | `user_id` (FK), `course_id` (FK), `taken_semester`, `grade_letter`, `grade_point`, `is_passed` |
| `trx_study_plans` | Header draf/final KRS mahasiswa. | `user_id` (FK), `target_semester`, `package_name`, `total_credits`, `estimated_cost`, `status` (`draft`/`finalized`/`approved`/`revision`), `finalized_at` (epoch int nullable) |
| `trx_study_plan_items` | Pivot item mata kuliah dalam `trx_study_plans`. | `study_plan_id` (FK), `course_id` (FK), `priority` |
| `trx_advising_notes` | Catatan bimbingan dari Dosen PA ke mahasiswa. | `student_id` (FK), `advisor_id` (FK), `title`, `note`, `approval_status` |

### Modul `sys_` (Sistem)
| Tabel | Deskripsi | Kolom Utama (di luar Audit Trail) |
| :--- | :--- | :--- |
| `sys_audit_logs` | Log aktivitas keamanan & operasional sistem. | `user_id` (FK nullable), `action`, `description`, `status`, `category`, `ip_address` |

---

## 4. Data Seeder Awal
- **Fakultas**: `FTI` — **Fakultas Teknik Informatika**
- **Program Studi**: `IF-PJJ` — **S1 PJJ Informatika**
- **Roles**: `mahasiswa`, `dosen`, `admin`, `superadmin`
- **Akun Default** (password: `password123`, login menggunakan **Email**):

| Role | Nama Lengkap | Email | Identifier (NIM/NIP) |
| :--- | :--- | :--- | :--- |
| `mahasiswa` | Nadya Salsabila | `nadya.salsabila@kawankrs.ac.id` | `2106721094` |
| `dosen` | Prof. Dr. Wisnu Jatmiko | `wisnu.jatmiko@kawankrs.ac.id` | `197804122005011002` |
| `admin` | Rina Marlina | `rina.marlina@univ.ac.id` | `ADM-2024-001` |
| `superadmin` | Dr. Sarah Jenkins | `sarah.jenkins@kawankrs.ac.id` | `SADM-001` |
