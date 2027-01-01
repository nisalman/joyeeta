@extends('layouts.app')
@section('title', 'Batches to pay')
@section('actions')<a href="{{ route('disbursement.create') }}" class="btn btn-primary"><i class="ri-add-line"></i> Create batch</a>@endsection
@section('content')
<section class="card">
    @if($batches->isEmpty())
        <x-empty icon="ri-stack-line" title="No batch is waiting"><a href="{{ route('disbursement.create') }}">Create a batch</a> from unpaid sales.</x-empty>
    @else
        <div class="card-body">
            <table class="table table-hover w-100" data-datatable>
                <thead><tr><th>Batch</th><th>Store</th><th>Period</th><th class="text-end">Total</th><th class="text-end">Commission</th><th class="text-end">To pay</th><th class="text-end" data-orderable="false">Action</th></tr></thead>
                <tbody>
                    @foreach($batches as $id => $batch)
                        <tr>
                            <td><a href="{{ route('disbursement.batchDetail', $id) }}">{{ $id }}</a><small>{{ $batch['count'] }} {{ Str::plural('sale', $batch['count']) }}</small></td>
                            <td>{{ $batch['store']?->name }}<small>{{ $batch['store']?->location?->name }}</small></td>
                            <td data-order="{{ $batch['from']?->timestamp }}">{{ $batch['from']?->format('d M') }} to {{ $batch['to']?->format('d M Y') }}</td>
                            <td class="num" data-order="{{ $batch['total'] }}">{{ money($batch['total']) }}</td>
                            <td class="num" data-order="{{ $batch['commission'] }}">{{ money($batch['commission']) }}</td>
                            <td class="num fw-semibold" data-order="{{ $batch['payable'] }}">{{ money($batch['payable']) }}</td>
                            <td class="actions">
                                <a href="{{ route('disbursement.payment', $id) }}" class="btn btn-sm btn-primary">Disburse</a>
                                <x-action :url="route('batch.delete', $id)" method="DELETE" icon="ri-delete-bin-line" label="Delete batch" tone="danger" confirm="Delete batch {{ $id }}? Its sales go back to unpaid." />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
