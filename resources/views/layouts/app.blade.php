<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Reabelle's Crochet</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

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

        <div class="nav-right" id="navRight">
            @auth
                <div class="notif-wrapper">
                    <a href="{{ route('notifications.index') }}" class="notif-button" aria-label="Notifications">
                        <span class="notif-icon" aria-hidden="true">🔔</span>
                    </a>
                    <span id="notif-count" class="notif-badge"></span>
                </div>

                <div class="dropdown desktop-user">
                    <button class="dropbtn" aria-haspopup="true" aria-expanded="false">
                        Hi!, {{ auth()->user()->first_name }}👋
                    </button>
                    <div class="dropdown-content" role="menu">
                        <a href="{{ route('profile.show') }}">Profile</a>
                        <form action="{{ route('logout') }}" method="POST">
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
    <div class="drawer-overlay" id="drawerOverlay" hidden></div>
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
            @auth
            <a href="{{ route('notifications.index') }}"><span class="notif-link-icon"></span>Notifications</a>
            @endauth
            <a href="{{ route('faq.index') }}">Get in Touch</a>
            <a href="{{ route('faq.faqs') }}">FAQs</a>

            <div class="mobile-user-area">
                @auth
                    <a href="{{ route('profile.show') }}" class="mobile-user-name">Hi!, {{ auth()->user()->first_name }}👋</a>
                    <form action="{{ route('logout') }}" method="POST">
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

    @auth
    <script>
        (function () {
            const badge = document.getElementById('notif-count');

            async function updateNotifBadge() {
                try {
                    const res = await fetch('/api/notifications', {
                        method: 'GET',
                        credentials: 'same-origin',
                        headers: { 'Accept': 'application/json' }
                    });

                    if (!res.ok) return;

                    const data = await res.json();
                    const unread = Array.isArray(data.unread) ? data.unread.length : 0;

                    if (unread > 0) {
                        badge.textContent = unread > 99 ? '99+' : unread;
                        badge.style.display = 'inline-flex';
                    } else {
                        badge.style.display = 'none';
                    }
                } catch (err) {
                    console.error('Failed to fetch notifications', err);
                }
            }

            updateNotifBadge();
            setInterval(updateNotifBadge, 15000);
        })();
    </script>
    @endauth

    @stack('scripts')
</body>
</html>
