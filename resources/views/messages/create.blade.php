@extends('layouts.app')
@section('page_title', 'Nouvelle conversation')
@section('content')
<form action="{{ route('messages.start') }}" method="POST" class="bg-white rounded-2xl shadow-card border border-slate-200 max-w-2xl p-6 space-y-4">
    @csrf
    <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
    <div class="rounded-xl bg-slate-50 p-4 text-sm">
        <p class="font-medium">À propos de : {{ $invoice->reference_internal }}</p>
        <p class="text-xs text-slate-500">{{ $invoice->object }}</p>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Destinataire</label>
        <select name="recipient_id" required class="block w-full rounded-lg border-slate-300 text-sm">
            @forelse($recipients as $r)
                <option value="{{ $r->id }}">{{ $r->full_name }} • {{ $r->email }}</option>
            @empty
                <option value="">Aucun destinataire disponible</option>
            @endforelse
        </select>
        @if($recipients->isEmpty())<p class="text-xs text-rose-600 mt-1">Vous n'avez pas encore de relation active permettant de communiquer.</p>@endif
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Sujet</label>
        <input type="text" name="subject" required class="block w-full rounded-lg border-slate-300 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Message</label>
        <textarea name="body" rows="5" required class="block w-full rounded-lg border-slate-300 text-sm"></textarea>
    </div>
    <button class="px-5 py-2 rounded-lg gradient-brand text-white font-semibold text-sm">Démarrer la conversation</button>
</form>
@endsection
