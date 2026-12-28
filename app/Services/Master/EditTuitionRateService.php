<?php

namespace App\Services\Master;

use App\Models\Master\TuitionRate;
use App\Services\AuditLogService;
use App\Services\DefaultService;
use App\Services\Master\TuitionRate\UpdateTuitionRateService;
use App\Services\ServiceInterface;

class EditTuitionRateService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $updateResult = app(UpdateTuitionRateService::class)->execute($dto, true);

        /** @var TuitionRate $rate */
        $rate = $updateResult['data'];

        AuditLogService::log(
            'Ubah Tarif SKS',
            "Tarif SKS {$rate->code} ({$rate->scheme_name}) berhasil diperbarui.",
            'Success',
            'academic'
        );

        $this->results['data'] = $rate;
        $this->results['message'] = "Tarif {$rate->code} sudah diperbarui.";
    }
}
