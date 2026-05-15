<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_ACQUIRED = 'acquired';
    public const STATUS_SENT_TO_DEBTOR = 'sent_to_debtor';
    public const STATUS_VALIDATED = 'validated';
    public const STATUS_PAID = 'paid';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_DRAFT => 'Brouillon',
        self::STATUS_SUBMITTED => 'Déposée',
        self::STATUS_ACQUIRED => 'Acquise',
        self::STATUS_SENT_TO_DEBTOR => 'Envoyée au débiteur',
        self::STATUS_VALIDATED => 'Validée',
        self::STATUS_PAID => 'Payée',
        self::STATUS_REJECTED => 'Rejetée',
        self::STATUS_CANCELLED => 'Annulée',
    ];

    public const STATUS_COLORS = [
        self::STATUS_DRAFT => 'gray',
        self::STATUS_SUBMITTED => 'blue',
        self::STATUS_ACQUIRED => 'indigo',
        self::STATUS_SENT_TO_DEBTOR => 'purple',
        self::STATUS_VALIDATED => 'emerald',
        self::STATUS_PAID => 'green',
        self::STATUS_REJECTED => 'red',
        self::STATUS_CANCELLED => 'orange',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'amount' => 'decimal:2',
        'net_sale_amount' => 'decimal:2',
        'commission_rate' => 'decimal:4',
        'commission_amount' => 'decimal:2',
        'bank_commission' => 'decimal:2',
        'insurance_commission' => 'decimal:2',
        'admin_commission' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'net_amount_to_client' => 'decimal:2',
        'financial_snapshot' => 'array',
        'attachments' => 'array',
        'submitted_at' => 'datetime',
        'acquired_at' => 'datetime',
        'sent_to_debtor_at' => 'datetime',
        'validated_at' => 'datetime',
        'paid_at' => 'datetime',
        'rejected_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'quota_consumed' => 'boolean',
    ];

    public function clientCompany(): BelongsTo
    {
        return $this->belongsTo(ClientCompany::class);
    }

    public function debtorCompany(): BelongsTo
    {
        return $this->belongsTo(DebtorCompany::class);
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(InvoiceStatusLog::class)->orderBy('created_at');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function quotaMovements(): HasMany
    {
        return $this->hasMany(QuotaMovement::class);
    }

    public function messageThreads(): HasMany
    {
        return $this->hasMany(MessageThread::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'gray';
    }

    public function isEditable(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function canBeSubmitted(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function canBeAcquired(): bool
    {
        return $this->status === self::STATUS_SUBMITTED;
    }

    public function canBeSentToDebtor(): bool
    {
        return $this->status === self::STATUS_ACQUIRED;
    }

    public function canBeValidated(): bool
    {
        return $this->status === self::STATUS_SENT_TO_DEBTOR;
    }

    public function canBePaid(): bool
    {
        return $this->status === self::STATUS_VALIDATED;
    }

    public function canBeRejected(): bool
    {
        return in_array($this->status, [
            self::STATUS_SUBMITTED,
            self::STATUS_ACQUIRED,
            self::STATUS_SENT_TO_DEBTOR,
            self::STATUS_VALIDATED,
        ]);
    }

    public function canBeCancelled(): bool
    {
        return !in_array($this->status, [self::STATUS_PAID, self::STATUS_CANCELLED, self::STATUS_REJECTED]);
    }

    public function getDaysUntilDueFromNow(): int
    {
        $now = now()->startOfDay();
        return max(0, $now->diffInDays($this->due_date, false));
    }
}
