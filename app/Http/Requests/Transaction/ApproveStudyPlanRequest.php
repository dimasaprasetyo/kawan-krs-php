<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class ApproveStudyPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isDosen();
    }

    public function rules(): array
    {
        return [
            'decision' => ['required', 'string', 'in:APPROVED,REVISION'],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'decision.required' => 'Pilih keputusan untuk KRS.',
            'decision.in' => 'Pilih Setujui KRS atau Minta revisi.',
        ];
    }
}
