<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke KawanKRS</title>
    <link rel="stylesheet" href="{{ asset('css/kawankrs.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kawankrs-auth.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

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
                        <div class="sub">Perencanaan studi</div>
                    </div>
                </div>
                <span class="pill-chip">TA 2024/2025</span>
            </div>

            <div class="showcase-copy">
                <h1>Rencanakan <em>studi Anda</em></h1>
                <p>Susun KRS, pantau capaian SKS, dan baca arahan dosen pembimbing akademik (dosen PA).</p>

                <div class="preview-cluster" aria-hidden="true">
                    <div class="pv-card a">
                        <div class="pv-label">IPK</div>
                        <div class="pv-value">3,82 <small>/ 4,00</small></div>
                        <div class="pv-bar"><i></i></div>
                    </div>
                    <div class="pv-card b">
                        <div class="pv-row">
                            <div class="pv-ok"><i class="fa-solid fa-check"></i></div>
                            <div>
                                <div class="pv-label">Rencana studi</div>
                                <div style="font-weight:800;font-size:1rem;">Disetujui dosen PA</div>
                            </div>
                        </div>
                    </div>
                    <div class="pv-card c">
                        <div class="pv-label">Tren IPS</div>
                        <svg class="pv-spark" viewBox="0 0 240 64" width="100%" height="64" fill="none">
                            <path class="line" d="M4 50 C40 46 52 20 88 26 S140 44 168 22 S214 8 236 12" stroke="#fff" stroke-width="3" stroke-linecap="round" />
                        </svg>
                    </div>
                </div>

                <div class="feature-rotator">
                    <div class="slide"><strong>Pemeriksaan prasyarat</strong>Periksa kembali prasyarat sebelum mengajukan KRS.</div>
                    <div class="slide"><strong>Estimasi biaya</strong>Bandingkan biaya tiga paket KRS dengan anggaran Anda.</div>
                    <div class="slide"><strong>Bimbingan akademik</strong>Ajukan KRS dan baca arahan dosen PA.</div>
                </div>
                <div class="rotator-dots">
                    <button type="button" aria-label="Pemeriksaan prasyarat"></button>
                    <button type="button" aria-label="Estimasi biaya"></button>
                    <button type="button" aria-label="Bimbingan akademik"></button>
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
                    <h2>Masuk ke KawanKRS</h2>
                    <p class="lead">Gunakan email akademik dan kata sandi Anda.</p>

                    @if(app()->isLocal())
                        <div class="quick-box">
                            <div class="qh"><span>Isi akun contoh</span><span>Hanya di lingkungan lokal</span></div>
                            <div class="quick-grid">
                                <button type="button" class="quick-chip" onclick="fillAccount('nadya.salsabila@kawankrs.ac.id','password123')"><i class="fa-solid fa-graduation-cap"></i>Mahasiswa</button>
                                <button type="button" class="quick-chip" onclick="fillAccount('wisnu.jatmiko@kawankrs.ac.id','password123')"><i class="fa-solid fa-chalkboard-user"></i>Dosen PA</button>
                                <button type="button" class="quick-chip" onclick="fillAccount('rina.marlina@univ.ac.id','password123')"><i class="fa-solid fa-shield-halved"></i>Admin akademik</button>
                                <button type="button" class="quick-chip" onclick="fillAccount('sarah.jenkins@kawankrs.ac.id','password123')"><i class="fa-solid fa-server"></i>Super admin</button>
                            </div>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert-box" role="alert">
                            <i class="fa-solid fa-circle-exclamation" style="margin-top:2px;"></i>
                            <div>@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST" data-auth-form>
                        @csrf
                        <div class="field {{ $errors->has('email') ? 'has-error' : '' }}">
                            <input type="email" id="emailField" name="email" placeholder=" " value="{{ old('email', app()->isLocal() ? 'nadya.salsabila@kawankrs.ac.id' : '') }}" autocomplete="username" required autofocus>
                            <label for="emailField">Email akademik</label>
                            <i class="fa-regular fa-envelope f-icon"></i>
                        </div>

                        <div class="field">
                            <input type="password" id="passwordField" name="password" placeholder=" " value="{{ app()->isLocal() ? 'password123' : '' }}" autocomplete="current-password" required>
                            <label for="passwordField">Kata sandi</label>
                            <i class="fa-solid fa-lock f-icon"></i>
                            <button type="button" class="f-action" data-toggle-password="passwordField" aria-label="Tampilkan kata sandi"><i class="fa-regular fa-eye"></i></button>
                        </div>
                        <div class="caps-warning" id="capsWarning"><i class="fa-solid fa-triangle-exclamation"></i> Caps Lock sedang aktif</div>

                        <div class="opt-row">
                            <label class="switch">
                                <input type="checkbox" name="remember" value="1">
                                <span class="track"></span> Ingat saya
                            </label>
                            <a href="#" class="link-strong">Lupa kata sandi?</a>
                        </div>

                        <button type="submit" class="btn-auth">
                            <span class="spinner" aria-hidden="true"></span>
                            <span>Masuk</span>
                            <i class="fa-solid fa-arrow-right arrow"></i>
                        </button>
                    </form>

                    <div class="auth-switch-bottom">
                        <span>Belum punya akun?</span>
                        <a href="{{ route('register') }}">Daftar</a>
                    </div>

                    <div class="trust-row">
                        <span><i class="fa-solid fa-shield-halved"></i>Koneksi aman</span>
                        <span><i class="fa-solid fa-lock"></i>Data terenkripsi</span>
                        <span><i class="fa-solid fa-user-check"></i>Akses berbasis peran</span>
                    </div>
                </div>
            </div>

            <div class="panel-foot">© 2026 KawanKRS • Perencanaan studi</div>
        </section>
    </div>

    <script src="{{ asset('js/kawankrs-auth.js') }}"></script>
</body>

</html>
