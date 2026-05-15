@extends('layouts.app')
@section('page_title', $bank->name)
@section('page_subtitle', 'Banque affiliée • ' . $bank->code)
@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <div class="px-6 py-5 border-b border-slate-100"><h3 class="font-bold text-slate-900">Informations</h3></div>
            <div class="p-6 grid md:grid-cols-2 gap-4 text-sm">
                <div><p class="text-xs text-slate-500 uppercase">Code</p><p class="font-mono text-slate-900">{{ $bank->code }}</p></div>
                <div><p class="text-xs text-slate-500 uppercase">SWIFT</p><p class="font-mono text-slate-900">{{ $bank->swift_code }}</p></div>
                <div><p class="text-xs text-slate-500 uppercase">Pays</p><p class="text-slate-900">{{ $bank->country }}</p></div>
                <div><p class="text-xs text-slate-500 uppercase">Email</p><p class="text-slate-900">{{ $bank->email }}</p></div>
                <div class="md:col-span-2"><p class="text-xs text-slate-500 uppercase">Adresse</p><p class="text-slate-900">{{ $bank->address }}, {{ $bank->city }}</p></div>
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <div class="px-6 py-5 border-b border-slate-100"><h3 class="font-bold text-slate-900">Sociétés débitrices liées</h3></div>
            <div class="divide-y divide-slate-100">
                @forelse($bank->debtorCompanies as $d)
                    <div class="px-6 py-3 flex justify-between"><span class="text-sm font-medium">{{ $d->legal_name }}</span><span class="text-xs text-slate-500">{{ number_format($d->global_quota, 0, ',', ' ') }} XOF</span></div>
                @empty<div class="px-6 py-6 text-sm text-slate-500">Aucune relation.</div>@endforelse
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <div class="px-6 py-5 border-b border-slate-100"><h3 class="font-bold text-slate-900">Clients rattachés</h3></div>
            <div class="divide-y divide-slate-100">
                @forelse($bank->clientCompanies as $c)
                    <div class="px-6 py-3 flex justify-between"><span class="text-sm font-medium">{{ $c->legal_name }}</span><span class="text-xs">{{ $c->status }}</span></div>
                @empty<div class="px-6 py-6 text-sm text-slate-500">Aucun client.</div>@endforelse
            </div>
        </div>
    </div>

    <div>
        <div class="rounded-2xl bg-white border border-slate-200 shadow-card p-6">
            <h3 class="font-bold text-slate-900">Utilisateurs</h3>
            <div class="mt-4 space-y-3">
                @foreach($bank->users as $user)
                    <div>
                        <p class="text-sm font-medium text-slate-900">{{ $user->full_name }}</p>
                        <p class="text-xs text-slate-500">{{ $user->email }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
