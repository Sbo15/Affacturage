@extends('layouts.app')
@section('page_title', 'Dossier KYC')
@section('page_subtitle', class_basename($kyc->kycable_type) . ' • ' . ($kyc->kycable->legal_name ?? $kyc->kycable->name ?? '—'))
@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-900">Données déclarées</h3>
                @php
                    $colorMap = ['submitted'=>'amber','in_review'=>'indigo','approved'=>'emerald','rejected'=>'rose','changes_requested'=>'orange'];
                    $c = $colorMap[$kyc->status] ?? 'slate';
                @endphp
                <span class="px-3 py-1 rounded-full text-xs font-medium bg-{{ $c }}-50 text-{{ $c }}-700 ring-1 ring-{{ $c }}-100">{{ $kyc->status_label }}</span>
            </div>
            <div class="p-6 grid md:grid-cols-2 gap-4 text-sm">
                @foreach(($kyc->payload ?? []) as $key => $value)
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">{{ str_replace('_', ' ', ucfirst($key)) }}</p>
                        <p class="mt-1 font-medium text-slate-900">{{ is_array($value) ? json_encode($value) : ($value ?: '—') }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        @if(!empty($kyc->documents))
        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <div class="px-6 py-4 border-b border-slate-100"><h3 class="font-bold text-slate-900">Documents joints ({{ count($kyc->documents) }})</h3></div>
            <div class="divide-y divide-slate-100">
                @foreach($kyc->documents as $doc)
                    <a href="{{ asset('storage/'.$doc['path']) }}" target="_blank" class="px-6 py-3 flex items-center justify-between hover:bg-slate-50">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6M7 21h10a2 2 0 002-2V8l-5-5H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            <div>
                                <p class="text-sm font-medium text-slate-900">{{ $doc['name'] ?? 'Document' }}</p>
                                <p class="text-xs text-slate-500">{{ isset($doc['size']) ? round($doc['size']/1024) . ' KB' : '' }} • {{ isset($doc['uploaded_at']) ? \Carbon\Carbon::parse($doc['uploaded_at'])->format('d M Y') : '' }}</p>
                            </div>
                        </div>
                        <span class="text-xs text-brand-600 font-medium">Ouvrir →</span>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <div class="px-6 py-4 border-b border-slate-100"><h3 class="font-bold text-slate-900">Historique</h3></div>
            <div class="p-6 space-y-3">
                @forelse($kyc->logs as $log)
                    <div class="flex gap-3 items-start">
                        <div class="w-2 h-2 rounded-full bg-brand-500 mt-2"></div>
                        <div class="flex-1 pb-3 border-b border-slate-100 last:border-0">
                            <p class="text-sm font-medium text-slate-900">{{ $log->from_status }} → {{ $log->to_status }}</p>
                            @if($log->comment)<p class="text-xs text-slate-600 mt-1">{{ $log->comment }}</p>@endif
                            <p class="text-xs text-slate-400 mt-1">{{ $log->user->full_name ?? 'Système' }} · {{ $log->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Aucun mouvement.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="space-y-6">
        @if(in_array($kyc->status, ['submitted','in_review','changes_requested']))
            @if($kyc->status === 'submitted')
                <form action="{{ route('admin.kyc.review', $kyc) }}" method="POST">
                    @csrf
                    <button class="w-full px-4 py-2.5 rounded-lg bg-indigo-600 text-white font-semibold text-sm shadow-soft hover:bg-indigo-700">Mettre en revue</button>
                </form>
            @endif

            <form action="{{ route('admin.kyc.approve', $kyc) }}" method="POST" class="rounded-2xl bg-white border border-slate-200 shadow-card p-5 space-y-3">
                @csrf
                <h4 class="font-bold text-slate-900">Approuver le dossier</h4>
                <textarea name="note" rows="2" placeholder="Note interne (optionnel)" class="block w-full rounded-lg border-slate-300 text-sm"></textarea>
                <button class="w-full px-4 py-2.5 rounded-lg bg-emerald-600 text-white font-semibold text-sm shadow-soft hover:bg-emerald-700">✓ Approuver</button>
            </form>

            <form action="{{ route('admin.kyc.changes', $kyc) }}" method="POST" class="rounded-2xl bg-white border border-slate-200 shadow-card p-5 space-y-3">
                @csrf
                <h4 class="font-bold text-slate-900">Demander des compléments</h4>
                <textarea name="note" rows="3" required placeholder="Précisez ce qui doit être complété..." class="block w-full rounded-lg border-slate-300 text-sm"></textarea>
                <button class="w-full px-4 py-2 rounded-lg border border-amber-300 text-amber-700 font-semibold text-sm hover:bg-amber-50">Demander des compléments</button>
            </form>

            <form action="{{ route('admin.kyc.reject', $kyc) }}" method="POST" class="rounded-2xl bg-white border border-rose-200 shadow-card p-5 space-y-3">
                @csrf
                <h4 class="font-bold text-rose-900">Rejeter le dossier</h4>
                <textarea name="note" rows="3" required placeholder="Motif du rejet..." class="block w-full rounded-lg border-rose-200 text-sm"></textarea>
                <button class="w-full px-4 py-2 rounded-lg bg-rose-600 text-white font-semibold text-sm hover:bg-rose-700">Rejeter</button>
            </form>
        @else
            <div class="rounded-2xl bg-slate-50 border border-slate-200 p-5">
                <h4 class="font-bold text-slate-900">Dossier traité</h4>
                @if($kyc->reviewedBy)<p class="mt-2 text-sm text-slate-600">Par {{ $kyc->reviewedBy->full_name }} le {{ $kyc->reviewed_at?->format('d M Y H:i') }}</p>@endif
                @if($kyc->reviewer_notes)<p class="mt-2 text-xs text-slate-700">{{ $kyc->reviewer_notes }}</p>@endif
            </div>
        @endif
    </div>
</div>
@endsection
