@extends('layouts.app')
@section('page_title', 'Mon équipe')
@section('page_subtitle', 'Gérer les utilisateurs de votre entreprise')
@section('content')
    <x-user-list :users="$users" :available-roles="$availableRoles" :route-prefix="$routePrefix" />
@endsection
