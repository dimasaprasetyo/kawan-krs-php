<?php

namespace App\Http\Controllers;

use App\Models\Auth\User;
use App\Models\Master\Course;
use App\Models\Transaction\AdvisingNote;
use App\Models\Transaction\StudyPlan;
use App\Services\AcademicService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    public function __construct(
        protected AcademicService $academicService
    ) {}

    public function dashboard(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $this->academicService->updateAkademikStat($user);
        $user->refresh();

        $transkripGrouped = $this->academicService->getTranskripGrouped($user);
        $masterMataKuliah = Course::where('status', '!=', 'Nonaktif')->orderBy('name')->get();

        $catatanTerbaru = AdvisingNote::with('advisor')
            ->where('student_id', $user->id)
            ->orderBy('note_date', 'desc')
            ->first();

        $rencanaAktif = StudyPlan::with('items.course')
            ->where('user_id', $user->id)
            ->orderByDesc('target_semester')
            ->first();

        return view('mahasiswa.dashboard', compact(
            'user',
            'transkripGrouped',
            'masterMataKuliah',
            'catatanTerbaru',
            'rencanaAktif'
        ));
    }
}
