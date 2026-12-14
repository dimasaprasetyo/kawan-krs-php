<?php

namespace App\Traits;

trait Pagination
{
    public function paginateData($object, $perPage, $page, $isModel = true)
    {
        if ($page < 1) {
            $page = 1;
        }
        if ($isModel) {
            return $object->skip($perPage * ($page - 1))->take($perPage);
        }

        $res = [];
        foreach ($object->skip($perPage * ($page - 1))->take($perPage) as $value) {
            $res[] = $value;
        }

        return collect($res);
    }
}
