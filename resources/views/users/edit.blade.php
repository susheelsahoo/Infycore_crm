@extends('layouts.app')

@section('title', 'Edit user')
@section('page-title', 'Users')

@section('content')
    <div class="page-heading-row">
        <div><div class="page-eyebrow">ADMINISTRATION / USERS</div><h1>Edit account</h1><p>Update {{ $user->name }}’s account details and access.</p></div>
        <a class="button-secondary" href="{{ route('users.index') }}"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M15 10H5m4 4-4-4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> Back to users</a>
    </div>
    @include('users.partials.form', ['mode' => 'edit', 'user' => $user])
@endsection
