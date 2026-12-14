# 04 — Roadmap Tahap Development

Dokumen ini mencatat progres pengembangan aktual KawanKRS secara terstruktur per modul. Setiap modul diselesaikan menyeluruh (Migrasi, Model, Base Service, Service Lanjutan, Request, Resource, Controller, View, dan PHPUnit Test) sebelum lanjut ke modul berikutnya.

---

## Fase 0: Persiapan & Standarisasi (Selesai)
- [x] Setup Laravel, PHP 8.3, PostgreSQL (`kawankrs`).
- [x] Menghapus **Floating Demo Mode Bar** dan route bypass `/demo-switch/{role}`.
- [x] Menyusun dokumentasi inti di folder `docs/` (`01` s.d. `05`) dan menyepakati konvensi `compro-backend`.

---

## Fase 1: Fondasi & Modul `Auth` + Master Fakultas/Prodi (Selesai)
- [x] Membuat Blueprint macros (`userFootprints`, `epochTimestamps`, `epochSoftDeletes`, `uniqueSoftDelete`), `UniqueData` rule, `BaseModel`, dan Trait `Audit`/`Identifier`/`Pagination` berbasis epoch `integer`.
- [x] Membuat migrasi ber-prefix:
  - `mst_faculties`, `mst_majors` (seeder awal: *Fakultas Teknik Informatika* — *S1 PJJ Informatika*).
  - `auth_roles`, `auth_users`, `auth_user_details`, `auth_student_profiles`.
- [x] Membuat Model terkelompok (`App\Models\Auth\*`, `App\Models\Master\Faculty`, `App\Models\Master\Major`).
- [x] Membuat Base Services (`Store`, `Update`, `Get`, `Delete`) untuk `User`, `Role`, `UserDetail`, `StudentProfile`, `Faculty`, `Major`.
- [x] Membuat Service Lanjutan: `DoLoginService` (email only), `DoLogoutService`, `RegisterUserService` (khusus mahasiswa), `CreateUserService`, `EditUserService`, `RemoveUserService`.
- [x] Membuat Middleware RBAC berbasis `auth_roles` (`role:mahasiswa`, `role:dosen`, `role:admin`, `role:superadmin`).
- [x] Menyesuaikan `LoginController`, `RegisterController`, FormRequest, Resource, dan View Login/Register (hapus pilihan role di Register, login email-only).
- [x] Pengujian PHPUnit untuk seluruh alur Auth, registrasi mahasiswa, dan proteksi RBAC.

---

## Fase 2: Modul `Master` (Kurikulum & Biaya Semester) (Selesai)
- [x] Perbaikan higienitas migrasi: 1 file migrasi = 1 tabel (`0001_01_01_000000_create_auth_users_table.php`, `create_password_reset_tokens_table.php`, `create_sessions_table.php`, `create_rencana_studi_items_table.php`).
- [x] Migrasi & Model: `mst_courses`, `mst_course_prerequisites`, `mst_tuition_rates` dengan audit trail epoch `integer`.
- [x] Base Services (`Store`, `Update`, `Get`, `Delete`, serta `Add`/`Remove` untuk pivot prasyarat) & Service Lanjutan (`Create`, `Edit`, `Remove`).
- [x] Controller (`Master\CourseController`, `Master\TuitionRateController`), FormRequest, Resource, dan View Admin dengan fitur CRUD lengkap (Tambah, Edit via Modal, Hapus, Filter/Search).
- [x] Pengujian PHPUnit CRUD Master Course & TuitionRate (termasuk soft-delete epoch & versioning).

---

## Fase 3: Modul `Transaction` (Akademik, Generator KRS & Bimbingan PA) (Selesai)
- [x] Migrasi & Model (1 file = 1 tabel, epoch `integer`): `trx_grade_histories`, `trx_study_plans`, `trx_study_plan_items` (pivot), `trx_advising_notes`.
- [x] Base Services (`Store`, `Update`, `Delete`, serta `Add`/`Remove` untuk pivot item) & Service Lanjutan (`CreateGradeHistoryService`, `RemoveGradeHistoryService`, `SelectStudyPlanService`, `FinalizeStudyPlanService`, `ApproveStudyPlanService`, `CreateAdvisingNoteService`) terdaftar di `RegisterTransactionService`.
- [x] Thin Controllers (`Transaction\GradeHistoryController`, `Transaction\StudyPlanController`, `Transaction\AdvisingNoteController`), FormRequests, `StudyPlanResource`, dan alur persetujuan/revisi KRS oleh Dosen PA.
- [x] Pengujian PHPUnit end-to-end: pilih paket KRS -> finalisasi -> persetujuan Dosen PA (cek epoch `finalized_at` & `approved_at`).

---

## Fase 4: Modul `System` (Audit Logs & Dashboard Monitoring) (Selesai)
- [x] Migrasi & Model (1 file = 1 tabel, epoch `integer`): `sys_audit_logs` (`App\Models\System\AuditLog`).
- [x] Service (`StoreAuditLogService`, `GetAuditLogService`) terdaftar di `RegisterSystemService`, `AuditLogResource`, dan `System\AuditLogController`.
- [x] Peningkatan UI/UX: grafik interaktif Chart.js di Dashboard Admin & notifikasi toast SweetAlert2 pada layout portal.

---

## Fase 5: Sinkronisasi Dokumen SKPL/DPPL & Finalisasi QA
- [ ] Memperluas PHPUnit Feature & Unit Test untuk seluruh Use Case (UC-01 s.d. UC-12) dan proteksi RBAC.
- [ ] Formatting kode dengan Laravel Pint (`vendor/bin/pint`).
- [ ] Penyelarasan akhir dokumen **SKPL-1.0** dan **DPPL-01** dengan hasil implementasi aktual.
