<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\ClientCompany;
use App\Models\DebtorCompany;
use App\Models\KycRecord;
use App\Models\KycStatusLog;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class KycController extends Controller
{
    public function index(Request $request)
    {
        $query = KycRecord::with(['submittedBy', 'reviewedBy', 'kycable'])->latest();

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($type = $request->get('type')) {
            $map = ['bank' => Bank::class, 'client' => ClientCompany::class, 'debtor' => DebtorCompany::class];
            if (isset($map[$type])) {
                $query->where('kycable_type', $map[$type]);
            }
        }

        $records = $query->paginate(15)->withQueryString();

        $stats = [
            'pending' => KycRecord::whereIn('status', ['submitted', 'in_review'])->count(),
            'approved' => KycRecord::where('status', 'approved')->count(),
            'rejected' => KycRecord::where('status', 'rejected')->count(),
            'changes_requested' => KycRecord::where('status', 'changes_requested')->count(),
        ];

        return view('admin.kyc.index', compact('records', 'stats'));
    }

    public function show(KycRecord $kyc)
    {
        $kyc->load(['submittedBy', 'reviewedBy', 'logs.user', 'kycable']);
        return view('admin.kyc.show', compact('kyc'));
    }

    public function approve(Request $request, KycRecord $kyc, AuditLogger $audit, NotificationService $notifier)
    {
        $data = $request->validate(['note' => ['nullable', 'string', 'max:2000']]);
        $from = $kyc->status;

        $kyc->update([
            'status' => 'approved',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'reviewer_notes' => $data['note'] ?? null,
        ]);

        KycStatusLog::create([
            'kyc_record_id' => $kyc->id,
            'from_status' => $from,
            'to_status' => 'approved',
            'comment' => $data['note'] ?? null,
            'user_id' => $request->user()->id,
        ]);

        if ($org = $kyc->kycable) {
            $org->update(['kyc_status' => 'approved']);

            $primaryContact = User::where('organization_id', $org->id)
                ->where('is_primary_contact', true)
                ->first();
            if ($primaryContact) {
                $primaryContact->update(['must_complete_kyc' => false]);
                $notifier->notify($primaryContact, 'kyc.approved', 'KYC approuvé',
                    'Votre dossier KYC a été approuvé. Vous avez maintenant accès complet à la plateforme.',
                    ['icon' => 'check-circle', 'color' => 'emerald']);
            }
        }

        $audit->log('kyc.approved', $kyc, ['context' => ['note' => $data['note'] ?? null]]);
        return redirect()->route('admin.kyc.index')->with('success', 'Dossier KYC approuvé.');
    }

    public function reject(Request $request, KycRecord $kyc, AuditLogger $audit, NotificationService $notifier)
    {
        $data = $request->validate(['note' => ['required', 'string', 'max:2000']]);
        $from = $kyc->status;

        $kyc->update([
            'status' => 'rejected',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'reviewer_notes' => $data['note'],
        ]);

        KycStatusLog::create([
            'kyc_record_id' => $kyc->id,
            'from_status' => $from,
            'to_status' => 'rejected',
            'comment' => $data['note'],
            'user_id' => $request->user()->id,
        ]);

        if ($org = $kyc->kycable) {
            $org->update(['kyc_status' => 'rejected']);

            $primaryContact = User::where('organization_id', $org->id)->where('is_primary_contact', true)->first();
            if ($primaryContact) {
                $notifier->notify($primaryContact, 'kyc.rejected', 'KYC rejeté',
                    "Votre dossier KYC a été rejeté. Motif : {$data['note']}",
                    ['icon' => 'x-circle', 'color' => 'red']);
            }
        }

        $audit->log('kyc.rejected', $kyc, ['context' => ['note' => $data['note']]]);
        return redirect()->route('admin.kyc.index')->with('success', 'Dossier KYC rejeté.');
    }

    public function requestChanges(Request $request, KycRecord $kyc, AuditLogger $audit, NotificationService $notifier)
    {
        $data = $request->validate(['note' => ['required', 'string', 'max:2000']]);
        $from = $kyc->status;

        $kyc->update([
            'status' => 'changes_requested',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'reviewer_notes' => $data['note'],
        ]);

        KycStatusLog::create([
            'kyc_record_id' => $kyc->id,
            'from_status' => $from,
            'to_status' => 'changes_requested',
            'comment' => $data['note'],
            'user_id' => $request->user()->id,
        ]);

        if ($org = $kyc->kycable) {
            $org->update(['kyc_status' => 'changes_requested']);
            $primaryContact = User::where('organization_id', $org->id)->where('is_primary_contact', true)->first();
            if ($primaryContact) {
                $primaryContact->update(['must_complete_kyc' => true]);
                $notifier->notify($primaryContact, 'kyc.changes_requested', 'Modifications KYC demandées',
                    "Des modifications sont requises sur votre dossier KYC : {$data['note']}",
                    ['icon' => 'pencil-square', 'color' => 'amber']);
            }
        }

        $audit->log('kyc.changes_requested', $kyc, ['context' => ['note' => $data['note']]]);
        return redirect()->route('admin.kyc.index')->with('success', 'Demande de compléments envoyée.');
    }

    public function markInReview(Request $request, KycRecord $kyc, AuditLogger $audit)
    {
        $from = $kyc->status;
        $kyc->update(['status' => 'in_review']);
        KycStatusLog::create([
            'kyc_record_id' => $kyc->id,
            'from_status' => $from,
            'to_status' => 'in_review',
            'user_id' => $request->user()->id,
        ]);
        $audit->log('kyc.in_review', $kyc);
        return back()->with('success', 'Dossier mis en revue.');
    }
}
