@php
    $user = auth()->user();
    $type = $user->account_type;
    $org = $user->organization();
    $orgName = $org->legal_name ?? $org->name ?? 'Affacturage';

    $can = fn($perm) => $user->can($perm);
    $isEntityAdmin = $user->hasAnyRole(['super_admin', 'admin_metier', 'bank_admin', 'debtor_admin', 'client_admin']);

    $menus = [
        'admin' => array_filter([
            ['label' => __('Tableau de bord'), 'route' => 'admin.dashboard', 'icon' => 'home', 'show' => true],
            ['label' => __('Clients'), 'route' => 'admin.clients.index', 'icon' => 'building-office', 'show' => $can('clients.view')],
            ['label' => __('Banques'), 'route' => 'admin.banks.index', 'icon' => 'building-library', 'show' => $can('banks.view')],
            ['label' => __('Sociétés débitrices'), 'route' => 'admin.debtors.index', 'icon' => 'briefcase', 'show' => $can('debtors.view')],
            ['label' => __('Factures'), 'route' => 'admin.invoices.index', 'icon' => 'document-text', 'show' => $can('invoices.view')],
            ['label' => 'KYC & Conformité', 'route' => 'admin.kyc.index', 'icon' => 'shield-check', 'show' => $can('kyc.view')],
            ['label' => 'Demandes de quota', 'route' => 'admin.quotaRequests.index', 'icon' => 'arrow-up', 'show' => $can('quotas.approve_request')],
            ['label' => 'Vue d\'ensemble commissions', 'route' => 'admin.commissions.overview', 'icon' => 'chart-pie', 'show' => $can('commissions.view')],
            ['label' => 'Grille de commissions', 'route' => 'admin.commissions.index', 'icon' => 'calculator', 'show' => $can('commissions.view')],
            ['label' => __('Audit'), 'route' => 'admin.audit.index', 'icon' => 'eye', 'show' => $can('audit.view')],
            ['label' => __('Administrateurs'), 'route' => 'admin.users.index', 'icon' => 'users', 'show' => $isEntityAdmin],
            ['label' => __('Paramètres'), 'route' => 'admin.settings.index', 'icon' => 'cog', 'show' => $can('settings.view')],
        ], fn($i) => $i['show']),
        'bank' => array_filter([
            ['label' => 'Tableau de bord', 'route' => 'bank.dashboard', 'icon' => 'home', 'show' => true],
            ['label' => 'Factures à analyser', 'route' => 'bank.invoices.index', 'icon' => 'inbox', 'query' => ['status' => 'submitted'], 'show' => $can('invoices.view')],
            ['label' => 'Toutes les factures', 'route' => 'bank.invoices.index', 'icon' => 'document-text', 'show' => $can('invoices.view')],
            ['label' => 'Débiteurs liés', 'route' => 'bank.debtors.index', 'icon' => 'briefcase', 'show' => $can('debtors.view')],
            ['label' => 'Paiements', 'route' => 'bank.payments.index', 'icon' => 'banknotes', 'show' => $can('payments.view')],
            ['label' => 'Reporting', 'route' => 'bank.reporting.index', 'icon' => 'chart-bar', 'show' => $can('reports.view')],
            ['label' => 'Utilisateurs', 'route' => 'bank.users.index', 'icon' => 'users', 'show' => $isEntityAdmin],
        ], fn($i) => $i['show']),
        'debtor' => array_filter([
            ['label' => 'Tableau de bord', 'route' => 'debtor.dashboard', 'icon' => 'home', 'show' => true],
            ['label' => 'Factures à valider', 'route' => 'debtor.invoices.index', 'icon' => 'document-magnifying-glass', 'query' => ['status' => 'sent_to_debtor'], 'show' => $can('invoices.view')],
            ['label' => 'Toutes les factures', 'route' => 'debtor.invoices.index', 'icon' => 'document-text', 'show' => $can('invoices.view')],
            ['label' => 'Quota', 'route' => 'debtor.quota.index', 'icon' => 'chart-bar', 'show' => $can('quotas.view')],
            ['label' => 'Utilisateurs', 'route' => 'debtor.users.index', 'icon' => 'users', 'show' => $isEntityAdmin],
        ], fn($i) => $i['show']),
        'client' => array_filter([
            ['label' => 'Tableau de bord', 'route' => 'client.dashboard', 'icon' => 'home', 'show' => true],
            ['label' => 'Mes factures', 'route' => 'client.invoices.index', 'icon' => 'document-text', 'show' => $can('invoices.view')],
            ['label' => 'Nouvelle facture', 'route' => 'client.invoices.create', 'icon' => 'plus-circle', 'show' => $can('invoices.create')],
            ['label' => 'Simulation financière', 'route' => 'client.simulation.index', 'icon' => 'calculator', 'show' => true],
            ['label' => 'Paiements reçus', 'route' => 'client.payments.index', 'icon' => 'banknotes', 'show' => $can('payments.view')],
            ['label' => 'Mon équipe', 'route' => 'client.users.index', 'icon' => 'users', 'show' => $isEntityAdmin],
        ], fn($i) => $i['show']),
    ];

    $common = array_filter([
        ['label' => 'Messagerie', 'route' => 'messages.index', 'icon' => 'chat-bubble-left-right', 'show' => $can('messages.view')],
        ['label' => 'Notifications', 'route' => 'notifications.index', 'icon' => 'bell', 'show' => true],
    ], fn($i) => $i['show']);

    $items = $menus[$type] ?? [];

    $icon = function ($name) {
        return match ($name) {
            'home' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l9-9 9 9M5 10v10h4v-6h6v6h4V10"/>',
            'building-office' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 20h16M6 20V8a2 2 0 012-2h8a2 2 0 012 2v12M10 12h.01M14 12h.01M10 16h.01M14 16h.01"/>',
            'building-library' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 21h18M3 10h18M5 6l7-3 7 3M5 10v11M19 10v11M9 14v3M12 14v3M15 14v3"/>',
            'briefcase' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 8V6a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m-2 0h12a2 2 0 012 2v8a2 2 0 01-2 2H6a2 2 0 01-2-2v-8a2 2 0 012-2z"/>',
            'document-text' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6M7 21h10a2 2 0 002-2V8l-5-5H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>',
            'document-magnifying-glass' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m-7 9H7a2 2 0 01-2-2V5a2 2 0 012-2h7l5 5v3"/><circle cx="15" cy="15" r="3" stroke-width="1.5"/><path d="M19 19l-1.5-1.5" stroke-width="1.5"/>',
            'calculator' => '<rect x="5" y="3" width="14" height="18" rx="2" stroke-width="1.5"/><path stroke-width="1.5" d="M9 7h6M9 11h2M13 11h2M9 15h2M13 15h2M9 19h2M13 19h2"/>',
            'inbox' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 13l3-7a2 2 0 012-1h8a2 2 0 012 1l3 7M3 13v5a2 2 0 002 2h14a2 2 0 002-2v-5M3 13h5l1 3h6l1-3h5"/>',
            'plus-circle' => '<circle cx="12" cy="12" r="9" stroke-width="1.5"/><path stroke-linecap="round" stroke-width="1.5" d="M12 8v8M8 12h8"/>',
            'chart-bar' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 19V5m4 14V11m4 8V7m4 12V13m4 6V9"/>',
            'chart-pie' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 3.055A9 9 0 1020.945 13H11V3.055z M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>',
            'chat-bubble-left-right' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M9 19l-4 3v-5H4a2 2 0 01-2-2V6a2 2 0 012-2h12a2 2 0 012 2v2"/><path stroke-width="1.5" d="M14 10h6a2 2 0 012 2v7l-3-2h-5a2 2 0 01-2-2v-3a2 2 0 012-2z"/>',
            'bell' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0a3 3 0 11-6 0"/>',
            'users' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-5a4 4 0 11-8 0 4 4 0 018 0zm6 0a4 4 0 11-8 0 4 4 0 018 0z"/>',
            'eye' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>',
            'cog' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
            'banknotes' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m3 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H10a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>',
            'shield-check' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2c0 5.523-4.477 10-10 10S2 17.523 2 12 6.477 2 12 2s10 4.477 10 10z"/>',
            'arrow-up' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 17l6-6 4 4 8-8m0 0v6m0-6h-6"/>',
            default => '<circle cx="12" cy="12" r="3" stroke-width="1.5"/>',
        };
    };

    $unread = $user->unreadAppNotifications()->count();
@endphp

<aside class="md:fixed md:inset-y-0 md:left-0 md:z-30 md:w-72">
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" x-transition.opacity class="md:hidden fixed inset-0 bg-slate-900/70 z-40 backdrop-blur-sm"></div>

    <div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
         class="fixed md:static inset-y-0 left-0 z-50 w-72 transition-transform duration-300 transform bg-slate-900 text-slate-200 flex flex-col h-screen shadow-2xl">

        <div class="px-6 py-5 border-b border-slate-800 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl gradient-brand flex items-center justify-center shadow-soft">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l4-8 4 14 4-6 6 0"/>
                    </svg>
                </span>
                <div>
                    <p class="text-white font-bold text-lg tracking-tight">Affacturage</p>
                    <p class="text-[10px] text-slate-400 uppercase tracking-wider">Financement de factures</p>
                </div>
            </a>
            <button @click="sidebarOpen = false" class="md:hidden p-2 -mr-2 rounded-lg hover:bg-slate-800">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="px-4 py-4 border-b border-slate-800 bg-slate-950/40">
            <p class="text-[10px] uppercase tracking-widest text-slate-500 font-semibold">Espace</p>
            <p class="mt-1 text-sm text-white font-medium truncate">{{ $orgName }}</p>
            <div class="flex items-center gap-2 mt-1">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                <p class="text-xs text-slate-400 capitalize">{{ ['admin'=>'Administration','bank'=>'Banque affiliée','debtor'=>'Société débitrice','client'=>'Entreprise cliente'][$type] ?? $type }}</p>
            </div>
        </div>

        <nav class="flex-1 px-3 py-4 overflow-y-auto scroll-thin space-y-1">
            <p class="px-3 text-[10px] uppercase tracking-widest text-slate-500 font-semibold mb-2">{{ __('Navigation') }}</p>
            @foreach($items as $item)
                @php
                    $url = isset($item['query']) ? route($item['route'], $item['query']) : route($item['route']);
                    $active = request()->routeIs(str_replace('.index','.*',$item['route'])) || request()->routeIs($item['route']);
                @endphp
                <a href="{{ $url }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition group {{ $active ? 'bg-gradient-to-r from-brand-600/30 to-brand-500/10 text-white ring-1 ring-brand-500/20' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ $active ? 'text-brand-300' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $icon($item['icon']) !!}</svg>
                    <span class="flex-1">{{ $item['label'] }}</span>
                    @if($active)<span class="w-1 h-1 rounded-full bg-brand-300"></span>@endif
                </a>
            @endforeach

            @if(count($common) > 0)
                <p class="px-3 text-[10px] uppercase tracking-widest text-slate-500 font-semibold mt-6 mb-2">{{ __('Communication') }}</p>
                @foreach($common as $item)
                    @php $active = request()->routeIs(str_replace('.index','.*',$item['route'])); @endphp
                    <a href="{{ route($item['route']) }}" @click="sidebarOpen = false" class="flex items-center justify-between gap-3 px-3 py-2 rounded-lg text-sm transition {{ $active ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $icon($item['icon']) !!}</svg>
                            <span>{{ $item['label'] }}</span>
                        </span>
                        @if($item['route'] === 'notifications.index' && $unread > 0)
                            <span class="text-[10px] font-bold text-white bg-rose-500 px-1.5 py-0.5 rounded-full animate-pulse">{{ $unread }}</span>
                        @endif
                    </a>
                @endforeach
            @endif
        </nav>

        <a href="{{ route('profile.show') }}" class="px-4 py-4 border-t border-slate-800 hover:bg-slate-800/50 transition">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-brand-400 to-brand-700 flex items-center justify-center text-white font-semibold text-sm shadow-soft ring-2 ring-slate-700">
                    {{ $user->initials }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm text-white font-medium truncate">{{ $user->full_name }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ $user->roles->first()?->name ?? $user->email }}</p>
                </div>
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>
    </div>
</aside>
