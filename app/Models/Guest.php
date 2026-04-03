<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

class Guest extends Authenticatable
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'family_id',
        'name',
        'phone',
        'is_family_head',
        'rsvp_status',
        'dietary_restrictions',
        'child_age',
        'login_token',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'is_family_head' => 'boolean',
        'child_age' => 'integer',
    ];

    /**
     * @return BelongsTo<Family, $this>
     */
    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    public function generateLoginToken(bool $forceRegenerate = false): string
    {
        if (!$forceRegenerate && $this->login_token) {
            return $this->login_token;
        }

        do {
            $token = Str::random(64);
        } while (self::query()->where('login_token', $token)->exists());

        $this->forceFill(['login_token' => $token])->save();

        return $token;
    }

    /**
     * @param Builder<Guest> $query
     * @return Builder<Guest>
     */
    public function scopeFamilyHeads(Builder $query): Builder
    {
        return $query->where('is_family_head', true);
    }

    /**
     * @param Builder<Guest> $query
     * @return Builder<Guest>
     */
    public function scopePendingRsvp(Builder $query): Builder
    {
        return $query->where('rsvp_status', 'pending');
    }

    public static function normalizePhone(string $phone): string
    {
        return preg_replace('/\D+/', '', $phone) ?? '';
    }
}
