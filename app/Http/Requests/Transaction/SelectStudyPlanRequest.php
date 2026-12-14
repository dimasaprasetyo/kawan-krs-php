<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class SelectStudyPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'target_semester' => ['required', 'integer', 'min:1', 'max:14'],
            'paket_code' => ['required', 'string'],
            'target_sks' => ['required', 'integer', 'min:1', 'max:24'],
            'budget' => ['required', 'numeric', 'min:0'],
        ];
    }
}
