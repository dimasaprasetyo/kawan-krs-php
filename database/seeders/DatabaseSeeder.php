<?php

namespace Database\Seeders;

use App\Models\Auth\Role;
use App\Models\Auth\User;
use App\Services\Auth\CreateUserService;
use App\Services\Auth\Role\StoreRoleService;
use App\Services\Master\Course\StoreCourseService;
use App\Services\Master\CoursePrerequisite\AddCoursePrerequisiteService;
use App\Services\Master\Faculty\StoreFacultyService;
use App\Services\Master\Major\StoreMajorService;
use App\Services\Master\TuitionRate\StoreTuitionRateService;
use App\Services\System\AuditLog\StoreAuditLogService;
use App\Services\Transaction\AdvisingNote\StoreAdvisingNoteService;
use App\Services\Transaction\GradeHistory\StoreGradeHistoryService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 0. Master Fakultas & Program Studi (Fokus awal: Fakultas Teknik Informatika — S1 PJJ Informatika)
        $faculty = app(StoreFacultyService::class)->execute([
            'code' => 'FTI',
            'name' => 'Fakultas Teknik Informatika',
            'description' => 'Fakultas Teknik Informatika Telkom University',
        ])['data'];

        $major = app(StoreMajorService::class)->execute([
            'faculty_id' => $faculty->id,
            'code' => 'IF-PJJ',
            'name' => 'S1 PJJ Informatika',
            'degree' => 'S1',
            'target_credits' => 144,
            'description' => 'Program Studi S1 Pendidikan Jarak Jauh Informatika',
        ])['data'];

        // 0b. Auth Roles
        $roles = [
            ['code' => Role::CODE_MAHASISWA, 'name' => 'Mahasiswa', 'description' => 'Pengguna mahasiswa penyusun KRS'],
            ['code' => Role::CODE_DOSEN, 'name' => 'Dosen PA', 'description' => 'Dosen Pembimbing Akademik'],
            ['code' => Role::CODE_ADMIN, 'name' => 'Admin Akademik', 'description' => 'Pengelola data master kurikulum & tarif'],
            ['code' => Role::CODE_SUPERADMIN, 'name' => 'Super Administrator', 'description' => 'Pengelola infrastruktur & audit sistem'],
        ];
        foreach ($roles as $roleData) {
            app(StoreRoleService::class)->execute($roleData);
        }

        $createUser = app(CreateUserService::class);

        // 1. Dosen Pembimbing Akademik
        /** @var User $dosenWisnu */
        $dosenWisnu = $createUser->execute([
            'full_name' => 'Prof. Dr. Ir. Wisnu Jatmiko, M.Eng.',
            'email' => 'wisnu.jatmiko@kawankrs.ac.id',
            'identifier' => '0015097401',
            'role_code' => Role::CODE_DOSEN,
            'password' => 'password123',
            'faculty_id' => $faculty->id,
            'major_id' => $major->id,
            'phone_number' => '+62 811-2345-678',
            'avatar' => 'wisnu.jpg',
        ])['data'];

        $createUser->execute([
            'full_name' => 'Prof. Ahmad Pratama',
            'email' => 'ahmad.pratama@univ.ac.id',
            'identifier' => '0012036502',
            'role_code' => Role::CODE_DOSEN,
            'password' => 'password123',
            'faculty_id' => $faculty->id,
            'major_id' => $major->id,
        ]);

        // 2. Administrators
        $createUser->execute([
            'full_name' => 'Rina Marlina, S.Sos.',
            'email' => 'rina.marlina@univ.ac.id',
            'identifier' => '198504122010122001',
            'role_code' => Role::CODE_ADMIN,
            'password' => 'password123',
            'faculty_id' => $faculty->id,
            'major_id' => $major->id,
        ]);

        $createUser->execute([
            'full_name' => 'Dr. Sarah Jenkins',
            'email' => 'sarah.jenkins@kawankrs.ac.id',
            'identifier' => '197908202005012003',
            'role_code' => Role::CODE_SUPERADMIN,
            'password' => 'password123',
            'faculty_id' => $faculty->id,
            'major_id' => $major->id,
        ]);

        // 3. Mahasiswa Utama: Nadya Salsabila
        /** @var User $nadya */
        $nadya = $createUser->execute([
            'full_name' => 'Nadya Salsabila',
            'email' => 'nadya.salsabila@kawankrs.ac.id',
            'identifier' => '2106721094',
            'role_code' => Role::CODE_MAHASISWA,
            'password' => 'password123',
            'faculty_id' => $faculty->id,
            'major_id' => $major->id,
            'phone_number' => '+62 812-3456-7890',
            'advisor_id' => $dosenWisnu->id,
            'cohort' => '2021',
            'current_semester' => 7,
            'gpa' => 3.82,
            'passed_credits' => 124,
            'target_credits' => 144,
            'active_credits' => 20,
            'track' => 'CUMLAUDE TRACK',
            'academic_status' => 'Mahasiswa Aktif',
            'graduation_prospect' => 'Sangat Tinggi (Predikat Cumlaude)',
            'toefl_score' => 590,
        ])['data'];

        // 4. Mahasiswa Lainnya (untuk bimbingan & user management)
        $otherStudents = [
            [
                'full_name' => 'Dimas Farhan',
                'email' => 'dimas.farhan@mhs.univ.ac.id',
                'identifier' => '2206834112',
                'cohort' => '2022',
                'current_semester' => 5,
                'gpa' => 2.84,
                'passed_credits' => 76,
                'active_credits' => 18,
                'graduation_prospect' => 'Perlu Pendampingan',
            ],
            [
                'full_name' => 'Clarissa Kusuma',
                'email' => 'clarissa.kusuma@mhs.univ.ac.id',
                'identifier' => '2306912348',
                'cohort' => '2023',
                'current_semester' => 3,
                'gpa' => 3.92,
                'passed_credits' => 42,
                'active_credits' => 22,
                'graduation_prospect' => 'On Track (Sem. 3)',
            ],
            [
                'full_name' => 'Fajar Ardiansyah',
                'email' => 'fajar.ardiansyah@mhs.univ.ac.id',
                'identifier' => '2106755431',
                'cohort' => '2021',
                'current_semester' => 7,
                'gpa' => 3.65,
                'passed_credits' => 126,
                'active_credits' => 18,
                'graduation_prospect' => 'On Track (Sem. 7)',
            ],
            [
                'full_name' => 'Alya Wahyudi',
                'email' => 'alya.wahyudi@mhs.univ.ac.id',
                'identifier' => '2406123456',
                'cohort' => '2024',
                'current_semester' => 1,
                'gpa' => 0.00,
                'passed_credits' => 0,
                'active_credits' => 20,
                'graduation_prospect' => 'Mahasiswa Baru',
            ],
            [
                'full_name' => 'Budi Santoso',
                'email' => 'budi.santoso@mhs.univ.ac.id',
                'identifier' => '2206432198',
                'cohort' => '2022',
                'current_semester' => 5,
                'gpa' => 3.51,
                'passed_credits' => 88,
                'active_credits' => 20,
                'graduation_prospect' => 'On Track (Sem. 5)',
            ],
        ];

        foreach ($otherStudents as $student) {
            $createUser->execute(array_merge($student, [
                'role_code' => Role::CODE_MAHASISWA,
                'password' => 'password123',
                'faculty_id' => $faculty->id,
                'major_id' => $major->id,
                'advisor_id' => $dosenWisnu->id,
            ]));
        }

        // 5. Master Mata Kuliah
        $mkList = [
            // Semester 1
            ['kode_mk' => 'CS101', 'nama_mk' => 'Pemrograman Berorientasi Objek', 'sks' => 3, 'semester_default' => 1, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Konsep fundamental OOP, pewarisan, polimorfisme, dan enkapsulasi.'],
            ['kode_mk' => 'CS102', 'nama_mk' => 'Dasar Pemrograman', 'sks' => 3, 'semester_default' => 1, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Pengenalan algoritma pemrograman terstruktur dan sintaks dasar.'],
            ['kode_mk' => 'CS103', 'nama_mk' => 'Kalkulus & Matematika Diskrit', 'sks' => 3, 'semester_default' => 1, 'kategori' => 'Teori', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Logika proposisi, teori himpunan, relasi, fungsi, dan kalkulus diferensial.'],
            ['kode_mk' => 'CS104', 'nama_mk' => 'Arsitektur Komputer', 'sks' => 3, 'semester_default' => 1, 'kategori' => 'Teori', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Organisasi memori, CPU, register, bus, dan instruksi assembly.'],
            ['kode_mk' => 'CS105', 'nama_mk' => 'Pengantar Sistem Informasi', 'sks' => 3, 'semester_default' => 1, 'kategori' => 'Teori', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Konsep sistem informasi, siklus data bisnis, dan transformasi digital.'],
            ['kode_mk' => 'CS106', 'nama_mk' => 'Pengantar Teknologi Informasi', 'sks' => 2, 'semester_default' => 1, 'kategori' => 'Teori', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Wawasan ekosistem teknologi, komputasi awan, dan etika digital.'],
            ['kode_mk' => 'CS107', 'nama_mk' => 'Bahasa Inggris Akademik', 'sks' => 3, 'semester_default' => 1, 'kategori' => 'Teori', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Keterampilan menulis laporan ilmiah dan presentasi berbahasa Inggris.'],

            // Semester 2
            ['kode_mk' => 'CS201', 'nama_mk' => 'Dasar Pemrograman 2', 'sks' => 3, 'semester_default' => 2, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Pemrograman modular tingkat lanjut, pointer, dan rekursi.'],
            ['kode_mk' => 'CS202', 'nama_mk' => 'Jaringan Komputer', 'sks' => 3, 'semester_default' => 2, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Lapisan OSI dan TCP/IP model, routing, switching, dan subnetting.'],
            ['kode_mk' => 'CS203', 'nama_mk' => 'Matematika Diskrit Lanjut', 'sks' => 3, 'semester_default' => 2, 'kategori' => 'Teori', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Teori graf, kombinatorika, dan aljabar boolean.'],
            ['kode_mk' => 'CS204', 'nama_mk' => 'Aljabar Linier & Geometri', 'sks' => 3, 'semester_default' => 2, 'kategori' => 'Teori', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Operasi matriks, vektor, determinan, dan ruang eigen.'],
            ['kode_mk' => 'CS205', 'nama_mk' => 'Pengantar Basis Data', 'sks' => 3, 'semester_default' => 2, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'ERD, normalisasi, dan query SQL dasar.'],
            ['kode_mk' => 'CS206', 'nama_mk' => 'Pendidikan Pancasila & Kewarganegaraan', 'sks' => 3, 'semester_default' => 2, 'kategori' => 'Teori', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Wawasan kebangsaan dan integritas profesional.'],
            ['kode_mk' => 'CS207', 'nama_mk' => 'Statistika & Probabilitas', 'sks' => 3, 'semester_default' => 2, 'kategori' => 'Teori', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Distribusi probabilitas, sampling, dan uji hipotesis.'],

            // Semester 3
            ['kode_mk' => 'IF210', 'nama_mk' => 'Struktur Data & Algoritma', 'sks' => 4, 'semester_default' => 3, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Struktur data linier dan non-linier (Tree, Graph, Hash Table) serta kompleksitas Big-O.'],
            ['kode_mk' => 'IF305', 'nama_mk' => 'Sistem Operasi', 'sks' => 3, 'semester_default' => 3, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Manajemen proses, threads, konkurensi, memory virtual, dan sistem berkas.'],
            ['kode_mk' => 'TI105', 'nama_mk' => 'Desain Antarmuka Pengguna', 'sks' => 3, 'semester_default' => 3, 'kategori' => 'Praktikum', 'tipe' => 'Pilihan', 'status' => 'Pilihan', 'deskripsi' => 'Prinsip Human-Computer Interaction, wireframing, dan usability testing.'],
            ['kode_mk' => 'CS208', 'nama_mk' => 'Metode Numerik', 'sks' => 3, 'semester_default' => 3, 'kategori' => 'Teori', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Aproksimasi numerik, interpolasi, dan optimasi solusi matematis.'],
            ['kode_mk' => 'CS209', 'nama_mk' => 'Teori Bahasa & Otomata', 'sks' => 3, 'semester_default' => 3, 'kategori' => 'Teori', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'DFA, NFA, context-free grammar, dan Turing Machine.'],
            ['kode_mk' => 'CS210', 'nama_mk' => 'Komunikasi Interpersonal', 'sks' => 2, 'semester_default' => 3, 'kategori' => 'Teori', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Negosiasi, dinamika kelompok, dan presentasi publik.'],
            ['kode_mk' => 'CS211', 'nama_mk' => 'Agama & Etika', 'sks' => 3, 'semester_default' => 3, 'kategori' => 'Teori', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Nilai moral dan spiritualitas dalam pengembangan ilmu pengetahuan.'],

            // Semester 4
            ['kode_mk' => 'IF204', 'nama_mk' => 'Rekayasa Perangkat Lunak', 'sks' => 3, 'semester_default' => 4, 'kategori' => 'Teori & Project', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Siklus hidup SDLC, metodologi Agile Scrum, pemodelan UML, dan testing.'],
            ['kode_mk' => 'CS212', 'nama_mk' => 'Desain & Analisis Algoritma', 'sks' => 4, 'semester_default' => 4, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Algoritma Divide and Conquer, Greedy, Dynamic Programming, dan NP-Completeness.'],
            ['kode_mk' => 'CS213', 'nama_mk' => 'Grafika Komputer', 'sks' => 3, 'semester_default' => 4, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Transformasi 2D/3D, rendering pipa grafis, dan OpenGL.'],
            ['kode_mk' => 'CS214', 'nama_mk' => 'Pemrograman Platform Khusus', 'sks' => 3, 'semester_default' => 4, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Pengembangan aplikasi mobile berbasis Android/iOS.'],
            ['kode_mk' => 'CS215', 'nama_mk' => 'Kewirausahaan Berbasis Teknologi', 'sks' => 2, 'semester_default' => 4, 'kategori' => 'Project', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Inkubasi model bisnis teknologi, Lean Startup, dan pitching.'],
            ['kode_mk' => 'CS216', 'nama_mk' => 'Manajemen Proyek Perangkat Lunak', 'sks' => 3, 'semester_default' => 4, 'kategori' => 'Teori', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Estimasi biaya perangkat lunak, mitigasi risiko, dan resource planning.'],
            ['kode_mk' => 'CS217', 'nama_mk' => 'Keamanan Perangkat Lunak', 'sks' => 4, 'semester_default' => 4, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Secure coding, vulnerability assessment, OWASP Top 10.'],

            // Semester 5
            ['kode_mk' => 'SI302', 'nama_mk' => 'Basis Data Lanjutan', 'sks' => 3, 'semester_default' => 5, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Pemodelan transaksi relational, query indexing, ACID properties, dan NoSQL.'],
            ['kode_mk' => 'DS401', 'nama_mk' => 'Kecerdasan Buatan', 'sks' => 3, 'semester_default' => 5, 'kategori' => 'Teori', 'tipe' => 'Pilihan', 'status' => 'Pilihan', 'deskripsi' => 'Prinsip agen cerdas, heuristic search (A*), constraint satisfaction, dan expert systems.'],
            ['kode_mk' => 'CS307', 'nama_mk' => 'Pembelajaran Mesin (Machine Learning)', 'sks' => 3, 'semester_default' => 5, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Pilihan', 'status' => 'Aktif', 'deskripsi' => 'Regresi, klasifikasi, clustering, evaluasi metrik, dan scikit-learn.'],
            ['kode_mk' => 'CS308', 'nama_mk' => 'Jaringan Komputer Lanjut', 'sks' => 3, 'semester_default' => 5, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'SDN (Software-Defined Networking), virtualisasi jaringan, dan protokol BGP.'],
            ['kode_mk' => 'CS309', 'nama_mk' => 'Interaksi Manusia dan Komputer', 'sks' => 3, 'semester_default' => 5, 'kategori' => 'Teori', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'User experience lifecycle, design sprint, dan heuristic evaluation.'],
            ['kode_mk' => 'CS311', 'nama_mk' => 'Pengolahan Citra Digital', 'sks' => 3, 'semester_default' => 5, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Pilihan', 'status' => 'Pilihan', 'deskripsi' => 'Filtering domain spasial dan frekuensi, segmentasi citra, dan morfologi.'],
            ['kode_mk' => 'CS313', 'nama_mk' => 'Sistem Informasi Perusahaan', 'sks' => 2, 'semester_default' => 5, 'kategori' => 'Teori', 'tipe' => 'Pilihan', 'status' => 'Pilihan', 'deskripsi' => 'Arsitektur ERP, CRM, dan supply chain integration.'],

            // Semester 6 (Di transkrip Nadya)
            ['kode_mk' => 'CS310', 'nama_mk' => 'Pemrograman Web', 'sks' => 3, 'semester_default' => 6, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Arsitektur web modern, REST API, asynchronous client state, dan backend MVC.'],
            ['kode_mk' => 'CS312', 'nama_mk' => 'Rekayasa Perangkat Lunak Lanjut', 'sks' => 4, 'semester_default' => 6, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Pola arsitektur Clean/Hexagonal, Continuous Integration/Continuous Deployment (CI/CD).'],
            ['kode_mk' => 'CS315', 'nama_mk' => 'Basis Data Skala Besar', 'sks' => 3, 'semester_default' => 6, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Data warehousing, sharding, replication, dan query optimization.'],
            ['kode_mk' => 'CS318', 'nama_mk' => 'Sistem Terdistribusi', 'sks' => 3, 'semester_default' => 6, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Konsensus Paxos/Raft, RPC, publish-subscribe, dan distributed storage.'],
            ['kode_mk' => 'CS325', 'nama_mk' => 'Keamanan Informasi & Jaringan', 'sks' => 3, 'semester_default' => 6, 'kategori' => 'Teori & Praktikum', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Kriptografi simetris/asimetris, firewall, intrusion detection system, dan PKI.'],
            ['kode_mk' => 'CS330', 'nama_mk' => 'Etika Profesi & Hukum Siber', 'sks' => 4, 'semester_default' => 6, 'kategori' => 'Teori', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Regulasi ITE, privasi data PDP, perlindungan kekayaan intelektual, dan etika AI.'],

            // Semester 7 (Aktif berjalan)
            ['kode_mk' => 'CS401', 'nama_mk' => 'Skripsi / Tugas Akhir 1', 'sks' => 6, 'semester_default' => 7, 'kategori' => 'Wajib Prodi', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Penyusunan proposal riset tugas akhir, studi literatur, dan bimbingan Bab 1-3.'],
            ['kode_mk' => 'CS412', 'nama_mk' => 'Machine Learning Lanjutan', 'sks' => 3, 'semester_default' => 7, 'kategori' => 'Peminatan AI', 'tipe' => 'Pilihan', 'status' => 'Aktif', 'deskripsi' => 'Arsitektur Transformer, Attention mechanism, transfer learning, dan ensemble models.', 'jadwal_default' => 'Senin 08.00', 'ruangan_default' => 'Ruang Lab AI 301 • Kelas A'],
            ['kode_mk' => 'CS425', 'nama_mk' => 'Etika Profesi & Hukum Siber', 'sks' => 2, 'semester_default' => 7, 'kategori' => 'Wajib Fakultas', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Etika akademik dan profesionalisme sarjana informatika.', 'jadwal_default' => 'Senin 13.00', 'ruangan_default' => 'Gedung B 2.4 • Kelas B'],
            ['kode_mk' => 'CS430', 'nama_mk' => 'Kapita Selekta Kecerdasan Artifisial', 'sks' => 3, 'semester_default' => 7, 'kategori' => 'Peminatan Khusus', 'tipe' => 'Pilihan', 'status' => 'Aktif', 'deskripsi' => 'Topik mutakhir AI: Generative AI, Multimodal Learning, dan AI Governance.', 'jadwal_default' => 'Kamis 10.00', 'ruangan_default' => 'Seminar Hall 1 • Kelas A'],
            ['kode_mk' => 'CS450', 'nama_mk' => 'Praktik Kerja Lapangan / Magang Industri', 'sks' => 6, 'semester_default' => 7, 'kategori' => 'MBKM / Magang', 'tipe' => 'Pilihan', 'status' => 'Aktif', 'deskripsi' => 'Penerapan ilmu komputasi dalam lingkungan kerja industri mitra (PT Tokopedia).', 'jadwal_default' => 'Full-time Intern', 'ruangan_default' => 'Industry Partner'],

            // Semester 8 (Kandidat Rekomendasi Paket)
            ['kode_mk' => 'CS402', 'nama_mk' => 'Sidang Skripsi & Tugas Akhir', 'sks' => 6, 'semester_default' => 8, 'kategori' => 'Wajib Prodi', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Penyelesaian naskah, eksperimen final, dan sidang yudisium sarjana.', 'jadwal_default' => 'Lab Kecerdasan Artifisial'],
            ['kode_mk' => 'CS432', 'nama_mk' => 'Deep Learning Terapan', 'sks' => 3, 'semester_default' => 8, 'kategori' => 'Pilihan Jalur AI', 'tipe' => 'Pilihan', 'status' => 'Pilihan', 'deskripsi' => 'CNN, RNN, Diffusion Models, dan deployment model ke edge computing.', 'jadwal_default' => 'Senin 08.00'],
            ['kode_mk' => 'CS445', 'nama_mk' => 'Natural Language Processing', 'sks' => 3, 'semester_default' => 8, 'kategori' => 'Pilihan Jalur AI', 'tipe' => 'Pilihan', 'status' => 'Pilihan', 'deskripsi' => 'Text processing, word embedding, LLM fine-tuning, dan sentiment analysis.', 'jadwal_default' => 'Rabu 13.30'],
            ['kode_mk' => 'CS490', 'nama_mk' => 'Seminar Riset Fasilkom', 'sks' => 2, 'semester_default' => 8, 'kategori' => 'Wajib Kolokium', 'tipe' => 'Wajib', 'status' => 'Aktif', 'deskripsi' => 'Presentasi kolokium ilmiah hasil riset skripsi di hadapan dewan dosen penguji.', 'jadwal_default' => 'Kamis 10.00'],
            ['kode_mk' => 'MBKM401', 'nama_mk' => 'MBKM Proyek Independen', 'sks' => 4, 'semester_default' => 8, 'kategori' => 'Riset AI Terapan', 'tipe' => 'Pilihan', 'status' => 'Pilihan', 'deskripsi' => 'Proyek riset independen setara hibah kompetitif dengan luaran prototipe teruji.', 'jadwal_default' => 'Asynchronous'],
            ['kode_mk' => 'CS455', 'nama_mk' => 'PKL / Magang Lanjut', 'sks' => 6, 'semester_default' => 8, 'kategori' => 'Eksplorasi Industri', 'tipe' => 'Pilihan', 'status' => 'Pilihan', 'deskripsi' => 'Kelanjutan implementasi modul produksi pada mitra magang industri.'],
            ['kode_mk' => 'CS428', 'nama_mk' => 'Manajemen Proyek TI', 'sks' => 4, 'semester_default' => 8, 'kategori' => 'Pilihan Manajemen', 'tipe' => 'Pilihan', 'status' => 'Pilihan', 'deskripsi' => 'Kelas Daring Manajemen Portofolio IT dan mitigasi SLA produksi.', 'jadwal_default' => 'Selasa Malam'],
            ['kode_mk' => 'CS435', 'nama_mk' => 'Cloud & DevOps Engineering', 'sks' => 4, 'semester_default' => 8, 'kategori' => 'Infrastruktur Modern', 'tipe' => 'Pilihan', 'status' => 'Pilihan', 'deskripsi' => 'Kubernetes orchestration, Terraform IaC, dan monitoring Prometheus.', 'jadwal_default' => 'Jumat 14.00'],
            ['kode_mk' => 'CS480', 'nama_mk' => 'Kapita Selekta AI Lanjutan', 'sks' => 4, 'semester_default' => 8, 'kategori' => 'Peminatan Pascasarjana', 'tipe' => 'Pilihan', 'status' => 'Pilihan', 'deskripsi' => 'Materi persiapan fast-track S2 dengan kajian paper top-tier IEEE/ACM.', 'jadwal_default' => 'Rabu 08.00'],
            ['kode_mk' => 'CS485', 'nama_mk' => 'Metodologi Riset Lanjut', 'sks' => 3, 'semester_default' => 8, 'kategori' => 'Peminatan Riset', 'tipe' => 'Pilihan', 'status' => 'Pilihan', 'deskripsi' => 'Riset kuantitatif, eksperimental design, dan pengujian signifikansi statistik.', 'jadwal_default' => 'Kamis 13.00'],
            ['kode_mk' => 'CS492', 'nama_mk' => 'Penulisan Ilmiah & Publikasi', 'sks' => 3, 'semester_default' => 8, 'kategori' => 'Peminatan Riset', 'tipe' => 'Pilihan', 'status' => 'Pilihan', 'deskripsi' => 'Teknik penulisan manuskrip jurnal Scopus/Sinta dan peer-review response.', 'jadwal_default' => 'Jumat 09.00'],
        ];

        $storeCourse = app(StoreCourseService::class);
        $mkModels = [];
        foreach ($mkList as $mk) {
            $mkModels[$mk['kode_mk']] = $storeCourse->execute([
                'major_id' => $major->id,
                'code' => $mk['kode_mk'],
                'name' => $mk['nama_mk'],
                'credits' => $mk['sks'],
                'recommended_semester' => $mk['semester_default'],
                'category' => $mk['kategori'] ?? 'Teori & Praktikum',
                'type' => $mk['tipe'] ?? 'Wajib',
                'status' => $mk['status'] ?? 'Aktif',
                'description' => $mk['deskripsi'] ?? null,
                'default_schedule' => $mk['jadwal_default'] ?? null,
                'default_room' => $mk['ruangan_default'] ?? null,
            ])['data'];
        }

        // 6. Prasyarat Rules
        $addPrereq = app(AddCoursePrerequisiteService::class);
        $prereqPairs = [
            ['CS432', 'CS307'],
            ['CS445', 'CS307'],
            ['CS307', 'DS401'],
            ['CS307', 'CS212'],
            ['CS402', 'CS401'],
            ['CS318', 'CS202'],
        ];
        foreach ($prereqPairs as [$courseCode, $prereqCode]) {
            if (isset($mkModels[$courseCode], $mkModels[$prereqCode])) {
                $addPrereq->execute([
                    'course_id' => $mkModels[$courseCode]->id,
                    'prerequisite_course_id' => $mkModels[$prereqCode]->id,
                    'min_grade' => 'C',
                ]);
            }
        }

        // 7. Riwayat Nilai Nadya Salsabila (Semester 1 s/d 6) via StoreGradeHistoryService
        $storeGrade = app(StoreGradeHistoryService::class);
        $gradeSeedBySemester = [
            1 => ['year' => '2021/2022 Ganjil', 'items' => [
                ['kode_mk' => 'CS101', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS102', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS103', 'nilai' => 'A-', 'bobot' => 3.70],
                ['kode_mk' => 'CS104', 'nilai' => 'B+', 'bobot' => 3.30],
                ['kode_mk' => 'CS105', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS106', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS107', 'nilai' => 'A', 'bobot' => 4.00],
            ]],
            2 => ['year' => '2021/2022 Genap', 'items' => [
                ['kode_mk' => 'CS201', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS202', 'nilai' => 'A-', 'bobot' => 3.70],
                ['kode_mk' => 'CS203', 'nilai' => 'B+', 'bobot' => 3.30],
                ['kode_mk' => 'CS204', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS205', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS206', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS207', 'nilai' => 'B+', 'bobot' => 3.30],
            ]],
            3 => ['year' => '2022/2023 Ganjil', 'items' => [
                ['kode_mk' => 'IF210', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'IF305', 'nilai' => 'A-', 'bobot' => 3.70],
                ['kode_mk' => 'TI105', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS208', 'nilai' => 'B', 'bobot' => 3.00],
                ['kode_mk' => 'CS209', 'nilai' => 'B+', 'bobot' => 3.30],
                ['kode_mk' => 'CS210', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS211', 'nilai' => 'A', 'bobot' => 4.00],
            ]],
            4 => ['year' => '2022/2023 Genap', 'items' => [
                ['kode_mk' => 'IF204', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS212', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS213', 'nilai' => 'A-', 'bobot' => 3.70],
                ['kode_mk' => 'CS214', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS215', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS216', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS217', 'nilai' => 'A-', 'bobot' => 3.70],
            ]],
            5 => ['year' => '2023/2024 Ganjil', 'items' => [
                ['kode_mk' => 'SI302', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'DS401', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS307', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS308', 'nilai' => 'A-', 'bobot' => 3.70],
                ['kode_mk' => 'CS309', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS311', 'nilai' => 'B+', 'bobot' => 3.30],
            ]],
            6 => ['year' => '2023/2024 Genap', 'items' => [
                ['kode_mk' => 'CS310', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS312', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS315', 'nilai' => 'A-', 'bobot' => 3.70],
                ['kode_mk' => 'CS318', 'nilai' => 'B+', 'bobot' => 3.30],
                ['kode_mk' => 'CS325', 'nilai' => 'A', 'bobot' => 4.00],
                ['kode_mk' => 'CS330', 'nilai' => 'A', 'bobot' => 4.00],
            ]],
        ];

        foreach ($gradeSeedBySemester as $sem => $semData) {
            foreach ($semData['items'] as $item) {
                $storeGrade->execute([
                    'user_id' => $nadya->id,
                    'course_id' => $mkModels[$item['kode_mk']]->id,
                    'taken_semester' => $sem,
                    'academic_year' => $semData['year'],
                    'grade_letter' => $item['nilai'],
                    'grade_point' => $item['bobot'],
                    'status' => 'Lulus',
                ]);
            }
        }

        // 8. Tarif SKS (mst_tuition_rates)
        $storeTuition = app(StoreTuitionRateService::class);
        $tuitionSeedData = [
            ['code' => 'TRF-2024-01', 'scheme_name' => 'Skema Reguler S1 PJJ Informatika', 'description' => 'Termasuk laboratorium virtual terpadu dan lisensi komputasi cloud', 'cohort' => '2024', 'semester' => 1, 'academic_year' => '2024/2025', 'credit_fee' => 275000.00],
            ['code' => 'TRF-2024-02', 'scheme_name' => 'Skema Reguler Semester Genap 2024', 'description' => 'Berlaku untuk mahasiswa S1 PJJ Informatika angkatan 2024', 'cohort' => '2024', 'semester' => 2, 'academic_year' => '2024/2025', 'credit_fee' => 250000.00],
            ['code' => 'TRF-2023-01', 'scheme_name' => 'Tarif Percepatan & Semester Antara (Remedial)', 'description' => 'Batas maksimal pengambilan 9 SKS per periode pendek', 'cohort' => '2023', 'semester' => 3, 'academic_year' => '2023/2024', 'credit_fee' => 300000.00],
            ['code' => 'TRF-2023-02', 'scheme_name' => 'Skema Standar Sarjana Angkatan 2023', 'description' => 'Biaya operasional perkuliahan daring & blended learning', 'cohort' => '2023', 'semester' => 4, 'academic_year' => '2023/2024', 'credit_fee' => 260000.00],
            ['code' => 'TRF-2022-01', 'scheme_name' => 'Skema Afirmasi & Kemitraan Khusus', 'description' => 'Subsidi silang universitas untuk wilayah 3T dan kemitraan', 'cohort' => '2022', 'semester' => 5, 'academic_year' => '2022/2023', 'credit_fee' => 220000.00],
            ['code' => 'TRF-2021-02', 'scheme_name' => 'Tarif Tingkat Akhir & Ujian Komprehensif', 'description' => 'Khusus penyelesaian skripsi, seminar hasil, dan yudisium', 'cohort' => '2021', 'semester' => 6, 'academic_year' => '2023/2024', 'credit_fee' => 200000.00],
            ['code' => 'TRF-2021-01', 'scheme_name' => 'Tarif SKS Fleksibel Semester Akhir 2021', 'description' => 'BOP-B/UKT Fleksibel Terbuka untuk S1 PJJ Informatika', 'cohort' => '2021', 'semester' => 8, 'academic_year' => '2024/2025', 'credit_fee' => 375000.00],
        ];
        foreach ($tuitionSeedData as $rate) {
            $storeTuition->execute(array_merge($rate, ['major_id' => $major->id]));
        }

        // 9. Catatan Dosen PA untuk Nadya via StoreAdvisingNoteService
        $storeNote = app(StoreAdvisingNoteService::class);
        $advisingSeedNotes = [
            [
                'note_date' => '2024-08-12',
                'topic' => 'Rencana Studi',
                'note' => 'Evaluasi KRS semester 7: Pengambilan 20 SKS disetujui, disarankan fokus penulisan naskah tugas akhir agar target lulus Juli 2025 tercapai tanpa kendala.',
                'approval_status' => 'Disetujui',
            ],
            [
                'note_date' => '2024-09-20',
                'topic' => 'Skripsi / Tugas Akhir',
                'note' => 'Bab 1 dan 2 proposal skripsi sudah baik. Pertajam rumusan masalah pada benchmark transformer model. Lanjutkan ke bimbingan metodologi minggu depan.',
                'approval_status' => 'Fase: Proposal Disetujui',
            ],
            [
                'note_date' => '2024-10-12',
                'topic' => 'Skripsi / Tugas Akhir',
                'note' => 'Pencapaian akademis Nadya sejauh ini sangat konsisten di zona Cumlaude. Untuk semester 7 ini, fokus utama adalah mematangkan pipeline eksperimen pada transformer model untuk skripsimu. Jika draft bab 4 dapat diselesaikan di Desember, kamu siap mendaftar sidang perdana di bulan Mei/Juni 2025.',
                'approval_status' => 'Disetujui untuk Akselerasi Skripsi',
            ],
        ];
        foreach ($advisingSeedNotes as $noteData) {
            $storeNote->execute(array_merge($noteData, [
                'advisor_id' => $dosenWisnu->id,
                'student_id' => $nadya->id,
            ]));
        }

        // 10. Audit Logs (Sesuai Screenshot Admin & Super Admin)
        $logs = [
            [
                'actor_name' => 'Dr. Sarah Jenkins',
                'actor_role' => 'Super Administrator',
                'category' => 'system',
                'action' => 'Modified KRS Quota for CS301',
                'details' => 'Kapasitas ditambah dari 120 ke 160 kursi pada Fakultas Ilmu Komputer',
                'status' => 'Success',
                'created_at' => '2024-09-23 10:42:00',
            ],
            [
                'actor_name' => 'Budi Santoso',
                'actor_role' => 'Database Engineer',
                'category' => 'database',
                'action' => 'Force Sync Faculty Server DB',
                'details' => 'Latensi tinggi terdeteksi saat replikasi data pada PostgreSQL Primary Cluster',
                'status' => 'Warning',
                'created_at' => '2024-09-23 10:39:00',
            ],
            [
                'actor_name' => 'Rina Marlina',
                'actor_role' => 'Staf BAA Pusat',
                'category' => 'academic',
                'action' => 'Bulk Approved Student Overload Requests',
                'details' => 'Validasi 48 pengajuan SKS berlebih (>24 SKS) Fakultas Ekonomi & Bisnis',
                'status' => 'Success',
                'created_at' => '2024-09-23 10:35:00',
            ],
            [
                'actor_name' => 'Security Bot Shield',
                'actor_role' => 'Automated Daemon',
                'category' => 'security',
                'action' => 'Rate Limit Triggered',
                'details' => 'Blokir 42 request/detik dari sumber otomatis bot pada Auth Gateway / KRS Endpoint',
                'status' => 'Failed',
                'created_at' => '2024-09-23 10:31:00',
            ],
            [
                'actor_name' => 'Security Vault Daemon',
                'actor_role' => 'System Security Service',
                'category' => 'security',
                'action' => 'API Key Revocation',
                'details' => 'Rotasi berkala token otentikasi konektor mobile dosen pada OAuth Server Core',
                'status' => 'Success',
                'created_at' => '2024-09-23 10:14:00',
            ],
            [
                'actor_name' => 'Hendra Wijaya',
                'actor_role' => 'Admin Akademik',
                'category' => 'system',
                'action' => 'User Role Escalation',
                'details' => 'Pemberian hak akses Admin Akademik kepada staf BAA Hendra Wijaya',
                'status' => 'Warning',
                'created_at' => '2024-09-23 09:58:00',
            ],
            [
                'actor_name' => 'Prof. Ahmad Pratama',
                'actor_role' => 'Dosen PA',
                'category' => 'database',
                'action' => 'Database Backup Snapshot Created',
                'details' => 'Pembuatan snapshot harian terenkripsi selesai (Ukuran: 4.8 GB)',
                'status' => 'Success',
                'created_at' => '2024-09-23 09:22:00',
            ],
            [
                'actor_name' => 'Nadya Salsabila',
                'actor_role' => 'Mahasiswa',
                'category' => 'academic',
                'action' => 'Course Schedule Publishing',
                'details' => 'Publikasi jadwal kuliah Semester Ganjil 2024/2025 untuk seluruh program studi',
                'status' => 'Success',
                'created_at' => '2024-09-23 08:45:00',
            ],
        ];

        $storeLog = app(StoreAuditLogService::class);
        foreach ($logs as $log) {
            $log['created_at'] = strtotime($log['created_at']);
            $storeLog->execute($log);
        }
    }
}
