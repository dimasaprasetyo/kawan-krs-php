<?php

namespace App\Services\System\AuditLog;

use App\Models\System\AuditLog;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Facades\Auth;

class StoreAuditLogService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $user = Auth::user();

        $model = new AuditLog;
        $model->user_id = $dto['user_id'] ?? $user?->id;
        $model->actor_name = $dto['actor_name'] ?? $user?->name ?? 'System Service';
        $model->actor_role = $dto['actor_role'] ?? $user?->role ?? 'Daemon';
        $model->category = $dto['category'] ?? 'system';
        $model->action = $dto['action'];
        $model->details = $dto['details'] ?? null;
        $model->status = $dto['status'] ?? 'Success';
        $model->ip_address = $dto['ip_address'] ?? (app()->runningInConsole() ? '127.0.0.1' : request()->ip());

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);

        if (! empty($dto['created_at'])) {
            $model->created_at = (int) $dto['created_at'];
            $model->updated_at = (int) $dto['created_at'];
        }

        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Audit log stored successfully';
    }

    public function rules(array $dto): array
    {
        return [
            'action' => ['required', 'string', 'max:255'],
            'details' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'max:30'],
            'category' => ['nullable', 'string', 'max:50'],
        ];
    }
}
