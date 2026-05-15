<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with(['clientCompany', 'debtorCompany', 'bank']);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('reference_internal', 'like', "%{$search}%");
            });
        }

        $invoices = $query->latest()->paginate(20)->withQueryString();
        $statuses = Invoice::STATUSES;
        return view('admin.invoices.index', compact('invoices', 'statuses'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['clientCompany', 'debtorCompany', 'bank', 'logs.user', 'payments', 'quotaMovements']);
        return view('admin.invoices.show', compact('invoice'));
    }
}
