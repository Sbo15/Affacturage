@extends('layouts.app')
@section('page_title', 'Nouvel utilisateur')
@section('page_subtitle', 'Inviter un collaborateur')
@section('content')
    <x-user-form :available-roles="$availableRoles" :route-prefix="$routePrefix" :action="route('client.users.store')" />
@endsection
