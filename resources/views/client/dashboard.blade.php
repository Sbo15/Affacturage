@extends('layouts.app')
@section('page_title', 'Tableau de bord')
@section('page_subtitle', 'Suivi du financement de vos factures')
@section('content')

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <x-stat-card label="Brouillons" :value="$totals['draft']" icon="document-text" color="slate" hint="Factures non soumises" />
    <x-stat-card label="En cours" :value="$totals['submitted']" icon="clock" color="indigo" hint="Chez la banque" />
    <x-stat-card label="Validées" :value="$totals['validated']" icon="check-circle" color="emerald" hint="Prêtes au paiement" />
    <x-stat-card label="Payées" :value="$totals['paid']" icon="banknotes" color="brand" hint="Cash reçu" />
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
    <div class="lg:col-span-2 rounded-2xl bg-gradient-to-br from-brand-600 via-brand-700 to-brand-900 text-white p-8 shadow-soft relative overflow-hidden">
        <div class="absolute -bottom-20 -right-20 w-60 h-60 rounded-full bg-brand-400/30 blur-3xl"></div>
        <div class="relative">
            <p class="text-xs text-brand-100 font-semibold uppercase tracking-wider">Net cash reçu</p>
            <p class="mt-2 text-4xl font-extrabold">{{ number_format($totals['net_received'], 0, ',', ' ') }} <span class="text-base text-brand-100">XOF</span></p>
            <p class="text-xs text-brand-100 mt-1">Cumulé sur toutes vos factures payées</p>
            <div class="mt-6 grid grid-cols-2 gap-4">
                <div class="rounded-xl bg-white/10 backdrop-blur p-4 ring-1 ring-white/20">
                    <p class="text-xs text-brand-100">Total soumis</p>
                    <p class="text-xl font-bold mt-1">{{ number_format($totals['total_submitted'], 0, ',', ' ') }}</p>
                </div>
                <div class="rounded-xl bg-white/10 backdrop-blur p-4 ring-1 ring-white/20">
                    <p class="text-xs text-brand-100">Total payé</p>
                    <p class="text-xl font-bold mt-1">{{ number_format($totals['total_paid'], 0, ',', ' ') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-card flex flex-col justify-between">
        <div>
            <div class="w-12 h-12 rounded-xl gradient-brand flex items-center justify-center shadow-soft">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            </div>
            <h3 class="mt-4 font-bold text-slate-900 text-lg">Déposer une facture</h3>
            <p class="mt-1 text-sm text-slate-500">Transformez votre créance en trésorerie immédiate.</p>
        </div>
        <a href="{{ route('client.invoices.create') }}" class="mt-6 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg gradient-brand text-white font-semibold text-sm shadow-soft hover:opacity-95 transition w-full">
            Nouvelle facture
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
    </div>
</div>

<div class="mt-6">
    <x-dashboard-charts />
</div>

<div class="mt-6 rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h3 class="font-bold text-slate-900">Mes factures récentes</h3>
        <a href="{{ route('client.invoices.index') }}" class="text-xs text-brand-600 hover:underline font-medium">Voir tout →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">N° facture</th>
                    <th class="text-left px-6 py-3 font-medium">Débiteur</th>
                    <th class="text-left px-6 py-3 font-medium">Banque</th>
                    <th class="text-left px-6 py-3 font-medium">Échéance</th>
                    <th class="text-right px-6 py-3 font-medium">Montant</th>
                    <th class="text-right px-6 py-3 font-medium">Net</th>
                    <th class="text-center px-6 py-3 font-medium">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recent as $inv)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3">
                            <a href="{{ route('client.invoices.show', $inv) }}" class="font-medium text-brand-600 hover:underline">{{ $inv->invoice_number }}</a>
                            <p class="text-xs text-slate-500">{{ $inv->reference_internal }}</p>
                        </td>
                        <td class="px-6 py-3 text-slate-700">{{ $inv->debtorCompany->legal_name }}</td>
                        <td class="px-6 py-3 text-slate-700">{{ $inv->bank->short_name ?? $inv->bank->name }}</td>
                        <td class="px-6 py-3 text-slate-700">{{ $inv->due_date->format('d M Y') }}</td>
                        <td class="px-6 py-3 text-right font-medium"><x-money :value="$inv->amount" /></td>
                        <td class="px-6 py-3 text-right text-emerald-700 font-medium">
                            @if($inv->net_amount_to_client)<x-money :value="$inv->net_amount_to_client" />@else <span class="text-slate-400">—</span> @endif
                        </td>
                        <td class="px-6 py-3 text-center"><x-status-badge :status="$inv->status" /></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-12 text-center text-sm text-slate-500">
                        <p>Aucune facture pour le moment.</p>
                        <a href="{{ route('client.invoices.create') }}" class="inline-block mt-3 text-brand-600 hover:underline font-medium">Créer ma première facture →</a>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
