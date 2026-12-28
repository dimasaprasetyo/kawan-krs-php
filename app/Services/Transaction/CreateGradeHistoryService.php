<?php

namespace App\Services\Transaction;

use App\Models\Auth\User;
use App\Services\AcademicService;
use App\Services\AuditLogService;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Services\Transaction\GradeHistory\StoreGradeHistoryService;

class CreateGradeHistoryService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $storeResult = app(StoreGradeHistoryService::class)->execute($dto, true);

        /** @var User $student */
        $student = User::findOrFail($dto['user_id']);
        app(AcademicService::class)->updateAcademicStats($student);

        AuditLogService::log(
            'Tambah Nilai Mandiri',
            "Mahasiswa {$student->name} memperbarui nilai matkul ID {$dto['course_id']} (Nilai: {$dto['grade_letter']}).",
            'Success',
            'academic'
        );

        $this->results['data'] = [
            'grade_history' => $storeResult['data'],
            'student' => $student->fresh(),
        ];
        $this->results['message'] = 'Nilai mandiri sudah tersimpan dan statistik studi sudah diperbarui.';
    }
}
