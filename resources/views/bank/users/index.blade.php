@extends('layouts.app')
@section('page_title', 'Utilisateurs de la banque')
@section('page_subtitle', 'Gérez vos collaborateurs et leurs accès')
@section('content')
    <x-user-list :users="$users" :available-roles="$availableRoles" :route-prefix="$routePrefix" />
@endsection
