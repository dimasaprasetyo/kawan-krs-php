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
                        <select name="role" class="form-control" required>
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
                            <option value="Fakultas Ilmu Komputer">Fakultas Ilmu Komputer</option>
                            <option value="Fakultas Teknik">Fakultas Teknik</option>
                            <option value="Fakultas Ekonomi & Bisnis">Fakultas Ekonomi & Bisnis</option>
                            <option value="Fakultas Kedokteran">Fakultas Kedokteran</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Angkatan</label>
                        <input type="number" name="cohort" class="form-control" value="2024">
                    </div>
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
</script>
