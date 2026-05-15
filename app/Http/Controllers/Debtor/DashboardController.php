<?php

namespace App\Http\Controllers\Debtor;

use App\Http\Controllers\Controller;
use App\Models\DebtorCompany;
use App\Models\Invoice;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $debtorId = $user->organization_id;
        /** @var DebtorCompany $debtor */
        $debtor = DebtorCompany::findOrFail($debtorId);

        $statusCounts = Invoice::where('debtor_company_id', $debtorId)
            ->selectRaw('status, COUNT(*) as total, COALESCE(SUM(amount), 0) as amount')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $totals = [
            'pending_validation' => Invoice::where('debtor_company_id', $debtorId)
                ->where('status', Invoice::STATUS_SENT_TO_DEBTOR)->count(),
            'validated' => Invoice::where('debtor_company_id', $debtorId)
                ->where('status', Invoice::STATUS_VALIDATED)->count(),
            'rejected' => Invoice::where('debtor_company_id', $debtorId)
                ->where('status', Invoice::STATUS_REJECTED)->count(),
            'total_validated_amount' => (float) Invoice::where('debtor_company_id', $debtorId)
                ->whereIn('status', [Invoice::STATUS_VALIDATED, Invoice::STATUS_PAID])
                ->sum('amount'),
        ];

        $pendingValidation = Invoice::with(['clientCompany', 'bank'])
            ->where('debtor_company_id', $debtorId)
            ->where('status', Invoice::STATUS_SENT_TO_DEBTOR)
            ->latest()
            ->limit(6)
            ->get();

        $recent = Invoice::with(['clientCompany', 'bank'])
            ->where('debtor_company_id', $debtorId)
            ->latest()
            ->limit(8)
            ->get();

        return view('debtor.dashboard', compact('debtor', 'totals', 'statusCounts', 'pendingValidation', 'recent'));
    }
}
