@extends('layouts.app')
@section('title', 'Payout history')
@section('content')
<section class="card">
    <div class="card-body">
        <table class="table table-hover w-100" data-datatable>
            <thead><tr><th>Batch</th><th>Store</th><th>Date</th><th class="text-end">Total</th><th class="text-end">Commission</th><th class="text-end">Paid</th><th data-orderable="false">Proof</th></tr></thead>
            <tbody>
                @foreach($disbursements as $disbursement)
                    @php($paid = $disbursement->net_payable - $disbursement->commission_amount)
                    <tr>
                        <td><a href="{{ route('disbursement.batchDetail', $disbursement->disburse_id) }}">{{ $disbursement->disburse_id }}</a><small>{{ $disbursement->comment }}</small></td>
                        <td>{{ $disbursement->store?->name }}</td>
                        <td data-order="{{ $disbursement->created_at?->timestamp }}">{{ $disbursement->created_at?->format('d M Y') }}</td>
                        <td class="num" data-order="{{ $disbursement->net_payable }}">{{ money($disbursement->net_payable) }}</td>
                        <td class="num" data-order="{{ $disbursement->commission_amount }}">{{ money($disbursement->commission_amount) }}</td>
                        <td class="num fw-semibold" data-order="{{ $paid }}">{{ money($paid) }}</td>
                        <td>@if($disbursement->image)<a href="{{ asset('uploads/'.$disbursement->image) }}" target="_blank" rel="noopener"><img src="{{ asset('uploads/'.$disbursement->image) }}" class="proof" alt="Payment proof for {{ $disbursement->disburse_id }}"></a>@else<span class="text-body-secondary">None</span>@endif</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
