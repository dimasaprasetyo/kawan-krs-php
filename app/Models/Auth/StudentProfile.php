<?php

namespace App\Models\Auth;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentProfile extends BaseModel
{
    protected $table = 'auth_student_profiles';

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'advisor_id' => 'integer',
            'current_semester' => 'integer',
            'gpa' => 'decimal:2',
            'passed_credits' => 'integer',
            'target_credits' => 'integer',
            'active_credits' => 'integer',
            'toefl_score' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function advisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'advisor_id');
    }
}
