@extends('layouts.app')
@section('page_title', 'Nouvelle banque')
@section('content')
<form action="{{ route('admin.banks.store') }}" method="POST" class="bg-white rounded-2xl shadow-card border border-slate-200 max-w-3xl">
    @csrf
    <div class="px-6 lg:px-10 py-8 border-b border-slate-100">
        <h2 class="text-lg font-bold text-slate-900">Informations bancaires</h2>
        <div class="mt-6 grid md:grid-cols-2 gap-5">
            <div><label class="block text-sm font-medium mb-1.5">Code *</label><input name="code" required class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div><label class="block text-sm font-medium mb-1.5">SWIFT</label><input name="swift_code" class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div class="md:col-span-2"><label class="block text-sm font-medium mb-1.5">Nom complet *</label><input name="name" required class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div><label class="block text-sm font-medium mb-1.5">Nom court</label><input name="short_name" class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div><label class="block text-sm font-medium mb-1.5">Pays *</label><input name="country" value="Côte d'Ivoire" required class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div><label class="block text-sm font-medium mb-1.5">Ville</label><input name="city" class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div><label class="block text-sm font-medium mb-1.5">Téléphone</label><input name="phone" class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div><label class="block text-sm font-medium mb-1.5">Email</label><input type="email" name="email" class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div><label class="block text-sm font-medium mb-1.5">Site web</label><input type="url" name="website" class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div class="md:col-span-2"><label class="block text-sm font-medium mb-1.5">Adresse</label><input name="address" class="block w-full rounded-lg border-slate-300 text-sm"></div>
        </div>
    </div>
    <div class="px-6 lg:px-10 py-8 border-b border-slate-100">
        <h2 class="text-lg font-bold text-slate-900">Administrateur principal</h2>
        <div class="mt-6 grid md:grid-cols-2 gap-5">
            <div><label class="block text-sm font-medium mb-1.5">Prénom *</label><input name="admin_first_name" required class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div><label class="block text-sm font-medium mb-1.5">Nom *</label><input name="admin_last_name" required class="block w-full rounded-lg border-slate-300 text-sm"></div>
            <div class="md:col-span-2"><label class="block text-sm font-medium mb-1.5">Email *</label><input type="email" name="admin_email" required class="block w-full rounded-lg border-slate-300 text-sm"></div>
        </div>
    </div>
    <div class="px-6 lg:px-10 py-6 flex justify-end gap-3">
        <a href="{{ route('admin.banks.index') }}" class="text-sm font-medium text-slate-500">Annuler</a>
        <button class="px-6 py-2.5 rounded-lg gradient-brand text-white font-semibold text-sm shadow-soft">Créer la banque</button>
    </div>
</form>
@endsection
