@props(['transaction'])
@if($transaction->is_cancelled == 1)
    <x-status tone="danger" icon="ri-close-circle-line">Cancelled</x-status>
@elseif($transaction->is_disburse == 1)
    <x-status tone="success" icon="ri-checkbox-circle-line">Disbursed</x-status>
@elseif($transaction->batch_id)
    <x-status tone="info" icon="ri-stack-line">In batch</x-status>
@else
    <x-status tone="warning" icon="ri-time-line">Pending</x-status>
@endif
