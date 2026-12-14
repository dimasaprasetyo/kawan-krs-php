<?php

namespace App\Services\Transaction;

use App\Models\Auth\User;
use App\Models\Transaction\StudyPlan;
use App\Services\AuditLogService;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Services\Transaction\AdvisingNote\StoreAdvisingNoteService;
use App\Services\Transaction\StudyPlan\UpdateStudyPlanService;

class ApproveStudyPlanService extends DefaultService implements ServiceInterface
{
    public function process($dto): void
    {
        /** @var User $advisor */
        $advisor = User::findOrFail($dto['advisor_id']);
        $studyPlan = StudyPlan::with('user')->findOrFail($dto['study_plan_id']);
        $decision = strtoupper((string) ($dto['decision'] ?? 'APPROVED'));
        $isApproved = $decision === 'APPROVED';

        $updateResult = app(UpdateStudyPlanService::class)->execute([
            'id' => $studyPlan->id,
            'status' => $isApproved ? 'APPROVED' : 'REVISION',
            'is_final' => $isApproved,
            'approved_at' => $isApproved ? now()->timestamp : null,
            'advisor_note' => $dto['note'] ?? null,
        ], true);

        if (! empty($dto['note'])) {
            app(StoreAdvisingNoteService::class)->execute([
                'advisor_id' => $advisor->id,
                'student_id' => $studyPlan->user_id,
                'study_plan_id' => $studyPlan->id,
                'topic' => 'Evaluasi Rencana Studi Semester '.$studyPlan->target_semester,
                'note' => $dto['note'],
                'approval_status' => $isApproved ? 'Disetujui' : 'Perlu Revisi',
            ], true);
        }

        AuditLogService::log(
            $isApproved ? 'Persetujuan KRS Dosen PA' : 'Permintaan Revisi KRS Dosen PA',
            "Dosen PA {$advisor->name} menetapkan status {$decision} untuk rencana studi {$studyPlan->user?->name} (Semester {$studyPlan->target_semester}).",
            'Success',
            'academic'
        );

        $this->results['data'] = $updateResult['data'];
        $this->results['message'] = $isApproved
            ? 'Rencana studi mahasiswa berhasil disetujui!'
            : 'Permintaan revisi rencana studi telah dikirim ke mahasiswa.';
    }
}
