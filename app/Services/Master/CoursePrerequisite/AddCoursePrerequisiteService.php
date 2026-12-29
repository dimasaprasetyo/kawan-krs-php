<?php

namespace App\Services\Master\CoursePrerequisite;

use App\Models\Master\Course;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class AddCoursePrerequisiteService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $course = Course::findOrFail($dto['course_id']);
        $course->prerequisites()->syncWithoutDetaching([
            $dto['prerequisite_course_id'] => [
                'min_grade' => $dto['min_grade'] ?? 'C',
            ],
        ]);

        $this->results['data'] = $course->load('prerequisites');
        $this->results['message'] = 'Prasyarat mata kuliah berhasil ditambahkan.';
    }

    public function rules(array $dto): array
    {
        return [
            'course_id' => ['required', 'integer', 'exists:mst_courses,id'],
            'prerequisite_course_id' => ['required', 'integer', 'exists:mst_courses,id', 'different:course_id'],
            'min_grade' => ['nullable', 'string', 'max:5'],
        ];
    }
}
