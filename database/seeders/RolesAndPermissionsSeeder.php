<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()['cache']->forget('spatie.permission.cache');

        $permissions = [
            'users' => ['users.view', 'users.create', 'users.update', 'users.delete'],
            'roles' => ['roles.view', 'roles.assign'],
            'banks' => ['banks.view', 'banks.create', 'banks.update', 'banks.delete'],
            'debtors' => ['debtors.view', 'debtors.create', 'debtors.update', 'debtors.delete'],
            'clients' => ['clients.view', 'clients.validate', 'clients.update', 'clients.block'],
            'kyc' => ['kyc.view', 'kyc.submit', 'kyc.review', 'kyc.approve', 'kyc.reject'],
            'invoices' => [
                'invoices.view', 'invoices.create', 'invoices.update', 'invoices.delete',
                'invoices.submit', 'invoices.acquire', 'invoices.send_to_debtor',
                'invoices.validate', 'invoices.reject', 'invoices.cancel', 'invoices.pay',
            ],
            'quotas' => ['quotas.view', 'quotas.adjust', 'quotas.approve_request', 'quotas.request_increase'],
            'commissions' => ['commissions.view', 'commissions.update'],
            'payments' => ['payments.view', 'payments.create'],
            'messages' => ['messages.view', 'messages.send'],
            'reports' => ['reports.view', 'reports.export'],
            'audit' => ['audit.view'],
            'settings' => ['settings.view', 'settings.update'],
        ];

        foreach ($permissions as $group => $perms) {
            foreach ($perms as $perm) {
                Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
            }
        }

        $roles = [
            'super_admin' => Permission::all()->pluck('name')->toArray(),
            'admin_metier' => array_merge(
                $permissions['users'], $permissions['banks'], $permissions['debtors'],
                $permissions['clients'], $permissions['invoices'], $permissions['quotas'],
                $permissions['commissions'], $permissions['payments'], $permissions['messages'],
                $permissions['reports']
            ),
            'admin_conformite' => array_merge(
                ['users.view'], $permissions['clients'], $permissions['kyc'],
                ['banks.view', 'debtors.view', 'reports.view', 'audit.view']
            ),
            'admin_financier' => array_merge(
                $permissions['commissions'], $permissions['quotas'], $permissions['payments'],
                ['invoices.view', 'reports.view', 'reports.export']
            ),
            'admin_support' => ['users.view', 'invoices.view', 'messages.view', 'messages.send'],

            'bank_admin' => array_merge(
                ['users.view', 'users.create', 'users.update'],
                ['invoices.view', 'invoices.acquire', 'invoices.send_to_debtor', 'invoices.reject', 'invoices.pay'],
                ['payments.view', 'payments.create', 'messages.view', 'messages.send', 'reports.view', 'reports.export'],
                ['debtors.view']
            ),
            'bank_analyst' => [
                'invoices.view', 'invoices.acquire', 'invoices.send_to_debtor',
                'messages.view', 'messages.send', 'reports.view', 'debtors.view',
            ],
            'bank_operations' => [
                'invoices.view', 'invoices.send_to_debtor', 'invoices.pay',
                'payments.view', 'payments.create', 'messages.view', 'messages.send', 'debtors.view',
            ],
            'bank_accountant' => [
                'invoices.view', 'payments.view', 'reports.view', 'reports.export', 'debtors.view',
            ],
            'bank_reader' => ['invoices.view', 'reports.view', 'debtors.view'],

            'debtor_admin' => array_merge(
                ['users.view', 'users.create', 'users.update'],
                ['invoices.view', 'invoices.validate', 'invoices.reject'],
                ['quotas.view', 'quotas.request_increase', 'messages.view', 'messages.send']
            ),
            'debtor_validator' => [
                'invoices.view', 'invoices.validate', 'invoices.reject',
                'quotas.view', 'messages.view', 'messages.send',
            ],
            'debtor_supervisor' => [
                'invoices.view', 'quotas.view', 'reports.view',
                'messages.view', 'messages.send',
            ],
            'debtor_reader' => ['invoices.view', 'quotas.view'],

            'client_admin' => array_merge(
                ['users.view', 'users.create', 'users.update'],
                ['invoices.view', 'invoices.create', 'invoices.update', 'invoices.delete', 'invoices.submit', 'invoices.cancel'],
                ['messages.view', 'messages.send', 'reports.view', 'payments.view']
            ),
            'client_accountant' => [
                'invoices.view', 'invoices.create', 'invoices.update', 'invoices.submit',
                'messages.view', 'messages.send', 'payments.view',
            ],
            'client_financial_manager' => [
                'invoices.view', 'invoices.create', 'invoices.submit', 'invoices.cancel',
                'reports.view', 'messages.view', 'messages.send', 'payments.view',
            ],
            'client_reader' => ['invoices.view', 'reports.view', 'payments.view'],
        ];

        foreach ($roles as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($perms);
        }
    }
}
