<?php

namespace App\Http\Controllers\Bank;

use App\Http\Controllers\Concerns\ManagesOrganizationUsers;
use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    use ManagesOrganizationUsers;

    protected function accountType(): string
    {
        return User::ACCOUNT_BANK;
    }

    protected function availableRoles(): array
    {
        return [
            'bank_admin' => ['label' => 'Administrateur banque', 'description' => 'Toutes les actions sur les factures et les utilisateurs'],
            'bank_analyst' => ['label' => 'Analyste', 'description' => 'Analyse et acquisition des factures'],
            'bank_operations' => ['label' => 'Opérations', 'description' => 'Acquisition, envoi débiteur et paiement'],
            'bank_accountant' => ['label' => 'Comptable', 'description' => 'Consultation et export des paiements'],
            'bank_reader' => ['label' => 'Lecteur', 'description' => 'Consultation uniquement'],
        ];
    }

    protected function viewPrefix(): string
    {
        return 'bank';
    }

    protected function routePrefix(): string
    {
        return 'bank';
    }
}
