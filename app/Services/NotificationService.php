<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\User;
use Illuminate\Support\Collection;

class NotificationService
{
    public function notify(User|int $user, string $type, string $title, string $message, array $options = []): AppNotification
    {
        $userId = $user instanceof User ? $user->id : $user;
        return AppNotification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'icon' => $options['icon'] ?? null,
            'color' => $options['color'] ?? 'blue',
            'action_url' => $options['url'] ?? null,
            'data' => $options['data'] ?? null,
        ]);
    }

    public function notifyMany(Collection|array $users, string $type, string $title, string $message, array $options = []): void
    {
        foreach ($users as $user) {
            $this->notify($user, $type, $title, $message, $options);
        }
    }

    public function notifyAdmins(string $type, string $title, string $message, array $options = []): void
    {
        $admins = User::where('account_type', User::ACCOUNT_ADMIN)
            ->where('status', User::STATUS_ACTIVE)
            ->get();
        $this->notifyMany($admins, $type, $title, $message, $options);
    }

    public function notifyBankUsers(int $bankId, string $type, string $title, string $message, array $options = []): void
    {
        $users = User::where('account_type', User::ACCOUNT_BANK)
            ->where('organization_id', $bankId)
            ->where('status', User::STATUS_ACTIVE)
            ->get();
        $this->notifyMany($users, $type, $title, $message, $options);
    }

    public function notifyDebtorUsers(int $debtorId, string $type, string $title, string $message, array $options = []): void
    {
        $users = User::where('account_type', User::ACCOUNT_DEBTOR)
            ->where('organization_id', $debtorId)
            ->where('status', User::STATUS_ACTIVE)
            ->get();
        $this->notifyMany($users, $type, $title, $message, $options);
    }

    public function notifyClientUsers(int $clientId, string $type, string $title, string $message, array $options = []): void
    {
        $users = User::where('account_type', User::ACCOUNT_CLIENT)
            ->where('organization_id', $clientId)
            ->where('status', User::STATUS_ACTIVE)
            ->get();
        $this->notifyMany($users, $type, $title, $message, $options);
    }
}
