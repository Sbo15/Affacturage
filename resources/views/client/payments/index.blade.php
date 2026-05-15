@extends('layouts.app')
@section('page_title', 'Paiements reçus')
@section('page_subtitle', 'Historique de votre trésorerie')
@section('content')

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-700 text-white p-5 shadow-soft md:col-span-2">
        <p class="text-xs text-emerald-100 uppercase tracking-wider font-semibold">Total reçu</p>
        <p class="mt-2 text-4xl font-extrabold">{{ number_format($totals['total_received'], 0, ',', ' ') }}</p>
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
</div>

<div class="rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="date" name="from" value="{{ request('from') }}" class="rounded-lg border-slate-300 text-sm" placeholder="Du">
            <input type="date" name="to" value="{{ request('to') }}" class="rounded-lg border-slate-300 text-sm" placeholder="Au">
            <button class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium">Filtrer</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Référence paiement</th>
                    <th class="text-left px-6 py-3 font-medium">Facture</th>
                    <th class="text-left px-6 py-3 font-medium">Banque</th>
                    <th class="text-left px-6 py-3 font-medium">Mode</th>
                    <th class="text-left px-6 py-3 font-medium">Date</th>
                    <th class="text-right px-6 py-3 font-medium">Montant</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($payments as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3 font-mono text-xs text-slate-700">{{ $p->payment_reference }}</td>
                        <td class="px-6 py-3"><a href="{{ route('client.invoices.show', $p->invoice_id) }}" class="text-xs text-brand-600 hover:underline">{{ $p->invoice->reference_internal ?? '—' }}</a></td>
                        <td class="px-6 py-3 text-slate-700">{{ $p->bank->short_name ?? $p->bank->name ?? '—' }}</td>
                        <td class="px-6 py-3 text-xs text-slate-500">{{ $p->payment_method }}</td>
                        <td class="px-6 py-3 text-xs text-slate-700">{{ $p->payment_date?->format('d M Y') }}</td>
                        <td class="px-6 py-3 text-right font-bold text-emerald-700">+{{ number_format($p->amount, 0, ',', ' ') }} XOF</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-16 text-center text-sm text-slate-500">Aucun paiement reçu pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages())<div class="px-6 py-4 border-t border-slate-100">{{ $payments->links() }}</div>@endif
</div>
@endsection
