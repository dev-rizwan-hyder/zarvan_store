@php
    $storeName    = \App\Models\StoreSetting::getValue('store_name', 'ZARVAN');
    $shippingFee  = (float) \App\Models\StoreSetting::getValue('shipping_fee', 0);
    $freeOver     = (float) \App\Models\StoreSetting::getValue('free_shipping_over', 5000);
    $contactEmail = \App\Models\StoreSetting::getValue('contact_email');
    $contactPhone = \App\Models\StoreSetting::getValue('contact_phone');
    $storeAddress = \App\Models\StoreSetting::getValue('address');
    $navCategories = \App\Models\Category::active()->root()->orderBy('name')->take(5)->get();
    $cartItems = session('cart', []);
    $cartCount = array_sum(array_map(fn ($i) => (int) ($i['quantity'] ?? 0), $cartItems));
    $cartSubtotal = array_sum(array_map(fn ($i) => (float) ($i['sale_price'] ?? $i['price'] ?? 0) * (int) ($i['quantity'] ?? 0), $cartItems));
    $isHome = request()->routeIs('home');
    $currentCategory = request()->route('slug') && request()->routeIs('category') ? request()->route('slug') : request('category');
    $showErrorSummary = $errors->any() && ! request()->routeIs('checkout', 'checkout.store', 'login', 'register');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title.' — ' : '' }}{{ $storeName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/store.css') }}?v={{ @filemtime(public_path('css/store.css')) }}" rel="stylesheet">
</head>
<body>
    <a href="#main" class="visually-hidden-focusable position-absolute top-0 start-0 p-2 bg-white">Skip to content</a>

    <div class="announce">
        @if($shippingFee > 0 && $freeOver > 0)
            Free shipping on orders over Rs. {{ number_format($freeOver, 0) }}<span class="extra"> &middot; Flat rate Rs. {{ number_format($shippingFee, 0) }} &middot; Cash on delivery</span>
        @elseif($shippingFee > 0)
            Flat-rate shipping Rs. {{ number_format($shippingFee, 0) }}<span class="extra"> &middot; Cash on delivery available</span>
        @else
            Free shipping on every order<span class="extra"> &middot; Cash on delivery available</span>
        @endif
    </div>

    <header class="site-header {{ $isHome ? 'site-header--overlay' : '' }}">
        <div class="container">
            <div class="bar">
                <button class="icon-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu" aria-label="Open menu">
                    <i class="bi bi-list"></i>
                </button>

                <a class="wordmark" href="{{ route('home') }}">{{ $storeName }}</a>

                <nav class="d-none d-lg-block" aria-label="Primary">
                    <ul class="main-nav">
                        <li><a href="{{ route('shop') }}" class="{{ request()->routeIs('shop') && ! request('category') ? 'active' : '' }}">Shop All</a></li>
                        @foreach($navCategories as $navCat)
                            <li><a href="{{ route('category', $navCat->slug) }}" class="{{ $currentCategory === $navCat->slug ? 'active' : '' }}">{{ $navCat->name }}</a></li>
                        @endforeach
                    </ul>
                </nav>

                <div class="d-flex align-items-center gap-2 ms-auto">
                    <div class="lang-switch notranslate" role="group" aria-label="Language" translate="no">
                        <button type="button" class="active" data-gt-lang="en">EN</button>
                        <span aria-hidden="true">/</span>
                        <button type="button" data-gt-lang="ar">AR</button>
                    </div>
                    <div id="google_translate_element" class="visually-hidden" aria-hidden="true"></div>

                    <button class="icon-btn" type="button" data-search-open aria-label="Open search">
                        <i class="bi bi-search"></i>
                    </button>

                    <div class="header-actions">
                        <div class="dropdown">
                            <button class="icon-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account">
                                <i class="bi bi-person"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @auth
                                    <li><h6 class="dropdown-header">Signed in as {{ auth()->user()->name }}</h6></li>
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
                        <button class="icon-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#cartDrawer" aria-controls="cartDrawer" aria-label="Cart, {{ $cartCount }} {{ \Illuminate\Support\Str::plural('item', $cartCount) }}">
                            <i class="bi bi-bag"></i>
                            @if($cartCount > 0)
                                <span class="count">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
                            @endif
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- Full-Screen Search Overlay --}}
    <div class="search-overlay" id="searchOverlay" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Search store">
        <button class="search-close" type="button" data-search-close aria-label="Close search"><i class="bi bi-x-lg"></i></button>
        <div class="search-overlay-inner">
            <span class="eyebrow">Search {{ $storeName }}</span>
            <form action="{{ route('shop') }}" method="GET" role="search">
                <input type="search" name="search" id="searchOverlayInput" placeholder="Search objects, apparel, tech..." autocomplete="off" aria-label="Search products">
                <button type="submit" aria-label="Submit search"><i class="bi bi-arrow-right"></i></button>
            </form>
        </div>
    </div>

    {{-- Slide-Over Mini Cart Drawer --}}
    <div class="offcanvas offcanvas-end cart-drawer" tabindex="-1" id="cartDrawer" aria-labelledby="cartDrawerLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="cartDrawerLabel">Your Bag <span class="num text-muted">({{ $cartCount }})</span></h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            @if(empty($cartItems))
                <div class="empty-state my-auto py-5">
                    <i class="bi bi-bag"></i>
                    <h2>Your bag is empty</h2>
                    <p>Add pieces from the flagship collection.</p>
                    <a href="{{ route('shop') }}" class="btn btn-primary mt-2">Explore Collection</a>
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
                                    <span class="num fw-semibold">Rs. {{ number_format($unit * $item['quantity'], 0) }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="drawer-foot">
                    <div class="drawer-sub">
                        <span>Subtotal</span>
                        <span class="num fw-bold">Rs. {{ number_format($cartSubtotal, 0) }}</span>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('checkout') }}" class="btn btn-primary py-3">@auth Checkout @else Sign in to Checkout @endauth</a>
                        <a href="{{ route('cart') }}" class="btn btn-outline-secondary">View Full Bag</a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Mobile menu --}}
    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
        <div class="offcanvas-header">
            <span class="wordmark" id="mobileMenuLabel">{{ $storeName }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <form action="{{ route('shop') }}" method="GET" class="header-search w-100 mb-3" role="search">
                <i class="bi bi-search"></i>
                <input type="search" name="search" placeholder="Search products" aria-label="Search products">
            </form>
            <ul class="mobile-nav">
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
            @auth
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button class="btn btn-outline-secondary w-100" type="submit">Sign out</button>
                </form>
            @endauth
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

    <section class="trust" aria-label="Store services">
        <div class="container">
            <div class="trust-grid">
                <div class="trust-item">
                    <i class="bi bi-truck"></i>
                    <div>
                        <strong>Shipping</strong>
                        <span>{{ $shippingFee > 0 ? 'Flat rate of Rs. '.number_format($shippingFee, 0).' on every order.' : 'Free on every order.' }}</span>
                    </div>
                </div>
                <div class="trust-item">
                    <i class="bi bi-credit-card-2-front"></i>
                    <div>
                        <strong>Payment</strong>
                        <span>Cash on delivery or bank transfer.</span>
                    </div>
                </div>
                <div class="trust-item">
                    <i class="bi bi-chat"></i>
                    <div>
                        <strong>Support</strong>
                        <span>
                            @if($contactEmail)
                                <a href="mailto:{{ $contactEmail }}" class="link-muted">{{ $contactEmail }}</a>
                            @else
                                Questions about an order? Get in touch.
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="site-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-12 col-lg-4">
                    <a class="wordmark" href="{{ route('home') }}">{{ $storeName }}</a>
                    @if($storeAddress)
                        <p class="mt-3 mb-0" style="max-width: 280px;">{{ $storeAddress }}</p>
                    @endif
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
                    <p class="small mb-3" style="color:#A1A1AA">Private access to new drops &amp; seasonal edits.</p>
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
                <span>Cash on delivery &middot; Bank transfer</span>
            </div>
            <div class="footer-watermark" aria-hidden="true">{{ $storeName }}</div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vanilla-tilt@1.8.1/dist/vanilla-tilt.min.js"></script>
    <script src="{{ asset('js/store.js') }}?v={{ @filemtime(public_path('js/store.js')) }}"></script>
    <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    @stack('scripts')
</body>
</html>
