@extends('layouts.app')
@section('page_title', 'Débiteurs liés')
@section('page_subtitle', 'Exposition par société débitrice')
@section('content')

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="rounded-2xl bg-gradient-to-br from-brand-600 to-brand-900 text-white p-5 shadow-soft">
        <p class="text-xs text-brand-100 uppercase tracking-wider font-semibold">Débiteurs liés</p>
        <p class="mt-2 text-3xl font-extrabold">{{ $totals['count'] }}</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card">
        <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Quota total cumulé</p>
        <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ number_format($totals['total_quota'], 0, ',', ' ') }}</p>
        <p class="text-xs text-slate-500">XOF</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-card">
        <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Quota consommé</p>
        <p class="mt-2 text-2xl font-extrabold text-rose-600">{{ number_format($totals['total_used'], 0, ',', ' ') }}</p>
        <p class="text-xs text-slate-500">XOF</p>
    </div>
</div>

<div class="rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Débiteur</th>
                    <th class="text-right px-6 py-3 font-medium">Quota global</th>
                    <th class="text-right px-6 py-3 font-medium">Disponible</th>
                    <th class="text-right px-6 py-3 font-medium">Validé</th>
                    <th class="text-right px-6 py-3 font-medium">En cours</th>
                    <th class="text-right px-6 py-3 font-medium">Payé</th>
                    <th class="text-center px-6 py-3 font-medium">Utilisation</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($debtors as $d)
                    @php $pct = $d->global_quota > 0 ? min(100, ($d->used_quota / $d->global_quota) * 100) : 0; @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3">
                            <a href="{{ route('bank.debtors.show', $d) }}" class="font-medium text-brand-600 hover:underline">{{ $d->legal_name }}</a>
                            <p class="text-xs text-slate-500">{{ $d->bank_invoices_count }} factures</p>
                        </td>
                        <td class="px-6 py-3 text-right font-medium">{{ number_format($d->global_quota, 0, ',', ' ') }}</td>
                        <td class="px-6 py-3 text-right text-emerald-700">{{ number_format($d->available_quota, 0, ',', ' ') }}</td>
                        <td class="px-6 py-3 text-right text-indigo-700">{{ number_format($d->exposure_validated ?? 0, 0, ',', ' ') }}</td>
                        <td class="px-6 py-3 text-right text-amber-700">{{ number_format($d->exposure_in_flight ?? 0, 0, ',', ' ') }}</td>
                        <td class="px-6 py-3 text-right text-emerald-700">{{ number_format($d->exposure_paid ?? 0, 0, ',', ' ') }}</td>
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full {{ $pct > 80 ? 'bg-rose-500' : ($pct > 50 ? 'bg-amber-500' : 'bg-emerald-500') }}" style="width: {{ $pct }}%"></div>
                                </div>
                                <span class="text-xs text-slate-500 w-10 text-right">{{ number_format($pct, 0) }}%</span>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($debtors->hasPages())<div class="px-6 py-4 border-t border-slate-100">{{ $debtors->links() }}</div>@endif
</div>
@endsection
