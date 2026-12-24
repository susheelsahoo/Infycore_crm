@extends('layouts.app')

@section('title', 'My profile')
@section('page-title', 'My profile')

@section('content')
    <div class="page-heading-row">
        <div><div class="page-eyebrow">ACCOUNT</div><h1>My profile</h1><p>Your workspace account details.</p></div>
    </div>
    <section class="profile-card">
        <div class="profile-card-head">
            <span class="profile-large-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <div><h2>{{ auth()->user()->name }}</h2><p>{{ ucfirst(auth()->user()->role) }}</p></div>
        </div>
        <dl class="profile-details">
            <div><dt>Name</dt><dd>{{ auth()->user()->name }}</dd></div>
            <div><dt>Email</dt><dd>{{ auth()->user()->email }}</dd></div>
            <div><dt>Role</dt><dd><span class="role-badge">{{ ucfirst(auth()->user()->role) }}</span></dd></div>
            <div><dt>Account status</dt><dd><span class="active-badge"><span></span>Active</span></dd></div>
        </dl>
        <p class="profile-note">Profile editing will be available in a future account settings update.</p>
    </section>
@endsection
