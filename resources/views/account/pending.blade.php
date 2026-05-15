@extends('layouts.app')
@section('content')
<div class="min-h-screen flex items-center justify-center px-6 bg-gradient-to-br from-slate-50 via-white to-brand-50">
    <div class="max-w-md w-full text-center">
        <div class="w-20 h-20 rounded-2xl gradient-brand mx-auto flex items-center justify-center shadow-soft">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h1 class="mt-6 text-3xl font-extrabold text-slate-900">Votre compte est en attente</h1>
        <p class="mt-3 text-slate-600 leading-relaxed">Votre demande d'inscription a été transmise à notre équipe d'administration. Vous recevrez un email dès la validation de votre compte.</p>
        <form action="{{ route('logout') }}" method="POST" class="mt-8">
            @csrf
            <button class="text-sm font-semibold text-brand-600 hover:underline">Se déconnecter</button>
        </form>
    </div>
</div>
@endsection
