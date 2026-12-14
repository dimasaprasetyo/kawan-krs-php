<?php

namespace App\Services\Transaction;

use App\Models\Auth\User;
use App\Models\Transaction\StudyPlan;
use App\Services\AuditLogService;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Services\Transaction\StudyPlan\UpdateStudyPlanService;

class FinalizeStudyPlanService extends DefaultService implements ServiceInterface
{
    public function process($dto): void
    {
        /** @var User $student */
        $student = User::findOrFail($dto['user_id']);

        $studyPlan = StudyPlan::where('user_id', $student->id)
            ->where('target_semester', (int) $dto['target_semester'])
            ->firstOrFail();

        $updateResult = app(UpdateStudyPlanService::class)->execute([
            'id' => $studyPlan->id,
            'status' => 'FINAL',
            'is_final' => true,
            'finalized_at' => now()->timestamp,
        ], true);

        AuditLogService::log(
            'Finalisasi Draf KRS',
            "Mahasiswa {$student->name} menyelesaikan finalisasi Draf Rencana Studi Semester {$dto['target_semester']}.",
            'Success',
            'academic'
        );

        $this->results['data'] = $updateResult['data'];
        $this->results['message'] = 'Rencana studi berhasil difinalisasi dan telah diajukan ke Dosen Pembimbing Akademik!';
    }
}
