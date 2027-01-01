@extends('layouts.app')
@section('title', 'Rates')
@section('content')
<form method="POST" action="{{ route('setting.update') }}" class="form-narrow">
    @csrf
    @method('PUT')
    <section class="card">
        <div class="card-body row g-3">
            <x-field name="commission" label="ekShop commission (%)" type="number" min="0" max="100" :value="$settings->commission" col="col-md-4" hint="Taken off every payout" />
            <x-field name="vat" label="VAT (%)" type="number" min="0" max="100" :value="$settings->vat" col="col-md-4" hint="Not used on invoices yet" />
            <x-field name="tax" label="Tax (%)" type="number" min="0" max="100" :value="$settings->tax" col="col-md-4" hint="Not used on invoices yet" />
        </div>
    </section>
    <div class="form-actions"><button type="submit" class="btn btn-primary">Save rates</button></div>
</form>
@endsection
