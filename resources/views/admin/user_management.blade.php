@extends('layouts.admin')

@section('content')
<div>
    <!-- PAGE HEADER -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <span style="font-size: 11px; font-weight: 800; color: var(--maroon-800); text-transform: uppercase; letter-spacing: 0.05em;">
                Kepegawaian dan mahasiswa
            </span>
            <h1 style="font-size: 28px; font-weight: 800; color: var(--slate-900); letter-spacing: -0.02em; margin-top: 4px;">
                Kelola pengguna
            </h1>
            <p style="font-size: 14px; color: var(--slate-500);">
                Lihat, tambah, atau hapus akun pengguna.
            </p>
        </div>

        <div style="display: flex; gap: 12px; align-items: center;">
            <span class="badge" style="background: var(--slate-100); color: var(--slate-700); font-size: 12px; padding: 8px 14px;">
                <i class="fa-solid fa-users"></i> Akun terdaftar: <strong>{{ number_format($totalUsers, 0, ',', '.') }}</strong>
            </span>
            <button type="button" class="btn btn-outline" onclick="window.print()">
                <i class="fa-solid fa-download"></i> Cetak daftar
            </button>
            <button type="button" class="btn btn-primary" onclick="openModal('modalAddUser')">
                <i class="fa-solid fa-plus"></i> Tambah pengguna
            </button>
        </div>
    </div>

    <!-- FILTER & SEARCH BAR -->
    <div class="card" style="padding: 16px 20px; margin-bottom: 20px;">
        <form method="GET" action="{{ route('admin.user-management') }}" id="adminUserFilterForm" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <div style="position: relative; flex: 1; min-width: 240px;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--slate-400);"></i>
                <input type="text" name="search" class="form-control" style="padding-left: 40px;" placeholder="Cari nama, NIM, NIP, atau email" value="{{ $search }}">
            </div>

            <select name="role" id="adminRoleFilter" class="form-control" style="width: auto;">
                <option value="">Semua peran</option>
                @foreach($roles as $r)
                    <option value="{{ $r->code }}" {{ $roleFilter === $r->code ? 'selected' : '' }}>{{ trans('ui.role', [], 'id')[$r->code] ?? $r->name }}</option>
                @endforeach
            </select>

            <select name="fakultas" class="form-control" style="width: auto;" onchange="this.form.submit()">
                <option value="">Semua fakultas</option>
                @foreach($faculties as $fac)
                    <option value="{{ $fac->name }}" {{ $fakultasFilter === $fac->name ? 'selected' : '' }}>{{ $fac->name }}</option>
                @endforeach
            </select>

            <select name="angkatan" id="adminAngkatanFilter" class="form-control" style="width: auto; {{ $roleFilter === 'mahasiswa' ? '' : 'display: none;' }}" onchange="this.form.submit()">
                <option value="">Semua angkatan</option>
                @foreach([2025, 2024, 2023, 2022, 2021] as $yr)
                    <option value="{{ $yr }}" {{ (string) $angkatanFilter === (string) $yr ? 'selected' : '' }}>Angkatan {{ $yr }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-outline">
                <i class="fa-solid fa-sliders"></i> Terapkan filter
            </button>
        </form>
    </div>

    <!-- USERS TABLE CARD -->
    <div class="card" style="padding: 0; overflow: visible;">
        <table class="custom-table">
            <thead>
                <tr>
                    <th style="width: 280px;">Nama</th>
                    <th>Email</th>
                    <th>Peran</th>
                    <th>Fakultas</th>
                    <th style="text-align: center; width: 120px;">Angkatan</th>
                    <th style="text-align: right; width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div style="width: 38px; height: 38px; border-radius: 50%; background: var(--maroon-100); color: var(--maroon-800); font-weight: 800; display: flex; align-items: center; justify-content: center; font-size: 13px; flex-shrink: 0;">
                                    {{ strtoupper(substr($u->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: var(--slate-900); font-size: 13.5px;">{{ $u->name }}</div>
                                    <div style="font-size: 11px; color: var(--slate-500);">
                                        {{ $u->identifier ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size: 13px; color: var(--slate-600);">
                            {{ $u->email }}
                        </td>
                        <td>
                            @if($u->role === 'superadmin')
                                <span class="badge badge-maroon">Super admin</span>
                            @elseif($u->role === 'admin')
                                <span class="badge badge-amber">Admin akademik</span>
                            @elseif($u->role === 'dosen')
                                <span class="badge badge-red">Dosen PA</span>
                            @else
                                <span class="badge badge-green">Mahasiswa</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-blue">
                                {{ $u->faculty ?? '-' }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <span style="font-weight: 700; color: var(--slate-700); font-size: 13px;">
                                {{ $u->role === 'mahasiswa' ? ($u->cohort ?? '-') : '-' }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div class="action-dropdown">
                                <button type="button" class="action-dropdown-trigger" onclick="toggleActionDropdown(this)">
                                    <span>Aksi</span>
                                    <i class="fa-solid fa-chevron-down" style="font-size: 0.7rem;"></i>
                                </button>
                                <div class="action-dropdown-menu">
                                    @if($u->id !== Auth::id())
                                        <form action="{{ route('admin.user-management.destroy', $u->id) }}" method="POST" data-confirm-title="Hapus akun?" data-confirm="{{ $u->name }} tidak akan bisa masuk dengan akun ini setelah dihapus." data-confirm-ok="Hapus akun">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-dropdown-item danger">
                                                <i class="fa-regular fa-trash-can"></i>
                                                <span>Hapus akun</span>
                                            </button>
                                        </form>
                                    @else
                                        <span class="action-dropdown-item" style="opacity: 0.55; cursor: default;">
                                            <i class="fa-solid fa-user-check"></i>
                                            <span>Akun Anda</span>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: var(--slate-400);">
                            Tidak ada pengguna yang cocok. Coba kata kunci atau filter lain.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- FOOTER PAGINATION -->
        <div style="padding: 16px 24px; border-top: 1px solid var(--slate-100); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; font-size: 13px; color: var(--slate-500);">
            <div>
                Menampilkan {{ $users->firstItem() ?? 0 }} sampai {{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pengguna
            </div>
            <div>
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH PENGGUNA -->
<div class="modal-backdrop" id="modalAddUser">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 style="font-size: 16px; font-weight: 800; color: var(--slate-900);">Tambah pengguna</h3>
            <button type="button" style="background: none; border: none; font-size: 18px; cursor: pointer; color: var(--slate-400);" onclick="closeModal('modalAddUser')" aria-label="Tutup">&times;</button>
        </div>
        <form action="{{ route('admin.user-management.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama lengkap</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Alya Wahyudi" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label class="form-label">Peran pengguna</label>
                        <select name="role" id="adminAddUserRole" class="form-control" required onchange="toggleStudentFields('adminAddUserRole', 'adminAddAdvisorGroup', 'adminAddCohortGroup')">
                            <option value="mahasiswa">Mahasiswa</option>
                            <option value="dosen">Dosen PA</option>
                            <option value="admin">Admin akademik</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">NIM, NIP, atau NIDN</label>
                        <input type="text" name="identifier" class="form-control" placeholder="2406123456" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Email institusi</label>
                    <input type="email" name="email" class="form-control" placeholder="nama@univ.ac.id" required>
                </div>

                <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label class="form-label">Fakultas</label>
                        <select name="faculty" class="form-control" required>
                            @foreach($faculties as $fac)
                                <option value="{{ $fac->name }}">{{ $fac->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" id="adminAddCohortGroup">
                        <label class="form-label">Angkatan</label>
                        <input type="number" name="cohort" class="form-control" value="2024">
                    </div>
                </div>

                <div class="form-group" id="adminAddAdvisorGroup">
                    <label class="form-label">Dosen pembimbing akademik (PA)</label>
                    <select name="advisor_id" class="form-control">
                        @foreach($advisors as $advisor)
                            <option value="{{ $advisor->id }}">{{ $advisor->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Kata sandi awal</label>
                    <input type="password" name="password" class="form-control" value="password123" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalAddUser')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan akun</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).classList.add('show');
    }
    function closeModal(id) {
        document.getElementById(id).classList.remove('show');
    }
    function toggleStudentFields(roleId, advisorGroupId, cohortGroupId) {
        const roleEl = document.getElementById(roleId);
        const advisorGroup = document.getElementById(advisorGroupId);
        const cohortGroup = document.getElementById(cohortGroupId);
        const isStudent = !roleEl || roleEl.value === 'mahasiswa';
        if (advisorGroup) { advisorGroup.style.display = isStudent ? '' : 'none'; }
        if (cohortGroup) { cohortGroup.style.display = isStudent ? '' : 'none'; }
    }
    (function () {
        const roleSelect = document.getElementById('adminRoleFilter');
        const angkatanSelect = document.getElementById('adminAngkatanFilter');
        const form = document.getElementById('adminUserFilterForm');
        if (!roleSelect || !angkatanSelect || !form) { return; }

        roleSelect.addEventListener('change', function () {
            if (roleSelect.value !== 'mahasiswa') {
                angkatanSelect.value = '';
                angkatanSelect.style.display = 'none';
            } else {
                angkatanSelect.style.display = '';
            }
            form.submit();
        });
    })();
</script>
@endsection
