<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TokAPedia')</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        body {
            min-height: 100vh;
            padding-bottom: 220px;
        }
        body::after {
            content: "";
            position: fixed;
            left: 0;
            bottom: 0;
            width: 100%;
            height: 200px;
            background: linear-gradient(rgba(255, 255, 255, 0.6), rgba(255, 255, 255, 0.6)),
            url('{{ asset('images/sanrio-bg.jpg') }}') center / cover no-repeat fixed;
            pointer-events: none;
            z-index: -1;
        }
    </style>
</head>
<body>
@php $user = auth()->user(); @endphp
<nav class="navbar navbar-expand-lg navbar-pink">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">TokAPedia</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('search') }}">Search</a></li>
                @if ($user?->role === 'member')
                    <li class="nav-item"><a class="nav-link" href="{{ route('cart') }}"><i class="bi bi-cart3"></i> Cart</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('history') }}">History</a></li>
                @elseif ($user?->role === 'admin')
                    <li class="nav-item"><a class="nav-link" href="{{ route('manage.products') }}">Manage Product</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('manage.categories') }}">Manage Category</a></li>
                @endif
            </ul>
            <ul class="navbar-nav">
                @if ($user)
                    <li class="nav-item"><a class="nav-link" href="{{ route('profile') }}">{{ $user->username }}</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="nav-link btn btn-link">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger mb-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
