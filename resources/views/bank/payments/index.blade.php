@extends('layouts.app')
@section('page_title', 'Historique des paiements')
@section('page_subtitle', 'Tous les paiements effectués par votre banque')
@section('content')

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-700 text-white p-5 shadow-soft">
        <p class="text-xs text-emerald-100 uppercase tracking-wider font-semibold">Total payé</p>
        <p class="mt-2 text-2xl font-extrabold">{{ number_format($totals['total_paid'], 0, ',', ' ') }}</p>
        <p class="text-xs text-emerald-100">XOF · cumulé</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card">
        <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Ce mois</p>
        <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ number_format($totals['this_month'], 0, ',', ' ') }}</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card">
        <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Cette année</p>
        <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ number_format($totals['this_year'], 0, ',', ' ') }}</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card">
        <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Paiements totaux</p>
        <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ $totals['count'] }}</p>
    </div>
</div>

<div class="rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100">
        <form method="GET" class="flex flex-wrap gap-3">
            <select name="status" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous statuts</option>
                <option value="completed" @selected(request('status')==='completed')>Effectué</option>
                <option value="processing" @selected(request('status')==='processing')>En cours</option>
                <option value="failed" @selected(request('status')==='failed')>Échec</option>
            </select>
            <select name="method" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous modes</option>
                <option value="transfer" @selected(request('method')==='transfer')>Virement</option>
                <option value="check" @selected(request('method')==='check')>Chèque</option>
                <option value="mobile_money" @selected(request('method')==='mobile_money')>Mobile Money</option>
                <option value="other" @selected(request('method')==='other')>Autre</option>
            </select>
            <input type="date" name="from" value="{{ request('from') }}" class="rounded-lg border-slate-300 text-sm">
            <input type="date" name="to" value="{{ request('to') }}" class="rounded-lg border-slate-300 text-sm">
            <button class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium">Filtrer</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Référence</th>
                    <th class="text-left px-6 py-3 font-medium">Facture</th>
                    <th class="text-left px-6 py-3 font-medium">Client</th>
                    <th class="text-left px-6 py-3 font-medium">Mode</th>
                    <th class="text-right px-6 py-3 font-medium">Montant</th>
                    <th class="text-left px-6 py-3 font-medium">Date</th>
                    <th class="text-center px-6 py-3 font-medium">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($payments as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3 font-mono text-xs text-slate-700">{{ $p->payment_reference }}</td>
                        <td class="px-6 py-3"><a href="{{ route('bank.invoices.show', $p->invoice_id) }}" class="text-xs text-brand-600 hover:underline">{{ $p->invoice->reference_internal ?? '—' }}</a></td>
                        <td class="px-6 py-3 text-slate-700">{{ $p->clientCompany->legal_name ?? '—' }}</td>
                        <td class="px-6 py-3 text-xs text-slate-500">{{ $p->payment_method }}</td>
                        <td class="px-6 py-3 text-right font-medium text-emerald-700">{{ number_format($p->amount, 0, ',', ' ') }}</td>
                        <td class="px-6 py-3 text-xs text-slate-700">{{ $p->payment_date?->format('d M Y') }}</td>
                        <td class="px-6 py-3 text-center">
                            @php $col = ['completed'=>'emerald','processing'=>'amber','failed'=>'rose','initiated'=>'blue','cancelled'=>'slate'][$p->status] ?? 'slate'; @endphp
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $col }}-50 text-{{ $col }}-700 ring-1 ring-{{ $col }}-100">{{ $p->status }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-16 text-center text-sm text-slate-500">Aucun paiement.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages())<div class="px-6 py-4 border-t border-slate-100">{{ $payments->links() }}</div>@endif
</div>
@endsection
