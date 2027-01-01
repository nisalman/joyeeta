@php($icons = ['success' => 'ri-checkbox-circle-line text-success', 'error' => 'ri-close-circle-line text-danger', 'warning' => 'ri-alert-line text-warning', 'info' => 'ri-information-line text-info'])
<div class="toast-container position-fixed top-0 end-0 p-3">
    @foreach(toastr()->pull() as $toast)
        <div class="toast toast-{{ $toast['type'] }}" data-toast="{{ $toast['type'] }}" data-message="{{ $toast['message'] }}"
             role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="6000">
            <div class="toast-body d-flex align-items-start gap-2">
                <i class="{{ $icons[$toast['type']] }} fs-5 lh-1"></i>
                <div class="flex-grow-1">
                    @if($toast['title'] !== '')
                        <strong class="d-block">{{ $toast['title'] }}</strong>
                    @endif
                    {{ $toast['message'] }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    @endforeach
</div>
