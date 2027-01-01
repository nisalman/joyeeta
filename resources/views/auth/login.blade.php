<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in | Joyeeta POS</title>
    @include('layouts.partial.head')
</head>
<body class="auth-page">
<aside class="auth-brand">
    <img src="{{ asset('theme/img/joyeeta_foundation.jpg') }}" alt="Joyeeta Foundation">
    <p>Sales and payouts for women entrepreneurs</p>
</aside>
<main>
    <div class="auth-form">
        <h1>Sign in to Joyeeta POS</h1>
        @if(session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="row g-3">
                <x-field name="email" type="email" label="Email" col="col-12" autocomplete="username" autofocus />
                <x-field name="password" type="password" label="Password" col="col-12" autocomplete="current-password" />
                <div class="col-12">
                    <button class="btn btn-primary btn-lg w-100">Sign in</button>
                </div>
            </div>
        </form>
        <p class="auth-foot">Developed by <a href="https://ekshop.gov.bd">ekShop</a></p>
    </div>
</main>
</body>
</html>
