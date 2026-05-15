@props(['value', 'currency' => 'XOF', 'decimals' => 0, 'class' => ''])
@php
    $val = (float) ($value ?? 0);
    $formatted = number_format($val, $decimals, ',', ' ');
@endphp
<span class="{{ $class }}">{{ $formatted }} <span class="text-slate-500 text-xs font-medium">{{ $currency }}</span></span>
