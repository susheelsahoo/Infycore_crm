@extends('layouts.app')

@section('title', 'Edit customer')
@section('page-title', 'Customers')

@section('content')
    <div class="page-heading-row"><div><div class="page-eyebrow">RELATIONSHIPS / CUSTOMERS</div><h1>Edit customer</h1><p>Update details and authorized executive assignments for {{ $customer->name }}.</p></div><a class="button-secondary" href="{{ route('customers.show', $customer) }}"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M15 10H5m4 4-4-4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> Back to customer</a></div>
    @include('customers.partials.form', ['mode' => 'edit', 'customer' => $customer, 'executives' => $executives])
@endsection
