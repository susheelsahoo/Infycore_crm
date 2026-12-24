@extends('layouts.app')

@section('title', 'Add customer')
@section('page-title', 'Customers')

@section('content')
    <div class="page-heading-row"><div><div class="page-eyebrow">RELATIONSHIPS / CUSTOMERS</div><h1>Add a customer</h1><p>Create a customer record and add any known contact addresses.</p></div><a class="button-secondary" href="{{ route('customers.index') }}"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M15 10H5m4 4-4-4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> Back to customers</a></div>
    @include('customers.partials.form', ['mode' => 'create', 'customer' => null, 'executives' => $executives])
@endsection
