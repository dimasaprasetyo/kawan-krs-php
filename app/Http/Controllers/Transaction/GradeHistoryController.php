<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Http\Requests\Transaction\StoreGradeHistoryRequest;
use App\Http\Resources\Transaction\GradeHistoryResource;
use App\Models\Auth\User;
use App\Models\Transaction\GradeHistory;
use App\Services\Transaction\CreateGradeHistoryService;
use App\Services\Transaction\RemoveGradeHistoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;

class GradeHistoryController extends Controller
{
    public function apiIndex(): AnonymousResourceCollection
    {
        /** @var User $user */
        $user = Auth::user();

        $histories = GradeHistory::with('course')
            ->where('user_id', $user->id)
            ->orderByDesc('semester_taken')
            ->get();

        return GradeHistoryResource::collection($histories);
    }

    public function store(StoreGradeHistoryRequest $request): RedirectResponse|JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $validated = $request->validated();

        $result = app(CreateGradeHistoryService::class)->execute([
            'user_id' => $user->id,
            'course_id' => $validated['mata_kuliah_id'],
            'taken_semester' => $validated['semester_ambil'],
            'grade_letter' => $validated['nilai_huruf'],
            'academic_year' => $validated['tahun_ajaran'] ?? '2023/2024 Genap',
        ]);

        if ($request->wantsJson()) {
            $freshStudent = $result['data']['student'] ?? $user->fresh();

            return response()->json([
                'success' => $result['response_code'] === 200,
                'message' => $result['message'],
                'ipk' => $freshStudent->ipk,
                'sks_lulus' => $freshStudent->sks_lulus,
            ]);
        }

        return back()->with('success', $result['message']);
    }

    public function destroy(int $id): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $result = app(RemoveGradeHistoryService::class)->execute([
            'id' => $id,
            'user_id' => $user->id,
        ]);

        return back()->with('success', $result['message']);
    }
}
