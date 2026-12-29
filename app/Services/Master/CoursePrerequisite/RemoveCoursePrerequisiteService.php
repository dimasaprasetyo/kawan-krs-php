<?php

namespace App\Services\Master\CoursePrerequisite;

use App\Models\Master\Course;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemoveCoursePrerequisiteService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $course = Course::findOrFail($dto['course_id']);

        if (! empty($dto['prerequisite_course_id'])) {
            $course->prerequisites()->detach($dto['prerequisite_course_id']);
        } else {
            $course->prerequisites()->detach();
        }

        $this->results['data'] = $course->load('prerequisites');
        $this->results['message'] = 'Prasyarat mata kuliah berhasil dihapus.';
    }

    public function rules(array $dto): array
    {
        return [
            'course_id' => ['required', 'integer', 'exists:mst_courses,id'],
            'prerequisite_course_id' => ['nullable', 'integer', 'exists:mst_courses,id'],
        ];
    }
}
