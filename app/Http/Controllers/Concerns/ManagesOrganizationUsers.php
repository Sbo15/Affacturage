<?php

namespace App\Http\Controllers\Concerns;

use App\Models\User;
use App\Services\AuditLogger;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

trait ManagesOrganizationUsers
{
    abstract protected function accountType(): string;

    abstract protected function availableRoles(): array;

    abstract protected function viewPrefix(): string;

    abstract protected function routePrefix(): string;

    public function index(Request $request)
    {
        $orgId = $request->user()->organization_id;
        $query = User::with('roles')
            ->where('account_type', $this->accountType())
            ->where('organization_id', $orgId);

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $users = $query->latest()->paginate(15)->withQueryString();
        $availableRoles = $this->availableRoles();

        return view($this->viewPrefix() . '.users.index', [
            'users' => $users,
            'availableRoles' => $availableRoles,
            'routePrefix' => $this->routePrefix(),
        ]);
    }

    public function create()
    {
        return view($this->viewPrefix() . '.users.create', [
            'availableRoles' => $this->availableRoles(),
            'routePrefix' => $this->routePrefix(),
        ]);
    }

    public function store(Request $request, NotificationService $notifier, AuditLogger $audit)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'role' => ['required', 'string'],
            'send_credentials' => ['nullable', 'boolean'],
            'password' => ['nullable', 'min:8'],
        ]);

        $availableRoleNames = array_keys($this->availableRoles());
        abort_unless(in_array($data['role'], $availableRoleNames, true), 422, 'Rôle non autorisé.');

        $generatedPassword = $data['password'] ?? Str::random(12);

        $user = User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'name' => $data['first_name'] . ' ' . $data['last_name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'job_title' => $data['job_title'] ?? null,
            'password' => Hash::make($generatedPassword),
            'account_type' => $this->accountType(),
            'organization_id' => $request->user()->organization_id,
            'status' => User::STATUS_ACTIVE,
            'email_verified_at' => now(),
            'is_primary_contact' => false,
        ]);

        $user->syncRoles([$data['role']]);

        $notifier->notify(
            $user,
            'account.created',
            'Compte créé',
            "Votre compte sur Affacturage a été créé par {$request->user()->full_name}.",
            ['icon' => 'user-plus', 'color' => 'emerald']
        );

        $audit->log('user.created', $user, [
            'context' => ['role' => $data['role'], 'created_by' => $request->user()->id],
        ]);

        return redirect()->route($this->routePrefix() . '.users.index')
            ->with('success', "Utilisateur créé. Mot de passe initial : {$generatedPassword}");
    }

    public function edit(User $user, Request $request)
    {
        $this->authorizeAccess($user, $request);

        return view($this->viewPrefix() . '.users.edit', [
            'user' => $user,
            'availableRoles' => $this->availableRoles(),
            'currentRole' => $user->roles->first()?->name,
            'routePrefix' => $this->routePrefix(),
        ]);
    }

    public function update(Request $request, User $user, AuditLogger $audit)
    {
        $this->authorizeAccess($user, $request);

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:50'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'role' => ['required', 'string'],
            'status' => ['required', 'in:active,blocked'],
        ]);

        $availableRoleNames = array_keys($this->availableRoles());
        abort_unless(in_array($data['role'], $availableRoleNames, true), 422);

        $old = $user->only(['first_name', 'last_name', 'email', 'phone', 'job_title', 'status']);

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

        $audit->log('user.updated', $user, ['old' => $old, 'new' => $user->only(array_keys($old))]);

        return redirect()->route($this->routePrefix() . '.users.index')
            ->with('success', 'Utilisateur mis à jour.');
    }

    public function block(User $user, Request $request, AuditLogger $audit)
    {
        $this->authorizeAccess($user, $request);
        abort_if($user->id === $request->user()->id, 422, 'Vous ne pouvez pas vous bloquer vous-même.');
        abort_if($user->is_primary_contact, 422, 'Impossible de bloquer le contact principal.');

        $user->update(['status' => User::STATUS_BLOCKED]);
        $audit->log('user.blocked', $user);

        return back()->with('success', 'Utilisateur bloqué.');
    }

    public function unblock(User $user, Request $request, AuditLogger $audit)
    {
        $this->authorizeAccess($user, $request);
        $user->update(['status' => User::STATUS_ACTIVE]);
        $audit->log('user.unblocked', $user);
        return back()->with('success', 'Utilisateur réactivé.');
    }

    public function resetPassword(User $user, Request $request, NotificationService $notifier, AuditLogger $audit)
    {
        $this->authorizeAccess($user, $request);
        $newPassword = Str::random(12);
        $user->update(['password' => Hash::make($newPassword)]);
        $audit->log('user.password_reset', $user);
        $notifier->notify($user, 'password.reset', 'Mot de passe réinitialisé', 'Un nouveau mot de passe vous a été attribué.');
        return back()->with('success', "Nouveau mot de passe : {$newPassword}");
    }

    public function destroy(User $user, Request $request, AuditLogger $audit)
    {
        $this->authorizeAccess($user, $request);
        abort_if($user->id === $request->user()->id, 422, 'Vous ne pouvez pas vous supprimer vous-même.');
        abort_if($user->is_primary_contact, 422, 'Impossible de supprimer le contact principal.');

        $audit->log('user.deleted', $user, ['context' => ['deleted_by' => $request->user()->id]]);
        $user->delete();
        return back()->with('success', 'Utilisateur supprimé.');
    }

    protected function authorizeAccess(User $user, Request $request): void
    {
        abort_unless(
            $user->account_type === $this->accountType()
                && $user->organization_id === $request->user()->organization_id,
            403
        );
    }
}
