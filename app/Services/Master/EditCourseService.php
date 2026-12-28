<?php

namespace App\Services\Master;

use App\Models\Master\Course;
use App\Services\AuditLogService;
use App\Services\DefaultService;
use App\Services\Master\Course\UpdateCourseService;
use App\Services\Master\CoursePrerequisite\AddCoursePrerequisiteService;
use App\Services\Master\CoursePrerequisite\RemoveCoursePrerequisiteService;
use App\Services\ServiceInterface;

class EditCourseService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $updateResult = app(UpdateCourseService::class)->execute($dto, true);

        /** @var Course $course */
        $course = $updateResult['data'];

        if (array_key_exists('prerequisite_ids', $dto)) {
            app(RemoveCoursePrerequisiteService::class)->execute([
                'course_id' => $course->id,
            ], true);

            foreach ((array) $dto['prerequisite_ids'] as $prereqId) {
                if (! empty($prereqId) && (int) $prereqId !== $course->id) {
                    app(AddCoursePrerequisiteService::class)->execute([
                        'course_id' => $course->id,
                        'prerequisite_course_id' => (int) $prereqId,
                        'min_grade' => $dto['min_grade'] ?? 'C',
                    ], true);
                }
            }
        }

        AuditLogService::log(
            'Ubah Master Mata Kuliah',
            "Mata kuliah {$course->code} - {$course->name} berhasil diperbarui.",
            'Success',
            'academic'
        );

        $this->results['data'] = $course->load('prerequisites');
        $this->results['message'] = "Mata kuliah {$course->code} sudah diperbarui.";
    }
}
