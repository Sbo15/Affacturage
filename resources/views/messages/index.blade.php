@extends('layouts.app')
@section('page_title', 'Messagerie interne')
@section('content')
<div class="rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100"><h3 class="font-bold text-slate-900">Conversations</h3></div>
    <div class="divide-y divide-slate-100">
        @forelse($threads as $thread)
            <a href="{{ route('messages.show', $thread) }}" class="block px-6 py-4 hover:bg-slate-50">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-slate-900">{{ $thread->subject }}</p>
                        @if($thread->invoice)<p class="text-xs text-slate-500">Concerne : {{ $thread->invoice->reference_internal }}</p>@endif
                        @php $last = $thread->lastMessage->first(); @endphp
                        @if($last)
                            <p class="text-xs text-slate-600 mt-1 line-clamp-1">{{ Str::limit($last->body, 80) }}</p>
                        @endif
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-xs text-slate-500">{{ $thread->last_message_at?->diffForHumans() }}</p>
                        @php $u = $thread->unreadCountFor(auth()->user()); @endphp
                        @if($u > 0)<span class="inline-block mt-1 text-[10px] bg-brand-600 text-white px-1.5 py-0.5 rounded-full font-bold">{{ $u }}</span>@endif
                    </div>
                </div>
            </a>
        @empty
            <div class="px-6 py-16 text-center text-sm text-slate-500">
                <p>Aucune conversation pour le moment.</p>
                <p class="mt-1 text-xs">La messagerie est disponible une fois qu'une relation est active sur un dossier.</p>
            </div>
        @endforelse
    </div>
    @if($threads->hasPages())<div class="px-6 py-4 border-t border-slate-100">{{ $threads->links() }}</div>@endif
</div>
@endsection
