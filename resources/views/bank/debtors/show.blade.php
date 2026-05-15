@extends('layouts.app')
@section('page_title', $debtor->legal_name)
@section('page_subtitle', 'Exposition détaillée')
@section('content')

@php $pct = $debtor->global_quota > 0 ? min(100, ($debtor->used_quota / $debtor->global_quota) * 100) : 0; @endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 rounded-2xl bg-gradient-to-br from-purple-600 to-purple-900 text-white p-6 shadow-soft">
        <p class="text-xs text-purple-100 font-semibold uppercase tracking-wider">Quota global du débiteur</p>
        <p class="mt-2 text-4xl font-extrabold">{{ number_format($debtor->global_quota, 0, ',', ' ') }} <span class="text-base text-purple-100">{{ $debtor->quota_currency }}</span></p>
        <div class="mt-6">
            <div class="flex items-center justify-between text-xs text-purple-100 mb-2">
                <span>Utilisé : {{ number_format($debtor->used_quota, 0, ',', ' ') }}</span>
                <span>{{ number_format($pct, 1) }}%</span>
            </div>
            <div class="h-3 rounded-full bg-white/15 overflow-hidden">
                <div class="h-full rounded-full bg-gradient-to-r from-emerald-300 to-emerald-500" style="width: {{ $pct }}%"></div>
            </div>
            <p class="mt-2 text-xs text-purple-100">Disponible : <span class="font-bold text-white">{{ number_format($debtor->available_quota, 0, ',', ' ') }}</span></p>
        </div>
    </div>

    <div class="space-y-3">
        <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-card">
            <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Total factures</p>
            <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $stats['total'] }}</p>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-card">
            <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Volume cumulé</p>
            <p class="mt-1 text-xl font-bold text-slate-900">{{ number_format($stats['volume'], 0, ',', ' ') }}</p>
        </div>
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4">
            <p class="text-xs text-emerald-700 uppercase tracking-wider font-medium">Validé sur ce débiteur</p>
            <p class="mt-1 text-xl font-bold text-emerald-900">{{ number_format($stats['validated_amount'], 0, ',', ' ') }}</p>
        </div>
    </div>
</div>

<div class="mt-6 rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100">
        <h3 class="font-bold text-slate-900">Dernières factures avec ce débiteur</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Référence</th>
                    <th class="text-left px-6 py-3 font-medium">Client</th>
                    <th class="text-right px-6 py-3 font-medium">Montant</th>
                    <th class="text-left px-6 py-3 font-medium">Échéance</th>
                    <th class="text-center px-6 py-3 font-medium">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($invoices as $inv)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3"><a href="{{ route('bank.invoices.show', $inv) }}" class="font-medium text-brand-600 hover:underline">{{ $inv->reference_internal }}</a></td>
                        <td class="px-6 py-3 text-slate-700">{{ $inv->clientCompany->legal_name }}</td>
                        <td class="px-6 py-3 text-right font-medium"><x-money :value="$inv->amount" /></td>
                        <td class="px-6 py-3 text-slate-700">{{ $inv->due_date->format('d M Y') }}</td>
                        <td class="px-6 py-3 text-center"><x-status-badge :status="$inv->status" /></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">Aucune facture.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
