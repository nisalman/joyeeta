@extends('layouts.app')
@section('title', 'Users')
@section('actions')<a href="{{ route('user.create') }}" class="btn btn-primary"><i class="ri-add-line"></i> Create user</a>@endsection
@section('content')
<section class="card">
    <div class="card-body">
        <table class="table table-hover w-100" data-datatable>
            <thead><tr><th>Name</th><th>Mobile</th><th>Role</th><th>Status</th><th class="text-end" data-orderable="false">Action</th></tr></thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}<small>{{ $user->email }}</small></td>
                        <td>{{ $user->mobile }}</td>
                        <td>{{ \App\User::ROLES[$user->user_role_id] ?? $user->role_name }}</td>
                        <td>@if($user->isActive())<x-status tone="success" icon="ri-checkbox-circle-line">Active</x-status>@else<x-status tone="danger" icon="ri-close-circle-line">Inactive</x-status>@endif</td>
                        <td class="actions">
                            <a href="{{ route('user.edit', $user) }}" class="btn btn-sm btn-soft btn-soft-primary" title="Edit" aria-label="Edit"><i class="ri-pencil-line"></i></a>
                            @if(! $user->isActive())
                                <x-action :url="route('user.reactivated', $user)" icon="ri-check-line" label="Activate" tone="success" />
                            @elseif(! $user->is(Auth::user()))
                                <x-action :url="route('user.deactivated', $user)" icon="ri-forbid-line" label="Deactivate" tone="danger" confirm="Deactivate {{ $user->name }}? They will be signed out." />
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
