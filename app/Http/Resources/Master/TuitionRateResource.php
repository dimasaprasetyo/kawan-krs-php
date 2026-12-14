<?php

namespace App\Http\Resources\Master;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TuitionRateResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'code' => $this->code,
            'scheme_name' => $this->scheme_name,
            'description' => $this->description,
            'cohort' => $this->cohort,
            'semester' => $this->semester,
            'academic_year' => $this->academic_year,
            'credit_fee' => (float) $this->credit_fee,
            'fixed_fee' => (float) $this->fixed_fee,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
