@extends('layouts.app')
@section('page_title', 'Nouvel utilisateur')
@section('page_subtitle', 'Créer un validateur ou superviseur')
@section('content')
    <x-user-form :available-roles="$availableRoles" :route-prefix="$routePrefix" :action="route('debtor.users.store')" />
@endsection
