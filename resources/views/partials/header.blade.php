<header class="site-header">
    <div class="site-header__inner">
        <a href="{{ route('home') }}" class="site-header__brand">Tugas Together</a>
        <nav class="site-header__nav" aria-label="Navigasi utama">
            @auth
                <span class="site-header__user">Halo, <b>{{ Auth::user()->name }}</b></span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-red btn-sm">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm">Login</a>
                <a href="{{ route('register') }}" class="btn btn-blue btn-sm">Register</a>
            @endauth
        </nav>
    </div>
</header>
