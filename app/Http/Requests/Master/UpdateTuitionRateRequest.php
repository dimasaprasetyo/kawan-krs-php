<?php

namespace App\Http\Requests\Master;

use App\Models\Master\TuitionRate;
use App\Rules\UniqueData;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTuitionRateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rateId = $this->route('id');

        return [
            'code' => ['required', 'string', 'max:50', new UniqueData(new TuitionRate, 'code', $rateId)],
            'scheme_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'cohort' => ['required', 'string', 'max:10'],
            'semester' => ['required', 'integer', 'min:1', 'max:8'],
            'academic_year' => ['required', 'string', 'max:20'],
            'credit_fee' => ['required', 'numeric', 'min:0'],
            'fixed_fee' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
