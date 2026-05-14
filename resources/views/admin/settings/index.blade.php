@extends('layouts.app')
@section('page_title', 'Paramètres système')
@section('page_subtitle', 'Configuration globale de la plateforme')
@section('content')

<form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
    @csrf @method('PUT')

    @php
        $groupLabels = [
            'general' => ['title' => 'Général', 'icon' => '⚙️', 'desc' => 'Identité de la plateforme'],
            'finance' => ['title' => 'Finance', 'icon' => '💰', 'desc' => 'Paramètres financiers et devises'],
            'security' => ['title' => 'Sécurité', 'icon' => '🔒', 'desc' => 'Contrôles d\'accès et authentification'],
            'kyc' => ['title' => 'KYC & Conformité', 'icon' => '🛡️', 'desc' => 'Exigences de vérification'],
            'notifications' => ['title' => 'Notifications', 'icon' => '🔔', 'desc' => 'Canaux de communication'],
        ];
    @endphp

    @foreach($groups as $group => $fields)
        @php $meta = $groupLabels[$group] ?? ['title' => $group, 'icon' => '⚙️']; @endphp
        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-brand-50 to-brand-100 flex items-center justify-center text-2xl">{{ $meta['icon'] }}</div>
                <div>
                    <h3 class="font-bold text-slate-900">{{ $meta['title'] }}</h3>
                    <p class="text-xs text-slate-500">{{ $meta['desc'] ?? '' }}</p>
                </div>
            </div>
            <div class="p-6 grid md:grid-cols-2 gap-5">
                @foreach($fields as $key => $field)
                    @php $value = $settings[$key] ?? $field['default'] ?? ''; @endphp
                    <div class="{{ $field['type'] === 'boolean' ? 'md:col-span-1' : '' }}">
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ $field['label'] }}</label>
                        @switch($field['type'])
                            @case('boolean')
                                <label class="flex items-center gap-3 p-3 rounded-lg border-2 cursor-pointer {{ $value === '1' ? 'border-emerald-500 bg-emerald-50' : 'border-slate-200' }}">
                                    <input type="checkbox" name="{{ $key }}" value="1" {{ $value === '1' ? 'checked' : '' }} class="rounded text-emerald-600 focus:ring-emerald-500">
                                    <span class="text-sm text-slate-700">{{ $value === '1' ? 'Activé' : 'Désactivé' }}</span>
                                </label>
                                @break
                            @case('select')
                                <select name="{{ $key }}" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                                    @foreach($field['options'] as $opt)
                                        <option value="{{ $opt }}" {{ $value === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                    @endforeach
                                </select>
                                @break
                            @case('number')
                                <input type="number" name="{{ $key }}" value="{{ $value }}" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm font-mono">
                                @break
                            @default
                                <input type="{{ $field['type'] }}" name="{{ $key }}" value="{{ $value }}" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                        @endswitch
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    <div class="sticky bottom-4 z-10 rounded-2xl bg-slate-900 text-white p-4 shadow-2xl flex items-center justify-between">
        <p class="text-sm">Les modifications s'appliquent immédiatement à toute la plateforme.</p>
        <button class="px-6 py-2.5 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm shadow-soft transition">Enregistrer les paramètres</button>
    </div>
</form>
@endsection
