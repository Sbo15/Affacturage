<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\ClientCompany;
use App\Models\DebtorCompany;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\QuotaIncreaseRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $statusCounts = Invoice::query()
            ->selectRaw('status, COUNT(*) as total, COALESCE(SUM(amount), 0) as amount')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $totals = [
            'banks' => Bank::count(),
            'banks_active' => Bank::where('status', 'active')->count(),
            'debtors' => DebtorCompany::count(),
            'clients' => ClientCompany::count(),
            'clients_pending' => ClientCompany::where('status', 'pending')->count(),
            'users_pending' => User::where('status', User::STATUS_PENDING)->count(),
            'kyc_pending' => User::where('account_type', '!=', User::ACCOUNT_ADMIN)
                ->whereIn('id', function ($q) {
                    $q->from('users')
                        ->select('id')
                        ->where('must_complete_kyc', true);
                })
                ->count(),
            'invoices_total' => Invoice::count(),
            'invoices_amount' => (float) Invoice::sum('amount'),
            'paid_amount' => (float) Payment::where('status', 'completed')->sum('amount'),
            'quota_requests_pending' => QuotaIncreaseRequest::where('status', 'pending')->count(),
        ];

        $commissions = Invoice::query()
            ->selectRaw('COALESCE(SUM(bank_commission), 0) as bank_total, COALESCE(SUM(insurance_commission), 0) as insurance_total, COALESCE(SUM(admin_commission), 0) as admin_total, COALESCE(SUM(tax_amount), 0) as tax_total')
            ->whereIn('status', [Invoice::STATUS_VALIDATED, Invoice::STATUS_PAID])
            ->first();

        $recentInvoices = Invoice::with(['clientCompany', 'debtorCompany', 'bank'])
            ->latest()
            ->limit(8)
            ->get();

        $pendingClients = ClientCompany::where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        $quotaUsage = DebtorCompany::query()
            ->select('id', 'legal_name', 'global_quota', 'used_quota')
            ->orderByRaw('CASE WHEN global_quota = 0 THEN 0 ELSE (used_quota * 1.0 / global_quota) END DESC')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('totals', 'statusCounts', 'commissions', 'recentInvoices', 'pendingClients', 'quotaUsage'));
    }
}
