@props(['status'])
@php
    $labels = \App\Models\Invoice::STATUSES;
    $colors = \App\Models\Invoice::STATUS_COLORS;
    $color = $colors[$status] ?? 'slate';
    $label = $labels[$status] ?? $status;
    $map = [
        'gray' => 'bg-slate-100 text-slate-700 ring-slate-200',
        'slate' => 'bg-slate-100 text-slate-700 ring-slate-200',
        'blue' => 'bg-blue-50 text-blue-700 ring-blue-100',
        'indigo' => 'bg-indigo-50 text-indigo-700 ring-indigo-100',
        'purple' => 'bg-purple-50 text-purple-700 ring-purple-100',
        'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
        'green' => 'bg-green-50 text-green-700 ring-green-100',
        'red' => 'bg-red-50 text-red-700 ring-red-100',
        'orange' => 'bg-orange-50 text-orange-700 ring-orange-100',
        'amber' => 'bg-amber-50 text-amber-700 ring-amber-100',
    ];
    $cls = $map[$color] ?? $map['slate'];
@endphp
<span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset {{ $cls }}">
    <span class="w-1.5 h-1.5 rounded-full {{ str_replace('bg-', 'bg-', explode(' ', $cls)[0]) }} opacity-80"></span>
    {{ $label }}
</span>
