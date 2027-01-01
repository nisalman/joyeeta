@extends('layouts.app')
@section('title', $user->exists ? 'Edit user' : 'Create user')
@section('content')
<form method="POST" action="{{ $user->exists ? route('user.update', $user) : route('user.store') }}" class="form-narrow">
    @csrf
    @if($user->exists) @method('PUT') @endif
    <section class="card">
        <div class="card-body row g-3">
            <x-field name="name" label="Name" :value="$user->name" />
            <x-field name="number" label="Contact number" type="tel" :value="$user->mobile" />
            <x-field name="email" label="Email" type="email" :value="$user->email" autocomplete="off" />
            <x-field name="password" label="Password" type="password" :required="! $user->exists" minlength="8" autocomplete="new-password"
                     :hint="$user->exists ? 'Leave empty to keep the current password' : 'At least 8 characters'" />
            <x-field name="address" label="Address" :value="$user->address" col="col-12" />
            @if($user->isSuperAdmin())
                <div class="col-md-6"><span class="form-label d-block">User type</span>Super Admin</div>
            @else
                <x-field name="userType" label="User type" :options="Arr::except(\App\User::ROLES, \App\User::SUPER_ADMIN)" :value="$user->user_role_id" />
            @endif
        </div>
    </section>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Save user</button>
        <a href="{{ route('user.index') }}" class="btn btn-light">Back</a>
    </div>
</form>
@endsection
