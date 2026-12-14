@extends('layouts.app')

@section('content')
@php
    $persenLulus = $user->sks_target > 0 ? min(100, round(($user->sks_lulus / $user->sks_target) * 100, 1)) : 0;
    $sisaSks = max(0, $user->sks_target - $user->sks_lulus);
    $circumference = 2 * 3.14159 * 42;
    $dashOffset = $circumference * (1 - ($persenLulus / 100));

    $ipsChronological = collect($transkripGrouped)->sortKeys();
    $ipsLabels = $ipsChronological->keys()->map(fn ($s) => 'Sem ' . $s)->values()->all();
    $ipsValues = $ipsChronological->map(fn ($d) => (float) $d['ips'])->values()->all();
    $firstSemKey = array_key_first($transkripGrouped);
@endphp

<div class="flagship-shell">

    <!-- FULL-BLEED ARCHITECTURAL AURORA HERO -->
    <section class="flagship-hero">
        <div class="flagship-aurora" aria-hidden="true"><span></span><span></span><span></span></div>

        <div class="flagship-hero-inner">
            <div>
                <h1 class="flagship-title">
                    Selamat datang, <em>{{ $user->name }}</em>
                </h1>
                <p class="flagship-subtitle">
                    Lihat perkembangan IPS dan capaian SKS. Susun KRS untuk semester berikutnya.
                </p>

                <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-top: 26px;">
                    <button type="button" class="btn-hero-white" onclick="openModal('modalAddNilai')" style="padding: 13px 24px; font-size: 0.96rem;">
                        <i class="fa-solid fa-plus"></i> Tambah nilai mandiri
                    </button>
                </div>
            </div>

            <!-- Glassmorphic Academic Spotlight Card -->
            <div class="flagship-glass-panel">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 18px;">
                    <div>
                        <div style="font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; opacity: 0.8;">
                            Progres SKS kelulusan
                        </div>
                        <div style="font-size: 2.1rem; font-weight: 800; margin-top: 6px; line-height: 1.1;">
                            {{ $user->sks_lulus }} <span style="font-size: 1rem; font-weight: 500; opacity: 0.8;">/ {{ $user->sks_target }} SKS</span>
                        </div>
                        <div style="font-size: 0.88rem; opacity: 0.88; margin-top: 6px;">
                            Sisa <strong>{{ $sisaSks }} SKS</strong> untuk mencapai target SKS
                        </div>
                    </div>

                    <div style="position: relative; width: 100px; height: 100px; flex-shrink: 0;">
                        <svg viewBox="0 0 100 100" style="width: 100px; height: 100px; transform: rotate(-90deg);">
                            <circle cx="50" cy="50" r="42" fill="none" stroke="rgba(255,255,255,0.18)" stroke-width="9" />
                            <circle cx="50" cy="50" r="42" fill="none" stroke="#FFFFFF" stroke-width="9"
                                stroke-linecap="round"
                                stroke-dasharray="{{ $circumference }}"
                                stroke-dashoffset="{{ $dashOffset }}" />
                        </svg>
                        <div style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; font-weight: 800; color: #FFFFFF;">
                            {{ round($persenLulus) }}%
                        </div>
                    </div>
                </div>

                <div style="margin-top: 18px; padding-top: 14px; border-top: 1px solid rgba(255,255,255,0.16); display: flex; justify-content: space-between; font-size: 0.85rem; opacity: 0.92;">
                    <span>Dosen PA: <strong>{{ $user->dosenPA?->name ?? 'Belum ditentukan' }}</strong></span>
                </div>
            </div>
        </div>
    </section>

    <!-- OVERLAPPING FLOATING CONTENT BODY -->
    <div class="flagship-body">

        <!-- 4 FLOATING METRIC HIGHLIGHTS (FULL-WIDTH BALANCED) -->
        <div class="flagship-strip">
            <div class="flagship-metric-tile">
                <div style="font-size: 0.78rem; font-weight: 700; color: var(--slate-600); text-transform: uppercase; letter-spacing: 0.04em;">IPK</div>
                <div style="font-size: 2rem; font-weight: 800; color: var(--maroon-800); margin-top: 6px; line-height: 1.1;">
                    {{ number_format((float) $user->ipk, 2, ',', '.') }} <span style="font-size: 0.95rem; font-weight: 500; color: var(--slate-600);">/ 4,00</span>
                </div>
                <div style="font-size: 0.85rem; color: var(--emerald-600); font-weight: 600; margin-top: 6px;">
                    {{ strtr($user->prospek_kelulusan ?? 'On Track', trans('ui.graduation_prospect', [], 'id')) }}
                </div>
            </div>

            <div class="flagship-metric-tile">
                <div style="font-size: 0.78rem; font-weight: 700; color: var(--slate-600); text-transform: uppercase; letter-spacing: 0.04em;">SKS lulus</div>
                <div style="font-size: 2rem; font-weight: 800; color: var(--slate-900); margin-top: 6px; line-height: 1.1;">
                    {{ $user->sks_lulus }} <span style="font-size: 0.95rem; font-weight: 500; color: var(--slate-600);">/ {{ $user->sks_target }} SKS</span>
                </div>
                <div style="font-size: 0.85rem; color: var(--slate-600); margin-top: 6px;">
                    Tersisa <strong>{{ $sisaSks }} SKS</strong> ({{ str_replace('.', ',', (string) $persenLulus) }}% dari target)
                </div>
            </div>

            <div class="flagship-metric-tile">
                <div style="font-size: 0.78rem; font-weight: 700; color: var(--slate-600); text-transform: uppercase; letter-spacing: 0.04em;">Beban semester berjalan</div>
                <div style="font-size: 2rem; font-weight: 800; color: var(--slate-900); margin-top: 6px; line-height: 1.1;">
                    {{ $user->beban_sks_aktif }} <span style="font-size: 0.95rem; font-weight: 500; color: var(--slate-600);">SKS aktif</span>
                </div>
                <div style="font-size: 0.85rem; color: var(--slate-600); margin-top: 6px;">
                    Angkatan {{ $user->cohort }} • {{ ($user->status_akademik ?? 'Mahasiswa Aktif') === 'Mahasiswa Aktif' ? 'Mahasiswa aktif' : $user->status_akademik }}
                </div>
            </div>

            <div class="flagship-metric-tile">
                <div style="font-size: 0.78rem; font-weight: 700; color: var(--slate-600); text-transform: uppercase; letter-spacing: 0.04em;">Status KRS</div>
                <div style="font-size: 1.55rem; font-weight: 800; color: var(--slate-900); margin-top: 8px; line-height: 1.2;">
                    {{ $rencanaAktif ? (trans('ui.study_plan_status', [], 'id')[$rencanaAktif->status] ?? $rencanaAktif->status) : 'Belum disusun' }}
                </div>
                <div style="font-size: 0.85rem; color: var(--slate-600); margin-top: 6px;">
                    @if($rencanaAktif)
                        Semester {{ $rencanaAktif->target_semester }} • {{ $rencanaAktif->total_sks }} SKS
                    @else
                        <a href="{{ route('mahasiswa.generator') }}" style="color: var(--maroon-800); font-weight: 700;">Susun KRS &rarr;</a>
                    @endif
                </div>
            </div>
        </div>

        <!-- AIRY SEGMENTED SECTION SWITCHER -->
        <div class="segmented-tabs" role="tablist">
            <button type="button" class="segmented-tab-btn active" onclick="switchMhsTab('tabOverview', this)" role="tab">
                <i class="fa-solid fa-compass"></i> Ringkasan studi
            </button>
            <button type="button" class="segmented-tab-btn" onclick="switchMhsTab('tabTranskrip', this)" role="tab">
                <i class="fa-solid fa-award"></i> Riwayat nilai
            </button>
            <button type="button" class="segmented-tab-btn" onclick="switchMhsTab('tabBimbingan', this)" role="tab">
                <i class="fa-regular fa-comment-dots"></i> Catatan dosen PA
            </button>
        </div>

        <!-- TAB 1: PERJALANAN STUDI (GRAFIK IPS + WALLET KRS PASS) -->
        <div id="tabOverview" class="clean-tab-panel active">
            <div class="bento-2col">
                <div class="bento-card" style="padding: 28px;">
                    <div style="margin-bottom: 18px;">
                        <h2 style="font-size: 1.2rem; font-weight: 800; color: var(--slate-900);">Perkembangan IPS</h2>
                        <p style="font-size: 0.88rem; color: var(--slate-600); margin-top: 2px;">Arahkan kursor ke titik pada grafik untuk melihat IPS tiap semester.</p>
                    </div>
                    @if(count($ipsValues) > 0)
                        <div style="position: relative; height: 260px; width: 100%;">
                            <canvas id="studentIpsChart" data-labels="{{ json_encode($ipsLabels) }}" data-values="{{ json_encode($ipsValues) }}"></canvas>
                        </div>
                    @else
                        <div style="padding: 48px 20px; text-align: center; background: #FAF9F7; border-radius: 14px; color: var(--slate-600);">
                            Grafik IPS belum tersedia. Tambah nilai mandiri untuk melihat perkembangan IPS.
                        </div>
                    @endif
                </div>

                <!-- Luxury Wallet-style Active KRS Pass -->
                <div class="wallet-pass-card">
                    <div style="position: relative; z-index: 2;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                            <span style="font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; opacity: 0.75;">
                                Rencana KRS
                            </span>
                            <span style="background: rgba(255,255,255,0.16); padding: 4px 12px; border-radius: 999px; font-size: 0.78rem; font-weight: 700;">
                                {{ $rencanaAktif ? (trans('ui.study_plan_status', [], 'id')[$rencanaAktif->status] ?? $rencanaAktif->status) : 'Belum disusun' }}
                            </span>
                        </div>

                        @if($rencanaAktif)
                            <h3 style="font-size: 1.35rem; font-weight: 800; line-height: 1.25;">
                                {{ trans('ui.package_title', [], 'id')[$rencanaAktif->nama_paket] ?? $rencanaAktif->nama_paket }}
                            </h3>
                            <p style="font-size: 0.9rem; opacity: 0.82; margin-top: 6px;">
                                Semester tujuan: {{ $rencanaAktif->target_semester }} • {{ $rencanaAktif->tahun_ajaran }}
                            </p>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin: 22px 0; padding: 16px; background: rgba(255,255,255,0.08); border-radius: 14px;">
                                <div>
                                    <div style="font-size: 0.74rem; opacity: 0.7; text-transform: uppercase;">Total SKS</div>
                                    <div style="font-size: 1.3rem; font-weight: 800; margin-top: 2px;">{{ $rencanaAktif->total_sks }} SKS</div>
                                </div>
                                <div>
                                    <div style="font-size: 0.74rem; opacity: 0.7; text-transform: uppercase;">Estimasi biaya</div>
                                    <div style="font-size: 1.15rem; font-weight: 800; margin-top: 2px;">Rp{{ number_format((float) $rencanaAktif->total_biaya, 0, ',', '.') }}</div>
                                </div>
                            </div>

                            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                <a href="{{ route('mahasiswa.generator') }}" class="btn-hero-ghost" style="flex: 1; justify-content: center;">
                                    Ubah paket
                                </a>
                                @if($rencanaAktif->status === 'DRAFT' || $rencanaAktif->status === 'REVISION')
                                    <form action="{{ route('mahasiswa.finalisasi') }}" method="POST" style="flex: 1;">
                                        @csrf
                                        <input type="hidden" name="target_semester" value="{{ $rencanaAktif->target_semester }}">
                                        <button type="submit" class="btn-hero-white" style="width: 100%; justify-content: center;">
                                            Ajukan ke dosen PA
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @else
                            <h3 style="font-size: 1.35rem; font-weight: 800; line-height: 1.3;">
                                Susun KRS untuk semester {{ $user->current_semester + 1 }}
                            </h3>
                            <p style="font-size: 0.92rem; opacity: 0.84; margin-top: 8px; line-height: 1.6;">
                                Bandingkan tiga paket KRS berdasarkan prasyarat mata kuliah dan anggaran Anda.
                            </p>
                            <div style="margin-top: 24px;">
                                <a href="{{ route('mahasiswa.generator') }}" class="btn-hero-white" style="width: 100%; justify-content: center; padding: 13px;">
                                    Susun KRS <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: RIWAYAT TRANSKRIP STUDI (SEMESTER PILL SWITCHER - 1 SEMESTER PER LAYAR) -->
        <div id="tabTranskrip" class="clean-tab-panel">
            <div class="bento-card" style="padding: 28px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
                    <div>
                        <h2 style="font-size: 1.25rem; font-weight: 800; color: var(--slate-900);">Riwayat nilai</h2>
                        <p style="font-size: 0.88rem; color: var(--slate-600);">Pilih semester untuk melihat mata kuliah dan nilainya.</p>
                    </div>
                    <button type="button" class="btn btn-primary" onclick="openModal('modalAddNilai')" style="font-size: 0.9rem; border-radius: 10px;">
                        <i class="fa-solid fa-plus"></i> Tambah nilai mandiri
                    </button>
                </div>

                @if(count($transkripGrouped) > 0)
                    <div class="semester-pill-bar">
                        @foreach($transkripGrouped as $sem => $dataSem)
                            <button type="button" class="semester-pill {{ $sem === $firstSemKey ? 'active' : '' }}" onclick="switchSemesterPanel('mhsSem{{ $sem }}', this)">
                                Semester {{ $sem }} • IPS {{ str_replace('.', ',', (string) $dataSem['ips']) }}
                            </button>
                        @endforeach
                    </div>

                    @foreach($transkripGrouped as $sem => $dataSem)
                        <div id="mhsSem{{ $sem }}" class="mhs-sem-panel" style="display: {{ $sem === $firstSemKey ? 'block' : 'none' }};">
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 18px; background: #FAF9F7; border-radius: 12px; margin-bottom: 14px; font-size: 0.92rem;">
                                <strong>Semester {{ $sem }} ({{ $dataSem['tahun_ajaran'] }})</strong>
                                <span>Total <strong>{{ $dataSem['total_sks'] }} SKS</strong> • IPS <strong style="color: var(--maroon-800);">{{ str_replace('.', ',', (string) $dataSem['ips']) }}</strong></span>
                            </div>

                            <div class="table-responsive">
                                <table class="custom-table">
                                    <thead>
                                        <tr>
                                            <th>Kode</th>
                                            <th>Mata kuliah</th>
                                            <th style="text-align: center;">SKS</th>
                                            <th style="text-align: center;">Nilai</th>
                                            <th style="text-align: center;">Bobot</th>
                                            <th style="text-align: right;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($dataSem['items'] as $item)
                                            @php
                                                $g = strtoupper($item['nilai_huruf']);
                                                $gClass = str_starts_with($g, 'A') ? 'grade-pill-a' : (str_starts_with($g, 'B') ? 'grade-pill-b' : (str_starts_with($g, 'C') ? 'grade-pill-c' : 'grade-pill-d'));
                                            @endphp
                                            <tr>
                                                <td><strong style="color: var(--maroon-800);">{{ $item['kode_mk'] }}</strong></td>
                                                <td style="font-weight: 600; color: var(--slate-900);">{{ $item['nama_mk'] }}</td>
                                                <td style="text-align: center;">{{ $item['sks'] }}</td>
                                                <td style="text-align: center;"><span class="grade-pill {{ $gClass }}">{{ $item['nilai_huruf'] }}</span></td>
                                                <td style="text-align: center; font-weight: 600;">{{ str_replace('.', ',', (string) $item['bobot']) }}</td>
                                                <td style="text-align: right;">
                                                    <div class="action-dropdown">
                                                        <button type="button" class="action-dropdown-trigger" onclick="toggleActionDropdown(this)">
                                                            <span>Aksi</span>
                                                            <i class="fa-solid fa-chevron-down" style="font-size: 0.7rem;"></i>
                                                        </button>
                                                        <div class="action-dropdown-menu">
                                                            <form action="{{ route('mahasiswa.nilai.destroy', $item['id']) }}" method="POST" data-confirm-title="Hapus nilai?" data-confirm="Nilai {{ $item['kode_mk'] }} akan dihapus dari riwayat nilai dan tidak lagi dihitung dalam statistik studi." data-confirm-ok="Hapus nilai">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="action-dropdown-item danger">
                                                                    <i class="fa-regular fa-trash-can"></i>
                                                                    <span>Hapus nilai</span>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p style="text-align: center; padding: 36px; color: var(--slate-600);">
                        Belum ada riwayat nilai. Pilih <strong>Tambah nilai mandiri</strong> untuk mencatat nilai.
                    </p>
                @endif
            </div>
        </div>

        <!-- TAB 3: CATATAN DOSEN PA -->
        <div id="tabBimbingan" class="clean-tab-panel">
            <div class="advisor-memo-card">
                <h2 style="font-size: 1.2rem; font-weight: 800; color: var(--slate-900); margin-bottom: 16px;">
                    Catatan dosen PA
                </h2>
                @if($catatanTerbaru)
                    <div class="timeline-note" style="margin-bottom: 0; padding: 20px 24px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 10px;">
                            <strong style="font-size: 1.02rem; color: var(--slate-900);">{{ $catatanTerbaru->topik }}</strong>
                            <span style="font-size: 0.85rem; color: var(--slate-600);">{{ $catatanTerbaru->tanggal?->locale('id')->isoFormat('D MMMM YYYY') }}</span>
                        </div>
                        <p style="font-size: 0.96rem; color: var(--slate-800); line-height: 1.7;">
                            "{{ $catatanTerbaru->catatan }}"
                        </p>
                        <div style="margin-top: 14px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                            <span style="font-size: 0.86rem; color: var(--slate-700);">— <strong>{{ $catatanTerbaru->advisor?->name ?? 'Dosen PA' }}</strong></span>
                            @if($catatanTerbaru->status_persetujuan)
                                <span class="badge badge-green" style="font-size: 0.82rem;">{{ $catatanTerbaru->status_persetujuan }}</span>
                            @endif
                        </div>
                    </div>
                @else
                    <p style="font-size: 0.94rem; color: var(--slate-600);">Belum ada catatan dari dosen PA.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH NILAI MANDIRI -->
<div class="modal-backdrop" id="modalAddNilai">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 style="font-size: 1.08rem; font-weight: 800; color: var(--slate-900);">Tambah nilai mandiri</h3>
            <button type="button" style="background: none; border: none; font-size: 22px; cursor: pointer; color: var(--slate-600);" onclick="closeModal('modalAddNilai')" aria-label="Tutup">&times;</button>
        </div>
        <form action="{{ route('mahasiswa.nilai.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Mata kuliah</label>
                    <select name="mata_kuliah_id" class="form-control" required>
                        <option value="">Pilih mata kuliah</option>
                        @foreach($masterMataKuliah as $mk)
                            <option value="{{ $mk->id }}">{{ $mk->kode_mk }} - {{ $mk->nama_mk }} ({{ $mk->sks }} SKS)</option>
                        @endforeach
                    </select>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label class="form-label">Semester pengambilan</label>
                        <select name="semester_ambil" class="form-control" required>
                            @for($s = 1; $s <= 8; $s++)
                                <option value="{{ $s }}">Semester {{ $s }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nilai huruf</label>
                        <select name="nilai_huruf" class="form-control" required>
                            @foreach(['A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'D', 'E'] as $grade)
                                <option value="{{ $grade }}">{{ $grade }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Tahun ajaran</label>
                    <input type="text" name="tahun_ajaran" class="form-control" value="2024/2025 Ganjil">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalAddNilai')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan nilai</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function switchMhsTab(tabId, btn) {
        document.querySelectorAll('.clean-tab-panel').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.segmented-tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById(tabId).classList.add('active');
        btn.classList.add('active');
    }
    function switchSemesterPanel(panelId, btn) {
        document.querySelectorAll('.mhs-sem-panel').forEach(p => p.style.display = 'none');
        document.querySelectorAll('.semester-pill').forEach(b => b.classList.remove('active'));
        const target = document.getElementById(panelId);
        if (target) target.style.display = 'block';
        btn.classList.add('active');
    }
    function openModal(id) { document.getElementById(id).classList.add('show'); }
    function closeModal(id) { document.getElementById(id).classList.remove('show'); }

    document.addEventListener('DOMContentLoaded', function () {
        const canvas = document.getElementById('studentIpsChart');
        if (!canvas || !window.Chart) return;
        const labels = JSON.parse(canvas.dataset.labels || '[]');
        const values = JSON.parse(canvas.dataset.values || '[]');
        const ctx = canvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 240);
        gradient.addColorStop(0, 'rgba(122, 27, 40, 0.25)');
        gradient.addColorStop(1, 'rgba(122, 27, 40, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'IPS',
                    data: values,
                    borderColor: '#7A1B28',
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.38,
                    borderWidth: 3,
                    pointBackgroundColor: '#FFFFFF',
                    pointBorderColor: '#7A1B28',
                    pointBorderWidth: 2.5,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                locale: 'id-ID',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { min: 2.0, max: 4.0, grid: { color: 'rgba(15,23,42,0.06)' }, ticks: { color: '#475569', font: { size: 12 } } },
                    x: { grid: { display: false }, ticks: { color: '#475569', font: { size: 12, weight: '600' } } }
                }
            }
        });
    });
</script>
@endpush
@endsection
