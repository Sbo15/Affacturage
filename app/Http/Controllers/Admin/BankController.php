<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BankController extends Controller
{
    public function index(Request $request)
    {
        $query = Bank::query()->withCount(['users', 'clientCompanies', 'invoices']);
        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }
        $banks = $query->orderBy('name')->paginate(15)->withQueryString();
        return view('admin.banks.index', compact('banks'));
    }

    public function create()
    {
        return view('admin.banks.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'unique:banks,code', 'max:20'],
            'name' => ['required', 'string', 'max:255'],
            'short_name' => ['nullable', 'string', 'max:80'],
            'swift_code' => ['nullable', 'string', 'max:20'],
            'country' => ['required', 'string', 'max:80'],
            'city' => ['nullable', 'string', 'max:80'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url'],
            'admin_first_name' => ['required', 'string'],
            'admin_last_name' => ['required', 'string'],
            'admin_email' => ['required', 'email', 'unique:users,email'],
        ]);

        $bank = Bank::create([
            'code' => $data['code'],
            'name' => $data['name'],
            'short_name' => $data['short_name'] ?? null,
            'swift_code' => $data['swift_code'] ?? null,
            'country' => $data['country'],
            'city' => $data['city'] ?? null,
            'address' => $data['address'] ?? null,
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'website' => $data['website'] ?? null,
            'status' => 'active',
            'kyc_status' => 'not_started',
        ]);

        $tempPassword = Str::random(12);
        $user = User::create([
            'first_name' => $data['admin_first_name'],
            'last_name' => $data['admin_last_name'],
            'name' => $data['admin_first_name'] . ' ' . $data['admin_last_name'],
            'email' => $data['admin_email'],
            'password' => Hash::make($tempPassword),
            'account_type' => User::ACCOUNT_BANK,
            'organization_id' => $bank->id,
            'status' => User::STATUS_ACTIVE,
            'must_complete_kyc' => true,
            'is_primary_contact' => true,
            'email_verified_at' => now(),
        ]);
        $user->assignRole('bank_admin');

        return redirect()->route('admin.banks.show', $bank)
            ->with('success', "La banque a été créée. Mot de passe temporaire: {$tempPassword}");
    }

    public function show(Bank $bank)
    {
        $bank->load(['users', 'clientCompanies', 'debtorCompanies']);
        $bank->loadCount(['invoices']);
        return view('admin.banks.show', compact('bank'));
    }
}
