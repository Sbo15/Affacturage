@extends('layouts.app')
@section('page_title', 'Nouvelle société débitrice')
@section('content')
<form action="{{ route('admin.debtors.store') }}" method="POST" class="bg-white rounded-2xl shadow-card border border-slate-200 max-w-3xl">
    @csrf
    <div class="px-6 lg:px-10 py-8 border-b border-slate-100">
        <h2 class="text-lg font-bold text-slate-900">Identification</h2>
        <div class="mt-6 grid md:grid-cols-2 gap-5">
            <div><label class="block text-sm font-medium mb-1.5">Code *</label><input name="code" required class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div><label class="block text-sm font-medium mb-1.5">ID fiscal</label><input name="fiscal_id" class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div class="md:col-span-2"><label class="block text-sm font-medium mb-1.5">Raison sociale *</label><input name="legal_name" required class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div><label class="block text-sm font-medium mb-1.5">Pays *</label><input name="country" value="Côte d'Ivoire" required class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div><label class="block text-sm font-medium mb-1.5">Ville</label><input name="city" class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div><label class="block text-sm font-medium mb-1.5">Téléphone</label><input name="phone" class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div><label class="block text-sm font-medium mb-1.5">Email</label><input type="email" name="email" class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div class="md:col-span-2"><label class="block text-sm font-medium mb-1.5">Adresse</label><input name="address" class="block w-full rounded-lg border-slate-300 text-sm"></div>
        </div>
    </div>
    <div class="px-6 lg:px-10 py-8 border-b border-slate-100">
        <h2 class="text-lg font-bold text-slate-900">Quota</h2>
        <div class="mt-6 grid md:grid-cols-3 gap-5">
            <div class="md:col-span-2"><label class="block text-sm font-medium mb-1.5">Quota global *</label><input type="number" step="0.01" name="global_quota" required class="block w-full rounded-lg border-slate-300 text-sm font-mono"></div>
            <div><label class="block text-sm font-medium mb-1.5">Devise *</label><select name="quota_currency" required class="block w-full rounded-lg border-slate-300 text-sm"><option value="XOF">XOF</option><option value="EUR">EUR</option><option value="USD">USD</option></select></div>
        </div>
        <div class="mt-5">
            <label class="block text-sm font-medium mb-2">Banques affiliées</label>
            <div class="grid grid-cols-2 gap-2">
                @foreach($banks as $b)
                    <label class="flex items-center gap-2 text-sm p-2 rounded-lg border border-slate-200">
                        <input type="checkbox" name="banks[]" value="{{ $b->id }}" class="rounded text-brand-600">
                        {{ $b->name }}
                    </label>
                @endforeach
            </div>
        </div>
    </div>
    <div class="px-6 lg:px-10 py-8 border-b border-slate-100">
        <h2 class="text-lg font-bold text-slate-900">Administrateur</h2>
        <div class="mt-6 grid md:grid-cols-2 gap-5">
            <div><label class="block text-sm font-medium mb-1.5">Prénom *</label><input name="admin_first_name" required class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div><label class="block text-sm font-medium mb-1.5">Nom *</label><input name="admin_last_name" required class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div class="md:col-span-2"><label class="block text-sm font-medium mb-1.5">Email *</label><input type="email" name="admin_email" required class="block w-full rounded-lg border-slate-300 text-sm"></div>
        </div>
    </div>
    <div class="px-6 lg:px-10 py-6 flex justify-end gap-3">
        <a href="{{ route('admin.debtors.index') }}" class="text-sm font-medium text-slate-500">Annuler</a>
        <button class="px-6 py-2.5 rounded-lg gradient-brand text-white font-semibold text-sm shadow-soft">Créer</button>
    </div>
</form>
@endsection
