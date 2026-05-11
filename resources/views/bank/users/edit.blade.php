@extends('layouts.app')
@section('page_title', 'Modifier ' . $user->full_name)
@section('page_subtitle', 'Mettre à jour les informations et le rôle')
@section('content')
    <x-user-form :user="$user" :available-roles="$availableRoles" :current-role="$currentRole" :route-prefix="$routePrefix" :action="route('bank.users.update', $user)" method="PUT" />
@endsection
