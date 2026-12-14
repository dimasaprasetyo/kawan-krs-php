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
            'target_semester.required' => 'Pilih semester tujuan.',
            'target_semester.min' => 'Pilih semester tujuan dari 1 sampai 14.',
            'target_semester.max' => 'Pilih semester tujuan dari 1 sampai 14.',
            'target_sks.required' => 'Isi target SKS.',
            'target_sks.min' => 'Masukkan target antara 12 dan 24 SKS.',
            'target_sks.max' => 'Masukkan target antara 12 dan 24 SKS.',
            'budget.required' => 'Isi batas anggaran kuliah.',
            'budget.min' => 'Masukkan anggaran Rp0 atau lebih.',
        ];
    }
}
