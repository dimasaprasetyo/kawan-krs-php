<?php

namespace App\Http\Resources\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'email' => $this->email,
            'email_verified_at' => $this->email_verified_at,
            'is_active' => $this->is_active,
            'detail' => $this->userDetail ? [
                'full_name' => $this->userDetail->full_name,
                'identifier' => $this->userDetail->identifier,
                'phone_number' => $this->userDetail->phone_number,
                'role' => $this->userDetail->role?->code,
                'role_name' => $this->userDetail->role?->name,
                'faculty' => $this->userDetail->faculty?->name,
                'major' => $this->userDetail->major?->name,
            ] : null,
            'student_profile' => $this->studentProfile ? [
                'advisor_id' => $this->studentProfile->advisor_id,
                'cohort' => $this->studentProfile->cohort,
                'current_semester' => $this->studentProfile->current_semester,
                'gpa' => (float) $this->studentProfile->gpa,
                'passed_credits' => $this->studentProfile->passed_credits,
                'target_credits' => $this->studentProfile->target_credits,
                'active_credits' => $this->studentProfile->active_credits,
                'academic_status' => $this->studentProfile->academic_status,
                'graduation_prospect' => $this->studentProfile->graduation_prospect,
                'track' => $this->studentProfile->track,
            ] : null,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
