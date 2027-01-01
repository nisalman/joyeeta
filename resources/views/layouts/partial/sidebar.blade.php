@php
    $super = Gate::allows('isSuperAdmin');
    $menu = array_filter([
        'Overview' => [
            ['Dashboard', 'ri-dashboard-line', 'admin.home', ['admin/dashboard'], true],
        ],
        'Sales' => [
            ['New sale', 'ri-add-circle-line', 'transaction.create', ['admin/transaction/create'], true],
            ['Transactions', 'ri-exchange-dollar-line', 'transaction.index', ['admin/transaction', 'admin/transaction/*/invoice'], true],
        ],
        'Payout' => [
            ['Create batch', 'ri-stack-line', 'disbursement.create', ['admin/disbursement/create'], $super],
            ['Batches to pay', 'ri-hand-coin-line', 'disbursement.batchList', ['admin/disbursements/*'], $super],
            ['Payout history', 'ri-history-line', 'disbursement.index', ['admin/disbursement'], $super],
            ['ekShop commission', 'ri-file-chart-line', 'report.index', ['admin/report'], $super],
        ],
        'Manage' => [
            ['Stores', 'ri-store-2-line', 'store.index', ['admin/store*'], Gate::allows('manageStores')],
            ['Locations', 'ri-map-pin-line', 'location.index', ['admin/location*'], $super],
            ['Users', 'ri-group-line', 'user.index', ['admin/user*'], $super],
        ],
        'Settings' => [
            ['Card charges', 'ri-bank-card-line', 'card.index', ['admin/card'], $super],
            ['Rates', 'ri-percent-line', 'setting.index', ['admin/setting'], $super],
            ['Activity log', 'ri-file-list-3-line', 'logActivity', ['admin/logActivity'], $super],
        ],
    ], fn ($items) => in_array(true, array_column($items, 4), true));
@endphp
<aside class="app-sidebar" id="app-sidebar">
    <a href="{{ route('admin.home') }}" class="app-brand">
        <img src="{{ asset('theme/img/joyeeta_foundation.jpg') }}" height="38" width="38" alt="">
        <span>Joyeeta POS</span>
    </a>
    <nav class="app-menu" aria-label="Main">
        @foreach($menu as $section => $items)
            <p class="app-menu-title">{{ $section }}</p>
            @foreach($items as [$label, $icon, $route, $patterns, $visible])
                @continue(! $visible)
                @php($active = Request::is(...$patterns))
                <a href="{{ route($route) }}" class="menu-link {{ $active ? 'active' : '' }}" @if($active) aria-current="page" @endif>
                    <i class="{{ $icon }}"></i> {{ $label }}
                </a>
            @endforeach
        @endforeach
    </nav>
    <div class="app-partners">
        <img src="{{ asset('theme/img/a2i.png') }}" height="34" alt="a2i">
        <img src="{{ asset('theme/img/ekshop.jpg') }}" height="26" alt="ekShop">
        <img src="{{ asset('theme/img/joyeeta_foundation.jpg') }}" height="34" alt="Joyeeta Foundation">
    </div>
</aside>
<div class="app-overlay" data-sidebar-toggle></div>
