<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\InvoiceStatusLog;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class InvoiceWorkflow
{
    public function __construct(
        protected CommissionCalculator $calculator,
        protected QuotaManager $quotaManager,
        protected NotificationService $notifier,
        protected AuditLogger $audit
    ) {}

    public function generateReference(): string
    {
        return 'AFF-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
    }

    public function submit(Invoice $invoice, User $user, ?string $comment = null): Invoice
    {
        if (!$invoice->canBeSubmitted()) {
            throw new RuntimeException("Cette facture ne peut pas être déposée.");
        }

        return DB::transaction(function () use ($invoice, $user, $comment) {
            $from = $invoice->status;
            $invoice->status = Invoice::STATUS_SUBMITTED;
            $invoice->submitted_at = now();
            $invoice->save();

            $this->calculator->applyTo($invoice, $invoice->submitted_at);
            $this->logTransition($invoice, $from, Invoice::STATUS_SUBMITTED, $user, $comment);

            $this->notifier->notifyBankUsers(
                $invoice->bank_id,
                'invoice.submitted',
                'Nouvelle facture déposée',
                "Une facture de {$invoice->amount} {$invoice->currency} de {$invoice->clientCompany->legal_name} est disponible.",
                ['icon' => 'inbox', 'color' => 'blue', 'url' => route('bank.invoices.show', $invoice)]
            );

            $this->notifier->notifyClientUsers(
                $invoice->client_company_id,
                'invoice.submitted.client',
                'Facture déposée',
                "Votre facture {$invoice->invoice_number} a été transmise à la banque.",
                ['icon' => 'check', 'color' => 'emerald']
            );

            $this->audit->log('invoice.submitted', $invoice, ['new' => ['status' => Invoice::STATUS_SUBMITTED]]);
            return $invoice->fresh();
        });
    }

    public function acquire(Invoice $invoice, User $user, ?string $comment = null): Invoice
    {
        if (!$invoice->canBeAcquired()) {
            throw new RuntimeException("Cette facture ne peut pas être acquise.");
        }

        return DB::transaction(function () use ($invoice, $user, $comment) {
            $from = $invoice->status;
            $invoice->status = Invoice::STATUS_ACQUIRED;
            $invoice->acquired_at = now();
            $invoice->acquired_by = $user->id;
            $invoice->save();

            $this->logTransition($invoice, $from, Invoice::STATUS_ACQUIRED, $user, $comment);

            $this->notifier->notifyClientUsers(
                $invoice->client_company_id,
                'invoice.acquired',
                'Facture prise en charge',
                "Votre facture {$invoice->invoice_number} a été acquise par la banque.",
                ['icon' => 'shield-check', 'color' => 'indigo', 'url' => route('client.invoices.show', $invoice)]
            );

            $this->audit->log('invoice.acquired', $invoice);
            return $invoice->fresh();
        });
    }

    public function sendToDebtor(Invoice $invoice, User $user, ?string $comment = null): Invoice
    {
        if (!$invoice->canBeSentToDebtor()) {
            throw new RuntimeException("Cette facture ne peut pas être envoyée au débiteur.");
        }

        return DB::transaction(function () use ($invoice, $user, $comment) {
            $from = $invoice->status;
            $invoice->status = Invoice::STATUS_SENT_TO_DEBTOR;
            $invoice->sent_to_debtor_at = now();
            $invoice->sent_by = $user->id;
            $invoice->save();

            $this->logTransition($invoice, $from, Invoice::STATUS_SENT_TO_DEBTOR, $user, $comment);

            $this->notifier->notifyDebtorUsers(
                $invoice->debtor_company_id,
                'invoice.received',
                'Nouvelle facture à valider',
                "Une facture de {$invoice->amount} {$invoice->currency} attend votre validation.",
                ['icon' => 'document-magnifying-glass', 'color' => 'purple', 'url' => route('debtor.invoices.show', $invoice)]
            );

            $this->audit->log('invoice.sent_to_debtor', $invoice);
            return $invoice->fresh();
        });
    }

    public function validate(Invoice $invoice, User $user, ?string $comment = null): Invoice
    {
        if (!$invoice->canBeValidated()) {
            throw new RuntimeException("Cette facture ne peut pas être validée.");
        }

        return DB::transaction(function () use ($invoice, $user, $comment) {
            if (!$this->quotaManager->canConsume($invoice->debtorCompany, (float) $invoice->amount)) {
                $this->notifier->notifyDebtorUsers(
                    $invoice->debtor_company_id,
                    'quota.insufficient',
                    'Quota insuffisant',
                    "Vous ne disposez pas d'un quota suffisant pour valider la facture {$invoice->reference_internal}.",
                    ['icon' => 'exclamation-triangle', 'color' => 'red']
                );
                throw new RuntimeException("Quota insuffisant pour valider cette facture.");
            }

            $from = $invoice->status;
            $invoice->status = Invoice::STATUS_VALIDATED;
            $invoice->validated_at = now();
            $invoice->validated_by = $user->id;
            $invoice->save();

            $this->quotaManager->consume($invoice, $user);
            $this->logTransition($invoice, $from, Invoice::STATUS_VALIDATED, $user, $comment);

            $this->notifier->notifyBankUsers(
                $invoice->bank_id,
                'invoice.validated',
                'Facture validée par le débiteur',
                "La facture {$invoice->reference_internal} a été validée. Vous pouvez procéder au paiement.",
                ['icon' => 'check-circle', 'color' => 'emerald', 'url' => route('bank.invoices.show', $invoice)]
            );

            $this->notifier->notifyClientUsers(
                $invoice->client_company_id,
                'invoice.validated.client',
                'Facture validée',
                "Votre facture {$invoice->invoice_number} a été validée par le débiteur.",
                ['icon' => 'check-circle', 'color' => 'emerald']
            );

            $this->audit->log('invoice.validated', $invoice);
            return $invoice->fresh();
        });
    }

    public function pay(Invoice $invoice, User $user, array $paymentData = []): Invoice
    {
        if (!$invoice->canBePaid()) {
            throw new RuntimeException("Cette facture ne peut pas être payée.");
        }

        return DB::transaction(function () use ($invoice, $user, $paymentData) {
            $from = $invoice->status;
            $invoice->status = Invoice::STATUS_PAID;
            $invoice->paid_at = now();
            $invoice->paid_by = $user->id;
            $invoice->save();

            Payment::create([
                'invoice_id' => $invoice->id,
                'bank_id' => $invoice->bank_id,
                'client_company_id' => $invoice->client_company_id,
                'payment_reference' => $paymentData['reference'] ?? 'PAY-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'amount' => $invoice->net_amount_to_client ?? $invoice->amount,
                'currency' => $invoice->currency,
                'payment_method' => $paymentData['method'] ?? 'transfer',
                'status' => 'completed',
                'payment_date' => $paymentData['date'] ?? now()->toDateString(),
                'value_date' => $paymentData['value_date'] ?? now()->toDateString(),
                'notes' => $paymentData['notes'] ?? null,
                'processed_by' => $user->id,
            ]);

            $this->logTransition($invoice, $from, Invoice::STATUS_PAID, $user, $paymentData['notes'] ?? null);

            $this->notifier->notifyClientUsers(
                $invoice->client_company_id,
                'invoice.paid',
                'Facture payée',
                "Votre facture {$invoice->invoice_number} a été payée. Net reçu : {$invoice->net_amount_to_client} {$invoice->currency}.",
                ['icon' => 'banknotes', 'color' => 'green', 'url' => route('client.invoices.show', $invoice)]
            );

            $this->audit->log('invoice.paid', $invoice);
            return $invoice->fresh();
        });
    }

    public function reject(Invoice $invoice, User $user, string $reason): Invoice
    {
        if (!$invoice->canBeRejected()) {
            throw new RuntimeException("Cette facture ne peut pas être rejetée.");
        }

        return DB::transaction(function () use ($invoice, $user, $reason) {
            $from = $invoice->status;
            $wasValidated = $invoice->status === Invoice::STATUS_VALIDATED;

            $invoice->status = Invoice::STATUS_REJECTED;
            $invoice->rejected_at = now();
            $invoice->rejection_reason = $reason;
            $invoice->save();

            if ($wasValidated && $invoice->quota_consumed) {
                $this->quotaManager->release($invoice, $user, "Rejet après validation : {$reason}");
            }

            $this->logTransition($invoice, $from, Invoice::STATUS_REJECTED, $user, $reason);

            $this->notifier->notifyClientUsers(
                $invoice->client_company_id,
                'invoice.rejected',
                'Facture rejetée',
                "Votre facture {$invoice->invoice_number} a été rejetée. Motif : {$reason}",
                ['icon' => 'x-circle', 'color' => 'red']
            );

            $this->audit->log('invoice.rejected', $invoice, ['context' => ['reason' => $reason]]);
            return $invoice->fresh();
        });
    }

    public function cancel(Invoice $invoice, User $user, string $reason): Invoice
    {
        if (!$invoice->canBeCancelled()) {
            throw new RuntimeException("Cette facture ne peut pas être annulée.");
        }

        return DB::transaction(function () use ($invoice, $user, $reason) {
            $from = $invoice->status;
            $invoice->status = Invoice::STATUS_CANCELLED;
            $invoice->cancelled_at = now();
            $invoice->cancellation_reason = $reason;
            $invoice->save();

            if ($invoice->quota_consumed) {
                $this->quotaManager->release($invoice, $user, "Annulation : {$reason}");
            }

            $this->logTransition($invoice, $from, Invoice::STATUS_CANCELLED, $user, $reason);

            $this->audit->log('invoice.cancelled', $invoice, ['context' => ['reason' => $reason]]);
            return $invoice->fresh();
        });
    }

    protected function logTransition(Invoice $invoice, ?string $from, string $to, ?User $user, ?string $comment): InvoiceStatusLog
    {
        return InvoiceStatusLog::create([
            'invoice_id' => $invoice->id,
            'from_status' => $from,
            'to_status' => $to,
            'comment' => $comment,
            'user_id' => $user?->id,
        ]);
    }
}
