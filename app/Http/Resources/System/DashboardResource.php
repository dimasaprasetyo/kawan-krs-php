<?php

namespace App\Http\Resources\System;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'year' => $this->resource['year'],
            'available_years' => $this->resource['available_years'],
            'summary' => $this->resource['summary'],
            'chart' => $this->resource['chart'],
            'recent_logs' => $this->resource['recent_logs'],
        ];
    }
}
