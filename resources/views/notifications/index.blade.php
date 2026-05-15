@extends('layouts.app')
@section('page_title', 'Notifications')
@section('content')
<div class="rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
        <h3 class="font-bold text-slate-900">Toutes les notifications</h3>
        <form action="{{ route('notifications.readAll') }}" method="POST"><@csrf><button class="text-xs text-brand-600 hover:underline">Tout marquer lu</button></form>
    </div>
    <div class="divide-y divide-slate-100">
        @forelse($notifications as $n)
            <a href="{{ route('notifications.read', $n) }}" class="block px-6 py-4 hover:bg-slate-50 {{ $n->read_at ? '' : 'bg-brand-50/30' }}">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-lg bg-{{ $n->color }}-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-{{ $n->color }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4" stroke-width="1.8"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-900">{{ $n->title }}</p>
                        <p class="text-sm text-slate-600 mt-0.5">{{ $n->message }}</p>
                        <p class="text-xs text-slate-400 mt-1">{{ $n->created_at->diffForHumans() }}</p>
                    </div>
                    @if(!$n->read_at)<span class="w-2 h-2 rounded-full bg-rose-500 mt-2 flex-shrink-0"></span>@endif
                </div>
            </a>
        @empty<div class="px-6 py-16 text-center text-sm text-slate-500">Aucune notification.</div>@endforelse
    </div>
    @if($notifications->hasPages())<div class="px-6 py-4 border-t border-slate-100">{{ $notifications->links() }}</div>@endif
</div>
@endsection
