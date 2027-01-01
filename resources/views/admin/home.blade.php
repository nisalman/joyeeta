@extends('layouts.app')
@section('title', 'Dashboard')
@section('subtitle', Gate::allows('isSuperAdmin') ? 'All locations' : 'Your location')
@section('actions')
    <div class="segmented" role="group" aria-label="Period">
        @foreach($ranges as $range)
            <a href="{{ route('admin.home', ['days' => $range]) }}" class="{{ $range === $days ? 'active' : '' }}" @if($range === $days) aria-current="true" @endif>{{ $range }} days</a>
        @endforeach
    </div>
@endsection
@section('content')
    <div class="stats">
        <div class="stat">
            <span class="stat-icon"><i class="ri-money-dollar-circle-line"></i></span>
            <div class="stat-label">Sales, last {{ $days }} days</div>
            <div class="stat-value">{{ money($sales) }}</div>
            <div class="stat-note">
                @if($change === null)
                    No sales in the period before
                @else
                    <span class="{{ $change >= 0 ? 'up' : 'down' }}"><i class="{{ $change >= 0 ? 'ri-arrow-up-line' : 'ri-arrow-down-line' }}"></i>{{ number_format(abs($change), 1) }}%</span>
                    vs previous {{ $days }} days
                @endif
            </div>
        </div>
        <div class="stat">
            <span class="stat-icon"><i class="ri-exchange-dollar-line"></i></span>
            <div class="stat-label">Transactions, last {{ $days }} days</div>
            <div class="stat-value">{{ number_format($salesCount) }}</div>
            <div class="stat-note">Average {{ money($salesCount ? $sales / $salesCount : 0) }}</div>
        </div>
        <a class="stat" href="{{ route('transaction.index', ['status' => 'pending']) }}">
            <span class="stat-icon"><i class="ri-hand-coin-line"></i></span>
            <div class="stat-label">Waiting for payout</div>
            <div class="stat-value">{{ money($pending) }}</div>
            <div class="stat-note">{{ number_format($pendingCount) }} transactions, before commission</div>
        </a>
        <div class="stat">
            <span class="stat-icon"><i class="ri-store-2-line"></i></span>
            <div class="stat-label">Active stores</div>
            <div class="stat-value">{{ number_format($activeStores) }}</div>
            <div class="stat-note">In {{ $locationCount }} {{ Str::plural('location', $locationCount) }}</div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-8">
            <section class="card h-100">
                <header class="card-header">
                    <h2>Daily sales</h2>
                    <button type="button" class="btn btn-sm btn-light" data-chart-table aria-expanded="false" aria-controls="sales-table">Show table</button>
                </header>
                <div class="card-body">
                    <div class="chart" id="sales-chart" role="img" aria-label="Daily sales for the last {{ $days }} days, {{ money($sales) }} in total"></div>
                    <div class="chart-table" id="sales-table" hidden>
                        <table class="table table-sm mb-0">
                            <thead><tr><th>Date</th><th class="text-end">Transactions</th><th class="text-end">Sales</th></tr></thead>
                            <tbody>
                                @foreach($chart->reverse() as $day)
                                    <tr><td>{{ $day['date'] }}</td><td class="num">{{ $day['sales'] }}</td><td class="num">{{ money($day['total']) }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
        <div class="col-xl-4">
            <section class="card h-100">
                <header class="card-header"><h2>Top stores</h2></header>
                <div class="card-body">
                    @forelse($topStores as $store)
                        <div class="rank">
                            <div class="rank-text"><span>{{ $store->name }}</span><span class="num">{{ money($store->total) }}</span></div>
                            <div class="rank-bar"><span style="width: {{ max(1, round($store->total / $topStores->max('total') * 100, 1)) }}%"></span></div>
                        </div>
                    @empty
                        <x-empty icon="ri-store-2-line" title="No sales yet">Stores with sales in this period show up here.</x-empty>
                    @endforelse
                </div>
            </section>
        </div>
    </div>

    <section class="card">
        <header class="card-header">
            <h2>Recent transactions</h2>
            <a href="{{ route('transaction.index') }}" class="btn btn-sm btn-light">View all</a>
        </header>
        @if($recent->isEmpty())
            <x-empty icon="ri-exchange-dollar-line" title="No transactions yet"><a href="{{ route('transaction.create') }}">Create the first sale</a></x-empty>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Transaction</th><th>Store</th><th>Customer</th><th>Status</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                        @foreach($recent as $transaction)
                            <tr>
                                <td><a href="{{ route('transaction.invoice', $transaction) }}">{{ $transaction->transactionID }}</a><small>{{ $transaction->created_at?->format('d M Y') }}</small></td>
                                <td>{{ $transaction->store?->name }}</td>
                                <td>{{ $transaction->customer?->name }}</td>
                                <td><x-transaction-status :transaction="$transaction" /></td>
                                <td class="num">{{ money($transaction->amount()) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
@push('scripts')
    <script>salesChart(document.getElementById('sales-chart'), @json($chart));</script>
@endpush
