<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\ClientCompany;
use App\Models\CommissionRate;
use App\Models\DebtorCompany;
use App\Models\Invoice;
use Illuminate\Http\Request;

class CommissionController extends Controller
{
    public function index()
    {
        $rates = CommissionRate::orderBy('days_from')->paginate(50);
        return view('admin.commissions.index', compact('rates'));
    }

    public function update(Request $request, CommissionRate $commission)
    {
        $data = $request->validate([
            'rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'bank_share' => ['required', 'numeric', 'min:0', 'max:100'],
            'insurance_share' => ['required', 'numeric', 'min:0', 'max:100'],
            'admin_share' => ['required', 'numeric', 'min:0', 'max:100'],
            'tax_share' => ['required', 'numeric', 'min:0', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $commission->update($data);
        return back()->with('success', 'Le taux a été mis à jour.');
    }

    public function overview(Request $request)
    {
        $period = $request->get('period', 'all');
        $query = Invoice::query()
            ->whereIn('status', [Invoice::STATUS_VALIDATED, Invoice::STATUS_PAID]);

        if ($period === 'month') {
            $query->where('created_at', '>=', now()->subMonth());
        } elseif ($period === 'week') {
            $query->where('created_at', '>=', now()->subWeek());
        } elseif ($period === 'year') {
            $query->where('created_at', '>=', now()->subYear());
        }

        $byBank = (clone $query)
            ->selectRaw('bank_id, COUNT(*) as nb, COALESCE(SUM(amount),0) as volume, COALESCE(SUM(bank_commission),0) as commission')
            ->groupBy('bank_id')
            ->with('bank:id,name,short_name,code')
            ->get();

        $byDebtor = (clone $query)
            ->selectRaw('debtor_company_id, COUNT(*) as nb, COALESCE(SUM(amount),0) as volume, COALESCE(SUM(commission_amount),0) as total_commission')
            ->groupBy('debtor_company_id')
            ->with('debtorCompany:id,legal_name,code')
            ->orderByDesc('volume')
            ->limit(10)
            ->get();

        $byClient = (clone $query)
            ->selectRaw('client_company_id, COUNT(*) as nb, COALESCE(SUM(amount),0) as volume, COALESCE(SUM(net_amount_to_client),0) as net_received, COALESCE(SUM(commission_amount),0) as paid_commission')
            ->groupBy('client_company_id')
            ->with('clientCompany:id,legal_name,code')
            ->orderByDesc('volume')
            ->limit(10)
            ->get();

        $globals = (clone $query)
            ->selectRaw('COUNT(*) as nb, COALESCE(SUM(amount),0) as total_volume, COALESCE(SUM(bank_commission),0) as bank_total, COALESCE(SUM(insurance_commission),0) as insurance_total, COALESCE(SUM(admin_commission),0) as admin_total, COALESCE(SUM(tax_amount),0) as tax_total, COALESCE(SUM(net_amount_to_client),0) as net_clients')
            ->first();

        return view('admin.commissions.overview', compact('globals', 'byBank', 'byDebtor', 'byClient', 'period'));
    }
}
