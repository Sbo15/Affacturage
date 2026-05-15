@extends('layouts.app')
@section('page_title', 'Banques affiliées')
@section('content')
<div class="rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-col md:flex-row gap-3 md:items-center md:justify-between">
        <form method="GET" class="flex flex-wrap gap-3 flex-1">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher..." class="flex-1 max-w-md rounded-lg border-slate-300 text-sm">
            <button class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium">Filtrer</button>
        </form>
        <a href="{{ route('admin.banks.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg gradient-brand text-white text-sm font-semibold shadow-soft">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouvelle banque
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Nom</th>
                    <th class="text-left px-6 py-3 font-medium">Code</th>
                    <th class="text-left px-6 py-3 font-medium">SWIFT</th>
                    <th class="text-right px-6 py-3 font-medium">Utilisateurs</th>
                    <th class="text-right px-6 py-3 font-medium">Clients</th>
                    <th class="text-right px-6 py-3 font-medium">Factures</th>
                    <th class="text-center px-6 py-3 font-medium">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($banks as $bank)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3"><a href="{{ route('admin.banks.show', $bank) }}" class="font-medium text-brand-600 hover:underline">{{ $bank->name }}</a></td>
                        <td class="px-6 py-3 text-slate-700 font-mono text-xs">{{ $bank->code }}</td>
                        <td class="px-6 py-3 text-slate-700 font-mono text-xs">{{ $bank->swift_code }}</td>
                        <td class="px-6 py-3 text-right">{{ $bank->users_count }}</td>
                        <td class="px-6 py-3 text-right">{{ $bank->client_companies_count }}</td>
                        <td class="px-6 py-3 text-right">{{ $bank->invoices_count }}</td>
                        <td class="px-6 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $bank->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">{{ $bank->status }}</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($banks->hasPages())<div class="px-6 py-4 border-t border-slate-100">{{ $banks->links() }}</div>@endif
</div>
@endsection
