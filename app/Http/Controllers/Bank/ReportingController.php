<?php

namespace App\Http\Controllers\Bank;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;

class ReportingController extends Controller
{
    public function index(Request $request)
    {
        $bankId = $request->user()->organization_id;
        $period = $request->get('period', 'month');

        $start = match ($period) {
            'week' => now()->subWeek(),
            'year' => now()->subYear(),
            'all' => null,
            default => now()->subMonth(),
        };

        $base = Invoice::where('bank_id', $bankId);
        if ($start) $base->where('created_at', '>=', $start);

        $byStatus = (clone $base)
            ->selectRaw('status, COUNT(*) as nb, COALESCE(SUM(amount),0) as volume, COALESCE(SUM(bank_commission),0) as commission')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $kpis = [
            'total_volume' => (float) (clone $base)->sum('amount'),
            'commission_total' => (float) (clone $base)->whereIn('status', [Invoice::STATUS_VALIDATED, Invoice::STATUS_PAID])->sum('bank_commission'),
            'paid_volume' => (float) (clone $base)->where('status', Invoice::STATUS_PAID)->sum('amount'),
            'invoices_count' => (clone $base)->count(),
            'rejected_count' => (clone $base)->where('status', Invoice::STATUS_REJECTED)->count(),
            'rejection_rate' => 0,
            'avg_delay' => 0,
        ];
        if ($kpis['invoices_count'] > 0) {
            $kpis['rejection_rate'] = round(($kpis['rejected_count'] / $kpis['invoices_count']) * 100, 1);
        }

        $delays = (clone $base)
            ->whereNotNull('submitted_at')
            ->whereNotNull('paid_at')
            ->get();
        if ($delays->count() > 0) {
            $totalDays = $delays->sum(function ($inv) {
                return $inv->submitted_at->diffInDays($inv->paid_at);
            });
            $kpis['avg_delay'] = round($totalDays / $delays->count(), 1);
        }

        $topDebtors = (clone $base)
            ->selectRaw('debtor_company_id, COUNT(*) as nb, COALESCE(SUM(amount),0) as volume')
            ->groupBy('debtor_company_id')
            ->with('debtorCompany:id,legal_name,code')
            ->orderByDesc('volume')
            ->limit(5)
            ->get();

        $topClients = (clone $base)
            ->selectRaw('client_company_id, COUNT(*) as nb, COALESCE(SUM(amount),0) as volume')
            ->groupBy('client_company_id')
            ->with('clientCompany:id,legal_name,code')
            ->orderByDesc('volume')
            ->limit(5)
            ->get();

        return view('bank.reporting.index', compact('kpis', 'byStatus', 'topDebtors', 'topClients', 'period'));
    }
}
