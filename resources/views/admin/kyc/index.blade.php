@extends('layouts.app')
@section('page_title', 'KYC & Conformité')
@section('page_subtitle', 'Examen des dossiers de conformité')
@section('content')

<div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
    <div class="rounded-2xl bg-gradient-to-br from-amber-500 to-amber-700 text-white p-5 shadow-soft">
        <p class="text-xs text-amber-100 uppercase tracking-wider font-semibold">À traiter</p>
        <p class="mt-2 text-3xl font-extrabold">{{ $stats['pending'] }}</p>
        <p class="text-xs text-amber-100 mt-1">soumis ou en revue</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card">
        <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Approuvés</p>
        <p class="mt-2 text-3xl font-extrabold text-emerald-600">{{ $stats['approved'] }}</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card">
        <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Modifications demandées</p>
        <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ $stats['changes_requested'] }}</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card">
        <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Rejetés</p>
        <p class="mt-2 text-3xl font-extrabold text-rose-600">{{ $stats['rejected'] }}</p>
    </div>
</div>

<div class="rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100">
        <form method="GET" class="flex flex-wrap gap-3">
            <select name="status" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous les statuts</option>
                @foreach(\App\Models\KycRecord::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="type" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous les acteurs</option>
                <option value="bank" @selected(request('type') === 'bank')>Banques</option>
                <option value="client" @selected(request('type') === 'client')>Clients</option>
                <option value="debtor" @selected(request('type') === 'debtor')>Débiteurs</option>
            </select>
            <button class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium">Filtrer</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Acteur</th>
                    <th class="text-left px-6 py-3 font-medium">Type</th>
                    <th class="text-left px-6 py-3 font-medium">Soumis par</th>
                    <th class="text-left px-6 py-3 font-medium">Date soumission</th>
                    <th class="text-center px-6 py-3 font-medium">Statut</th>
                    <th class="text-right px-6 py-3 font-medium">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($records as $kyc)
                    @php
                        $org = $kyc->kycable;
                        $orgName = $org->legal_name ?? $org->name ?? '—';
                        $orgType = class_basename($kyc->kycable_type);
                    @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3 font-medium text-slate-900">{{ $orgName }}</td>
                        <td class="px-6 py-3 text-xs text-slate-500">{{ $orgType }}</td>
                        <td class="px-6 py-3 text-xs text-slate-700">{{ $kyc->submittedBy?->full_name ?? '—' }}</td>
                        <td class="px-6 py-3 text-xs text-slate-500">{{ $kyc->submitted_at?->format('d M Y H:i') ?? '—' }}</td>
                        <td class="px-6 py-3 text-center">
                            @php
                                $colorMap = ['submitted'=>'amber','in_review'=>'indigo','approved'=>'emerald','rejected'=>'rose','changes_requested'=>'orange'];
                                $c = $colorMap[$kyc->status] ?? 'slate';
                            @endphp
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-50 text-{{ $c }}-700 ring-1 ring-{{ $c }}-100">{{ $kyc->status_label }}</span>
                        </td>
                        <td class="px-6 py-3 text-right">
                            <a href="{{ route('admin.kyc.show', $kyc) }}" class="text-xs font-semibold text-brand-600 hover:underline">Examiner →</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-16 text-center text-sm text-slate-500">Aucun dossier KYC.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($records->hasPages())<div class="px-6 py-4 border-t border-slate-100">{{ $records->links() }}</div>@endif
</div>
@endsection
