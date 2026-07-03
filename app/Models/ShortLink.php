<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShortLink extends Model
{
    public const SLUG_MIN_LENGTH = 3;

    public const SLUG_MAX_LENGTH = 15;

    public const AUTO_CODE_MIN_LENGTH = 10;

    public const AUTO_CODE_MAX_LENGTH = 15;

    public const CODE_PATTERN = '[A-Za-z0-9_-]{3,15}';

    protected $fillable = [
        'user_id',
        'original_url',
        'code',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(LinkClick::class);
    }

    public function getShortUrlAttribute(): string
    {
        return url('/'.$this->code);
    }
}
