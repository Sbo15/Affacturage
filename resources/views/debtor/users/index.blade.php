@extends('layouts.app')
@section('page_title', 'Utilisateurs de la société débitrice')
@section('page_subtitle', 'Validateurs et superviseurs')
@section('content')
    <x-user-list :users="$users" :available-roles="$availableRoles" :route-prefix="$routePrefix" />
@endsection
