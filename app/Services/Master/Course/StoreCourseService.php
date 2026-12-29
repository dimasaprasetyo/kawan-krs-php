<?php

namespace App\Services\Master\Course;

use App\Models\Master\Course;
use App\Models\Master\Major;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreCourseService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $defaultMajor = Major::where('code', 'IF-PJJ')->first() ?? Major::first();

        $model = new Course;
        $model->major_id = $dto['major_id'] ?? $defaultMajor?->id;
        $model->code = strtoupper($dto['code']);
        $model->name = $dto['name'];
        $model->credits = (int) $dto['credits'];
        $model->recommended_semester = (int) ($dto['recommended_semester'] ?? 1);
        $model->category = $dto['category'] ?? 'Teori & Praktikum';
        $model->type = $dto['type'] ?? 'Wajib';
        $model->status = $dto['status'] ?? 'Aktif';
        $model->description = $dto['description'] ?? null;
        $model->default_schedule = $dto['default_schedule'] ?? null;
        $model->default_room = $dto['default_room'] ?? null;

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = "Mata kuliah {$model->code} berhasil ditambahkan.";
    }

    public function rules(array $dto): array
    {
        return [
            'major_id' => ['nullable', 'integer', 'exists:mst_majors,id'],
            'code' => ['required', 'string', 'max:30', new UniqueData(new Course)],
            'name' => ['required', 'string', 'max:255'],
            'credits' => ['required', 'integer', 'min:1', 'max:8'],
            'recommended_semester' => ['required', 'integer', 'min:1', 'max:8'],
            'category' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'string', 'in:Wajib,Pilihan'],
            'status' => ['nullable', 'string', 'in:Aktif,Pilihan,Nonaktif'],
            'description' => ['nullable', 'string'],
            'default_schedule' => ['nullable', 'string', 'max:100'],
            'default_room' => ['nullable', 'string', 'max:100'],
        ];
    }
}
