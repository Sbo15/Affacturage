<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CommissionRate;
use App\Models\Invoice;
use App\Services\CommissionCalculator;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SimulationController extends Controller
{
    public function index()
    {
        return view('client.simulation.index');
    }

    public function compute(Request $request, CommissionCalculator $calculator)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'issue_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:issue_date'],
        ]);

        $depositDate = Carbon::parse($data['issue_date']);
        $dueDate = Carbon::parse($data['due_date']);
        $days = max(0, $depositDate->copy()->startOfDay()->diffInDays($dueDate, false));

        $rate = CommissionRate::findForDays($days);

        $rateValue = $rate ? (float) $rate->rate : 0.0;
        $bankShare = $rate ? (float) $rate->bank_share : 50.0;
        $insuranceShare = $rate ? (float) $rate->insurance_share : 20.0;
        $adminShare = $rate ? (float) $rate->admin_share : 30.0;
        $taxShare = $rate ? (float) $rate->tax_share : 10.0;

        $amount = (float) $data['amount'];
        $commissionAmount = round($amount * $rateValue / 100, 2);
        $bankCommission = round($commissionAmount * $bankShare / 100, 2);
        $insuranceCommission = round($commissionAmount * $insuranceShare / 100, 2);
        $adminCommission = round($commissionAmount * $adminShare / 100, 2);
        $taxAmount = round($commissionAmount * $taxShare / 100, 2);
        $netClient = round($amount - $commissionAmount - $taxAmount, 2);

        return response()->json([
            'days' => $days,
            'rate' => $rateValue,
            'commission_amount' => $commissionAmount,
            'bank_commission' => $bankCommission,
            'insurance_commission' => $insuranceCommission,
            'admin_commission' => $adminCommission,
            'tax_amount' => $taxAmount,
            'net_amount_to_client' => $netClient,
            'amount' => $amount,
        ]);
    }
}
