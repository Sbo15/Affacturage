@extends('layouts.app')
@section('page_title', 'Tableau de bord administrateur')
@section('page_subtitle', 'Vue globale de la plateforme')
@section('content')

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <x-stat-card label="Banques affiliées" :value="$totals['banks']" icon="building-library" color="indigo" hint="{{ $totals['banks_active'] }} actives" />
    <x-stat-card label="Sociétés débitrices" :value="$totals['debtors']" icon="chart-pie" color="purple" />
    <x-stat-card label="Clients" :value="$totals['clients']" icon="users" color="emerald" hint="{{ $totals['clients_pending'] }} en attente" />
    <x-stat-card label="Factures" :value="$totals['invoices_total']" icon="document-text" color="brand" hint="{{ number_format($totals['invoices_amount'], 0, ',', ' ') }} XOF traités" />
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
    <div class="lg:col-span-2 rounded-2xl bg-white border border-slate-200 shadow-card">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900">Répartition des factures</h3>
            <a href="{{ route('admin.invoices.index') }}" class="text-xs text-brand-600 hover:underline font-medium">Voir tout →</a>
        </div>
        <div class="p-6 grid grid-cols-2 md:grid-cols-4 gap-3">
            @foreach(\App\Models\Invoice::STATUSES as $key => $label)
                @php $count = $statusCounts[$key]->total ?? 0; $amount = $statusCounts[$key]->amount ?? 0; @endphp
                <div class="rounded-xl bg-slate-50 p-4 hover:bg-slate-100 transition">
                    <p class="text-xs text-slate-500 font-medium uppercase tracking-wider">{{ $label }}</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900">{{ $count }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ number_format((float)$amount, 0, ',', ' ') }} XOF</p>
                </div>
            @endforeach
        </div>
    </div>

    <div class="rounded-2xl bg-gradient-to-br from-brand-600 to-brand-800 text-white shadow-soft p-6">
        <p class="text-xs text-brand-100 font-semibold uppercase tracking-wider">Revenus & commissions</p>
        <p class="mt-2 text-3xl font-extrabold">{{ number_format((float)($commissions->admin_total ?? 0), 0, ',', ' ') }} <span class="text-base font-medium text-brand-100">XOF</span></p>
        <p class="text-xs text-brand-100 mt-1">Commission administrative cumulée</p>

        <div class="mt-6 space-y-3">
            <div class="flex items-center justify-between text-sm">
                <span class="text-brand-100">Commission banque</span>
                <span class="font-semibold">{{ number_format((float)($commissions->bank_total ?? 0), 0, ',', ' ') }}</span>
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="text-brand-100">Commission assurance</span>
                <span class="font-semibold">{{ number_format((float)($commissions->insurance_total ?? 0), 0, ',', ' ') }}</span>
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="text-brand-100">Taxes (TAF)</span>
                <span class="font-semibold">{{ number_format((float)($commissions->tax_total ?? 0), 0, ',', ' ') }}</span>
            </div>
            <div class="pt-3 border-t border-white/20 flex items-center justify-between">
                <span class="text-sm text-brand-100">Total financé</span>
                <span class="font-bold">{{ number_format($totals['paid_amount'], 0, ',', ' ') }} XOF</span>
            </div>
        </div>
    </div>
</div>

<div class="mt-6">
    <x-dashboard-charts />
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
    <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900">Comptes clients en attente</h3>
            <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold ring-1 ring-amber-100">{{ $totals['clients_pending'] }} en attente</span>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($pendingClients as $client)
                <div class="px-6 py-3 flex items-center justify-between gap-3 hover:bg-slate-50">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-slate-900 truncate">{{ $client->legal_name }}</p>
                        <p class="text-xs text-slate-500">{{ $client->code }} • {{ $client->company_type }}</p>
                    </div>
                    <a href="{{ route('admin.clients.show', $client) }}" class="text-xs font-semibold text-brand-600 hover:underline">Examiner →</a>
                </div>
            @empty
                <div class="px-6 py-10 text-center text-sm text-slate-500">Aucun compte en attente.</div>
            @endforelse
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
        <div class="px-6 py-4 border-b border-slate-100">
            <h3 class="font-bold text-slate-900">Utilisation des quotas</h3>
            <p class="text-xs text-slate-500 mt-0.5">Top 5 sociétés débitrices</p>
        </div>
        <div class="p-6 space-y-4">
            @forelse($quotaUsage as $debtor)
                @php $pct = $debtor->global_quota > 0 ? min(100, ($debtor->used_quota / $debtor->global_quota) * 100) : 0; @endphp
                <div>
                    <div class="flex items-center justify-between text-sm mb-1">
                        <span class="font-medium text-slate-900 truncate">{{ $debtor->legal_name }}</span>
                        <span class="text-xs text-slate-500">{{ number_format($pct, 1) }}%</span>
                    </div>
                    <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full {{ $pct > 80 ? 'bg-rose-500' : ($pct > 50 ? 'bg-amber-500' : 'bg-emerald-500') }}" style="width: {{ $pct }}%"></div>
                    </div>
                    <div class="flex items-center justify-between text-xs text-slate-500 mt-1">
                        <span>{{ number_format($debtor->used_quota, 0, ',', ' ') }} / {{ number_format($debtor->global_quota, 0, ',', ' ') }} XOF</span>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500 text-center">Aucune donnée de quota.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="mt-6 rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h3 class="font-bold text-slate-900">Dernières factures</h3>
        <a href="{{ route('admin.invoices.index') }}" class="text-xs text-brand-600 hover:underline font-medium">Voir tout →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Référence</th>
                    <th class="text-left px-6 py-3 font-medium">Client</th>
                    <th class="text-left px-6 py-3 font-medium">Débiteur</th>
                    <th class="text-left px-6 py-3 font-medium">Banque</th>
                    <th class="text-right px-6 py-3 font-medium">Montant</th>
                    <th class="text-center px-6 py-3 font-medium">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentInvoices as $inv)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3"><a href="{{ route('admin.invoices.show', $inv) }}" class="font-medium text-brand-600 hover:underline">{{ $inv->reference_internal }}</a></td>
                        <td class="px-6 py-3 text-slate-700">{{ $inv->clientCompany->legal_name ?? '—' }}</td>
                        <td class="px-6 py-3 text-slate-700">{{ $inv->debtorCompany->legal_name ?? '—' }}</td>
                        <td class="px-6 py-3 text-slate-700">{{ $inv->bank->short_name ?? $inv->bank->name ?? '—' }}</td>
                        <td class="px-6 py-3 text-right font-medium text-slate-900"><x-money :value="$inv->amount" /></td>
                        <td class="px-6 py-3 text-center"><x-status-badge :status="$inv->status" /></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">Aucune facture pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
