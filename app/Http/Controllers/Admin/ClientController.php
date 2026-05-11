<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\ClientCompany;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = ClientCompany::with(['bank', 'users']);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('legal_name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('fiscal_id', 'like', "%{$search}%");
            });
        }

        $clients = $query->latest()->paginate(15)->withQueryString();
        return view('admin.clients.index', compact('clients'));
    }

    public function show(ClientCompany $client)
    {
        $client->load(['bank', 'users', 'invoices' => fn ($q) => $q->latest()->limit(10), 'latestKyc']);
        return view('admin.clients.show', compact('client'));
    }

    public function activate(ClientCompany $client, NotificationService $notifier)
    {
        $client->update([
            'status' => 'active',
            'validated_at' => now(),
            'validated_by' => auth()->id(),
        ]);
        User::where('organization_id', $client->id)
            ->where('account_type', User::ACCOUNT_CLIENT)
            ->update(['status' => User::STATUS_ACTIVE]);

        $notifier->notifyClientUsers(
            $client->id,
            'account.activated',
            'Compte activé',
            "Votre compte {$client->legal_name} a été validé. Vous pouvez maintenant déposer vos factures.",
            ['icon' => 'check-circle', 'color' => 'emerald']
        );

        return back()->with('success', 'Le compte client a été activé.');
    }

    public function reject(Request $request, ClientCompany $client, NotificationService $notifier)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:1000']]);
        $client->update(['status' => 'rejected']);
        User::where('organization_id', $client->id)
            ->where('account_type', User::ACCOUNT_CLIENT)
            ->update(['status' => User::STATUS_REJECTED]);

        $notifier->notifyClientUsers(
            $client->id,
            'account.rejected',
            'Compte rejeté',
            "Votre demande a été rejetée. Motif : {$data['reason']}",
            ['icon' => 'x-circle', 'color' => 'red']
        );
        return back()->with('success', 'Le compte client a été rejeté.');
    }

    public function block(ClientCompany $client)
    {
        $client->update(['status' => 'suspended']);
        User::where('organization_id', $client->id)
            ->where('account_type', User::ACCOUNT_CLIENT)
            ->update(['status' => User::STATUS_BLOCKED]);
        return back()->with('success', 'Le compte client a été bloqué.');
    }
}
