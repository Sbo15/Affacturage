<?php

namespace App\Listeners;

use App\Models\LoginLog;
use Illuminate\Auth\Events\Login;

class LogSuccessfulLogin
{
    public function handle(Login $event): void
    {
        $user = $event->user;
        $request = request();
        $ua = $request?->userAgent();
        $parsed = LoginLog::parseUserAgent($ua);

        LoginLog::create([
            'user_id' => $user->id,
            'email' => $user->email,
            'account_type' => $user->account_type ?? null,
            'organization_id' => $user->organization_id ?? null,
            'event' => 'login',
            'ip_address' => $request?->ip(),
            'user_agent' => substr((string) $ua, 0, 500),
            'device' => $parsed['device'],
            'platform' => $parsed['platform'],
            'browser' => $parsed['browser'],
            'logged_at' => now(),
        ]);
    }
}
