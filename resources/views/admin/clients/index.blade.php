@extends('layouts.app')
@section('page_title', 'Entreprises clientes')
@section('content')
<div class="rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher..." class="flex-1 max-w-md rounded-lg border-slate-300 text-sm">
            <select name="status" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous</option>
                <option value="pending" @selected(request('status') === 'pending')>En attente</option>
                <option value="active" @selected(request('status') === 'active')>Actifs</option>
                <option value="suspended" @selected(request('status') === 'suspended')>Suspendus</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Rejetés</option>
            </select>
            <button class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium">Filtrer</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Entreprise</th>
                    <th class="text-left px-6 py-3 font-medium">Type</th>
                    <th class="text-left px-6 py-3 font-medium">Banque</th>
                    <th class="text-left px-6 py-3 font-medium">Contact</th>
                    <th class="text-center px-6 py-3 font-medium">KYC</th>
                    <th class="text-center px-6 py-3 font-medium">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($clients as $client)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3">
                            <a href="{{ route('admin.clients.show', $client) }}" class="font-medium text-brand-600 hover:underline">{{ $client->legal_name }}</a>
                            <p class="text-xs text-slate-500">{{ $client->code }}</p>
                        </td>
                        <td class="px-6 py-3 text-slate-700">{{ $client->company_type }}</td>
                        <td class="px-6 py-3 text-slate-700">{{ $client->bank->short_name ?? $client->bank->name ?? '—' }}</td>
                        <td class="px-6 py-3 text-xs text-slate-500">{{ $client->email }}</td>
                        <td class="px-6 py-3 text-center"><span class="text-xs">{{ $client->kyc_status }}</span></td>
                        <td class="px-6 py-3 text-center">
                            @php $s = $client->status; @endphp
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ ['pending'=>'bg-amber-50 text-amber-700','active'=>'bg-emerald-50 text-emerald-700','suspended'=>'bg-rose-50 text-rose-700','rejected'=>'bg-slate-100 text-slate-700'][$s] ?? 'bg-slate-100 text-slate-700' }}">{{ $s }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-16 text-center text-sm text-slate-500">Aucun client trouvé.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($clients->hasPages())<div class="px-6 py-4 border-t border-slate-100">{{ $clients->links() }}</div>@endif
</div>
@endsection
