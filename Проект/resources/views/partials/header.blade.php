<header class="site-header">
    <div class="container header-inner">
        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="Чудо Обувь" class="logo-img">
        </a>

        <nav class="nav">
            @if (Route::has('catalog.index'))
                <a href="{{ route('catalog.index') }}">Каталог</a>
            @endif

            @auth
                @if (Route::has('cart.index'))
                    <a href="{{ route('cart.index') }}">Корзина ({{ count(session('cart', [])) }})</a>
                @endif

                @if (auth()->user()->isStaff() && Route::has('orders.index'))
                    <a href="{{ route('orders.index') }}">Заказы</a>
                @endif

                @if (Route::has('profile.show'))
                    <a href="{{ route('profile.show') }}">Профиль</a>
                @endif
            @endauth
        </nav>

        <div class="auth">
            @guest
                <a href="{{ route('login') }}">Вход</a>
            @else
                <span class="user-name">{{ auth()->user()->fullName() }}</span>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="link-btn">Выход</button>
                </form>
            @endguest
        </div>
    </div>
</header>
