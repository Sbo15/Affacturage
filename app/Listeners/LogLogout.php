<?php

namespace App\Listeners;

use App\Models\LoginLog;
use Illuminate\Auth\Events\Logout;

class LogLogout
{
    public function handle(Logout $event): void
    {
        $user = $event->user;
        if (!$user) {
            return;
        }
        $request = request();
        $ua = $request?->userAgent();
        $parsed = LoginLog::parseUserAgent($ua);

        LoginLog::create([
            'user_id' => $user->id,
            'email' => $user->email,
            'account_type' => $user->account_type ?? null,
            'organization_id' => $user->organization_id ?? null,
            'event' => 'logout',
            'ip_address' => $request?->ip(),
            'user_agent' => substr((string) $ua, 0, 500),
            'device' => $parsed['device'],
            'platform' => $parsed['platform'],
            'browser' => $parsed['browser'],
            'logged_at' => now(),
        ]);
    }
}
