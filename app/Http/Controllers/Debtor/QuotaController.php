<?php

namespace App\Http\Controllers\Debtor;

use App\Http\Controllers\Controller;
use App\Models\DebtorCompany;
use App\Models\QuotaIncreaseRequest;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class QuotaController extends Controller
{
    public function index(Request $request)
    {
        /** @var DebtorCompany $debtor */
        $debtor = DebtorCompany::findOrFail($request->user()->organization_id);
        $movements = $debtor->quotaMovements()->paginate(20);
        $requests = $debtor->quotaRequests()->limit(10)->get();
        return view('debtor.quota.index', compact('debtor', 'movements', 'requests'));
    }

    public function requestIncrease(Request $request, NotificationService $notifier)
    {
        $user = $request->user();
        /** @var DebtorCompany $debtor */
        $debtor = DebtorCompany::findOrFail($user->organization_id);

        $data = $request->validate([
            'requested_quota' => ['required', 'numeric', 'min:' . $debtor->global_quota],
            'motivation' => ['required', 'string', 'max:1000'],
        ]);

        $quotaRequest = QuotaIncreaseRequest::create([
            'debtor_company_id' => $debtor->id,
            'current_quota' => $debtor->global_quota,
            'requested_quota' => $data['requested_quota'],
            'increase_amount' => $data['requested_quota'] - $debtor->global_quota,
            'motivation' => $data['motivation'],
            'status' => 'pending',
            'requested_by' => $user->id,
        ]);

        $notifier->notifyAdmins(
            'quota.increase_request',
            'Demande d\'augmentation de quota',
            "Le débiteur {$debtor->legal_name} demande l'augmentation de son quota.",
            ['icon' => 'arrow-trending-up', 'color' => 'amber', 'url' => route('admin.debtors.show', $debtor)]
        );

        return back()->with('success', 'Votre demande a été soumise à l\'administration.');
    }
}
