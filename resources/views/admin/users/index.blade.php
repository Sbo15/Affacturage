@extends('layouts.app')
@section('page_title', 'Utilisateurs de la plateforme')
@section('page_subtitle', 'Visualisez et gérez tous les utilisateurs')
@section('content')

<div class="flex flex-wrap items-center gap-2 mb-6">
    @foreach($tabs as $key => $tab)
        <a href="?type={{ $key }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition {{ $currentType === $key ? 'bg-brand-600 text-white shadow-soft' : 'bg-white border border-slate-200 text-slate-700 hover:border-brand-300' }}">
            <span>{{ $tab['label'] }}</span>
            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold {{ $currentType === $key ? 'bg-white/20' : 'bg-slate-100 text-slate-600' }}">{{ $tab['count'] }}</span>
        </a>
    @endforeach
</div>

<div class="rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-col md:flex-row gap-3 md:items-center md:justify-between">
        <form method="GET" class="flex flex-wrap gap-3 flex-1">
            <input type="hidden" name="type" value="{{ $currentType }}">
            <div class="relative flex-1 max-w-md">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4-4m0 0a8 8 0 10-12 0 8 8 0 0012 0z"/></svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher..." class="block w-full pl-9 rounded-lg border-slate-300 text-sm">
            </div>
            <button class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium">Filtrer</button>
        </form>
        @if($currentType === 'admin')
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg gradient-brand text-white text-sm font-semibold shadow-soft">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nouvel administrateur
            </a>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Utilisateur</th>
                    <th class="text-left px-6 py-3 font-medium">Email</th>
                    <th class="text-left px-6 py-3 font-medium">Rôle</th>
                    @if($currentType !== 'admin')
                        <th class="text-left px-6 py-3 font-medium">Organisation</th>
                    @endif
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
                                <div>
                                    <p class="font-medium text-slate-900">{{ $user->full_name }}{{ $user->is_primary_contact ? ' ⭐' : '' }}</p>
                                    @if($user->job_title)<p class="text-xs text-slate-500">{{ $user->job_title }}</p>@endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-3 text-xs text-slate-600">{{ $user->email }}</td>
                        <td class="px-6 py-3">
                            @if($role)<span class="px-2 py-0.5 rounded-full bg-brand-50 text-brand-700 text-xs font-medium ring-1 ring-brand-100">{{ $role->name }}</span>@endif
                        </td>
                        @if($currentType !== 'admin')
                            <td class="px-6 py-3 text-xs text-slate-600">
                                @php $org = $user->organization(); @endphp
                                {{ $org->legal_name ?? $org->name ?? '—' }}
                            </td>
                        @endif
                        <td class="px-6 py-3 text-xs text-slate-500">{{ $user->last_login_at?->diffForHumans() ?? 'Jamais' }}</td>
                        <td class="px-6 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $user->status === 'active' ? 'bg-emerald-50 text-emerald-700' : ($user->status === 'blocked' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">{{ $user->status }}</span>
                        </td>
                        <td class="px-6 py-3 text-right">
                            <div x-data="{ open: false }" class="relative inline-block">
                                <button @click="open = !open" class="p-1.5 rounded-md hover:bg-slate-100">
                                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/></svg>
                                </button>
                                <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-soft border border-slate-200 overflow-hidden z-20 text-left">
                                    @if($currentType === 'admin')
                                        <a href="{{ route('admin.users.edit', $user) }}" class="block px-4 py-2 text-xs hover:bg-slate-50">Modifier</a>
                                    @endif
                                    @if(auth()->user()->hasAnyRole(['super_admin','admin_support','admin_metier']))
                                        <form action="{{ route('admin.users.resetAnyPassword', $user) }}" method="POST" class="border-t border-slate-100" x-data="{ reason: '' }" @submit="if(!reason || reason.length < 3){ alert('Veuillez fournir un motif.'); $event.preventDefault(); }">
                                            @csrf
                                            <div class="px-4 py-2">
                                                <input type="text" name="reason" x-model="reason" placeholder="Motif (ex: demande client)..." class="w-full text-xs rounded border-slate-200 px-2 py-1">
                                            </div>
                                            <button class="w-full text-left px-4 py-2 text-xs text-amber-700 hover:bg-amber-50">🔑 Réinitialiser le mot de passe</button>
                                        </form>
                                    @endif
                                    @if(auth()->user()->hasRole('super_admin') && in_array($currentType, ['bank','debtor','client']) && $user->id !== auth()->id())
                                        <form action="{{ route('admin.users.impersonate', $user) }}" method="POST" class="border-t border-slate-100" onsubmit="return confirm('Vous allez prendre l\'identité de cet utilisateur. Confirmer ?')">
                                            @csrf
                                            <button class="w-full text-left px-4 py-2 text-xs text-purple-700 hover:bg-purple-50">👤 Se connecter en tant que</button>
                                        </form>
                                    @endif
                                    @if($currentType === 'admin' && $user->id !== auth()->id())
                                        @if($user->status === 'active')
                                            <form action="{{ route('admin.users.block', $user) }}" method="POST" class="border-t border-slate-100">
                                                @csrf
                                                <button class="w-full text-left px-4 py-2 text-xs text-rose-700 hover:bg-rose-50">Bloquer</button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.users.unblock', $user) }}" method="POST" class="border-t border-slate-100">
                                                @csrf
                                                <button class="w-full text-left px-4 py-2 text-xs text-emerald-700 hover:bg-emerald-50">Réactiver</button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ $currentType !== 'admin' ? 7 : 6 }}" class="px-6 py-16 text-center text-sm text-slate-500">Aucun utilisateur.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())<div class="px-6 py-4 border-t border-slate-100">{{ $users->links() }}</div>@endif
</div>
@endsection
