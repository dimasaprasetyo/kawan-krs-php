<!DOCTYPE html>
<html lang="id" data-font-size="normal" data-contrast="standard" data-density="comfortable">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'KawanKRS - Sistem Perencanaan Rencana Studi' }}</title>
    <script>
        try {
            const p = JSON.parse(localStorage.getItem('kawankrs_display_prefs') || '{}');
            if (p.fontSize) document.documentElement.setAttribute('data-font-size', p.fontSize);
            if (p.contrast) document.documentElement.setAttribute('data-contrast', p.contrast);
            if (p.density) document.documentElement.setAttribute('data-density', p.density);
        } catch (e) {}
    </script>
    <link rel="stylesheet" href="{{ asset('css/kawankrs.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

    <!-- FLAGSHIP CONSUMER TOPBAR -->
    <header class="consumer-topbar">
        <div class="consumer-topbar-inner">
            <a href="{{ Auth::check() && Auth::user()->isDosen() ? route('dosen.dashboard') : route('mahasiswa.dashboard') }}" class="brand-wrapper" style="gap: 14px;">
                <div class="consumer-brand-mark">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div class="brand-title-group">
                    <h1 style="font-size: 1.18rem; font-weight: 800; letter-spacing: -0.03em; color: var(--slate-900);">KawanKRS</h1>
                    <div style="font-size: 0.78rem; color: var(--slate-600); font-weight: 500; margin-top: 1px;">
                        S1 PJJ Informatika • Telkom University
                    </div>
                </div>
            </a>

            <div class="navbar-right" style="gap: 12px;">
                <!-- User Profile Dropdown (Setting & Keluar) -->
                <div class="action-dropdown">
                    <button type="button" class="consumer-user-pill" onclick="toggleActionDropdown(this)" style="cursor: pointer;">
                        <div class="avatar-img" style="border-radius: 999px; background: linear-gradient(135deg, #FCE8EA 0%, #FFF5F6 100%); border: 1px solid var(--maroon-100);">
                            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <div style="display: flex; flex-direction: column; text-align: left;">
                            <span style="font-size: 0.86rem; font-weight: 800; color: var(--slate-900); line-height: 1.2;">
                                {{ Auth::user()->name ?? 'Pengguna' }}
                            </span>
                            <span style="font-size: 0.75rem; color: var(--slate-600); font-weight: 500;">
                                {{ Auth::user()->isDosen() ? 'Dosen Pembimbing' : 'NIM ' . (Auth::user()->identifier ?? '-') }}
                            </span>
                        </div>
                        <i class="fa-solid fa-chevron-down" style="font-size: 0.72rem; color: var(--slate-400); margin-left: 4px;"></i>
                    </button>

                    <div class="action-dropdown-menu" style="min-width: 190px;">
                        <button type="button" class="action-dropdown-item" onclick="openDisplaySettings()">
                            <i class="fa-solid fa-sliders"></i>
                            <span>Setting</span>
                        </button>
                        <form action="{{ route('logout') }}" method="POST" data-logout-form>
                            @csrf
                            <button type="submit" class="action-dropdown-item danger">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- FLASH MESSAGES -->
    @if(session('success'))
        <div style="max-width: 1720px; margin: 16px auto 0 auto; padding: 0 clamp(24px, 3.5vw, 56px);">
            <div style="background: var(--emerald-50); border: 1px solid var(--emerald-500); color: var(--emerald-600); padding: 12px 18px; border-radius: 14px; display: flex; align-items: center; gap: 10px; font-size: 0.9rem; font-weight: 600;">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div style="max-width: 1720px; margin: 16px auto 0 auto; padding: 0 clamp(24px, 3.5vw, 56px);">
            <div style="background: #FEF2F2; border: 1px solid #DC2626; color: #991B1B; padding: 12px 18px; border-radius: 14px; display: flex; align-items: center; gap: 10px; font-size: 0.9rem; font-weight: 600;">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>
                    @foreach($errors->all() as $err)
                        <div>{{ $err }}</div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- MAIN CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer style="border-top: 1px solid rgba(15, 23, 42, 0.08); background: #FFFFFF; padding: 20px clamp(24px, 3.5vw, 56px);">
        <div style="max-width: 1720px; margin: 0 auto; font-size: 0.85rem; color: var(--slate-600); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="width: 8px; height: 8px; border-radius: 50%; background: var(--emerald-500); display: inline-block;"></span>
                <span><strong>KawanKRS</strong> • Portal Perencanaan Studi S1 PJJ Informatika — Telkom University</span>
            </div>
            <div style="font-weight: 600; color: var(--slate-500);">Tahun Akademik 2024/2025</div>
        </div>
    </footer>

    @include('partials.display_settings_modal')

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/kawankrs-ui.js') }}"></script>
    <script>
        window.toggleActionDropdown = function (trigger) {
            const parent = trigger.closest('.action-dropdown');
            if (!parent) { return; }
            const wasOpen = parent.classList.contains('open');
            document.querySelectorAll('.action-dropdown.open').forEach(function (el) { el.classList.remove('open'); });
            if (!wasOpen) { parent.classList.add('open'); }
        };
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.action-dropdown')) {
                document.querySelectorAll('.action-dropdown.open').forEach(function (el) { el.classList.remove('open'); });
            }
        });
        document.querySelectorAll('form[data-logout-form]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                window.kwConfirm({
                    title: 'Konfirmasi Keluar',
                    text: 'Apakah Anda yakin akan keluar dari akun ini?',
                    confirmText: 'Ya, Keluar',
                    icon: 'question',
                    onConfirm: function () { form.submit(); }
                });
            });
        });
    </script>
    @if(session('success'))
    <div id="flash-success-toast" data-message="{{ session('success') }}" style="display: none;"></div>
    <script>
        (function () {
            const el = document.getElementById('flash-success-toast');
            if (el && window.Swal) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: el.dataset.message,
                    showConfirmButton: false,
                    timer: 3200,
                    timerProgressBar: true
                });
            }
        })();
    </script>
    @endif
    @stack('scripts')
</body>
</html>
