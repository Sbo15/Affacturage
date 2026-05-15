<?php

namespace App\Http\Controllers\Bank;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $bankId = $request->user()->organization_id;

        $query = Payment::with(['invoice', 'clientCompany', 'processedBy'])
            ->where('bank_id', $bankId);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        if ($method = $request->get('method')) {
            $query->where('payment_method', $method);
        }
        if ($from = $request->get('from')) {
            $query->whereDate('payment_date', '>=', $from);
        }
        if ($to = $request->get('to')) {
            $query->whereDate('payment_date', '<=', $to);
        }

        $payments = $query->latest('payment_date')->paginate(20)->withQueryString();

        $totals = [
            'count' => Payment::where('bank_id', $bankId)->count(),
            'total_paid' => (float) Payment::where('bank_id', $bankId)->where('status', 'completed')->sum('amount'),
            'this_month' => (float) Payment::where('bank_id', $bankId)
                ->where('status', 'completed')
                ->whereMonth('payment_date', now()->month)
                ->sum('amount'),
            'this_year' => (float) Payment::where('bank_id', $bankId)
                ->where('status', 'completed')
                ->whereYear('payment_date', now()->year)
                ->sum('amount'),
        ];

        return view('bank.payments.index', compact('payments', 'totals'));
    }
}
