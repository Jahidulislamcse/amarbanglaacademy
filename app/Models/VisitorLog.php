<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitorLog extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'visited_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function detectDeviceType(?string $userAgent): string
    {
        if (empty($userAgent)) {
            return 'Unknown';
        }

        $ua = strtolower($userAgent);

        if (preg_match('/bot|crawl|spider|slurp|mediapartners|facebookexternalhit/i', $ua)) {
            return 'Bot';
        }
        if (preg_match('/ipad|tablet|kindle|playbook|silk/i', $ua)) {
            return 'Tablet';
        }
        if (preg_match('/mobile|android|iphone|ipod|blackberry|iemobile|opera mini/i', $ua)) {
            return 'Mobile';
        }

        return 'Desktop';
    }

    public static function detectBrowser(?string $userAgent): string
    {
        if (empty($userAgent)) {
            return 'Unknown';
        }

        return match (true) {
            str_contains($userAgent, 'Edg') => 'Edge',
            str_contains($userAgent, 'OPR') || str_contains($userAgent, 'Opera') => 'Opera',
            str_contains($userAgent, 'Chrome') && !str_contains($userAgent, 'Edg') => 'Chrome',
            str_contains($userAgent, 'Safari') && !str_contains($userAgent, 'Chrome') => 'Safari',
            str_contains($userAgent, 'Firefox') => 'Firefox',
            default => 'Other',
        };
    }
}
