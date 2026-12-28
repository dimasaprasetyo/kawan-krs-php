<?php

namespace App\Services\System\Dashboard;

use App\Models\Auth\User;
use App\Models\Master\Course;
use App\Models\System\AuditLog;
use App\Models\Transaction\StudyPlan;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Carbon;

class GetAdminDashboardService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $currentYear = (int) date('Y');
        $year = ! empty($dto['year']) ? (int) $dto['year'] : $currentYear;

        $userCount = User::count();
        $activeCourseCount = Course::where('status', 'Aktif')->count();
        $studyPlanCount = StudyPlan::count();

        $startOfYear = Carbon::create($year, 1, 1, 0, 0, 0)->timestamp;
        $endOfYear = Carbon::create($year, 12, 31, 23, 59, 59)->timestamp;

        $logsInYear = AuditLog::query()
            ->whereBetween('created_at', [$startOfYear, $endOfYear])
            ->get(['actor_role', 'category', 'created_at']);

        $mahasiswaMonthly = array_fill(0, 12, 0);
        $dosenMonthly = array_fill(0, 12, 0);
        $akademikMonthly = array_fill(0, 12, 0);

        foreach ($logsInYear as $log) {
            $monthIndex = (int) Carbon::createFromTimestamp((int) $log->created_at)->format('n') - 1;
            $roleLabel = strtolower((string) $log->actor_role);

            if (str_contains($roleLabel, 'mahasiswa')) {
                $mahasiswaMonthly[$monthIndex]++;
            } elseif (str_contains($roleLabel, 'dosen')) {
                $dosenMonthly[$monthIndex]++;
            } else {
                $akademikMonthly[$monthIndex]++;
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
                'user_count' => $userCount,
                'active_course_count' => $activeCourseCount,
                'study_plan_count' => $studyPlanCount,
            ],
            'chart' => [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                'datasets' => [
                    'mahasiswa' => $mahasiswaMonthly,
                    'dosen' => $dosenMonthly,
                    'akademik' => $akademikMonthly,
                ],
            ],
            'recent_logs' => $recentLogs,
        ];

        $this->results['message'] = 'Data beranda admin akademik berhasil dimuat.';
    }
}
