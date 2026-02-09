<?php

namespace App\Services;

use App\Http\Requests\Api\AdCreateRequest;
use App\Jobs\TrackAdEvent;
use App\Models\Ad;
use App\Models\User;
use App\Repositories\AdRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdService
{
    public function __construct(
        private readonly AdRepository $adRepository,
    ) {
    }

    public function createAd(AdCreateRequest $request, ?User $user = null): Ad
    {
        $validated = $request->validated();

        $imagePath = $request->file('image')->store('ads', 'public');
        $imageUrl = Storage::disk('public')->url($imagePath);

        $ad = $this->adRepository->create([
            'user_id' => $user?->id,
            'headline' => $validated['headline'],
            'body' => $validated['body'] ?? null,
            'cta_text' => $validated['cta_text'] ?? null,
            'cta_url' => $validated['cta_url'] ?? null,
            'image_path' => $imagePath,
            'image_url' => $imageUrl,
            'html' => '',
            'script' => '',
        ]);

        $html = $this->buildHtml($ad);
        $script = $this->buildScript($ad);

        return $this->adRepository->update($ad, [
            'html' => $html,
            'script' => $script,
        ]);
    }

    public function track(Ad $ad, string $type, Request $request): void
    {
        TrackAdEvent::dispatch(
            $ad->id,
            $type,
            $request->ip(),
            $request->userAgent(),
        )
            ->onConnection('redis')
            ->onQueue('ad_trackers');
    }

    public function getDashboardAds(?User $user = null)
    {
        return $this->adRepository->getDashboardAds($user?->id);
    }

    public function claim(Ad $ad, ?User $user): array
    {
        if (!$user) {
            return ['status' => 401, 'body' => ['message' => 'Unauthenticated.']];
        }

        if ($ad->user_id && $ad->user_id !== $user->id) {
            return ['status' => 403, 'body' => ['message' => 'Ad already claimed.']];
        }

        if ($ad->user_id === $user->id) {
            return ['status' => 200, 'body' => ['ok' => true]];
        }

        $this->adRepository->update($ad, ['user_id' => $user->id]);

        return ['status' => 200, 'body' => ['ok' => true]];
    }

    public function buildHtml(Ad $ad): string
    {
        return view('ads.index', [
            'ad' => $ad,
        ])->render();
    }

    public function buildScript(Ad $ad): string
    {
        return view('ads.script', [
            'ad' => $ad,
            'baseUrl' => rtrim(config('app.url'), '/'),
        ])->render();
    }
}