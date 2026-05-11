<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function landing()
    {
        if (auth()->check()) {
            return redirect()->to($this->dashboardFor(auth()->user()));
        }
        return view('landing');
    }

    public function pending()
    {
        return view('account.pending');
    }

    public function locale(Request $request, string $locale)
    {
        if (in_array($locale, ['fr', 'en'])) {
            session()->put('locale', $locale);
        }
        return back();
    }

    protected function dashboardFor(User $user): string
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
