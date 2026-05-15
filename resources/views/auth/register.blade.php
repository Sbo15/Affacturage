@extends('layouts.app')
@section('content')
<div class="min-h-screen bg-slate-50">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-6 py-5 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl gradient-brand flex items-center justify-center shadow-soft">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l4-8 4 14 4-6 6 0"/></svg>
                </span>
                <span class="text-lg font-bold text-slate-900">Affacturage</span>
            </a>
            <p class="text-sm text-slate-500">Déjà inscrit ? <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:underline">Se connecter</a></p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-10">
        <div class="text-center max-w-2xl mx-auto">
            <p class="text-sm font-semibold text-brand-600 uppercase tracking-wider">Inscription entreprise</p>
            <h1 class="mt-2 text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Créez votre compte client</h1>
            <p class="mt-3 text-slate-600">Renseignez les informations légales de votre entreprise. Votre compte sera activé après validation par l'administration.</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="mt-10 bg-white rounded-2xl shadow-soft border border-slate-200">
            @csrf
            <div class="px-6 lg:px-10 py-8 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-900">Identité du déposant</h2>
                <p class="text-sm text-slate-500 mt-1">Ce sera le contact principal pour votre compte.</p>
                <div class="mt-6 grid md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Prénom *</label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                        @error('first_name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Nom *</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                        @error('last_name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Fonction</label>
                        <input type="text" name="job_title" value="{{ old('job_title') }}" placeholder="Directeur Financier, Comptable..." class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Téléphone *</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                    </div>
                </div>
            </div>

            <div class="px-6 lg:px-10 py-8 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-900">Société</h2>
                <p class="text-sm text-slate-500 mt-1">Informations légales de votre entreprise.</p>
                <div class="mt-6 grid md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Raison sociale *</label>
                        <input type="text" name="company_name" value="{{ old('company_name') }}" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Identifiant fiscal *</label>
                        <input type="text" name="fiscal_id" value="{{ old('fiscal_id') }}" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">RIB</label>
                        <input type="text" name="rib" value="{{ old('rib') }}" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Type d'entreprise *</label>
                        <select name="company_type" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                            <option value="TPE">TPE</option>
                            <option value="PME" selected>PME</option>
                            <option value="ETI">ETI</option>
                            <option value="GE">Grande entreprise</option>
                            <option value="AUTRE">Autre</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Pays de résidence *</label>
                        <input type="text" name="country" value="{{ old('country', 'Côte d\'Ivoire') }}" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Adresse *</label>
                        <input type="text" name="address" value="{{ old('address') }}" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Banque de rattachement *</label>
                        <select name="bank_id" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                            <option value="">-- Sélectionnez votre banque --</option>
                            @foreach($banks as $bank)
                                <option value="{{ $bank->id }}" {{ old('bank_id') == $bank->id ? 'selected' : '' }}>{{ $bank->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="px-6 lg:px-10 py-8 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-900">Identifiants</h2>
                <div class="mt-6 grid md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Adresse email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Mot de passe *</label>
                        <input type="password" name="password" required minlength="8" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                        <p class="text-xs text-slate-500 mt-1">Minimum 8 caractères</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Confirmation *</label>
                        <input type="password" name="password_confirmation" required minlength="8" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                    </div>
                </div>
            </div>

            <div class="px-6 lg:px-10 py-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-xs text-slate-500">En soumettant ce formulaire, vous acceptez les conditions générales d'utilisation.</p>
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-lg gradient-brand text-white font-semibold text-sm shadow-soft hover:opacity-95 transition">
                    Créer mon compte
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </button>
            </div>
        </form>
    </main>
</div>
@endsection
