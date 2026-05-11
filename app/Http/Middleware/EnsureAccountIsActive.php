<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->status === User::STATUS_PENDING) {
            return redirect()->route('account.pending');
        }

        if ($user->status === User::STATUS_BLOCKED || $user->status === User::STATUS_REJECTED) {
            auth()->logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Votre compte est inactif. Veuillez contacter l\'administration.']);
        }

        if ($user->must_complete_kyc && !$request->routeIs('kyc.*') && !$request->routeIs('logout')) {
            return redirect()->route('kyc.show');
        }

        return $next($request);
    }
}
