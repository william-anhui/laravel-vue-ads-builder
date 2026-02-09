<?php

namespace App\Jobs;

use App\Repositories\AdEventRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class TrackAdEvent implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public readonly int $adId,
        public readonly string $type,
        public readonly ?string $ipAddress,
        public readonly ?string $userAgent,
    ) {
    }

    public function handle(AdEventRepository $eventRepository): void
    {
        $eventRepository->create([
            'ad_id' => $this->adId,
            'type' => $this->type,
            'ip_address' => $this->ipAddress,
            'user_agent' => $this->userAgent,
            'created_at' => now(),
        ]);
    }
}
