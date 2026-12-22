# 07 — Hasil Audit Menyeluruh Sistem KawanKRS

Audit ini menggabungkan 4 pendekatan skill yang terinstal di workspace:
- **`security-audit`**: Batas kepercayaan (*trust boundary*), IDOR/BOLA, eskalasi hak akses, dan *rate limiting*.
- **`ponytail-audit`**: Bug tersembunyi, *edge cases*, dead code (~480 baris), dan celah pengujian.
- **`laravel-best-practices`**: Query Eloquent, FormRequest, konsistensi service, dan kebersihan controller.
- **`ui-ux-pro-max`**: Keterbacaan tipografi, kontras, penghilangan teks hardcoded & kesan generik AI.

**Asumsi Beban (*Expected Load*)**: Aplikasi portal akademik kampus skala menengah (~500–5.000 mahasiswa aktif, puluhan dosen PA, lonjakan trafik saat periode pengisian KRS).

---

## Ringkasan Temuan

### MUST FIX (Bug Kritis & Celah Keamanan)

1. **Bug SQL Crash & Pembagian Nol pada Recommendation Engine** (`app/Services/RecommendationService.php:L106, L219`)
   - **Apa ini**: Fallback query saat mata kuliah belum lulus prasyarat dan perhitungan efisiensi anggaran pada `generatePackages()`.
   - **Masalah**: Baris 106 masih memanggil `MataKuliah::where('kode_mk', $kodeMk)` padahal kolom di `mst_courses` adalah `code`. Untuk mahasiswa baru (belum lulus prasyarat), halaman Generator KRS akan crash (`Undefined column: kode_mk`). Selain itu baris 219 membagi dengan `$budget` tanpa cek `> 0` (`DivisionByZeroError`).
   - **Perbaikan**: Ganti `where('kode_mk', ...)` menjadi `where('code', ...)` dan tambahkan penjagaan `$budget > 0 ? ... : 0`.
   - **Dampak jika dilewati**: Mahasiswa baru atau input budget `0` langsung mengalami error 500.

2. **IDOR / Bypass Otorisasi Antar Dosen PA** (`app/Http/Controllers/AdvisorController.php`, `app/Http/Controllers/Transaction/AdvisingNoteController.php`, `app/Http/Controllers/Transaction/StudyPlanController.php`)
   - **Apa ini**: Endpoint detail mahasiswa, simpan catatan bimbingan, dan persetujuan/revisi KRS oleh Dosen PA.
   - **Masalah**: Hanya memeriksa role `dosen`, tidak memeriksa apakah mahasiswa tersebut benar-benar anak wali dari dosen yang sedang login (`studentProfile->advisor_id === $advisor->id`). Dosen A bisa menyetujui atau mengubah status KRS anak wali Dosen B cukup dengan mengganti `{id}` di URL.
   - **Perbaikan**: Wajibkan validasi `advisor_id === Auth::id()` (abort `403` jika bukan anak walinya).
   - **Dampak jika dilewati**: Pelanggaran batas otorisasi akademik (data transkrip & persetujuan KRS bisa dimanipulasi dosen lain).

3. **Eskalasi Hak Akses & Hapus SuperAdmin oleh Admin Akademik** (`app/Http/Controllers/AdminController.php:L260-310`)
   - **Apa ini**: Fitur Tambah & Hapus User pada portal Admin Akademik.
   - **Masalah**: `storeUser()` menerima `role` bebas sehingga Admin biasa bisa membuat akun `superadmin`, dan `destroyUser()` mengizinkan Admin biasa menghapus akun `superadmin` atau menghapus akunnya sendiri.
   - **Perbaikan**: Tolak (`403`) jika non-SuperAdmin mencoba membuat atau menghapus role `superadmin`, serta cegah user menghapus dirinya sendiri.
   - **Dampak jika dilewati**: Admin biasa dapat mengambil alih kendali penuh sistem (*privilege escalation*).

4. **Tidak Ada Rate Limiting pada Login & Register** (`routes/web.php:L22-25`)
   - **Apa ini**: Endpoint autentikasi publik `POST /login` dan `POST /register`.
   - **Masalah**: Tidak terpasang middleware `throttle`, sehingga rentan *brute-force password* dan spam registrasi akun.
   - **Perbaikan**: Tambahkan middleware `throttle:6,1` pada `POST /login` dan `throttle:5,1` pada `POST /register`.
   - **Dampak jika dilewati**: Akun dosen/admin dapat ditebak terus-menerus tanpa pembatasan.

---

### SHOULD FIX (Kualitas Kode, Dead Code & UI/UX)

5. **Dead Code ~480 Baris di 4 Controller Lama** (`AdminController.php`, `StudentController.php` dulu `MahasiswaController.php`, `AdvisorController.php` dulu `DosenController.php`, `SuperAdminController.php`)
   - **Apa ini**: Method-method lama (`mataKuliah`, `biayaSemester`, `storeNilaiMandiri`, `generator`, `pilihPaket`, `finalisasiDraf`, `storeCatatan`, `auditLogs`) yang sudah dipindahkan ke Controller modular (`Master\*`, `Transaction\*`, `System\*`).
   - **Masalah**: Tidak lagi dipanggil oleh `routes/web.php`, tetapi tetap membingungkan saat pemeliharaan kode.
   - **Perbaikan**: Hapus seluruh method dead code tersebut agar controller tetap tipis (*thin controller*).

6. **Tampilan `student/generator.blade.php` Masih Mengandung Kesan "AI" & Nilai Hardcoded** (`resources/views/student/generator.blade.php`)
   - **Apa ini**: Halaman Generator Paket KRS Mahasiswa.
   - **Masalah**: Masih menampilkan label `"PERENCANAAN STUDI CERDAS BERBASIS AI"`, tombol dummy non-fungsional `"Mode 2: Deskripsi & Cerita Minat (AI)"`, teks kecil `9px–11px` abu-abu pucat (`--slate-400`), serta angka hardcoded `"86.1% Kurikulum"` dan `"Rp 375.000 / SKS"` yang tidak dinamis mengikuti data mahasiswa.
   - **Perbaikan**: Sederhanakan sesuai pedoman `ui-ux-pro-max` & arahan dosen (hapus tombol dummy & gimmick AI, pakai tipografi `rem` kontras tinggi, tampilkan persentase SKS & tarif SKS dinamis).

7. **Tombol Quick-Fill Akun Contoh di Login Belum Dibatasi ke Environment Lokal** (`resources/views/auth/login.blade.php:L143-162`)
   - **Apa ini**: Kotak *Isi Otomatis Akun Contoh* berisi email & `password123`.
   - **Masalah**: Jika aplikasi di-deploy ke production, kredensial default tetap tampil di HTML publik.
   - **Perbaikan**: Bungkus blok tersebut dengan `@if(app()->isLocal()) ... @endif`.

8. **Celah Pengujian Regresi untuk Skenario Kritis** (`tests/Feature/KawanKrsFeatureTest.php`)
   - **Masalah**: Belum ada test untuk kasus mahasiswa baru (0 SKS lulus) membuka generator, proteksi IDOR antar dosen, dan proteksi eskalasi role Admin → SuperAdmin.
   - **Perbaikan**: Tambahkan feature test untuk seluruh skenario kritis tersebut.

---

### NICE TO HAVE

9. **Normalisasi Validasi `AdminController::storeUser()` ke FormRequest** — Pindahkan validasi inline ke `App\Http\Requests\Auth\StoreUserRequest` agar seragam dengan seluruh controller lainnya.

---

## Verdict & Status Tindak Lanjut
**SELESAI — Seluruh 9 temuan (4 Must Fix, 4 Should Fix, 1 Nice to Have) telah diperbaiki dan diverifikasi dengan PHPUnit & Laravel Pint:**
- [x] **#1** Fallback query `code` & proteksi `budget <= 0` pada `RecommendationService`.
- [x] **#2** Proteksi IDOR `advisor_id === Auth::id()` pada `AdvisorController`, `AdvisingNoteController`, dan `StudyPlanController`.
- [x] **#3 & #9** Proteksi eskalasi role SuperAdmin & larangan hapus diri sendiri di `AdminController` + `StoreUserRequest`.
- [x] **#4** Rate limiting `throttle:6,1` (`POST /login`) dan `throttle:5,1` (`POST /register`).
- [x] **#5** Pembersihan ~480 baris dead code di 4 controller lama.
- [x] **#6** Penyederhanaan `mahasiswa/generator.blade.php` (bebas gimmick AI & nilai dinamis).
- [x] **#7** Pembatasan kotak Quick-Fill Login ke `@if(app()->isLocal())`.
- [x] **#8** Penambahan regression test keamanan & edge case di `KawanKrsFeatureTest`.
