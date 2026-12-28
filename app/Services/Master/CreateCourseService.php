<?php

namespace App\Services\Master;

use App\Models\Master\Course;
use App\Services\AuditLogService;
use App\Services\DefaultService;
use App\Services\Master\Course\StoreCourseService;
use App\Services\Master\CoursePrerequisite\AddCoursePrerequisiteService;
use App\Services\ServiceInterface;

class CreateCourseService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $storeResult = app(StoreCourseService::class)->execute($dto, true);

        /** @var Course $course */
        $course = $storeResult['data'];

        if (! empty($dto['prerequisite_ids']) && is_array($dto['prerequisite_ids'])) {
            foreach ($dto['prerequisite_ids'] as $prereqId) {
                app(AddCoursePrerequisiteService::class)->execute([
                    'course_id' => $course->id,
                    'prerequisite_course_id' => (int) $prereqId,
                    'min_grade' => $dto['min_grade'] ?? 'C',
                ], true);
            }
        }

        AuditLogService::log(
            'Tambah Master Mata Kuliah',
            "Mata kuliah {$course->code} - {$course->name} ({$course->credits} SKS) berhasil ditambahkan.",
            'Success',
            'academic'
        );

        $this->results['data'] = $course->load('prerequisites');
        $this->results['message'] = "Mata kuliah {$course->code} sudah ditambahkan.";
    }
}
