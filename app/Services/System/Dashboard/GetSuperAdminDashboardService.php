<?php

namespace App\Services\System\Dashboard;

use App\Models\Auth\Role;
use App\Models\Auth\User;
use App\Models\System\AuditLog;
use App\Models\Transaction\StudyPlan;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Carbon;

class GetSuperAdminDashboardService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $currentYear = (int) date('Y');
        $year = ! empty($dto['year']) ? (int) $dto['year'] : $currentYear;

        $dosenCount = User::withRole(Role::CODE_DOSEN)->count();
        $mahasiswaCount = User::withRole(Role::CODE_MAHASISWA)->count();
        $adminCount = User::withRole([Role::CODE_ADMIN, Role::CODE_SUPERADMIN])->count();
        $totalStudyPlans = StudyPlan::count();

        $startOfYear = Carbon::create($year, 1, 1, 0, 0, 0)->timestamp;
        $endOfYear = Carbon::create($year, 12, 31, 23, 59, 59)->timestamp;

        $logsInYear = AuditLog::query()
            ->whereBetween('created_at', [$startOfYear, $endOfYear])
            ->get(['actor_role', 'created_at']);

        $mahasiswaMonthly = array_fill(0, 12, 0);
        $dosenMonthly = array_fill(0, 12, 0);
        $adminMonthly = array_fill(0, 12, 0);

        foreach ($logsInYear as $log) {
            $monthIndex = (int) Carbon::createFromTimestamp((int) $log->created_at)->format('n') - 1;
            $roleLabel = strtolower((string) $log->actor_role);

            if (str_contains($roleLabel, 'mahasiswa')) {
                $mahasiswaMonthly[$monthIndex]++;
            } elseif (str_contains($roleLabel, 'dosen')) {
                $dosenMonthly[$monthIndex]++;
            } else {
                $adminMonthly[$monthIndex]++;
            }
        }

        $minEpoch = AuditLog::min('created_at');
        $minYear = $minEpoch ? (int) Carbon::createFromTimestamp((int) $minEpoch)->format('Y') : $currentYear;
        $availableYears = range($currentYear, min($minYear, $currentYear));

        $recentLogs = AuditLog::orderByDesc('created_at')
            ->take(5)
            ->get()
            ->map(function (AuditLog $log): array {
                return [
                    'id' => $log->id,
                    'time_label' => $log->created_at_carbon->locale('id')->isoFormat('D MMMM YYYY [pukul] HH.mm [WIB]'),
                    'actor_name' => $log->actor_name,
                    'actor_role' => $log->actor_role,
                    'actor_initials' => strtoupper(substr((string) $log->actor_name, 0, 2)),
                    'action' => $log->action,
                    'details' => $log->details,
                    'status' => $log->status,
                ];
            })
            ->values()
            ->all();

        $this->results['data'] = [
            'year' => $year,
            'available_years' => $availableYears,
            'summary' => [
                'dosen_count' => $dosenCount,
                'mahasiswa_count' => $mahasiswaCount,
                'admin_count' => $adminCount,
                'total_study_plans' => $totalStudyPlans,
            ],
            'chart' => [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                'datasets' => [
                    'mahasiswa' => $mahasiswaMonthly,
                    'dosen' => $dosenMonthly,
                    'admin' => $adminMonthly,
                ],
            ],
            'recent_logs' => $recentLogs,
        ];

        $this->results['message'] = 'Data beranda super admin berhasil dimuat.';
    }
}
