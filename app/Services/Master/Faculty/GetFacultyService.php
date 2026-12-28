<?php

namespace App\Services\Master\Faculty;

use App\Models\Master\Faculty;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetFacultyService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $query = Faculty::query()->with('majors');

        if (! empty($dto['id'])) {
            $this->results['data'] = $query->find($dto['id']);
            $this->results['message'] = 'Faculty fetched successfully';

            return;
        }

        if (! empty($dto['code'])) {
            $this->results['data'] = $query->where('code', $dto['code'])->first();
            $this->results['message'] = 'Faculty fetched successfully';

            return;
        }

        $this->results['data'] = $query->orderBy('name')->get();
        $this->results['message'] = 'Faculties fetched successfully';
    }
}
