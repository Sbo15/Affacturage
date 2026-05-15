@extends('layouts.app')
@section('content')
<div class="min-h-screen bg-slate-50">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-5xl mx-auto px-6 py-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl gradient-brand flex items-center justify-center shadow-soft">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l4-8 4 14 4-6 6 0"/></svg>
                </span>
                <span class="text-lg font-bold text-slate-900">Affacturage</span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="text-sm font-medium text-slate-500 hover:text-slate-900">Se déconnecter</button>
            </form>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-10">
        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-brand-50 border border-brand-100 text-brand-700 text-xs font-semibold mb-4">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2c0 5.523-4.477 10-10 10S2 17.523 2 12 6.477 2 12 2s10 4.477 10 10z"/></svg>
                Formulaire KYC obligatoire
            </div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Vérifions ensemble votre identité</h1>
            <p class="mt-3 text-slate-600 max-w-2xl mx-auto">Renseignez ces informations légales pour activer pleinement votre compte {{ $org->legal_name ?? $org->name ?? '' }}. Vos données sont sécurisées et confidentielles.</p>
        </div>

        @if($kyc && $kyc->status === 'submitted')
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 text-center">
                <p class="font-semibold text-amber-900">Votre dossier KYC a été soumis.</p>
                <p class="text-sm text-amber-700 mt-1">Notre équipe le traite dans les plus brefs délais.</p>
            </div>
        @else
            <form action="{{ route('kyc.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-soft border border-slate-200">
                @csrf
                <div class="px-6 lg:px-10 py-8 border-b border-slate-100">
                    <h2 class="text-lg font-bold text-slate-900">Identification légale</h2>
                    <div class="mt-6 grid md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Forme juridique *</label>
                            <select name="legal_form" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                                <option value="SARL">SARL</option><option value="SA">SA</option><option value="SAS">SAS</option><option value="EURL">EURL</option><option value="EI">Entrepreneur individuel</option><option value="Autre">Autre</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">N° de registre du commerce *</label>
                            <input type="text" name="registration_number" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Identifiant fiscal *</label>
                            <input type="text" name="tax_id" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Capital social</label>
                            <input type="text" name="capital" placeholder="ex: 10 000 000 XOF" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Secteur d'activité *</label>
                            <input type="text" name="activity_sector" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">CA annuel</label>
                                <input type="number" step="0.01" name="annual_revenue" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Effectif</label>
                                <input type="number" name="employees_count" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-6 lg:px-10 py-8 border-b border-slate-100">
                    <h2 class="text-lg font-bold text-slate-900">Direction</h2>
                    <div class="mt-6 grid md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Nom du dirigeant *</label>
                            <input type="text" name="manager_name" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Téléphone *</label>
                            <input type="tel" name="manager_phone" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Email *</label>
                            <input type="email" name="manager_email" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                        </div>
                    </div>
                </div>

                <div class="px-6 lg:px-10 py-8 border-b border-slate-100">
                    <h2 class="text-lg font-bold text-slate-900">Coordonnées et bancaire</h2>
                    <div class="mt-6 grid md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Adresse complète *</label>
                            <input type="text" name="company_address" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Ville *</label>
                            <input type="text" name="company_city" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Pays *</label>
                            <input type="text" name="company_country" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Compte bancaire principal</label>
                            <input type="text" name="bank_account" placeholder="IBAN ou RIB complet" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Bénéficiaires effectifs</label>
                            <textarea name="beneficial_owners" rows="3" placeholder="Listez les bénéficiaires effectifs détenant plus de 25% du capital." class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm"></textarea>
                        </div>
                    </div>
                </div>

                <div class="px-6 lg:px-10 py-8">
                    <h2 class="text-lg font-bold text-slate-900">Documents</h2>
                    <p class="text-sm text-slate-500 mt-1">Statuts, RCCM, attestation fiscale, pièce d'identité du dirigeant...</p>
                    <input type="file" name="documents[]" multiple accept=".pdf,.jpg,.jpeg,.png" class="mt-4 block w-full text-sm text-slate-700 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100">
                </div>

                <div class="px-6 lg:px-10 py-6 flex items-center justify-end gap-3 bg-slate-50 rounded-b-2xl">
                    <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-lg gradient-brand text-white font-semibold text-sm shadow-soft hover:opacity-95 transition">
                        Soumettre mon KYC
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </button>
                </div>
            </form>
        @endif
    </main>
</div>
@endsection
