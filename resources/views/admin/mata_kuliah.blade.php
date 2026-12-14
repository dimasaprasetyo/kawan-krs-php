@extends('layouts.admin')

@section('content')
<div>
    <!-- PAGE HEADER -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <span style="font-size: 11px; font-weight: 800; color: var(--maroon-800); text-transform: uppercase; letter-spacing: 0.05em;">
                Kurikulum dan perkuliahan
            </span>
            <h1 style="font-size: 28px; font-weight: 800; color: var(--slate-900); letter-spacing: -0.02em; margin-top: 4px;">
                Mata kuliah
            </h1>
            <p style="font-size: 14px; color: var(--slate-500);">
                Kelola data mata kuliah, jumlah SKS, silabus, dan status ketersediaan.
            </p>
        </div>

        <button type="button" class="btn btn-primary" onclick="openModal('modalAddMk')">
            <i class="fa-solid fa-plus"></i> Tambah mata kuliah
        </button>
    </div>

    <!-- FILTER & SEARCH BAR -->
    <div class="card" style="padding: 16px 20px; margin-bottom: 20px;">
        <form method="GET" action="{{ route('admin.mata-kuliah') }}" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <div style="position: relative; flex: 1; min-width: 250px;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 12px; color: var(--slate-400);"></i>
                <input type="text" name="search" class="form-control" style="padding-left: 40px;" placeholder="Cari nama, kode, atau deskripsi mata kuliah" value="{{ $search }}">
            </div>

            <select name="semester" class="form-control" style="width: auto;" onchange="this.form.submit()">
                <option value="">Semua semester</option>
                @for($s = 1; $s <= 8; $s++)
                    <option value="{{ $s }}" {{ $semesterFilter == $s ? 'selected' : '' }}>Semester {{ $s }}</option>
                @endfor
            </select>

            <select name="status" class="form-control" style="width: auto;" onchange="this.form.submit()">
                <option value="">Semua status</option>
                <option value="Aktif" {{ $statusFilter === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Pilihan" {{ $statusFilter === 'Pilihan' ? 'selected' : '' }}>Pilihan</option>
            </select>

            <button type="button" class="btn btn-outline" onclick="window.print()">
                <i class="fa-solid fa-download"></i> Cetak daftar
            </button>
            <a href="{{ route('admin.mata-kuliah') }}" class="btn btn-outline" title="Hapus filter">
                <i class="fa-solid fa-arrows-rotate"></i>
            </a>
        </form>
    </div>

    <!-- TABLE CARD -->
    <div class="card" style="padding: 0; overflow: visible;">
        <table class="custom-table">
            <thead>
                <tr>
                    <th style="width: 100px;">Kode</th>
                    <th style="width: 320px;">Nama mata kuliah</th>
                    <th>Deskripsi</th>
                    <th style="text-align: center; width: 120px;">Semester</th>
                    <th style="text-align: center; width: 120px;">Status</th>
                    <th style="text-align: right; width: 90px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mataKuliahList as $mk)
                    <tr>
                        <td>
                            <strong style="color: #991B1B; font-weight: 800;">{{ $mk->kode_mk }}</strong>
                        </td>
                        <td>
                            <div style="font-weight: 700; color: var(--slate-900); font-size: 14px;">{{ $mk->nama_mk }}</div>
                            <div style="font-size: 12px; color: var(--slate-500); margin-top: 2px;">
                                {{ $mk->sks }} SKS • {{ $mk->kategori }}
                            </div>
                        </td>
                        <td>
                            <p style="font-size: 12.5px; color: var(--slate-600); line-height: 1.5; max-width: 480px;">
                                {{ Str::limit($mk->deskripsi, 90) }}
                            </p>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge badge-blue">
                                Semester {{ $mk->semester_default }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge {{ $mk->status === 'Aktif' ? 'badge-green' : 'badge-amber' }}">
                                ● {{ $mk->status }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div class="action-dropdown">
                                <button type="button" class="action-dropdown-trigger" onclick="toggleActionDropdown(this)">
                                    <span>Aksi</span>
                                    <i class="fa-solid fa-chevron-down" style="font-size: 0.7rem;"></i>
                                </button>
                                <div class="action-dropdown-menu">
                                    <button type="button" class="action-dropdown-item" data-course="{{ json_encode($mk) }}" onclick="openEditMk(this)">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                        <span>Ubah mata kuliah</span>
                                    </button>
                                    <form action="{{ route('admin.mata-kuliah.destroy', $mk->id) }}" method="POST" data-confirm-title="Hapus mata kuliah?" data-confirm="Mata kuliah {{ $mk->kode_mk }} akan dihapus dari daftar mata kuliah." data-confirm-ok="Hapus mata kuliah">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-dropdown-item danger">
                                            <i class="fa-regular fa-trash-can"></i>
                                            <span>Hapus mata kuliah</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: var(--slate-400);">
                            Tidak ada mata kuliah yang cocok. Coba kata kunci atau filter lain.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- FOOTER PAGINATION -->
        <div style="padding: 16px 24px; border-top: 1px solid var(--slate-100); display: flex; justify-content: space-between; align-items: center; font-size: 13px; color: var(--slate-500);">
            <div>
                Menampilkan {{ $mataKuliahList->firstItem() ?? 0 }} sampai {{ $mataKuliahList->lastItem() ?? 0 }} dari {{ $mataKuliahList->total() }} mata kuliah
            </div>
            <div>
                {{ $mataKuliahList->links() }}
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH MATA KULIAH -->
<div class="modal-backdrop" id="modalAddMk">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 style="font-size: 16px; font-weight: 800; color: var(--slate-900);">Tambah mata kuliah</h3>
            <button type="button" style="background: none; border: none; font-size: 18px; cursor: pointer; color: var(--slate-400);" onclick="closeModal('modalAddMk')" aria-label="Tutup">&times;</button>
        </div>
        <form action="{{ route('admin.mata-kuliah.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label class="form-label">Kode mata kuliah</label>
                        <input type="text" name="code" class="form-control" placeholder="Contoh: CS310" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jumlah SKS</label>
                        <input type="number" name="credits" class="form-control" value="3" min="1" max="8" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Nama mata kuliah</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Pemrograman Web" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label class="form-label">Semester yang disarankan</label>
                        <select name="recommended_semester" class="form-control" required>
                            @for($i = 1; $i <= 8; $i++)
                                <option value="{{ $i }}">Semester {{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Pilihan">Pilihan</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label class="form-label">Jenis mata kuliah</label>
                        <select name="type" class="form-control" required>
                            <option value="Wajib">Wajib</option>
                            <option value="Pilihan">Pilihan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kategori perkuliahan</label>
                        <input type="text" name="category" class="form-control" placeholder="Contoh: teori dan praktikum" value="Teori & Praktikum">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi dan silabus</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Contoh: dasar pemrograman web dan praktik pembuatan aplikasi."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalAddMk')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan mata kuliah</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT MATA KULIAH -->
<div class="modal-backdrop" id="modalEditMk">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 style="font-size: 16px; font-weight: 800; color: var(--slate-900);">Ubah mata kuliah</h3>
            <button type="button" style="background: none; border: none; font-size: 18px; cursor: pointer; color: var(--slate-400);" onclick="closeModal('modalEditMk')" aria-label="Tutup">&times;</button>
        </div>
        <form id="formEditMk" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label class="form-label">Kode mata kuliah</label>
                        <input type="text" id="edit_mk_code" name="code" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jumlah SKS</label>
                        <input type="number" id="edit_mk_credits" name="credits" class="form-control" min="1" max="8" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Nama mata kuliah</label>
                    <input type="text" id="edit_mk_name" name="name" class="form-control" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label class="form-label">Semester yang disarankan</label>
                        <select id="edit_mk_semester" name="recommended_semester" class="form-control" required>
                            @for($i = 1; $i <= 8; $i++)
                                <option value="{{ $i }}">Semester {{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select id="edit_mk_status" name="status" class="form-control" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Pilihan">Pilihan</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label class="form-label">Jenis mata kuliah</label>
                        <select id="edit_mk_type" name="type" class="form-control" required>
                            <option value="Wajib">Wajib</option>
                            <option value="Pilihan">Pilihan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kategori perkuliahan</label>
                        <input type="text" id="edit_mk_category" name="category" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi dan silabus</label>
                    <textarea id="edit_mk_description" name="description" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalEditMk')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan perubahan</button>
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
    function openEditMk(btn) {
        const mk = JSON.parse(btn.dataset.course || '{}');
        document.getElementById('formEditMk').action = "{{ url('/admin/mata-kuliah') }}/" + mk.id;
        document.getElementById('edit_mk_code').value = mk.code || '';
        document.getElementById('edit_mk_credits').value = mk.credits || 3;
        document.getElementById('edit_mk_name').value = mk.name || '';
        document.getElementById('edit_mk_semester').value = mk.recommended_semester || 1;
        document.getElementById('edit_mk_status').value = mk.status || 'Aktif';
        document.getElementById('edit_mk_type').value = mk.type || 'Wajib';
        document.getElementById('edit_mk_category').value = mk.category || '';
        document.getElementById('edit_mk_description').value = mk.description || '';
        openModal('modalEditMk');
    }
</script>
@endsection
