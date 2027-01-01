@extends('layouts.app')
@section('title', 'Stores')
@section('actions')<a href="{{ route('store.create') }}" class="btn btn-primary"><i class="ri-add-line"></i> Create store</a>@endsection
@section('content')
<section class="card">
    <div class="card-body">
        <table class="table table-hover w-100" data-datatable>
            <thead><tr><th>Store</th><th>Location</th><th>Contact</th><th>Payout account</th><th>Status</th><th class="text-end" data-orderable="false">Action</th></tr></thead>
            <tbody>
                @foreach($stores as $store)
                    <tr>
                        <td>{{ $store->name }}<small>{{ $store->location?->prefix }}-{{ $store->number }}</small></td>
                        <td>{{ $store->location?->name }}</td>
                        <td>{{ $store->contact_name }}<small>{{ $store->contact_number }}</small></td>
                        <td>{{ $store->bank_mfs_name }} ({{ paymentName($store->payment_method) }})<small>{{ $store->account_number }}</small></td>
                        <td>@if($store->is_active == 1)<x-status tone="success" icon="ri-checkbox-circle-line">Active</x-status>@else<x-status tone="danger" icon="ri-close-circle-line">Inactive</x-status>@endif</td>
                        <td class="actions">
                            <a href="{{ route('store.edit', $store) }}" class="btn btn-sm btn-soft btn-soft-primary" title="Edit" aria-label="Edit"><i class="ri-pencil-line"></i></a>
                            @if($store->is_active == 1)
                                <x-action :url="route('store.deactivate', $store)" icon="ri-forbid-line" label="Deactivate" tone="danger" confirm="Deactivate {{ $store->name }}?" />
                            @else
                                <x-action :url="route('store.active', $store)" icon="ri-check-line" label="Activate" tone="success" />
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
