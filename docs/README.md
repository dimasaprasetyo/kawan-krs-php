# Dokumentasi Proyek KawanKRS

**KawanKRS** (*Sistem Cerdas Rekomendasi Rencana Studi*) adalah aplikasi web berbasis **PHP 8.3 & Laravel** dengan database **PostgreSQL** untuk membantu mahasiswa **S1 PJJ Informatika, Fakultas Teknik Informatika** (Telkom University) dalam menyusun Kartu Rencana Studi (KRS) secara cerdas berdasarkan riwayat nilai, prasyarat mata kuliah, batas SKS, dan anggaran biaya semester.

Seluruh dokumentasi pengembangan proyek ini disimpan secara terpusat di dalam folder `docs/`.

---

## Daftar Dokumen

| No | Dokumen | Deskripsi | Status |
| :--- | :--- | :--- | :--- |
| 01 | [01-KONSEP-DAN-FITUR.md](./01-KONSEP-DAN-FITUR.md) | Konsep inti, 4 aktor/role, pemetaan Kebutuhan Fungsional (KF-01 s.d. KF-11) & Use Case (UC-01 s.d. UC-12) sesuai SKPL-1.0 & DPPL-01. | Aktif |
| 02 | [02-ARSITEKTUR-SISTEM.md](./02-ARSITEKTUR-SISTEM.md) | Arsitektur Laravel MVC + Modular Service Layer Pattern (`compro-backend`), struktur folder per modul (`Auth`, `Master`, `Transaction`, `System`), dan strategi UI. | Aktif |
| 03 | [03-SKEMA-DATABASE.md](./03-SKEMA-DATABASE.md) | Skema database PostgreSQL (`kawankrs`) full-English ber-prefix (`auth_`, `mst_`, `trx_`, `sys_`), ERD, audit trail epoch, dan data seeder. | Aktif |
| 04 | [04-ROADMAP-DEVELOPMENT.md](./04-ROADMAP-DEVELOPMENT.md) | Rencana kerja bertahap (roadmap) dari fondasi & modul Auth hingga aplikasi siap sidang/produksi. | Aktif |
| 05 | [05-STANDAR-CODING-DAN-KONVENSI.md](./05-STANDAR-CODING-DAN-KONVENSI.md) | Standar baku penamaan, prefix tabel, kolom epoch & audit trail, Base Service vs Service Lanjutan, dan aturan modul Auth & User. | Aktif |
| 06 | [06-USER-PERSONA-DAN-WIREFRAME.md](./06-USER-PERSONA-DAN-WIREFRAME.md) | 5 User Persona, wireframe low-fidelity penyederhanaan UI Mahasiswa & Dosen PA, serta pedoman aksesibilitas & anti-AI look. | Aktif |
| 07 | [07-HASIL-AUDIT-SISTEM.md](./07-HASIL-AUDIT-SISTEM.md) | Laporan audit menyeluruh (Security Audit, Ponytail Quality/Lean, Laravel Best Practices, UI/UX Pro Max). | Aktif |

### Rencana Dokumen Lanjutan (Fase Berikutnya)
- `06-ALGORITMA-REKOMENDASI.md` — Penjelasan mendalam logika *scoring*, filter prasyarat, pembagian Paket A/B/C, dan kalkulasi simulasi IPK.
- `07-KEAMANAN-DAN-RBAC.md` — Kebijakan autentikasi, middleware hak akses per role, proteksi CSRF/XSS, dan pencatatan `sys_audit_logs`.
- `08-PENGUJIAN-DAN-QA.md` — Daftar skenario pengujian (*Test Plan*), PHPUnit Feature/Unit Test, dan hasil validasi UAT.

---

## Menjalankan Proyek Secara Lokal

```bash
# 1. Pastikan PostgreSQL aktif dengan database `kawankrs`
# 2. Migrasi ulang dan isi data awal
php artisan migrate:fresh --seed

# 3. Jalankan server lokal
php artisan serve --port=8000

# 4. Jalankan pengujian otomatis
php artisan test --compact
```
