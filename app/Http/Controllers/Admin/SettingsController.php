<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlatformSetting;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    protected array $groups = [
        'general' => [
            'platform_name' => ['label' => 'Nom de la plateforme', 'type' => 'string', 'default' => 'Affacturage'],
            'platform_tagline' => ['label' => 'Slogan', 'type' => 'string', 'default' => 'Plateforme de financement de factures'],
            'support_email' => ['label' => 'Email de support', 'type' => 'email', 'default' => 'support@affacturage.app'],
            'support_phone' => ['label' => 'Téléphone de support', 'type' => 'string', 'default' => '+225 27 20 00 00 00'],
        ],
        'finance' => [
            'default_currency' => ['label' => 'Devise par défaut', 'type' => 'select', 'options' => ['XOF', 'EUR', 'USD', 'CFA'], 'default' => 'XOF'],
            'min_invoice_amount' => ['label' => 'Montant minimum facture', 'type' => 'number', 'default' => '10000'],
            'max_invoice_amount' => ['label' => 'Montant maximum facture', 'type' => 'number', 'default' => '10000000000'],
            'default_payment_method' => ['label' => 'Mode de paiement par défaut', 'type' => 'select', 'options' => ['transfer', 'check', 'mobile_money'], 'default' => 'transfer'],
        ],
        'security' => [
            'session_timeout' => ['label' => 'Durée de session (minutes)', 'type' => 'number', 'default' => '120'],
            'password_min_length' => ['label' => 'Longueur min. mot de passe', 'type' => 'number', 'default' => '8'],
            'force_2fa_admin' => ['label' => 'Forcer 2FA pour admins', 'type' => 'boolean', 'default' => '0'],
            'max_login_attempts' => ['label' => 'Tentatives de login max', 'type' => 'number', 'default' => '5'],
        ],
        'kyc' => [
            'kyc_required_client' => ['label' => 'KYC obligatoire client', 'type' => 'boolean', 'default' => '1'],
            'kyc_required_bank' => ['label' => 'KYC obligatoire banque', 'type' => 'boolean', 'default' => '1'],
            'kyc_required_debtor' => ['label' => 'KYC obligatoire débiteur', 'type' => 'boolean', 'default' => '0'],
            'kyc_auto_remind_days' => ['label' => 'Rappel KYC auto (jours)', 'type' => 'number', 'default' => '7'],
        ],
        'notifications' => [
            'notif_send_email' => ['label' => 'Envoyer notifications par email', 'type' => 'boolean', 'default' => '1'],
            'notif_daily_digest' => ['label' => 'Digest quotidien', 'type' => 'boolean', 'default' => '0'],
        ],
    ];

    public function index()
    {
        $settings = PlatformSetting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', [
            'groups' => $this->groups,
            'settings' => $settings,
        ]);
    }

    public function update(Request $request, AuditLogger $audit)
    {
        $payload = $request->all();
        $saved = [];

        foreach ($this->groups as $group => $fields) {
            foreach ($fields as $key => $meta) {
                if (!array_key_exists($key, $payload)) {
                    if ($meta['type'] === 'boolean') {
                        PlatformSetting::put($key, '0', $group, $meta['type']);
                        $saved[$key] = '0';
                    }
                    continue;
                }
                $value = $payload[$key];
                if ($meta['type'] === 'boolean') {
                    $value = $request->boolean($key) ? '1' : '0';
                }
                PlatformSetting::put($key, (string) $value, $group, $meta['type']);
                $saved[$key] = $value;
            }
        }

        cache()->forget('platform_settings');
        $audit->log('settings.updated', null, ['context' => ['keys' => array_keys($saved)]]);

        return back()->with('success', 'Paramètres enregistrés.');
    }
}
