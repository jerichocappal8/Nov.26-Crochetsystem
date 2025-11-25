<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Reabelle's Crochet</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
    <div class="top-banner">Thread of Your Style</div>

    <nav class="navbar" role="navigation" aria-label="Main">
        <button
            class="menu-icon"
            id="menuToggle"
            aria-label="Open menu"
            aria-expanded="false"
            aria-controls="sideDrawer"
        >
            &#9776;
        </button>

        <a href="{{ url('/') }}" class="navbar-title">REABELLE’S CROCHET</a>

        <!-- Right side: visible on desktop, hidden on small screens -->
        <div class="nav-right" id="navRight">
            @auth
                <div class="dropdown desktop-user">
                    <button class="dropbtn" aria-haspopup="true" aria-expanded="false">
                        Hi!, {{ auth()->user()->first_name }}
                    </button>
                    <div class="dropdown-content" role="menu" aria-hidden="true">
                        <a href="{{ route('profile.show') }}">Profile</a>
                        <form action="{{ route('logout') }}" method="POST" id="logout-form">
                            @csrf
                            <button type="submit" class="dropdown-item">Logout</button>
                        </form>
                    </div>
                </div>
            @else
                <a class="login-button" href="{{ route('login') }}">Login</a>
            @endauth

            <div class="cart-container">
                <a href="{{ route('cart.index') }}" class="cart-button">Cart</a>
            </div>
        </div>
    </nav>

    <!-- overlay -->
    <div class="drawer-overlay" id="drawerOverlay" hidden></div>

    <!-- Side drawer (always present, used on small screens) -->
    <aside class="side-drawer" id="sideDrawer" aria-hidden="true">
        <div class="drawer-header">
            <span class="brand">Reabelle’s Crochet</span>
            <button class="drawer-close" id="drawerClose" aria-label="Close menu">&times;</button>
        </div>

        <nav class="drawer-nav" aria-label="Primary">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('shop') }}">Shop</a>
            <a href="{{ url('cart') }}">Cart</a>
            <a href="{{ route('orders.index') }}">My Orders</a>
            <a href="{{ route('faq.index') }}">Get in Touch</a>
            <a href="{{ route('faq.faqs') }}">FAQs</a>

            {{-- Mobile-specific user / login / logout area --}}
            <div class="mobile-user-area">
                @auth
                    <a href="{{ route('profile.show') }}" class="mobile-user-name">Hi!, {{ auth()->user()->first_name }}👋</a>
                    <form action="{{ route('logout') }}" method="POST" class="mobile-logout-form">
                        @csrf
                        <button type="submit" class="mobile-logout-button">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="mobile-login-link">Login</a>
                @endauth
            </div>
        </nav>
    </aside>

    <main>
        @yield('content')
    </main>

    <script src="{{ asset('js/menu.js') }}"></script>
    @stack('scripts')
</body>
</html>
