@extends('layouts.app')
@section('page_title', 'Modifier la facture')
@section('page_subtitle', $invoice->reference_internal)
@section('content')
<form action="{{ route('client.invoices.update', $invoice) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-card border border-slate-200">
    @csrf @method('PUT')
    <div class="px-6 lg:px-10 py-8 border-b border-slate-100">
        <h2 class="text-lg font-bold text-slate-900">Informations de la facture</h2>
        <div class="mt-6 grid md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">N° de facture *</label>
                <input type="text" name="invoice_number" value="{{ old('invoice_number', $invoice->invoice_number) }}" required class="block w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Référence interne</label>
                <input type="text" name="reference" value="{{ old('reference', $invoice->reference) }}" class="block w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Objet *</label>
                <input type="text" name="object" value="{{ old('object', $invoice->object) }}" required class="block w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Date de facturation *</label>
                <input type="date" name="issue_date" value="{{ old('issue_date', $invoice->issue_date->toDateString()) }}" required class="block w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Échéance *</label>
                <input type="date" name="due_date" value="{{ old('due_date', $invoice->due_date->toDateString()) }}" required class="block w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Société débitrice *</label>
                <select name="debtor_company_id" required class="block w-full rounded-lg border-slate-300 text-sm">
                    @foreach($debtors as $d)
                        <option value="{{ $d->id }}" {{ $invoice->debtor_company_id == $d->id ? 'selected' : '' }}>{{ $d->legal_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Montant *</label>
                <input type="number" step="0.01" name="amount" value="{{ old('amount', $invoice->amount) }}" required class="block w-full rounded-lg border-slate-300 text-sm font-mono">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Net de vente</label>
                <input type="number" step="0.01" name="net_sale_amount" value="{{ old('net_sale_amount', $invoice->net_sale_amount) }}" class="block w-full rounded-lg border-slate-300 text-sm font-mono">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Justificatif (remplacer)</label>
                <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" class="block w-full text-sm">
                @if($invoice->document_name)
                    <p class="text-xs text-slate-500 mt-1">Actuel : {{ $invoice->document_name }}</p>
                @endif
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Notes</label>
                <textarea name="notes" rows="3" class="block w-full rounded-lg border-slate-300 text-sm">{{ old('notes', $invoice->notes) }}</textarea>
            </div>
        </div>
    </div>
    <div class="px-6 lg:px-10 py-6 flex justify-end gap-3">
        <a href="{{ route('client.invoices.show', $invoice) }}" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-900">Annuler</a>
        <button class="px-6 py-2.5 rounded-lg gradient-brand text-white font-semibold text-sm shadow-soft">Enregistrer</button>
    </div>
</form>
@endsection
