<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class StoreGradeHistoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'semester_ambil' => ['required', 'integer', 'min:1', 'max:14'],
            'mata_kuliah_id' => ['required', 'integer', 'exists:mst_courses,id'],
            'nilai_huruf' => ['required', 'string', 'in:A,A-,B+,B,B-,C+,C,D,E'],
            'tahun_ajaran' => ['nullable', 'string', 'max:30'],
        ];
    }
}
