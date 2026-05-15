<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

class EnsureCanManageUsers
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $allowedRoles = [
            'admin' => ['super_admin', 'admin_metier'],
            'bank' => ['bank_admin'],
            'debtor' => ['debtor_admin'],
            'client' => ['client_admin'],
        ];

        $roles = $allowedRoles[$user->account_type] ?? [];
        if (empty($roles) || !$user->hasAnyRole($roles)) {
            throw new HttpException(403, "Seul l'administrateur de votre entité peut gérer les utilisateurs.");
        }

        return $next($request);
    }
}
