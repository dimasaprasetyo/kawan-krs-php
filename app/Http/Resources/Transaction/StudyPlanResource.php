<?php

namespace App\Http\Resources\Transaction;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudyPlanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'user_id' => $this->user_id,
            'target_semester' => $this->target_semester,
            'academic_year' => $this->academic_year,
            'package_name' => $this->package_name,
            'total_credits' => $this->total_credits,
            'total_cost' => (float) $this->total_cost,
            'status' => $this->status,
            'is_final' => $this->is_final,
            'finalized_at' => $this->finalized_at,
            'approved_at' => $this->approved_at,
            'items' => $this->whenLoaded('items', fn () => $this->items->map(fn ($item) => [
                'course_id' => $item->course_id,
                'code' => $item->course?->code,
                'name' => $item->course?->name,
                'credits' => $item->course?->credits,
                'target_grade' => $item->target_grade,
                'prerequisite_status' => $item->prerequisite_status,
            ])),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
