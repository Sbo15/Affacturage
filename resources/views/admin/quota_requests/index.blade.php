@extends('layouts.app')
@section('page_title', 'Demandes d\'augmentation de quota')
@section('page_subtitle', 'Approbation ou rejet par l\'administration')
@section('content')

<div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
    <div class="rounded-2xl bg-gradient-to-br from-amber-500 to-amber-700 text-white p-5 shadow-soft">
        <p class="text-xs text-amber-100 uppercase tracking-wider font-semibold">En attente</p>
        <p class="mt-2 text-3xl font-extrabold">{{ $stats['pending'] }}</p>
        <p class="text-xs text-amber-100 mt-1">{{ number_format($stats['pending_amount'], 0, ',', ' ') }} XOF demandés</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card">
        <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Approuvées</p>
        <p class="mt-2 text-3xl font-extrabold text-emerald-600">{{ $stats['approved'] }}</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card">
        <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Rejetées</p>
        <p class="mt-2 text-3xl font-extrabold text-rose-600">{{ $stats['rejected'] }}</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card">
        <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Total</p>
        <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['pending'] + $stats['approved'] + $stats['rejected'] }}</p>
    </div>
</div>

<div class="rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100">
        <form method="GET" class="flex flex-wrap gap-3">
            <select name="status" class="rounded-lg border-slate-300 text-sm">
                <option value="">Toutes</option>
                <option value="pending" @selected(request('status') === 'pending')>En attente</option>
                <option value="approved" @selected(request('status') === 'approved')>Approuvées</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Rejetées</option>
            </select>
            <button class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium">Filtrer</button>
        </form>
    </div>
    <div class="divide-y divide-slate-100">
        @forelse($items as $req)
            <div class="px-6 py-5">
                <div class="flex flex-col lg:flex-row gap-4 lg:items-start lg:justify-between">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-3 mb-2">
                            <p class="text-base font-bold text-slate-900">{{ $req->debtorCompany->legal_name }}</p>
                            @php $sm = ['pending'=>'amber','approved'=>'emerald','rejected'=>'rose']; $c = $sm[$req->status] ?? 'slate'; @endphp
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-50 text-{{ $c }}-700 ring-1 ring-{{ $c }}-100">{{ $req->status }}</span>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm mt-3">
                            <div>
                                <p class="text-xs text-slate-500">Quota actuel</p>
                                <p class="font-medium text-slate-900">{{ number_format($req->current_quota, 0, ',', ' ') }} XOF</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Quota demandé</p>
                                <p class="font-medium text-slate-900">{{ number_format($req->requested_quota, 0, ',', ' ') }} XOF</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Augmentation</p>
                                <p class="font-bold text-emerald-700">+{{ number_format($req->increase_amount, 0, ',', ' ') }} XOF</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Demande</p>
                                <p class="text-xs text-slate-700">{{ $req->requestedBy?->full_name ?? '—' }} · {{ $req->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        @if($req->motivation)
                            <div class="mt-3 rounded-lg bg-slate-50 p-3">
                                <p class="text-xs uppercase tracking-wider text-slate-500 font-medium mb-1">Motivation</p>
                                <p class="text-sm text-slate-700">{{ $req->motivation }}</p>
                            </div>
                        @endif
                        @if($req->decision_comment)
                            <div class="mt-3 rounded-lg bg-{{ $req->status === 'approved' ? 'emerald' : 'rose' }}-50 p-3 border border-{{ $req->status === 'approved' ? 'emerald' : 'rose' }}-200">
                                <p class="text-xs uppercase tracking-wider text-{{ $req->status === 'approved' ? 'emerald' : 'rose' }}-700 font-medium mb-1">Décision</p>
                                <p class="text-sm text-slate-700">{{ $req->decision_comment }}</p>
                                <p class="text-xs text-slate-500 mt-1">Par {{ $req->decidedBy?->full_name ?? '—' }} le {{ $req->decided_at?->format('d M Y H:i') }}</p>
                            </div>
                        @endif
                    </div>

                    @if($req->status === 'pending')
                        <div class="flex flex-col gap-2 lg:w-64 flex-shrink-0">
                            <form action="{{ route('admin.quotaRequests.approve', $req) }}" method="POST" class="space-y-2">
                                @csrf
                                <textarea name="comment" rows="2" placeholder="Commentaire d'approbation (optionnel)" class="block w-full rounded-lg border-slate-300 text-xs"></textarea>
                                <button class="w-full px-4 py-2 rounded-lg bg-emerald-600 text-white font-semibold text-sm hover:bg-emerald-700">✓ Approuver</button>
                            </form>
                            <form action="{{ route('admin.quotaRequests.reject', $req) }}" method="POST" class="space-y-2 pt-2 border-t border-slate-200">
                                @csrf
                                <textarea name="comment" rows="2" placeholder="Motif du rejet" required class="block w-full rounded-lg border-slate-300 text-xs"></textarea>
                                <button class="w-full px-4 py-2 rounded-lg border border-rose-200 text-rose-700 font-semibold text-sm hover:bg-rose-50">Rejeter</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="px-6 py-16 text-center text-sm text-slate-500">Aucune demande de quota.</div>
        @endforelse
    </div>
    @if($items->hasPages())<div class="px-6 py-4 border-t border-slate-100">{{ $items->links() }}</div>@endif
</div>
@endsection
