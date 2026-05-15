@extends('layouts.app')
@section('page_title', 'Mes factures')
@section('page_subtitle', 'Suivi de toutes vos factures')
@section('content')

<div class="rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-col md:flex-row gap-3 md:items-center md:justify-between">
        <form method="GET" class="flex flex-wrap gap-3 flex-1">
            <div class="relative flex-1 max-w-md">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4-4m0 0a8 8 0 10-12 0 8 8 0 0012 0z"/></svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher une facture..." class="block w-full pl-9 rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
            </div>
            <select name="status" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous les statuts</option>
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium hover:bg-slate-200">Filtrer</button>
        </form>
        <a href="{{ route('client.invoices.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg gradient-brand text-white text-sm font-semibold shadow-soft hover:opacity-95">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouvelle facture
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">N° facture</th>
                    <th class="text-left px-6 py-3 font-medium">Objet</th>
                    <th class="text-left px-6 py-3 font-medium">Débiteur</th>
                    <th class="text-left px-6 py-3 font-medium">Échéance</th>
                    <th class="text-right px-6 py-3 font-medium">Montant</th>
                    <th class="text-right px-6 py-3 font-medium">Net</th>
                    <th class="text-center px-6 py-3 font-medium">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($invoices as $inv)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3">
                            <a href="{{ route('client.invoices.show', $inv) }}" class="font-medium text-brand-600 hover:underline">{{ $inv->invoice_number }}</a>
                            <p class="text-xs text-slate-500">{{ $inv->reference_internal }}</p>
                        </td>
                        <td class="px-6 py-3 text-slate-700 max-w-xs truncate">{{ $inv->object }}</td>
                        <td class="px-6 py-3 text-slate-700">{{ $inv->debtorCompany->legal_name }}</td>
                        <td class="px-6 py-3 text-slate-700">{{ $inv->due_date->format('d M Y') }}</td>
                        <td class="px-6 py-3 text-right font-medium"><x-money :value="$inv->amount" /></td>
                        <td class="px-6 py-3 text-right text-emerald-700 font-medium">
                            @if($inv->net_amount_to_client)<x-money :value="$inv->net_amount_to_client" />@else <span class="text-slate-400">—</span> @endif
                        </td>
                        <td class="px-6 py-3 text-center"><x-status-badge :status="$inv->status" /></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-16 text-center text-sm text-slate-500">
                        <p class="font-medium">Aucune facture trouvée</p>
                        <a href="{{ route('client.invoices.create') }}" class="inline-block mt-2 text-brand-600 hover:underline">Créer ma première facture →</a>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($invoices->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">{{ $invoices->links() }}</div>
    @endif
</div>
@endsection
