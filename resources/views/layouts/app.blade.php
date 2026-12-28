@php
    $storeName    = \App\Models\StoreSetting::getValue('store_name', 'ZARVAN');
    $shippingFee  = (float) \App\Models\StoreSetting::getValue('shipping_fee', 250);
    $freeOver     = (float) \App\Models\StoreSetting::getValue('free_shipping_over', 500);
    $contactEmail = \App\Models\StoreSetting::getValue('contact_email', 'support@zarvan.com');
    $contactPhone = \App\Models\StoreSetting::getValue('contact_phone', '555-0100');
    $storeAddress = \App\Models\StoreSetting::getValue('address');
    $navCategories = \App\Models\Category::active()->root()->with(['children' => fn ($q) => $q->active()])->orderBy('name')->take(8)->get();
    $cartItems = session('cart', []);
    $cartCount = array_sum(array_map(fn ($i) => (int) ($i['quantity'] ?? 0), $cartItems));
    $cartSubtotal = array_sum(array_map(fn ($i) => (float) ($i['sale_price'] ?? $i['price'] ?? 0) * (int) ($i['quantity'] ?? 0), $cartItems));
    $showErrorSummary = $errors->any() && ! request()->routeIs('checkout', 'checkout.store', 'login', 'register');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title.' — ' : '' }}{{ $storeName }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/store/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/store.css') }}?v={{ @filemtime(public_path('css/store.css')) }}" rel="stylesheet">
    <link href="{{ asset('css/techo-store.css') }}?v={{ @filemtime(public_path('css/techo-store.css')) }}" rel="stylesheet">
    @if(request()->routeIs('home'))
        <link href="{{ asset('css/techo-hero.css') }}?v={{ @filemtime(public_path('css/techo-hero.css')) }}" rel="stylesheet">
    @endif
</head>
<body>
    <a href="#main" class="visually-hidden-focusable position-absolute top-0 start-0 p-2 bg-white">Skip to content</a>

    {{-- Tier 1: Top Utility Bar --}}
    <div class="top-utility">
        <div class="container d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                @if($shippingFee > 0 && $freeOver > 0)
                    <span>Free shipping on orders over <strong>SAR {{ number_format($freeOver, 0) }}</strong> <span class="d-none d-md-inline">&middot; Flat rate SAR {{ number_format($shippingFee, 0) }}</span></span>
                @else
                    <span>Express Nationwide Delivery &middot; Cash on Delivery</span>
                @endif
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="badge-pkr d-none sm-inline d-sm-inline">SAR</span>
                <a href="{{ auth()->check() ? route('account.orders') : route('login') }}" class="d-none d-sm-inline">Track Order</a>
                @if($contactEmail)
                    <a href="mailto:{{ $contactEmail }}" class="d-none d-md-inline">Help</a>
                @endif
                <div class="lang-switch notranslate" role="group" aria-label="Language" translate="no">
                    <button type="button" class="active" data-gt-lang="en">EN</button>
                    <span aria-hidden="true">/</span>
                    <button type="button" data-gt-lang="ar">AR</button>
                </div>
                <div id="google_translate_element" class="visually-hidden" aria-hidden="true"></div>
            </div>
        </div>
    </div>

    {{-- Tier 2: Main Header with Wide Pill Search --}}
    <header class="mega-header">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2">
                    <button class="icon-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu" aria-label="Open menu">
                        <i class="bi bi-list"></i>
                    </button>
                    <a class="wordmark d-inline-flex align-items-center" href="{{ route('home') }}">
                        <img src="{{ asset('images/store/logo.png') }}" alt="{{ $storeName }}" class="brand-logo">
                    </a>
                </div>

                <form action="{{ route('shop') }}" method="GET" class="pill-search d-none d-lg-flex" role="search">
                    <select name="category" aria-label="Filter category">
                        <option value="">All Categories</option>
                        @foreach($navCategories as $navCat)
                            <option value="{{ $navCat->slug }}" @selected(request('category') === $navCat->slug)>{{ $navCat->name }}</option>
                        @endforeach
                    </select>
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Search electronics, apparel, home &amp; essentials..." aria-label="Search products">
                    <button type="submit"><i class="bi bi-search me-1"></i>Search</button>
                </form>

                <div class="d-flex align-items-center gap-1">
                    <div class="dropdown">
                        <button class="header-util-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account">
                            <i class="bi bi-person"></i>
                            <span class="d-none d-xl-inline text-start lh-1">
                                <small class="d-block text-muted" style="font-size:10px">{{ auth()->check() ? 'Account' : 'Sign in' }}</small>
                                <strong class="d-block" style="font-size:12.5px">{{ auth()->check() ? \Illuminate\Support\Str::before(auth()->user()->name, ' ') : 'My Account' }}</strong>
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @auth
                                <li><h6 class="dropdown-header">{{ auth()->user()->name }}</h6></li>
                                <li><a class="dropdown-item" href="{{ route('account.orders') }}">My orders</a></li>
                                @if(auth()->user()->isAdmin())
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Store admin</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item" type="submit">Sign out</button>
                                    </form>
                                </li>
                            @else
                                <li><a class="dropdown-item" href="{{ route('login') }}">Sign in</a></li>
                                <li><a class="dropdown-item" href="{{ route('register') }}">Create account</a></li>
                            @endauth
                        </ul>
                    </div>

                    <a href="{{ route('shop') }}" class="header-util-btn d-none d-sm-inline-flex" aria-label="Wishlist" title="Wishlist">
                        <i class="bi bi-heart"></i>
                        <span class="util-badge" id="wishlistCount">0</span>
                    </a>

                    <button class="header-util-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#cartDrawer" aria-controls="cartDrawer" aria-label="Open cart">
                        <i class="bi bi-bag"></i>
                        <span class="util-badge">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
                        <span class="d-none d-xl-inline text-start lh-1">
                            <small class="d-block text-muted" style="font-size:10px">Your Cart</small>
                            <strong class="d-block num" style="font-size:12.5px">SAR {{ number_format($cartSubtotal, 0) }}</strong>
                        </span>
                    </button>
                </div>
            </div>

            <form action="{{ route('shop') }}" method="GET" class="pill-search d-flex d-lg-none mt-2" role="search">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search products..." aria-label="Search products">
                <button type="submit" aria-label="Search"><i class="bi bi-search"></i></button>
            </form>
        </div>
    </header>

    {{-- Tier 3: Mega-Menu Navigation Bar --}}
    <nav class="mega-navbar d-none d-lg-block" aria-label="Primary">
        <div class="container">
            <div class="mega-navbar-inner">
                <div class="dropdown">
                    <button class="all-cats-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span><i class="bi bi-grid-fill me-2"></i>All Categories</span>
                    </button>
                    <ul class="dropdown-menu w-100">
                        <li><a class="dropdown-item fw-semibold" href="{{ route('shop') }}">Shop All Products</a></li>
                        <li><hr class="dropdown-divider"></li>
                        @foreach($navCategories as $navCat)
                            <li>
                                <a class="dropdown-item d-flex justify-content-between align-items-center" href="{{ route('category', $navCat->slug) }}">
                                    <span>{{ $navCat->name }}</span>
                                    <i class="bi bi-chevron-right small text-muted"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <ul class="mega-nav-links">
                    <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                    <li><a href="{{ route('shop') }}" class="{{ request()->routeIs('shop') ? 'active' : '' }}">Shop</a></li>
                    <li><a href="{{ route('category', 'electronics') }}">Electronics</a></li>
                    <li><a href="{{ route('home') }}#flash-deals">Deals</a></li>
                    @if($contactEmail)
                        <li><a href="mailto:{{ $contactEmail }}">Contact Us</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    {{-- Slide-Over Mini Cart Drawer --}}
    <div class="offcanvas offcanvas-end cart-drawer" tabindex="-1" id="cartDrawer" aria-labelledby="cartDrawerLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="cartDrawerLabel">Shopping Cart <span class="num text-muted">({{ $cartCount }})</span></h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            @if(empty($cartItems))
                <div class="empty-state my-auto py-5">
                    <i class="bi bi-bag"></i>
                    <h2>Your cart is empty</h2>
                    <p>Browse our catalog and add items to your cart.</p>
                    <a href="{{ route('shop') }}" class="btn btn-primary mt-2">Shop Now</a>
                </div>
            @else
                <div class="drawer-items flex-grow-1 overflow-auto">
                    @foreach($cartItems as $key => $item)
                        @php $unit = $item['sale_price'] ?? $item['price']; @endphp
                        <div class="drawer-item">
                            <a href="{{ isset($item['slug']) ? route('product', $item['slug']) : '#' }}" class="drawer-thumb">
                                @include('storefront.partials.media', ['path' => $item['thumbnail'] ?? null, 'alt' => $item['name']])
                            </a>
                            <div class="drawer-info">
                                <a href="{{ isset($item['slug']) ? route('product', $item['slug']) : '#' }}" class="drawer-name">{{ $item['name'] }}</a>
                                @if(! empty($item['options']))
                                    <div class="drawer-opts">{{ collect($item['options'])->filter()->map(fn($v) => is_array($v) ? implode(', ', $v) : $v)->implode(' / ') }}</div>
                                @endif
                                <div class="drawer-meta">
                                    <span class="num">Qty {{ $item['quantity'] }}</span>
                                    <span class="num fw-semibold">SAR {{ number_format($unit * $item['quantity'], 0) }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="drawer-foot">
                    @if($shippingFee > 0 && $freeOver > 0)
                        @php
                            $shipPct = min(100, round(($cartSubtotal / $freeOver) * 100));
                            $shipLeft = max(0, $freeOver - $cartSubtotal);
                        @endphp
                        <div class="p-2 mb-3 rounded border bg-light small">
                            <div class="mb-1">
                                @if($shipLeft > 0)
                                    Add <strong>SAR {{ number_format($shipLeft, 0) }}</strong> more for free shipping
                                @else
                                    <strong>Free shipping unlocked!</strong>
                                @endif
                            </div>
                            <div class="progress" style="height: 5px;">
                                <div class="progress-bar bg-primary" style="width: {{ $shipPct }}%"></div>
                            </div>
                        </div>
                    @endif
                    <div class="drawer-sub">
                        <span>Subtotal</span>
                        <span class="num fw-bold">SAR {{ number_format($cartSubtotal, 0) }}</span>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('checkout') }}" class="btn btn-primary py-2">@auth Checkout @else Sign in to Checkout @endauth</a>
                        <a href="{{ route('cart') }}" class="btn btn-outline-secondary">View Cart</a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Mobile menu --}}
    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
        <div class="offcanvas-header">
            <img src="{{ asset('images/store/logo.png') }}" alt="{{ $storeName }}" class="brand-logo brand-logo--sm" id="mobileMenuLabel">
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="mobile-nav">
                <li><a href="{{ route('home') }}">Home <i class="bi bi-chevron-right small"></i></a></li>
                <li><a href="{{ route('shop') }}">Shop All <i class="bi bi-chevron-right small"></i></a></li>
                @foreach($navCategories as $navCat)
                    <li><a href="{{ route('category', $navCat->slug) }}">{{ $navCat->name }} <i class="bi bi-chevron-right small"></i></a></li>
                @endforeach
                <li><a href="{{ route('cart') }}">Cart <span class="text-muted small num">{{ $cartCount }}</span></a></li>
                @auth
                    <li><a href="{{ route('account.orders') }}">My orders <i class="bi bi-chevron-right small"></i></a></li>
                    @if(auth()->user()->isAdmin())
                        <li><a href="{{ route('admin.dashboard') }}">Store admin <i class="bi bi-chevron-right small"></i></a></li>
                    @endif
                @else
                    <li><a href="{{ route('login') }}">Sign in <i class="bi bi-chevron-right small"></i></a></li>
                @endauth
            </ul>
        </div>
    </div>

    @if(session('success') || session('error') || $showErrorSummary)
        <div class="container flash-wrap">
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
            @if($showErrorSummary)
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    @foreach($errors->all() as $message)
                        <div>{{ $message }}</div>
                    @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
    @endif

    <main id="main">
        {{ $slot }}
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-12 col-lg-4">
                    <a class="footer-logo-wrap" href="{{ route('home') }}">
                        <img src="{{ asset('images/store/logo.png') }}" alt="{{ $storeName }}" class="brand-logo brand-logo--sm">
                    </a>
                    @if($storeAddress)
                        <p class="mt-3 mb-0" style="max-width: 280px;">{{ $storeAddress }}</p>
                    @endif
                    <div class="d-flex gap-2 mt-3">
                        <span class="badge bg-secondary">Cash on Delivery</span>
                        <span class="badge bg-secondary">Bank Transfer</span>
                        <span class="badge bg-secondary">SAR</span>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <h6>Shop</h6>
                    <ul>
                        <li><a href="{{ route('shop') }}">All products</a></li>
                        @foreach($navCategories->take(4) as $navCat)
                            <li><a href="{{ route('category', $navCat->slug) }}">{{ $navCat->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <h6>Account</h6>
                    <ul>
                        @auth
                            <li><a href="{{ route('account.orders') }}">Order history</a></li>
                        @else
                            <li><a href="{{ route('login') }}">Sign in</a></li>
                            <li><a href="{{ route('register') }}">Create account</a></li>
                        @endauth
                        <li><a href="{{ route('cart') }}">Cart</a></li>
                        <li><a href="{{ route('checkout') }}">Checkout</a></li>
                    </ul>
                </div>
                <div class="col-12 col-md-4 col-lg-3">
                    <h6>Newsletter</h6>
                    <p class="small mb-3">Get flash deal alerts and new arrival updates.</p>
                    <form class="footer-newsletter" data-newsletter-form>
                        <input type="email" placeholder="Email address" aria-label="Email address" required>
                        <button type="submit" aria-label="Subscribe"><i class="bi bi-arrow-right"></i></button>
                    </form>
                    <div class="footer-newsletter-msg small mt-2" aria-live="polite"></div>
                    <ul class="mt-3">
                        @if($contactEmail)<li><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></li>@endif
                        @if($contactPhone)<li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhone) }}">{{ $contactPhone }}</a></li>@endif
                    </ul>
                </div>
            </div>
            <div class="footer-base">
                <span>&copy; {{ date('Y') }} {{ $storeName }}</span>
                <span>Cash on delivery & Bank Transfer. Shiping Available Across over All Saudi Arabia</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="{{ asset('js/store.js') }}?v={{ @filemtime(public_path('js/store.js')) }}"></script>
    @if(request()->routeIs('home'))
        <script src="{{ asset('js/techo-hero.js') }}?v={{ @filemtime(public_path('js/techo-hero.js')) }}"></script>
    @endif
    <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    @stack('scripts')
</body>
</html>
