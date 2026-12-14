<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;

trait Identifier
{
    public function findIdByUuid(Model $model, string $uuid): ?int
    {
        $result = $model->newQuery()->where('uuid', $uuid)->first(['id']);

        return $result?->id;
    }

    public function findIdByIdentifier(Model $model, string $identifier): ?int
    {
        $result = $model->newQuery()->where('identifier', $identifier)->first(['id']);

        return $result?->id;
    }

    public function findIdByEmail(Model $model, string $email): ?int
    {
        $result = $model->newQuery()->where('email', $email)->first(['id']);

        return $result?->id;
    }
}
