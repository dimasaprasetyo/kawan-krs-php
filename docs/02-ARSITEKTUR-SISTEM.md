# 02 — Arsitektur Sistem & Struktur Folder

KawanKRS dibangun menggunakan pola **Laravel MVC** yang diperkuat dengan **Modular Service Layer Pattern** (mengadopsi struktur `compro-backend`) agar seluruh modul selaras dari lapisan Database, Model, Service, Controller, Request, Resource, hingga View.

---

## 1. Tech Stack
- **Backend**: PHP 8.3 (CLI/FPM NTS), Laravel Framework
- **Database**: PostgreSQL (`kawankrs`) dengan kolom waktu berbasis **Epoch (`integer`)** dan **Soft Delete Epoch**
- **Frontend**: Laravel Blade SSR + Custom CSS (`public/css/kawankrs.css`, tema Crimson/Maroon `#7A1B28`) + FontAwesome + JavaScript interaktif
- **Code Quality & Testing**: Laravel Pint (`vendor/bin/pint`), PHPUnit (`php artisan test`)

---

## 2. Pola Service Layer (`DefaultService` Pattern)
Semua logika bisnis ditaruh di Service, sedangkan Controller hanya menjadi penghubung tipis (*thin controller*).

- **Base Service** (1 entitas/tabel): `Store`, `Update`, `Get`, `Delete`, serta `Add` / `Remove` untuk tabel pivot.
- **Service Lanjutan** (memanggil beberapa Base Service dalam 1 transaksi DB via `$subService = true`): `Create`, `Edit`, `Remove`, atau aksi domain khusus (`DoLoginService`, `RegisterUserService`, `GenerateStudyPlanService`, dll.).
- **Blueprint Macro & Traits**:
  - Macro migrasi: `userFootprints()`, `epochTimestamps()`, `epochSoftDeletes()`, `uniqueSoftDelete()`.
  - Traits Service: `App\Traits\Audit`, `App\Traits\Identifier`, `App\Traits\Pagination`.

Detail lengkap aturan penamaan dapat dilihat di [05-STANDAR-CODING-DAN-KONVENSI.md](./05-STANDAR-CODING-DAN-KONVENSI.md).

---

## 3. Struktur Direktori MVC Selaras per Modul

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/             # LoginController, RegisterController, UserController
│   │   ├── Master/           # FacultyController, MajorController, CourseController, TuitionRateController
│   │   ├── Transaction/      # GradeHistoryController, StudyPlanController, AdvisingNoteController
│   │   └── System/           # DashboardController, AuditLogController
│   ├── Middleware/           # RoleMiddleware (RBAC berbasis auth_roles)
│   ├── Requests/             # FormRequest dikelompokkan per Auth/, Master/, Transaction/, System/
│   └── Resources/            # API/Data Resource dikelompokkan per Auth/, Master/, Transaction/, System/
├── Models/
│   ├── Auth/                 # User, Role, UserDetail, StudentProfile
│   ├── Master/               # Faculty, Major, Course, CoursePrerequisite, TuitionRate
│   ├── Transaction/          # GradeHistory, StudyPlan, StudyPlanItem, AdvisingNote
│   └── System/               # AuditLog
├── Providers/
│   ├── AppServiceProvider.php
│   ├── BlueprintMacroServiceProvider.php
│   └── RegisterService/      # RegisterAuthService, RegisterMasterService, RegisterTransactionService, RegisterSystemService
├── Services/
│   ├── DefaultService.php
│   ├── ServiceInterface.php
│   ├── Auth/
│   │   ├── DoLoginService.php
│   │   ├── DoLogoutService.php
│   │   ├── RegisterUserService.php
│   │   ├── CreateUserService.php
│   │   ├── EditUserService.php
│   │   ├── RemoveUserService.php
│   │   ├── User/             # StoreUserService, UpdateUserService, GetUserService, DeleteUserService
│   │   ├── Role/             # StoreRoleService, UpdateRoleService, GetRoleService, DeleteRoleService
│   │   ├── UserDetail/       # StoreUserDetailService, UpdateUserDetailService, GetUserDetailService, DeleteUserDetailService
│   │   └── StudentProfile/   # StoreStudentProfileService, UpdateStudentProfileService, GetStudentProfileService, DeleteStudentProfileService
│   ├── Master/
│   │   ├── Faculty/
│   │   ├── Major/
│   │   ├── Course/
│   │   ├── CoursePrerequisite/
│   │   └── TuitionRate/
│   ├── Transaction/
│   │   ├── GradeHistory/
│   │   ├── StudyPlan/
│   │   ├── StudyPlanItem/
│   │   └── AdvisingNote/
│   └── System/
│       └── AuditLog/
└── Traits/
    ├── Audit.php
    ├── Identifier.php
    └── Pagination.php

docs/                         # Dokumentasi teknis & fungsional (.md)
public/css/kawankrs.css       # Design system utama KawanKRS
resources/views/              # Blade templates dikelompokkan selaras per modul & portal
routes/web.php                # Definisi rute aplikasi
tests/Feature/                # Pengujian integrasi PHPUnit
```
