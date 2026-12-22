# 01 — Konsep dan Spesifikasi Fitur KawanKRS

Dokumen ini merangkum konsep dasar, peran pengguna (*actors*), serta pemetaan Kebutuhan Fungsional (KF) dan Use Case (UC) berdasarkan dokumen **SKPL-1.0** dan **DPPL-01**.

---

## 1. Tujuan Sistem
KawanKRS dirancang untuk mengatasi kendala mahasiswa dalam merencanakan KRS, meliputi:
- Risiko salah ambil mata kuliah yang belum memenuhi prasyarat (*prerequisite*).
- Ketidakpastian estimasi biaya kuliah (UKT/SKS) pada semester berjalan.
- Sulitnya memproyeksikan kenaikan IPK dan target kelulusan tepat waktu.
- Kurangnya visibilitas Dosen PA terhadap draf rencana studi mahasiswa sebelum masa perwalian berakhir.

---

## 2. Peran Pengguna (Aktor & RBAC)

| Role | Deskripsi | Portal Utama |
| :--- | :--- | :--- |
| **Mahasiswa** (`mahasiswa`) | Mengelola riwayat nilai mandiri, menjalankan generator rekomendasi paket KRS cerdas (Mode Form & Mode AI/LLM), simulasi IPK, memilih & memfinalisasi draf KRS, serta membaca catatan Dosen PA. | `/student/dashboard` |
| **Dosen PA** (`dosen`) | Memantau daftar mahasiswa bimbingan, meninjau riwayat nilai dan draf KRS mahasiswa, menyetujui/revisi KRS, serta memberikan catatan bimbingan (*PA Notes*). | `/advisor/dashboard` |
| **Admin Akademik** (`admin`) | Mengelola data master kurikulum (Mata Kuliah & Prasyarat), mengatur Tarif SKS/Biaya Semester, serta manajemen akun pengguna. | `/admin/dashboard` |
| **Super Admin** (`superadmin`) | Memantau kesehatan infrastruktur sistem, mengelola seluruh pengguna, dan memantau *Audit Logs* aktivitas keamanan & akademik. | `/superadmin/dashboard` |

---

## 3. Pemetaan Kebutuhan Fungsional (KF-01 s.d. KF-11) & Use Case (UC-01 s.d. UC-12)

| Kode UC | Nama Use Case | Aktor | Kode KF | Status Implementasi |
| :--- | :--- | :--- | :--- | :--- |
| **UC-01** | Registrasi Akun Baru | Mahasiswa, Dosen, Admin | KF-01 | Terimplementasi (`/register`) |
| **UC-02** | Login & Autentikasi Berbasis Role | Semua Aktor | KF-01 | Terimplementasi (`/login`) |
| **UC-03** | Melihat Dashboard & Progres Akademik | Mahasiswa | KF-02 | Terimplementasi (`/student/dashboard`) |
| **UC-04** | Input & Hapus Riwayat Nilai Mandiri | Mahasiswa | KF-03 | Terimplementasi (`POST/DELETE /student/grades`) |
| **UC-05** | Generate Rekomendasi Paket KRS Cerdas (Paket A, B, C) | Mahasiswa | KF-04, KF-05 | Terimplementasi (`/student/generator`, Mode Form & AI/LLM) |
| **UC-06** | Simulasi Proyeksi IP Semester & IPK | Mahasiswa | KF-06 | Terimplementasi (`POST /api/student/simulate-gpa`) |
| **UC-07** | Memilih & Memfinalisasi Draf KRS | Mahasiswa | KF-07 | Terimplementasi (`/student/select-package`, `/student/finalize`) |
| **UC-08** | Melihat Daftar & Detail Mahasiswa Bimbingan | Dosen PA | KF-08 | Terimplementasi (`/advisor/dashboard`, `/advisor/students/{id}`) |
| **UC-09** | Memberikan Catatan Bimbingan (PA Notes) | Dosen PA | KF-08 | Terimplementasi (`POST /advisor/students/{id}/notes`) |
| **UC-10** | Kelola Master Mata Kuliah & Prasyarat | Admin Akademik | KF-09 | Terimplementasi (`/admin/courses`) |
| **UC-11** | Kelola Tarif SKS & Biaya Semester | Admin Akademik | KF-10 | Terimplementasi (`/admin/tuition-rates`) |
| **UC-12** | Manajemen Pengguna & Monitoring Audit Logs | Admin / Super Admin | KF-11 | Terimplementasi (`/admin/user-management`, `/superadmin/audit-logs`) |
