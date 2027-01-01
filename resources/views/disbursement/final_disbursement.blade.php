@extends('layouts.app')
@section('title', 'Confirm payout')
@section('subtitle', 'Batch '.$batch)
@section('content')
<form action="{{ route('disbursement.confirmation', $batch) }}" enctype="multipart/form-data" method="POST" class="row g-4">
    @csrf
    <input type="hidden" name="expected" value="{{ $payable }}">
    <div class="col-lg-5 order-lg-2">
        <section class="card">
            <header class="card-header"><h2>Payout</h2></header>
            <div class="card-body">
                <dl class="summary">
                    <div><dt>Total of {{ $count }} {{ Str::plural('sale', $count) }}</dt><dd>{{ money($total) }}</dd></div>
                    <div><dt>ekShop commission ({{ $rate }}%)</dt><dd>-{{ money($commission) }}</dd></div>
                    <div class="total"><dt>To pay</dt><dd>{{ money($payable) }}</dd></div>
                </dl>
                <h3 class="section-label">Pay to</h3>
                <p class="mb-0">{{ $store?->name }}, {{ $store?->location?->name }}<br>{{ $store?->bank_mfs_name }} ({{ paymentName($store?->payment_method) }})<br>{{ $store?->account_number }}<br>{{ $store?->payment_details }}</p>
            </div>
        </section>
    </div>
    <div class="col-lg-7">
        <section class="card">
            <header class="card-header"><h2>Payment proof</h2></header>
            <div class="card-body row g-3">
                <x-field name="image" label="Image" type="file" accept=".jpg,.jpeg,.png,.bmp" :required="false" col="col-12" hint="JPG, PNG or BMP, up to 5 MB" />
                <x-field name="comment" label="Comment" type="textarea" :required="false" col="col-12" maxlength="255" />
            </div>
        </section>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Confirm payout</button>
            <a href="{{ route('disbursement.batchList') }}" class="btn btn-light">Back</a>
        </div>
    </div>
</form>
@endsection
