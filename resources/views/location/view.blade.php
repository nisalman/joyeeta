@extends('layouts.app')
@section('title', 'Locations')
@section('actions')<a href="{{ route('location.create') }}" class="btn btn-primary"><i class="ri-add-line"></i> Create location</a>@endsection
@section('content')
<section class="card">
    <div class="card-body">
        <table class="table table-hover w-100" data-datatable>
            <thead><tr><th>Location</th><th>Prefix</th><th>Contact</th><th>Admin</th><th>Operator</th><th class="text-end">Stores</th><th class="text-end" data-orderable="false">Action</th></tr></thead>
            <tbody>
                @foreach($locations as $location)
                    <tr>
                        <td>{{ $location->name }}<small>{{ $location->address }}</small></td>
                        <td>{{ $location->prefix }}</td>
                        <td>{{ $location->contact_person }}<small>{{ $location->contact_number }}</small></td>
                        <td>{{ $location->admin?->name ?? 'Not assigned' }}</td>
                        <td>{{ $location->operator?->name ?? 'Not assigned' }}</td>
                        <td class="num">{{ $location->store_count }}</td>
                        <td class="actions"><a href="{{ route('location.edit', $location) }}" class="btn btn-sm btn-soft btn-soft-primary" title="Edit" aria-label="Edit"><i class="ri-pencil-line"></i></a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
