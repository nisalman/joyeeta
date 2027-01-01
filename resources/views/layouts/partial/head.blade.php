<link rel="icon" href="{{ asset('favicon.ico') }}">
<link rel="stylesheet" href="{{ asset('theme/vendor/bootstrap/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('theme/vendor/datatables/dataTables.bootstrap5.min.css') }}">
<link rel="stylesheet" href="{{ asset('theme/vendor/remixicon/remixicon.css') }}">
<link rel="stylesheet" href="{{ asset('theme/css/theme.css') }}?v={{ filemtime(public_path('theme/css/theme.css')) }}">
<script>
    // Applied before the first paint so the page does not flash
    (function (root) {
        if (localStorage.getItem('theme') === 'dark') root.setAttribute('data-bs-theme', 'dark');
        if (localStorage.getItem('sidebar-hidden')) root.classList.add('sidebar-hidden');
    })(document.documentElement);
</script>
