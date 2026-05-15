<?php

namespace App\Http\Controllers;

use App\Models\KycRecord;
use App\Models\KycStatusLog;
use App\Models\User;
use Illuminate\Http\Request;

class KycController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $org = $user->organization();
        $kyc = $org ? $org->latestKyc()->first() : null;

        return view('kyc.show', compact('user', 'org', 'kyc'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $org = $user->organization();
        abort_unless($org, 404);

        $data = $request->validate([
            'legal_form' => ['required', 'string', 'max:80'],
            'registration_number' => ['required', 'string', 'max:80'],
            'tax_id' => ['required', 'string', 'max:80'],
            'capital' => ['nullable', 'string', 'max:80'],
            'activity_sector' => ['required', 'string', 'max:120'],
            'annual_revenue' => ['nullable', 'numeric'],
            'employees_count' => ['nullable', 'integer'],
            'manager_name' => ['required', 'string', 'max:255'],
            'manager_phone' => ['required', 'string', 'max:50'],
            'manager_email' => ['required', 'email'],
            'company_address' => ['required', 'string', 'max:255'],
            'company_city' => ['required', 'string', 'max:80'],
            'company_country' => ['required', 'string', 'max:80'],
            'bank_account' => ['nullable', 'string'],
            'beneficial_owners' => ['nullable', 'string'],
            'documents' => ['nullable', 'array'],
            'documents.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $documents = [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $path = $file->store('kyc/' . $org->id, 'public');
                $documents[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'uploaded_at' => now()->toIso8601String(),
                ];
            }
        }

        unset($data['documents']);

        $kyc = KycRecord::create([
            'kycable_type' => get_class($org),
            'kycable_id' => $org->id,
            'status' => 'submitted',
            'payload' => $data,
            'documents' => $documents,
            'submitted_by' => $user->id,
            'submitted_at' => now(),
        ]);

        KycStatusLog::create([
            'kyc_record_id' => $kyc->id,
            'from_status' => 'not_started',
            'to_status' => 'submitted',
            'user_id' => $user->id,
        ]);

        $org->update(['kyc_status' => 'submitted']);
        $user->update(['must_complete_kyc' => false]);

        return redirect()->to($this->dashboardFor($user))
            ->with('success', 'Votre dossier KYC a été soumis. Notre équipe l\'examinera prochainement.');
    }

    protected function dashboardFor(User $user): string
    {
        return match ($user->account_type) {
            User::ACCOUNT_ADMIN => route('admin.dashboard'),
            User::ACCOUNT_BANK => route('bank.dashboard'),
            User::ACCOUNT_DEBTOR => route('debtor.dashboard'),
            User::ACCOUNT_CLIENT => route('client.dashboard'),
            default => route('login'),
        };
    }
}
