<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Invoice;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $clientId = $user->organization_id;

        $statusCounts = Invoice::where('client_company_id', $clientId)
            ->selectRaw('status, COUNT(*) as total, COALESCE(SUM(amount), 0) as amount')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $totals = [
            'draft' => Invoice::where('client_company_id', $clientId)->where('status', Invoice::STATUS_DRAFT)->count(),
            'submitted' => Invoice::where('client_company_id', $clientId)
                ->whereIn('status', [Invoice::STATUS_SUBMITTED, Invoice::STATUS_ACQUIRED, Invoice::STATUS_SENT_TO_DEBTOR])
                ->count(),
            'validated' => Invoice::where('client_company_id', $clientId)->where('status', Invoice::STATUS_VALIDATED)->count(),
            'paid' => Invoice::where('client_company_id', $clientId)->where('status', Invoice::STATUS_PAID)->count(),
            'rejected' => Invoice::where('client_company_id', $clientId)
                ->whereIn('status', [Invoice::STATUS_REJECTED, Invoice::STATUS_CANCELLED])
                ->count(),
            'total_submitted' => (float) Invoice::where('client_company_id', $clientId)
                ->whereNotIn('status', [Invoice::STATUS_DRAFT, Invoice::STATUS_CANCELLED, Invoice::STATUS_REJECTED])
                ->sum('amount'),
            'total_paid' => (float) Invoice::where('client_company_id', $clientId)
                ->where('status', Invoice::STATUS_PAID)
                ->sum('amount'),
            'net_received' => (float) Invoice::where('client_company_id', $clientId)
                ->where('status', Invoice::STATUS_PAID)
                ->sum('net_amount_to_client'),
        ];

        $recent = Invoice::with(['debtorCompany', 'bank'])
            ->where('client_company_id', $clientId)
            ->latest()
            ->limit(10)
            ->get();

        return view('client.dashboard', compact('totals', 'statusCounts', 'recent'));
    }
}
