<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Ad extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'code',
        'headline',
        'body',
        'cta_text',
        'cta_url',
        'image_path',
        'image_url',
        'html',
        'script',
    ];

    /**
     * Boot: auto-generate a UUID code when creating.
     */
    protected static function booted(): void
    {
        static::creating(function (Ad $ad) {
            if (empty($ad->code)) {
                $ad->code = (string) Str::uuid();
            }
        });
    }

    /**
     * Use "code" for route-model binding.
     */
    public function getRouteKeyName(): string
    {
        return 'code';
    }

    /**
     * @return HasMany<AdEvent>
     */
    public function events(): HasMany
    {
        return $this->hasMany(AdEvent::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}