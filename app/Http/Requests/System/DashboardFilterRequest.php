<?php

namespace App\Http\Requests\System;

use Illuminate\Foundation\Http\FormRequest;

class DashboardFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && ($this->user()->isAdmin() || $this->user()->isSuperAdmin());
    }

    public function rules(): array
    {
        return [
            'year' => ['nullable', 'integer', 'min:2020', 'max:2100'],
        ];
    }

    public function messages(): array
    {
        return [
            'year.integer' => 'Masukkan tahun dalam empat digit, misalnya 2026.',
            'year.min' => 'Pilih tahun dari 2020 sampai 2100.',
            'year.max' => 'Pilih tahun dari 2020 sampai 2100.',
        ];
    }
}
