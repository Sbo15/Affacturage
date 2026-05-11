@extends('layouts.app')
@section('page_title', $debtor->legal_name)
@section('page_subtitle', 'Société débitrice • ' . $debtor->code)
@section('content')

@php $pct = $debtor->global_quota > 0 ? min(100, ($debtor->used_quota / $debtor->global_quota) * 100) : 0; @endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="rounded-2xl bg-gradient-to-br from-purple-600 to-purple-900 text-white p-6 shadow-soft">
            <p class="text-xs text-purple-100 font-semibold uppercase tracking-wider">Quota global</p>
            <p class="mt-2 text-4xl font-extrabold">{{ number_format($debtor->global_quota, 0, ',', ' ') }} <span class="text-base text-purple-100">{{ $debtor->quota_currency }}</span></p>
            <div class="mt-6">
                <div class="flex items-center justify-between text-xs text-purple-100 mb-2">
                    <span>Utilisé : {{ number_format($debtor->used_quota, 0, ',', ' ') }}</span>
                    <span>{{ number_format($pct, 1) }}%</span>
                </div>
                <div class="h-3 rounded-full bg-white/15 overflow-hidden">
                    <div class="h-full rounded-full bg-gradient-to-r from-emerald-300 to-emerald-500" style="width: {{ $pct }}%"></div>
                </div>
                <p class="mt-2 text-xs text-purple-100">Disponible : <span class="font-bold text-white">{{ number_format($debtor->available_quota, 0, ',', ' ') }}</span></p>
            </div>
        </div>

        <form action="{{ route('admin.debtors.adjustQuota', $debtor) }}" method="POST" class="rounded-2xl bg-white border border-slate-200 shadow-card p-6">
            @csrf
            <h3 class="font-bold text-slate-900">Ajuster le quota global</h3>
            <div class="mt-4 grid md:grid-cols-3 gap-3">
                <input type="number" step="0.01" name="new_quota" placeholder="Nouveau montant" required class="block w-full rounded-lg border-slate-300 text-sm md:col-span-1">
                <input type="text" name="reason" placeholder="Motif de l'ajustement" required class="block w-full rounded-lg border-slate-300 text-sm md:col-span-1">
                <button class="px-4 py-2 rounded-lg bg-purple-600 text-white font-semibold text-sm">Ajuster</button>
            </div>
        </form>

        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <div class="px-6 py-5 border-b border-slate-100"><h3 class="font-bold text-slate-900">Mouvements de quota</h3></div>
            <div class="divide-y divide-slate-100 max-h-96 overflow-auto scroll-thin">
                @foreach($debtor->quotaMovements as $m)
                    <div class="px-6 py-3 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium">{{ $m->reason }}</p>
                            <p class="text-xs text-slate-500">{{ $m->created_at->format('d M Y H:i') }} • {{ $m->movement_type }}</p>
                        </div>
                        <p class="font-medium {{ $m->movement_type === 'consume' ? 'text-rose-700' : 'text-emerald-700' }}">{{ $m->movement_type === 'consume' ? '-' : '+' }}{{ number_format($m->amount, 0, ',', ' ') }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-2xl bg-white border border-slate-200 shadow-card p-6">
            <h3 class="font-bold text-slate-900">Demandes d'augmentation</h3>
            <div class="mt-4 space-y-3">
                @forelse($debtor->quotaRequests as $r)
                    <div class="p-3 rounded-lg border border-slate-200">
                        <p class="text-sm font-medium">+{{ number_format($r->increase_amount, 0, ',', ' ') }} XOF</p>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $r->motivation }}</p>
                        <p class="text-xs text-amber-700 mt-1">{{ $r->status }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Aucune demande.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 shadow-card p-6">
            <h3 class="font-bold text-slate-900">Banques affiliées</h3>
            <div class="mt-4 space-y-2">
                @foreach($debtor->banks as $b)
                    <p class="text-sm text-slate-700">• {{ $b->name }}</p>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
