@extends('layouts.app')
@section('page_title', 'Audit & traçabilité')
@section('page_subtitle', 'Journal des actions sensibles sur la plateforme')
@section('content')

<div class="flex items-center gap-2 mb-6">
    <a href="{{ route('admin.audit.index') }}" class="px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold shadow-soft">Actions système</a>
    <a href="{{ route('admin.audit.logins') }}" class="px-4 py-2 rounded-lg bg-white border border-slate-200 text-slate-700 text-sm font-medium hover:border-brand-300">Historique de connexion</a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card">
        <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Total actions</p>
        <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ number_format($stats['total']) }}</p>
        <p class="text-xs text-slate-500 mt-1">depuis le début</p>
    </div>
    <div class="rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-white p-5 shadow-soft">
        <p class="text-xs text-brand-100 uppercase tracking-wider font-medium">Aujourd'hui</p>
        <p class="mt-2 text-3xl font-extrabold">{{ number_format($stats['today']) }}</p>
        <p class="text-xs text-brand-100 mt-1">actions enregistrées</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card">
        <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">7 derniers jours</p>
        <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ number_format($stats['week']) }}</p>
        <p class="text-xs text-slate-500 mt-1">actions</p>
    </div>
</div>

<div class="rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="action" value="{{ request('action') }}" placeholder="Type d'action..." class="rounded-lg border-slate-300 text-sm">
            <input type="number" name="user_id" value="{{ request('user_id') }}" placeholder="ID utilisateur" class="rounded-lg border-slate-300 text-sm w-32">
            <input type="date" name="from" value="{{ request('from') }}" class="rounded-lg border-slate-300 text-sm">
            <input type="date" name="to" value="{{ request('to') }}" class="rounded-lg border-slate-300 text-sm">
            <button class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium hover:bg-slate-200">Filtrer</button>
            <a href="{{ route('admin.audit.index') }}" class="px-4 py-2 rounded-lg bg-white border border-slate-200 text-slate-600 text-sm">Réinitialiser</a>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Date</th>
                    <th class="text-left px-6 py-3 font-medium">Acteur</th>
                    <th class="text-left px-6 py-3 font-medium">Action</th>
                    <th class="text-left px-6 py-3 font-medium">Cible</th>
                    <th class="text-left px-6 py-3 font-medium">IP</th>
                    <th class="text-left px-6 py-3 font-medium">Contexte</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td class="px-6 py-3">
                            @if($log->user)
                                <p class="text-sm font-medium text-slate-900">{{ $log->user->full_name }}</p>
                                <p class="text-xs text-slate-500">{{ $log->user->email }}</p>
                            @else
                                <span class="text-xs text-slate-400">Système</span>
                            @endif
                        </td>
                        <td class="px-6 py-3">
                            <span class="px-2 py-0.5 rounded-full bg-brand-50 text-brand-700 text-xs font-medium ring-1 ring-brand-100 font-mono">{{ $log->action }}</span>
                        </td>
                        <td class="px-6 py-3 text-xs text-slate-600">
                            @if($log->auditable_type)
                                {{ class_basename($log->auditable_type) }}#{{ $log->auditable_id }}
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-xs font-mono text-slate-500">{{ $log->ip_address ?? '—' }}</td>
                        <td class="px-6 py-3 text-xs text-slate-500 max-w-xs">
                            @if($log->context)
                                <details>
                                    <summary class="cursor-pointer text-brand-600">détails</summary>
                                    <pre class="mt-1 text-[10px] bg-slate-50 p-2 rounded">{{ json_encode($log->context, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
                                </details>
                            @else <span class="text-slate-400">—</span> @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-16 text-center text-sm text-slate-500">Aucun événement.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())<div class="px-6 py-4 border-t border-slate-100">{{ $logs->links() }}</div>@endif
</div>
@endsection
