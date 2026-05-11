<?php

namespace App\Services;

use App\Models\DebtorCompany;
use App\Models\Invoice;
use App\Models\QuotaMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class QuotaManager
{
    public function canConsume(DebtorCompany $debtor, float $amount): bool
    {
        return $debtor->available_quota >= $amount;
    }

    public function consume(Invoice $invoice, ?User $user = null): QuotaMovement
    {
        return DB::transaction(function () use ($invoice, $user) {
            $debtor = DebtorCompany::lockForUpdate()->findOrFail($invoice->debtor_company_id);

            if ($invoice->quota_consumed) {
                throw new RuntimeException("Le quota a déjà été consommé pour cette facture.");
            }

            $amount = (float) $invoice->amount;
            $available = (float) $debtor->global_quota - (float) $debtor->used_quota;
            if ($available < $amount) {
                throw new RuntimeException("Quota insuffisant. Disponible: {$available}, Demandé: {$amount}");
            }

            $usedBefore = (float) $debtor->used_quota;
            $debtor->used_quota = $usedBefore + $amount;
            $debtor->save();

            $invoice->quota_consumed = true;
            $invoice->save();

            return QuotaMovement::create([
                'debtor_company_id' => $debtor->id,
                'invoice_id' => $invoice->id,
                'movement_type' => 'consume',
                'amount' => $amount,
                'quota_before' => $debtor->global_quota,
                'quota_after' => $debtor->global_quota,
                'used_before' => $usedBefore,
                'used_after' => $debtor->used_quota,
                'reason' => "Validation de la facture {$invoice->reference_internal}",
                'user_id' => $user?->id,
            ]);
        });
    }

    public function release(Invoice $invoice, ?User $user = null, ?string $reason = null): ?QuotaMovement
    {
        return DB::transaction(function () use ($invoice, $user, $reason) {
            if (!$invoice->quota_consumed) {
                return null;
            }

            $debtor = DebtorCompany::lockForUpdate()->findOrFail($invoice->debtor_company_id);
            $amount = (float) $invoice->amount;
            $usedBefore = (float) $debtor->used_quota;
            $debtor->used_quota = max(0, $usedBefore - $amount);
            $debtor->save();

            $invoice->quota_consumed = false;
            $invoice->save();

            return QuotaMovement::create([
                'debtor_company_id' => $debtor->id,
                'invoice_id' => $invoice->id,
                'movement_type' => 'release',
                'amount' => $amount,
                'quota_before' => $debtor->global_quota,
                'quota_after' => $debtor->global_quota,
                'used_before' => $usedBefore,
                'used_after' => $debtor->used_quota,
                'reason' => $reason ?: "Restitution du quota pour {$invoice->reference_internal}",
                'user_id' => $user?->id,
            ]);
        });
    }

    public function adjust(DebtorCompany $debtor, float $newGlobalQuota, ?User $user = null, ?string $reason = null): QuotaMovement
    {
        return DB::transaction(function () use ($debtor, $newGlobalQuota, $user, $reason) {
            $locked = DebtorCompany::lockForUpdate()->findOrFail($debtor->id);
            $before = (float) $locked->global_quota;
            $type = $newGlobalQuota >= $before ? 'adjust_up' : 'adjust_down';
            $locked->global_quota = $newGlobalQuota;
            $locked->save();

            return QuotaMovement::create([
                'debtor_company_id' => $locked->id,
                'invoice_id' => null,
                'movement_type' => $type,
                'amount' => abs($newGlobalQuota - $before),
                'quota_before' => $before,
                'quota_after' => $newGlobalQuota,
                'used_before' => $locked->used_quota,
                'used_after' => $locked->used_quota,
                'reason' => $reason ?: "Ajustement du quota global",
                'user_id' => $user?->id,
            ]);
        });
    }
}
