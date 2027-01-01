@extends('layouts.app')
@section('title', 'Batch '.$batch)
@section('subtitle', $transactions->first()->store?->name.', '.$transactions->first()->store?->location?->name)
@section('content')
<section class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Transaction</th><th>Customer</th><th>Date</th><th>Status</th><th class="text-end">Amount</th></tr></thead>
            <tbody>
                @foreach($transactions as $transaction)
                    <tr>
                        <td><a href="{{ route('transaction.invoice', $transaction) }}">{{ $transaction->transactionID }}</a></td>
                        <td>{{ $transaction->customer?->name }}</td>
                        <td>{{ $transaction->created_at?->format('d M Y') }}</td>
                        <td><x-transaction-status :transaction="$transaction" /></td>
                        <td class="num">{{ money($transaction->final_payable) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot><tr><th colspan="4">Total</th><th class="num">{{ money($transactions->where('is_cancelled', '!=', 1)->sum('final_payable')) }}</th></tr></tfoot>
        </table>
    </div>
</section>
@endsection
