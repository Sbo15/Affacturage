@extends('layouts.app')
@section('page_title', $thread->subject)
@section('content')
<div class="rounded-2xl bg-white border border-slate-200 shadow-card flex flex-col" style="height: 70vh;">
    <div class="px-6 py-4 border-b border-slate-100">
        <h3 class="font-bold text-slate-900">{{ $thread->subject }}</h3>
        @if($thread->invoice)<p class="text-xs text-slate-500">Dossier : <a href="#" class="text-brand-600">{{ $thread->invoice->reference_internal }}</a></p>@endif
    </div>
    <div class="flex-1 overflow-y-auto px-6 py-4 space-y-4 scroll-thin">
        @foreach($thread->messages as $msg)
            @php $mine = $msg->user_id === auth()->id(); @endphp
            <div class="flex gap-3 {{ $mine ? 'flex-row-reverse' : '' }}">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-brand-400 to-brand-700 flex-shrink-0 flex items-center justify-center text-white text-xs font-semibold">{{ $msg->user->initials }}</div>
                <div class="max-w-md">
                    <div class="rounded-2xl px-4 py-2.5 {{ $mine ? 'bg-brand-600 text-white' : 'bg-slate-100 text-slate-800' }}">
                        <p class="text-sm whitespace-pre-line">{{ $msg->body }}</p>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1 {{ $mine ? 'text-right' : '' }}">{{ $msg->user->full_name }} • {{ $msg->created_at->format('d M H:i') }}</p>
                </div>
            </div>
        @endforeach
    </div>
    <form action="{{ route('messages.store', $thread) }}" method="POST" class="px-6 py-4 border-t border-slate-100 flex gap-3">
        @csrf
        <input type="text" name="body" required placeholder="Écrivez votre message..." class="flex-1 rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm" autofocus>
        <button class="px-5 py-2 rounded-lg gradient-brand text-white font-semibold text-sm">Envoyer</button>
    </form>
</div>
@endsection
