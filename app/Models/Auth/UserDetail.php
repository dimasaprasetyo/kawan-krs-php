<?php

namespace App\Models\Auth;

use App\Models\BaseModel;
use App\Models\Master\Faculty;
use App\Models\Master\Major;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserDetail extends BaseModel
{
    protected $table = 'auth_user_details';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class, 'faculty_id');
    }

    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class, 'major_id');
    }
}
