@extends('layouts.app')
@section('page_title', 'Factures à traiter')
@section('content')
<div class="rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher..." class="flex-1 max-w-md rounded-lg border-slate-300 text-sm">
            <select name="status" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous les statuts</option>
                @foreach($statuses as $key => $label)<option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>@endforeach
            </select>
            <button class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium">Filtrer</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Référence</th>
                    <th class="text-left px-6 py-3 font-medium">Client</th>
                    <th class="text-left px-6 py-3 font-medium">Débiteur</th>
                    <th class="text-left px-6 py-3 font-medium">Échéance</th>
                    <th class="text-right px-6 py-3 font-medium">Montant</th>
                    <th class="text-right px-6 py-3 font-medium">Commission</th>
                    <th class="text-center px-6 py-3 font-medium">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($invoices as $inv)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3"><a href="{{ route('bank.invoices.show', $inv) }}" class="font-medium text-brand-600 hover:underline">{{ $inv->reference_internal }}</a><p class="text-xs text-slate-500">{{ $inv->invoice_number }}</p></td>
                        <td class="px-6 py-3 text-slate-700">{{ $inv->clientCompany->legal_name }}</td>
                        <td class="px-6 py-3 text-slate-700">{{ $inv->debtorCompany->legal_name }}</td>
                        <td class="px-6 py-3 text-slate-700">{{ $inv->due_date->format('d M Y') }}</td>
                        <td class="px-6 py-3 text-right font-medium"><x-money :value="$inv->amount" /></td>
                        <td class="px-6 py-3 text-right text-emerald-700 font-medium">{{ number_format($inv->bank_commission ?? 0, 0, ',', ' ') }}</td>
                        <td class="px-6 py-3 text-center"><x-status-badge :status="$inv->status" /></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-16 text-center text-sm text-slate-500">Aucune facture trouvée</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($invoices->hasPages())<div class="px-6 py-4 border-t border-slate-100">{{ $invoices->links() }}</div>@endif
</div>
@endsection
