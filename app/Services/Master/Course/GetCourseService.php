<?php

namespace App\Services\Master\Course;

use App\Models\Master\Course;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetCourseService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $query = Course::query()
            ->with(['major', 'prerequisites'])
            ->orderBy('recommended_semester')
            ->orderBy('code');

        if (! empty($dto['id'])) {
            $this->results['data'] = $query->find($dto['id']);
            $this->results['message'] = 'Course fetched successfully';

            return;
        }

        if (! empty($dto['search'])) {
            $search = $dto['search'];
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (! empty($dto['semester'])) {
            $query->where('recommended_semester', (int) $dto['semester']);
        }

        if (! empty($dto['status'])) {
            $query->where('status', $dto['status']);
        }

        if (! empty($dto['paginate'])) {
            $this->results['data'] = $query->paginate((int) $dto['paginate'])->withQueryString();
        } else {
            $this->results['data'] = $query->get();
        }

        $this->results['message'] = 'Courses fetched successfully';
    }
}
