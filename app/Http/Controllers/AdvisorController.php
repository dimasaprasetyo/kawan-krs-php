<?php

namespace App\Http\Controllers;

use App\Models\Auth\Role;
use App\Models\Auth\StudentProfile;
use App\Models\Auth\User;
use App\Models\Transaction\AdvisingNote;
use App\Models\Transaction\StudyPlan;
use App\Services\AcademicService;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdvisorController extends Controller
{
    public function __construct(
        protected AcademicService $academicService
    ) {}

    public function dashboard(Request $request): View
    {
        /** @var User $dosen */
        $dosen = Auth::user();

        $search = $request->get('search');
        $statusFilter = $request->get('status');
        $angkatanFilter = $request->get('angkatan');

        $query = User::withRole(Role::CODE_MAHASISWA)
            ->whereHas('studentProfile', fn ($q) => $q->where('advisor_id', $dosen->id))
            ->with(['catatanBimbingan' => fn ($q) => $q->orderBy('note_date', 'desc')->limit(1)]);

        if ($search) {
            $query->whereHas('userDetail', function ($q) use ($search): void {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('identifier', 'like', "%{$search}%");
            });
        }

        if ($statusFilter === 'on-track') {
            $query->whereHas('studentProfile', fn ($q) => $q->where('gpa', '>=', 3.00));
        } elseif ($statusFilter === 'perlu-pendampingan') {
            $query->whereHas('studentProfile', fn ($q) => $q->where('gpa', '<', 3.00));
        }

        if ($angkatanFilter) {
            $query->whereHas('studentProfile', fn ($q) => $q->where('cohort', (string) $angkatanFilter));
        }

        $bimbinganList = $query->paginate(10)->withQueryString();

        $adviseeProfiles = StudentProfile::where('advisor_id', $dosen->id);
        $totalBimbingan = (clone $adviseeProfiles)->count();
        $avgIpk = (clone $adviseeProfiles)->where('gpa', '>', 0)->avg('gpa');
        $tingkatAkhirCount = (clone $adviseeProfiles)->where('current_semester', '>=', 7)->count();

        return view('advisor.dashboard', compact(
            'dosen',
            'bimbinganList',
            'totalBimbingan',
            'avgIpk',
            'tingkatAkhirCount',
            'search',
            'statusFilter',
            'angkatanFilter'
        ));
    }

    public function studentDetail(int $id): View
    {
        /** @var User $dosen */
        $dosen = Auth::user();

        $mahasiswa = User::withRole(Role::CODE_MAHASISWA)
            ->where('id', $id)
            ->firstOrFail();

        if ($mahasiswa->studentProfile?->advisor_id !== $dosen->id) {
            AuditLogService::log(
                'Unauthorized Advisor Access',
                "Percobaan akses data mahasiswa {$mahasiswa->name} oleh {$dosen->name} (bukan dosen PA) ditolak.",
                'Failed',
                'security'
            );

            abort(403, 'Anda hanya dapat mengakses data mahasiswa bimbingan Anda.');
        }

        $this->academicService->updateAcademicStats($mahasiswa);
        $mahasiswa->refresh();

        $rencanaAktif = StudyPlan::with('items.course')
            ->where('user_id', $mahasiswa->id)
            ->orderBy('target_semester', 'desc')
            ->first();

        $catatanHistory = AdvisingNote::where('student_id', $mahasiswa->id)
            ->orderBy('note_date', 'desc')
            ->get();

        $transkripGrouped = $this->academicService->getGroupedTranscript($mahasiswa);

        return view('advisor.student_detail', compact(
            'dosen',
            'mahasiswa',
            'rencanaAktif',
            'catatanHistory',
            'transkripGrouped'
        ));
    }
}
