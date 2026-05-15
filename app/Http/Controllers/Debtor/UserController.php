<?php

namespace App\Http\Controllers\Debtor;

use App\Http\Controllers\Concerns\ManagesOrganizationUsers;
use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    use ManagesOrganizationUsers;

    protected function accountType(): string
    {
        return User::ACCOUNT_DEBTOR;
    }

    protected function availableRoles(): array
    {
        return [
            'debtor_admin' => ['label' => 'Administrateur débiteur', 'description' => 'Gestion complète et utilisateurs'],
            'debtor_validator' => ['label' => 'Validateur', 'description' => 'Validation ou rejet des factures'],
            'debtor_supervisor' => ['label' => 'Superviseur', 'description' => 'Consultation et reporting'],
            'debtor_reader' => ['label' => 'Lecteur', 'description' => 'Consultation uniquement'],
        ];
    }

    protected function viewPrefix(): string
    {
        return 'debtor';
    }

    protected function routePrefix(): string
    {
        return 'debtor';
    }
}
