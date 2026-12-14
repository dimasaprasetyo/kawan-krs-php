<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Http\Resources\System\AuditLogResource;
use App\Models\System\AuditLog;
use App\Services\System\AuditLog\GetAuditLogService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function apiIndex(Request $request): AnonymousResourceCollection
    {
        $result = app(GetAuditLogService::class)->execute([
            'search' => $request->get('search'),
            'category' => $request->get('kategori'),
            'status' => $request->get('status'),
            'time_range' => $request->get('waktu'),
            'paginate' => 10,
        ]);

        return AuditLogResource::collection($result['data']);
    }

    public function index(Request $request): View
    {
        $superAdmin = Auth::user();
        $search = $request->get('search');
        $kategoriFilter = $request->get('kategori');
        $statusFilter = $request->get('status');
        $waktuFilter = $request->get('waktu');

        $result = app(GetAuditLogService::class)->execute([
            'search' => $search,
            'category' => $kategoriFilter,
            'status' => $statusFilter,
            'time_range' => $waktuFilter,
            'paginate' => 10,
        ]);

        $logs = $result['data'];
        $totalLogs = AuditLog::count();

        return view('superadmin.audit_logs', compact(
            'superAdmin',
            'logs',
            'totalLogs',
            'search',
            'kategoriFilter',
            'statusFilter',
            'waktuFilter'
        ));
    }
}
