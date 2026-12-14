@extends('layouts.admin')

@section('content')
<div>
    <!-- PAGE HEADER -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 style="font-size: 1.75rem; font-weight: 800; color: var(--slate-900); letter-spacing: -0.025em;">
                Manajemen Pengguna
            </h1>
            <p style="font-size: 0.92rem; color: var(--slate-600); margin-top: 4px;">
                Kelola akun, peran, dan data civitas akademika dalam sistem.
            </p>
        </div>
    </div>

    <!-- FILTER & SEARCH BAR -->
    <div class="card" style="padding: 16px 20px; margin-bottom: 20px;">
        <form method="GET" action="{{ route('superadmin.user-management') }}" id="superadminUserFilterForm" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <div style="position: relative; flex: 1; min-width: 240px;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--slate-400);"></i>
                <input type="text" name="search" class="form-control" style="padding-left: 40px;" placeholder="Cari nama, NIM/NIP, atau email pengguna..." value="{{ $search }}">
            </div>

            <select name="role" id="superadminRoleFilter" class="form-control" style="width: auto;">
                <option value="">Semua Peran</option>
                @foreach($roles as $r)
                    <option value="{{ $r->code }}" {{ $roleFilter === $r->code ? 'selected' : '' }}>{{ $r->name }}</option>
                @endforeach
            </select>

            <select name="fakultas" class="form-control" style="width: auto;" onchange="this.form.submit()">
                <option value="">Semua Fakultas</option>
                @foreach($faculties as $fac)
                    <option value="{{ $fac->name }}" {{ $fakultasFilter === $fac->name ? 'selected' : '' }}>{{ $fac->name }}</option>
                @endforeach
            </select>

            <select name="angkatan" id="superadminAngkatanFilter" class="form-control" style="width: auto; {{ $roleFilter === 'mahasiswa' ? '' : 'display: none;' }}" onchange="this.form.submit()">
                <option value="">Semua Angkatan</option>
                @foreach([2025, 2024, 2023, 2022, 2021] as $yr)
                    <option value="{{ $yr }}" {{ (string) $angkatanFilter === (string) $yr ? 'selected' : '' }}>Angkatan {{ $yr }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-outline">
                <i class="fa-solid fa-filter"></i> Filter
            </button>
        </form>
    </div>

    <!-- USERS TABLE -->
    <div class="card" style="padding: 0; overflow: visible;">
        <table class="custom-table">
            <thead>
                <tr>
                    <th style="width: 280px;">NAMA</th>
                    <th>EMAIL</th>
                    <th>PERAN</th>
                    <th>FAKULTAS</th>
                    <th style="text-align: center; width: 120px;">ANGKATAN</th>
                    <th style="text-align: right; width: 110px;">AKSI</th>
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
                                <span class="badge badge-maroon">Super Admin</span>
                            @elseif($u->role === 'admin')
                                <span class="badge badge-amber">Admin Akademik</span>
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
                                    @if($u->role === 'mahasiswa')
                                        <a href="{{ route('admin.user-management', ['search' => $u->email]) }}" class="action-dropdown-item">
                                            <i class="fa-regular fa-eye"></i>
                                            <span>Lihat di Direktori</span>
                                        </a>
                                    @endif
                                    @if($u->id !== Auth::id())
                                        <form action="{{ route('admin.user-management.destroy', $u->id) }}" method="POST" data-confirm="Apakah Anda yakin ingin menghapus akun {{ $u->name }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-dropdown-item danger">
                                                <i class="fa-regular fa-trash-can"></i>
                                                <span>Hapus Pengguna</span>
                                            </button>
                                        </form>
                                    @else
                                        <span class="action-dropdown-item" style="opacity: 0.55; cursor: default;">
                                            <i class="fa-solid fa-user-check"></i>
                                            <span>Akun Aktif Anda</span>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 36px; color: var(--slate-500);">
                            Tidak ada pengguna yang cocok dengan kriteria filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="padding: 16px 24px; border-top: 1px solid var(--slate-100); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; font-size: 13px; color: var(--slate-500);">
            <div>
                Menampilkan {{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pengguna
            </div>
            <div>
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const roleSelect = document.getElementById('superadminRoleFilter');
        const angkatanSelect = document.getElementById('superadminAngkatanFilter');
        const form = document.getElementById('superadminUserFilterForm');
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
@endpush
@endsection
