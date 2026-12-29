<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\StoreUserRequest;
use App\Http\Requests\System\DashboardFilterRequest;
use App\Http\Resources\Auth\UserResource;
use App\Http\Resources\System\DashboardResource;
use App\Models\Auth\Role;
use App\Models\Auth\User;
use App\Models\Master\Faculty;
use App\Services\AuditLogService;
use App\Services\Auth\CreateUserService;
use App\Services\Auth\RemoveUserService;
use App\Services\System\Dashboard\GetAdminDashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(DashboardFilterRequest $request): View
    {
        /** @var User $admin */
        $admin = Auth::user();

        $dashboard = app(GetAdminDashboardService::class)->execute([
            'year' => $request->integer('year') ?: (int) date('Y'),
        ])['data'];

        return view('admin.dashboard', [
            'admin' => $admin,
            'dashboard' => $dashboard,
        ]);
    }

    public function dashboardApi(DashboardFilterRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $dashboard = app(GetAdminDashboardService::class)->execute([
            'year' => (int) ($validated['year'] ?? date('Y')),
        ])['data'];

        return response()->json([
            'status' => 'success',
            'data' => new DashboardResource($dashboard),
        ]);
    }

    public function apiUsers(Request $request): AnonymousResourceCollection
    {
        $query = User::query()->orderByDesc('created_at');

        if ($role = $request->get('role')) {
            $query->withRole($role);
        }

        return UserResource::collection($query->paginate(10));
    }

    public function userManagement(Request $request): View
    {
        /** @var User $admin */
        $admin = Auth::user();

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

        return view('admin.user_management', compact(
            'admin',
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

    public function storeUser(StoreUserRequest $request): RedirectResponse
    {
        /** @var User $actor */
        $actor = Auth::user();
        $validated = $request->validated();

        if ($validated['role'] === Role::CODE_SUPERADMIN && ! $actor->isSuperAdmin()) {
            AuditLogService::log(
                'Privilege Escalation Blocked',
                "Percobaan pembuatan akun super admin oleh {$actor->name} ({$actor->role}) ditolak.",
                'Failed',
                'security'
            );

            abort(403, 'Hanya super admin yang bisa membuat akun super admin.');
        }

        $result = app(CreateUserService::class)->execute([
            'full_name' => $validated['name'],
            'email' => $validated['email'],
            'identifier' => $validated['identifier'],
            'role_code' => $validated['role'],
            'cohort' => $validated['cohort'] ?? date('Y'),
            'advisor_id' => $validated['advisor_id'] ?? null,
            'password' => $validated['password'],
        ]);

        if ($result['response_code'] !== 200) {
            return back()->withErrors(['email' => is_string($result['message']) ? $result['message'] : 'Akun belum dibuat. Periksa data pengguna, lalu coba lagi.'])->withInput();
        }

        /** @var User $user */
        $user = $result['data'];

        AuditLogService::log(
            'Tambah Pengguna Sistem',
            "Pengguna {$user->name} ({$user->role}) berhasil ditambahkan oleh Admin.",
            'Success',
            'system'
        );

        return back()->with('success', "Akun {$user->name} sudah dibuat.");
    }

    public function destroyUser(int $id): RedirectResponse
    {
        /** @var User $actor */
        $actor = Auth::user();
        $user = User::findOrFail($id);

        if ($user->id === $actor->id) {
            AuditLogService::log(
                'Delete User Blocked',
                "Percobaan penghapusan akun sendiri oleh {$actor->name} ditolak.",
                'Failed',
                'security'
            );

            abort(403, 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->isSuperAdmin() && ! $actor->isSuperAdmin()) {
            AuditLogService::log(
                'Privilege Escalation Blocked',
                "Percobaan penghapusan akun super admin ({$user->name}) oleh {$actor->name} ({$actor->role}) ditolak.",
                'Failed',
                'security'
            );

            abort(403, 'Hanya super admin yang bisa menghapus akun super admin.');
        }

        $name = $user->name;
        app(RemoveUserService::class)->execute(['id' => $id]);

        AuditLogService::log(
            'Hapus Pengguna Sistem',
            "Pengguna {$name} dihapus dari sistem.",
            'Warning',
            'system'
        );

        return back()->with('success', "Akun {$name} sudah dihapus.");
    }
}
