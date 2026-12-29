<?php

namespace App\Services\Auth\StudentProfile;

use App\Models\Auth\StudentProfile;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteStudentProfileService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $model = isset($dto['id'])
            ? StudentProfile::findOrFail($dto['id'])
            : StudentProfile::where('user_id', $dto['user_id'])->first();

        if ($model) {
            $this->prepareAuditNonActive($model);
            $this->prepareAuditRemove($model);
            $model->save();
        }

        $this->results['data'] = $model;
        $this->results['message'] = 'Student profile successfully deleted';
    }
}
