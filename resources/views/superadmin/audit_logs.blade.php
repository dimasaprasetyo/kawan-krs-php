@extends('layouts.admin')

@section('content')
<div>
    <!-- PAGE HEADER -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 style="font-size: 1.75rem; font-weight: 800; color: var(--slate-900); letter-spacing: -0.025em;">
                Log aktivitas
            </h1>
            <p style="font-size: 0.92rem; color: var(--slate-600); margin-top: 4px;">
                Lihat catatan aktivitas pengguna dan perubahan data dalam sistem.
            </p>
        </div>

        <button type="button" class="btn btn-primary" onclick="window.print()">
            <i class="fa-solid fa-download"></i> Cetak log
        </button>
    </div>

    <!-- FILTER & SEARCH BAR -->
    <div class="card" style="padding: 16px 20px; margin-bottom: 20px;">
        <form method="GET" action="{{ route('superadmin.audit-logs') }}" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <div style="position: relative; flex: 1; min-width: 250px;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--slate-400);"></i>
                <input type="text" name="search" class="form-control" style="padding-left: 40px;" placeholder="Cari aktivitas, nama pengguna, atau rincian" value="{{ $search }}">
            </div>

            <select name="kategori" class="form-control" style="width: auto;" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                <option value="system" {{ $kategoriFilter === 'system' ? 'selected' : '' }}>Sistem</option>
                <option value="academic" {{ $kategoriFilter === 'academic' ? 'selected' : '' }}>Akademik</option>
                <option value="security" {{ $kategoriFilter === 'security' ? 'selected' : '' }}>Keamanan</option>
                <option value="database" {{ $kategoriFilter === 'database' ? 'selected' : '' }}>Basis data</option>
            </select>

            <select name="status" class="form-control" style="width: auto;" onchange="this.form.submit()">
                <option value="">Semua status</option>
                <option value="Success" {{ $statusFilter === 'Success' ? 'selected' : '' }}>Berhasil</option>
                <option value="Warning" {{ $statusFilter === 'Warning' ? 'selected' : '' }}>Peringatan</option>
                <option value="Failed" {{ $statusFilter === 'Failed' ? 'selected' : '' }}>Gagal</option>
            </select>

            <select name="waktu" class="form-control" style="width: auto;" onchange="this.form.submit()">
                <option value="" {{ empty($waktuFilter) ? 'selected' : '' }}>Semua waktu</option>
                <option value="today" {{ ($waktuFilter ?? '') === 'today' ? 'selected' : '' }}>Hari ini</option>
                <option value="7days" {{ ($waktuFilter ?? '') === '7days' ? 'selected' : '' }}>7 hari terakhir</option>
                <option value="30days" {{ ($waktuFilter ?? '') === '30days' ? 'selected' : '' }}>30 hari terakhir</option>
            </select>
        </form>
    </div>

    <!-- AUDIT LOGS TABLE CARD -->
    <div class="card" style="padding: 0; overflow: visible;">
        <table class="custom-table">
            <thead>
                <tr>
                    <th style="width: 210px;">Waktu</th>
                    <th style="width: 220px;">Pengguna atau sistem</th>
                    <th>Aktivitas</th>
                    <th style="text-align: right; width: 120px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td style="font-size: 12.5px; color: var(--slate-500); white-space: nowrap;">
                            <i class="fa-regular fa-clock" style="margin-right: 4px; color: var(--slate-400);"></i>
                            {{ $log->created_at_carbon->locale('id')->isoFormat('dddd, D MMMM YYYY [pukul] HH.mm') }} WIB
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 32px; height: 32px; border-radius: 50%; background: var(--maroon-100); color: var(--maroon-800); font-weight: 800; display: flex; align-items: center; justify-content: center; font-size: 11px;">
                                    {{ substr($log->actor_name, 0, 2) }}
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: var(--slate-900); font-size: 13px;">{{ $log->actor_name }}</div>
                                    <div style="font-size: 11px; color: var(--slate-500);">{{ trans('ui.role', [], 'id')[$log->actor_role] ?? $log->actor_role }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 700; color: var(--slate-900); font-size: 13.5px;">{{ trans('ui.audit_action', [], 'id')[$log->action] ?? $log->action }}</div>
                            <div style="font-size: 12px; color: var(--slate-500); margin-top: 2px;">{{ $log->details }}</div>
                        </td>
                        <td style="text-align: right;">
                            <span class="badge {{ $log->status === 'Success' ? 'badge-green' : ($log->status === 'Warning' ? 'badge-amber' : 'badge-red') }}" style="font-size: 11px; padding: 4px 10px;">
                                ● {{ trans('ui.audit_status', [], 'id')[$log->status] ?? $log->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 40px; color: var(--slate-400);">
                            Tidak ada aktivitas yang cocok. Coba kata kunci atau filter lain.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- FOOTER PAGINATION -->
        <div style="padding: 16px 24px; border-top: 1px solid var(--slate-100); display: flex; justify-content: space-between; align-items: center; font-size: 13px; color: var(--slate-500);">
            <div>
                Menampilkan {{ $logs->firstItem() ?? 0 }} sampai {{ $logs->lastItem() ?? 0 }} dari {{ $logs->total() }} aktivitas
            </div>
            <div>
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
