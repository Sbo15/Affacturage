@extends('layouts.app')
@section('page_title', 'Tableau de bord débiteur')
@section('page_subtitle', $debtor->legal_name)
@section('content')

@php $pct = $debtor->global_quota > 0 ? min(100, ($debtor->used_quota / $debtor->global_quota) * 100) : 0; @endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 rounded-2xl bg-gradient-to-br from-purple-600 to-purple-900 text-white p-6 shadow-soft relative overflow-hidden">
        <div class="absolute -top-10 -right-10 w-40 h-40 rounded-full bg-purple-400/30 blur-3xl"></div>
        <div class="relative">
            <p class="text-xs text-purple-100 font-semibold uppercase tracking-wider">Quota global</p>
            <div class="mt-2 flex items-baseline gap-2">
                <p class="text-4xl font-extrabold">{{ number_format($debtor->global_quota, 0, ',', ' ') }}</p>
                <p class="text-purple-100 text-sm">{{ $debtor->quota_currency }}</p>
            </div>

            <div class="mt-6">
                <div class="flex items-center justify-between text-xs text-purple-100 mb-2">
                    <span>Utilisé : {{ number_format($debtor->used_quota, 0, ',', ' ') }} XOF</span>
                    <span>{{ number_format($pct, 1) }}%</span>
                </div>
                <div class="h-3 rounded-full bg-white/15 overflow-hidden ring-1 ring-white/10">
                    <div class="h-full rounded-full bg-gradient-to-r from-emerald-300 to-emerald-500 transition-all" style="width: {{ $pct }}%"></div>
                </div>
                <p class="mt-2 text-xs text-purple-100">Disponible : <span class="font-bold text-white">{{ number_format($debtor->available_quota, 0, ',', ' ') }} XOF</span></p>
            </div>

            <a href="{{ route('debtor.quota.index') }}" class="mt-6 inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white/15 hover:bg-white/25 backdrop-blur text-sm font-semibold transition ring-1 ring-white/20">
                Gérer mon quota
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>

    <div class="space-y-4">
        <x-stat-card label="À valider" :value="$totals['pending_validation']" icon="exclamation" color="amber" hint="Factures reçues" />
        <x-stat-card label="Validées" :value="$totals['validated']" icon="check-circle" color="emerald" />
        <x-stat-card label="Rejetées" :value="$totals['rejected']" icon="exclamation" color="rose" />
    </div>
</div>

<div class="mt-6 rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h3 class="font-bold text-slate-900">Factures en attente de validation</h3>
        <a href="{{ route('debtor.invoices.index', ['status' => 'sent_to_debtor']) }}" class="text-xs text-brand-600 hover:underline font-medium">Voir tout →</a>
    </div>
    <div class="divide-y divide-slate-100">
        @forelse($pendingValidation as $inv)
            <div class="px-6 py-4 hover:bg-slate-50 flex items-center justify-between gap-4">
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-medium text-slate-900">
                        <a href="{{ route('debtor.invoices.show', $inv) }}" class="hover:text-brand-600">{{ $inv->reference_internal }}</a>
                        <span class="text-xs text-slate-500 ml-1">{{ $inv->invoice_number }}</span>
                    </p>
                    <p class="text-xs text-slate-500 truncate">{{ $inv->clientCompany->legal_name }} • {{ $inv->bank->short_name ?? $inv->bank->name }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-semibold text-slate-900"><x-money :value="$inv->amount" /></p>
                    <p class="text-xs text-slate-500">échéance {{ $inv->due_date->format('d M Y') }}</p>
                </div>
                <a href="{{ route('debtor.invoices.show', $inv) }}" class="px-3 py-1.5 rounded-lg bg-purple-50 text-purple-700 text-xs font-semibold hover:bg-purple-100 transition">Valider</a>
            </div>
        @empty
            <div class="px-6 py-10 text-center text-sm text-slate-500">Aucune facture à valider pour le moment.</div>
        @endforelse
    </div>
</div>

<div class="mt-6">
    <x-dashboard-charts />
</div>

<div class="mt-6 rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100">
        <h3 class="font-bold text-slate-900">Activité récente</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Référence</th>
                    <th class="text-left px-6 py-3 font-medium">Client</th>
                    <th class="text-left px-6 py-3 font-medium">Banque</th>
                    <th class="text-right px-6 py-3 font-medium">Montant</th>
                    <th class="text-center px-6 py-3 font-medium">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recent as $inv)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3"><a href="{{ route('debtor.invoices.show', $inv) }}" class="font-medium text-brand-600 hover:underline">{{ $inv->reference_internal }}</a></td>
                        <td class="px-6 py-3 text-slate-700">{{ $inv->clientCompany->legal_name }}</td>
                        <td class="px-6 py-3 text-slate-700">{{ $inv->bank->short_name ?? $inv->bank->name }}</td>
                        <td class="px-6 py-3 text-right font-medium"><x-money :value="$inv->amount" /></td>
                        <td class="px-6 py-3 text-center"><x-status-badge :status="$inv->status" /></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">Aucune activité.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
