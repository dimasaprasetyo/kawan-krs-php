<?php

namespace App\Services\Transaction\GradeHistory;

use App\Models\Transaction\GradeHistory;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreGradeHistoryService extends DefaultService implements ServiceInterface
{
    public const GRADE_POINTS = [
        'A' => 4.00,
        'A-' => 3.70,
        'B+' => 3.30,
        'B' => 3.00,
        'B-' => 2.70,
        'C+' => 2.30,
        'C' => 2.00,
        'D' => 1.00,
        'E' => 0.00,
    ];

    public function process(array $dto): void
    {
        $gradeLetter = strtoupper($dto['grade_letter']);
        $gradePoint = $dto['grade_point'] ?? (self::GRADE_POINTS[$gradeLetter] ?? 3.00);
        $status = $dto['status'] ?? (in_array($gradeLetter, ['D', 'E'], true) ? 'Mengulang' : 'Lulus');

        $existing = GradeHistory::where('user_id', $dto['user_id'])
            ->where('course_id', $dto['course_id'])
            ->where('taken_semester', $dto['taken_semester'])
            ->first();

        if ($existing) {
            $existing->academic_year = $dto['academic_year'] ?? $existing->academic_year;
            $existing->grade_letter = $gradeLetter;
            $existing->grade_point = $gradePoint;
            $existing->status = $status;
            $this->prepareAuditUpdate($existing);
            $existing->save();

            $this->results['data'] = $existing;
            $this->results['message'] = 'Riwayat nilai berhasil diperbarui.';

            return;
        }

        $model = new GradeHistory;
        $model->user_id = $dto['user_id'];
        $model->course_id = $dto['course_id'];
        $model->taken_semester = (int) $dto['taken_semester'];
        $model->academic_year = $dto['academic_year'] ?? '2023/2024 Genap';
        $model->grade_letter = $gradeLetter;
        $model->grade_point = $gradePoint;
        $model->status = $status;

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Riwayat nilai berhasil disimpan.';
    }

    public function rules(array $dto): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:auth_users,id'],
            'course_id' => ['required', 'integer', 'exists:mst_courses,id'],
            'taken_semester' => ['required', 'integer', 'min:1', 'max:14'],
            'grade_letter' => ['required', 'string', 'in:A,A-,B+,B,B-,C+,C,D,E'],
            'academic_year' => ['nullable', 'string', 'max:30'],
        ];
    }
}
