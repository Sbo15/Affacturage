@props(['default' => 'admin'])

@php
    $roles = [
        'admin' => [
            'label' => 'Administrateur',
            'icon' => '🛡️',
            'color' => 'purple',
            'description' => 'Vue globale sur l\'ensemble de la plateforme. Gouvernance, paramétrage et supervision de toutes les opérations.',
            'badge' => '9 modules · Super Administrateur / Admin Métier / Admin KYC / Admin Financier',
            'modules' => [
                ['icon' => '📊', 'title' => 'Dashboard global', 'items' => [
                    'KPIs en temps réel : factures, volumes, commissions',
                    'Graphiques d\'activité mensuelle',
                    'Alertes : comptes en attente, quotas critiques, KYC',
                    'Répartition des factures par statut',
                ]],
                ['icon' => '🏛️', 'title' => 'Gestion des acteurs', 'items' => [
                    'Inscrire, valider ou rejeter banques et débiteurs',
                    'Bloquer / débloquer un acteur',
                    'Consulter le profil complet de chaque structure',
                    'Historique des actions par acteur',
                ]],
                ['icon' => '👥', 'title' => 'Gestion des utilisateurs', 'items' => [
                    'Créer, modifier, bloquer des utilisateurs',
                    'Attribuer des rôles et permissions (Spatie)',
                    'Réinitialiser les mots de passe',
                    'Approuver les inscriptions en attente',
                ]],
                ['icon' => '📋', 'title' => 'KYC & Conformité', 'items' => [
                    'Examiner les dossiers KYC soumis',
                    'Approuver, rejeter ou demander des compléments',
                    'Consulter les pièces justificatives',
                    'Suivre l\'état KYC par acteur',
                ]],
                ['icon' => '📄', 'title' => 'Supervision des factures', 'items' => [
                    'Vue globale : toutes les factures de toutes les banques',
                    'Filtrer par statut, banque, client, débiteur',
                    'Consulter le détail financier de chaque facture',
                    'Voir la répartition nette par partie',
                ]],
                ['icon' => '💰', 'title' => 'Commissions & frais', 'items' => [
                    'Définir les taux : banque, assurance, admin, taxes',
                    'Simuler l\'impact sur n\'importe quel montant',
                    'Historique des modifications de taux',
                    'Règles par tranche de délai',
                ]],
                ['icon' => '📐', 'title' => 'Quotas débiteurs', 'items' => [
                    'Fixer et modifier les quotas par débiteur',
                    'Approuver ou refuser les demandes d\'augmentation',
                    'Consulter l\'exposition en temps réel',
                    'Historique des mouvements de quota',
                ]],
                ['icon' => '📈', 'title' => 'Reporting & audit', 'items' => [
                    'Rapports financiers globaux (commissions, nets)',
                    'Export PDF et Excel',
                    'Journal d\'audit complet (qui, quand, quoi)',
                    'Logs de connexion et d\'actions sensibles',
                ]],
                ['icon' => '⚙️', 'title' => 'Paramètres système', 'items' => [
                    'Gestion des langues (multilingue centralisé)',
                    'Templates d\'emails et notifications',
                    'Configuration des statuts et workflows',
                    'Paramètres généraux de la plateforme',
                ]],
            ],
        ],
        'bank' => [
            'label' => 'Banque',
            'icon' => '🏦',
            'color' => 'blue',
            'description' => 'Analyse les factures soumises par ses clients, décide de leur prise en charge, les transmet au débiteur et procède au paiement.',
            'badge' => '8 modules · Admin banque / Analyste / Opérations / Comptable / Lecteur',
            'modules' => [
                ['icon' => '📊', 'title' => 'Dashboard banque', 'items' => [
                    'Factures en attente d\'analyse',
                    'Factures acquises, chez débiteur, validées, payées',
                    'Volume du portefeuille et commissions perçues',
                    'Délais moyens de traitement',
                ]],
                ['icon' => '🔍', 'title' => 'Analyse des factures', 'items' => [
                    'Examiner les factures soumises par les clients',
                    'Consulter le document justificatif joint',
                    'Vérifier la conformité (montant, débiteur, quota)',
                    'Acquérir ou rejeter avec commentaire',
                ]],
                ['icon' => '📤', 'title' => 'Envoi au débiteur', 'items' => [
                    'Transmettre les factures acquises au débiteur',
                    'Suivre l\'état de validation chez le débiteur',
                    'Relancer si nécessaire via messagerie',
                    'Historique des envois',
                ]],
                ['icon' => '💳', 'title' => 'Paiements', 'items' => [
                    'Confirmer le paiement sur factures validées',
                    'Joindre le justificatif de virement',
                    'Voir la répartition : net client + commissions',
                    'Historique complet des paiements effectués',
                ]],
                ['icon' => '🏢', 'title' => 'Débiteurs liés', 'items' => [
                    'Consulter les quotas disponibles par débiteur',
                    'Vérifier avant acquisition si quota suffisant',
                    'Voir l\'exposition globale sur chaque débiteur',
                    'Historique des validations par débiteur',
                ]],
                ['icon' => '👥', 'title' => 'Utilisateurs internes', 'items' => [
                    'Créer et gérer les agents de la banque',
                    'Rôles : analyste, comptable, opérations, lecteur',
                    'Contrôler les accès par périmètre',
                    'Désactiver un agent si nécessaire',
                ]],
                ['icon' => '💬', 'title' => 'Messagerie interne', 'items' => [
                    'Communiquer avec un client (si facture active)',
                    'Échanges contextualisés par dossier/facture',
                    'Demander des informations complémentaires',
                    'Historique des échanges par thread',
                ]],
                ['icon' => '📈', 'title' => 'Reporting banque', 'items' => [
                    'Total des commissions perçues sur la période',
                    'Performance du portefeuille par statut',
                    'Taux de rejet et délais moyens',
                    'Export des données (PDF / Excel)',
                ]],
            ],
        ],
        'client' => [
            'label' => 'Entreprise cliente',
            'icon' => '🏢',
            'color' => 'emerald',
            'description' => 'Dépose ses factures pour obtenir un financement rapide auprès de sa banque. Suit l\'évolution jusqu\'au paiement.',
            'badge' => '9 modules · Admin client / Déposant / Responsable financier / Lecteur',
            'modules' => [
                ['icon' => '📊', 'title' => 'Dashboard client', 'items' => [
                    'Nombre de factures par statut (brouillon→payée)',
                    'Volume total soumis et montant net cumulé',
                    'Factures en cours nécessitant attention',
                    'Historique récent des paiements reçus',
                ]],
                ['icon' => '📝', 'title' => 'Dépôt de factures', 'items' => [
                    'Créer un brouillon avec toutes les informations',
                    'Joindre la facture signée, bon de commande, contrat',
                    'Sélectionner la société débitrice (liée à sa banque)',
                    'Soumettre officiellement à la banque',
                ]],
                ['icon' => '💡', 'title' => 'Simulation financière', 'items' => [
                    'Voir les commissions estimées avant soumission',
                    'Calculer le net client en temps réel',
                    'Comprendre la répartition banque/assurance/admin',
                    'Simuler avec différents montants',
                ]],
                ['icon' => '🔄', 'title' => 'Suivi des factures', 'items' => [
                    'Pipeline complet : brouillon → payée',
                    'Statut en temps réel à chaque étape',
                    'Historique des changements d\'état',
                    'Consulter les commentaires de rejet',
                ]],
                ['icon' => '📁', 'title' => 'Documents', 'items' => [
                    'Joindre : facture, bon de commande, bon de livraison',
                    'Ajouter un contrat ou justificatif de prestation',
                    'Télécharger les documents à tout moment',
                    'Pièces complémentaires sur demande',
                ]],
                ['icon' => '🆔', 'title' => 'KYC (1ère connexion)', 'items' => [
                    'Formulaire obligatoire à la première connexion',
                    'Informations légales, RCCM, IFU, représentants',
                    'Upload des pièces d\'identification',
                    'Suivi du statut de validation du dossier',
                ]],
                ['icon' => '👥', 'title' => 'Utilisateurs internes', 'items' => [
                    'Créer : comptable, déposant, responsable financier',
                    'Gérer les accès au sein de l\'entreprise',
                    'Lecteur : consultation seule sans action',
                    'Traçabilité par utilisateur réel',
                ]],
                ['icon' => '💬', 'title' => 'Messagerie', 'items' => [
                    'Communiquer avec sa banque (si facture active)',
                    'Échanges liés à un dossier spécifique',
                    'Recevoir des demandes de compléments',
                    'Notifications à chaque message reçu',
                ]],
                ['icon' => '💰', 'title' => 'Paiements reçus', 'items' => [
                    'Historique des paiements facture par facture',
                    'Net reçu après toutes les retenues',
                    'Justificatif de paiement disponible',
                    'Total cumulé sur la période',
                ]],
            ],
        ],
        'debtor' => [
            'label' => 'Société débitrice',
            'icon' => '📋',
            'color' => 'amber',
            'description' => 'Examine les factures émises à son encontre, confirme ou rejette leur validité. Sa validation déclenche la consommation du quota.',
            'badge' => '7 modules · Admin débiteur / Validateur / Financier / Lecteur',
            'modules' => [
                ['icon' => '📊', 'title' => 'Dashboard débiteur', 'items' => [
                    'Factures en attente de validation',
                    'Quota total, utilisé, disponible (visuel)',
                    'Factures validées ce mois / historique',
                    'Alertes si quota critique (< 20%)',
                ]],
                ['icon' => '✅', 'title' => 'Validation des factures', 'items' => [
                    'Examiner chaque facture reçue en détail',
                    'Consulter les pièces justificatives jointes',
                    'Valider : consomme le quota, libère le paiement',
                    'Rejeter avec motif (quota restitué si déjà validé)',
                ]],
                ['icon' => '📐', 'title' => 'Gestion du quota', 'items' => [
                    'Voir quota total assigné par l\'administration',
                    'Suivi en temps réel du quota consommé/disponible',
                    'Demander une augmentation de quota',
                    'Historique des mouvements (consommations, restitutions)',
                ]],
                ['icon' => '📁', 'title' => 'Historique & traçabilité', 'items' => [
                    'Toutes les factures traitées (validées / rejetées)',
                    'Décisions avec dates et commentaires',
                    'Filtrer par client, banque, période',
                    'Export de l\'historique',
                ]],
                ['icon' => '🆔', 'title' => 'KYC conformité', 'items' => [
                    'Dossier de conformité de la société',
                    'Informations légales et représentants',
                    'Validation par l\'administration',
                    'Mise à jour des pièces si nécessaire',
                ]],
                ['icon' => '👥', 'title' => 'Utilisateurs internes', 'items' => [
                    'Créer des validateurs et financiers internes',
                    'Gérer les droits d\'accès par rôle',
                    'Lecteur : consultation sans action possible',
                    'Traçabilité complète par utilisateur',
                ]],
                ['icon' => '🔔', 'title' => 'Notifications', 'items' => [
                    'Alerte à chaque facture reçue à valider',
                    'Notification si quota insuffisant',
                    'Confirmation après chaque validation',
                    'Email + notification in-app configurable',
                ]],
            ],
        ],
    ];

    $colorClasses = [
        'purple' => 'from-purple-500 to-purple-700 text-purple-700 bg-purple-50 border-purple-200 ring-purple-300',
        'blue' => 'from-blue-500 to-blue-700 text-blue-700 bg-blue-50 border-blue-200 ring-blue-300',
        'emerald' => 'from-emerald-500 to-emerald-700 text-emerald-700 bg-emerald-50 border-emerald-200 ring-emerald-300',
        'amber' => 'from-amber-500 to-amber-700 text-amber-700 bg-amber-50 border-amber-200 ring-amber-300',
    ];
@endphp

<div x-data="{ active: '{{ $default }}' }" class="space-y-6">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-2 md:gap-3">
        @foreach($roles as $key => $role)
            @php $colors = $colorClasses[$role['color']]; @endphp
            <button @click="active = '{{ $key }}'"
                    :class="active === '{{ $key }}' ? 'border-{{ $role['color'] }}-500 bg-white ring-2 ring-{{ $role['color'] }}-100 shadow-soft' : 'border-slate-200 bg-white hover:border-slate-300'"
                    class="p-3 md:p-4 rounded-xl border-2 transition text-left flex items-center gap-2 md:gap-3">
                <span class="text-xl md:text-2xl">{{ $role['icon'] }}</span>
                <span :class="active === '{{ $key }}' ? 'text-{{ $role['color'] }}-700' : 'text-slate-700'" class="text-sm md:text-base font-semibold truncate">{{ $role['label'] }}</span>
            </button>
        @endforeach
    </div>

    @foreach($roles as $key => $role)
        @php $colors = $colorClasses[$role['color']]; @endphp
        <div x-show="active === '{{ $key }}'" x-cloak x-transition.opacity class="space-y-6">
            <div class="rounded-2xl bg-gradient-to-br from-slate-50 to-{{ $role['color'] }}-50 border-2 border-{{ $role['color'] }}-100 p-5 md:p-6 flex items-start gap-4 md:gap-5">
                <div class="w-14 h-14 md:w-16 md:h-16 rounded-2xl bg-white shadow-soft flex items-center justify-center text-3xl md:text-4xl flex-shrink-0">{{ $role['icon'] }}</div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-xl md:text-2xl font-extrabold text-slate-900 tracking-tight">{{ $role['label'] }}</h3>
                    <p class="mt-1 md:mt-2 text-sm md:text-base text-slate-600 leading-relaxed">{{ $role['description'] }}</p>
                    <span class="inline-block mt-3 px-3 py-1 rounded-full bg-{{ $role['color'] }}-100 text-{{ $role['color'] }}-700 text-xs font-semibold">{{ $role['badge'] }}</span>
                </div>
            </div>

            <div>
                <p class="text-xs uppercase tracking-widest text-slate-400 font-semibold mb-3">Modules et fonctionnalités</p>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($role['modules'] as $module)
                        <div class="rounded-2xl bg-white border border-slate-200 p-5 hover:shadow-soft hover:border-{{ $role['color'] }}-200 transition group">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 rounded-xl bg-{{ $role['color'] }}-50 flex items-center justify-center text-xl group-hover:scale-110 transition">{{ $module['icon'] }}</div>
                                <h4 class="font-bold text-slate-900">{{ $module['title'] }}</h4>
                            </div>
                            <ul class="space-y-2.5">
                                @foreach($module['items'] as $item)
                                    <li class="flex items-start gap-2 text-sm text-slate-600 leading-snug border-b border-slate-100 pb-2.5 last:border-0 last:pb-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-{{ $role['color'] }}-500 mt-1.5 flex-shrink-0"></span>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- Tailwind safelist for dynamic color classes --}}
<div class="hidden">
    <div class="border-purple-500 ring-purple-100 text-purple-700 bg-purple-50 from-purple-50 hover:border-purple-200"></div>
    <div class="border-blue-500 ring-blue-100 text-blue-700 bg-blue-50 from-blue-50 hover:border-blue-200"></div>
    <div class="border-emerald-500 ring-emerald-100 text-emerald-700 bg-emerald-50 from-emerald-50 hover:border-emerald-200"></div>
    <div class="border-amber-500 ring-amber-100 text-amber-700 bg-amber-50 from-amber-50 hover:border-amber-200"></div>
    <div class="bg-purple-100 bg-blue-100 bg-emerald-100 bg-amber-100"></div>
    <div class="border-purple-100 border-blue-100 border-emerald-100 border-amber-100"></div>
</div>
