<?php

namespace App\Models\System;

use App\Models\Auth\User;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class AuditLog extends BaseModel
{
    protected $table = 'sys_audit_logs';

    protected function casts(): array
    {
        return [
            'is_active' => 'integer',
            'version' => 'integer',
            'created_at' => 'integer',
            'updated_at' => 'integer',
            'deleted_at' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getCreatedAtCarbonAttribute(): Carbon
    {
        return Carbon::createFromTimestamp(
            (int) ($this->created_at ?? now()->timestamp),
            config('app.timezone')
        );
    }
}
