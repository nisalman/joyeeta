@extends('layouts.app')
@section('title', 'ekShop commission')
@section('subtitle', 'Total '.money($commissions->sum('amount')))
@section('content')
<section class="card">
    <div class="card-body">
        <table class="table table-hover w-100" data-datatable>
            <thead><tr><th>Batch</th><th>Paid out on</th><th class="text-end">Commission</th></tr></thead>
            <tbody>
                @foreach($commissions as $commission)
                    <tr>
                        <td><a href="{{ route('disbursement.batchDetail', $commission->batch_id) }}">{{ $commission->batch_id }}</a></td>
                        <td data-order="{{ $commission->created_at?->timestamp }}">{{ $commission->created_at?->format('d M Y') }}</td>
                        <td class="num" data-order="{{ $commission->amount }}">{{ money($commission->amount) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
