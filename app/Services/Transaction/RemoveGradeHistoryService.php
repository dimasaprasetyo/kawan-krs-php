<?php

namespace App\Services\Transaction;

use App\Models\Auth\User;
use App\Services\AcademicService;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Services\Transaction\GradeHistory\DeleteGradeHistoryService;

class RemoveGradeHistoryService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $deleteResult = app(DeleteGradeHistoryService::class)->execute($dto, true);

        /** @var User $student */
        $student = User::findOrFail($dto['user_id']);
        app(AcademicService::class)->updateAcademicStats($student);

        $this->results['data'] = $deleteResult['data'];
        $this->results['message'] = 'Nilai sudah dihapus dari riwayat dan statistik studi sudah diperbarui.';
    }
}
