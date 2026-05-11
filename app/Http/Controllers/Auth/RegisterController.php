<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\ClientCompany;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    public function show()
    {
        $banks = Bank::where('status', 'active')->orderBy('name')->get();
        return view('auth.register', compact('banks'));
    }

    public function store(Request $request, NotificationService $notifier)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'fiscal_id' => ['required', 'string', 'max:80'],
            'company_name' => ['required', 'string', 'max:255'],
            'rib' => ['nullable', 'string', 'max:80'],
            'email' => ['required', 'email', 'unique:users,email'],
            'address' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:80'],
            'bank_id' => ['required', 'exists:banks,id'],
            'company_type' => ['required', 'in:TPE,PME,ETI,GE,AUTRE'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($data, $notifier) {
            $client = ClientCompany::create([
                'code' => 'CLI-' . strtoupper(Str::random(8)),
                'legal_name' => $data['company_name'],
                'fiscal_id' => $data['fiscal_id'],
                'rib' => $data['rib'] ?? null,
                'country' => $data['country'],
                'address' => $data['address'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'company_type' => $data['company_type'],
                'bank_id' => $data['bank_id'],
                'status' => 'pending',
                'kyc_status' => 'not_started',
            ]);

            $user = User::create([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'name' => $data['first_name'] . ' ' . $data['last_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'job_title' => $data['job_title'] ?? null,
                'password' => Hash::make($data['password']),
                'account_type' => User::ACCOUNT_CLIENT,
                'organization_id' => $client->id,
                'status' => User::STATUS_PENDING,
                'is_primary_contact' => true,
                'must_complete_kyc' => true,
            ]);

            $user->assignRole('client_admin');

            $notifier->notifyAdmins(
                'client.registration',
                'Nouvelle inscription client',
                "L'entreprise {$client->legal_name} demande la validation de son compte.",
                ['icon' => 'user-plus', 'color' => 'blue', 'url' => route('admin.clients.show', $client)]
            );
        });

        return redirect()->route('login')
            ->with('status', 'Votre inscription a été prise en compte. Vous recevrez un email dès la validation de votre compte par l\'administration.');
    }
}
