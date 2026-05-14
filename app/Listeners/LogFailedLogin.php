<?php

namespace App\Listeners;

use App\Models\LoginLog;
use Illuminate\Auth\Events\Failed;

class LogFailedLogin
{
    public function handle(Failed $event): void
    {
        $request = request();
        $ua = $request?->userAgent();
        $parsed = LoginLog::parseUserAgent($ua);

        LoginLog::create([
            'user_id' => $event->user?->id,
            'email' => $event->credentials['email'] ?? null,
            'event' => 'failed',
            'ip_address' => $request?->ip(),
            'user_agent' => substr((string) $ua, 0, 500),
            'device' => $parsed['device'],
            'platform' => $parsed['platform'],
            'browser' => $parsed['browser'],
            'logged_at' => now(),
        ]);
    }
}
