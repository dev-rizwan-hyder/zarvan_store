@php
    $storeName = \App\Models\StoreSetting::getValue('store_name', 'ZARVAN');
    $pendingCount = \App\Models\Order::where('order_status', 'pending')->count();
    $user = auth()->user();
    $initials = collect(explode(' ', trim($user->name ?? '')))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
    $nav = [
        ['route' => 'admin.dashboard',        'match' => 'admin.dashboard',    'icon' => 'bi-house',        'label' => 'Dashboard'],
        ['route' => 'admin.orders.index',     'match' => 'admin.orders.*',     'icon' => 'bi-receipt',      'label' => 'Orders', 'badge' => $pendingCount],
        ['route' => 'admin.products.index',   'match' => 'admin.products.*',   'icon' => 'bi-box',          'label' => 'Products'],
        ['route' => 'admin.categories.index', 'match' => 'admin.categories.*', 'icon' => 'bi-folder2',      'label' => 'Categories'],
        ['route' => 'admin.coupons.index',    'match' => 'admin.coupons.*',    'icon' => 'bi-ticket-perforated', 'label' => 'Coupons'],
        ['route' => 'admin.customers.index',  'match' => 'admin.customers.*',  'icon' => 'bi-people',       'label' => 'Customers'],
    ];
    $section = collect($nav)->first(fn ($n) => request()->routeIs($n['match']))['label']
        ?? (request()->routeIs('admin.settings.*') ? 'Settings' : 'Admin');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? $section }} · {{ $storeName }} Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('images/store/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/store.css') }}?v={{ @filemtime(public_path('css/store.css')) }}" rel="stylesheet">
</head>
<body class="admin-body">
    <aside class="admin-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="adminSidebar" aria-label="Admin navigation">
        <div class="admin-brand">
            <span class="mark">{{ mb_strtoupper(mb_substr($storeName, 0, 1)) }}</span>
            <span class="name">{{ $storeName }}<small>Admin</small></span>
            <button type="button" class="btn-close ms-auto d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <nav class="admin-nav">
                @foreach($nav as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route']) }}" class="{{ $active ? 'active' : '' }}" @if($active) aria-current="page" @endif>
                        <i class="bi {{ $item['icon'] }}"></i>
                        <span class="flex-grow-1">{{ $item['label'] }}</span>
                        @if(! empty($item['badge']))
                            <span class="num small {{ $active ? '' : 'text-muted' }}">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endforeach

                <div class="group-label">Store</div>
                <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i><span>Settings</span>
                </a>
            </nav>
            <div class="admin-side-foot">
                <a href="{{ route('home') }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i>View storefront</a>
            </div>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button class="icon-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Open navigation">
                <i class="bi bi-list"></i>
            </button>
            <div class="crumbs">Admin <span class="mx-1">/</span> <strong>{{ $section }}</strong></div>

            <div class="admin-user dropdown">
                <button class="btn btn-sm d-flex align-items-center gap-2 border-0 px-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="avatar">{{ $initials ?: 'A' }}</span>
                    <span class="d-none d-sm-inline text-start lh-sm">
                        <span class="d-block fw-medium">{{ $user->name }}</span>
                    </span>
                    <i class="bi bi-chevron-down small text-muted"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><h6 class="dropdown-header">{{ $user->email }}</h6></li>
                    <li><a class="dropdown-item" href="{{ route('admin.settings.index') }}">Store settings</a></li>
                    <li><a class="dropdown-item" href="{{ route('home') }}">View storefront</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item" type="submit">Sign out</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <main class="admin-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show alert-flash" role="status">
                    <i class="bi bi-check2 me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong class="d-block mb-1">Please fix the following:</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/store.js') }}?v={{ @filemtime(public_path('js/store.js')) }}"></script>
    @stack('scripts')
</body>
</html>
