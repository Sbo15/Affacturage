@extends('layouts.app')
@section('content')
<div class="min-h-screen flex">
    <div class="hidden lg:flex lg:flex-1 relative overflow-hidden gradient-brand">
        <div class="absolute inset-0 opacity-30">
            <svg class="absolute top-0 right-0 w-96 h-96" viewBox="0 0 200 200" fill="none">
                <circle cx="100" cy="100" r="90" stroke="white" stroke-width="0.5"/>
                <circle cx="100" cy="100" r="60" stroke="white" stroke-width="0.5"/>
                <circle cx="100" cy="100" r="30" stroke="white" stroke-width="0.5"/>
            </svg>
        </div>
        <div class="relative flex flex-col justify-between p-12 text-white">
            <a href="/" class="flex items-center gap-3 group">
                <span class="w-10 h-10 rounded-xl bg-white/15 backdrop-blur flex items-center justify-center ring-1 ring-white/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l4-8 4 14 4-6 6 0"/></svg>
                </span>
                <span class="text-xl font-bold">Affacturage</span>
            </a>
            <div class="max-w-md">
                <h1 class="text-4xl font-extrabold leading-tight">Pilotez votre cycle d'affacturage en temps réel.</h1>
                <p class="mt-6 text-lg text-brand-100">Une plateforme unique pour les entreprises, les banques et les sociétés débitrices. Sécurité, conformité et transparence.</p>
                <div class="mt-10 grid grid-cols-3 gap-6">
                    <div>
                        <p class="text-3xl font-bold">8</p>
                        <p class="text-xs text-brand-100 mt-1">Statuts traçables</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold">4</p>
                        <p class="text-xs text-brand-100 mt-1">Acteurs intégrés</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold">∞</p>
                        <p class="text-xs text-brand-100 mt-1">Organisations</p>
                    </div>
                </div>
            </div>
            <p class="text-sm text-brand-200">&copy; {{ date('Y') }} Affacturage</p>
        </div>
    </div>

    <div class="flex-1 flex items-center justify-center px-6 lg:px-12 py-12 bg-white">
        <div class="w-full max-w-md">
            <a href="/" class="lg:hidden flex items-center gap-3 mb-10">
                <span class="w-10 h-10 rounded-xl gradient-brand flex items-center justify-center shadow-soft">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l4-8 4 14 4-6 6 0"/></svg>
                </span>
                <span class="text-xl font-bold text-slate-900">Affacturage</span>
            </a>

            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Bienvenue</h2>
            <p class="mt-2 text-slate-500">Connectez-vous à votre espace.</p>

            @if(session('status'))
                <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="mt-8 space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Adresse email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 placeholder-slate-400 text-sm shadow-sm"
                        placeholder="vous@entreprise.com">
                    @error('email')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Mot de passe</label>
                    <input id="password" name="password" type="password" required
                        class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 placeholder-slate-400 text-sm shadow-sm"
                        placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                        Se souvenir de moi
                    </label>
                </div>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg gradient-brand text-white font-semibold text-sm shadow-soft hover:opacity-95 transition">
                    Se connecter
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </button>

                <p class="text-center text-sm text-slate-600">
                    Pas encore de compte ?
                    <a href="{{ route('register') }}" class="font-semibold text-brand-600 hover:underline">Créer un compte</a>
                </p>
            </form>

            <div class="mt-10 p-4 rounded-xl bg-slate-50 border border-slate-200">
                <p class="text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Comptes de démonstration</p>
                <ul class="text-xs text-slate-600 space-y-1">
                    <li><span class="font-semibold">Admin :</span> admin@affacturage.app / password</li>
                    <li><span class="font-semibold">Banque :</span> admin@sgb.bank / password</li>
                    <li><span class="font-semibold">Débiteur :</span> admin@cie.test / password</li>
                    <li><span class="font-semibold">Client :</span> admin@clidemo.test / password</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
