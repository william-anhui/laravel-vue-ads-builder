<?php

namespace App\Repositories;

use App\Models\Ad;
use Illuminate\Database\Eloquent\Collection;

class AdRepository
{
    public function create(array $data): Ad
    {
        return Ad::create($data);
    }

    public function update(Ad $ad, array $data): Ad
    {
        $ad->update($data);

        return $ad->refresh();
    }

    public function find(int $id): ?Ad
    {
        return Ad::find($id);
    }

    public function getDashboardAds(?int $userId = null): Collection
    {
        $query = Ad::query()
            ->withCount([
                'events as impressions_count' => function ($query) {
                    $query->where('type', 'impression');
                },
                'events as clicks_count' => function ($query) {
                    $query->where('type', 'click');
                },
            ]);

        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query->latest()->get();
    }
}