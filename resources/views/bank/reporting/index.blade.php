@extends('layouts.app')
@section('page_title', 'Reporting banque')
@section('page_subtitle', 'Performance du portefeuille')
@section('content')

<div class="flex items-center justify-end mb-6">
    <div class="flex items-center bg-white border border-slate-200 rounded-lg p-1 shadow-card">
        @foreach(['all'=>'Tout','year'=>'Année','month'=>'Mois','week'=>'Semaine'] as $p => $l)
            <a href="?period={{ $p }}" class="px-3 py-1.5 rounded-md text-xs font-medium {{ $period === $p ? 'bg-brand-600 text-white' : 'text-slate-600 hover:bg-slate-50' }}">{{ $l }}</a>
        @endforeach
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-4 mb-6">
    <div class="rounded-2xl bg-gradient-to-br from-brand-600 to-brand-900 text-white p-5 shadow-soft lg:col-span-2">
        <p class="text-xs text-brand-100 uppercase tracking-wider font-semibold">Commissions perçues</p>
        <p class="mt-2 text-4xl font-extrabold">{{ number_format($kpis['commission_total'], 0, ',', ' ') }}</p>
        <p class="text-xs text-brand-100">XOF · sur la période</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card">
        <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Volume traité</p>
        <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ number_format($kpis['total_volume'], 0, ',', ' ') }}</p>
        <p class="text-xs text-slate-500">{{ $kpis['invoices_count'] }} factures</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card">
        <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Délai moyen de paiement</p>
        <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ $kpis['avg_delay'] }}<span class="text-base text-slate-500"> jours</span></p>
        <p class="text-xs text-rose-600">Taux de rejet : {{ $kpis['rejection_rate'] }}%</p>
    </div>
</div>

<div class="rounded-2xl bg-white border border-slate-200 shadow-card mb-6">
    <div class="px-6 py-4 border-b border-slate-100"><h3 class="font-bold text-slate-900">Performance par statut</h3></div>
    <div class="p-6 grid grid-cols-2 md:grid-cols-4 gap-3">
        @foreach(\App\Models\Invoice::STATUSES as $key => $label)
            @php $row = $byStatus[$key] ?? null; @endphp
            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-xs text-slate-500 font-medium uppercase">{{ $label }}</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">{{ $row->nb ?? 0 }}</p>
                <p class="text-xs text-slate-500">{{ number_format((float)($row->volume ?? 0), 0, ',', ' ') }} XOF</p>
            </div>
        @endforeach
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
        <div class="px-6 py-4 border-b border-slate-100"><h3 class="font-bold text-slate-900">Top 5 débiteurs (par volume)</h3></div>
        <div class="divide-y divide-slate-100">
            @forelse($topDebtors as $r)
                <div class="px-6 py-3 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-900">{{ $r->debtorCompany->legal_name ?? '—' }}</p>
                        <p class="text-xs text-slate-500">{{ $r->nb }} factures</p>
                    </div>
                    <p class="text-sm font-bold text-slate-900">{{ number_format($r->volume, 0, ',', ' ') }}</p>
                </div>
            @empty<div class="px-6 py-10 text-center text-sm text-slate-500">Aucune donnée.</div>@endforelse
        </div>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
        <div class="px-6 py-4 border-b border-slate-100"><h3 class="font-bold text-slate-900">Top 5 clients (par volume)</h3></div>
        <div class="divide-y divide-slate-100">
            @forelse($topClients as $r)
                <div class="px-6 py-3 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-900">{{ $r->clientCompany->legal_name ?? '—' }}</p>
                        <p class="text-xs text-slate-500">{{ $r->nb }} factures</p>
                    </div>
                    <p class="text-sm font-bold text-slate-900">{{ number_format($r->volume, 0, ',', ' ') }}</p>
                </div>
            @empty<div class="px-6 py-10 text-center text-sm text-slate-500">Aucune donnée.</div>@endforelse
        </div>
    </div>
</div>
@endsection
