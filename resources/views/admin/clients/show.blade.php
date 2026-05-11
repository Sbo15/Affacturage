@extends('layouts.app')
@section('page_title', $client->legal_name)
@section('page_subtitle', 'Entreprise cliente • ' . $client->code)
@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <div class="px-6 py-5 border-b border-slate-100">
                <h3 class="font-bold text-slate-900">Informations légales</h3>
            </div>
            <div class="p-6 grid md:grid-cols-2 gap-4 text-sm">
                <div><p class="text-xs text-slate-500 uppercase tracking-wider">Type</p><p class="font-medium text-slate-900">{{ $client->company_type }}</p></div>
                <div><p class="text-xs text-slate-500 uppercase tracking-wider">Identifiant fiscal</p><p class="font-medium text-slate-900">{{ $client->fiscal_id ?? '—' }}</p></div>
                <div><p class="text-xs text-slate-500 uppercase tracking-wider">RIB</p><p class="font-medium text-slate-900 font-mono text-xs">{{ $client->rib ?? '—' }}</p></div>
                <div><p class="text-xs text-slate-500 uppercase tracking-wider">Banque</p><p class="font-medium text-slate-900">{{ $client->bank->name ?? '—' }}</p></div>
                <div><p class="text-xs text-slate-500 uppercase tracking-wider">Téléphone</p><p class="font-medium text-slate-900">{{ $client->phone }}</p></div>
                <div><p class="text-xs text-slate-500 uppercase tracking-wider">Email</p><p class="font-medium text-slate-900">{{ $client->email }}</p></div>
                <div class="md:col-span-2"><p class="text-xs text-slate-500 uppercase tracking-wider">Adresse</p><p class="font-medium text-slate-900">{{ $client->address }}, {{ $client->city }}, {{ $client->country }}</p></div>
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <div class="px-6 py-5 border-b border-slate-100"><h3 class="font-bold text-slate-900">Utilisateurs</h3></div>
            <div class="divide-y divide-slate-100">
                @foreach($client->users as $user)
                    <div class="px-6 py-3 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-900">{{ $user->full_name }}{{ $user->is_primary_contact ? ' ⭐' : '' }}</p>
                            <p class="text-xs text-slate-500">{{ $user->email }} • {{ $user->job_title }}</p>
                        </div>
                        <span class="text-xs text-slate-500">{{ $user->status }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <div class="px-6 py-5 border-b border-slate-100"><h3 class="font-bold text-slate-900">Factures récentes</h3></div>
            <div class="divide-y divide-slate-100">
                @forelse($client->invoices as $inv)
                    <div class="px-6 py-3 flex items-center justify-between">
                        <div><p class="text-sm font-medium text-slate-900">{{ $inv->invoice_number }}</p><p class="text-xs text-slate-500">{{ $inv->reference_internal }}</p></div>
                        <div class="text-sm font-medium"><x-money :value="$inv->amount" /></div>
                        <x-status-badge :status="$inv->status" />
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-slate-500">Aucune facture.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-2xl bg-white border border-slate-200 shadow-card p-6">
            <h3 class="font-bold text-slate-900">Statut du compte</h3>
            <p class="mt-2 text-sm text-slate-600">Actuellement : <span class="font-medium">{{ $client->status }}</span></p>

            <div class="mt-4 space-y-2">
                @if($client->status === 'pending')
                    <form action="{{ route('admin.clients.activate', $client) }}" method="POST">
                        @csrf
                        <button class="w-full px-4 py-2.5 rounded-lg bg-emerald-600 text-white font-semibold text-sm hover:bg-emerald-700">✓ Activer le compte</button>
                    </form>
                    <form action="{{ route('admin.clients.reject', $client) }}" method="POST" class="space-y-2">
                        @csrf
                        <textarea name="reason" rows="2" placeholder="Motif de rejet..." required class="block w-full rounded-lg border-slate-300 text-xs"></textarea>
                        <button class="w-full px-4 py-2 rounded-lg border border-rose-200 text-rose-700 font-semibold text-xs hover:bg-rose-50">Rejeter</button>
                    </form>
                @elseif($client->status === 'active')
                    <form action="{{ route('admin.clients.block', $client) }}" method="POST" onsubmit="return confirm('Bloquer ce compte ?')">
                        @csrf
                        <button class="w-full px-4 py-2 rounded-lg border border-amber-200 text-amber-700 font-semibold text-xs hover:bg-amber-50">Suspendre</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 shadow-card p-6">
            <h3 class="font-bold text-slate-900">KYC</h3>
            <p class="mt-2 text-sm text-slate-600">Statut : <span class="font-medium">{{ $client->latestKyc->status ?? 'Non démarré' }}</span></p>
            @if($client->latestKyc)
                <p class="mt-2 text-xs text-slate-500">Soumis le {{ $client->latestKyc->submitted_at?->format('d M Y H:i') }}</p>
            @endif
        </div>
    </div>
</div>
@endsection
