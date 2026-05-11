@props(['user' => null, 'availableRoles', 'currentRole' => null, 'routePrefix', 'action', 'method' => 'POST'])

<form action="{{ $action }}" method="POST" class="bg-white rounded-2xl shadow-card border border-slate-200 max-w-3xl">
    @csrf
    @if($method !== 'POST')@method($method)@endif

    <div class="px-6 lg:px-10 py-8 border-b border-slate-100">
        <h2 class="text-lg font-bold text-slate-900">Identité</h2>
        <p class="text-sm text-slate-500 mt-1">Informations personnelles de l'utilisateur.</p>
        <div class="mt-6 grid md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Prénom *</label>
                <input type="text" name="first_name" value="{{ old('first_name', $user?->first_name) }}" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nom *</label>
                <input type="text" name="last_name" value="{{ old('last_name', $user?->last_name) }}" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Email *</label>
                <input type="email" name="email" value="{{ old('email', $user?->email) }}" required class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Téléphone</label>
                <input type="tel" name="phone" value="{{ old('phone', $user?->phone) }}" class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Fonction</label>
                <input type="text" name="job_title" value="{{ old('job_title', $user?->job_title) }}" placeholder="Comptable, Validateur, Directeur Financier..." class="block w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500 text-sm">
            </div>
        </div>
    </div>

    <div class="px-6 lg:px-10 py-8 border-b border-slate-100">
        <h2 class="text-lg font-bold text-slate-900">Rôle et permissions</h2>
        <p class="text-sm text-slate-500 mt-1">Sélectionnez le périmètre d'action de cet utilisateur dans votre organisation.</p>
        <div class="mt-6 space-y-3">
            @foreach($availableRoles as $key => $role)
                <label class="flex items-start gap-3 p-4 rounded-xl border-2 cursor-pointer transition {{ (old('role', $currentRole) === $key) ? 'border-brand-500 bg-brand-50' : 'border-slate-200 hover:border-slate-300' }}">
                    <input type="radio" name="role" value="{{ $key }}" {{ old('role', $currentRole) === $key ? 'checked' : '' }} required class="mt-1 text-brand-600 focus:ring-brand-500">
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-slate-900">{{ $role['label'] }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $role['description'] }}</p>
                    </div>
                </label>
            @endforeach
        </div>
    </div>

    @if($user)
        <div class="px-6 lg:px-10 py-8 border-b border-slate-100">
            <h2 class="text-lg font-bold text-slate-900">Statut</h2>
            <div class="mt-4 grid grid-cols-2 gap-3">
                <label class="flex items-center gap-2 p-3 rounded-lg border-2 cursor-pointer {{ old('status', $user->status) === 'active' ? 'border-emerald-500 bg-emerald-50' : 'border-slate-200' }}">
                    <input type="radio" name="status" value="active" {{ old('status', $user->status) === 'active' ? 'checked' : '' }} class="text-emerald-600">
                    <span class="text-sm font-medium">Actif</span>
                </label>
                <label class="flex items-center gap-2 p-3 rounded-lg border-2 cursor-pointer {{ old('status', $user->status) === 'blocked' ? 'border-rose-500 bg-rose-50' : 'border-slate-200' }}">
                    <input type="radio" name="status" value="blocked" {{ old('status', $user->status) === 'blocked' ? 'checked' : '' }} class="text-rose-600">
                    <span class="text-sm font-medium">Bloqué</span>
                </label>
            </div>
        </div>
    @else
        <div class="px-6 lg:px-10 py-6 bg-slate-50 border-b border-slate-100">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-brand-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    <p class="text-sm font-medium text-slate-900">Mot de passe initial</p>
                    <p class="text-xs text-slate-500 mt-0.5">Un mot de passe temporaire sera généré et affiché après création. L'utilisateur pourra le modifier à sa première connexion.</p>
                </div>
            </div>
        </div>
    @endif

    <div class="px-6 lg:px-10 py-6 flex justify-end gap-3">
        <a href="{{ route($routePrefix . '.users.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-900">Annuler</a>
        <button class="px-6 py-2.5 rounded-lg gradient-brand text-white font-semibold text-sm shadow-soft hover:opacity-95">
            {{ $user ? 'Enregistrer' : 'Créer l\'utilisateur' }}
        </button>
    </div>
</form>
