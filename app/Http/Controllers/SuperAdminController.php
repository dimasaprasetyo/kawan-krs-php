<?php

namespace App\Http\Controllers;

use App\Http\Requests\System\DashboardFilterRequest;
use App\Http\Resources\System\DashboardResource;
use App\Models\Auth\Role;
use App\Models\Auth\User;
use App\Models\Master\Faculty;
use App\Services\System\Dashboard\GetSuperAdminDashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SuperAdminController extends Controller
{
    public function dashboard(DashboardFilterRequest $request): View
    {
        /** @var User $superAdmin */
        $superAdmin = Auth::user();

        $dashboard = app(GetSuperAdminDashboardService::class)->execute([
            'year' => $request->integer('year') ?: (int) date('Y'),
        ])['data'];

        return view('superadmin.dashboard', [
            'superAdmin' => $superAdmin,
            'dashboard' => $dashboard,
        ]);
    }

    public function dashboardApi(DashboardFilterRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $dashboard = app(GetSuperAdminDashboardService::class)->execute([
            'year' => (int) ($validated['year'] ?? date('Y')),
        ])['data'];

        return response()->json([
            'status' => 'success',
            'data' => new DashboardResource($dashboard),
        ]);
    }

    public function userManagement(Request $request): View
    {
        /** @var User $superAdmin */
        $superAdmin = Auth::user();

        $search = $request->get('search');
        $roleFilter = $request->get('role');
        $fakultasFilter = $request->get('fakultas');
        $angkatanFilter = $roleFilter === Role::CODE_MAHASISWA ? $request->get('angkatan') : null;

        $query = User::query()->orderByDesc('created_at');

        if ($search) {
            $query->where(function ($q) use ($search): void {
                $q->where('email', 'like', "%{$search}%")
                    ->orWhereHas('userDetail', function ($dq) use ($search): void {
                        $dq->where('full_name', 'like', "%{$search}%")
                            ->orWhere('identifier', 'like', "%{$search}%");
                    });
            });
        }

        if ($roleFilter) {
            $query->withRole($roleFilter);
        }

        if ($fakultasFilter) {
            $query->whereHas('userDetail.faculty', fn ($q) => $q->where('name', $fakultasFilter));
        }

        if ($angkatanFilter) {
            $query->whereHas('studentProfile', fn ($q) => $q->where('cohort', (string) $angkatanFilter));
        }

        $users = $query->paginate(10)->withQueryString();
        $totalUsers = User::count();
        $roles = Role::orderBy('id')->get();
        $faculties = Faculty::orderBy('name')->get();
        $advisors = User::withRole(Role::CODE_DOSEN)->with('userDetail')->get();

        return view('superadmin.user_management', compact(
            'superAdmin',
            'users',
            'totalUsers',
            'roles',
            'faculties',
            'advisors',
            'search',
            'roleFilter',
            'fakultasFilter',
            'angkatanFilter'
        ));
    }
}
