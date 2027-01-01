<header class="app-topbar">
    <button type="button" class="btn btn-topbar" data-sidebar-toggle aria-label="Toggle menu">
        <i class="ri-menu-2-line"></i>
    </button>
    <form action="{{ route('transaction.index') }}" class="app-search" role="search">
        <i class="ri-search-line"></i>
        <input type="search" name="q" class="form-control" placeholder="Search transaction, invoice or customer" aria-label="Search transactions">
    </form>
    <a href="{{ route('transaction.create') }}" class="btn btn-primary ms-auto">
        <i class="ri-add-line"></i> <span class="d-none d-sm-inline">New sale</span>
    </a>
    <button type="button" class="btn btn-topbar" data-theme-toggle aria-label="Toggle dark mode">
        <i class="ri-moon-line theme-light"></i><i class="ri-sun-line theme-dark"></i>
    </button>
    <div class="dropdown">
        <button type="button" class="app-user" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="app-avatar">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
            <span class="d-none d-md-block">
                <span class="d-block fw-semibold">{{ Auth::user()->name }}</span>
                <small>{{ \App\User::ROLES[Auth::user()->user_role_id] ?? '' }}</small>
            </span>
            <i class="ri-arrow-down-s-line d-none d-md-block"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item"><i class="ri-logout-box-r-line me-2"></i>Log out</button>
                </form>
            </li>
        </ul>
    </div>
</header>
