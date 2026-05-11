@props(['users', 'availableRoles', 'routePrefix'])

<div class="rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-col md:flex-row gap-3 md:items-center md:justify-between">
        <form method="GET" class="flex flex-wrap gap-3 flex-1">
            <div class="relative flex-1 max-w-md">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4-4m0 0a8 8 0 10-12 0 8 8 0 0012 0z"/></svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher un utilisateur..." class="block w-full pl-9 rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
            </div>
            <select name="status" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous les statuts</option>
                <option value="active" @selected(request('status') === 'active')>Actifs</option>
                <option value="blocked" @selected(request('status') === 'blocked')>Bloqués</option>
                <option value="pending" @selected(request('status') === 'pending')>En attente</option>
            </select>
            <button class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium hover:bg-slate-200">Filtrer</button>
        </form>
        <a href="{{ route($routePrefix . '.users.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg gradient-brand text-white text-sm font-semibold shadow-soft hover:opacity-95">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouvel utilisateur
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Utilisateur</th>
                    <th class="text-left px-6 py-3 font-medium">Email</th>
                    <th class="text-left px-6 py-3 font-medium">Rôle</th>
                    <th class="text-left px-6 py-3 font-medium">Dernière connexion</th>
                    <th class="text-center px-6 py-3 font-medium">Statut</th>
                    <th class="text-right px-6 py-3 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $user)
                    @php $role = $user->roles->first(); @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-brand-400 to-brand-700 flex items-center justify-center text-white font-semibold text-xs">{{ $user->initials }}</div>
                                <div class="min-w-0">
                                    <p class="font-medium text-slate-900 truncate">{{ $user->full_name }}{{ $user->is_primary_contact ? ' ⭐' : '' }}</p>
                                    @if($user->job_title)<p class="text-xs text-slate-500 truncate">{{ $user->job_title }}</p>@endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-3 text-slate-700 text-xs">{{ $user->email }}</td>
                        <td class="px-6 py-3">
                            @if($role)
                                <span class="px-2 py-0.5 rounded-full bg-brand-50 text-brand-700 text-xs font-medium ring-1 ring-brand-100">{{ $availableRoles[$role->name]['label'] ?? $role->name }}</span>
                            @else
                                <span class="text-xs text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-xs text-slate-500">{{ $user->last_login_at?->diffForHumans() ?? 'Jamais' }}</td>
                        <td class="px-6 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $user->status === 'active' ? 'bg-emerald-50 text-emerald-700' : ($user->status === 'blocked' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">{{ $user->status }}</span>
                        </td>
                        <td class="px-6 py-3 text-right">
                            <div class="inline-flex items-center gap-1" x-data="{ open: false }">
                                <a href="{{ route($routePrefix . '.users.edit', $user) }}" class="p-1.5 rounded-md hover:bg-slate-100" title="Modifier">
                                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.4-9.6a2 2 0 112.8 2.8L11.8 16 8 17l1-3.8 9.6-9.6z"/></svg>
                                </a>
                                @if(!$user->is_primary_contact && $user->id !== auth()->id())
                                    @if($user->status === 'active')
                                        <form action="{{ route($routePrefix . '.users.block', $user) }}" method="POST" onsubmit="return confirm('Bloquer cet utilisateur ?')">
                                            @csrf
                                            <button class="p-1.5 rounded-md hover:bg-rose-50" title="Bloquer">
                                                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728A9 9 0 015.636 5.636"/></svg>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route($routePrefix . '.users.unblock', $user) }}" method="POST">
                                            @csrf
                                            <button class="p-1.5 rounded-md hover:bg-emerald-50" title="Réactiver">
                                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 13l4 4L19 7"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                    @if($routePrefix !== 'admin')
                                        <form action="{{ route($routePrefix . '.users.resetPassword', $user) }}" method="POST" onsubmit="return confirm('Réinitialiser le mot de passe ?')">
                                            @csrf
                                            <button class="p-1.5 rounded-md hover:bg-amber-50" title="Réinitialiser le mot de passe">
                                                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 7a2 2 0 012 2v8a2 2 0 01-2 2H7a2 2 0 01-2-2V9a2 2 0 012-2h2m6-3a2 2 0 00-2-2h-2a2 2 0 00-2 2v3h6V4z"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-16 text-center text-sm text-slate-500">
                        <p class="font-medium">Aucun utilisateur</p>
                        <a href="{{ route($routePrefix . '.users.create') }}" class="inline-block mt-2 text-brand-600 hover:underline">Créer le premier utilisateur →</a>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())<div class="px-6 py-4 border-t border-slate-100">{{ $users->links() }}</div>@endif
</div>
