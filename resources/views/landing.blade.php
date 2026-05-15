@extends('layouts.app')
@section('content')
<div class="min-h-screen bg-white">
    <header class="absolute inset-x-0 top-0 z-30" x-data="{ mobileNav: false }">
        <nav class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8 py-4 md:py-5 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2 md:gap-3">
                <span class="w-9 h-9 md:w-10 md:h-10 rounded-xl gradient-brand flex items-center justify-center shadow-soft">
                    <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l4-8 4 14 4-6 6 0"/>
                    </svg>
                </span>
                <span class="text-lg md:text-xl font-bold text-slate-900 tracking-tight">Affacturage</span>
            </a>
            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-700">
                <a href="#fonctionnalites" class="hover:text-brand-600 transition">Fonctionnalités</a>
                <a href="#processus" class="hover:text-brand-600 transition">Processus</a>
                <a href="#acteurs" class="hover:text-brand-600 transition">Rôles</a>
            </div>
            <div class="hidden md:flex items-center gap-3">
                <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-brand-600 transition">Connexion</a>
                <a href="{{ route('register') }}" class="text-sm font-semibold text-white bg-brand-600 hover:bg-brand-700 px-4 py-2 rounded-lg shadow-soft transition">Démarrer</a>
            </div>

            <button @click="mobileNav = !mobileNav" class="md:hidden p-2 rounded-lg hover:bg-slate-100">
                <svg x-show="!mobileNav" class="w-6 h-6 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="mobileNav" x-cloak class="w-6 h-6 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </nav>

        <div x-show="mobileNav" x-cloak x-transition class="md:hidden absolute inset-x-0 top-full bg-white border-b border-slate-200 shadow-soft px-4 py-4 space-y-2">
            <a href="#fonctionnalites" @click="mobileNav = false" class="block py-2 text-sm font-medium text-slate-700">Fonctionnalités</a>
            <a href="#processus" @click="mobileNav = false" class="block py-2 text-sm font-medium text-slate-700">Processus</a>
            <a href="#acteurs" @click="mobileNav = false" class="block py-2 text-sm font-medium text-slate-700">Rôles</a>
            <div class="pt-3 border-t border-slate-200 flex flex-col gap-2">
                <a href="{{ route('login') }}" class="text-center py-2 text-sm font-semibold text-slate-700 border border-slate-200 rounded-lg">Connexion</a>
                <a href="{{ route('register') }}" class="text-center py-2 text-sm font-semibold text-white bg-brand-600 rounded-lg shadow-soft">Démarrer</a>
            </div>
        </div>
    </header>

    <section class="relative pt-32 pb-24 overflow-hidden">
        <div class="absolute inset-0 -z-10">
            <div class="absolute -top-32 -right-32 w-[700px] h-[700px] rounded-full bg-brand-100 blur-3xl opacity-60"></div>
            <div class="absolute top-1/2 -left-32 w-[500px] h-[500px] rounded-full bg-emerald-100 blur-3xl opacity-50"></div>
        </div>
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-brand-50 border border-brand-100 text-brand-700 text-xs font-semibold mb-6">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Solution complète de financement de factures
                    </div>
                    <h1 class="text-4xl md:text-6xl font-extrabold text-slate-900 tracking-tight leading-[1.05] text-balance">
                        Transformez vos factures en <span class="bg-gradient-to-r from-brand-600 to-brand-400 bg-clip-text text-transparent">trésorerie immédiate</span>
                    </h1>
                    <p class="mt-6 text-lg text-slate-600 leading-relaxed max-w-xl">
                        Affacturage met en relation entreprises, banques et sociétés débitrices pour accélérer le financement de vos créances commerciales en toute sécurité et transparence.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm shadow-soft transition">
                            Créer mon compte gratuitement
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white text-slate-900 font-semibold text-sm shadow-soft border border-slate-200 hover:border-slate-300 transition">
                            J'ai déjà un compte
                        </a>
                    </div>

                    <div class="mt-10 grid grid-cols-3 gap-6 max-w-md">
                        <div>
                            <p class="text-3xl font-extrabold text-slate-900">4</p>
                            <p class="text-xs text-slate-500 mt-1">Acteurs intégrés</p>
                        </div>
                        <div>
                            <p class="text-3xl font-extrabold text-slate-900">8</p>
                            <p class="text-xs text-slate-500 mt-1">Statuts traçables</p>
                        </div>
                        <div>
                            <p class="text-3xl font-extrabold text-slate-900">100%</p>
                            <p class="text-xs text-slate-500 mt-1">Multi-organisation</p>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="relative rounded-3xl bg-gradient-to-br from-slate-900 to-brand-950 p-8 shadow-2xl overflow-hidden">
                        <div class="absolute -top-20 -right-20 w-60 h-60 rounded-full bg-brand-500/30 blur-3xl"></div>
                        <div class="relative">
                            <div class="flex items-center justify-between text-white">
                                <div>
                                    <p class="text-xs text-brand-200 font-medium">Facture en cours</p>
                                    <p class="text-2xl font-bold mt-1">AFF-20260511-XK4M9P</p>
                                </div>
                                <span class="px-3 py-1.5 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-semibold ring-1 ring-emerald-400/30">VALIDÉE</span>
                            </div>
                            <div class="mt-8 grid grid-cols-2 gap-4">
                                <div class="rounded-xl bg-white/5 backdrop-blur p-4 ring-1 ring-white/10">
                                    <p class="text-xs text-brand-200">Montant facture</p>
                                    <p class="text-xl font-bold text-white mt-1">15 000 000 XOF</p>
                                </div>
                                <div class="rounded-xl bg-white/5 backdrop-blur p-4 ring-1 ring-white/10">
                                    <p class="text-xs text-brand-200">Net à recevoir</p>
                                    <p class="text-xl font-bold text-emerald-300 mt-1">14 580 000 XOF</p>
                                </div>
                                <div class="rounded-xl bg-white/5 backdrop-blur p-4 ring-1 ring-white/10">
                                    <p class="text-xs text-brand-200">Commission</p>
                                    <p class="text-lg font-semibold text-white mt-1">2,8%</p>
                                </div>
                                <div class="rounded-xl bg-white/5 backdrop-blur p-4 ring-1 ring-white/10">
                                    <p class="text-xs text-brand-200">Délai</p>
                                    <p class="text-lg font-semibold text-white mt-1">56 jours</p>
                                </div>
                            </div>

                            <div class="mt-6 space-y-2.5">
                                @foreach([
                                    ['Brouillon', true, 'Il y a 4 jours'],
                                    ['Déposée', true, 'Il y a 3 jours'],
                                    ['Acquise par la banque', true, 'Il y a 2 jours'],
                                    ['Envoyée au débiteur', true, 'Hier'],
                                    ['Validée par le débiteur', true, 'Aujourd\'hui'],
                                    ['Payée', false, 'En attente'],
                                ] as $step)
                                    <div class="flex items-center gap-3 text-sm">
                                        <div class="w-5 h-5 rounded-full {{ $step[1] ? 'bg-emerald-500' : 'bg-white/10' }} flex items-center justify-center flex-shrink-0">
                                            @if($step[1])
                                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                            @else
                                                <span class="w-1.5 h-1.5 rounded-full bg-white/40"></span>
                                            @endif
                                        </div>
                                        <span class="flex-1 {{ $step[1] ? 'text-white' : 'text-white/40' }}">{{ $step[0] }}</span>
                                        <span class="text-xs text-white/40">{{ $step[2] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="acteurs" class="py-16 md:py-20 bg-gradient-to-b from-slate-50 to-white">
        <div class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-10 md:mb-14">
                <p class="text-sm font-semibold text-brand-600 uppercase tracking-wider">Quel est votre rôle ?</p>
                <h2 class="mt-3 text-3xl md:text-5xl font-extrabold text-slate-900 tracking-tight text-balance">Découvrez vos modules dédiés</h2>
                <p class="mt-4 text-base md:text-lg text-slate-600">Chaque acteur dispose d'un espace adapté avec des rôles, permissions et workflows spécifiques.</p>
            </div>

            <x-roles-overview default="admin" />
        </div>
    </section>

    <section id="fonctionnalites" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto">
                <p class="text-sm font-semibold text-brand-600 uppercase tracking-wider">Fonctionnalités</p>
                <h2 class="mt-3 text-4xl font-extrabold text-slate-900 tracking-tight">Tout ce qu'il faut pour piloter le cycle complet</h2>
            </div>

            <div class="mt-12 grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @php
                    $features = [
                        ['Workflow de factures', 'Du brouillon au paiement avec 8 statuts traçables et historisés.', 'document-text'],
                        ['Calcul des commissions', 'Taux automatiques selon la durée, répartis entre banque, assurance, admin et taxes.', 'calculator'],
                        ['Gestion des quotas', 'Pilotage en temps réel par société débitrice avec demande d\'augmentation.', 'chart-bar'],
                        ['KYC complet', 'Collecte structurée et revue des documents pour chaque acteur de la plateforme.', 'shield-check'],
                        ['Rôles & permissions', 'Gestion fine multi-organisation, séparation stricte des données par périmètre.', 'key'],
                        ['Notifications temps réel', 'Email et tableau de bord à chaque étape clé du processus métier.', 'bell'],
                        ['Messagerie interne', 'Échanges contextualisés rattachés aux dossiers, ouverts uniquement sur relation active.', 'chat-bubble'],
                        ['Audit & traçabilité', 'Journalisation complète pour répondre aux exigences de gouvernance et conformité.', 'eye'],
                        ['Multilingue', 'Interface, statuts, emails et notifications disponibles en plusieurs langues.', 'globe'],
                    ];
                @endphp
                @foreach($features as $f)
                    <div class="rounded-2xl border border-slate-200 p-6 hover:border-brand-300 hover:shadow-soft transition">
                        <div class="w-10 h-10 rounded-lg bg-brand-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <h3 class="mt-4 font-bold text-slate-900">{{ $f[0] }}</h3>
                        <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">{{ $f[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="processus" class="py-20 bg-gradient-to-b from-white to-slate-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto">
                <p class="text-sm font-semibold text-brand-600 uppercase tracking-wider">Processus</p>
                <h2 class="mt-3 text-4xl font-extrabold text-slate-900 tracking-tight">De la facture au paiement, en toute fluidité</h2>
            </div>

            <div class="mt-12 grid lg:grid-cols-6 gap-4">
                @foreach([
                    ['1', 'Dépôt', 'Le client dépose la facture'],
                    ['2', 'Analyse', 'La banque examine'],
                    ['3', 'Acquisition', 'La banque accepte'],
                    ['4', 'Validation', 'Le débiteur confirme'],
                    ['5', 'Quota', 'Consommation maîtrisée'],
                    ['6', 'Paiement', 'Le client est financé'],
                ] as $step)
                    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-card">
                        <div class="w-9 h-9 rounded-lg gradient-brand text-white font-bold flex items-center justify-center text-sm">{{ $step[0] }}</div>
                        <h4 class="mt-3 font-bold text-slate-900 text-sm">{{ $step[1] }}</h4>
                        <p class="mt-1 text-xs text-slate-500 leading-relaxed">{{ $step[2] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-20 bg-slate-900">
        <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center">
            <h2 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight text-balance">Prêt à accélérer votre trésorerie ?</h2>
            <p class="mt-4 text-lg text-slate-300">Rejoignez Affacturage et transformez vos créances en cash sous quelques jours.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ route('register') }}" class="px-8 py-3 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-semibold text-sm shadow-soft transition">Créer mon compte</a>
                <a href="{{ route('login') }}" class="px-8 py-3 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur text-white font-semibold text-sm transition border border-white/20">Se connecter</a>
            </div>
        </div>
    </section>

    <footer class="bg-slate-950 text-slate-400 py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-lg gradient-brand flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l4-8 4 14 4-6 6 0"/></svg>
                </span>
                <span class="text-white font-bold">Affacturage</span>
            </div>
            <p class="text-xs">&copy; {{ date('Y') }} Affacturage. Plateforme de financement de factures conçue pour PME, TPE et institutions.</p>
        </div>
    </footer>
</div>
@endsection
