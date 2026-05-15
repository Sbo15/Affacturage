@extends('layouts.app')
@section('page_title', 'Taux & commissions')
@section('page_subtitle', 'Grille de commissions selon le délai')
@section('content')
<div class="rounded-2xl bg-white border border-slate-200 shadow-card overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
        <p class="text-sm text-slate-600">Le taux est appliqué selon le nombre de jours entre le dépôt et l'échéance. Le total des parts (banque + assurance + admin) doit équivaloir à 100% de la commission.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider sticky top-0">
                <tr>
                    <th class="text-left px-4 py-3 font-medium">Jours</th>
                    <th class="text-right px-4 py-3 font-medium">Taux (%)</th>
                    <th class="text-right px-4 py-3 font-medium">% Banque</th>
                    <th class="text-right px-4 py-3 font-medium">% Assurance</th>
                    <th class="text-right px-4 py-3 font-medium">% Admin</th>
                    <th class="text-right px-4 py-3 font-medium">% Taxe</th>
                    <th class="text-center px-4 py-3 font-medium">Actif</th>
                    <th class="text-center px-4 py-3 font-medium">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($rates as $rate)
                    <tr class="hover:bg-slate-50">
                        <form action="{{ route('admin.commissions.update', $rate) }}" method="POST">
                            @csrf @method('PUT')
                            <td class="px-4 py-2 text-slate-700 font-medium">{{ $rate->days_from }}@if($rate->days_to && $rate->days_to !== $rate->days_from) – {{ $rate->days_to }}@elseif(!$rate->days_to) +@endif</td>
                            <td class="px-4 py-2"><input type="number" step="0.0001" name="rate" value="{{ $rate->rate }}" class="w-20 text-right rounded border-slate-300 text-xs"></td>
                            <td class="px-4 py-2"><input type="number" step="0.01" name="bank_share" value="{{ $rate->bank_share }}" class="w-16 text-right rounded border-slate-300 text-xs"></td>
                            <td class="px-4 py-2"><input type="number" step="0.01" name="insurance_share" value="{{ $rate->insurance_share }}" class="w-16 text-right rounded border-slate-300 text-xs"></td>
                            <td class="px-4 py-2"><input type="number" step="0.01" name="admin_share" value="{{ $rate->admin_share }}" class="w-16 text-right rounded border-slate-300 text-xs"></td>
                            <td class="px-4 py-2"><input type="number" step="0.01" name="tax_share" value="{{ $rate->tax_share }}" class="w-16 text-right rounded border-slate-300 text-xs"></td>
                            <td class="px-4 py-2 text-center"><input type="checkbox" name="is_active" value="1" {{ $rate->is_active ? 'checked' : '' }}></td>
                            <td class="px-4 py-2 text-center"><button class="text-xs font-semibold text-brand-600 hover:underline">Sauver</button></td>
                        </form>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($rates->hasPages())<div class="px-6 py-4 border-t border-slate-100">{{ $rates->links() }}</div>@endif
</div>
@endsection
