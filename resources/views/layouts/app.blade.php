<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Uni Konet' }} — Campus Board</title>
    <link rel="stylesheet" href="{{ asset('css/unikonet.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <a href="{{ route('home') }}" class="brand">Uni<span>Konet</span></a>

            <button type="button" class="hamburger-btn" id="hamburgerBtn" aria-label="Toggle navigation" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="nav-links" id="navMenu">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') && !request('type') ? 'active' : '' }}">Home</a>
                <a href="{{ route('home', ['type' => 'found_item']) }}" class="nav-link {{ request('type') === 'found_item' ? 'active' : '' }}">Lost &amp; Found</a>
                <a href="{{ route('home', ['type' => 'business_post']) }}" class="nav-link {{ request('type') === 'business_post' ? 'active' : '' }}">Business &amp; Market</a>

                @auth
                    @if (auth()->user()->is_admin)
                     <a href="{{ route('admin.index') }}">Admin</a>
                 @endif
                    <a href="{{ route('posts.create') }}" class="btn btn-coral btn-sm">+ Create Post</a>
                    <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">Profile</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline-form">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Sign Up</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="page-main">
        <div class="container">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul class="alert-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <span><strong>UniKonet</strong> — Simple Campus Lost &amp; Found and Student Business Board</span>
            <span>connecting students accross university community</span>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('hamburgerBtn');
            const menu = document.getElementById('navMenu');
            if (!btn || !menu) return;
            btn.addEventListener('click', function () {
                const isOpen = menu.classList.toggle('is-open');
                btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
        });
    </script>
</body>
</html>