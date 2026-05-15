<?php

namespace App\Http\Controllers\Bank;

use App\Http\Controllers\Controller;
use App\Models\DebtorCompany;
use App\Models\Invoice;
use Illuminate\Http\Request;

class DebtorExposureController extends Controller
{
    public function index(Request $request)
    {
        $bankId = $request->user()->organization_id;

        $debtors = DebtorCompany::query()
            ->whereHas('banks', fn ($q) => $q->where('banks.id', $bankId))
            ->withCount(['invoices as bank_invoices_count' => fn ($q) => $q->where('bank_id', $bankId)])
            ->withSum(['invoices as exposure_validated' => fn ($q) => $q->where('bank_id', $bankId)->whereIn('status', [Invoice::STATUS_VALIDATED])], 'amount')
            ->withSum(['invoices as exposure_paid' => fn ($q) => $q->where('bank_id', $bankId)->where('status', Invoice::STATUS_PAID)], 'amount')
            ->withSum(['invoices as exposure_in_flight' => fn ($q) => $q->where('bank_id', $bankId)->whereIn('status', [Invoice::STATUS_SUBMITTED, Invoice::STATUS_ACQUIRED, Invoice::STATUS_SENT_TO_DEBTOR])], 'amount')
            ->orderBy('legal_name')
            ->paginate(20);

        $totals = [
            'count' => $debtors->total(),
            'total_quota' => DebtorCompany::whereHas('banks', fn ($q) => $q->where('banks.id', $bankId))->sum('global_quota'),
            'total_used' => DebtorCompany::whereHas('banks', fn ($q) => $q->where('banks.id', $bankId))->sum('used_quota'),
        ];

        return view('bank.debtors.index', compact('debtors', 'totals'));
    }

    public function show(DebtorCompany $debtor, Request $request)
    {
        $bankId = $request->user()->organization_id;
        abort_unless($debtor->banks()->where('banks.id', $bankId)->exists(), 403);

        $invoices = Invoice::with('clientCompany')
            ->where('debtor_company_id', $debtor->id)
            ->where('bank_id', $bankId)
            ->latest()
            ->limit(30)
            ->get();

        $stats = [
            'total' => Invoice::where('debtor_company_id', $debtor->id)->where('bank_id', $bankId)->count(),
            'volume' => (float) Invoice::where('debtor_company_id', $debtor->id)->where('bank_id', $bankId)->sum('amount'),
            'validated_amount' => (float) Invoice::where('debtor_company_id', $debtor->id)->where('bank_id', $bankId)
                ->whereIn('status', [Invoice::STATUS_VALIDATED, Invoice::STATUS_PAID])->sum('amount'),
            'in_flight' => (float) Invoice::where('debtor_company_id', $debtor->id)->where('bank_id', $bankId)
                ->whereIn('status', [Invoice::STATUS_SUBMITTED, Invoice::STATUS_ACQUIRED, Invoice::STATUS_SENT_TO_DEBTOR])->sum('amount'),
        ];

        return view('bank.debtors.show', compact('debtor', 'invoices', 'stats'));
    }
}
