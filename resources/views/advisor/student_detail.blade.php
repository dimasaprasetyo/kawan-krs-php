@extends('layouts.app')

@section('content')
@php
    $persenLulus = $mahasiswa->sks_target > 0 ? min(100, round(($mahasiswa->sks_lulus / $mahasiswa->sks_target) * 100, 1)) : 0;
    $circumference = 2 * 3.14159 * 42;
    $dashOffset = $circumference * (1 - ($persenLulus / 100));

    $ipsChronological = collect($transkripGrouped)->sortKeys();
    $ipsLabels = $ipsChronological->keys()->map(fn ($s) => 'Sem ' . $s)->values()->all();
    $ipsValues = $ipsChronological->map(fn ($d) => (float) $d['ips'])->values()->all();
    $firstSemKey = array_key_first($transkripGrouped);
@endphp

<div class="flagship-shell">

    <!-- FULL-BLEED STUDENT SPOTLIGHT AURORA HERO -->
    <section class="flagship-hero" style="padding-bottom: 72px;">
        <div class="flagship-aurora" aria-hidden="true"><span></span><span></span><span></span></div>

        <div class="flagship-hero-inner">
            <div>
                <div style="margin-bottom: 16px;">
                    <a href="{{ route('advisor.dashboard') }}" class="btn-hero-ghost" style="padding: 8px 14px; font-size: 0.85rem;">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke daftar mahasiswa
                    </a>
                </div>
                <h1 class="flagship-title"><em>{{ $mahasiswa->name }}</em></h1>
                <p class="flagship-subtitle">
                    NIM <strong>{{ $mahasiswa->identifier }}</strong> • {{ $mahasiswa->major ?? 'S1 PJJ Informatika' }} • Angkatan {{ $mahasiswa->cohort }} (Semester {{ $mahasiswa->current_semester }})
                </p>
                <p style="font-size: 0.88rem; opacity: 0.82; margin-top: 6px;">
                    {{ $mahasiswa->email }} @if($mahasiswa->phone) • {{ $mahasiswa->phone }} @endif
                </p>
            </div>

            <div class="flagship-glass-panel">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 18px;">
                    <div>
                        <div style="font-size: 0.78rem; font-weight: 700; text-transform: uppercase; opacity: 0.8;">IPK</div>
                        <div style="font-size: 2.15rem; font-weight: 800; line-height: 1.1; margin-top: 4px;">
                            {{ number_format((float) $mahasiswa->ipk, 2, ',', '.') }} <span style="font-size: 1rem; opacity: 0.78;">/ 4,00</span>
                        </div>
                        <div style="font-size: 0.88rem; opacity: 0.88; margin-top: 8px;">
                            Lulus <strong>{{ $mahasiswa->sks_lulus }} / {{ $mahasiswa->sks_target }} SKS</strong>
                        </div>
                    </div>

                    <div style="position: relative; width: 96px; height: 96px; flex-shrink: 0;">
                        <svg viewBox="0 0 100 100" style="width: 96px; height: 96px; transform: rotate(-90deg);">
                            <circle cx="50" cy="50" r="42" fill="none" stroke="rgba(255,255,255,0.18)" stroke-width="9" />
                            <circle cx="50" cy="50" r="42" fill="none" stroke="#FFFFFF" stroke-width="9"
                                stroke-linecap="round"
                                stroke-dasharray="{{ $circumference }}"
                                stroke-dashoffset="{{ $dashOffset }}" />
                        </svg>
                        <div style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: 1.05rem; font-weight: 800; color: #FFFFFF;">
                            {{ round($persenLulus) }}%
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- OVERLAPPING BODY -->
    <div class="flagship-body" style="margin-top: -36px;">

        <!-- SEGMENTED FOCUS TABS -->
        <div class="segmented-tabs" role="tablist" style="background: #FFFFFF; box-shadow: 0 10px 28px -12px rgba(15,23,42,0.14); border: 1px solid rgba(15,23,42,0.06);">
            <button type="button" class="segmented-tab-btn active" onclick="switchDosenTab('tabKrs', this)" role="tab">
                <i class="fa-solid fa-clipboard-check"></i> Tinjauan KRS
            </button>
            <button type="button" class="segmented-tab-btn" onclick="switchDosenTab('tabNilai', this)" role="tab">
                <i class="fa-solid fa-chart-line"></i> Grafik IPS dan riwayat nilai
            </button>
            <button type="button" class="segmented-tab-btn" onclick="switchDosenTab('tabCatatan', this)" role="tab">
                <i class="fa-regular fa-note-sticky"></i> Catatan bimbingan
            </button>
        </div>

        <!-- TAB 1: EVALUASI & PERSETUJUAN KRS (SIDE-BY-SIDE WIDE WORKSPACE) -->
        <div id="tabKrs" class="clean-tab-panel active">
            @if($rencanaAktif)
                <div class="bento-2col">
                    <div class="bento-card" style="padding: 28px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
                            <div>
                                <h2 style="font-size: 1.25rem; font-weight: 800; color: var(--slate-900);">
                                    Rencana KRS semester {{ $rencanaAktif->target_semester }}
                                </h2>
                                <p style="font-size: 0.92rem; color: var(--slate-700); margin-top: 4px;">
                                    {{ trans('ui.package_title', [], 'id')[$rencanaAktif->nama_paket] ?? $rencanaAktif->nama_paket }} • <strong>{{ $rencanaAktif->total_sks }} SKS</strong> • Estimasi biaya Rp{{ number_format((float) $rencanaAktif->total_biaya, 0, ',', '.') }}
                                </p>
                            </div>
                            <span class="badge {{ $rencanaAktif->status === 'APPROVED' ? 'badge-green' : ($rencanaAktif->status === 'REVISION' ? 'badge-red' : 'badge-blue') }}" style="font-size: 0.88rem; padding: 7px 14px;">
                                Status: {{ trans('ui.study_plan_status', [], 'id')[$rencanaAktif->status] ?? $rencanaAktif->status }}
                            </span>
                        </div>

                        <div class="table-responsive">
                            <table class="custom-table">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Mata kuliah</th>
                                        <th style="text-align: center;">SKS</th>
                                        <th style="text-align: center;">Prasyarat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rencanaAktif->items as $item)
                                        <tr>
                                            <td><strong style="color: var(--maroon-800);">{{ $item->course?->code ?? '-' }}</strong></td>
                                            <td style="font-weight: 600; color: var(--slate-900);">{{ $item->course?->name ?? '-' }}</td>
                                            <td style="text-align: center; font-weight: 700;">{{ $item->course?->credits ?? 0 }}</td>
                                            <td style="text-align: center;"><span class="badge badge-green">{{ $item->prerequisite_status === 'TERPENUHI' ? 'Terpenuhi' : $item->prerequisite_status }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bento-card" style="padding: 28px;">
                        <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--slate-900); margin-bottom: 6px;">
                            Keputusan KRS
                        </h3>
                        <p style="font-size: 0.88rem; color: var(--slate-600); margin-bottom: 18px;">
                            Setujui KRS atau minta revisi. Tambahkan catatan untuk menjelaskan keputusan jika perlu.
                        </p>
                        <form action="{{ route('advisor.study-plans.approve', $rencanaAktif->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label class="form-label" style="font-size: 0.94rem;">Catatan tinjauan KRS (opsional)</label>
                                <textarea name="note" class="form-control" rows="4" placeholder="Contoh: Periksa kembali jumlah SKS sebelum mengajukan ulang."></textarea>
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 10px;">
                                <button type="submit" name="decision" value="APPROVED" class="btn btn-primary" style="width: 100%; font-size: 0.95rem; padding: 12px; border-radius: 12px;">
                                    <i class="fa-solid fa-check"></i> Setujui KRS
                                </button>
                                <button type="submit" name="decision" value="REVISION" class="btn btn-outline" style="width: 100%; font-size: 0.94rem; padding: 11px; border-radius: 12px; color: #B91C1C; border-color: #FCA5A5;">
                                    <i class="fa-solid fa-rotate-left"></i> Minta revisi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @else
                <div class="bento-card" style="padding: 36px; text-align: center; color: var(--slate-700);">
                    Belum ada rencana KRS yang tersimpan untuk mahasiswa ini.
                </div>
            @endif
        </div>

        <!-- TAB 2: GRAFIK IPS & TRANSKRIP PER SEMESTER (PILL SWITCHER) -->
        <div id="tabNilai" class="clean-tab-panel">
            @if(count($ipsValues) > 0)
                <div class="bento-card" style="margin-bottom: 20px; padding: 26px;">
                    <h2 style="font-size: 1.15rem; font-weight: 800; color: var(--slate-900); margin-bottom: 14px;">
                        Perkembangan IPS
                    </h2>
                    <div style="position: relative; height: 220px; width: 100%;">
                        <canvas id="advisorStudentIpsChart" data-labels="{{ json_encode($ipsLabels) }}" data-values="{{ json_encode($ipsValues) }}"></canvas>
                    </div>
                </div>
            @endif

            <div class="bento-card" style="padding: 26px;">
                <h2 style="font-size: 1.15rem; font-weight: 800; color: var(--slate-900); margin-bottom: 16px;">
                    Riwayat nilai
                </h2>
                @if(count($transkripGrouped) > 0)
                    <div class="semester-pill-bar">
                        @foreach($transkripGrouped as $sem => $dataSem)
                            <button type="button" class="semester-pill {{ $sem === $firstSemKey ? 'active' : '' }}" onclick="switchAdvisorSemPanel('advSem{{ $sem }}', this)">
                                Semester {{ $sem }} • IPS {{ str_replace('.', ',', (string) $dataSem['ips']) }}
                            </button>
                        @endforeach
                    </div>

                    @foreach($transkripGrouped as $sem => $dataSem)
                        <div id="advSem{{ $sem }}" class="adv-sem-panel" style="display: {{ $sem === $firstSemKey ? 'block' : 'none' }};">
                            <div class="table-responsive">
                                <table class="custom-table">
                                    <thead>
                                        <tr>
                                            <th>Kode</th>
                                            <th>Mata kuliah</th>
                                            <th style="text-align: center;">SKS</th>
                                            <th style="text-align: center;">Nilai</th>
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
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p style="color: var(--slate-600);">Belum ada riwayat nilai untuk mahasiswa ini.</p>
                @endif
            </div>
        </div>

        <!-- TAB 3: CATATAN DOSEN PEMBIMBING (PA NOTES) -->
        <div id="tabCatatan" class="clean-tab-panel">
            <div class="bento-2col">
                <div class="bento-card" style="padding: 26px;">
                    <h2 style="font-size: 1.15rem; font-weight: 800; color: var(--slate-900); margin-bottom: 16px;">
                        Tambah catatan bimbingan
                    </h2>
                    <form action="{{ route('advisor.notes.store', $mahasiswa->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Topik bimbingan</label>
                            <input type="text" name="topik" class="form-control" value="Rencana Studi" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status atau arahan singkat</label>
                            <input type="text" name="status_persetujuan" class="form-control" value="Disetujui">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Catatan bimbingan</label>
                            <textarea name="catatan" class="form-control" rows="4" placeholder="Contoh: Tinjau kembali pilihan mata kuliah untuk semester depan." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 0.95rem; padding: 12px; border-radius: 12px;">
                            Simpan catatan bimbingan
                        </button>
                    </form>
                </div>

                <div class="advisor-memo-card">
                    <h2 style="font-size: 1.15rem; font-weight: 800; color: var(--slate-900); margin-bottom: 16px;">
                        Riwayat catatan ({{ count($catatanHistory) }})
                    </h2>
                    @forelse($catatanHistory as $note)
                        <div class="timeline-note">
                            <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 6px;">
                                <strong style="font-size: 0.95rem; color: var(--slate-900);">{{ $note->topik }}</strong>
                                <span style="font-size: 0.82rem; color: var(--slate-600);">{{ $note->tanggal?->locale('id')->isoFormat('D MMMM YYYY') }}</span>
                            </div>
                            <p style="font-size: 0.92rem; color: var(--slate-800); line-height: 1.65;">{{ $note->catatan }}</p>
                            @if($note->status_persetujuan)
                                <div style="margin-top: 8px;">
                                    <span class="badge badge-green" style="font-size: 0.8rem;">{{ $note->status_persetujuan }}</span>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p style="color: var(--slate-600);">Belum ada catatan bimbingan untuk mahasiswa ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let advisorChartInitialized = false;
    function switchDosenTab(tabId, btn) {
        document.querySelectorAll('.clean-tab-panel').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.segmented-tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById(tabId).classList.add('active');
        btn.classList.add('active');

        if (tabId === 'tabNilai' && !advisorChartInitialized) {
            initAdvisorIpsChart();
        }
    }

    function switchAdvisorSemPanel(panelId, btn) {
        document.querySelectorAll('.adv-sem-panel').forEach(p => p.style.display = 'none');
        document.querySelectorAll('.semester-pill').forEach(b => b.classList.remove('active'));
        const target = document.getElementById(panelId);
        if (target) target.style.display = 'block';
        btn.classList.add('active');
    }

    function initAdvisorIpsChart() {
        const canvas = document.getElementById('advisorStudentIpsChart');
        if (!canvas || !window.Chart) return;
        advisorChartInitialized = true;
        const labels = JSON.parse(canvas.dataset.labels || '[]');
        const values = JSON.parse(canvas.dataset.values || '[]');
        const ctx = canvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 200);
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
                    pointRadius: 5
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
    }
</script>
@endpush
@endsection
