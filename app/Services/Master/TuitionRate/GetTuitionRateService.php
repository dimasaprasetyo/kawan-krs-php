<?php

namespace App\Services\Master\TuitionRate;

use App\Models\Master\TuitionRate;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetTuitionRateService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $query = TuitionRate::query()
            ->with('major')
            ->orderByDesc('cohort')
            ->orderBy('semester');

        if (! empty($dto['id'])) {
            $this->results['data'] = $query->find($dto['id']);
            $this->results['message'] = 'Tuition rate fetched successfully';

            return;
        }

        if (! empty($dto['search'])) {
            $search = $dto['search'];
            $query->where(function ($q) use ($search): void {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('scheme_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('academic_year', 'like', "%{$search}%");
            });
        }

        if (! empty($dto['cohort'])) {
            $query->where('cohort', (string) $dto['cohort']);
        }

        if (! empty($dto['academic_year'])) {
            $query->where('academic_year', $dto['academic_year']);
        }

        if (! empty($dto['paginate'])) {
            $this->results['data'] = $query->paginate((int) $dto['paginate'])->withQueryString();
        } else {
            $this->results['data'] = $query->get();
        }

        $this->results['message'] = 'Tuition rates fetched successfully';
    }
}
