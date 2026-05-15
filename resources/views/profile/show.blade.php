@extends('layouts.app')
@section('page_title', 'Mon profil')
@section('page_subtitle', 'Gérer vos informations et préférences')
@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-gradient-to-br from-brand-400 to-brand-700 flex items-center justify-center text-white font-bold text-xl shadow-soft">{{ $user->initials }}</div>
                <div>
                    <h3 class="font-bold text-slate-900 text-lg">{{ $user->full_name }}</h3>
                    <p class="text-sm text-slate-500">{{ $user->roles->first()?->name }} • {{ ['admin'=>'Administration','bank'=>'Banque','debtor'=>'Société débitrice','client'=>'Entreprise cliente'][$user->account_type] ?? '' }}</p>
                </div>
            </div>
            <form action="{{ route('profile.update') }}" method="POST" class="px-6 py-6 space-y-5">
                @csrf @method('PUT')
                <h4 class="text-sm font-semibold text-slate-900">Informations personnelles</h4>
                <div class="grid md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Prénom *</label>
                        <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Nom *</label>
                        <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Email *</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Téléphone</label>
                        <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Fonction</label>
                        <input type="text" name="job_title" value="{{ old('job_title', $user->job_title) }}" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button class="px-5 py-2 rounded-lg gradient-brand text-white text-sm font-semibold shadow-soft">Enregistrer</button>
                </div>
            </form>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <form action="{{ route('profile.password') }}" method="POST" class="px-6 py-6 space-y-5">
                @csrf @method('PUT')
                <div>
                    <h4 class="text-sm font-semibold text-slate-900">Sécurité</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Le mot de passe doit contenir 8 caractères min., majuscules/minuscules et chiffres.</p>
                </div>
                <div class="grid md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Mot de passe actuel *</label>
                        <input type="password" name="current_password" required class="block w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Nouveau mot de passe *</label>
                        <input type="password" name="password" required class="block w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Confirmation *</label>
                        <input type="password" name="password_confirmation" required class="block w-full rounded-lg border-slate-300 text-sm">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button class="px-5 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold shadow-soft">Modifier le mot de passe</button>
                </div>
            </form>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <form action="{{ route('profile.preferences') }}" method="POST" class="px-6 py-6 space-y-5">
                @csrf @method('PUT')
                <h4 class="text-sm font-semibold text-slate-900">Préférences</h4>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Langue</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center gap-3 p-3 rounded-lg border-2 cursor-pointer {{ $user->preferred_locale === 'fr' ? 'border-brand-500 bg-brand-50' : 'border-slate-200' }}">
                            <input type="radio" name="preferred_locale" value="fr" {{ $user->preferred_locale === 'fr' ? 'checked' : '' }} class="text-brand-600">
                            <div class="flex items-center gap-2">
                                <span class="text-2xl">🇫🇷</span>
                                <div>
                                    <p class="text-sm font-medium text-slate-900">Français</p>
                                    <p class="text-xs text-slate-500">Langue par défaut</p>
                                </div>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 p-3 rounded-lg border-2 cursor-pointer {{ $user->preferred_locale === 'en' ? 'border-brand-500 bg-brand-50' : 'border-slate-200' }}">
                            <input type="radio" name="preferred_locale" value="en" {{ $user->preferred_locale === 'en' ? 'checked' : '' }} class="text-brand-600">
                            <div class="flex items-center gap-2">
                                <span class="text-2xl">🇬🇧</span>
                                <div>
                                    <p class="text-sm font-medium text-slate-900">English</p>
                                    <p class="text-xs text-slate-500">English language</p>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
                <div class="flex justify-end">
                    <button class="px-5 py-2 rounded-lg gradient-brand text-white text-sm font-semibold shadow-soft">Sauvegarder</button>
                </div>
            </form>
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-2xl bg-gradient-to-br from-slate-900 to-brand-950 text-white p-6 shadow-soft">
            <p class="text-xs text-brand-200 uppercase tracking-wider font-semibold">Sessions récentes</p>
            <p class="mt-2 text-3xl font-extrabold">{{ $recentLogins->where('event', 'login')->count() }}</p>
            <p class="text-xs text-brand-100 mt-1">connexions récentes enregistrées</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 shadow-card">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="font-bold text-slate-900">Historique de connexion</h3>
                <p class="text-xs text-slate-500 mt-0.5">10 dernières activités</p>
            </div>
            <div class="divide-y divide-slate-100 max-h-96 overflow-auto scroll-thin">
                @forelse($recentLogins as $log)
                    <div class="px-6 py-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-2">
                                @php
                                    $color = match($log->event) { 'login' => 'emerald', 'logout' => 'slate', 'failed' => 'rose', default => 'slate' };
                                    $label = match($log->event) { 'login' => 'Connexion', 'logout' => 'Déconnexion', 'failed' => 'Échec', default => $log->event };
                                @endphp
                                <span class="w-2 h-2 rounded-full bg-{{ $color }}-500"></span>
                                <span class="text-sm font-medium text-slate-900">{{ $label }}</span>
                            </div>
                            <span class="text-xs text-slate-500">{{ $log->logged_at?->diffForHumans() }}</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            {{ $log->browser ?? '—' }} • {{ $log->platform ?? '—' }} • {{ $log->ip_address ?? 'IP inconnue' }}
                        </p>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-slate-500">Aucune activité enregistrée.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
