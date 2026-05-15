<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Message;
use App\Models\MessageThread;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $threads = MessageThread::query()
            ->whereHas('participants', fn ($q) => $q->where('users.id', $user->id))
            ->with(['createdBy', 'invoice', 'participants', 'lastMessage'])
            ->orderByDesc('last_message_at')
            ->paginate(20);

        return view('messages.index', compact('threads'));
    }

    public function show(MessageThread $thread, Request $request)
    {
        $user = $request->user();
        abort_unless($thread->participants()->where('users.id', $user->id)->exists(), 403);

        $thread->load(['messages.user', 'participants', 'invoice']);
        $thread->participants()->updateExistingPivot($user->id, ['last_read_at' => now()]);

        return view('messages.show', compact('thread'));
    }

    public function store(Request $request, MessageThread $thread, NotificationService $notifier)
    {
        $user = $request->user();
        abort_unless($thread->participants()->where('users.id', $user->id)->exists(), 403);

        $data = $request->validate(['body' => ['required', 'string', 'max:5000']]);

        $message = Message::create([
            'message_thread_id' => $thread->id,
            'user_id' => $user->id,
            'body' => $data['body'],
        ]);

        $thread->update(['last_message_at' => now()]);

        foreach ($thread->participants as $participant) {
            if ($participant->id === $user->id) {
                continue;
            }
            $notifier->notify(
                $participant,
                'message.new',
                'Nouveau message',
                "Vous avez reçu un message de {$user->full_name}",
                ['icon' => 'envelope', 'color' => 'blue', 'url' => route('messages.show', $thread)]
            );
        }

        return redirect()->route('messages.show', $thread);
    }

    public function create(Request $request)
    {
        $user = $request->user();
        $invoiceId = $request->get('invoice_id');
        $invoice = $invoiceId ? Invoice::find($invoiceId) : null;

        if (!$invoice) {
            return redirect()->route('messages.index');
        }

        $recipients = $this->potentialRecipients($user, $invoice);
        return view('messages.create', compact('invoice', 'recipients'));
    }

    public function startThread(Request $request, NotificationService $notifier)
    {
        $user = $request->user();
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'invoice_id' => ['nullable', 'exists:invoices,id'],
            'recipient_id' => ['required', 'exists:users,id'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $invoice = $data['invoice_id'] ? Invoice::find($data['invoice_id']) : null;
        $recipient = User::find($data['recipient_id']);

        $thread = MessageThread::create([
            'subject' => $data['subject'],
            'invoice_id' => $invoice?->id,
            'bank_id' => $invoice?->bank_id,
            'client_company_id' => $invoice?->client_company_id,
            'debtor_company_id' => $invoice?->debtor_company_id,
            'created_by' => $user->id,
            'last_message_at' => now(),
        ]);

        $thread->participants()->syncWithoutDetaching([$user->id, $recipient->id]);

        Message::create([
            'message_thread_id' => $thread->id,
            'user_id' => $user->id,
            'body' => $data['body'],
        ]);

        $notifier->notify($recipient, 'message.new', 'Nouvelle conversation',
            "Nouveau message de {$user->full_name}",
            ['icon' => 'envelope', 'color' => 'blue', 'url' => route('messages.show', $thread)]
        );

        return redirect()->route('messages.show', $thread);
    }

    protected function potentialRecipients(User $user, Invoice $invoice): \Illuminate\Support\Collection
    {
        if ($user->isClient()) {
            $hasRelation = Invoice::query()
                ->where('client_company_id', $invoice->client_company_id)
                ->where('bank_id', $invoice->bank_id)
                ->whereIn('status', [Invoice::STATUS_ACQUIRED, Invoice::STATUS_SENT_TO_DEBTOR, Invoice::STATUS_VALIDATED, Invoice::STATUS_PAID])
                ->exists();
            if (!$hasRelation) {
                return collect();
            }
            return User::where('account_type', User::ACCOUNT_BANK)
                ->where('organization_id', $invoice->bank_id)
                ->where('status', User::STATUS_ACTIVE)
                ->get();
        }

        if ($user->isBank()) {
            $hasRelation = Invoice::query()
                ->where('bank_id', $invoice->bank_id)
                ->where('client_company_id', $invoice->client_company_id)
                ->whereIn('status', [Invoice::STATUS_ACQUIRED, Invoice::STATUS_SENT_TO_DEBTOR, Invoice::STATUS_VALIDATED, Invoice::STATUS_PAID])
                ->exists();
            if (!$hasRelation) {
                return collect();
            }
            return User::where('account_type', User::ACCOUNT_CLIENT)
                ->where('organization_id', $invoice->client_company_id)
                ->where('status', User::STATUS_ACTIVE)
                ->get();
        }

        if ($user->isDebtor()) {
            return User::where('account_type', User::ACCOUNT_BANK)
                ->where('organization_id', $invoice->bank_id)
                ->where('status', User::STATUS_ACTIVE)
                ->get();
        }

        return collect();
    }
}
