<?php

namespace App\Services\System\AuditLog;

use App\Models\System\AuditLog;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetAuditLogService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $query = AuditLog::query()->orderByDesc('created_at');

        if (! empty($dto['search'])) {
            $search = $dto['search'];
            $query->where(function ($q) use ($search): void {
                $q->where('action', 'like', "%{$search}%")
                    ->orWhere('actor_name', 'like', "%{$search}%")
                    ->orWhere('details', 'like', "%{$search}%");
            });
        }

        if (! empty($dto['category'])) {
            $query->where('category', $dto['category']);
        }

        if (! empty($dto['status'])) {
            $query->where('status', $dto['status']);
        }

        if (! empty($dto['time_range'])) {
            $cutoff = match ($dto['time_range']) {
                'today' => now()->startOfDay()->timestamp,
                '7days' => now()->subDays(7)->timestamp,
                '30days' => now()->subDays(30)->timestamp,
                default => null,
            };
            if ($cutoff !== null) {
                $query->where('created_at', '>=', $cutoff);
            }
        }

        if (! empty($dto['paginate'])) {
            $this->results['data'] = $query->paginate((int) $dto['paginate'])->withQueryString();
        } elseif (! empty($dto['limit'])) {
            $this->results['data'] = $query->take((int) $dto['limit'])->get();
        } else {
            $this->results['data'] = $query->get();
        }

        $this->results['message'] = 'Audit logs fetched successfully';
    }
}
