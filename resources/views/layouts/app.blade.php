<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Affacturage' }} — {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: {
                            50:  '#eef4ff',
                            100: '#dae6ff',
                            200: '#bcd1ff',
                            300: '#8db1ff',
                            400: '#5784ff',
                            500: '#3360ff',
                            600: '#1c40f5',
                            700: '#1730e0',
                            800: '#1929b3',
                            900: '#1a2a8d',
                            950: '#101750',
                        },
                        accent: {
                            500: '#10b981',
                            600: '#059669',
                        },
                    },
                    boxShadow: {
                        card: '0 1px 2px 0 rgb(0 0 0 / 0.04), 0 1px 3px 0 rgb(0 0 0 / 0.06)',
                        soft: '0 4px 24px -8px rgb(15 23 42 / 0.10)',
                    },
                },
            },
        };
    </script>

    <style>
        [x-cloak] { display: none !important; }
        body { font-feature-settings: "cv02", "cv03", "cv04", "cv11"; }
        .gradient-brand { background-image: linear-gradient(135deg, #1c40f5 0%, #5784ff 100%); }
        .gradient-soft { background-image: linear-gradient(180deg, #f8fafc 0%, #eef4ff 100%); }
        .text-balance { text-wrap: balance; }
        .scroll-thin::-webkit-scrollbar { width: 6px; height: 6px; }
        .scroll-thin::-webkit-scrollbar-track { background: transparent; }
        .scroll-thin::-webkit-scrollbar-thumb { background: rgba(15,23,42,0.15); border-radius: 9999px; }
    </style>
</head>
<body class="font-sans antialiased text-slate-800 bg-slate-50 min-h-screen">

@auth
    @if(session()->has('impersonator_id'))
        <div class="bg-amber-500 text-white px-4 py-2 text-sm flex items-center justify-between sticky top-0 z-50 shadow">
            <p class="font-medium">⚠️ Mode impersonation : vous êtes connecté en tant que <strong>{{ auth()->user()->full_name }}</strong></p>
            <form action="{{ route('admin.users.stopImpersonate') }}" method="POST">
                @csrf
                <button class="px-3 py-1 rounded bg-white/20 hover:bg-white/30 text-xs font-semibold">Revenir à mon compte admin</button>
            </form>
        </div>
    @endif
    <div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="flex min-h-screen">
        @include('layouts.partials.sidebar')
        <div class="flex-1 flex flex-col min-h-screen md:pl-72">
            @include('layouts.partials.topbar')
            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6">
                @if(session('success'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-start gap-3">
                        <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 flex items-start gap-3">
                        <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
                @if(session('warning'))
                    <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 flex items-start gap-3">
                        <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('warning') }}</span>
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
            <footer class="px-4 sm:px-6 lg:px-8 py-4 text-xs text-slate-500 border-t border-slate-200 bg-white">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span>&copy; {{ date('Y') }} Affacturage. Plateforme de financement de factures.</span>
                    <span>v1.0 • Conçu pour les PME, TPE et institutions financières.</span>
                </div>
            </footer>
        </div>
    </div>
@else
    @yield('content')
@endauth

@stack('scripts')
</body>
</html>
