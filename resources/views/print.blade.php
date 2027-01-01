@extends('layouts.app')
@section('title', 'Invoice')
@section('actions')
    <a href="{{ route('transaction.create') }}" class="btn btn-light">New sale</a>
    <button type="button" class="btn btn-primary" onclick="window.print()"><i class="ri-printer-line"></i> Print</button>
@endsection
@section('content')
<section class="card invoice">
    <div class="card-body">
        <div class="invoice-head">
            <img src="{{ asset('theme/img/joyeeta_foundation.jpg') }}" height="96" width="96" alt="Joyeeta Foundation">
            <div>
                <h2>Invoice</h2>
                <p class="mb-0">{{ $transaction->invoice_no }}</p>
                @if($transaction->is_cancelled == 1)<x-status tone="danger" icon="ri-close-circle-line">Cancelled</x-status>@else<x-status tone="success" icon="ri-checkbox-circle-line">Paid</x-status>@endif
            </div>
        </div>
        <div class="invoice-parties">
            <div>
                <h3>Billing from</h3>
                <p>Joyeeta Foundation<br>Concord Royal Court (6th Floor),<br>275/G, Road No: 27 (Old)<br>Dhanmondi, Dhaka<br>Tel: +8802-58152478</p>
            </div>
            <div>
                <h3>Customer</h3>
                <p>{{ $transaction->customer?->name }}<br>{{ $transaction->customer?->mobile }}<br>{{ $transaction->customer?->address }}</p>
            </div>
            <div>
                <h3>Details</h3>
                <p>Date: {{ $transaction->dateTime?->format('d-m-Y') }}<br>Time: {{ $transaction->dateTime?->format('h:i A') }}<br>APPR code: {{ $transaction->apprCode }}</p>
            </div>
        </div>
        <table class="table">
            <thead><tr><th>Transaction ID</th><th>Store</th><th class="text-end">Total</th></tr></thead>
            <tbody><tr><td>{{ $transaction->transactionID }}</td><td>{{ $transaction->store?->name }}</td><td class="num">{{ money($transaction->amount()) }}</td></tr></tbody>
        </table>
        <dl class="summary invoice-total">
            <div><dt>Sub-total</dt><dd>{{ money($transaction->amount()) }}</dd></div>
            <div><dt>Discount</dt><dd>0%</dd></div>
            <div><dt>VAT</dt><dd>0%</dd></div>
            <div><dt>Card charge{{ $transaction->chargeIsOnCustomer() ? ' (+)' : '' }}</dt><dd>{{ $transaction->chargeIsOnCustomer() ? (float) $transaction->card_charge : 0 }}%</dd></div>
            <div class="total"><dt>Grand total</dt><dd>{{ money($transaction->customerTotal()) }}</dd></div>
        </dl>
    </div>
</section>
@endsection
