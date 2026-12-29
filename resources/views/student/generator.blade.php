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

            <div class="flagship-glass-panel generator-hero-summary">
                <div class="generator-hero-metrics">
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
                <div style="margin-top: 16px; padding-top: 12px; border-top: 1px solid rgba(255,255,255,0.16); display: flex; flex-wrap: wrap; justify-content: space-between; font-size: 0.83rem; opacity: 0.88;">
                    <span><strong>{{ str_replace('.', ',', (string) $persenKurikulum) }}%</strong> dari target SKS lulus</span>
                    <span>Semester tujuan: <strong>{{ $targetSemester }}</strong></span>
                </div>
            </div>
        </div>
    </section>

    <div class="flagship-body" style="margin-top: -50px;">
        <div class="studio-config-card">
            <div class="generator-toolbar">
                <div class="segmented-tabs">
                    <button type="button" class="segmented-tab-btn {{ ($mode ?? 'form') === 'form' ? 'active' : '' }}" onclick="switchGeneratorMode('form', this)" aria-controls="modePanelForm" aria-pressed="{{ ($mode ?? 'form') === 'form' ? 'true' : 'false' }}">
                        Target SKS dan anggaran
                    </button>
                    <button type="button" class="segmented-tab-btn {{ ($mode ?? 'form') === 'ai' ? 'active' : '' }}" onclick="switchGeneratorMode('ai', this)" aria-controls="modePanelAi" aria-pressed="{{ ($mode ?? 'form') === 'ai' ? 'true' : 'false' }}">
                        Rekomendasi AI
                    </button>
                </div>

                <div class="generator-semester">
                    <label for="targetSemester" class="form-label">Semester tujuan:</label>
                    <select id="targetSemester" class="form-control">
                        <option value="8" {{ $targetSemester == 8 ? 'selected' : '' }}>Semester 8 (Genap 2024/2025)</option>
                        <option value="7" {{ $targetSemester == 7 ? 'selected' : '' }}>Semester 7 (Ganjil 2024/2025)</option>
                    </select>
                </div>
            </div>

            <div id="modePanelForm" @if(($mode ?? 'form') !== 'form') hidden @endif>
                <div class="generator-fields">
                    <div>
                        <div class="generator-field-heading">
                            <label for="sksRange" class="form-label">Target SKS</label>
                            <strong><span id="sksValDisplay">{{ $targetSks }}</span> / 24 SKS</strong>
                        </div>
                        <input type="range" id="sksRange" min="12" max="24" step="1" value="{{ $targetSks }}" oninput="updateSksDisplay(this.value)">
                        <div class="generator-range-scale">
                            <span>12 SKS</span>
                            <span>18 SKS</span>
                            <span>24 SKS</span>
                        </div>
                    </div>

                    <div>
                        <div class="generator-field-heading">
                            <label for="budgetInput" class="form-label">Batas anggaran kuliah</label>
                            <span>Rp{{ number_format($tarifSksAktif, 0, ',', '.') }} per SKS</span>
                        </div>
                        <div class="generator-budget">
                            <span>Rp</span>
                            <input type="number" id="budgetInput" class="form-control" value="{{ (int) $budget }}" step="250000">
                        </div>
                        <p class="generator-help">
                            Estimasi biaya {{ $targetSks }} SKS: <strong>Rp{{ number_format($targetSks * $tarifSksAktif, 0, ',', '.') }}</strong>
                        </p>
                    </div>

                    <button type="button" class="btn btn-primary" onclick="generatePaketRealtime('form')">Buat rekomendasi</button>
                </div>
            </div>

            <div id="modePanelAi" @if(($mode ?? 'form') !== 'ai') hidden @endif>
                <div class="generator-fields generator-fields-ai">
                    <div>
                        <label for="focusPreferenceInput" class="form-label">Tujuan, minat karier, atau kendala studi</label>
                        <textarea id="focusPreferenceInput" class="form-control" rows="2" placeholder="Contoh: Saya ingin fokus pada AI dan machine learning, bekerja paruh waktu di pagi hari, dan lulus tepat waktu. Anggaran saya Rp7,5 juta.">{{ $focusPreference ?? '' }}</textarea>
                        <p class="generator-help">
                            AI menggunakan IPK, jumlah SKS lulus, mata kuliah yang lolos pemeriksaan prasyarat, dan preferensi Anda.
                        </p>
                    </div>
                    <button type="button" class="btn btn-primary" onclick="generatePaketRealtime('ai')">Buat rekomendasi AI</button>
                </div>
            </div>
        </div>

        @if(!empty($hasGenerated) && !empty($recommendationData))
        <!-- STEP 2: FLAGSHIP TIER SHOWCASE HEADER -->
        @php
            $allExceedBudget = collect($recommendationData['packages'])->every(fn ($p) => ! ($p['is_within_budget'] ?? true));
            $tarifPerSksActual = (float) ($recommendationData['tarif_per_sks'] ?? 375000);
            $maxAffordableSks = ($tarifPerSksActual > 0 && (float) $budget > 0) ? (int) floor((float) $budget / $tarifPerSksActual) : 0;
        @endphp

        @if($allExceedBudget)
            <div role="alert" style="display: flex; align-items: flex-start; gap: 12px; padding: 14px 18px; margin-bottom: 18px; border-radius: 14px; background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; font-size: 0.9rem; line-height: 1.5;">
                <i class="fa-solid fa-triangle-exclamation" style="margin-top: 3px; flex-shrink: 0;"></i>
                <div>
                    <strong>Estimasi biaya seluruh paket melebihi batas anggaran Anda (Rp {{ number_format((float) $budget, 0, ',', '.') }}).</strong>
                    Pertimbangkan menambah batas anggaran atau mengurangi target SKS sebelum menyimpan paket sebagai draf.
                </div>
            </div>
        @elseif($maxAffordableSks > 0 && $maxAffordableSks < (int) $targetSks)
            <div role="status" style="display: flex; align-items: flex-start; gap: 12px; padding: 14px 18px; margin-bottom: 18px; border-radius: 14px; background: #FFFBEB; border: 1px solid #FDE68A; color: #92400E; font-size: 0.9rem; line-height: 1.5;">
                <i class="fa-solid fa-circle-info" style="margin-top: 3px; flex-shrink: 0;"></i>
                <div>
                    <strong>Batas anggaran Rp {{ number_format((float) $budget, 0, ',', '.') }} hanya mencukupi hingga {{ $maxAffordableSks }} SKS</strong>
                    (di bawah target {{ $targetSks }} SKS dengan tarif Rp {{ number_format($tarifPerSksActual, 0, ',', '.') }}/SKS). Paket di bawah otomatis disesuaikan agar tetap masuk anggaran Anda.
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

        <div class="pkg-showcase-grid">
            @foreach(['A', 'B', 'C'] as $codeKey)
                @php
                    $pkt = $recommendationData['packages'][$codeKey];
                    $isFeatured = $codeKey === 'A';
                @endphp
                <article class="pkg-tier-card {{ $isFeatured ? 'featured' : '' }}">
                    <header class="pkg-heading">
                        <div class="pkg-labels">
                            <span>Paket {{ $codeKey }}</span>
                            @if($isFeatured)
                                <span class="pkg-spotlight-ribbon">{{ $pkt['badge'] }}</span>
                            @else
                                <span>Alternatif {{ $codeKey }}</span>
                            @endif
                        </div>
                        <h3>{{ trans('ui.package_title', [], 'id')[$pkt['title']] ?? $pkt['title'] }}</h3>
                        <p>{{ $pkt['description'] }}</p>
                    </header>

                    <dl class="pkg-metrics-strip">
                        <div>
                            <dt>Beban studi</dt>
                            <dd>{{ $pkt['total_sks'] }} SKS</dd>
                        </div>
                        <div>
                            <dt>Estimasi biaya</dt>
                            <dd>Rp{{ number_format($pkt['total_biaya'] / 1000000, 2, ',', '.') }} juta</dd>
                        </div>
                        <div>
                            <dt>Proyeksi lulus</dt>
                            <dd>{{ $pkt['proyeksi_lulus'] }}</dd>
                        </div>
                    </dl>

                    @if(!($pkt['is_within_budget'] ?? true))
                        @php
                            $budgetDiff = max(0, (float) $pkt['total_biaya'] - (float) $budget);
                        @endphp
                        <div style="display: flex; align-items: center; gap: 8px; padding: 9px 12px; margin-bottom: 18px; border-radius: 10px; background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; font-size: 0.8rem; font-weight: 600;">
                            <i class="fa-solid fa-circle-exclamation" style="flex-shrink: 0;"></i>
                            <span>Melebihi batas anggaran sebesar Rp {{ number_format($budgetDiff, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <div>
                        <div class="pkg-course-heading">
                            <h4>Daftar mata kuliah</h4>
                            <span>{{ count($pkt['courses']) }} MK</span>
                        </div>
                        <ul class="pkg-course-list" role="list">
                            @foreach($pkt['courses'] as $c)
                                <li class="pkg-course-row">
                                    <div>
                                        <strong>{{ $c['nama_mk'] }}</strong>
                                        <p>{{ $c['kode_mk'] }} • {{ $c['kategori'] }} @if(!empty($c['jadwal_default'])) • {{ $c['jadwal_default'] }} @endif</p>
                                    </div>
                                    <span>{{ $c['sks'] }} SKS</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <form action="{{ route('student.select-package') }}" method="POST">
                        @csrf
                        <input type="hidden" name="recommendation_id" value="{{ $recommendationId }}">
                        <input type="hidden" name="paket_code" value="{{ $codeKey }}">
                        <button type="submit" class="btn {{ $isFeatured ? 'btn-primary' : 'btn-outline' }}">
                            Simpan paket {{ $codeKey }} sebagai draf
                        </button>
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

                <div class="ai-insight-grid">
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
            <section class="bento-card generator-empty" aria-labelledby="generator-empty-heading">
                <h2 id="generator-empty-heading">Belum ada rekomendasi KRS</h2>
                <p>Atur pilihan di atas, lalu buat rekomendasi untuk melihat tiga paket KRS.</p>
            </section>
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
        if (formPanel) { formPanel.hidden = mode !== 'form'; }
        if (aiPanel) { aiPanel.hidden = mode !== 'ai'; }

        btn.closest('.segmented-tabs')?.querySelectorAll('.segmented-tab-btn').forEach(function (el) {
            const isActive = el === btn;
            el.classList.toggle('active', isActive);
            el.setAttribute('aria-pressed', String(isActive));
        });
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
