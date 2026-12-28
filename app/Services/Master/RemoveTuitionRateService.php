<?php

namespace App\Services\Master;

use App\Models\Master\TuitionRate;
use App\Services\AuditLogService;
use App\Services\DefaultService;
use App\Services\Master\TuitionRate\DeleteTuitionRateService;
use App\Services\ServiceInterface;

class RemoveTuitionRateService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $deleteResult = app(DeleteTuitionRateService::class)->execute(['id' => $dto['id']], true);

        /** @var TuitionRate $rate */
        $rate = $deleteResult['data'];

        AuditLogService::log(
            'Hapus Tarif SKS',
            "Tarif SKS {$rate->code} dihapus.",
            'Warning',
            'academic'
        );

        $this->results['data'] = $rate;
        $this->results['message'] = "Tarif {$rate->code} sudah dihapus.";
    }
}
