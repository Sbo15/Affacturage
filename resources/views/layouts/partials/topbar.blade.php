@php
    $user = auth()->user();
    $unread = $user->unreadAppNotifications()->limit(6)->get();
    $unreadCount = $user->unreadAppNotifications()->count();
@endphp

<header class="sticky top-0 z-20 bg-white/80 backdrop-blur border-b border-slate-200">
    <div class="px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between gap-4">
        <button @click="sidebarOpen = true" class="md:hidden p-2 -ml-2 rounded-lg hover:bg-slate-100 transition" aria-label="Ouvrir le menu">
            <svg class="w-6 h-6 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <div class="flex-1 min-w-0">
            <h1 class="text-base md:text-xl font-bold text-slate-900 tracking-tight truncate">@yield('page_title', 'Tableau de bord')</h1>
            <p class="text-xs text-slate-500 hidden md:block truncate">@yield('page_subtitle', 'Bienvenue dans votre espace ' . config('app.name'))</p>
        </div>

        <div class="flex items-center gap-2">
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="relative p-2 rounded-lg hover:bg-slate-100 transition">
                    <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0a3 3 0 11-6 0"/></svg>
                    @if($unreadCount > 0)
                        <span class="absolute top-1 right-1 w-2 h-2 rounded-full bg-rose-500"></span>
                    @endif
                </button>
                <div x-show="open" @click.away="open = false" x-cloak x-transition class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-soft border border-slate-200 overflow-hidden">
                    <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                        <p class="text-sm font-semibold text-slate-900">Notifications</p>
                        @if($unreadCount > 0)
                            <form action="{{ route('notifications.readAll') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-xs text-brand-600 hover:underline">Tout marquer lu</button>
                            </form>
                        @endif
                    </div>
                    <div class="max-h-80 overflow-y-auto scroll-thin">
                        @forelse($unread as $n)
                            <a href="{{ route('notifications.read', $n) }}" class="block px-4 py-3 hover:bg-slate-50 border-b border-slate-100 last:border-0">
                                <p class="text-sm font-medium text-slate-900">{{ $n->title }}</p>
                                <p class="text-xs text-slate-500 mt-0.5 line-clamp-2">{{ $n->message }}</p>
                                <p class="text-[11px] text-slate-400 mt-1">{{ $n->created_at->diffForHumans() }}</p>
                            </a>
                        @empty
                            <div class="px-4 py-8 text-center">
                                <svg class="w-10 h-10 mx-auto text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0a3 3 0 11-6 0"/></svg>
                                <p class="text-xs text-slate-500 mt-2">Aucune notification non lue</p>
                            </div>
                        @endforelse
                    </div>
                    <a href="{{ route('notifications.index') }}" class="block px-4 py-2.5 text-center text-xs text-brand-600 hover:bg-brand-50 border-t border-slate-100">
                        Voir toutes les notifications
                    </a>
                </div>
            </div>

            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="flex items-center gap-2 p-1 pr-3 rounded-lg hover:bg-slate-100 transition">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-brand-400 to-brand-700 flex items-center justify-center text-white font-semibold text-xs">
                        {{ $user->initials }}
                    </div>
                    <span class="text-sm font-medium text-slate-700 hidden md:inline">{{ $user->first_name ?: $user->name }}</span>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" @click.away="open = false" x-cloak x-transition class="absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-soft border border-slate-200 overflow-hidden z-50">
                    <div class="px-4 py-3 border-b border-slate-100 bg-slate-50">
                        <p class="text-sm font-medium text-slate-900">{{ $user->full_name }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ $user->email }}</p>
                        @if($user->roles->first())<p class="text-[10px] mt-1.5 inline-block px-1.5 py-0.5 rounded bg-brand-50 text-brand-700 font-semibold uppercase">{{ $user->roles->first()->name }}</p>@endif
                    </div>
                    <div class="py-1">
                        <a href="{{ route('profile.show') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Mon profil
                        </a>
                        @if($user->account_type === 'admin' && $user->hasRole('super_admin'))
                            <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Paramètres système
                            </a>
                        @endif
                    </div>
                    <div class="border-t border-slate-100 py-1">
                        <p class="px-4 py-1.5 text-[10px] text-slate-400 font-semibold uppercase tracking-wider">Langue</p>
                        <a href="{{ route('locale.switch', 'fr') }}" class="flex items-center justify-between px-4 py-1.5 text-sm text-slate-700 hover:bg-slate-50">
                            <span>🇫🇷 Français</span>
                            @if(app()->getLocale() === 'fr')<svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>@endif
                        </a>
                        <a href="{{ route('locale.switch', 'en') }}" class="flex items-center justify-between px-4 py-1.5 text-sm text-slate-700 hover:bg-slate-50">
                            <span>🇬🇧 English</span>
                            @if(app()->getLocale() === 'en')<svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>@endif
                        </a>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="border-t border-slate-100">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-rose-600 hover:bg-rose-50 flex items-center gap-3">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            Se déconnecter
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
