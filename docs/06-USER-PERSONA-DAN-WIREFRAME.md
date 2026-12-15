# 06 — User Persona, Wireframe, dan Pedoman Revisi UI/UX

Dokumen ini disusun sebagai tindak lanjut evaluasi dosen terhadap antarmuka KawanKRS agar desain aplikasi:
1. **Tidak terasa "generik AI"** (menghilangkan badge gimmick, gradien berlebihan, dan dekorasi visual yang tidak perlu).
2. **Sederhana & fokus** (mengurangi kepadatan informasi dalam satu halaman, khususnya untuk **Mahasiswa** dan **Dosen PA**).
3. **Jelas dibaca oleh semua usia** (tipografi lebih besar, kontras warna teks lebih tegas, serta tersedia **Menu Pengaturan Tampilan & Aksesibilitas** untuk mengatur ukuran huruf, kontras tinggi, dan kepadatan tata letak tanpa merusak layout).

---

## 1. Lima (5) User Persona KawanKRS

### Persona 1: Nadya Salsabila — Mahasiswa PJJ Tingkat Akhir (Bekerja/Magang)
- **Usia**: 21 tahun | **Peran**: Mahasiswa Semester 7 (S1 PJJ Informatika)
- **Karakteristik & Kebiasaan**: Mengakses portal di sela waktu magang/kerja menggunakan laptop atau layar 13 inci; terbiasa dengan aplikasi web modern tetapi tidak punya waktu membaca halaman yang penuh teks.
- **Kebutuhan Utama**: Melihat IPK, sisa SKS menuju 144 SKS, dan menyusun paket KRS Semester 8 yang pas dengan anggaran biaya serta prasyarat skripsi.
- **Kendala (Pain Points)**: Halaman dashboard lama terlalu panjang karena menggabungkan profil, 5 kartu statistik, transkrip 6 semester, dan catatan PA sekaligus.

### Persona 2: Alya Wahyudi — Mahasiswa Baru PJJ
- **Usia**: 18 tahun | **Peran**: Mahasiswa Semester 1 (S1 PJJ Informatika)
- **Karakteristik & Kebiasaan**: Baru pertama kali menyusun KRS secara mandiri; masih awam dengan aturan prasyarat berantai dan perhitungan IPS/IPK.
- **Kebutuhan Utama**: Alur penyusunan rencana studi yang terstruktur langkah demi langkah (atur target SKS & anggaran → bandingkan 3 paket → lihat alasan singkat → simpan draf).
- **Kendala (Pain Points)**: Bingung bila dihadapkan pada terlalu banyak badge warna-warni, istilah teknis, dan angka dalam satu layar.

### Persona 3: Prof. Dr. Ir. Wisnu Jatmiko — Dosen Pembimbing Akademik Senior
- **Usia**: 58 tahun | **Peran**: Dosen PA (Fakultas Teknik Informatika)
- **Karakteristik & Kebiasaan**: Menggunakan laptop di ruang kerja dengan kacamata baca; fokus pada kecepatan memeriksa anak wali dan memberikan catatan/persetujuan KRS; kurang nyaman dengan huruf kecil (`11px–12px`) dan warna teks abu-abu pudar.
- **Kebutuhan Utama**:
  - Daftar mahasiswa bimbingan yang rapi, jelas, dan mudah dipindai (bentuk tabel bersih).
  - Halaman detail mahasiswa yang tidak menumpuk (terpisah dalam tab: **Draf KRS & Persetujuan**, **Riwayat Nilai**, **Catatan Bimbingan**).
  - **Menu Pengaturan Tampilan** untuk memperbesar ukuran teks (*Normal / Besar / Sangat Besar*) dan mengaktifkan *Kontras Tinggi* secara instan tanpa merusak tata letak.
- **Kendala (Pain Points)**: Terlalu banyak kartu kecil dengan teks pucat membuat mata cepat lelah saat memeriksa puluhan mahasiswa bimbingan.

### Persona 4: Rina Marlina — Admin Akademik (Staf BAA)
- **Usia**: 36 tahun | **Peran**: Admin Akademik
- **Karakteristik & Kebiasaan**: Bekerja rutin mengelola data master mata kuliah, prasyarat, tarif SKS, dan akun pengguna setiap awal semester.
- **Kebutuhan Utama**: Tabel CRUD yang cepat, filter sederhana, modal Tambah/Edit yang langsung fokus ke field inti, dan notifikasi status yang jelas.

### Persona 5: Dr. Sarah Jenkins — Super Administrator
- **Usia**: 44 tahun | **Peran**: Super Administrator / Pengelola Sistem
- **Karakteristik & Kebiasaan**: Memantau kesehatan sistem, audit log keamanan, dan manajemen role pengguna.
- **Kebutuhan Utama**: Tabel log aktivitas yang mudah difilter berdasarkan kategori & status, serta grafik tren aktivitas yang informatif tanpa dekorasi berlebihan.

---

## 2. Wireframe Low-Fidelity (Penyederhanaan Portal Mahasiswa & Dosen PA)

### A. Wireframe Portal Mahasiswa (`/student/dashboard`)
Menggunakan pendekatan **Tab Fokus** agar tidak menumpuk seluruh informasi dalam satu layar panjang:

```text
+-------------------------------------------------------------------------+
| [Logo] KawanKRS   [Ringkasan] [Rencana Studi]    [⚙ Tampilan] [Profil] |
+-------------------------------------------------------------------------+
| Nadya Salsabila • NIM 2106721094 • S1 PJJ Informatika (Semester 7)      |
| Dosen PA: Prof. Dr. Ir. Wisnu Jatmiko                                   |
+-------------------------------------------------------------------------+
| [ IPK: 3.82 / 4.00 ]   [ SKS Lulus: 124 / 144 ]   [ Beban Aktif: 20 ]   |
+-------------------------------------------------------------------------+
| Tabs:  [ (1) Ringkasan & Status KRS ]   [ (2) Riwayat Transkrip Nilai ] |
+-------------------------------------------------------------------------+
| TAB 1 (Default — Ringkas & Fokus):                                      |
|  - Progres Kelulusan (124/144 SKS — 86%) + Tombol [Susun Rencana Studi] |
|  - Ringkasan Draf KRS Aktif (jika sudah memilih paket)                  |
|  - Catatan Terbaru Dosen PA (1 kartu bersih, teks kontras tinggi)       |
|                                                                         |
| TAB 2 (Riwayat Transkrip Studi):                                        |
|  - Tombol [+ Tambah Nilai Mandiri]                                      |
|  - Tabel Nilai per Semester (bersih, lega, mudah dibaca)                |
+-------------------------------------------------------------------------+
```

### B. Wireframe Portal Dosen PA (`/advisor/dashboard` & `/advisor/students/{id}`)
Mengganti grid kartu padat dengan **Tabel Bimbingan Bersih** + **Detail Mahasiswa 3 Tab**:

```text
+-------------------------------------------------------------------------+
| DAFTAR MAHASISWA BIMBINGAN                                              |
| [ Total: 6 ]   [ Rata-rata IPK: 3.55 ]   [ Tingkat Akhir: 2 ]           |
| [ Cari Nama / NIM... ]  [ Semua | On-Track | Perlu Pendampingan ]       |
+-------------------------------------------------------------------------+
| Nama & NIM        | Angkatan | Semester | IPK  | SKS Lulus | Aksi       |
| Nadya Salsabila   | 2021     | Sem. 7   | 3.82 | 124 / 144 | [Tinjau >] |
| Dimas Farhan      | 2022     | Sem. 5   | 2.84 | 76 / 144  | [Tinjau >] |
+-------------------------------------------------------------------------+

--- HALAMAN DETAIL MAHASISWA (/advisor/students/{id}) ---
+-------------------------------------------------------------------------+
| [< Kembali]  Nadya Salsabila (NIM 2106721094) • IPK 3.82 • 124/144 SKS  |
+-------------------------------------------------------------------------+
| Tabs: [ (1) Draf KRS & Persetujuan ] [ (2) Transkrip ] [ (3) Catatan ]  |
+-------------------------------------------------------------------------+
| TAB 1: Daftar MK pada Draf KRS + Form [Setujui KRS] / [Minta Revisi]    |
| TAB 2: Tabel Riwayat Transkrip Nilai per Semester                       |
| TAB 3: Form Tambah Catatan PA + Riwayat Catatan Bimbingan               |
+-------------------------------------------------------------------------+
```

---

## 3. Pedoman Anti-"AI Look" & Pengaturan Aksesibilitas

1. **Tipografi & Kontras Nyata**:
   - Font dasar `15px` (`--font-size-base`), label minimal `13px`, teks utama `#0F172A`, teks sekunder `#334155` (hindari abu-abu terlalu pucat `#94A3B8` untuk informasi penting).
   - Gunakan `font-variant-numeric: tabular-nums` agar angka IPK, SKS, dan biaya sejajar rapi.
2. **Desain Tenang & Utilitarian**:
   - Hilangkan badge `"AI"`, ikon tongkat sihir berlebihan, emoji pada kartu statistik, dan gradien warna-warni yang tidak fungsional.
   - Warna maroon `#7A1B28` dipakai secara disiplin untuk identitas merek, tombol utama, dan tab aktif.
3. **Menu Pengaturan Tampilan (Tersedia untuk Semua Role)**:
   - Ikon **Pengaturan Tampilan** di navbar/topbar membuka modal pengaturan yang langsung menerapkan CSS variable pada `<html>` dan tersimpan di `localStorage`:
     - **Ukuran Teks**: `Normal (100%)`, `Besar (112%)`, `Sangat Besar (125%)` — menggunakan `rem` sehingga seluruh komponen, padding, dan tabel ikut menyesuaikan proporsional tanpa merusak layout.
     - **Mode Kontras**: `Standar` vs `Kontras Tinggi` (teks `#000000`, border lebih tegas `#94A3B8`).
     - **Kepadatan Tata Letak**: `Nyaman (Default)` vs `Ringkas`.
