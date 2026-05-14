<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    protected array $adminRoles = [
        'super_admin' => ['label' => 'Super administrateur', 'description' => 'Tous les droits sur la plateforme'],
        'admin_metier' => ['label' => 'Administrateur métier', 'description' => 'Pilotage des acteurs et factures'],
        'admin_conformite' => ['label' => 'Conformité / KYC', 'description' => 'Validation des comptes et revue KYC'],
        'admin_financier' => ['label' => 'Financier', 'description' => 'Commissions, quotas, paiements'],
        'admin_support' => ['label' => 'Support', 'description' => 'Consultation et messagerie'],
    ];

    public function index(Request $request)
    {
        $type = $request->get('type', 'admin');
        $query = User::with(['roles'])->where('account_type', $type);

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        $tabs = [
            'admin' => ['label' => 'Administrateurs', 'count' => User::where('account_type', 'admin')->count()],
            'bank' => ['label' => 'Banques', 'count' => User::where('account_type', 'bank')->count()],
            'debtor' => ['label' => 'Débiteurs', 'count' => User::where('account_type', 'debtor')->count()],
            'client' => ['label' => 'Clients', 'count' => User::where('account_type', 'client')->count()],
        ];

        return view('admin.users.index', [
            'users' => $users,
            'availableRoles' => $this->adminRoles,
            'currentType' => $type,
            'tabs' => $tabs,
        ]);
    }

    public function create()
    {
        return view('admin.users.create', ['availableRoles' => $this->adminRoles]);
    }

    public function store(Request $request, NotificationService $notifier, AuditLogger $audit)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string'],
            'last_name' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'job_title' => ['nullable', 'string'],
            'role' => ['required', 'in:' . implode(',', array_keys($this->adminRoles))],
        ]);

        $password = Str::random(12);
        $user = User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'name' => $data['first_name'] . ' ' . $data['last_name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'job_title' => $data['job_title'] ?? null,
            'password' => Hash::make($password),
            'account_type' => User::ACCOUNT_ADMIN,
            'status' => User::STATUS_ACTIVE,
            'email_verified_at' => now(),
        ]);
        $user->assignRole($data['role']);

        $notifier->notify($user, 'admin.created', 'Compte admin créé', 'Votre compte administrateur a été créé.');
        $audit->log('admin_user.created', $user, ['context' => ['role' => $data['role']]]);

        return redirect()->route('admin.users.index')
            ->with('success', "Administrateur créé. Mot de passe : {$password}");
    }

    public function edit(User $user)
    {
        abort_unless($user->account_type === User::ACCOUNT_ADMIN, 404);
        return view('admin.users.edit', [
            'user' => $user,
            'availableRoles' => $this->adminRoles,
            'currentRole' => $user->roles->first()?->name,
        ]);
    }

    public function update(Request $request, User $user, AuditLogger $audit)
    {
        abort_unless($user->account_type === User::ACCOUNT_ADMIN, 404);

        $data = $request->validate([
            'first_name' => ['required', 'string'],
            'last_name' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:50'],
            'job_title' => ['nullable', 'string'],
            'role' => ['required', 'in:' . implode(',', array_keys($this->adminRoles))],
            'status' => ['required', 'in:active,blocked'],
        ]);

        $user->update([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'name' => $data['first_name'] . ' ' . $data['last_name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'job_title' => $data['job_title'] ?? null,
            'status' => $data['status'],
        ]);
        $user->syncRoles([$data['role']]);
        $audit->log('admin_user.updated', $user);

        return redirect()->route('admin.users.index')->with('success', 'Administrateur mis à jour.');
    }

    public function block(User $user, Request $request, AuditLogger $audit)
    {
        abort_unless($user->account_type === User::ACCOUNT_ADMIN, 404);
        abort_if($user->id === $request->user()->id, 422);
        $user->update(['status' => User::STATUS_BLOCKED]);
        $audit->log('admin_user.blocked', $user);
        return back()->with('success', 'Administrateur bloqué.');
    }

    public function unblock(User $user, AuditLogger $audit)
    {
        abort_unless($user->account_type === User::ACCOUNT_ADMIN, 404);
        $user->update(['status' => User::STATUS_ACTIVE]);
        $audit->log('admin_user.unblocked', $user);
        return back()->with('success', 'Administrateur réactivé.');
    }

    public function destroy(User $user, Request $request, AuditLogger $audit)
    {
        abort_unless($user->account_type === User::ACCOUNT_ADMIN, 404);
        abort_if($user->id === $request->user()->id, 422);
        $audit->log('admin_user.deleted', $user);
        $user->delete();
        return back()->with('success', 'Administrateur supprimé.');
    }

    public function resetAnyUserPassword(Request $request, User $user, NotificationService $notifier, AuditLogger $audit)
    {
        abort_unless($request->user()->hasRole(['super_admin', 'admin_support', 'admin_metier']), 403);

        $request->validate(['reason' => ['required', 'string', 'max:500']]);

        $newPassword = Str::random(14);
        $user->update(['password' => Hash::make($newPassword)]);

        $audit->log('admin.password_reset_for_user', $user, [
            'context' => [
                'reason' => $request->get('reason'),
                'performed_by' => $request->user()->id,
                'target_email' => $user->email,
            ],
        ]);

        $notifier->notify(
            $user,
            'password.reset_by_admin',
            'Mot de passe réinitialisé',
            "Votre mot de passe a été réinitialisé par l'administration suite à votre demande.",
            ['icon' => 'shield-check', 'color' => 'amber']
        );

        return back()->with('success', "Nouveau mot de passe pour {$user->email} : {$newPassword}");
    }

    public function impersonate(Request $request, User $user, AuditLogger $audit)
    {
        abort_unless($request->user()->hasRole('super_admin'), 403);
        abort_if($user->id === $request->user()->id, 422);
        abort_unless(in_array($user->account_type, [User::ACCOUNT_BANK, User::ACCOUNT_DEBTOR, User::ACCOUNT_CLIENT], true), 422);

        $audit->log('admin.impersonate.start', $user, [
            'context' => ['from_user' => $request->user()->id],
        ]);

        session()->put('impersonator_id', $request->user()->id);
        Auth::login($user);

        return redirect()->to(match ($user->account_type) {
            User::ACCOUNT_BANK => route('bank.dashboard'),
            User::ACCOUNT_DEBTOR => route('debtor.dashboard'),
            User::ACCOUNT_CLIENT => route('client.dashboard'),
            default => route('admin.dashboard'),
        })->with('success', "Vous êtes maintenant connecté en tant que {$user->full_name}.");
    }

    public function stopImpersonate(Request $request, AuditLogger $audit)
    {
        $impersonatorId = session()->pull('impersonator_id');
        if (!$impersonatorId) {
            return redirect()->route('admin.dashboard');
        }

        $impersonator = User::find($impersonatorId);
        if (!$impersonator) {
            Auth::logout();
            return redirect()->route('login');
        }

        $audit->log('admin.impersonate.stop', $request->user(), [
            'context' => ['returning_to' => $impersonatorId],
        ]);

        Auth::login($impersonator);
        return redirect()->route('admin.dashboard')->with('success', "Retour à votre compte administrateur.");
    }
}
