@props(['label', 'value', 'icon' => 'chart-bar', 'color' => 'brand', 'hint' => null, 'trend' => null])

@php
    $colors = [
        'brand' => 'from-brand-500 to-brand-700 text-brand-600 bg-brand-50 ring-brand-100',
        'emerald' => 'from-emerald-500 to-emerald-700 text-emerald-600 bg-emerald-50 ring-emerald-100',
        'amber' => 'from-amber-500 to-amber-600 text-amber-600 bg-amber-50 ring-amber-100',
        'rose' => 'from-rose-500 to-rose-700 text-rose-600 bg-rose-50 ring-rose-100',
        'purple' => 'from-purple-500 to-purple-700 text-purple-600 bg-purple-50 ring-purple-100',
        'indigo' => 'from-indigo-500 to-indigo-700 text-indigo-600 bg-indigo-50 ring-indigo-100',
        'slate' => 'from-slate-500 to-slate-700 text-slate-600 bg-slate-50 ring-slate-200',
    ];
    $c = $colors[$color] ?? $colors['brand'];

    $svg = match($icon) {
        'document-text' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6M7 21h10a2 2 0 002-2V8l-5-5H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>',
        'banknotes' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m3 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H10a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>',
        'users' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-5a4 4 0 11-8 0 4 4 0 018 0zm6 0a4 4 0 11-8 0 4 4 0 018 0z"/>',
        'building-library' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M3 10h18M5 6l7-3 7 3M5 10v11M19 10v11"/>',
        'check-circle' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2c0 5.523-4.477 10-10 10S2 17.523 2 12 6.477 2 12 2s10 4.477 10 10z"/>',
        'clock' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'inbox' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 13l3-7a2 2 0 012-1h8a2 2 0 012 1l3 7M3 13v5a2 2 0 002 2h14a2 2 0 002-2v-5"/>',
        'chart-pie' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 3.055A9 9 0 1020.945 13H11V3.055z M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>',
        'exclamation' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>',
        default => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19V5m4 14V11m4 8V7m4 12V13m4 6V9"/>',
    };
@endphp

<div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card hover:shadow-soft transition">
    <div class="flex items-start justify-between gap-3">
        <div class="flex-1 min-w-0">
            <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">{{ $label }}</p>
            <p class="mt-2 text-2xl font-extrabold text-slate-900 tracking-tight">{{ $value }}</p>
            @if($hint)
                <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
            @endif
        </div>
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ explode(' text-', $c)[0] }} flex items-center justify-center shadow-soft">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svg !!}</svg>
        </div>
    </div>
    @if($trend)
        <p class="mt-3 text-xs text-{{ $color }}-600 font-medium">{{ $trend }}</p>
    @endif
</div>
