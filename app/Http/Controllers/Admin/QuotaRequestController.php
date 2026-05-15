<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuotaIncreaseRequest;
use App\Services\AuditLogger;
use App\Services\NotificationService;
use App\Services\QuotaManager;
use Illuminate\Http\Request;

class QuotaRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = QuotaIncreaseRequest::with(['debtorCompany', 'requestedBy', 'decidedBy'])->latest();

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $items = $query->paginate(15)->withQueryString();

        $stats = [
            'pending' => QuotaIncreaseRequest::where('status', 'pending')->count(),
            'approved' => QuotaIncreaseRequest::where('status', 'approved')->count(),
            'rejected' => QuotaIncreaseRequest::where('status', 'rejected')->count(),
            'pending_amount' => (float) QuotaIncreaseRequest::where('status', 'pending')->sum('increase_amount'),
        ];

        return view('admin.quota_requests.index', compact('items', 'stats'));
    }

    public function approve(Request $request, QuotaIncreaseRequest $quotaRequest, QuotaManager $manager, NotificationService $notifier, AuditLogger $audit)
    {
        abort_unless($quotaRequest->status === 'pending', 422, 'Cette demande a déjà été traitée.');

        $data = $request->validate(['comment' => ['nullable', 'string', 'max:1000']]);

        $manager->adjust(
            $quotaRequest->debtorCompany,
            (float) $quotaRequest->requested_quota,
            $request->user(),
            "Approbation demande #{$quotaRequest->id} : {$data['comment']}"
        );

        $quotaRequest->update([
            'status' => 'approved',
            'decided_by' => $request->user()->id,
            'decided_at' => now(),
            'decision_comment' => $data['comment'] ?? null,
        ]);

        $notifier->notifyDebtorUsers(
            $quotaRequest->debtor_company_id,
            'quota.approved',
            'Demande de quota approuvée',
            "Votre demande d'augmentation de quota a été approuvée. Nouveau quota : " . number_format($quotaRequest->requested_quota, 0, ',', ' ') . " XOF.",
            ['icon' => 'arrow-trending-up', 'color' => 'emerald']
        );

        $audit->log('quota_request.approved', $quotaRequest, ['context' => ['comment' => $data['comment'] ?? null]]);
        return back()->with('success', 'Demande approuvée et quota ajusté.');
    }

    public function reject(Request $request, QuotaIncreaseRequest $quotaRequest, NotificationService $notifier, AuditLogger $audit)
    {
        abort_unless($quotaRequest->status === 'pending', 422);

        $data = $request->validate(['comment' => ['required', 'string', 'max:1000']]);

        $quotaRequest->update([
            'status' => 'rejected',
            'decided_by' => $request->user()->id,
            'decided_at' => now(),
            'decision_comment' => $data['comment'],
        ]);

        $notifier->notifyDebtorUsers(
            $quotaRequest->debtor_company_id,
            'quota.rejected',
            'Demande de quota rejetée',
            "Votre demande d'augmentation a été rejetée. Motif : {$data['comment']}",
            ['icon' => 'x-circle', 'color' => 'red']
        );

        $audit->log('quota_request.rejected', $quotaRequest, ['context' => ['comment' => $data['comment']]]);
        return back()->with('success', 'Demande rejetée.');
    }
}
