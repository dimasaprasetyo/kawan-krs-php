<?php

namespace App\Services\Transaction;

use App\Models\Auth\User;
use App\Services\AuditLogService;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Services\Transaction\AdvisingNote\StoreAdvisingNoteService;

class CreateAdvisingNoteService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        /** @var User $advisor */
        $advisor = User::findOrFail($dto['advisor_id']);
        /** @var User $student */
        $student = User::findOrFail($dto['student_id']);

        $storeResult = app(StoreAdvisingNoteService::class)->execute($dto, true);
        $topic = $dto['topic'] ?? 'Rencana Studi';

        AuditLogService::log(
            'Catatan Dosen PA',
            "Dosen PA {$advisor->name} memberikan catatan bimbingan kepada {$student->name}: {$topic}.",
            'Success',
            'academic'
        );

        $this->results['data'] = $storeResult['data'];
        $this->results['message'] = 'Catatan bimbingan sudah tersimpan dan bisa dilihat oleh mahasiswa.';
    }
}
