<?php

namespace App\Http\Controllers;

use App\Models\LoginLog;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $recentLogins = LoginLog::where('user_id', $user->id)
            ->orderByDesc('logged_at')
            ->limit(10)
            ->get();

        return view('profile.show', compact('user', 'recentLogins'));
    }

    public function update(Request $request, AuditLogger $audit)
    {
        $user = $request->user();

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:50'],
            'job_title' => ['nullable', 'string', 'max:255'],
        ]);

        $old = $user->only(array_keys($data));

        $user->update(array_merge($data, [
            'name' => $data['first_name'] . ' ' . $data['last_name'],
        ]));

        $audit->log('profile.updated', $user, ['old' => $old, 'new' => $data]);

        return back()->with('success', 'Profil mis à jour.');
    }

    public function updatePassword(Request $request, AuditLogger $audit)
    {
        $user = $request->user();

        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        $user->update(['password' => Hash::make($data['password'])]);
        $audit->log('profile.password_changed', $user);

        return back()->with('success', 'Mot de passe modifié.');
    }

    public function updatePreferences(Request $request, AuditLogger $audit)
    {
        $user = $request->user();

        $data = $request->validate([
            'preferred_locale' => ['required', 'in:fr,en'],
        ]);

        $user->update($data);
        session()->put('locale', $data['preferred_locale']);
        app()->setLocale($data['preferred_locale']);
        $audit->log('profile.preferences_updated', $user, ['new' => $data]);

        return back()->with('success', 'Préférences mises à jour.');
    }
}
