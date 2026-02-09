<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Ad */
class AdResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'headline' => $this->headline,
            'body' => $this->body,
            'cta_text' => $this->cta_text,
            'cta_url' => $this->cta_url,
            'image_url' => $this->image_url,
            'html' => $this->html,
            'script' => $this->script,
            'impressions_count' => $this->when(isset($this->impressions_count), $this->impressions_count),
            'clicks_count' => $this->when(isset($this->clicks_count), $this->clicks_count),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'user' => $this->whenLoaded('user', fn () => new UserResource($this->user)),
        ];
    }
}
