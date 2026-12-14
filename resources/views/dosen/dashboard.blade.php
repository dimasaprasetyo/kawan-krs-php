@extends('layouts.app')

@section('content')
<div class="flagship-shell">

    <!-- FULL-BLEED EXECUTIVE MENTORSHIP AURORA HERO -->
    <section class="flagship-hero">
        <div class="flagship-aurora" aria-hidden="true"><span></span><span></span><span></span></div>

        <div class="flagship-hero-inner" style="grid-template-columns: 1fr;">
            <div>
                <h1 class="flagship-title">
                    Selamat datang, <em>{{ $dosen->name }}</em>
                </h1>
                <p class="flagship-subtitle">
                    Daftar Mahasiswa Bimbingan Anda — tinjau progres kelulusan, setujui draf KRS, dan berikan arahan studi dengan nyaman dibaca.
                </p>
            </div>
        </div>
    </section>

    <!-- OVERLAPPING FLOATING BODY -->
    <div class="flagship-body">

        <!-- 3 FLOATING EXECUTIVE HIGHLIGHTS (FULL-WIDTH) -->
        <div class="flagship-strip-3">
            <div class="flagship-metric-tile">
                <div style="font-size: 0.78rem; font-weight: 700; color: var(--slate-600); text-transform: uppercase;">Total Anak Wali</div>
                <div style="font-size: 2.1rem; font-weight: 800; color: var(--slate-900); margin-top: 6px; line-height: 1.1;">
                    {{ $totalBimbingan }} <span style="font-size: 0.95rem; font-weight: 500; color: var(--slate-600);">Mahasiswa</span>
                </div>
            </div>
            <div class="flagship-metric-tile">
                <div style="font-size: 0.78rem; font-weight: 700; color: var(--slate-600); text-transform: uppercase;">Rata-rata IPK Bimbingan</div>
                <div style="font-size: 2.1rem; font-weight: 800; color: var(--maroon-800); margin-top: 6px; line-height: 1.1;">
                    {{ number_format((float) $avgIpk, 2) }} <span style="font-size: 0.95rem; font-weight: 500; color: var(--slate-600);">/ 4.00</span>
                </div>
            </div>
            <div class="flagship-metric-tile">
                <div style="font-size: 0.78rem; font-weight: 700; color: var(--slate-600); text-transform: uppercase;">Mahasiswa Tingkat Akhir</div>
                <div style="font-size: 2.1rem; font-weight: 800; color: var(--slate-900); margin-top: 6px; line-height: 1.1;">
                    {{ $tingkatAkhirCount }} <span style="font-size: 0.95rem; font-weight: 500; color: var(--slate-600);">Semester &ge; 7</span>
                </div>
            </div>
        </div>

        <!-- SEARCH & FILTER STUDIO -->
        <div class="bento-card" style="padding: 18px 22px; margin-bottom: 22px;">
            <form method="GET" action="{{ route('dosen.dashboard') }}" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                <div style="position: relative; flex: 1; min-width: 240px;">
                    <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--slate-600);"></i>
                    <input type="text" name="search" class="form-control" style="padding-left: 42px; font-size: 0.95rem; border-radius: 12px;" placeholder="Cari nama atau NIM mahasiswa bimbingan..." value="{{ $search }}">
                </div>

                <select name="status" class="form-control" style="width: auto; font-size: 0.92rem; border-radius: 12px;" onchange="this.form.submit()">
                    <option value="all" {{ empty($statusFilter) || $statusFilter === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="on-track" {{ $statusFilter === 'on-track' ? 'selected' : '' }}>On-Track (IPK &ge; 3.00)</option>
                    <option value="perlu-pendampingan" {{ $statusFilter === 'perlu-pendampingan' ? 'selected' : '' }}>Perlu Pendampingan (IPK &lt; 3.00)</option>
                </select>

                <select name="angkatan" class="form-control" style="width: auto; font-size: 0.92rem; border-radius: 12px;" onchange="this.form.submit()">
                    <option value="">Semua Angkatan</option>
                    @foreach([2024, 2023, 2022, 2021] as $yr)
                        <option value="{{ $yr }}" {{ $angkatanFilter == $yr ? 'selected' : '' }}>Angkatan {{ $yr }}</option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary" style="font-size: 0.92rem; border-radius: 12px; padding: 10px 18px;">Cari</button>
            </form>
        </div>

        <!-- FLAGSHIP MENTEE SHOWCASE 2-COL GRID (MAXIMIZES WIDE DESKTOP CANVAS) -->
        <div class="mentee-showcase-grid">
            @forelse($bimbinganList as $mhs)
                @php
                    $isOnTrack = (float) $mhs->ipk >= 3.00 || (int) $mhs->current_semester === 1;
                    $pct = $mhs->sks_target > 0 ? min(100, round(($mhs->sks_lulus / $mhs->sks_target) * 100)) : 0;
                @endphp
                <div class="mentee-wide-card">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 14px;">
                        <div style="display: flex; align-items: center; gap: 14px;">
                            <div style="width: 52px; height: 52px; border-radius: 14px; background: var(--maroon-100); color: var(--maroon-800); font-weight: 800; display: flex; align-items: center; justify-content: center; font-size: 1.08rem; flex-shrink: 0;">
                                {{ strtoupper(substr($mhs->name, 0, 2)) }}
                            </div>
                            <div>
                                <div style="font-size: 1.1rem; font-weight: 800; color: var(--slate-900); line-height: 1.25;">{{ $mhs->name }}</div>
                                <div style="font-size: 0.86rem; color: var(--slate-600); margin-top: 3px;">
                                    NIM {{ $mhs->identifier }} • Angkatan {{ $mhs->cohort }} (Semester {{ $mhs->current_semester }})
                                </div>
                            </div>
                        </div>

                        <span class="grade-pill {{ $isOnTrack ? 'grade-pill-a' : 'grade-pill-d' }}" style="font-size: 0.94rem; padding: 6px 12px; flex-shrink: 0;">
                            IPK {{ number_format((float) $mhs->ipk, 2) }}
                        </span>
                    </div>

                    <div>
                        <div style="display: flex; justify-content: space-between; font-size: 0.86rem; font-weight: 700; color: var(--slate-700); margin-bottom: 6px;">
                            <span>Progres Kelulusan: {{ $mhs->sks_lulus }} / {{ $mhs->sks_target }} SKS</span>
                            <span>{{ $pct }}%</span>
                        </div>
                        <div style="width: 100%; height: 9px; background: #EFECE8; border-radius: 999px; overflow: hidden;">
                            <div style="width: {{ $pct }}%; height: 100%; background: var(--maroon-800); border-radius: 999px;"></div>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; padding-top: 12px; border-top: 1px solid rgba(15,23,42,0.06);">
                        <span class="badge {{ $isOnTrack ? 'badge-green' : 'badge-amber' }}" style="font-size: 0.84rem;">
                            {{ $mhs->prospek_kelulusan ?? ($isOnTrack ? 'On-Track' : 'Perlu Pendampingan') }}
                        </span>
                        <a href="{{ route('dosen.mahasiswa.detail', $mhs->id) }}" class="btn btn-primary" style="padding: 9px 18px; font-size: 0.9rem; border-radius: 12px;">
                            Buka Profil <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="bento-card" style="grid-column: 1 / -1; text-align: center; padding: 48px; color: var(--slate-600);">
                    Tidak ada mahasiswa bimbingan yang cocok dengan filter pencarian.
                </div>
            @endforelse
        </div>

        @if($bimbinganList->hasPages())
            <div style="margin-top: 22px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; font-size: 0.88rem; color: var(--slate-700);">
                <div>Menampilkan {{ $bimbinganList->firstItem() ?? 0 }}-{{ $bimbinganList->lastItem() ?? 0 }} dari {{ $bimbinganList->total() }} mahasiswa bimbingan</div>
                <div>{{ $bimbinganList->links() }}</div>
            </div>
        @endif
    </div>
</div>
@endsection
