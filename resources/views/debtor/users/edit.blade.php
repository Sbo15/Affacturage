@extends('layouts.app')
@section('page_title', 'Modifier ' . $user->full_name)
@section('content')
    <x-user-form :user="$user" :available-roles="$availableRoles" :current-role="$currentRole" :route-prefix="$routePrefix" :action="route('debtor.users.update', $user)" method="PUT" />
@endsection
