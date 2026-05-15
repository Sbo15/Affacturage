<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Identifiants incorrects.',
            ]);
        }

        $request->session()->regenerate();
        /** @var User $user */
        $user = Auth::user();

        if ($user->status === User::STATUS_BLOCKED || $user->status === User::STATUS_REJECTED) {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => 'Votre compte est inactif. Contactez l\'administration.',
            ]);
        }

        $user->update(['last_login_at' => now()]);

        if ($user->preferred_locale) {
            session()->put('locale', $user->preferred_locale);
            app()->setLocale($user->preferred_locale);
        }

        if ($user->status === User::STATUS_PENDING) {
            return redirect()->route('account.pending');
        }

        if ($this->needsKyc($user)) {
            return redirect()->route('kyc.show');
        }

        return redirect()->intended($this->homeFor($user));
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
        return in_array($org->kyc_status ?? 'not_started', ['not_started', 'changes_requested'], true);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    protected function homeFor(User $user): string
    {
        return match ($user->account_type) {
            User::ACCOUNT_ADMIN => route('admin.dashboard'),
            User::ACCOUNT_BANK => route('bank.dashboard'),
            User::ACCOUNT_DEBTOR => route('debtor.dashboard'),
            User::ACCOUNT_CLIENT => route('client.dashboard'),
            default => route('login'),
        };
    }
}
