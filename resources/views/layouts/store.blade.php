<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'RumaHome') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50 font-['Inter',sans-serif] text-slate-800 antialiased">
    <header class="border-b border-slate-200 bg-white shadow-sm">
        <nav class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="inline-flex w-fit items-center rounded-lg bg-white">
                <img src="{{ asset('images/rumahome-logo.jpg') }}" alt="RumaHome — Furnitur & Dekorasi Rumah" class="h-auto w-52">
            </a>

            <div class="flex flex-wrap items-center gap-x-5 gap-y-3 text-sm font-medium">
                <a href="{{ route('products.index') }}" class="text-slate-600 transition hover:text-slate-950">Produk</a>
                <a href="{{ route('campaigns.index') }}" class="text-slate-600 transition hover:text-slate-950">Promosi</a>
                @auth
                    <a href="{{ route('cart.index') }}" class="text-slate-600 transition hover:text-slate-950">Keranjang</a>
                    <a href="{{ route('wishlist.index') }}" class="text-slate-600 transition hover:text-slate-950">Wishlist</a>
                    <a href="{{ route('orders.index') }}" class="text-slate-600 transition hover:text-slate-950">Pesanan</a>
                    <a href="{{ route('addresses.index') }}" class="text-slate-600 transition hover:text-slate-950">Alamat</a>
                    @if (auth()->user()->role === 'seller' && auth()->user()->store?->status === 'verified')
                        <a href="{{ route('seller.dashboard') }}" class="text-slate-600 transition hover:text-slate-950">Dashboard Toko</a>
                        <a href="{{ route('seller.campaigns.index') }}" class="text-slate-600 transition hover:text-slate-950">Promosi Toko</a>
                    @elseif (auth()->user()->role !== 'admin')
                        <a href="{{ route('seller.apply') }}" class="text-slate-600 transition hover:text-slate-950">
                            {{ auth()->user()->store ? 'Status Toko' : 'Buka Toko' }}
                        </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="max-w-40 truncate text-slate-600 transition hover:text-slate-950">{{ auth()->user()->name }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-slate-600 transition hover:text-slate-950">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-600 transition hover:text-slate-950">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-slate-900 px-4 py-2.5 font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">Daftar</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-slate-200 bg-white p-4 text-slate-800 shadow-sm" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-900" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-900" role="alert">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-5 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <p class="font-semibold text-slate-700">RumaHome</p>
            <p>Furnitur &amp; Dekorasi Rumah &copy; {{ date('Y') }}</p>
        </div>
    </footer>
</body>
</html>
