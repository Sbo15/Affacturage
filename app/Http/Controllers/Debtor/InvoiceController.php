<?php

namespace App\Http\Controllers\Debtor;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\InvoiceWorkflow;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct(protected InvoiceWorkflow $workflow) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $query = Invoice::with(['clientCompany', 'bank'])
            ->where('debtor_company_id', $user->organization_id)
            ->whereIn('status', [
                Invoice::STATUS_SENT_TO_DEBTOR,
                Invoice::STATUS_VALIDATED,
                Invoice::STATUS_PAID,
                Invoice::STATUS_REJECTED,
                Invoice::STATUS_CANCELLED,
            ]);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $invoices = $query->latest()->paginate(15)->withQueryString();
        $statuses = Invoice::STATUSES;

        return view('debtor.invoices.index', compact('invoices', 'statuses'));
    }

    public function show(Invoice $invoice)
    {
        $this->ensureScope($invoice);
        $invoice->load(['clientCompany', 'bank', 'logs.user', 'payments']);
        return view('debtor.invoices.show', compact('invoice'));
    }

    public function validateInvoice(Invoice $invoice)
    {
        $this->ensureScope($invoice);
        try {
            $this->workflow->validate($invoice, auth()->user());
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
        return redirect()->route('debtor.invoices.show', $invoice)->with('success', 'La facture a été validée. Le quota a été consommé.');
    }

    public function reject(Request $request, Invoice $invoice)
    {
        $this->ensureScope($invoice);
        $data = $request->validate(['reason' => ['required', 'string', 'max:1000']]);
        try {
            $this->workflow->reject($invoice, auth()->user(), $data['reason']);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
        return redirect()->route('debtor.invoices.show', $invoice)->with('success', 'La facture a été rejetée.');
    }

    protected function ensureScope(Invoice $invoice): void
    {
        abort_unless($invoice->debtor_company_id === auth()->user()->organization_id, 403);
    }
}
