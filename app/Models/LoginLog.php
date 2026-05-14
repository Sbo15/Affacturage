<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoginLog extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'context' => 'array',
        'logged_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function parseUserAgent(?string $ua): array
    {
        if (!$ua) {
            return ['device' => null, 'platform' => null, 'browser' => null];
        }
        $platform = match (true) {
            str_contains($ua, 'Windows') => 'Windows',
            str_contains($ua, 'Mac OS') || str_contains($ua, 'Macintosh') => 'macOS',
            str_contains($ua, 'Linux') => 'Linux',
            str_contains($ua, 'Android') => 'Android',
            str_contains($ua, 'iPhone') || str_contains($ua, 'iPad') => 'iOS',
            default => 'Inconnu',
        };
        $browser = match (true) {
            str_contains($ua, 'Edg/') => 'Edge',
            str_contains($ua, 'Chrome/') => 'Chrome',
            str_contains($ua, 'Firefox/') => 'Firefox',
            str_contains($ua, 'Safari/') && !str_contains($ua, 'Chrome/') => 'Safari',
            str_contains($ua, 'curl/') => 'curl',
            default => 'Inconnu',
        };
        $device = match (true) {
            str_contains($ua, 'Mobile') => 'Mobile',
            str_contains($ua, 'Tablet') || str_contains($ua, 'iPad') => 'Tablette',
            default => 'Desktop',
        };
        return compact('device', 'platform', 'browser');
    }
}
