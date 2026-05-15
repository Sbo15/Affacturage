<?php

namespace App\Http\Controllers\Bank;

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
        $query = Invoice::with(['clientCompany', 'debtorCompany'])
            ->where('bank_id', $user->organization_id);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('reference_internal', 'like', "%{$search}%");
            });
        }

        $invoices = $query->latest()->paginate(15)->withQueryString();
        $statuses = Invoice::STATUSES;

        return view('bank.invoices.index', compact('invoices', 'statuses'));
    }

    public function show(Invoice $invoice)
    {
        $this->ensureBankScope($invoice);
        $invoice->load(['clientCompany', 'debtorCompany', 'logs.user', 'payments']);
        return view('bank.invoices.show', compact('invoice'));
    }

    public function acquire(Invoice $invoice)
    {
        $this->ensureBankScope($invoice);
        try {
            $this->workflow->acquire($invoice, auth()->user());
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
        return redirect()->route('bank.invoices.show', $invoice)->with('success', 'La facture a été acquise.');
    }

    public function sendToDebtor(Invoice $invoice)
    {
        $this->ensureBankScope($invoice);
        try {
            $this->workflow->sendToDebtor($invoice, auth()->user());
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
        return redirect()->route('bank.invoices.show', $invoice)->with('success', 'La facture a été envoyée au débiteur pour validation.');
    }

    public function reject(Request $request, Invoice $invoice)
    {
        $this->ensureBankScope($invoice);
        $data = $request->validate(['reason' => ['required', 'string', 'max:1000']]);
        try {
            $this->workflow->reject($invoice, auth()->user(), $data['reason']);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
        return redirect()->route('bank.invoices.show', $invoice)->with('success', 'La facture a été rejetée.');
    }

    public function pay(Request $request, Invoice $invoice)
    {
        $this->ensureBankScope($invoice);
        $data = $request->validate([
            'reference' => ['nullable', 'string', 'max:80'],
            'method' => ['required', 'in:transfer,check,cash,card,mobile_money,other'],
            'date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
        try {
            $this->workflow->pay($invoice, auth()->user(), $data);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
        return redirect()->route('bank.invoices.show', $invoice)->with('success', 'Le paiement a été enregistré.');
    }

    protected function ensureBankScope(Invoice $invoice): void
    {
        abort_unless($invoice->bank_id === auth()->user()->organization_id, 403);
    }
}
