@extends('layouts.app')
@section('title', $store->exists ? 'Edit store' : 'Create store')
@section('content')
<form method="POST" action="{{ $store->exists ? route('store.update', $store) : route('store.store') }}" class="form-narrow">
    @csrf
    @if($store->exists) @method('PUT') @endif
    <section class="card">
        <header class="card-header"><h2>Store</h2></header>
        <div class="card-body row g-3">
            <x-field name="storeName" label="Store name" :value="$store->name" col="col-12" />
            <x-field name="locationAdmin" label="Location" :options="$locations->pluck('name', 'id')" :value="$store->location_id ?? ($locations->count() === 1 ? $locations->first()->id : null)" />
            <x-field name="storeNumber" label="Store number" :value="$store->number" :prefix="$locations->count() === 1 ? $locations->first()->prefix : null" />
            <x-field name="contactName" label="Contact name" :value="$store->contact_name" />
            <x-field name="contactNumber" label="Contact number" type="tel" :value="$store->contact_number" prefix="+88" />
        </div>
    </section>
    <section class="card">
        <header class="card-header"><h2>Payout account</h2></header>
        <div class="card-body row g-3">
            <x-field name="paymenMethod" label="Payment method" :options="\App\Store::PAYMENT_METHODS" :value="$store->payment_method ?? 1" />
            <x-field name="bank_mfs_name" label="Bank/MFS name" :value="$store->bank_mfs_name" />
            <x-field name="acNumber" label="Account number" :value="$store->account_number" />
            <x-field name="paymentDetails" label="Payment details" type="textarea" :value="$store->payment_details" :required="false" col="col-12" placeholder="Branch, routing number" />
        </div>
    </section>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Save store</button>
        <a href="{{ route('store.index') }}" class="btn btn-light">Back</a>
    </div>
</form>
@endsection
