<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuotaIncreaseRequest extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'current_quota' => 'decimal:2',
        'requested_quota' => 'decimal:2',
        'increase_amount' => 'decimal:2',
        'decided_at' => 'datetime',
    ];

    public function debtorCompany(): BelongsTo
    {
        return $this->belongsTo(DebtorCompany::class);
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function decidedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }
}
