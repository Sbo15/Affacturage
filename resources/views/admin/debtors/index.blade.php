@extends('layouts.app')
@section('page_title', 'Sociétés débitrices')
@section('content')
<div class="rounded-2xl bg-white border border-slate-200 shadow-card">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-col md:flex-row gap-3 md:items-center md:justify-between">
        <form method="GET" class="flex flex-wrap gap-3 flex-1">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher..." class="flex-1 max-w-md rounded-lg border-slate-300 text-sm">
            <button class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium">Filtrer</button>
        </form>
        <a href="{{ route('admin.debtors.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg gradient-brand text-white text-sm font-semibold shadow-soft">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouveau débiteur
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-6 py-3 font-medium">Nom</th>
                    <th class="text-left px-6 py-3 font-medium">Code</th>
                    <th class="text-right px-6 py-3 font-medium">Quota global</th>
                    <th class="text-right px-6 py-3 font-medium">Utilisé</th>
                    <th class="text-right px-6 py-3 font-medium">Disponible</th>
                    <th class="text-center px-6 py-3 font-medium">Utilisation</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($debtors as $d)
                    @php $pct = $d->global_quota > 0 ? ($d->used_quota / $d->global_quota) * 100 : 0; @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3"><a href="{{ route('admin.debtors.show', $d) }}" class="font-medium text-brand-600 hover:underline">{{ $d->legal_name }}</a></td>
                        <td class="px-6 py-3 text-slate-700 font-mono text-xs">{{ $d->code }}</td>
                        <td class="px-6 py-3 text-right font-medium">{{ number_format($d->global_quota, 0, ',', ' ') }}</td>
                        <td class="px-6 py-3 text-right text-rose-700">{{ number_format($d->used_quota, 0, ',', ' ') }}</td>
                        <td class="px-6 py-3 text-right text-emerald-700">{{ number_format($d->available_quota, 0, ',', ' ') }}</td>
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full {{ $pct > 80 ? 'bg-rose-500' : ($pct > 50 ? 'bg-amber-500' : 'bg-emerald-500') }}" style="width: {{ $pct }}%"></div>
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
