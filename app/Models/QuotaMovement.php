<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuotaMovement extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'amount' => 'decimal:2',
        'quota_before' => 'decimal:2',
        'quota_after' => 'decimal:2',
        'used_before' => 'decimal:2',
        'used_after' => 'decimal:2',
    ];

    public function debtorCompany(): BelongsTo
    {
        return $this->belongsTo(DebtorCompany::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
