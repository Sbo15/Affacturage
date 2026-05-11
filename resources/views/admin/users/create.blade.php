@extends('layouts.app')
@section('page_title', 'Nouvel administrateur')
@section('content')
    <x-user-form :available-roles="$availableRoles" route-prefix="admin" :action="route('admin.users.store')" />
@endsection
