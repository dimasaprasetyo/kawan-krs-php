<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class SimulateGpaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isMahasiswa();
    }

    public function rules(): array
    {
        return [
            'courses' => ['required', 'array', 'min:1'],
            'courses.*.sks' => ['required', 'integer', 'min:1', 'max:8'],
            'courses.*.target_nilai' => ['required', 'string', 'in:A,AB,B,BC,C,D,E'],
        ];
    }

    public function messages(): array
    {
        return [
            'courses.required' => 'Daftar mata kuliah simulasi wajib diisi.',
            'courses.*.sks.required' => 'Jumlah SKS setiap mata kuliah wajib diisi.',
            'courses.*.target_nilai.in' => 'Target nilai harus berupa A, AB, B, BC, C, D, atau E.',
        ];
    }
}
