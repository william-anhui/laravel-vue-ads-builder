<?php

namespace App\Repositories;

use App\Models\AdEvent;

class AdEventRepository
{
    public function create(array $data): AdEvent
    {
        return AdEvent::create($data);
    }
}