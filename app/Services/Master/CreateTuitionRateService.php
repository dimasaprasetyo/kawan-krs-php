<?php

namespace App\Services\Master;

use App\Models\Master\TuitionRate;
use App\Services\AuditLogService;
use App\Services\DefaultService;
use App\Services\Master\TuitionRate\StoreTuitionRateService;
use App\Services\ServiceInterface;

class CreateTuitionRateService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $storeResult = app(StoreTuitionRateService::class)->execute($dto, true);

        /** @var TuitionRate $rate */
        $rate = $storeResult['data'];

        AuditLogService::log(
            'Tambah Tarif SKS',
            "Tarif SKS {$rate->code} ({$rate->scheme_name}) Rp ".number_format((float) $rate->credit_fee, 0, ',', '.').' disimpan.',
            'Success',
            'academic'
        );

        $this->results['data'] = $rate;
        $this->results['message'] = "Tarif {$rate->code} sudah ditambahkan.";
    }
}
