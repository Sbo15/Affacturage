<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    public const ACCOUNT_ADMIN = 'admin';
    public const ACCOUNT_BANK = 'bank';
    public const ACCOUNT_DEBTOR = 'debtor';
    public const ACCOUNT_CLIENT = 'client';

    public const STATUS_PENDING = 'pending';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_BLOCKED = 'blocked';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_ARCHIVED = 'archived';

    protected $guarded = ['id'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_primary_contact' => 'boolean',
            'must_complete_kyc' => 'boolean',
        ];
    }

    public function getFullNameAttribute(): string
    {
        if ($this->first_name || $this->last_name) {
            return trim($this->first_name . ' ' . $this->last_name);
        }
        return $this->name;
    }

    public function getInitialsAttribute(): string
    {
        $name = $this->full_name ?: $this->email;
        $parts = preg_split('/\s+/', trim($name));
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= mb_substr($part, 0, 1);
        }
        return mb_strtoupper($initials ?: 'U');
    }

    public function isAdmin(): bool
    {
        return $this->account_type === self::ACCOUNT_ADMIN;
    }

    public function isBank(): bool
    {
        return $this->account_type === self::ACCOUNT_BANK;
    }

    public function isDebtor(): bool
    {
        return $this->account_type === self::ACCOUNT_DEBTOR;
    }

    public function isClient(): bool
    {
        return $this->account_type === self::ACCOUNT_CLIENT;
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class, 'organization_id')->where('account_type', self::ACCOUNT_BANK);
    }

    public function debtorCompany(): BelongsTo
    {
        return $this->belongsTo(DebtorCompany::class, 'organization_id');
    }

    public function clientCompany(): BelongsTo
    {
        return $this->belongsTo(ClientCompany::class, 'organization_id');
    }

    public function organization()
    {
        return match ($this->account_type) {
            self::ACCOUNT_BANK => Bank::find($this->organization_id),
            self::ACCOUNT_DEBTOR => DebtorCompany::find($this->organization_id),
            self::ACCOUNT_CLIENT => ClientCompany::find($this->organization_id),
            default => null,
        };
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class)->orderByDesc('created_at');
    }

    public function unreadAppNotifications(): HasMany
    {
        return $this->appNotifications()->whereNull('read_at');
    }

    public function createdInvoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'created_by');
    }
}
