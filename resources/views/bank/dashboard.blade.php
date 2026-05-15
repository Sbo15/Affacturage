@extends('layouts.app')
@section('page_title', 'Tableau de bord banque')
@section('page_subtitle', 'Pilotage du financement des factures')
@section('content')

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <x-stat-card label="À analyser" :value="$totals['to_analyze']" icon="inbox" color="amber" hint="Factures déposées" />
    <x-stat-card label="Acquises" :value="$totals['acquired']" icon="check-circle" color="indigo" hint="À envoyer au débiteur" />
    <x-stat-card label="Validées" :value="$totals['validated']" icon="check-circle" color="emerald" hint="Prêtes à payer" />
    <x-stat-card label="Payées" :value="$totals['paid']" icon="banknotes" color="brand" hint="Finalisées" />
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
    <div class="rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-700 text-white p-6 shadow-soft">
        <p class="text-xs text-emerald-100 font-semibold uppercase tracking-wider">Commissions générées</p>
        <p class="mt-2 text-3xl font-extrabold">{{ number_format($totals['commission_earned'], 0, ',', ' ') }}</p>
        <p class="text-xs text-emerald-100 mt-0.5">XOF · cumulé</p>
        <p class="mt-4 text-xs text-emerald-100">Financé total : <span class="font-bold text-white">{{ number_format($totals['total_financed'], 0, ',', ' ') }} XOF</span></p>
    </div>

    <div class="lg:col-span-2 rounded-2xl bg-white border border-slate-200 shadow-card">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900">Factures à analyser</h3>
            <a href="{{ route('bank.invoices.index', ['status' => 'submitted']) }}" class="text-xs text-brand-600 hover:underline font-medium">Voir tout →</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($toAnalyze as $inv)
                <div class="px-6 py-4 hover:bg-slate-50 flex items-center justify-between gap-4">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-slate-900">
                            <a href="{{ route('bank.invoices.show', $inv) }}" class="hover:text-brand-600">{{ $inv->reference_internal }}</a>
                        </p>
                        <p class="text-xs text-slate-500 truncate">{{ $inv->clientCompany->legal_name }} → {{ $inv->debtorCompany->legal_name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-slate-900"><x-money :value="$inv->amount" /></p>
                        <p class="text-xs text-slate-500">{{ $inv->due_date->format('d M Y') }}</p>
                    </div>
                    <a href="{{ route('bank.invoices.show', $inv) }}" class="px-3 py-1.5 rounded-lg bg-brand-50 text-brand-700 text-xs font-semibold hover:bg-brand-100 transition">Examiner</a>
                </div>
            @empty
                <div class="px-6 py-10 text-center text-sm text-slate-500">Aucune facture en attente d'analyse.</div>
            @endforelse
        </div>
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
                    <th class="text-left px-6 py-3 font-medium">Débiteur</th>
                    <th class="text-right px-6 py-3 font-medium">Montant</th>
                    <th class="text-right px-6 py-3 font-medium">Commission</th>
                    <th class="text-center px-6 py-3 font-medium">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentInvoices as $inv)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3"><a href="{{ route('bank.invoices.show', $inv) }}" class="font-medium text-brand-600 hover:underline">{{ $inv->reference_internal }}</a></td>
                        <td class="px-6 py-3 text-slate-700">{{ $inv->clientCompany->legal_name }}</td>
                        <td class="px-6 py-3 text-slate-700">{{ $inv->debtorCompany->legal_name }}</td>
                        <td class="px-6 py-3 text-right font-medium"><x-money :value="$inv->amount" /></td>
                        <td class="px-6 py-3 text-right text-emerald-700 font-medium"><x-money :value="$inv->bank_commission ?? 0" /></td>
                        <td class="px-6 py-3 text-center"><x-status-badge :status="$inv->status" /></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">Aucune activité.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
