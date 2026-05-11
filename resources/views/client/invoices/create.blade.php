@extends('layouts.app')
@section('page_title', 'Nouvelle facture')
@section('page_subtitle', 'Déposez votre créance pour financement')
@section('content')

<form action="{{ route('client.invoices.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-card border border-slate-200">
    @csrf
    <div class="px-6 lg:px-10 py-8 border-b border-slate-100">
        <h2 class="text-lg font-bold text-slate-900">Informations de la facture</h2>
        <p class="text-sm text-slate-500 mt-1">Renseignez les détails de la créance à financer.</p>
        <div class="mt-6 grid md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">N° de facture *</label>
                <input type="text" name="invoice_number" value="{{ old('invoice_number') }}" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Référence interne</label>
                <input type="text" name="reference" value="{{ old('reference') }}" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Objet de la facture *</label>
                <input type="text" name="object" value="{{ old('object') }}" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm" placeholder="ex: Prestations de service - mois de mai 2026">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Date de facturation *</label>
                <input type="date" name="issue_date" value="{{ old('issue_date', now()->toDateString()) }}" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Date d'échéance *</label>
                <input type="date" name="due_date" value="{{ old('due_date') }}" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
            </div>
        </div>
    </div>

    <div class="px-6 lg:px-10 py-8 border-b border-slate-100">
        <h2 class="text-lg font-bold text-slate-900">Débiteur et montants</h2>
        <p class="text-sm text-slate-500 mt-1">Sélectionnez la société débitrice et indiquez le montant.</p>
        <div class="mt-6 grid md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Société débitrice *</label>
                <select name="debtor_company_id" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                    <option value="">-- Sélectionnez --</option>
                    @foreach($debtors as $d)
                        <option value="{{ $d->id }}" {{ old('debtor_company_id') == $d->id ? 'selected' : '' }}>{{ $d->legal_name }} ({{ $d->code }})</option>
                    @endforeach
                </select>
                <p class="text-xs text-slate-500 mt-1">Seuls les débiteurs liés à votre banque ({{ $client->bank->name ?? '' }}) apparaissent.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Montant de la facture (XOF) *</label>
                <input type="number" step="0.01" name="amount" value="{{ old('amount') }}" required min="1" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm font-mono">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Montant de vente net</label>
                <input type="number" step="0.01" name="net_sale_amount" value="{{ old('net_sale_amount') }}" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm font-mono">
            </div>
        </div>
    </div>

    <div class="px-6 lg:px-10 py-8 border-b border-slate-100">
        <h2 class="text-lg font-bold text-slate-900">Justificatif</h2>
        <p class="text-sm text-slate-500 mt-1">Joignez le PDF de la facture originale.</p>
        <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" class="mt-4 block w-full text-sm text-slate-700 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100">

        <div class="mt-6">
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Notes (interne)</label>
            <textarea name="notes" rows="3" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">{{ old('notes') }}</textarea>
        </div>
    </div>

    <div class="px-6 lg:px-10 py-6 flex flex-col sm:flex-row items-center justify-between gap-3">
        <a href="{{ route('client.invoices.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">Annuler</a>
        <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-lg gradient-brand text-white font-semibold text-sm shadow-soft hover:opacity-95">
            Enregistrer en brouillon
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </button>
    </div>
</form>
@endsection
