<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClientCompany extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'settings' => 'array',
        'validated_at' => 'datetime',
    ];

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'organization_id')
            ->where('account_type', User::ACCOUNT_CLIENT);
    }

    public function primaryContact()
    {
        return $this->users()->where('is_primary_contact', true)->first();
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function kycRecords(): MorphMany
    {
        return $this->morphMany(KycRecord::class, 'kycable');
    }

    public function latestKyc()
    {
        return $this->morphOne(KycRecord::class, 'kycable')->latestOfMany();
    }
}
