<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'RumaHome') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <header class="border-b border-slate-200 bg-white">
        <nav class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="text-xl font-bold text-emerald-800">RumaHome</a>
            <div class="flex items-center gap-4 text-sm font-medium">
                <a href="{{ route('products.index') }}" class="hover:text-emerald-700">Produk</a>
                @auth
                    <a href="{{ route('cart.index') }}" class="hover:text-emerald-700">Keranjang</a>
                    <a href="{{ route('profile.edit') }}" class="hover:text-emerald-700">{{ auth()->user()->name }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="hover:text-emerald-700">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-emerald-700">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-emerald-700 px-4 py-2 text-white hover:bg-emerald-800">Daftar</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-6 rounded-lg bg-emerald-100 p-4 text-emerald-900" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-6 rounded-lg bg-red-100 p-4 text-red-900" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-100 p-4 text-red-900" role="alert">
                <ul class="list-inside list-disc">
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
