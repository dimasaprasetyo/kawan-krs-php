<?php

namespace App\Services;

interface ServiceInterface
{
    public function execute(array $request): array;
}
