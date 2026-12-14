<?php

namespace App\Services;

use App\Models\System\AuditLog;
use App\Services\System\AuditLog\StoreAuditLogService;

class AuditLogService
{
    public static function log(string $action, string $details, string $status = 'Success', string $category = 'system'): AuditLog
    {
        $result = app(StoreAuditLogService::class)->execute([
            'action' => $action,
            'details' => $details,
            'status' => $status,
            'category' => $category,
        ], true);

        return $result['data'];
    }
}
