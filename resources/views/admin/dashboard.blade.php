@extends('layouts.admin')

@section('title', 'Dashboard - RumaHome Admin')
@section('header', 'Ringkasan Dashboard')

@section('content')

    <!-- Banner Sambutan Singkat -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-900">Selamat datang kembali!</h2>
            <p class="text-sm text-slate-500 mt-0.5">Berikut adalah ringkasan data toko RumaHome hari ini.</p>
        </div>
        <div>
            <a href="{{ route('admin.products.index') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Kelola Produk
            </a>
        </div>
    </div>

    <!-- Grid Kartu Statistik (Responsif: 1 kolom di HP, 2 di Tablet, 4 di Desktop) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

        <!-- Card 1: Total Produk -->
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition-shadow hover:shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Produk</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-900">{{ number_format($totalProducts) }}</h3>
                </div>
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                <span class="text-slate-400">Item terdaftar</span>
                <a href="{{ route('admin.products.index') }}" class="font-medium text-slate-700 transition hover:text-slate-950 hover:underline">Lihat detail →</a>
            </div>
        </div>

        <!-- Card 2: Total Kategori -->
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition-shadow hover:shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Kategori</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-900">{{ number_format($totalCategories) }}</h3>
                </div>
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                <span class="text-slate-400">Kelompok produk</span>
                <a href="{{ route('admin.categories.index') }}" class="font-medium text-slate-700 transition hover:text-slate-950 hover:underline">Lihat detail →</a>
            </div>
        </div>

        <!-- Card 3: Total Pelanggan -->
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition-shadow hover:shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Pelanggan</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-900">{{ number_format($totalUsers) }}</h3>
                </div>
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                <span class="text-slate-400">Pengguna terdaftar</span>
                <a href="{{ route('admin.users.index') }}" class="font-medium text-slate-700 transition hover:text-slate-950 hover:underline">Lihat detail →</a>
            </div>
        </div>

        <!-- Card 4: Total Stok -->
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition-shadow hover:shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Stok</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-900">{{ number_format($totalStock) }}</h3>
                </div>
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                <span class="text-slate-400">Unit tersedia</span>
                <a href="{{ route('admin.orders.index') }}" class="font-medium text-slate-700 transition hover:text-slate-950 hover:underline">Cek pesanan →</a>
            </div>
        </div>

    </div>

    <!-- Bagian Akses Cepat (Quick Links) -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h3 class="mb-4 text-base font-semibold text-slate-900">Pintasan Menu</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-slate-300 hover:bg-slate-50">
                <span class="h-2.5 w-2.5 rounded-full bg-slate-800"></span>
                <div>
                    <p class="text-sm font-semibold text-slate-700">Atur Kategori</p>
                    <p class="text-xs text-slate-500">Tambah atau ubah kategori barang</p>
                </div>
            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-slate-300 hover:bg-slate-50">
                <span class="h-2.5 w-2.5 rounded-full bg-slate-800"></span>
                <div>
                    <p class="text-sm font-semibold text-slate-700">Pantau Pesanan</p>
                    <p class="text-xs text-slate-500">Periksa transaksi masuk dari pelanggan</p>
                </div>
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-slate-300 hover:bg-slate-50">
                <span class="h-2.5 w-2.5 rounded-full bg-slate-800"></span>
                <div>
                    <p class="text-sm font-semibold text-slate-700">Data Pengguna</p>
                    <p class="text-xs text-slate-500">Lihat daftar akun pelanggan aktif</p>
                </div>
            </a>
        </div>
    </div>

@endsection