<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\AdCreateRequest;
use App\Http\Resources\AdResource;
use App\Models\Ad;
use App\Services\AdService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class AdController extends Controller
{
    public function __construct(private readonly AdService $adService)
    {
    }

    public function store(AdCreateRequest $request): JsonResponse
    {
        $ad = $this->adService->createAd($request, $request->user());

        return api_res(true, 'ok', new AdResource($ad), 201);
    }

    public function show(Ad $ad): JsonResponse
    {
        return api_res(true, 'ok', new AdResource($ad));
    }

    /**
     * Public ad view – serves the full rendered ad HTML page.
     */
    public function view(Ad $ad): Response
    {
        $html = $this->adService->buildHtml($ad);
        $script = $this->adService->buildScript($ad);

        $openTag = '<script>';
        $closeTag = '</script>';
        $searchTag = '<script src="scripts.js"></script>';
        $fullHtml = str_replace($searchTag, $openTag . $script . $closeTag, $html);

        return response($fullHtml, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }

    public function track(Request $request, Ad $ad): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['impression', 'click'])],
        ]);

        $this->adService->track($ad, $validated['type'], $request);

        return api_res(true, 'ok');
    }

    public function dashboardData(Request $request): JsonResponse
    {
        $ads = $this->adService->getDashboardAds($request->user());

        return api_res(true, 'ok', AdResource::collection($ads));
    }

    public function claim(Request $request, Ad $ad): JsonResponse
    {
        $result = $this->adService->claim($ad, $request->user());

        return api_res(
            $result['status'] === 200,
            $result['body']['message'] ?? 'ok',
            $result['body'],
            $result['status']
        );
    }
}