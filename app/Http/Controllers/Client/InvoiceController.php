<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\DebtorCompany;
use App\Models\Invoice;
use App\Services\CommissionCalculator;
use App\Services\InvoiceWorkflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class InvoiceController extends Controller
{
    public function __construct(protected InvoiceWorkflow $workflow, protected CommissionCalculator $calculator) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $query = Invoice::with(['debtorCompany', 'bank'])
            ->where('client_company_id', $user->organization_id);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('reference_internal', 'like', "%{$search}%")
                  ->orWhere('reference', 'like', "%{$search}%")
                  ->orWhere('object', 'like', "%{$search}%");
            });
        }

        $invoices = $query->latest()->paginate(15)->withQueryString();
        $statuses = Invoice::STATUSES;

        return view('client.invoices.index', compact('invoices', 'statuses'));
    }

    public function create(Request $request)
    {
        $user = $request->user();
        $client = $user->clientCompany;
        $debtors = DebtorCompany::query()
            ->whereHas('banks', fn ($q) => $q->where('banks.id', $client->bank_id))
            ->where('status', 'active')
            ->orderBy('legal_name')
            ->get();

        return view('client.invoices.create', compact('debtors', 'client'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $client = $user->clientCompany;

        $data = $request->validate([
            'invoice_number' => ['required', 'string', 'max:80'],
            'reference' => ['nullable', 'string', 'max:80'],
            'object' => ['required', 'string', 'max:255'],
            'issue_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:issue_date'],
            'debtor_company_id' => [
                'required',
                Rule::exists('debtor_companies', 'id')->where(function ($q) use ($client) {
                    $q->whereIn('id', DebtorCompany::whereHas('banks', fn ($x) => $x->where('banks.id', $client->bank_id))->pluck('id'));
                }),
            ],
            'amount' => ['required', 'numeric', 'min:1'],
            'net_sale_amount' => ['nullable', 'numeric', 'min:0'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $documentPath = null;
        $documentName = null;
        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')->store('invoices', 'public');
            $documentName = $request->file('document')->getClientOriginalName();
        }

        $invoice = Invoice::create([
            'reference_internal' => $this->workflow->generateReference(),
            'invoice_number' => $data['invoice_number'],
            'reference' => $data['reference'] ?? null,
            'object' => $data['object'],
            'issue_date' => $data['issue_date'],
            'due_date' => $data['due_date'],
            'client_company_id' => $client->id,
            'debtor_company_id' => $data['debtor_company_id'],
            'bank_id' => $client->bank_id,
            'created_by' => $user->id,
            'amount' => $data['amount'],
            'net_sale_amount' => $data['net_sale_amount'] ?? null,
            'currency' => 'XOF',
            'status' => Invoice::STATUS_DRAFT,
            'document_path' => $documentPath,
            'document_name' => $documentName,
            'notes' => $data['notes'] ?? null,
        ]);

        $this->calculator->applyTo($invoice, now());

        return redirect()->route('client.invoices.show', $invoice)
            ->with('success', 'La facture a été enregistrée en brouillon.');
    }

    public function show(Invoice $invoice)
    {
        $this->authorizeView($invoice);
        $invoice->load(['debtorCompany', 'bank', 'logs.user', 'payments']);

        return view('client.invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $this->authorizeView($invoice);
        abort_unless($invoice->isEditable(), 403, 'Cette facture n\'est plus modifiable.');

        $client = $invoice->clientCompany;
        $debtors = DebtorCompany::query()
            ->whereHas('banks', fn ($q) => $q->where('banks.id', $client->bank_id))
            ->where('status', 'active')
            ->orderBy('legal_name')
            ->get();

        return view('client.invoices.edit', compact('invoice', 'debtors', 'client'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $this->authorizeView($invoice);
        abort_unless($invoice->isEditable(), 403);

        $data = $request->validate([
            'invoice_number' => ['required', 'string', 'max:80'],
            'reference' => ['nullable', 'string', 'max:80'],
            'object' => ['required', 'string', 'max:255'],
            'issue_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:issue_date'],
            'debtor_company_id' => ['required', 'exists:debtor_companies,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'net_sale_amount' => ['nullable', 'numeric', 'min:0'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($request->hasFile('document')) {
            if ($invoice->document_path) {
                Storage::disk('public')->delete($invoice->document_path);
            }
            $data['document_path'] = $request->file('document')->store('invoices', 'public');
            $data['document_name'] = $request->file('document')->getClientOriginalName();
        }

        unset($data['document']);
        $invoice->update($data);
        $this->calculator->applyTo($invoice->fresh(), now());

        return redirect()->route('client.invoices.show', $invoice)
            ->with('success', 'La facture a été mise à jour.');
    }

    public function submit(Invoice $invoice)
    {
        $this->authorizeView($invoice);
        try {
            $this->workflow->submit($invoice, auth()->user(), 'Soumis par le client');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
        return redirect()->route('client.invoices.show', $invoice)
            ->with('success', 'La facture a été déposée auprès de la banque.');
    }

    public function cancel(Request $request, Invoice $invoice)
    {
        $this->authorizeView($invoice);
        $data = $request->validate(['reason' => ['required', 'string', 'max:1000']]);
        try {
            $this->workflow->cancel($invoice, auth()->user(), $data['reason']);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
        return redirect()->route('client.invoices.show', $invoice)->with('success', 'La facture a été annulée.');
    }

    public function destroy(Invoice $invoice)
    {
        $this->authorizeView($invoice);
        abort_unless($invoice->isEditable(), 403);

        if ($invoice->document_path) {
            Storage::disk('public')->delete($invoice->document_path);
        }
        $invoice->delete();

        return redirect()->route('client.invoices.index')->with('success', 'La facture brouillon a été supprimée.');
    }

    protected function authorizeView(Invoice $invoice): void
    {
        abort_unless($invoice->client_company_id === auth()->user()->organization_id, 403);
    }
}
