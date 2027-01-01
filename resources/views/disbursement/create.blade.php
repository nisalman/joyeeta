@extends('layouts.app')
@section('title', 'Create batch')
@section('subtitle', 'Collect the unpaid sales of a store, then pay them out together')
@section('content')
<form class="card filter-bar" method="GET">
    <div class="filter-grow">
        <label for="location">Location</label>
        <select class="form-select" id="location" name="location" required data-stores-for="store" data-stores-url="{{ url('admin/getStores') }}">
            <option value="">Select location</option>
            @foreach($locations as $id => $name)<option value="{{ $id }}" @selected($store?->location_id == $id)>{{ $name }}</option>@endforeach
        </select>
    </div>
    <div class="filter-grow">
        <label for="store">Store</label>
        <select class="form-select" id="store" name="store" required>
            <option value="">Select store</option>
            @foreach($stores as $id => $name)<option value="{{ $id }}" @selected($store?->id == $id)>{{ $name }}</option>@endforeach
        </select>
    </div>
    <div><label for="from">From</label><input type="date" class="form-control" id="from" name="from" value="{{ $filters['from'] ?? '' }}"></div>
    <div><label for="to">To</label><input type="date" class="form-control" id="to" name="to" value="{{ $filters['to'] ?? '' }}"></div>
    <div><button class="btn btn-primary">Find sales</button></div>
</form>
@if($store)
    <form method="POST" action="{{ route('disbursement.batch') }}" class="card" data-batch-form>
        @csrf
        <input type="hidden" name="storeID" value="{{ $store->id }}">
        <header class="card-header">
            <h2>{{ $store->name }}, {{ $store->location?->name }}</h2>
            <span class="text-body-secondary">{{ $transactions->count() }} unpaid {{ Str::plural('sale', $transactions->count()) }}</span>
        </header>
        @if($transactions->isEmpty())
            <x-empty icon="ri-search-line" title="No unpaid sales found">Try a wider period or another store.</x-empty>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th class="check"><input type="checkbox" class="form-check-input" data-check-all aria-label="Select all"></th><th>Transaction</th><th>Customer</th><th>Date</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                        @foreach($transactions as $transaction)
                            <tr>
                                <td class="check"><input type="checkbox" class="form-check-input" name="transID[]" value="{{ $transaction->id }}" data-amount="{{ $transaction->final_payable }}" id="t{{ $transaction->id }}"></td>
                                <td><label for="t{{ $transaction->id }}">{{ $transaction->transactionID }}</label></td>
                                <td>{{ $transaction->customer?->name }}</td>
                                <td>{{ $transaction->created_at?->format('d M Y') }}</td>
                                <td class="num">{{ money($transaction->final_payable) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="batch-bar">
                <span><strong data-selected-count>0</strong> selected</span>
                <strong class="ms-auto" data-selected-total>৳0.00</strong>
                <button type="submit" class="btn btn-primary" disabled>Create batch</button>
            </div>
        @endif
    </form>
@endif
@endsection
