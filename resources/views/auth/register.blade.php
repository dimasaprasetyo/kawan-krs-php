<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun KawanKRS — Pendaftaran Mahasiswa</title>
    <link rel="stylesheet" href="{{ asset('css/kawankrs.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kawankrs-auth.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

@php
    $hasStep1Error = $errors->has('full_name') || $errors->has('identifier') || $errors->has('faculty_id') || $errors->has('major_id') || $errors->has('phone_number');
    $hasStep2Error = $errors->has('email') || $errors->has('password');
    $startStep = ($hasStep2Error && ! $hasStep1Error) ? 1 : 0;
@endphp

<body>
    <div class="auth-stage">

        <!-- ============ SHOWCASE ============ -->
        <section class="auth-showcase">
            <div class="aurora" aria-hidden="true"><span></span><span></span><span></span></div>

            <div class="brand-lockup">
                <div style="display:flex;align-items:center;gap:12px;">
                    <div class="mark"><i class="fa-solid fa-graduation-cap"></i></div>
                    <div>
                        <div class="name">KawanKRS</div>
                        <div class="sub">Sistem Perencanaan Studi</div>
                    </div>
                </div>
                <span class="pill-chip">Pendaftaran Mahasiswa</span>
            </div>

            <div class="showcase-copy">
                <h1>Mulai langkah akademik <em>dalam dua menit.</em></h1>
                <p>Lengkapi profil akademik dan kredensial akun Anda untuk langsung terhubung dengan Dosen Pembimbing Akademik.</p>

                <div class="step-list">
                    <div class="step-item">
                        <div class="num">1</div>
                        <div><b>Profil &amp; Program Studi</b><span>Pilih fakultas, prodi, serta identitas NIM Anda</span></div>
                    </div>
                    <div class="step-item">
                        <div class="num">2</div>
                        <div><b>Catat riwayat nilai</b><span>Pantau grafik IPS dan sisa SKS kelulusan</span></div>
                    </div>
                    <div class="step-item">
                        <div class="num">3</div>
                        <div><b>Susun &amp; ajukan paket KRS</b><span>Dapatkan persetujuan langsung dari Dosen PA</span></div>
                    </div>
                </div>
            </div>

            <div class="showcase-foot">
                <span>Telkom University • Fakultas Teknik Informatika</span>
                <span>S1 PJJ Informatika</span>
            </div>
        </section>

        <!-- ============ FORM ============ -->
        <section class="auth-panel">
            <div class="panel-top">
                <span class="mobile-brand"><i class="fa-solid fa-graduation-cap"></i> KawanKRS</span>
            </div>

            <div class="panel-center">
                <div class="form-shell">
                    <div class="wizard-head">
                        <span id="wizardLabel">Langkah <b>1</b> dari 2</span>
                        <span>Khusus Mahasiswa</span>
                    </div>
                    <div class="wizard-bar" aria-hidden="true"><i class="done"></i><i></i></div>

                    <h2>Buat akun KawanKRS</h2>
                    <p class="lead">Lengkapi data profil mahasiswa dan akun login Anda.</p>

                    @if($errors->any())
                        <div class="alert-box" role="alert">
                            <i class="fa-solid fa-circle-exclamation" style="margin-top:2px;"></i>
                            <div>@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
                        </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST" id="registerWizard" data-auth-form data-start-step="{{ $startStep }}">
                        @csrf

                        <!-- STEP 1: PROFIL MAHASISWA (auth_user_details) -->
                        <div class="wizard-step active">
                            <div class="field {{ $errors->has('full_name') ? 'has-error' : '' }}">
                                <input type="text" id="fullName" name="full_name" placeholder=" " value="{{ old('full_name') }}" autocomplete="name" required>
                                <label for="fullName">Nama lengkap</label>
                                <i class="fa-regular fa-user f-icon"></i>
                            </div>

                            <div class="field-row">
                                <div class="field {{ $errors->has('identifier') ? 'has-error' : '' }}">
                                    <input type="text" id="nim" name="identifier" placeholder=" " value="{{ old('identifier') }}" inputmode="numeric" required>
                                    <label for="nim">NIM</label>
                                    <i class="fa-solid fa-hashtag f-icon"></i>
                                </div>

                                <div class="field {{ $errors->has('phone_number') ? 'has-error' : '' }}">
                                    <input type="tel" id="phone" name="phone_number" placeholder=" " value="{{ old('phone_number') }}" autocomplete="tel">
                                    <label for="phone">No. telepon (opsional)</label>
                                    <i class="fa-solid fa-phone f-icon"></i>
                                </div>
                            </div>

                            <div class="field {{ $errors->has('faculty_id') ? 'has-error' : '' }}">
                                <select id="facultyField" name="faculty_id" required>
                                    @foreach($faculties as $faculty)
                                        <option value="{{ $faculty->id }}" {{ (string) old('faculty_id', $faculty->code === 'FTI' ? $faculty->id : '') === (string) $faculty->id ? 'selected' : '' }}>
                                            {{ $faculty->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="facultyField">Fakultas</label>
                                <i class="fa-solid fa-building-columns f-icon"></i>
                                <i class="fa-solid fa-chevron-down f-chevron"></i>
                            </div>

                            <div class="field {{ $errors->has('major_id') ? 'has-error' : '' }}">
                                <select id="majorField" name="major_id" required>
                                    @foreach($majors as $major)
                                        <option value="{{ $major->id }}" data-faculty-id="{{ $major->faculty_id }}" {{ (string) old('major_id', $major->code === 'IF-PJJ' ? $major->id : '') === (string) $major->id ? 'selected' : '' }}>
                                            {{ $major->name }} ({{ $major->degree }})
                                        </option>
                                    @endforeach
                                </select>
                                <label for="majorField">Program studi</label>
                                <i class="fa-solid fa-graduation-cap f-icon"></i>
                                <i class="fa-solid fa-chevron-down f-chevron"></i>
                            </div>

                            <div class="wizard-actions">
                                <button type="button" class="btn-auth" data-next="1">
                                    <span>Lanjutkan ke Akun</span><i class="fa-solid fa-arrow-right arrow"></i>
                                </button>
                            </div>
                        </div>

                        <!-- STEP 2: KREDENSIAL LOGIN (auth_users) -->
                        <div class="wizard-step">
                            <div class="field {{ $errors->has('email') ? 'has-error' : '' }}">
                                <input type="email" id="regEmail" name="email" placeholder=" " value="{{ old('email') }}" autocomplete="email" required>
                                <label for="regEmail">Email akademik</label>
                                <i class="fa-regular fa-envelope f-icon"></i>
                            </div>

                            <div class="field {{ $errors->has('password') ? 'has-error' : '' }}">
                                <input type="password" id="regPassword" name="password" placeholder=" " minlength="8" autocomplete="new-password" required>
                                <label for="regPassword">Password (min. 8 karakter)</label>
                                <i class="fa-solid fa-lock f-icon"></i>
                                <button type="button" class="f-action" data-toggle-password="regPassword" aria-label="Tampilkan password"><i class="fa-regular fa-eye"></i></button>
                            </div>
                            <div class="strength" id="strengthMeter" data-level="0" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
                            <div class="strength-text" id="strengthText" aria-live="polite"></div>

                            <div class="field">
                                <input type="password" id="regPasswordConfirm" name="password_confirmation" placeholder=" " autocomplete="new-password" required>
                                <label for="regPasswordConfirm">Konfirmasi password</label>
                                <i class="fa-solid fa-shield-halved f-icon"></i>
                            </div>
                            <div class="match-hint" id="matchHint" aria-live="polite"></div>

                            <div class="terms">
                                <label class="switch">
                                    <input type="checkbox" id="agreeTerms" required>
                                    <span class="track"></span>
                                    <span>Saya menyetujui Ketentuan Layanan &amp; Kebijakan Privasi KawanKRS.</span>
                                </label>
                            </div>

                            <div class="wizard-actions">
                                <button type="button" class="btn-ghost" data-prev="0" aria-label="Kembali">
                                    <i class="fa-solid fa-arrow-left"></i>
                                </button>
                                <button type="submit" id="registerSubmitBtn" class="btn-auth" disabled>
                                    <span class="spinner" aria-hidden="true"></span>
                                    <span>Buat akun mahasiswa</span>
                                    <i class="fa-solid fa-arrow-right arrow"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="auth-switch-bottom">
                        <span>Sudah punya akun?</span>
                        <a href="{{ route('login') }}">Masuk</a>
                    </div>

                    <div class="trust-row">
                        <span><i class="fa-solid fa-shield-halved"></i>Koneksi aman</span>
                        <span><i class="fa-solid fa-lock"></i>Password terenkripsi</span>
                    </div>
                </div>
            </div>

            <div class="panel-foot">© 2026 KawanKRS • Sistem Perencanaan Rencana Studi</div>
        </section>
    </div>

    <script src="{{ asset('js/kawankrs-auth.js') }}"></script>
    <script src="{{ asset('js/kawankrs-ui.js') }}"></script>
</body>

</html>
