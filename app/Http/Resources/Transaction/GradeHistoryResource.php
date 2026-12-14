<?php

namespace App\Http\Resources\Transaction;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GradeHistoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'semester_taken' => $this->semester_taken,
            'academic_year' => $this->academic_year,
            'grade_letter' => $this->grade_letter,
            'grade_point' => (float) $this->grade_point,
            'course' => $this->whenLoaded('course', fn (): array => [
                'id' => $this->course->id,
                'code' => $this->course->code,
                'name' => $this->course->name,
                'credits' => $this->course->credits,
            ]),
            'created_at' => $this->created_at,
        ];
    }
}
