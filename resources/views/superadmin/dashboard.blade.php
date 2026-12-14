@extends('layouts.admin')

@section('content')
@php
    $summary = $dashboard['summary'];
    $recentLogs = $dashboard['recent_logs'];
    $availableYears = $dashboard['available_years'];
    $selectedYear = $dashboard['year'];
@endphp
<div id="superadminDashboardRoot"
     data-api-url="{{ route('api.superadmin.dashboard') }}"
     data-initial="{{ json_encode($dashboard) }}"
     data-log-labels="{{ json_encode(Illuminate\Support\Arr::only(trans('ui', [], 'id'), ['role', 'audit_action', 'audit_status'])) }}">

    <!-- PAGE HEADER -->
    <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
        <div>
            <h1 style="font-size: 1.75rem; font-weight: 800; color: var(--slate-900); letter-spacing: -0.025em;">
                Beranda
            </h1>
            <p style="font-size: 0.92rem; color: var(--slate-600); margin-top: 4px;">
                Lihat jumlah pengguna, aktivitas bulanan, dan log sistem.
            </p>
        </div>

        <button type="button" id="refreshDashboardBtn" class="btn btn-outline" style="background: #FFFFFF; border-radius: 10px;">
            <i class="fa-solid fa-arrows-rotate"></i> Muat ulang data
        </button>
    </div>

    <!-- 3 REAL DATA STAT CARDS -->
    <div class="stat-grid-3" style="margin-bottom: 28px;">
        <div class="stat-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div class="stat-card-title">Dosen PA</div>
                <div style="width: 36px; height: 36px; border-radius: 10px; background: #FEF2F2; color: #B91C1C; display: flex; align-items: center; justify-content: center; font-size: 15px;">
                    <i class="fa-solid fa-user-tie"></i>
                </div>
            </div>
            <div class="stat-card-val" id="statDosenCount">{{ number_format($summary['dosen_count'], 0, ',', '.') }}</div>
            <div class="stat-card-sub">Dosen PA yang terdaftar</div>
        </div>

        <div class="stat-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div class="stat-card-title">Mahasiswa</div>
                <div style="width: 36px; height: 36px; border-radius: 10px; background: var(--blue-100); color: var(--blue-600); display: flex; align-items: center; justify-content: center; font-size: 15px;">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
            </div>
            <div class="stat-card-val" id="statMahasiswaCount">{{ number_format($summary['mahasiswa_count'], 0, ',', '.') }}</div>
            <div class="stat-card-sub">Mahasiswa yang terdaftar</div>
        </div>

        <div class="stat-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div class="stat-card-title">Admin dan pengelola</div>
                <div style="width: 36px; height: 36px; border-radius: 10px; background: #FEF3C7; color: #D97706; display: flex; align-items: center; justify-content: center; font-size: 15px;">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
            </div>
            <div class="stat-card-val" id="statAdminCount">{{ number_format($summary['admin_count'], 0, ',', '.') }}</div>
            <div class="stat-card-sub">Admin akademik dan super admin</div>
        </div>
    </div>

    <!-- FULL-WIDTH ACTIVITY CHART (CHART.JS WITH X & Y AXES) -->
    <div class="card" style="margin-bottom: 28px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 20px;">
            <div>
                <h2 style="font-size: 1.08rem; font-weight: 800; color: var(--slate-900);">Aktivitas sistem bulanan</h2>
                <p style="font-size: 0.84rem; color: var(--slate-500); margin-top: 2px;">
                    Jumlah aktivitas per peran pengguna berdasarkan log sistem.
                </p>
            </div>
            <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
                <div style="display: flex; gap: 14px; font-size: 0.82rem; font-weight: 600; color: var(--slate-700);">
                    <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 9px; height: 9px; border-radius: 50%; background: #7A1B28;"></span> Mahasiswa</span>
                    <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 9px; height: 9px; border-radius: 50%; background: #2563EB;"></span> Dosen PA</span>
                    <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 9px; height: 9px; border-radius: 50%; background: #D97706;"></span> Admin</span>
                </div>
                <select id="superadminYearFilter" class="form-control" style="width: auto; padding: 7px 14px; font-size: 0.84rem; font-weight: 700;">
                    @foreach($availableYears as $yr)
                        <option value="{{ $yr }}" {{ (int) $selectedYear === (int) $yr ? 'selected' : '' }}>Tahun {{ $yr }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div style="position: relative; width: 100%; height: 320px;">
            <canvas id="superadminActivityChart" style="width: 100%; height: 100%;"></canvas>
        </div>
    </div>

    <!-- RECENT LOGS TABLE CARD -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
            <div>
                <h2 style="font-size: 1.08rem; font-weight: 800; color: var(--slate-900);">Log aktivitas terbaru</h2>
                <p style="font-size: 0.84rem; color: var(--slate-500); margin-top: 2px;">
                    Menampilkan hingga lima aktivitas terbaru.
                </p>
            </div>
            <a href="{{ route('superadmin.audit-logs') }}" style="font-size: 0.86rem; font-weight: 700; color: var(--maroon-800);">
                Lihat semua log <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna atau sistem</th>
                        <th>Aktivitas</th>
                        <th style="text-align: right;">Status</th>
                    </tr>
                </thead>
                <tbody id="superadminRecentLogsBody">
                    @forelse($recentLogs as $log)
                        @php
                            $badgeClass = $log['status'] === 'Success' ? 'badge-green' : ($log['status'] === 'Warning' ? 'badge-amber' : 'badge-red');
                        @endphp
                        <tr>
                            <td style="font-size: 0.82rem; color: var(--slate-500); white-space: nowrap;">
                                {{ $log['time_label'] }}
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 32px; height: 32px; border-radius: 50%; background: var(--maroon-100); color: var(--maroon-800); font-weight: 800; display: flex; align-items: center; justify-content: center; font-size: 0.74rem; flex-shrink: 0;">
                                        {{ $log['actor_initials'] }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; color: var(--slate-900);">{{ $log['actor_name'] }}</div>
                                        <div style="font-size: 0.76rem; color: var(--slate-500);">{{ trans('ui.role', [], 'id')[$log['actor_role']] ?? $log['actor_role'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 700; color: var(--slate-800);">{{ trans('ui.audit_action', [], 'id')[$log['action']] ?? $log['action'] }}</div>
                                <div style="font-size: 0.82rem; color: var(--slate-500);">{{ $log['details'] }}</div>
                            </td>
                            <td style="text-align: right;">
                                <span class="badge {{ $badgeClass }}">{{ trans('ui.audit_status', [], 'id')[$log['status']] ?? $log['status'] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 28px; color: var(--slate-500);">
                                Belum ada aktivitas yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const root = document.getElementById('superadminDashboardRoot');
        const canvas = document.getElementById('superadminActivityChart');
        const yearFilter = document.getElementById('superadminYearFilter');
        const refreshBtn = document.getElementById('refreshDashboardBtn');
        if (!root || !canvas || !window.Chart) { return; }

        const apiUrl = root.dataset.apiUrl;
        const initialData = JSON.parse(root.dataset.initial || '{}');
        const ctx = canvas.getContext('2d');

        const gradient = ctx.createLinearGradient(0, 0, 0, 280);
        gradient.addColorStop(0, 'rgba(122, 27, 40, 0.22)');
        gradient.addColorStop(1, 'rgba(122, 27, 40, 0.0)');

        const activityChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: initialData.chart?.labels || [],
                datasets: [
                    {
                        label: 'Mahasiswa',
                        data: initialData.chart?.datasets?.mahasiswa || [],
                        borderColor: '#7A1B28',
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.35,
                        borderWidth: 3,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Dosen PA',
                        data: initialData.chart?.datasets?.dosen || [],
                        borderColor: '#2563EB',
                        fill: false,
                        tension: 0.35,
                        borderWidth: 2.5,
                        pointRadius: 3.5,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Admin',
                        data: initialData.chart?.datasets?.admin || [],
                        borderColor: '#D97706',
                        fill: false,
                        tension: 0.35,
                        borderWidth: 2.5,
                        pointRadius: 3.5,
                        pointHoverRadius: 6
                    }
                ]
            },
            options: {
                locale: 'id-ID',
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return context.dataset.label + ': ' + context.parsed.y.toLocaleString('id-ID') + ' aktivitas';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Bulan',
                            color: '#475569',
                            font: { size: 12, weight: '700' }
                        },
                        grid: { display: false },
                        ticks: { color: '#475569', font: { size: 12, weight: '600' } }
                    },
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Jumlah aktivitas',
                            color: '#475569',
                            font: { size: 12, weight: '700' }
                        },
                        grid: { color: '#E2E8F0' },
                        ticks: {
                            color: '#475569',
                            precision: 0,
                            font: { size: 12, weight: '600' }
                        }
                    }
                }
            }
        });

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        const labels = JSON.parse(root.dataset.logLabels);

        function logLabel(group, value) {
            return Object.hasOwn(labels[group], value) ? labels[group][value] : value;
        }

        function renderLogs(logs) {
            const tbody = document.getElementById('superadminRecentLogsBody');
            if (!tbody) { return; }
            if (!logs || logs.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" style="text-align:center;padding:28px;color:var(--slate-500);">Belum ada aktivitas yang tercatat.</td></tr>';
                return;
            }
            tbody.innerHTML = logs.map(function (log) {
                const badgeClass = log.status === 'Success' ? 'badge-green' : (log.status === 'Warning' ? 'badge-amber' : 'badge-red');
                return `
                    <tr>
                        <td style="font-size:0.82rem;color:var(--slate-500);white-space:nowrap;">${escapeHtml(log.time_label)}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:32px;height:32px;border-radius:50%;background:var(--maroon-100);color:var(--maroon-800);font-weight:800;display:flex;align-items:center;justify-content:center;font-size:0.74rem;flex-shrink:0;">
                                    ${escapeHtml(log.actor_initials)}
                                </div>
                                <div>
                                    <div style="font-weight:700;color:var(--slate-900);">${escapeHtml(log.actor_name)}</div>
                                    <div style="font-size:0.76rem;color:var(--slate-500);">${escapeHtml(logLabel('role', log.actor_role))}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="font-weight:700;color:var(--slate-800);">${escapeHtml(logLabel('audit_action', log.action))}</div>
                            <div style="font-size:0.82rem;color:var(--slate-500);">${escapeHtml(log.details)}</div>
                        </td>
                        <td style="text-align:right;">
                            <span class="badge ${badgeClass}">${escapeHtml(logLabel('audit_status', log.status))}</span>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        async function fetchDashboardData() {
            const year = yearFilter ? yearFilter.value : new Date().getFullYear();
            if (refreshBtn) { refreshBtn.disabled = true; }
            try {
                const res = await fetch(`${apiUrl}?year=${encodeURIComponent(year)}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) { return; }
                const payload = await res.json();
                const data = payload.data;
                if (!data) { return; }

                document.getElementById('statDosenCount').textContent = Number(data.summary.dosen_count).toLocaleString('id-ID');
                document.getElementById('statMahasiswaCount').textContent = Number(data.summary.mahasiswa_count).toLocaleString('id-ID');
                document.getElementById('statAdminCount').textContent = Number(data.summary.admin_count).toLocaleString('id-ID');

                activityChart.data.labels = data.chart.labels;
                activityChart.data.datasets[0].data = data.chart.datasets.mahasiswa;
                activityChart.data.datasets[1].data = data.chart.datasets.dosen;
                activityChart.data.datasets[2].data = data.chart.datasets.admin;
                activityChart.update();

                renderLogs(data.recent_logs);
            } finally {
                if (refreshBtn) { refreshBtn.disabled = false; }
            }
        }

        if (yearFilter) { yearFilter.addEventListener('change', fetchDashboardData); }
        if (refreshBtn) { refreshBtn.addEventListener('click', fetchDashboardData); }
    });
</script>
@endpush
@endsection
