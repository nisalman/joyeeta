@extends('layouts.app')
@section('title', 'Activity log')
@section('content')
<section class="card">
    <div class="card-body">
        <table class="table table-hover w-100" data-datatable>
            <thead><tr><th>Activity</th><th>User</th><th>IP</th><th>Browser</th><th>Time</th></tr></thead>
            <tbody>
                @foreach($logs as $log)
                    <tr>
                        <td>{{ $log->subject }}<small class="text-break">{{ $log->url }}</small></td>
                        <td>{{ $log->user_name }}</td>
                        <td>{{ $log->ip }}</td>
                        <td><small class="text-break">{{ $log->agent }}</small></td>
                        <td data-order="{{ $log->created_at?->timestamp }}">{{ $log->created_at?->format('d M Y, h:i:s A') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
