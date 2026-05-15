@extends('layouts.app')
@section('page_title', 'Vue d\'ensemble des commissions')
@section('page_subtitle', 'Répartition financière par acteur')
@section('content')

<div class="flex items-center gap-2 mb-6">
    <a href="{{ route('admin.commissions.index') }}" class="px-4 py-2 rounded-lg bg-white border border-slate-200 text-slate-700 text-sm font-medium hover:border-brand-300">Grille des taux</a>
    <a href="{{ route('admin.commissions.overview') }}" class="px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold shadow-soft">Vue d'ensemble</a>

    <div class="ml-auto flex items-center bg-white border border-slate-200 rounded-lg p-1 shadow-card">
        @foreach(['all' => 'Tout', 'year' => 'Année', 'month' => 'Mois', 'week' => 'Semaine'] as $p => $l)
            <a href="?period={{ $p }}" class="px-3 py-1.5 rounded-md text-xs font-medium {{ $period === $p ? 'bg-brand-600 text-white' : 'text-slate-600 hover:bg-slate-50' }}">{{ $l }}</a>
        @endforeach
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-4 mb-6">
    <div class="rounded-2xl bg-gradient-to-br from-brand-600 to-brand-900 text-white p-6 shadow-soft lg:col-span-2">
        <p class="text-xs text-brand-100 uppercase tracking-wider font-semibold">Volume total financé</p>
        <p class="mt-2 text-4xl font-extrabold">{{ number_format($globals->total_volume ?? 0, 0, ',', ' ') }} <span class="text-base text-brand-100">XOF</span></p>
        <p class="mt-1 text-xs text-brand-100">{{ $globals->nb ?? 0 }} factures sur la période</p>

        <div class="mt-6 grid grid-cols-2 gap-4">
            <div class="rounded-xl bg-white/10 backdrop-blur p-3 ring-1 ring-white/20">
                <p class="text-xs text-brand-100">Commission banques</p>
                <p class="text-lg font-bold mt-1">{{ number_format($globals->bank_total ?? 0, 0, ',', ' ') }}</p>
            </div>
            <div class="rounded-xl bg-white/10 backdrop-blur p-3 ring-1 ring-white/20">
                <p class="text-xs text-brand-100">Assurance / Garantie</p>
                <p class="text-lg font-bold mt-1">{{ number_format($globals->insurance_total ?? 0, 0, ',', ' ') }}</p>
            </div>
            <div class="rounded-xl bg-white/10 backdrop-blur p-3 ring-1 ring-white/20">
                <p class="text-xs text-brand-100">Commission admin</p>
                <p class="text-lg font-bold mt-1">{{ number_format($globals->admin_total ?? 0, 0, ',', ' ') }}</p>
            </div>
            <div class="rounded-xl bg-white/10 backdrop-blur p-3 ring-1 ring-white/20">
                <p class="text-xs text-brand-100">Taxes (TAF)</p>
                <p class="text-lg font-bold mt-1">{{ number_format($globals->tax_total ?? 0, 0, ',', ' ') }}</p>
            </div>
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-card lg:col-span-2 flex flex-col">
        <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Net reversé aux clients</p>
        <p class="mt-2 text-4xl font-extrabold text-emerald-600">{{ number_format($globals->net_clients ?? 0, 0, ',', ' ') }} <span class="text-base text-slate-500">XOF</span></p>
        <p class="mt-1 text-xs text-slate-500">après commissions et taxes</p>

        <div class="mt-auto pt-6">
            <canvas id="splitChart" height="120"></canvas>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900">Commission par banque</h3>
            <span class="text-xs text-slate-500">{{ count($byBank) }} banques</span>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($byBank as $row)
                <div class="px-6 py-3">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-900">{{ $row->bank->name ?? '—' }}</p>
                        <p class="text-sm font-bold text-emerald-700">{{ number_format($row->commission, 0, ',', ' ') }}</p>
                    </div>
                    <div class="flex items-center justify-between text-xs text-slate-500 mt-1">
                        <span>{{ $row->nb }} factures • Volume {{ number_format($row->volume, 0, ',', ' ') }}</span>
                    </div>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-sm text-slate-500">Aucune donnée.</div>
            @endforelse
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
        <div class="px-6 py-4 border-b border-slate-100"><h3 class="font-bold text-slate-900">Top 10 sociétés débitrices</h3></div>
        <div class="divide-y divide-slate-100">
            @forelse($byDebtor as $row)
                <div class="px-6 py-3">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-900 truncate">{{ $row->debtorCompany->legal_name ?? '—' }}</p>
                        <p class="text-sm font-medium text-slate-900">{{ number_format($row->volume, 0, ',', ' ') }}</p>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">{{ $row->nb }} factures • Commissions totales {{ number_format($row->total_commission, 0, ',', ' ') }}</p>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-sm text-slate-500">Aucune donnée.</div>
            @endforelse
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
        <div class="px-6 py-4 border-b border-slate-100"><h3 class="font-bold text-slate-900">Top 10 entreprises clientes</h3></div>
        <div class="divide-y divide-slate-100">
            @forelse($byClient as $row)
                <div class="px-6 py-3">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-900 truncate">{{ $row->clientCompany->legal_name ?? '—' }}</p>
                        <p class="text-sm font-bold text-emerald-700">{{ number_format($row->net_received, 0, ',', ' ') }}</p>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">{{ $row->nb }} factures • Commissions payées {{ number_format($row->paid_commission, 0, ',', ' ') }}</p>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-sm text-slate-500">Aucune donnée.</div>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('splitChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Banque', 'Assurance', 'Admin', 'Taxes'],
            datasets: [{
                data: [
                    {{ $globals->bank_total ?? 0 }},
                    {{ $globals->insurance_total ?? 0 }},
                    {{ $globals->admin_total ?? 0 }},
                    {{ $globals->tax_total ?? 0 }},
                ],
                backgroundColor: ['#1c40f5','#10b981','#a855f7','#f59e0b'],
                borderWidth: 0,
                hoverOffset: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 12, usePointStyle: true } },
                tooltip: { callbacks: { label: c => c.label + ': ' + Math.round(c.raw).toLocaleString('fr') + ' XOF' } }
            }
        }
    });
});
</script>
@endpush
@endsection
