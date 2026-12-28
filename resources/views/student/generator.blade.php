@extends('layouts.app')

@section('content')
@php
    $persenKurikulum = $user->sks_target > 0 ? round(($user->sks_lulus / $user->sks_target) * 100, 1) : 0;
    $tarifSksAktif = (float) ($tarifSksAktif ?? $recommendationData['tarif_per_sks'] ?? 375000);
@endphp
<div class="flagship-shell" id="studentGeneratorRoot" data-generator-url="{{ route('student.generator') }}">
    <!-- FULL-BLEED AURORA SHOWCASE HERO -->
    <section class="flagship-hero" style="padding-bottom: 84px;">
        <div class="flagship-aurora" aria-hidden="true"><span></span><span></span><span></span></div>

        <div class="flagship-hero-inner">
            <div>
                <div style="margin-bottom: 16px;">
                    <a href="{{ route('student.dashboard') }}" class="btn-hero-ghost" style="padding: 8px 14px; font-size: 0.85rem;">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke beranda
                    </a>
                </div>
                <h1 class="flagship-title">Susun <em>rencana KRS</em> sesuai kebutuhan Anda</h1>
                <p class="flagship-subtitle">
                    Tentukan target SKS dan anggaran kuliah, lalu bandingkan tiga rekomendasi paket KRS.
                </p>
            </div>

            <div class="flagship-glass-panel">
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px;">
                    <div>
                        <div style="font-size: 0.74rem; font-weight: 700; opacity: 0.75; text-transform: uppercase; letter-spacing: 0.05em;">IPK saat ini</div>
                        <div style="font-size: 1.75rem; font-weight: 800; margin-top: 4px; line-height: 1.1;">{{ number_format((float) $user->ipk, 2, ',', '.') }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.74rem; font-weight: 700; opacity: 0.75; text-transform: uppercase; letter-spacing: 0.05em;">Capaian SKS</div>
                        <div style="font-size: 1.75rem; font-weight: 800; margin-top: 4px; line-height: 1.1;">{{ $user->sks_lulus }}<span style="font-size: 0.95rem; opacity: 0.75;">/{{ $user->sks_target }}</span></div>
                    </div>
                    <div>
                        <div style="font-size: 0.74rem; font-weight: 700; opacity: 0.75; text-transform: uppercase; letter-spacing: 0.05em;">Tarif per SKS</div>
                        <div style="font-size: 1.35rem; font-weight: 800; margin-top: 8px; line-height: 1.1;">Rp{{ number_format($tarifSksAktif, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div style="margin-top: 16px; padding-top: 12px; border-top: 1px solid rgba(255,255,255,0.16); display: flex; justify-content: space-between; font-size: 0.83rem; opacity: 0.88;">
                    <span><strong>{{ str_replace('.', ',', (string) $persenKurikulum) }}%</strong> dari target SKS lulus</span>
                    <span>Semester tujuan: <strong>{{ $targetSemester }}</strong></span>
                </div>
            </div>
        </div>
    </section>

    <div class="flagship-body" style="margin-top: -50px;">

        <!-- STEP 1: INTERACTIVE PARAMETER STUDIO (2 CLEAR MODES) -->
        <div class="studio-config-card">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 20px; padding-bottom: 18px; border-bottom: 1px solid rgba(15, 23, 42, 0.07);">
                <div class="segmented-tabs" style="margin-bottom: 0;" role="tablist">
                    <button type="button" class="segmented-tab-btn {{ ($mode ?? 'form') === 'form' ? 'active' : '' }}" onclick="switchGeneratorMode('form', this)" role="tab">
                        <i class="fa-solid fa-sliders"></i> Target SKS dan anggaran
                    </button>
                    <button type="button" class="segmented-tab-btn {{ ($mode ?? 'form') === 'ai' ? 'active' : '' }}" onclick="switchGeneratorMode('ai', this)" role="tab">
                        <i class="fa-solid fa-wand-magic-sparkles"></i> Rekomendasi AI
                    </button>
                </div>

                <div style="display: flex; align-items: center; gap: 10px; background: #F8F7F4; padding: 6px 12px; border-radius: 14px; border: 1px solid rgba(15, 23, 42, 0.07);">
                    <label for="targetSemester" style="font-size: 0.85rem; font-weight: 700; color: var(--slate-700);">Semester tujuan:</label>
                    <select id="targetSemester" class="form-control" style="width: auto; font-size: 0.9rem; font-weight: 700; border-radius: 10px; padding: 7px 12px;">
                        <option value="8" {{ $targetSemester == 8 ? 'selected' : '' }}>Semester 8 (Genap 2024/2025)</option>
                        <option value="7" {{ $targetSemester == 7 ? 'selected' : '' }}>Semester 7 (Ganjil 2024/2025)</option>
                    </select>
                </div>
            </div>

            <!-- MODE 1: FORM TARGET SKS & ANGGARAN (RULE ENGINE) -->
            <div id="modePanelForm" style="display: {{ ($mode ?? 'form') === 'form' ? 'block' : 'none' }};">
                <div style="display: grid; grid-template-columns: 1.1fr 1fr auto; gap: 28px; align-items: end;">
                    <div style="background: #FAF9F6; padding: 18px 20px; border-radius: 16px; border: 1px solid rgba(15, 23, 42, 0.06);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <label for="sksRange" class="form-label" style="font-size: 0.92rem; font-weight: 700; margin: 0;">Target SKS</label>
                            <span style="font-size: 1.08rem; font-weight: 800; color: var(--maroon-800); background: var(--maroon-50); padding: 3px 11px; border-radius: 999px; border: 1px solid var(--maroon-100);">
                                <span id="sksValDisplay">{{ $targetSks }}</span> / 24 SKS
                            </span>
                        </div>
                        <input type="range" id="sksRange" min="12" max="24" step="1" value="{{ $targetSks }}" style="width: 100%; accent-color: var(--maroon-800); cursor: pointer;" oninput="updateSksDisplay(this.value)">
                        <div style="display: flex; justify-content: space-between; font-size: 0.8rem; color: var(--slate-600); font-weight: 600; margin-top: 8px;">
                            <span>12 SKS</span>
                            <span>18 SKS</span>
                            <span>24 SKS</span>
                        </div>
                    </div>

                    <div style="background: #FAF9F6; padding: 18px 20px; border-radius: 16px; border: 1px solid rgba(15, 23, 42, 0.06);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <label for="budgetInput" class="form-label" style="font-size: 0.92rem; font-weight: 700; margin: 0;">Batas anggaran kuliah</label>
                            <span style="font-size: 0.82rem; color: var(--slate-600); font-weight: 600;">
                                Rp{{ number_format($tarifSksAktif, 0, ',', '.') }} per SKS
                            </span>
                        </div>
                        <div style="position: relative;">
                            <span style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); font-weight: 800; color: var(--slate-600);">Rp</span>
                            <input type="number" id="budgetInput" class="form-control" style="padding-left: 44px; font-weight: 800; font-size: 1rem; border-radius: 12px; height: 46px;" value="{{ (int) $budget }}" step="250000">
                        </div>
                        <p style="font-size: 0.8rem; color: var(--slate-600); margin-top: 7px;">
                            Estimasi biaya {{ $targetSks }} SKS: <strong>Rp{{ number_format($targetSks * $tarifSksAktif, 0, ',', '.') }}</strong>
                        </p>
                    </div>

                    <div style="display: flex; align-items: stretch;">
                        <button type="button" class="btn btn-primary" onclick="generatePaketRealtime('form')" style="padding: 15px 26px; font-size: 0.96rem; font-weight: 800; border-radius: 16px; white-space: nowrap; box-shadow: 0 12px 24px -8px rgba(122, 27, 40, 0.45);">
                            <i class="fa-solid fa-calculator"></i> Buat rekomendasi
                        </button>
                    </div>
                </div>
            </div>

            <!-- MODE 2: REKOMENDASI CERDAS AI (LLM) -->
            <div id="modePanelAi" style="display: {{ ($mode ?? 'form') === 'ai' ? 'block' : 'none' }};">
                <div style="display: grid; grid-template-columns: 1fr auto; gap: 20px; align-items: end;">
                    <div>
                        <label for="focusPreferenceInput" class="form-label" style="font-size: 0.92rem; font-weight: 700;">Tujuan, minat karier, atau kendala studi</label>
                        <textarea id="focusPreferenceInput" class="form-control" rows="2" style="border-radius: 14px; resize: vertical;" placeholder="Contoh: Saya ingin fokus pada AI dan machine learning, bekerja paruh waktu di pagi hari, dan lulus tepat waktu. Anggaran saya Rp7,5 juta.">{{ $focusPreference ?? '' }}</textarea>
                        <p style="font-size: 0.8rem; color: var(--slate-500); margin-top: 6px;">
                            AI menggunakan IPK, jumlah SKS lulus, mata kuliah yang lolos pemeriksaan prasyarat, dan preferensi Anda.
                        </p>
                    </div>
                    <div>
                        <button type="button" class="btn btn-primary" onclick="generatePaketRealtime('ai')" style="padding: 15px 26px; font-size: 0.96rem; font-weight: 800; border-radius: 16px; white-space: nowrap; box-shadow: 0 12px 24px -8px rgba(122, 27, 40, 0.45);">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> Buat rekomendasi AI
                        </button>
                    </div>
                </div>
            </div>
        </div>

        @if(!empty($hasGenerated) && !empty($recommendationData))
        <!-- STEP 2: FLAGSHIP TIER SHOWCASE HEADER -->
        @php
            $allExceedBudget = collect($recommendationData['packages'])->every(fn ($p) => ! ($p['is_within_budget'] ?? true));
        @endphp

        @if($allExceedBudget)
            <div role="alert" style="display: flex; align-items: flex-start; gap: 12px; padding: 14px 18px; margin-bottom: 18px; border-radius: 14px; background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; font-size: 0.9rem; line-height: 1.5;">
                <i class="fa-solid fa-triangle-exclamation" style="margin-top: 3px; flex-shrink: 0;"></i>
                <div>
                    <strong>Estimasi biaya seluruh paket melebihi batas anggaran Anda (Rp {{ number_format((float) $budget, 0, ',', '.') }}).</strong>
                    Pertimbangkan menambah batas anggaran atau mengurangi target SKS sebelum menyimpan paket sebagai draf.
                </div>
            </div>
        @endif

        <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
            <div>
                <span style="font-size: 0.78rem; font-weight: 800; color: var(--maroon-800); text-transform: uppercase; letter-spacing: 0.06em;">
                    Rekomendasi KRS
                </span>
                <h2 style="font-size: 1.5rem; font-weight: 800; color: var(--slate-900); letter-spacing: -0.025em; margin-top: 3px;">
                    Bandingkan tiga paket untuk semester {{ $targetSemester }}
                </h2>
            </div>
            <div style="font-size: 0.88rem; color: var(--slate-600); font-weight: 500;">
                @if($recommendationData['engine'] === 'rule_engine' && ($mode ?? 'form') === 'ai')
                    Rekomendasi AI tidak tersedia. Hasil ini menggunakan aturan kurikulum.
                @endif
                Periksa kembali prasyarat mata kuliah. Paket ini bukan KRS resmi.
            </div>
        </div>

        <!-- 3 FLAGSHIP TIER SHOWCASE CARDS -->
        <div class="pkg-showcase-grid">
            @foreach(['A', 'B', 'C'] as $codeKey)
                @php
                    $pkt = $recommendationData['packages'][$codeKey];
                    $isFeatured = $codeKey === 'A';
                @endphp
                <article class="pkg-tier-card {{ $isFeatured ? 'featured' : '' }}">
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 14px;">
                            <span style="font-size: 0.78rem; font-weight: 800; color: {{ $isFeatured ? 'var(--maroon-800)' : 'var(--slate-500)' }}; text-transform: uppercase; letter-spacing: 0.06em;">
                                Paket {{ $codeKey }}
                            </span>
                            @if($isFeatured)
                                <span class="pkg-spotlight-ribbon">
                                    <i class="fa-solid fa-sparkles"></i> {{ $pkt['badge'] }}
                                </span>
                            @else
                                <span class="badge" style="background: #F1F5F9; color: var(--slate-700); font-size: 0.74rem; padding: 5px 11px;">
                                    Alternatif {{ $codeKey }}
                                </span>
                            @endif
                        </div>

                        <h3 style="font-size: 1.32rem; font-weight: 800; color: var(--slate-900); letter-spacing: -0.02em; line-height: 1.25;">
                            {{ trans('ui.package_title', [], 'id')[$pkt['title']] ?? $pkt['title'] }}
                        </h3>

                        <p style="font-size: 0.9rem; color: var(--slate-600); line-height: 1.6; margin-top: 8px;">
                            {{ $pkt['description'] }}
                        </p>

                        <!-- 3 Metric Highlights -->
                        <div class="pkg-metrics-strip">
                            <div>
                                <div style="font-size: 0.72rem; color: var(--slate-500); font-weight: 700; text-transform: uppercase;">Beban studi</div>
                                <div style="font-size: 1.12rem; font-weight: 800; color: var(--slate-900); margin-top: 3px;">{{ $pkt['total_sks'] }} SKS</div>
                            </div>
                            <div style="border-left: 1px solid rgba(15,23,42,0.07); border-right: 1px solid rgba(15,23,42,0.07); padding: 0 6px;">
                                <div style="font-size: 0.72rem; color: var(--slate-500); font-weight: 700; text-transform: uppercase;">Estimasi biaya</div>
                                <div style="font-size: 1.05rem; font-weight: 800; color: {{ $isFeatured ? 'var(--maroon-800)' : 'var(--slate-900)' }}; margin-top: 3px;">Rp{{ number_format($pkt['total_biaya'] / 1000000, 2, ',', '.') }} juta</div>
                            </div>
                            <div>
                                <div style="font-size: 0.72rem; color: var(--slate-500); font-weight: 700; text-transform: uppercase;">Proyeksi lulus</div>
                                <div style="font-size: 1.05rem; font-weight: 800; color: var(--slate-900); margin-top: 3px;">{{ $pkt['proyeksi_lulus'] }}</div>
                            </div>
                        </div>

                        @if(!($pkt['is_within_budget'] ?? true))
                            @php
                                $budgetDiff = max(0, (float) $pkt['total_biaya'] - (float) $budget);
                            @endphp
                            <div style="display: flex; align-items: center; gap: 8px; padding: 9px 12px; margin-bottom: 18px; border-radius: 10px; background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; font-size: 0.8rem; font-weight: 600;">
                                <i class="fa-solid fa-circle-exclamation" style="flex-shrink: 0;"></i>
                                <span>Melebihi batas anggaran sebesar Rp {{ number_format($budgetDiff, 0, ',', '.') }}</span>
                            </div>
                        @endif

                        <!-- Course List -->
                        <div style="margin-bottom: 24px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.78rem; font-weight: 800; color: var(--slate-600); text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 12px;">
                                <span>Daftar mata kuliah</span>
                                <span>{{ count($pkt['courses']) }} MK</span>
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 9px;">
                                @foreach($pkt['courses'] as $c)
                                    <div class="pkg-course-pill">
                                        <div style="min-width: 0;">
                                            <div style="font-size: 0.9rem; font-weight: 700; color: var(--slate-900); line-height: 1.3;">
                                                <span style="color: var(--maroon-800); font-weight: 800;">{{ $c['kode_mk'] }}</span> • {{ $c['nama_mk'] }}
                                            </div>
                                            <div style="font-size: 0.78rem; color: var(--slate-500); margin-top: 2px;">
                                                {{ $c['kategori'] }} @if(!empty($c['jadwal_default'])) • {{ $c['jadwal_default'] }} @endif
                                            </div>
                                        </div>
                                        <span class="badge" style="background: #F1F5F9; color: var(--slate-800); font-size: 0.78rem; font-weight: 800; padding: 5px 10px; flex-shrink: 0;">
                                            {{ $c['sks'] }} SKS
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('student.select-package') }}" method="POST">
                        @csrf
                        <input type="hidden" name="target_semester" value="{{ $targetSemester }}">
                        <input type="hidden" name="paket_code" value="{{ $codeKey }}">
                        <input type="hidden" name="target_sks" value="{{ $pkt['total_sks'] }}">
                        <input type="hidden" name="budget" value="{{ $budget }}">
                        @if($isFeatured)
                            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px 20px; font-size: 0.96rem; font-weight: 800; border-radius: 14px; box-shadow: 0 12px 24px -8px rgba(122, 27, 40, 0.45);">
                                Simpan paket A sebagai draf <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        @else
                            <button type="submit" class="btn btn-outline-primary" style="width: 100%; padding: 13px 20px; font-size: 0.95rem; font-weight: 800; border-radius: 14px;">
                                Simpan paket {{ $codeKey }} sebagai draf <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        @endif
                    </form>
                </article>
            @endforeach
        </div>

        <!-- ALGORITHMIC EXPLAINABILITY SHOWCASE BANNER -->
        <section class="ai-insight-showcase">
            <div style="position: relative; z-index: 2;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; padding-bottom: 18px; border-bottom: 1px solid rgba(255, 255, 255, 0.12);">
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <div style="width: 44px; height: 44px; border-radius: 13px; background: rgba(255, 255, 255, 0.14); border: 1px solid rgba(255, 255, 255, 0.24); display: grid; place-items: center; font-size: 1.15rem; color: #FFD9B8;">
                            <i class="fa-solid fa-lightbulb"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 1.2rem; font-weight: 800; color: #FFFFFF; letter-spacing: -0.02em;">
                                {{ $recommendationData['ai_reasoning']['headline'] }}
                            </h3>
                            <p style="font-size: 0.86rem; color: rgba(255, 255, 255, 0.78); margin-top: 2px;">
                                Skor rekomendasi: <strong style="color: #34D399;">{{ str_replace('.', ',', (string) $recommendationData['ai_reasoning']['confidence_score']) }}%</strong>
                            </p>
                        </div>
                    </div>
                    <span style="background: rgba(255, 217, 184, 0.16); color: #FFD9B8; border: 1px solid rgba(255, 217, 184, 0.3); padding: 6px 14px; border-radius: 999px; font-size: 0.78rem; font-weight: 800;">
                        {{ $recommendationData['ai_reasoning']['tag'] }}
                    </span>
                </div>

                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;">
                    @foreach($recommendationData['ai_reasoning']['points'] as $pt)
                        <div style="background: rgba(255, 255, 255, 0.06); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 16px; padding: 18px 20px;">
                            <div style="display: flex; align-items: center; gap: 9px; font-size: 0.96rem; font-weight: 800; color: #FFFFFF; margin-bottom: 8px;">
                                <span style="width: 24px; height: 24px; border-radius: 8px; background: rgba(52, 211, 153, 0.2); color: #34D399; display: inline-grid; place-items: center; font-size: 0.75rem;">
                                    <i class="fa-solid fa-check"></i>
                                </span>
                                {{ $pt['title'] }}
                            </div>
                            <p style="font-size: 0.86rem; color: rgba(255, 255, 255, 0.8); line-height: 1.65;">
                                {{ $pt['content'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @else
            <div class="bento-card" style="padding: 44px 32px; text-align: center;">
                <div style="width: 56px; height: 56px; border-radius: 16px; background: var(--maroon-50); color: var(--maroon-800); border: 1px solid var(--maroon-100); display: inline-grid; place-items: center; font-size: 1.35rem; margin-bottom: 14px;">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                </div>
                <h2 style="font-size: 1.25rem; font-weight: 800; color: var(--slate-900);">
                    Belum Ada Paket KRS yang Ditampilkan
                </h2>
                <p style="font-size: 0.92rem; color: var(--slate-600); max-width: 560px; margin: 8px auto 0 auto; line-height: 1.6;">
                    Pilih mode rekomendasi di atas (<strong>Berdasarkan Target &amp; Anggaran</strong> atau <strong>Rekomendasi AI</strong>), atur preferensi Anda, lalu tekan tombol buat rekomendasi untuk melihat 3 pilihan paket mata kuliah.
                </p>
            </div>
        @endif

    </div>
</div>

<script>
    function updateSksDisplay(val) {
        document.getElementById('sksValDisplay').innerText = val;
    }

    function switchGeneratorMode(mode, btn) {
        const formPanel = document.getElementById('modePanelForm');
        const aiPanel = document.getElementById('modePanelAi');
        if (formPanel) { formPanel.style.display = mode === 'form' ? 'block' : 'none'; }
        if (aiPanel) { aiPanel.style.display = mode === 'ai' ? 'block' : 'none'; }

        btn.closest('.segmented-tabs')?.querySelectorAll('.segmented-tab-btn').forEach(function (el) {
            el.classList.remove('active');
        });
        btn.classList.add('active');
    }

    function generatePaketRealtime(selectedMode) {
        const mode = selectedMode || 'form';
        const semester = document.getElementById('targetSemester').value;
        const sks = document.getElementById('sksRange').value;
        const budget = document.getElementById('budgetInput').value;
        const focus = document.getElementById('focusPreferenceInput')?.value || '';

        const baseUrl = document.getElementById('studentGeneratorRoot')?.dataset.generatorUrl || '/student/generator';

        window.location.href = `${baseUrl}?generate=1&mode=${mode}&target_semester=${semester}&target_sks=${sks}&budget=${budget}&focus_preference=${encodeURIComponent(focus)}`;
    }
</script>
@endsection
