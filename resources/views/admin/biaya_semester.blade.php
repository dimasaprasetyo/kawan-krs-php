@extends('layouts.admin')

@section('content')
<div>
    <!-- PAGE HEADER -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <span style="font-size: 11px; font-weight: 800; color: var(--maroon-800); text-transform: uppercase; letter-spacing: 0.05em;">
                KEUANGAN & ADMINISTRASI / Tarif Perkuliahan
            </span>
            <h1 style="font-size: 28px; font-weight: 800; color: var(--slate-900); letter-spacing: -0.02em; margin-top: 4px;">
                Biaya Semester
            </h1>
            <p style="font-size: 14px; color: var(--slate-500);">
                Kelola konfigurasi skema biaya perkuliahan, tarif per SKS per angkatan, dan penyesuaian tahun ajaran.
            </p>
        </div>

        <button type="button" class="btn btn-primary" onclick="openModal('modalAddTarif')">
            <i class="fa-solid fa-plus"></i> Tambah Biaya Semester
        </button>
    </div>

    <!-- FILTER & SEARCH BAR -->
    <div class="card" style="padding: 16px 20px; margin-bottom: 20px;">
        <form method="GET" action="{{ route('admin.biaya-semester') }}" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <div style="position: relative; flex: 1; min-width: 250px;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 12px; color: var(--slate-400);"></i>
                <input type="text" name="search" class="form-control" style="padding-left: 40px;" placeholder="Cari semester, kode tarif, atau tahun ajaran..." value="{{ $search }}">
            </div>

            <select name="angkatan" class="form-control" style="width: auto;" onchange="this.form.submit()">
                <option value="">Semua Angkatan</option>
                <option value="2024" {{ $angkatanFilter == 2024 ? 'selected' : '' }}>2024</option>
                <option value="2023" {{ $angkatanFilter == 2023 ? 'selected' : '' }}>2023</option>
                <option value="2022" {{ $angkatanFilter == 2022 ? 'selected' : '' }}>2022</option>
                <option value="2021" {{ $angkatanFilter == 2021 ? 'selected' : '' }}>2021</option>
            </select>

            <select name="tahun_ajaran" class="form-control" style="width: auto;" onchange="this.form.submit()">
                <option value="">Semua Tahun Ajaran</option>
                <option value="2024/2025" {{ $tahunFilter === '2024/2025' ? 'selected' : '' }}>2024/2025</option>
                <option value="2023/2024" {{ $tahunFilter === '2023/2024' ? 'selected' : '' }}>2023/2024</option>
                <option value="2022/2023" {{ $tahunFilter === '2022/2023' ? 'selected' : '' }}>2022/2023</option>
            </select>

            <a href="{{ route('admin.biaya-semester') }}" class="btn btn-outline" title="Refresh">
                <i class="fa-solid fa-arrows-rotate"></i>
            </a>

            <button type="button" class="btn btn-outline" onclick="window.print()">
                <i class="fa-solid fa-download"></i> Ekspor
            </button>
        </form>
    </div>

    <!-- TABLE CARD -->
    <div class="card" style="padding: 0; overflow: visible;">
        <table class="custom-table">
            <thead>
                <tr>
                    <th style="width: 155px;">SEMESTER</th>
                    <th style="width: 140px;">KODE TARIF</th>
                    <th>DESKRIPSI SKEMA</th>
                    <th style="text-align: center; width: 100px;">ANGKATAN</th>
                    <th style="text-align: center; width: 130px;">TAHUN AJARAN</th>
                    <th style="text-align: right; width: 170px;">TARIF PER SKS</th>
                    <th style="text-align: right; width: 90px;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tarifList as $t)
                    <tr>
                        <td>
                            <span class="badge {{ $t->semester % 2 == 1 ? 'badge-red' : 'badge-blue' }}" style="padding: 6px 12px; font-size: 11px;">
                                ● Semester {{ $t->semester }}
                            </span>
                        </td>
                        <td>
                            <strong style="color: #991B1B; font-weight: 800; font-size: 13px;">{{ $t->kode_tarif }}</strong>
                        </td>
                        <td>
                            <div style="font-weight: 700; color: var(--slate-900); font-size: 13.5px;">{{ $t->nama_skema }}</div>
                            <div style="font-size: 11.5px; color: var(--slate-500); margin-top: 2px;">
                                {{ $t->deskripsi }}
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge badge-blue">
                                {{ $t->angkatan }}
                            </span>
                        </td>
                        <td style="text-align: center; font-size: 12px; font-weight: 600; color: var(--slate-600);">
                            {{ $t->tahun_ajaran }}
                        </td>
                        <td style="text-align: right;">
                            <div style="font-size: 16px; font-weight: 800; color: var(--slate-900);">
                                Rp {{ number_format($t->tarif_per_sks, 0, ',', '.') }}
                            </div>
                            <span style="font-size: 11px; color: var(--slate-400);">/ SKS</span>
                        </td>
                        <td style="text-align: right;">
                            <div class="action-dropdown">
                                <button type="button" class="action-dropdown-trigger" onclick="toggleActionDropdown(this)">
                                    <span>Aksi</span>
                                    <i class="fa-solid fa-chevron-down" style="font-size: 0.7rem;"></i>
                                </button>
                                <div class="action-dropdown-menu">
                                    <button type="button" class="action-dropdown-item" data-rate="{{ json_encode($t) }}" onclick="openEditTarif(this)">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                        <span>Edit Tarif</span>
                                    </button>
                                    <form action="{{ route('admin.biaya-semester.destroy', $t->id) }}" method="POST" data-confirm="Apakah Anda yakin ingin menghapus skema tarif {{ $t->kode_tarif }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-dropdown-item danger">
                                            <i class="fa-regular fa-trash-can"></i>
                                            <span>Hapus Tarif</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: var(--slate-400);">
                            Tidak ada data tarif yang sesuai dengan filter pencarian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- FOOTER PAGINATION -->
        <div style="padding: 16px 24px; border-top: 1px solid var(--slate-100); display: flex; justify-content: space-between; align-items: center; font-size: 13px; color: var(--slate-500);">
            <div>
                Menampilkan {{ $tarifList->firstItem() ?? 1 }}-{{ $tarifList->lastItem() ?? count($tarifList) }} dari {{ $tarifList->total() }} konfigurasi tarif
            </div>
            <div>
                {{ $tarifList->links() }}
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH BIAYA SEMESTER -->
<div class="modal-backdrop" id="modalAddTarif">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 style="font-size: 16px; font-weight: 800; color: var(--slate-900);">Tambah Biaya Semester Baru</h3>
            <button type="button" style="background: none; border: none; font-size: 18px; cursor: pointer; color: var(--slate-400);" onclick="closeModal('modalAddTarif')">&times;</button>
        </div>
        <form action="{{ route('admin.biaya-semester.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label class="form-label">Kode Tarif</label>
                        <input type="text" name="code" class="form-control" placeholder="Contoh: TRF-2024-03" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Angkatan Mahasiswa</label>
                        <input type="text" name="cohort" class="form-control" value="2024" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Skema Biaya</label>
                    <input type="text" name="scheme_name" class="form-control" placeholder="Contoh: Skema Reguler PJJ Informatika" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label class="form-label">Semester</label>
                        <select name="semester" class="form-control" required>
                            @for($i = 1; $i <= 8; $i++)
                                <option value="{{ $i }}">Semester {{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tahun Ajaran</label>
                        <input type="text" name="academic_year" class="form-control" value="2024/2025" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Tarif per SKS (Nominal Rupiah)</label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 14px; top: 11px; font-weight: 700; color: var(--slate-500);">Rp</span>
                        <input type="number" name="credit_fee" class="form-control" style="padding-left: 42px;" placeholder="275000" step="5000" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi Skema</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Catatan atau ketentuan fasilitas biaya skema..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalAddTarif')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Tarif</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT BIAYA SEMESTER -->
<div class="modal-backdrop" id="modalEditTarif">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 style="font-size: 16px; font-weight: 800; color: var(--slate-900);">Edit Biaya Semester</h3>
            <button type="button" style="background: none; border: none; font-size: 18px; cursor: pointer; color: var(--slate-400);" onclick="closeModal('modalEditTarif')">&times;</button>
        </div>
        <form id="formEditTarif" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label class="form-label">Kode Tarif</label>
                        <input type="text" id="edit_trf_code" name="code" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Angkatan Mahasiswa</label>
                        <input type="text" id="edit_trf_cohort" name="cohort" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Skema Biaya</label>
                    <input type="text" id="edit_trf_scheme" name="scheme_name" class="form-control" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label class="form-label">Semester</label>
                        <select id="edit_trf_semester" name="semester" class="form-control" required>
                            @for($i = 1; $i <= 8; $i++)
                                <option value="{{ $i }}">Semester {{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tahun Ajaran</label>
                        <input type="text" id="edit_trf_year" name="academic_year" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Tarif per SKS (Nominal Rupiah)</label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 14px; top: 11px; font-weight: 700; color: var(--slate-500);">Rp</span>
                        <input type="number" id="edit_trf_fee" name="credit_fee" class="form-control" style="padding-left: 42px;" step="5000" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi Skema</label>
                    <textarea id="edit_trf_desc" name="description" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalEditTarif')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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
    function openEditTarif(btn) {
        const t = JSON.parse(btn.dataset.rate || '{}');
        document.getElementById('formEditTarif').action = "{{ url('/admin/biaya-semester') }}/" + t.id;
        document.getElementById('edit_trf_code').value = t.code || '';
        document.getElementById('edit_trf_cohort').value = t.cohort || '';
        document.getElementById('edit_trf_scheme').value = t.scheme_name || '';
        document.getElementById('edit_trf_semester').value = t.semester || 1;
        document.getElementById('edit_trf_year').value = t.academic_year || '';
        document.getElementById('edit_trf_fee').value = t.credit_fee || 0;
        document.getElementById('edit_trf_desc').value = t.description || '';
        openModal('modalEditTarif');
    }
</script>
@endsection
