<?php

namespace App\Services\Auth\User;

use App\Models\Auth\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetUserService extends DefaultService implements ServiceInterface
{
    public function process(array $dto): void
    {
        $query = User::query()->with(['userDetail.role', 'userDetail.faculty', 'userDetail.major', 'studentProfile.advisor']);

        if (! empty($dto['id'])) {
            $this->results['data'] = $query->find($dto['id']);
            $this->results['message'] = 'User fetched successfully';

            return;
        }

        if (! empty($dto['email'])) {
            $query->where('email', $dto['email']);
        }

        if (! empty($dto['role_code'])) {
            $query->withRole($dto['role_code']);
        }

        if (! empty($dto['search'])) {
            $search = $dto['search'];
            $query->where(function ($q) use ($search): void {
                $q->where('email', 'like', "%{$search}%")
                    ->orWhereHas('userDetail', function ($dq) use ($search): void {
                        $dq->where('full_name', 'like', "%{$search}%")
                            ->orWhere('identifier', 'like', "%{$search}%");
                    });
            });
        }

        $query->orderByDesc('created_at');

        if (! empty($dto['per_page'])) {
            $page = (int) ($dto['page'] ?? 1);
            $perPage = (int) $dto['per_page'];
            $this->results['data'] = $this->paginateData($query, $perPage, $page)->get();
        } else {
            $this->results['data'] = $query->get();
        }

        $this->results['message'] = 'Users fetched successfully';
    }
}
