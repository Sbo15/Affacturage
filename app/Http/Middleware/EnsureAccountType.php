<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

class EnsureAccountType
{
    public function handle(Request $request, Closure $next, string ...$types)
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!in_array($user->account_type, $types, true)) {
            throw new HttpException(403, "Vous n'avez pas l'autorisation d'accéder à cette section.");
        }

        return $next($request);
    }
}
