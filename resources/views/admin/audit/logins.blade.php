@extends('layouts.app')
@section('page_title', 'Historique de connexion')
@section('page_subtitle', 'Qui s\'est connecté, quand et d\'où')
@section('content')

<div class="flex items-center gap-2 mb-6">
    <a href="{{ route('admin.audit.index') }}" class="px-4 py-2 rounded-lg bg-white border border-slate-200 text-slate-700 text-sm font-medium hover:border-brand-300">Actions système</a>
    <a href="{{ route('admin.audit.logins') }}" class="px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold shadow-soft">Historique de connexion</a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
    <div class="rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-700 text-white p-5 shadow-soft">
        <p class="text-xs text-emerald-100 uppercase tracking-wider font-medium">Connexions réussies</p>
        <p class="mt-2 text-3xl font-extrabold">{{ number_format($stats['total']) }}</p>
        <p class="text-xs text-emerald-100 mt-1">au total</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card">
        <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Aujourd'hui</p>
        <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ number_format($stats['today']) }}</p>
        <p class="text-xs text-slate-500 mt-1">connexions</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card">
        <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Échecs aujourd'hui</p>
        <p class="mt-2 text-3xl font-extrabold text-rose-600">{{ number_format($stats['failed']) }}</p>
        <p class="text-xs text-slate-500 mt-1">tentatives</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card">
        <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Connectés maintenant</p>
        <p class="mt-2 text-3xl font-extrabold text-emerald-600">{{ number_format($stats['active_now']) }}</p>
        <p class="text-xs text-slate-500 mt-1">moins de 30 min</p>
    </div>
</div>

<div class="rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="email" value="{{ request('email') }}" placeholder="Email..." class="rounded-lg border-slate-300 text-sm">
            <select name="event" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous les événements</option>
                <option value="login" @selected(request('event') === 'login')>Connexion</option>
                <option value="logout" @selected(request('event') === 'logout')>Déconnexion</option>
                <option value="failed" @selected(request('event') === 'failed')>Échec</option>
                <option value="impersonate" @selected(request('event') === 'impersonate')>Impersonation</option>
            </select>
            <select name="account_type" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous les acteurs</option>
                <option value="admin" @selected(request('account_type') === 'admin')>Admin</option>
                <option value="bank" @selected(request('account_type') === 'bank')>Banque</option>
                <option value="debtor" @selected(request('account_type') === 'debtor')>Débiteur</option>
                <option value="client" @selected(request('account_type') === 'client')>Client</option>
            </select>
            <input type="date" name="from" value="{{ request('from') }}" class="rounded-lg border-slate-300 text-sm">
            <input type="date" name="to" value="{{ request('to') }}" class="rounded-lg border-slate-300 text-sm">
            <button class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium hover:bg-slate-200">Filtrer</button>
            <a href="{{ route('admin.audit.logins') }}" class="px-4 py-2 rounded-lg bg-white border border-slate-200 text-slate-600 text-sm">Réinitialiser</a>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Date & heure</th>
                    <th class="text-left px-6 py-3 font-medium">Utilisateur</th>
                    <th class="text-left px-6 py-3 font-medium">Acteur</th>
                    <th class="text-center px-6 py-3 font-medium">Événement</th>
                    <th class="text-left px-6 py-3 font-medium">Navigateur</th>
                    <th class="text-left px-6 py-3 font-medium">Plateforme</th>
                    <th class="text-left px-6 py-3 font-medium">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $log)
                    @php
                        $eventColors = ['login'=>'emerald','logout'=>'slate','failed'=>'rose','impersonate'=>'amber','stop_impersonate'=>'slate'];
                        $eventLabels = ['login'=>'Connexion','logout'=>'Déconnexion','failed'=>'Échec','impersonate'=>'Impersonation','stop_impersonate'=>'Fin impersonation'];
                        $color = $eventColors[$log->event] ?? 'slate';
                        $label = $eventLabels[$log->event] ?? $log->event;
                    @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3 text-xs whitespace-nowrap">
                            <p class="font-medium text-slate-900">{{ $log->logged_at?->format('d/m/Y H:i:s') }}</p>
                            <p class="text-slate-400">{{ $log->logged_at?->diffForHumans() }}</p>
                        </td>
                        <td class="px-6 py-3">
                            @if($log->user)
                                <p class="text-sm font-medium text-slate-900">{{ $log->user->full_name }}</p>
                                <p class="text-xs text-slate-500">{{ $log->email }}</p>
                            @else
                                <p class="text-sm text-rose-700 font-mono">{{ $log->email ?? '—' }}</p>
                                <p class="text-xs text-rose-500">(utilisateur inconnu)</p>
                            @endif
                        </td>
                        <td class="px-6 py-3">
                            @if($log->account_type)
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 text-xs font-medium">{{ $log->account_type }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-center">
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $color }}-50 text-{{ $color }}-700 ring-1 ring-{{ $color }}-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-{{ $color }}-500"></span>
                                {{ $label }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-xs text-slate-600">{{ $log->browser ?? '—' }}</td>
                        <td class="px-6 py-3 text-xs text-slate-600">{{ $log->platform ?? '—' }} · {{ $log->device ?? '—' }}</td>
                        <td class="px-6 py-3 text-xs font-mono text-slate-500">{{ $log->ip_address ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-16 text-center text-sm text-slate-500">Aucune connexion enregistrée.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())<div class="px-6 py-4 border-t border-slate-100">{{ $logs->links() }}</div>@endif
</div>
@endsection
