<?php

namespace App\Services;

use App\Models\System\AuditLog;
use App\Services\System\AuditLog\StoreAuditLogService;

class AuditLogService
{
    public static function log(
        string $action,
        string $details,
        string $status = 'Success',
        string $category = 'system',
        ?int $userId = null,
        ?string $actorName = null,
        ?string $actorRole = null
    ): AuditLog {
        $payload = [
            'action' => $action,
            'details' => $details,
            'status' => $status,
            'category' => $category,
        ];

        if ($userId !== null) {
            $payload['user_id'] = $userId;
        }
        if ($actorName !== null) {
            $payload['actor_name'] = $actorName;
        }
        if ($actorRole !== null) {
            $payload['actor_role'] = $actorRole;
        }

        $result = app(StoreAuditLogService::class)->execute($payload, true);

        return $result['data'];
    }
}
