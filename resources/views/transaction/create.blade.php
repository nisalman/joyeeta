@extends('layouts.app')
@section('title', 'New sale')
@section('content')
<form method="POST" action="{{ route('transaction.store') }}" id="sale-form">
    @csrf
    <div class="row g-4">
        <div class="col-xl-8">
            <section class="card">
                <header class="card-header"><h2>Store</h2></header>
                <div class="card-body row g-3">
                    <x-field name="storeLocation" label="Location" :options="$locations" :value="$locationId" placeholder="Select location"
                             data-stores-for="store_id" data-stores-url="{{ url('admin/getStores') }}" />
                    <x-field name="store_id" label="Store" :options="$stores" placeholder="Select store" />
                </div>
            </section>
            <section class="card">
                <header class="card-header"><h2>Customer</h2></header>
                <div class="card-body row g-3">
                    <x-field name="customer_number" label="Mobile number" type="tel" inputmode="numeric" autocomplete="off" col="col-md-6 position-relative"
                             hint="Known customers are suggested while you type" data-search-url="{{ route('customer.search') }}">
                        <div class="suggestions" id="customer-suggestions" hidden></div>
                    </x-field>
                    <x-field name="customerName" label="Name" autocomplete="off" />
                    <x-field name="customerAddress" label="Address" autocomplete="off" col="col-12" />
                </div>
            </section>
            <section class="card">
                <header class="card-header"><h2>Card payment</h2></header>
                <div class="card-body row g-3">
                    <x-field name="receiveable_payment" label="Payable amount" type="number" step="0.01" min="0.01" prefix="৳" />
                    <x-field name="cardType" label="Card type" :options="$cards->pluck('name', 'id')" placeholder="Select card" />
                    <x-field name="cardNo" label="Card number" autocomplete="off" />
                    <x-field name="apprCode" label="APPR code" autocomplete="off" />
                    <x-field name="dateTime" label="Date and time" type="datetime-local" data-default-now />
                </div>
            </section>
        </div>
        <div class="col-xl-4">
            <section class="card sale-summary">
                <header class="card-header"><h2>Summary</h2></header>
                <div class="card-body">
                    <dl class="summary">
                        <div><dt>Amount</dt><dd data-sum="amount">৳0.00</dd></div>
                        <div><dt>Card charge <span data-sum="rate"></span></dt><dd data-sum="charge">৳0.00</dd></div>
                        <div class="total"><dt>Customer pays</dt><dd data-sum="customer">৳0.00</dd></div>
                    </dl>
                    <p class="text-body-secondary mb-4" data-sum="note">Select a card to see who carries the charge.</p>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg" name="pr" value="pr"><i class="ri-printer-line"></i> Save and print</button>
                        <button type="submit" class="btn btn-light">Save only</button>
                    </div>
                </div>
            </section>
        </div>
    </div>
</form>
@endsection
@push('scripts')
    <script>saleForm(document.getElementById('sale-form'), @json($cards->mapWithKeys(fn ($card) => [$card->id => ['charge' => (float) $card->charge, 'customer' => $card->paid_person == \App\Card::PAID_BY_CUSTOMER]])));</script>
@endpush
