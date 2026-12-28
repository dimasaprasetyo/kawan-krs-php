<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class SelectStudyPlanRequest extends FormRequest
{
    public const RECOMMENDATION_UNAVAILABLE = 'Rekomendasi ini tidak tersedia. Buat rekomendasi baru, lalu pilih paket lagi.';

    protected $redirectRoute = 'student.generator';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'recommendation_id' => ['required', 'uuid'],
            'paket_code' => ['required', 'string', 'in:A,B,C'],
        ];
    }

    public function messages(): array
    {
        return [
            'recommendation_id.*' => self::RECOMMENDATION_UNAVAILABLE,
            'paket_code.*' => 'Paket tidak tersedia. Buat rekomendasi baru, lalu pilih paket lagi.',
        ];
    }
}
