<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdEvent extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'ad_id',
        'type',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    /**
     * @return BelongsTo<Ad, AdEvent>
     */
    public function ad(): BelongsTo
    {
        return $this->belongsTo(Ad::class);
    }
}