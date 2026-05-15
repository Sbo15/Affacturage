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
            $request->session()->invalidate();
            return redirect()->route('login')
                ->withErrors(['email' => 'Votre compte est inactif. Veuillez contacter l\'administration.']);
        }

        $needsKyc = $this->needsKyc($user);
        $allowedDuringKyc = $request->routeIs('kyc.*')
            || $request->routeIs('logout')
            || $request->routeIs('locale.switch')
            || $request->routeIs('profile.*');

        if ($needsKyc && !$allowedDuringKyc) {
            return redirect()->route('kyc.show')
                ->with('warning', 'Vous devez compléter votre dossier KYC avant d\'accéder à la plateforme.');
        }

        return $next($request);
    }

    protected function needsKyc(User $user): bool
    {
        if ($user->isAdmin()) {
            return false;
        }

        if (!$user->is_primary_contact) {
            return false;
        }

        if ($user->must_complete_kyc) {
            return true;
        }

        $org = $user->organization();
        if (!$org) {
            return false;
        }

        $kycStatus = $org->kyc_status ?? 'not_started';
        return in_array($kycStatus, ['not_started', 'changes_requested'], true);
    }
}
