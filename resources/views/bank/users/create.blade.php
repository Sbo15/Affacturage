@extends('layouts.app')
@section('page_title', 'Nouvel utilisateur')
@section('page_subtitle', 'Créer un collaborateur de la banque')
@section('content')
    <x-user-form :available-roles="$availableRoles" :route-prefix="$routePrefix" :action="route('bank.users.store')" />
@endsection
