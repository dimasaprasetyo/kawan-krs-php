<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdvisingNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'catatan' => ['required', 'string', 'min:5'],
            'topik' => ['nullable', 'string', 'max:255'],
            'status_persetujuan' => ['nullable', 'string', 'max:100'],
        ];
    }
}
