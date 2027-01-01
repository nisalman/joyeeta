@extends('layouts.app')
@section('title', 'Transactions')
@section('subtitle', number_format($transactions->total()).' '.Str::plural('transaction', $transactions->total()).(array_filter($filters) ? ' match the filter' : ''))
@section('content')
<form class="card filter-bar" method="GET">
    <div class="filter-grow">
        <label for="q">Search</label>
        <input type="search" class="form-control" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="ID, invoice, customer or mobile">
    </div>
    <div>
        <label for="store">Store</label>
        <select class="form-select" id="store" name="store">
            <option value="">All stores</option>
            @foreach($stores as $id => $name)<option value="{{ $id }}" @selected(($filters['store'] ?? null) == $id)>{{ $name }}</option>@endforeach
        </select>
    </div>
    <div>
        <label for="status">Status</label>
        <select class="form-select" id="status" name="status">
            <option value="">All</option>
            @foreach(['pending' => 'Waiting for payout', 'disbursed' => 'Disbursed', 'cancelled' => 'Cancelled'] as $key => $text)<option value="{{ $key }}" @selected(($filters['status'] ?? null) === $key)>{{ $text }}</option>@endforeach
        </select>
    </div>
    <div><label for="from">From</label><input type="date" class="form-control" id="from" name="from" value="{{ $filters['from'] ?? '' }}"></div>
    <div><label for="to">To</label><input type="date" class="form-control" id="to" name="to" value="{{ $filters['to'] ?? '' }}"></div>
    <div class="d-flex gap-2">
        <button class="btn btn-primary">Filter</button>
        @if(array_filter($filters))<a href="{{ route('transaction.index') }}" class="btn btn-light">Clear</a>@endif
    </div>
</form>
<section class="card">
    @if($transactions->isEmpty())
        <x-empty icon="ri-exchange-dollar-line" title="No transactions found">Change the filter or <a href="{{ route('transaction.create') }}">create a sale</a>.</x-empty>
    @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Transaction</th><th>Store</th><th>Customer</th><th>Status</th><th class="text-end">Final payable</th><th class="text-end">Action</th></tr>
                </thead>
                <tbody>
                    @foreach($transactions as $transaction)
                        <tr>
                            <td><button type="button" class="btn-link-plain" data-transaction="{{ route('transaction.show', $transaction) }}">{{ $transaction->transactionID }}</button><small>{{ $transaction->created_at?->format('d M Y') }}</small></td>
                            <td>{{ $transaction->store?->name }}<small>{{ $transaction->location?->name }}</small></td>
                            <td>{{ $transaction->customer?->name }}<small>{{ $transaction->customer?->mobile }}</small></td>
                            <td><x-transaction-status :transaction="$transaction" /></td>
                            <td class="num">{{ money($transaction->final_payable) }}</td>
                            <td class="actions">
                                <button type="button" class="btn btn-sm btn-soft btn-soft-primary" data-transaction="{{ route('transaction.show', $transaction) }}" title="View" aria-label="View"><i class="ri-eye-line"></i></button>
                                <a href="{{ route('transaction.invoice', $transaction) }}" class="btn btn-sm btn-soft btn-soft-primary" title="Invoice" aria-label="Invoice"><i class="ri-printer-line"></i></a>
                                @if($transaction->is_cancelled == 1)
                                    <x-action :url="route('transaction.active', $transaction)" icon="ri-check-line" label="Reactivate" tone="success" />
                                @elseif($transaction->is_disburse != 1)
                                    <x-action :url="route('transaction.cancel', $transaction)" icon="ri-forbid-line" label="Cancel sale" tone="danger" confirm="Cancel transaction {{ $transaction->transactionID }}?" />
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
{{ $transactions->links() }}
<div class="modal fade" id="transaction-modal" tabindex="-1" aria-labelledby="transaction-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="transaction-title" data-field="transactionID"></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <dl class="details">
                    @foreach(['invoice_no' => 'Invoice', 'location' => 'Location', 'store' => 'Store', 'customer' => 'Customer', 'mobile' => 'Mobile', 'address' => 'Address', 'amount' => 'Amount', 'charge' => 'Card charge', 'payable' => 'Final payable', 'card' => 'Card type', 'cardNo' => 'Card number', 'apprCode' => 'APPR code', 'dateTime' => 'Date and time', 'batch' => 'Batch'] as $field => $label)
                        <div><dt>{{ $label }}</dt><dd data-field="{{ $field }}"></dd></div>
                    @endforeach
                </dl>
            </div>
            <div class="modal-footer">
                <a href="#" class="btn btn-primary" data-field-href="invoiceUrl"><i class="ri-printer-line"></i> Open invoice</a>
            </div>
        </div>
    </div>
</div>
@endsection
