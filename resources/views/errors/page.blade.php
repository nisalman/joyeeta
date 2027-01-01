<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Joyeeta POS</title>
    @include('layouts.partial.head')
</head>
<body class="error-page">
<main>
    <p class="error-code">{{ $code }}</p>
    <h1>{{ $title }}</h1>
    <p class="text-body-secondary">{{ $detail }}</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Go to dashboard</a>
</main>
</body>
</html>
