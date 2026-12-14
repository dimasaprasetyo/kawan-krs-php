<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Http\Requests\Transaction\StoreAdvisingNoteRequest;
use App\Http\Resources\Transaction\AdvisingNoteResource;
use App\Models\Auth\Role;
use App\Models\Auth\User;
use App\Models\Transaction\AdvisingNote;
use App\Services\Transaction\CreateAdvisingNoteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;

class AdvisingNoteController extends Controller
{
    public function apiIndex(int $studentId): AnonymousResourceCollection
    {
        /** @var User $advisor */
        $advisor = Auth::user();

        $student = User::withRole(Role::CODE_MAHASISWA)
            ->where('id', $studentId)
            ->firstOrFail();

        if ($student->studentProfile?->advisor_id !== $advisor->id) {
            abort(403, 'Anda hanya dapat mengakses catatan mahasiswa bimbingan Anda.');
        }

        $notes = AdvisingNote::with('advisor')
            ->where('student_id', $student->id)
            ->orderByDesc('note_date')
            ->get();

        return AdvisingNoteResource::collection($notes);
    }

    public function store(StoreAdvisingNoteRequest $request, int $studentId): RedirectResponse
    {
        /** @var User $advisor */
        $advisor = Auth::user();

        $student = User::withRole(Role::CODE_MAHASISWA)
            ->where('id', $studentId)
            ->firstOrFail();

        if ($student->studentProfile?->advisor_id !== $advisor->id) {
            abort(403, 'Anda hanya dapat memberikan catatan kepada mahasiswa bimbingan Anda.');
        }

        $validated = $request->validated();

        $result = app(CreateAdvisingNoteService::class)->execute([
            'advisor_id' => $advisor->id,
            'student_id' => $student->id,
            'topic' => $validated['topik'] ?? 'Rencana Studi',
            'note' => $validated['catatan'],
            'approval_status' => $validated['status_persetujuan'] ?? 'Disetujui',
        ]);

        return back()->with('success', $result['message']);
    }
}
