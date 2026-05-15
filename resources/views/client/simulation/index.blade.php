@extends('layouts.app')
@section('page_title', 'Simulation financière')
@section('page_subtitle', 'Estimez votre net client avant de soumettre une facture')
@section('content')

<div x-data="simulator()" x-init="init()" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1 rounded-2xl bg-white border border-slate-200 shadow-card p-6">
        <h3 class="font-bold text-slate-900 mb-4">Données de la facture</h3>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Montant de la facture (XOF)</label>
                <input type="number" min="0" step="0.01" x-model.debounce="amount" @input="compute()" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm font-mono">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Date de facturation</label>
                <input type="date" x-model="issueDate" @change="compute()" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Date d'échéance</label>
                <input type="date" x-model="dueDate" @change="compute()" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
            </div>
        </div>
        <div class="mt-4 p-3 rounded-lg bg-brand-50 border border-brand-100">
            <p class="text-xs text-brand-700">Délai retenu : <strong x-text="result.days || 0"></strong> jours · Taux applicable : <strong x-text="(result.rate || 0) + '%'"></strong></p>
        </div>
    </div>

    <div class="lg:col-span-2 space-y-4">
        <div class="rounded-2xl bg-gradient-to-br from-brand-600 to-brand-900 text-white p-6 shadow-soft">
            <p class="text-xs text-brand-100 uppercase tracking-wider font-semibold">Vous recevrez</p>
            <p class="mt-2 text-4xl md:text-5xl font-extrabold" x-text="format(result.net_amount_to_client || 0)"></p>
            <p class="text-xs text-brand-100 mt-1">XOF · net après commissions et taxes</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card">
                <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Montant facture</p>
                <p class="mt-2 text-2xl font-bold text-slate-900" x-text="format(amount || 0) + ' XOF'"></p>
            </div>
            <div class="rounded-2xl bg-rose-50 border border-rose-200 p-5">
                <p class="text-xs text-rose-700 uppercase tracking-wider font-semibold">Total des retenues</p>
                <p class="mt-2 text-2xl font-bold text-rose-900" x-text="format((result.commission_amount || 0) + (result.tax_amount || 0)) + ' XOF'"></p>
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <div class="px-6 py-4 border-b border-slate-100"><h3 class="font-bold text-slate-900">Répartition détaillée</h3></div>
            <div class="p-6 space-y-3">
                <div class="flex items-center justify-between text-sm">
                    <span class="flex items-center gap-2 text-slate-700"><span class="w-2 h-2 rounded-full bg-blue-500"></span> Commission banque</span>
                    <span class="font-bold text-slate-900" x-text="format(result.bank_commission || 0) + ' XOF'"></span>
                </div>
                <div class="flex items-center justify-between text-sm">
                    <span class="flex items-center gap-2 text-slate-700"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Assurance / Garantie</span>
                    <span class="font-bold text-slate-900" x-text="format(result.insurance_commission || 0) + ' XOF'"></span>
                </div>
                <div class="flex items-center justify-between text-sm">
                    <span class="flex items-center gap-2 text-slate-700"><span class="w-2 h-2 rounded-full bg-purple-500"></span> Commission administration</span>
                    <span class="font-bold text-slate-900" x-text="format(result.admin_commission || 0) + ' XOF'"></span>
                </div>
                <div class="flex items-center justify-between text-sm pt-3 border-t border-slate-100">
                    <span class="flex items-center gap-2 text-slate-700"><span class="w-2 h-2 rounded-full bg-amber-500"></span> Taxes (TAF)</span>
                    <span class="font-bold text-slate-900" x-text="format(result.tax_amount || 0) + ' XOF'"></span>
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4">
            <p class="text-xs text-amber-800">⚠️ Ce calcul est indicatif. Le taux définitif est fixé par les règles administratives en vigueur au moment du dépôt.</p>
        </div>
    </div>
</div>

@push('scripts')
<script>
function simulator() {
    return {
        amount: 5000000,
        issueDate: new Date().toISOString().split('T')[0],
        dueDate: new Date(Date.now() + 60*86400000).toISOString().split('T')[0],
        result: {},
        async init() { await this.compute(); },
        format(n) { return Number(n).toLocaleString('fr', {maximumFractionDigits:0}); },
        async compute() {
            if (!this.amount || !this.issueDate || !this.dueDate) return;
            try {
                const r = await fetch('{{ route("client.simulation.compute") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ amount: this.amount, issue_date: this.issueDate, due_date: this.dueDate })
                });
                if (r.ok) this.result = await r.json();
            } catch (e) { console.error(e); }
        }
    }
}
</script>
@endpush
@endsection
