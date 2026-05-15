<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Concerns\ManagesOrganizationUsers;
use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    use ManagesOrganizationUsers;

    protected function accountType(): string
    {
        return User::ACCOUNT_CLIENT;
    }

    protected function availableRoles(): array
    {
        return [
            'client_admin' => ['label' => 'Administrateur', 'description' => 'Gestion complète et utilisateurs'],
            'client_accountant' => ['label' => 'Comptable', 'description' => 'Dépose et soumet les factures'],
            'client_financial_manager' => ['label' => 'Responsable financier', 'description' => 'Dépôt, soumission et reporting'],
            'client_reader' => ['label' => 'Lecteur', 'description' => 'Consultation uniquement'],
        ];
    }

    protected function viewPrefix(): string
    {
        return 'client';
    }

    protected function routePrefix(): string
    {
        return 'client';
    }
}
