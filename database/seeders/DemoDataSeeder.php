<?php

namespace Database\Seeders;

use App\Models\Bank;
use App\Models\ClientCompany;
use App\Models\DebtorCompany;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@affacturage.app'],
            [
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'name' => 'Super Admin',
                'phone' => '+225 07 00 00 00 00',
                'job_title' => 'Administrateur Principal',
                'password' => Hash::make('password'),
                'account_type' => User::ACCOUNT_ADMIN,
                'status' => User::STATUS_ACTIVE,
                'email_verified_at' => now(),
                'is_primary_contact' => true,
            ]
        );
        $admin->assignRole('super_admin');

        $bankNames = [
            ['code' => 'SGB', 'name' => 'Société Générale de Banque', 'short_name' => 'SGB', 'swift_code' => 'SGCIIVABCI'],
            ['code' => 'BICICI', 'name' => 'Banque Internationale pour le Commerce et l\'Industrie', 'short_name' => 'BICICI', 'swift_code' => 'BICICIABCI'],
            ['code' => 'NSIA', 'name' => 'NSIA Banque', 'short_name' => 'NSIA', 'swift_code' => 'BIAOIVABCI'],
            ['code' => 'ECO', 'name' => 'Ecobank Côte d\'Ivoire', 'short_name' => 'Ecobank', 'swift_code' => 'ECOCCIABCI'],
        ];

        $banks = [];
        foreach ($bankNames as $idx => $b) {
            $needsKyc = $idx === 0;
            $bank = Bank::firstOrCreate(
                ['code' => $b['code']],
                array_merge($b, [
                    'city' => 'Abidjan',
                    'address' => 'Plateau, Abidjan',
                    'phone' => '+225 27 20 00 00 00',
                    'email' => strtolower($b['code']) . '@bank.test',
                    'website' => 'https://' . strtolower($b['code']) . '.bank',
                    'status' => 'active',
                    'kyc_status' => $needsKyc ? 'not_started' : 'approved',
                    'country' => 'Côte d\'Ivoire',
                ])
            );

            $bankAdmin = User::firstOrCreate(
                ['email' => 'admin@' . strtolower($b['code']) . '.bank'],
                [
                    'first_name' => 'Admin',
                    'last_name' => $b['short_name'],
                    'name' => 'Admin ' . $b['short_name'],
                    'job_title' => 'Directeur Affacturage',
                    'phone' => '+225 07 11 11 11 11',
                    'password' => Hash::make('password'),
                    'account_type' => User::ACCOUNT_BANK,
                    'organization_id' => $bank->id,
                    'status' => User::STATUS_ACTIVE,
                    'email_verified_at' => now(),
                    'is_primary_contact' => true,
                    'must_complete_kyc' => $needsKyc,
                ]
            );
            $bankAdmin->syncRoles(['bank_admin']);

            $banks[$b['code']] = $bank;
        }

        $debtorNames = [
            ['code' => 'CIE-ETAT', 'legal_name' => 'État de Côte d\'Ivoire - Trésor Public', 'quota' => 5_000_000_000],
            ['code' => 'CIE', 'legal_name' => 'Compagnie Ivoirienne d\'Électricité', 'quota' => 2_000_000_000],
            ['code' => 'SODECI', 'legal_name' => 'Société de Distribution d\'Eau', 'quota' => 1_500_000_000],
            ['code' => 'ORANGE-CI', 'legal_name' => 'Orange Côte d\'Ivoire', 'quota' => 800_000_000],
            ['code' => 'MTN-CI', 'legal_name' => 'MTN Côte d\'Ivoire', 'quota' => 700_000_000],
        ];

        $debtors = [];
        foreach ($debtorNames as $d) {
            $debtor = DebtorCompany::firstOrCreate(
                ['code' => $d['code']],
                [
                    'legal_name' => $d['legal_name'],
                    'fiscal_id' => 'CI-' . strtoupper(substr(md5($d['code']), 0, 8)),
                    'country' => 'Côte d\'Ivoire',
                    'city' => 'Abidjan',
                    'address' => 'Plateau, Abidjan',
                    'phone' => '+225 27 20 00 00 00',
                    'email' => 'finance@' . strtolower($d['code']) . '.test',
                    'global_quota' => $d['quota'],
                    'used_quota' => 0,
                    'quota_currency' => 'XOF',
                    'status' => 'active',
                    'kyc_status' => 'approved',
                ]
            );

            $debtor->banks()->syncWithoutDetaching(collect($banks)->pluck('id')->toArray());

            $debtorAdmin = User::firstOrCreate(
                ['email' => 'admin@' . strtolower($d['code']) . '.test'],
                [
                    'first_name' => 'Validateur',
                    'last_name' => $d['code'],
                    'name' => 'Validateur ' . $d['code'],
                    'job_title' => 'Responsable Validation',
                    'phone' => '+225 07 22 22 22 22',
                    'password' => Hash::make('password'),
                    'account_type' => User::ACCOUNT_DEBTOR,
                    'organization_id' => $debtor->id,
                    'status' => User::STATUS_ACTIVE,
                    'email_verified_at' => now(),
                    'is_primary_contact' => true,
                ]
            );
            $debtorAdmin->syncRoles(['debtor_admin']);

            $debtors[$d['code']] = $debtor;
        }

        $clientsData = [
            ['code' => 'CLI-DEMO', 'legal_name' => 'Demo PME SARL', 'type' => 'PME', 'bank' => 'SGB', 'kyc' => true],
            ['code' => 'BTP-IVOIRE', 'legal_name' => 'BTP Ivoire SA', 'type' => 'ETI', 'bank' => 'BICICI', 'kyc' => false],
            ['code' => 'TECH-AFRICA', 'legal_name' => 'Tech Africa SARL', 'type' => 'PME', 'bank' => 'NSIA', 'kyc' => false],
        ];

        foreach ($clientsData as $c) {
            $client = ClientCompany::firstOrCreate(
                ['code' => $c['code']],
                [
                    'legal_name' => $c['legal_name'],
                    'fiscal_id' => 'CI-' . strtoupper(substr(md5($c['code']), 0, 8)),
                    'rib' => 'CI93 CI42 ' . random_int(1000, 9999) . ' ' . random_int(1000, 9999) . ' ' . random_int(1000, 9999) . ' ' . random_int(100, 999),
                    'company_type' => $c['type'],
                    'country' => 'Côte d\'Ivoire',
                    'city' => 'Abidjan',
                    'address' => 'Cocody, Abidjan',
                    'phone' => '+225 07 33 33 33 33',
                    'email' => 'contact@' . strtolower(str_replace('-', '', $c['code'])) . '.test',
                    'bank_id' => $banks[$c['bank']]->id,
                    'status' => 'active',
                    'kyc_status' => $c['kyc'] ? 'not_started' : 'approved',
                    'validated_at' => now(),
                    'validated_by' => $admin->id,
                ]
            );

            $clientAdmin = User::firstOrCreate(
                ['email' => 'admin@' . strtolower(str_replace('-', '', $c['code'])) . '.test'],
                [
                    'first_name' => 'Comptable',
                    'last_name' => $c['code'],
                    'name' => 'Comptable ' . $c['code'],
                    'job_title' => 'Directeur Financier',
                    'phone' => '+225 07 44 44 44 44',
                    'password' => Hash::make('password'),
                    'account_type' => User::ACCOUNT_CLIENT,
                    'organization_id' => $client->id,
                    'status' => User::STATUS_ACTIVE,
                    'email_verified_at' => now(),
                    'is_primary_contact' => true,
                    'must_complete_kyc' => $c['kyc'],
                ]
            );
            $clientAdmin->syncRoles(['client_admin']);
        }
    }
}
