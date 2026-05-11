<?php

namespace App\Http\Controllers\Bank;

use App\Http\Controllers\Controller;
use App\Models\Invoice;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $bankId = $user->organization_id;

        $statusCounts = Invoice::where('bank_id', $bankId)
            ->selectRaw('status, COUNT(*) as total, COALESCE(SUM(amount), 0) as amount')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $totals = [
            'to_analyze' => Invoice::where('bank_id', $bankId)->where('status', Invoice::STATUS_SUBMITTED)->count(),
            'acquired' => Invoice::where('bank_id', $bankId)->where('status', Invoice::STATUS_ACQUIRED)->count(),
            'waiting_debtor' => Invoice::where('bank_id', $bankId)->where('status', Invoice::STATUS_SENT_TO_DEBTOR)->count(),
            'validated' => Invoice::where('bank_id', $bankId)->where('status', Invoice::STATUS_VALIDATED)->count(),
            'paid' => Invoice::where('bank_id', $bankId)->where('status', Invoice::STATUS_PAID)->count(),
            'commission_earned' => (float) Invoice::where('bank_id', $bankId)
                ->whereIn('status', [Invoice::STATUS_VALIDATED, Invoice::STATUS_PAID])
                ->sum('bank_commission'),
            'total_financed' => (float) Invoice::where('bank_id', $bankId)
                ->where('status', Invoice::STATUS_PAID)
                ->sum('amount'),
        ];

        $recentInvoices = Invoice::with(['clientCompany', 'debtorCompany'])
            ->where('bank_id', $bankId)
            ->latest()
            ->limit(8)
            ->get();

        $toAnalyze = Invoice::with(['clientCompany', 'debtorCompany'])
            ->where('bank_id', $bankId)
            ->where('status', Invoice::STATUS_SUBMITTED)
            ->latest()
            ->limit(5)
            ->get();

        return view('bank.dashboard', compact('totals', 'statusCounts', 'recentInvoices', 'toAnalyze'));
    }
}
