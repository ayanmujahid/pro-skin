<body>
    <header>
        @php
            $removedNavigationCategories = ['skincare', 'skin concerns', 'esty supplies', 'services', 'resources'];
            $navigationCategories = $categories->reject(function ($category) use ($removedNavigationCategories) {
                return in_array(strtolower(trim($category->name)), $removedNavigationCategories, true);
            });
        @endphp
        <!-- Top Bar -->
        <div class="announcement-bar">
            <div class="announcement-track">
                <span>FREE SHIPPING ALL OVER US</span>
                <span>•</span>
                <span>15% OFF FOR STUDENTS & TEACHERS! – ENTER ID AT CHECKOUT</span>
                <span>•</span>
                <span>FREE SHIPPING ALL OVER US</span>
                <span>•</span>
                <span>15% OFF FOR STUDENTS & TEACHERS! – ENTER ID AT CHECKOUT</span>
            </div>
        </div>

        <!-- Logo Section (Desktop only, centered above nav) -->
        <div class="logo-section d-none d-lg-flex justify-content-center py-3" style="background-color: #fef9f2 !important">
            <a href="{{ route('index') }}" class="navbar-brand fw-bold">
                <img class="logo-header" src="{{ asset('assets/images/logo.webp') }}" alt="Skincare Factory">
            </a>
        </div>

        <div class="utility-nav d-none d-lg-flex justify-content-between align-items-center px-4">
            <div class="utility-nav-group">
                <a href="{{ route('aboutUs') }}">ABOUT US</a>
                <a href="{{ route('blogs') }}">BLOG</a>
                <a href="{{ route('faqs') }}">FAQ</a>
                <a href="{{ route('contactUs') }}">CONTACT</a>
                <a href="{{ route('professionalSignup') }}">PROFESSIONALS</a>
            </div>
            <div class="utility-nav-group">
                <a href="javascript:void(0)" class="openSearch">SEARCH</a>
                <a href="{{ Auth::check() ? (Auth::user()->isProfessional() && (int) Auth::user()->verified_status === 1 ? route('professional.account') : route('index')) : route('login') }}">MY ACCOUNT</a>
                <a href="{{ route('wishlist') }}">WISHLIST</a>
                <a href="javascript:void(0)" class="openCart">CART</a>
            </div>
        </div>

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg bg-light px-4 navbar-responsive">
            <!-- Hamburger Toggler (Left on mobile) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Logo (Centered on mobile only) -->
            <a class="navbar-brand fw-bold d-lg-none" href="{{ route('index') }}"><img class="logo-header"
                    src="{{ asset('assets/images/logo.webp') }}" alt=""></a>

            <!-- Mobile Right Icons (Cart & Wishlist only on mobile) -->
            <div class="header-icons-mobile d-lg-none d-flex align-items-center gap-3">
                <a href="{{ route('login') }}" class="text-dark position-relative">
                    <i class="fa-regular fa-user"></i>
                    {{-- <span
                        class="wishlist-count badge bg-dark position-absolute top-0 start-100 translate-middle">0</span> --}}
                </a>
                <a href="{{ route('wishlist') }}" class="text-dark position-relative">
                    <i class="fa-regular fa-heart"></i>
                    <span
                        class="wishlist-count badge bg-dark position-absolute top-0 start-100 translate-middle">0</span>
                </a>

                <div class="position-relative">
                    <a href="javascript:void(0)" class="openCart text-dark" id="openCart">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span
                            class="cart-count badge bg-dark position-absolute top-0 start-100 translate-middle">0</span>
                    </a>
                </div>
            </div>

            <!-- Collapsible Menu -->
            <div class="collapse navbar-collapse w-100" id="mainNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('index') }}">HOME</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('professional.shop') }}">SHOP</a></li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('professional.shop') }}" id="shopByCategoryDropdown"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            SHOP BY CATEGORY
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="shopByCategoryDropdown">
                            @foreach ($navigationCategories as $category)
                                <li>
                                    <a class="dropdown-item" href="{{ route('professional.shop', ['slug' => $category->slug]) }}">
                                        {{ $category->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('professional.shop') }}" id="collectionsDropdown"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            COLLECTIONS
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="collectionsDropdown">
                            <li><a class="dropdown-item" href="{{ route('professional.shop', ['search' => 'brows lashes']) }}">BROWS &amp; LASHES</a></li>
                            <li><a class="dropdown-item" href="{{ route('professional.shop', ['search' => 'waxing']) }}">WAXING</a></li>
                            <li><a class="dropdown-item" href="{{ route('professional.shop', ['deals' => 1]) }}">DEALS</a></li>
                            <li><a class="dropdown-item" href="{{ route('professional.shop', ['new_arrivals' => 1]) }}">NEW ARRIVALS</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('brands') }}" id="brandsDropdown"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            BRANDS
                        </a>

                        <ul class="dropdown-menu">
                            @foreach ($brands as $brand)
                                <li><a class="dropdown-item"
                                        href="{{ route('professional.shop', ['brand' => $brand->slug]) }}">{{ $brand->name }}</a>
                                </li>
                            @endforeach


                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('education') }}">EDUCATION</a></li>
                    <li class="nav-item d-lg-none"><a class="nav-link" href="{{ route('aboutUs') }}">ABOUT US</a></li>
                    <li class="nav-item d-lg-none"><a class="nav-link" href="{{ route('blogs') }}">BLOG</a></li>
                    <li class="nav-item d-lg-none"><a class="nav-link" href="{{ route('faqs') }}">FAQ</a></li>
                    <li class="nav-item d-lg-none"><a class="nav-link" href="{{ route('contactUs') }}">CONTACT</a></li>
                    <li class="nav-item d-lg-none"><a class="nav-link" href="{{ route('professionalSignup') }}">PROFESSIONALS</a></li>
                    <!-- Mobile only: Search and Account -->
                    <li class="nav-item d-lg-none border-top mt-3 pt-3">
                        <a href="javascript:void(0)" id="openSearch"
                            class="openSearch nav-link text-dark d-flex align-items-center gap-2">
                            <i class="fa-solid fa-magnifying-glass"></i> Search
                        </a>
                    </li>
                    <li class="nav-item d-lg-none">
                        <div class="nav-link text-dark d-flex align-items-center gap-2">
                            <i class="fa-regular fa-user"></i>
                            <span>MY ACCOUNT</span>
                        </div>
                        @if (Auth::check())
                            <a href="{{ route('index') }}" class="dropdown-item">My Account</a>
                            <a href="{{ route('logout') }}" class="dropdown-item">Log Out</a>
                        @else
                            <a href="{{ route('login') }}" class="dropdown-item">Log In</a>
                            <a href="{{ route('signup') }}" class="dropdown-item">Register</a>
                        @endif
                    </li>
                </ul>
            </div>

            <!-- Desktop Right Icons -->
            <div class="header-icons d-none d-lg-flex align-items-center gap-3">
                <div class="dropdown">
                    <a href="{{ Auth::check() ? (Auth::user()->isProfessional() && (int) Auth::user()->verified_status === 1 ? route('professional.account') : route('index')) : route('login') }}"
                        class="text-dark dropdown-toggle account-toggle" id="accountDropdown" data-bs-toggle="dropdown"
                        aria-expanded="false" aria-label="My Account">
                        <i class="fa-regular fa-user"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end account-menu" aria-labelledby="accountDropdown">
                        @if (Auth::check())
                            <li><a class="dropdown-item" href="{{ Auth::user()->isProfessional() && (int) Auth::user()->verified_status === 1 ? route('professional.account') : route('index') }}">My Account</a></li>
                            <li><a class="dropdown-item" href="{{ route('logout') }}">Log Out</a></li>
                        @else
                            <li><a class="dropdown-item" href="{{ route('login') }}">Log In</a></li>
                            <li><a class="dropdown-item" href="{{ route('signup') }}">Register</a></li>
                        @endif
                    </ul>
                </div>

                <a href="javascript:void(0)" id="openSearch" class="openSearch text-dark">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </a>

                <a href="{{ route('wishlist') }}" class="text-dark position-relative">
                    <i class="fa-regular fa-heart"></i>
                    <span
                        class="wishlist-count badge bg-dark position-absolute top-0 start-100 translate-middle">0</span>
                </a>

                <div class="position-relative">
                    <a href="javascript:void(0)" class="openCart text-dark" id="openCart">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span
                            class="cart-count badge bg-dark position-absolute top-0 start-100 translate-middle">0</span>
                    </a>
                </div>
            </div>
        </nav>



        <div class="cart-modal-overlay"></div>

        <div class="cart-modal">

            <div class="cart-header d-flex justify-content-between align-items-center">
                <h5>Your Cart (<span class="cart-count">0</span>)</h5>
                <button class="close-cart">&times;</button>
            </div>

            <!-- CART ITEMS -->
            <div id="cart-items"></div>

            <div class="cart-footer">
                <strong>Total: $<span id="cart-total">0</span></strong>

                <div id="checkout-action"></div>

            </div>

        </div>

        <!-- SEARCH OVERLAY -->
        <div class="search-overlay"></div>

        <!-- SEARCH SIDEBAR -->
        <div class="search-sidebar">

            <div class="search-header d-flex justify-content-between align-items-center">
                <h5>Search Products</h5>
                <button class="close-search">&times;</button>
            </div>

            <div class="p-3">
                <input type="text" id="productSearch" class="form-control" placeholder="Search products...">
            </div>

            <!-- SEARCH RESULTS -->
            <div id="search-results"></div>

            <div class="p-3">
                <a href="javascript:void(0)" id="viewAllBtn" class="btn btn-dark w-100 d-none">
                    View All
                </a>
            </div>

        </div>

    </header>
