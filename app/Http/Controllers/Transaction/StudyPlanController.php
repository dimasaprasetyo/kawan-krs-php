<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Http\Requests\Transaction\ApproveStudyPlanRequest;
use App\Http\Requests\Transaction\FinalizeStudyPlanRequest;
use App\Http\Requests\Transaction\GeneratePackagesRequest;
use App\Http\Requests\Transaction\SelectStudyPlanRequest;
use App\Http\Requests\Transaction\SimulateGpaRequest;
use App\Http\Resources\Transaction\StudyPlanResource;
use App\Models\Auth\User;
use App\Models\Transaction\StudyPlan;
use App\Services\AcademicService;
use App\Services\RecommendationService;
use App\Services\RecommendationSnapshot;
use App\Services\Transaction\ApproveStudyPlanService;
use App\Services\Transaction\FinalizeStudyPlanService;
use App\Services\Transaction\SelectStudyPlanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudyPlanController extends Controller
{
    public function apiIndex(): AnonymousResourceCollection
    {
        /** @var User $user */
        $user = Auth::user();

        $plans = StudyPlan::with('items.course')
            ->where('user_id', $user->id)
            ->orderByDesc('target_semester')
            ->get();

        return StudyPlanResource::collection($plans);
    }

    public function generator(Request $request, RecommendationSnapshot $snapshots): View
    {
        /** @var User $user */
        $user = Auth::user();

        $targetSemester = (int) $request->get('target_semester', 8);
        $targetSks = (int) $request->get('target_sks', 20);
        $budget = (float) $request->get('budget', 7500000.00);
        $focusPreference = $request->get('focus_preference');
        $focusPreference = is_string($focusPreference) ? $focusPreference : null;
        $mode = $request->get('mode') === 'ai' ? 'ai' : 'form';
        $hasGenerated = $request->boolean('generate');

        $recommendationService = app(RecommendationService::class);
        $tarifSksAktif = $recommendationService->getTarifPerSks($user, $targetSemester);
        $recommendationData = $hasGenerated
            ? $recommendationService->generatePackages(
                mahasiswa: $user,
                targetSemester: $targetSemester,
                targetSks: $targetSks,
                budget: $budget,
                focusPreference: $focusPreference,
                mode: $mode
            )
            : null;
        $recommendationId = $recommendationData !== null
            ? $snapshots->store($request->session(), $user, $recommendationData, $mode, $focusPreference)
            : null;

        $activeDraft = StudyPlan::with('items.course')
            ->where('user_id', $user->id)
            ->where('target_semester', $targetSemester)
            ->first();

        return view('student.generator', compact(
            'user',
            'targetSemester',
            'targetSks',
            'budget',
            'focusPreference',
            'mode',
            'hasGenerated',
            'tarifSksAktif',
            'recommendationData',
            'recommendationId',
            'activeDraft'
        ));
    }

    public function generatePackagesApi(GeneratePackagesRequest $request, RecommendationSnapshot $snapshots): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $validated = $request->validated();
        $mode = $validated['mode'] ?? 'form';
        $focusPreference = $validated['focus_preference'] ?? null;

        $data = app(RecommendationService::class)->generatePackages(
            mahasiswa: $user,
            targetSemester: (int) $validated['target_semester'],
            targetSks: (int) $validated['target_sks'],
            budget: (float) $validated['budget'],
            focusPreference: $focusPreference,
            mode: $mode
        );
        $data['recommendation_id'] = $snapshots->store($request->session(), $user, $data, $mode, $focusPreference);

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function simulateGpaApi(SimulateGpaRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $validated = $request->validated();

        $result = app(AcademicService::class)->simulateGpa(
            $user,
            $validated['courses']
        );

        return response()->json([
            'success' => true,
            'result' => $result,
        ]);
    }

    public function selectPackage(SelectStudyPlanRequest $request, RecommendationSnapshot $snapshots): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $validated = $request->validated();
        $selection = $snapshots->select($request->session(), $user, $validated['recommendation_id'], $validated['paket_code']);

        if ($selection === null) {
            return redirect()->route('student.generator')->withErrors([
                'recommendation_id' => SelectStudyPlanRequest::RECOMMENDATION_UNAVAILABLE,
            ]);
        }

        $result = app(SelectStudyPlanService::class)->execute([
            'user_id' => $user->id,
            'target_semester' => $selection['target_semester'],
            'target_credits' => $selection['target_sks'],
            'budget_amount' => $selection['budget'],
            'package' => $selection['package'],
        ]);

        if ($result['response_code'] !== 200) {
            if ($result['error'] instanceof \Throwable) {
                report($result['error']);
            }

            return redirect()->route('student.generator')->withErrors([
                'paket_code' => 'Draf belum tersimpan. Buat rekomendasi baru, lalu coba simpan lagi.',
            ]);
        }

        return redirect()->route('student.dashboard')->with('success', $result['message']);
    }

    public function finalize(FinalizeStudyPlanRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $validated = $request->validated();

        $result = app(FinalizeStudyPlanService::class)->execute([
            'user_id' => $user->id,
            'target_semester' => (int) $validated['target_semester'],
        ]);

        return back()->with('success', $result['message']);
    }

    public function approveByAdvisor(ApproveStudyPlanRequest $request, int $studyPlanId): RedirectResponse
    {
        /** @var User $advisor */
        $advisor = Auth::user();

        $studyPlan = StudyPlan::with('user.studentProfile')->findOrFail($studyPlanId);
        if ($studyPlan->user?->studentProfile?->advisor_id !== $advisor->id) {
            abort(403, 'Anda hanya dapat menyetujui rencana studi mahasiswa bimbingan Anda.');
        }

        $validated = $request->validated();

        $result = app(ApproveStudyPlanService::class)->execute([
            'advisor_id' => $advisor->id,
            'study_plan_id' => $studyPlanId,
            'decision' => $validated['decision'],
            'note' => $validated['note'] ?? null,
        ]);

        return back()->with('success', $result['message']);
    }
}
