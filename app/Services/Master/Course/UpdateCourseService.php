<?php

namespace App\Services\Master\Course;

use App\Models\Master\Course;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateCourseService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $model = Course::findOrFail($dto['id']);

        if (isset($dto['code'])) {
            $model->code = strtoupper($dto['code']);
        }

        $fields = [
            'major_id',
            'name',
            'credits',
            'recommended_semester',
            'category',
            'type',
            'status',
            'description',
            'default_schedule',
            'default_room',
        ];

        foreach ($fields as $field) {
            if (array_key_exists($field, $dto)) {
                $model->{$field} = $dto[$field];
            }
        }

        $this->prepareAuditUpdate($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = "Mata kuliah {$model->code} berhasil diperbarui.";
    }

    public function rules(array $dto): array
    {
        return [
            'id' => ['required', 'integer', 'exists:mst_courses,id'],
            'major_id' => ['nullable', 'integer', 'exists:mst_majors,id'],
            'code' => ['sometimes', 'required', 'string', 'max:30', new UniqueData(new Course, 'code', $dto['id'] ?? null)],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'credits' => ['sometimes', 'required', 'integer', 'min:1', 'max:8'],
            'recommended_semester' => ['sometimes', 'required', 'integer', 'min:1', 'max:8'],
            'category' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'string', 'in:Wajib,Pilihan'],
            'status' => ['nullable', 'string', 'in:Aktif,Pilihan,Nonaktif'],
            'description' => ['nullable', 'string'],
        ];
    }
}
