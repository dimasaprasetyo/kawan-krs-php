<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class GeneratePackagesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isMahasiswa();
    }

    public function rules(): array
    {
        return [
            'target_semester' => ['required', 'integer', 'min:1', 'max:14'],
            'target_sks' => ['required', 'integer', 'min:12', 'max:24'],
            'budget' => ['required', 'numeric', 'min:0'],
            'focus_preference' => ['nullable', 'string', 'max:500'],
            'mode' => ['nullable', 'string', 'in:form,ai'],
        ];
    }

    public function messages(): array
    {
        return [
            'target_semester.required' => 'Target semester wajib diisi.',
            'target_semester.min' => 'Target semester minimal 1.',
            'target_semester.max' => 'Target semester maksimal 14.',
            'target_sks.required' => 'Target beban SKS wajib diisi.',
            'target_sks.min' => 'Target beban SKS minimal 12 SKS.',
            'target_sks.max' => 'Target beban SKS maksimal 24 SKS.',
            'budget.required' => 'Anggaran biaya semester wajib diisi.',
            'budget.min' => 'Anggaran tidak boleh bernilai negatif.',
        ];
    }
}
