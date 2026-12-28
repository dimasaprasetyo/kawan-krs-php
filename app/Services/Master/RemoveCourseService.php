<?php

namespace App\Services\Master;

use App\Models\Master\Course;
use App\Services\AuditLogService;
use App\Services\DefaultService;
use App\Services\Master\Course\DeleteCourseService;
use App\Services\Master\CoursePrerequisite\RemoveCoursePrerequisiteService;
use App\Services\ServiceInterface;

class RemoveCourseService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        app(RemoveCoursePrerequisiteService::class)->execute(['course_id' => $dto['id']], true);
        $deleteResult = app(DeleteCourseService::class)->execute(['id' => $dto['id']], true);

        /** @var Course $course */
        $course = $deleteResult['data'];

        AuditLogService::log(
            'Hapus Master Mata Kuliah',
            "Mata kuliah {$course->code} telah dihapus dari sistem.",
            'Warning',
            'academic'
        );

        $this->results['data'] = $course;
        $this->results['message'] = "Mata kuliah {$course->code} sudah dihapus.";
    }
}
