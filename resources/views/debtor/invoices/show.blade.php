@extends('layouts.app')
@section('page_title', 'Facture')
@section('page_subtitle', $invoice->reference_internal)
@section('content')
    <x-invoice-detail :invoice="$invoice" role="debtor" />
@endsection
