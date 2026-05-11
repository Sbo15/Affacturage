<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DebtorCompany extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'global_quota' => 'decimal:2',
        'used_quota' => 'decimal:2',
        'settings' => 'array',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'organization_id')
            ->where('account_type', User::ACCOUNT_DEBTOR);
    }

    public function banks(): BelongsToMany
    {
        return $this->belongsToMany(Bank::class, 'bank_debtor_company')
            ->withPivot('is_active')
            ->withTimestamps();
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function quotaMovements(): HasMany
    {
        return $this->hasMany(QuotaMovement::class)->orderByDesc('created_at');
    }

    public function quotaRequests(): HasMany
    {
        return $this->hasMany(QuotaIncreaseRequest::class)->orderByDesc('created_at');
    }

    public function kycRecords(): MorphMany
    {
        return $this->morphMany(KycRecord::class, 'kycable');
    }

    public function getAvailableQuotaAttribute(): float
    {
        return (float) $this->global_quota - (float) $this->used_quota;
    }

    public function getUsagePercentAttribute(): float
    {
        if ((float) $this->global_quota <= 0) {
            return 0;
        }
        return min(100, round(((float) $this->used_quota / (float) $this->global_quota) * 100, 2));
    }
}
