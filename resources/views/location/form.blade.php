@extends('layouts.app')
@section('title', $location->exists ? 'Edit location' : 'Create location')
@section('content')
<form method="POST" action="{{ $location->exists ? route('location.update', $location) : route('location.store') }}" class="form-narrow">
    @csrf
    @if($location->exists) @method('PUT') @endif
    <section class="card">
        <div class="card-body row g-3">
            <x-field name="store_name" label="Location name" :value="$location->name" />
            <x-field name="slug" label="Prefix" :value="$location->prefix" hint="Transaction and batch IDs start with this, e.g. DM" />
            <x-field name="contactPerson" label="Contact person" :value="$location->contact_person" />
            <x-field name="contactNumber" label="Contact number" type="tel" :value="$location->contact_number" />
            <x-field name="address" label="Address" type="textarea" :value="$location->address" col="col-12" />
            <x-field name="locationAdmin" label="Location admin" :options="$admins" :value="$location->admin_id" />
            <x-field name="locationOperator" label="Location operator" :options="$operators" :value="$location->operator_id" />
        </div>
    </section>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Save location</button>
        <a href="{{ route('location.index') }}" class="btn btn-light">Back</a>
    </div>
</form>
@endsection
