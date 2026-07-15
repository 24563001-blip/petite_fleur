<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Catering' }} — petite fleur</title>
    <link rel="stylesheet" href="{{ asset('css/coquette.css') }}">
</head>
<body>

<div class="navbar">
    <div class="brand">petite fleur</div>
    <div style="display:flex; align-items:center;">
        <nav>
            <a href="{{ route('categories.index') }}">Kategori</a>
            <a href="{{ route('menus.index') }}">Menu</a>
            <a href="{{ route('orders.index') }}">Pesanan</a>
        </nav>
        @auth
            <span class="user-chip">👤 {{ auth()->user()->name }}{{ auth()->user()->is_admin ? ' · Admin' : '' }}</span>
            <nav>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">Keluar</a>
                </form>
            </nav>
        @endauth
    </div>
</div>

<div class="container">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>

<footer class="site-footer">🎀 petite fleur</footer>
</body>
</html>