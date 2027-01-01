@php($isAdmin = Auth::check() && Request::is('admin*'))
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') | @endif Joyeeta POS</title>
    @include('layouts.partial.head')
    @stack('css')
</head>
<body>
@if($isAdmin)
    <a href="#content" class="skip-link">Skip to content</a>
    @include('layouts.partial.sidebar')
    <div class="app-main">
        @include('layouts.partial.header')
        <main class="app-content" id="content">
            <div class="page-head">
                <div>
                    <h1>@yield('title')</h1>
                    @hasSection('subtitle')<p>@yield('subtitle')</p>@endif
                </div>
                <div class="page-actions">@yield('actions')</div>
            </div>
            @yield('content')
        </main>
        @include('layouts.partial.footer')
    </div>
    @include('layouts.partial.confirm')
@else
    <main class="py-5">
        @yield('content')
    </main>
@endif
@include('layouts.partial.validationMessage')
@include('layouts.partial.toasts')
<script src="{{ asset('theme/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('theme/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('theme/vendor/datatables/dataTables.min.js') }}"></script>
<script src="{{ asset('theme/vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('theme/js/theme.js') }}?v={{ filemtime(public_path('theme/js/theme.js')) }}"></script>
@stack('scripts')
</body>
</html>
