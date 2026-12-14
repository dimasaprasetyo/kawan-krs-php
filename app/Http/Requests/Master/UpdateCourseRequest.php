<?php

namespace App\Http\Requests\Master;

use App\Models\Master\Course;
use App\Rules\UniqueData;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $courseId = $this->route('id');

        return [
            'code' => ['required', 'string', 'max:30', new UniqueData(new Course, 'code', $courseId)],
            'name' => ['required', 'string', 'max:255'],
            'credits' => ['required', 'integer', 'min:1', 'max:8'],
            'recommended_semester' => ['required', 'integer', 'min:1', 'max:8'],
            'category' => ['nullable', 'string', 'max:100'],
            'type' => ['required', 'string', 'in:Wajib,Pilihan'],
            'status' => ['required', 'string', 'in:Aktif,Pilihan,Nonaktif'],
            'description' => ['nullable', 'string'],
            'prerequisite_ids' => ['nullable', 'array'],
            'prerequisite_ids.*' => ['integer', 'exists:mst_courses,id'],
        ];
    }
}
