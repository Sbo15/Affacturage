<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\DebtorCompany;
use App\Models\User;
use App\Services\QuotaManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DebtorController extends Controller
{
    public function index(Request $request)
    {
        $query = DebtorCompany::with(['banks'])->withCount(['invoices']);
        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('legal_name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }
        $debtors = $query->orderBy('legal_name')->paginate(15)->withQueryString();
        return view('admin.debtors.index', compact('debtors'));
    }

    public function create()
    {
        $banks = Bank::where('status', 'active')->orderBy('name')->get();
        return view('admin.debtors.create', compact('banks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'unique:debtor_companies,code', 'max:20'],
            'legal_name' => ['required', 'string', 'max:255'],
            'fiscal_id' => ['nullable', 'string', 'max:80'],
            'country' => ['required', 'string', 'max:80'],
            'city' => ['nullable', 'string', 'max:80'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email'],
            'global_quota' => ['required', 'numeric', 'min:0'],
            'quota_currency' => ['required', 'string', 'size:3'],
            'banks' => ['nullable', 'array'],
            'banks.*' => ['exists:banks,id'],
            'admin_first_name' => ['required', 'string'],
            'admin_last_name' => ['required', 'string'],
            'admin_email' => ['required', 'email', 'unique:users,email'],
        ]);

        $debtor = DebtorCompany::create([
            'code' => $data['code'],
            'legal_name' => $data['legal_name'],
            'fiscal_id' => $data['fiscal_id'] ?? null,
            'country' => $data['country'],
            'city' => $data['city'] ?? null,
            'address' => $data['address'] ?? null,
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'global_quota' => $data['global_quota'],
            'used_quota' => 0,
            'quota_currency' => $data['quota_currency'],
            'status' => 'active',
            'kyc_status' => 'not_started',
        ]);

        if (!empty($data['banks'])) {
            $debtor->banks()->sync($data['banks']);
        }

        $tempPassword = Str::random(12);
        $user = User::create([
            'first_name' => $data['admin_first_name'],
            'last_name' => $data['admin_last_name'],
            'name' => $data['admin_first_name'] . ' ' . $data['admin_last_name'],
            'email' => $data['admin_email'],
            'password' => Hash::make($tempPassword),
            'account_type' => User::ACCOUNT_DEBTOR,
            'organization_id' => $debtor->id,
            'status' => User::STATUS_ACTIVE,
            'is_primary_contact' => true,
            'email_verified_at' => now(),
        ]);
        $user->assignRole('debtor_admin');

        return redirect()->route('admin.debtors.show', $debtor)
            ->with('success', "La société débitrice a été créée. Mot de passe temporaire: {$tempPassword}");
    }

    public function show(DebtorCompany $debtor)
    {
        $debtor->load(['banks', 'users', 'quotaMovements' => fn ($q) => $q->limit(20), 'quotaRequests' => fn ($q) => $q->limit(10)]);
        return view('admin.debtors.show', compact('debtor'));
    }

    public function adjustQuota(Request $request, DebtorCompany $debtor, QuotaManager $manager)
    {
        $data = $request->validate([
            'new_quota' => ['required', 'numeric', 'min:0'],
            'reason' => ['required', 'string', 'max:500'],
        ]);
        $manager->adjust($debtor, (float) $data['new_quota'], auth()->user(), $data['reason']);
        return back()->with('success', 'Le quota global a été ajusté.');
    }
}
