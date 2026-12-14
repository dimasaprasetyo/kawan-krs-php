<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

trait Audit
{
    public function prepareAuditActive(object $object): void
    {
        $object->is_active = 1;
    }

    public function prepareAuditNonActive(object $object): void
    {
        $object->is_active = 0;
    }

    public function prepareAuditInsert(object $object): void
    {
        $object->uuid = Str::uuid7()->toString();
        $object->created_at = now()->timestamp;
        $object->updated_at = now()->timestamp;
        $object->created_by = Auth::id();
        $object->updated_by = Auth::id();
        $object->version = 0;
    }

    public function prepareAuditUpdate(object $object): void
    {
        $object->updated_at = now()->timestamp;
        $object->updated_by = Auth::id();
        $object->version = ((int) ($object->version ?? 0)) + 1;
    }

    public function prepareAuditRemove(object $object): void
    {
        $object->deleted_at = now()->timestamp;
        $object->deleted_by = Auth::id();
    }

    public function prepareAuditRestore(object $object): void
    {
        $object->deleted_at = null;
        $object->deleted_by = null;
    }
}
