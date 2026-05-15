<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $clientId = $request->user()->organization_id;

        $query = Payment::with(['invoice', 'bank'])
            ->where('client_company_id', $clientId);

        if ($from = $request->get('from')) {
            $query->whereDate('payment_date', '>=', $from);
        }
        if ($to = $request->get('to')) {
            $query->whereDate('payment_date', '<=', $to);
        }

        $payments = $query->latest('payment_date')->paginate(20)->withQueryString();

        $totals = [
            'count' => Payment::where('client_company_id', $clientId)->count(),
            'total_received' => (float) Payment::where('client_company_id', $clientId)->where('status', 'completed')->sum('amount'),
            'this_month' => (float) Payment::where('client_company_id', $clientId)
                ->where('status', 'completed')
                ->whereMonth('payment_date', now()->month)
                ->sum('amount'),
            'this_year' => (float) Payment::where('client_company_id', $clientId)
                ->where('status', 'completed')
                ->whereYear('payment_date', now()->year)
                ->sum('amount'),
        ];

        return view('client.payments.index', compact('payments', 'totals'));
    }
}
