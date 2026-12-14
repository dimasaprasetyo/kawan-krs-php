<!DOCTYPE html>
<html lang="id" data-font-size="normal" data-contrast="standard" data-density="comfortable">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'KawanKRS Portal Administrasi' }}</title>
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

<div class="admin-layout-wrapper">
    <!-- MODERN OBSIDIAN-CRIMSON SAAS SIDEBAR -->
    <aside class="admin-sidebar">
        <div>
            <div class="admin-sidebar-header">
                <div class="admin-brand-mark">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <h2 style="font-size: 1.05rem; font-weight: 800; line-height: 1.1; letter-spacing: -0.02em;">KawanKRS</h2>
                    <span style="font-size: 0.72rem; font-weight: 600; color: rgba(255,255,255,0.62); display: block; margin-top: 3px;">
                        {{ Auth::user()->isSuperAdmin() ? 'Panel Super Admin' : 'Panel Admin Akademik' }}
                    </span>
                </div>
            </div>

            <nav class="admin-sidebar-nav">
                @if(Auth::user()->isSuperAdmin())
                    <div class="admin-nav-section-label">Menu Utama</div>
                    <a href="{{ route('superadmin.dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-house"></i>
                        <span>Beranda</span>
                    </a>

                    <div class="admin-nav-section-label">Pengguna &amp; Keamanan</div>
                    <a href="{{ route('superadmin.user-management') }}" class="sidebar-nav-item {{ request()->routeIs('superadmin.user-management*') ? 'active' : '' }}">
                        <i class="fa-solid fa-users-gear"></i>
                        <span>Manajemen Pengguna</span>
                    </a>
                    <a href="{{ route('superadmin.audit-logs') }}" class="sidebar-nav-item {{ request()->routeIs('superadmin.audit-logs*') ? 'active' : '' }}">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Log Aktivitas</span>
                    </a>
                @else
                    <div class="admin-nav-section-label">Menu Utama</div>
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-house"></i>
                        <span>Beranda</span>
                    </a>

                    <div class="admin-nav-section-label">Kurikulum &amp; Biaya</div>
                    <a href="{{ route('admin.mata-kuliah') }}" class="sidebar-nav-item {{ request()->routeIs('admin.mata-kuliah*') ? 'active' : '' }}">
                        <i class="fa-solid fa-book-open"></i>
                        <span>Mata Kuliah</span>
                    </a>
                    <a href="{{ route('admin.biaya-semester') }}" class="sidebar-nav-item {{ request()->routeIs('admin.biaya-semester*') ? 'active' : '' }}">
                        <i class="fa-solid fa-coins"></i>
                        <span>Biaya Semester</span>
                    </a>

                    <div class="admin-nav-section-label">Pengguna</div>
                    <a href="{{ route('admin.user-management') }}" class="sidebar-nav-item {{ request()->routeIs('admin.user-management*') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-gear"></i>
                        <span>Manajemen Pengguna</span>
                    </a>
                @endif
            </nav>
        </div>

        <div style="padding-top: 16px; border-top: 1px solid rgba(255, 255, 255, 0.08);">
            <button type="button" class="sidebar-setting-btn" onclick="openDisplaySettings()" title="Pengaturan Tampilan & Ukuran Teks">
                <i class="fa-solid fa-sliders"></i>
                <span>Setting</span>
            </button>
        </div>
    </aside>

    <!-- MAIN RIGHT WORKSPACE -->
    <div class="admin-main-content">
        <!-- STICKY FROSTED TOPBAR -->
        <header class="admin-topbar">
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <span style="font-size: 0.78rem; font-weight: 700; color: var(--slate-400); text-transform: uppercase; letter-spacing: 0.05em;">
                    {{ Auth::user()->isSuperAdmin() ? 'Super Admin' : 'Admin Akademik' }}
                </span>
                <span style="color: var(--slate-300);">/</span>
                <span style="font-size: 0.9rem; font-weight: 700; color: var(--slate-800);">
                    @if(request()->routeIs('*.dashboard'))
                        Beranda
                    @elseif(request()->routeIs('*.user-management*'))
                        Manajemen Pengguna
                    @elseif(request()->routeIs('superadmin.audit-logs*'))
                        Log Aktivitas
                    @elseif(request()->routeIs('admin.mata-kuliah*'))
                        Mata Kuliah
                    @elseif(request()->routeIs('admin.biaya-semester*'))
                        Biaya Semester
                    @else
                        Portal Administrasi
                    @endif
                </span>
            </div>

            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="display: flex; align-items: center; gap: 10px; padding: 4px 10px 4px 5px; background: #FFFFFF; border: 1px solid #E5E7EB; border-radius: 999px;">
                    <div class="avatar-img" style="width: 32px; height: 32px; font-size: 0.8rem; background: linear-gradient(135deg, #942030 0%, #5A111E 100%); color: #FFFFFF;">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div style="display: flex; flex-direction: column;">
                        <span style="font-size: 0.82rem; font-weight: 700; color: var(--slate-900); line-height: 1.2;">
                            {{ Auth::user()->name }}
                        </span>
                        <span style="font-size: 0.7rem; color: var(--slate-500); font-weight: 600;">
                            {{ Auth::user()->isSuperAdmin() ? 'Super Administrator' : 'Admin Akademik' }}
                        </span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" style="margin-left: 4px;" data-logout-form>
                        @csrf
                        <button type="submit" title="Keluar" style="background: #F8FAFC; border: 1px solid #E2E8F0; width: 28px; height: 28px; border-radius: 999px; display: grid; place-items: center; cursor: pointer; color: var(--slate-600);">
                            <i class="fa-solid fa-right-from-bracket" style="font-size: 0.74rem;"></i>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- FLASH NOTIFICATION -->
        @if(session('success'))
            <div style="margin: 18px 32px 0 32px;">
                <div style="background: var(--emerald-50); border: 1px solid var(--emerald-500); color: var(--emerald-600); padding: 12px 18px; border-radius: 12px; display: flex; align-items: center; gap: 10px; font-size: 0.86rem; font-weight: 600;">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div style="margin: 18px 32px 0 32px;">
                <div style="background: #FEF2F2; border: 1px solid #DC2626; color: #DC2626; padding: 12px 18px; border-radius: 12px; font-size: 0.86rem;">
                    @foreach($errors->all() as $err)
                        <div>• {{ $err }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <div style="padding: 28px 32px 52px 32px;">
            @yield('content')
        </div>
    </div>
</div>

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
