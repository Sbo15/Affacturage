@extends('layouts.app')
@section('page_title', 'Gestion du quota')
@section('page_subtitle', $debtor->legal_name)
@section('content')

@php $pct = $debtor->global_quota > 0 ? min(100, ($debtor->used_quota / $debtor->global_quota) * 100) : 0; @endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 rounded-2xl bg-gradient-to-br from-purple-600 to-purple-900 text-white p-6 shadow-soft">
        <p class="text-xs text-purple-100 font-semibold uppercase tracking-wider">Quota global</p>
        <p class="mt-2 text-4xl font-extrabold">{{ number_format($debtor->global_quota, 0, ',', ' ') }} <span class="text-base text-purple-100">{{ $debtor->quota_currency }}</span></p>
        <div class="mt-6">
            <div class="flex items-center justify-between text-xs text-purple-100 mb-2">
                <span>Utilisé : {{ number_format($debtor->used_quota, 0, ',', ' ') }}</span>
                <span>{{ number_format($pct, 1) }}%</span>
            </div>
            <div class="h-3 rounded-full bg-white/15 overflow-hidden ring-1 ring-white/10">
                <div class="h-full rounded-full bg-gradient-to-r from-emerald-300 to-emerald-500" style="width: {{ $pct }}%"></div>
            </div>
            <p class="mt-2 text-xs text-purple-100">Disponible : <span class="font-bold text-white">{{ number_format($debtor->available_quota, 0, ',', ' ') }}</span></p>
        </div>
    </div>

    <form action="{{ route('debtor.quota.request') }}" method="POST" class="rounded-2xl bg-white border border-slate-200 shadow-card p-6">
        @csrf
        <h3 class="font-bold text-slate-900">Demander une augmentation</h3>
        <p class="text-xs text-slate-500 mt-1">Soumettre une demande à l'administration.</p>
        <div class="mt-4 space-y-3">
            <div>
                <label class="text-xs font-medium text-slate-700">Nouveau quota souhaité</label>
                <input type="number" name="requested_quota" step="0.01" min="{{ $debtor->global_quota }}" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="text-xs font-medium text-slate-700">Motif</label>
                <textarea name="motivation" rows="3" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm"></textarea>
            </div>
            <button class="w-full px-4 py-2.5 rounded-lg bg-purple-600 text-white font-semibold text-sm hover:bg-purple-700">Soumettre la demande</button>
        </div>
    </form>
</div>

<div class="mt-6 rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100"><h3 class="font-bold text-slate-900">Historique des mouvements</h3></div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Date</th>
                    <th class="text-left px-6 py-3 font-medium">Type</th>
                    <th class="text-right px-6 py-3 font-medium">Montant</th>
                    <th class="text-right px-6 py-3 font-medium">Quota avant/après</th>
                    <th class="text-left px-6 py-3 font-medium">Raison</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($movements as $m)
                    <tr>
                        <td class="px-6 py-3 text-slate-700">{{ $m->created_at->format('d M Y H:i') }}</td>
                        <td class="px-6 py-3"><span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $m->movement_type === 'consume' ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-700' }}">{{ $m->movement_type }}</span></td>
                        <td class="px-6 py-3 text-right font-medium">{{ number_format($m->amount, 0, ',', ' ') }}</td>
                        <td class="px-6 py-3 text-right text-xs text-slate-500">{{ number_format($m->used_before, 0, ',', ' ') }} → {{ number_format($m->used_after, 0, ',', ' ') }}</td>
                        <td class="px-6 py-3 text-slate-700 text-xs">{{ $m->reason }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">Aucun mouvement.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($movements->hasPages())<div class="px-6 py-4 border-t border-slate-100">{{ $movements->links() }}</div>@endif
</div>
@endsection
