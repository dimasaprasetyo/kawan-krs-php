<?php

namespace App\Services\Master\Course;

use App\Models\Master\Course;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteCourseService extends DefaultService implements ServiceInterface
{
    public function process($dto): void
    {
        $model = Course::findOrFail($dto['id']);

        $this->prepareAuditNonActive($model);
        $this->prepareAuditRemove($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = "Mata kuliah {$model->code} berhasil dihapus.";
    }

    public function rules($dto): array
    {
        return [
            'id' => ['required', 'integer', 'exists:mst_courses,id'],
        ];
    }
}
