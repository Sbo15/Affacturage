<?php

namespace App\Services;

use App\Models\CommissionRate;
use App\Models\Invoice;
use Carbon\Carbon;

class CommissionCalculator
{
    public function calculateForInvoice(Invoice $invoice, ?Carbon $depositDate = null): array
    {
        $depositDate = $depositDate ?? ($invoice->submitted_at ?? now());
        $days = max(0, $depositDate->copy()->startOfDay()->diffInDays($invoice->due_date, false));

        $rate = CommissionRate::findForDays($days);
        $rateValue = $rate ? (float) $rate->rate : 0.0;
        $bankShare = $rate ? (float) $rate->bank_share : 50.0;
        $insuranceShare = $rate ? (float) $rate->insurance_share : 20.0;
        $adminShare = $rate ? (float) $rate->admin_share : 30.0;
        $taxShare = $rate ? (float) $rate->tax_share : 10.0;

        $amount = (float) $invoice->amount;
        $commissionAmount = round($amount * $rateValue / 100, 2);

        $bankCommission = round($commissionAmount * $bankShare / 100, 2);
        $insuranceCommission = round($commissionAmount * $insuranceShare / 100, 2);
        $adminCommission = round($commissionAmount * $adminShare / 100, 2);
        $taxAmount = round($commissionAmount * $taxShare / 100, 2);

        $netAmountToClient = round($amount - $commissionAmount - $taxAmount, 2);

        return [
            'days_until_due' => $days,
            'commission_rate' => $rateValue,
            'commission_amount' => $commissionAmount,
            'bank_commission' => $bankCommission,
            'insurance_commission' => $insuranceCommission,
            'admin_commission' => $adminCommission,
            'tax_amount' => $taxAmount,
            'net_amount_to_client' => $netAmountToClient,
            'snapshot' => [
                'calculated_at' => now()->toIso8601String(),
                'deposit_date' => $depositDate->toDateString(),
                'due_date' => $invoice->due_date->toDateString(),
                'days' => $days,
                'rate_id' => $rate?->id,
                'rate' => $rateValue,
                'bank_share' => $bankShare,
                'insurance_share' => $insuranceShare,
                'admin_share' => $adminShare,
                'tax_share' => $taxShare,
                'amount' => $amount,
                'commission' => $commissionAmount,
                'bank_commission' => $bankCommission,
                'insurance_commission' => $insuranceCommission,
                'admin_commission' => $adminCommission,
                'tax' => $taxAmount,
                'net_client' => $netAmountToClient,
            ],
        ];
    }

    public function applyTo(Invoice $invoice, ?Carbon $depositDate = null): Invoice
    {
        $calc = $this->calculateForInvoice($invoice, $depositDate);

        $invoice->update([
            'days_until_due' => $calc['days_until_due'],
            'commission_rate' => $calc['commission_rate'],
            'commission_amount' => $calc['commission_amount'],
            'bank_commission' => $calc['bank_commission'],
            'insurance_commission' => $calc['insurance_commission'],
            'admin_commission' => $calc['admin_commission'],
            'tax_amount' => $calc['tax_amount'],
            'net_amount_to_client' => $calc['net_amount_to_client'],
            'financial_snapshot' => $calc['snapshot'],
        ]);

        return $invoice->fresh();
    }
}
