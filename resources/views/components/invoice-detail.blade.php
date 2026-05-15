@props(['invoice', 'role'])

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <div class="px-6 py-5 border-b border-slate-100 flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Facture {{ $invoice->reference_internal }}</p>
                    <h2 class="mt-1 text-2xl font-extrabold text-slate-900">{{ $invoice->invoice_number }}</h2>
                    <p class="text-sm text-slate-600 mt-1">{{ $invoice->object }}</p>
                </div>
                <x-status-badge :status="$invoice->status" />
            </div>

            <div class="px-6 py-5 grid grid-cols-2 md:grid-cols-4 gap-4 border-b border-slate-100">
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Date émission</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $invoice->issue_date->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Échéance</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $invoice->due_date->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Délai</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $invoice->days_until_due ?? '—' }} jours</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Taux</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $invoice->commission_rate ? number_format($invoice->commission_rate, 2, ',', ' ') . '%' : '—' }}</p>
                </div>
            </div>

            <div class="px-6 py-5 grid md:grid-cols-3 gap-4">
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Client émetteur</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $invoice->clientCompany->legal_name ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Société débitrice</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $invoice->debtorCompany->legal_name ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Banque</p>
                    <p class="mt-1 font-medium text-slate-900">{{ $invoice->bank->name ?? '—' }}</p>
                </div>
            </div>

            @if($invoice->notes)
                <div class="px-6 py-5 border-t border-slate-100">
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Notes</p>
                    <p class="mt-2 text-sm text-slate-700 whitespace-pre-line">{{ $invoice->notes }}</p>
                </div>
            @endif

            @if($invoice->document_path)
                <div class="px-6 py-5 border-t border-slate-100">
                    <a href="{{ asset('storage/'.$invoice->document_path) }}" target="_blank" class="inline-flex items-center gap-2 text-sm font-medium text-brand-600 hover:underline">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 21h10a2 2 0 002-2V8l-5-5H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        {{ $invoice->document_name ?? 'Voir le document' }}
                    </a>
                </div>
            @endif
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <div class="px-6 py-4 border-b border-slate-100"><h3 class="font-bold text-slate-900">Historique des statuts</h3></div>
            <div class="px-6 py-5">
                <div class="space-y-4">
                    @forelse($invoice->logs as $log)
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-brand-50 text-brand-600 flex items-center justify-center text-xs font-bold">{{ $loop->iteration }}</div>
                            <div class="flex-1 min-w-0 pb-4 border-b border-slate-100 last:border-0 last:pb-0">
                                <p class="text-sm font-medium text-slate-900">
                                    @if($log->from_status){{ $log->from_label }} → @endif{{ $log->to_label }}
                                </p>
                                @if($log->comment)<p class="text-xs text-slate-600 mt-1">{{ $log->comment }}</p>@endif
                                <p class="text-xs text-slate-400 mt-1">{{ $log->user->full_name ?? 'Système' }} • {{ $log->created_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Aucun mouvement.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-2xl bg-gradient-to-br from-brand-600 to-brand-900 text-white p-6 shadow-soft">
            <p class="text-xs text-brand-100 font-semibold uppercase tracking-wider">Montant facture</p>
            <p class="mt-2 text-3xl font-extrabold">{{ number_format($invoice->amount, 0, ',', ' ') }}</p>
            <p class="text-xs text-brand-100">{{ $invoice->currency }}</p>

            <div class="mt-6 space-y-2 text-sm">
                <div class="flex justify-between text-brand-100"><span>Commission ({{ number_format($invoice->commission_rate ?? 0, 2, ',', ' ') }}%)</span><span class="text-white font-medium">-{{ number_format($invoice->commission_amount ?? 0, 0, ',', ' ') }}</span></div>
                <div class="flex justify-between text-brand-100 pl-3 text-xs"><span>↳ Banque</span><span>{{ number_format($invoice->bank_commission ?? 0, 0, ',', ' ') }}</span></div>
                <div class="flex justify-between text-brand-100 pl-3 text-xs"><span>↳ Assurance</span><span>{{ number_format($invoice->insurance_commission ?? 0, 0, ',', ' ') }}</span></div>
                <div class="flex justify-between text-brand-100 pl-3 text-xs"><span>↳ Administration</span><span>{{ number_format($invoice->admin_commission ?? 0, 0, ',', ' ') }}</span></div>
                <div class="flex justify-between text-brand-100"><span>Taxes (TAF)</span><span class="text-white font-medium">-{{ number_format($invoice->tax_amount ?? 0, 0, ',', ' ') }}</span></div>
                <div class="pt-3 mt-3 border-t border-white/20 flex justify-between items-center">
                    <span class="text-emerald-300 font-medium">Net à recevoir</span>
                    <span class="text-2xl font-extrabold text-white">{{ number_format($invoice->net_amount_to_client ?? 0, 0, ',', ' ') }}</span>
                </div>
            </div>
        </div>

        @php $u = auth()->user(); @endphp
        @if($role === 'client')
            <div class="rounded-2xl bg-white border border-slate-200 shadow-card p-6 space-y-3">
                <h3 class="font-bold text-slate-900">Actions</h3>
                @if($invoice->canBeSubmitted() && $u->can('invoices.submit'))
                    <form action="{{ route('client.invoices.submit', $invoice) }}" method="POST">
                        @csrf
                        <button class="w-full px-4 py-2.5 rounded-lg gradient-brand text-white font-semibold text-sm shadow-soft">Déposer la facture</button>
                    </form>
                @endif
                @if($invoice->isEditable() && $u->can('invoices.update'))
                    <a href="{{ route('client.invoices.edit', $invoice) }}" class="block text-center w-full px-4 py-2.5 rounded-lg bg-slate-100 text-slate-700 font-semibold text-sm hover:bg-slate-200">Modifier</a>
                @endif
                @if($invoice->canBeCancelled() && $u->can('invoices.cancel'))
                    <form action="{{ route('client.invoices.cancel', $invoice) }}" method="POST" onsubmit="return confirm('Confirmer l\'annulation ?')">
                        @csrf
                        <input type="hidden" name="reason" value="Annulé par le client">
                        <button class="w-full px-4 py-2.5 rounded-lg border border-rose-200 text-rose-700 font-semibold text-sm hover:bg-rose-50">Annuler la facture</button>
                    </form>
                @endif
                @if(!$invoice->canBeSubmitted() && !$invoice->canBeCancelled() && !$invoice->isEditable())
                    <p class="text-xs text-slate-500">Aucune action disponible pour ce statut.</p>
                @endif
            </div>
        @elseif($role === 'bank')
            <div class="rounded-2xl bg-white border border-slate-200 shadow-card p-6 space-y-3">
                <h3 class="font-bold text-slate-900">Actions banque</h3>
                @if($invoice->canBeAcquired() && $u->can('invoices.acquire'))
                    <form action="{{ route('bank.invoices.acquire', $invoice) }}" method="POST">
                        @csrf
                        <button class="w-full px-4 py-2.5 rounded-lg gradient-brand text-white font-semibold text-sm shadow-soft">Acquérir la facture</button>
                    </form>
                @endif
                @if($invoice->canBeSentToDebtor() && $u->can('invoices.send_to_debtor'))
                    <form action="{{ route('bank.invoices.send', $invoice) }}" method="POST">
                        @csrf
                        <button class="w-full px-4 py-2.5 rounded-lg bg-purple-600 text-white font-semibold text-sm shadow-soft hover:bg-purple-700">Envoyer au débiteur</button>
                    </form>
                @endif
                @if($invoice->canBePaid() && $u->can('invoices.pay'))
                    <form action="{{ route('bank.invoices.pay', $invoice) }}" method="POST" class="space-y-2">
                        @csrf
                        <select name="method" class="block w-full rounded-lg border-slate-300 text-sm">
                            <option value="transfer">Virement</option>
                            <option value="check">Chèque</option>
                            <option value="mobile_money">Mobile Money</option>
                            <option value="other">Autre</option>
                        </select>
                        <button class="w-full px-4 py-2.5 rounded-lg bg-emerald-600 text-white font-semibold text-sm shadow-soft hover:bg-emerald-700">💳 Payer le client</button>
                    </form>
                @endif
                @if($invoice->canBeRejected() && $u->can('invoices.reject'))
                    <form action="{{ route('bank.invoices.reject', $invoice) }}" method="POST" class="pt-2 border-t border-slate-100">
                        @csrf
                        <textarea name="reason" rows="2" placeholder="Motif de rejet..." required class="block w-full rounded-lg border-slate-300 text-xs"></textarea>
                        <button class="mt-2 w-full px-4 py-2 rounded-lg border border-rose-200 text-rose-700 font-semibold text-xs hover:bg-rose-50">Rejeter</button>
                    </form>
                @endif
            </div>
        @elseif($role === 'debtor')
            <div class="rounded-2xl bg-white border border-slate-200 shadow-card p-6 space-y-3">
                <h3 class="font-bold text-slate-900">Validation débiteur</h3>
                @if($invoice->canBeValidated() && $u->can('invoices.validate'))
                    <form action="{{ route('debtor.invoices.validate', $invoice) }}" method="POST" onsubmit="return confirm('Cette validation consommera votre quota. Confirmer ?')">
                        @csrf
                        <button class="w-full px-4 py-2.5 rounded-lg bg-emerald-600 text-white font-semibold text-sm shadow-soft hover:bg-emerald-700">✓ Valider la créance</button>
                    </form>
                    @if($u->can('invoices.reject'))
                    <form action="{{ route('debtor.invoices.reject', $invoice) }}" method="POST">
                        @csrf
                        <textarea name="reason" rows="2" placeholder="Motif de rejet..." required class="block w-full rounded-lg border-slate-300 text-xs"></textarea>
                        <button class="mt-2 w-full px-4 py-2 rounded-lg border border-rose-200 text-rose-700 font-semibold text-xs hover:bg-rose-50">Rejeter</button>
                    </form>
                    @endif
                @else
                    <p class="text-xs text-slate-500">Aucune action disponible pour ce statut ou vous n'avez pas la permission.</p>
                @endif
            </div>
        @endif

        @if($invoice->payments->count() > 0)
            <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
                <div class="px-6 py-4 border-b border-slate-100"><h3 class="font-bold text-slate-900">Paiements</h3></div>
                <div class="px-6 py-4 space-y-3">
                    @foreach($invoice->payments as $payment)
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-900">{{ $payment->payment_reference }}</p>
                                <p class="text-xs text-slate-500">{{ $payment->payment_date->format('d M Y') }} • {{ $payment->payment_method }}</p>
                            </div>
                            <p class="font-bold text-emerald-700">{{ number_format($payment->amount, 0, ',', ' ') }} {{ $payment->currency }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
