<?php

namespace App\Services\Master\Major;

use App\Models\Master\Major;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetMajorService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $query = Major::query()->with('faculty');

        if (! empty($dto['id'])) {
            $this->results['data'] = $query->find($dto['id']);
            $this->results['message'] = 'Major fetched successfully';

            return;
        }

        if (! empty($dto['code'])) {
            $this->results['data'] = $query->where('code', $dto['code'])->first();
            $this->results['message'] = 'Major fetched successfully';

            return;
        }

        if (! empty($dto['faculty_id'])) {
            $query->where('faculty_id', $dto['faculty_id']);
        }

        $this->results['data'] = $query->orderBy('name')->get();
        $this->results['message'] = 'Majors fetched successfully';
    }
}
