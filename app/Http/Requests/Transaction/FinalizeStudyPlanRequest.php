<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class FinalizeStudyPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isMahasiswa();
    }

    public function rules(): array
    {
        return [
            'target_semester' => ['required', 'integer', 'min:1', 'max:14'],
        ];
    }

    public function messages(): array
    {
        return [
            'target_semester.required' => 'Target semester wajib ditentukan untuk finalisasi KRS.',
        ];
    }
}
