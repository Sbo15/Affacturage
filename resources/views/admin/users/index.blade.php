@extends('layouts.app')
@section('page_title', 'Administrateurs')
@section('page_subtitle', 'Gérer l\'équipe de la plateforme')
@section('content')
    <x-user-list :users="$users" :available-roles="$availableRoles" route-prefix="admin" />
@endsection
