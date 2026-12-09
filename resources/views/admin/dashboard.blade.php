@extends('layouts.admin')

@section('title', 'Dashboard - RumaHome Admin')
@section('header', 'Dashboard Overview')

@section('content')

    <!-- Banner Sambutan Singkat -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Selamat Datang Kembali! 👋</h2>
            <p class="text-sm text-slate-500 mt-0.5">Berikut adalah ringkasan data toko RumaHome hari ini.</p>
        </div>
        <div>
            <a href="{{ route('admin.products.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg shadow-xs transition">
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
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Produk</p>
                    <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ number_format($totalProducts) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-400">Item terdaftar</span>
                <a href="{{ route('admin.products.index') }}" class="text-indigo-600 font-medium hover:underline">Lihat detail →</a>
            </div>
        </div>

        <!-- Card 2: Total Kategori -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Kategori</p>
                    <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ number_format($totalCategories) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-400">Kelompok produk</span>
                <a href="{{ route('admin.categories.index') }}" class="text-emerald-600 font-medium hover:underline">Lihat detail →</a>
            </div>
        </div>

        <!-- Card 3: Total Pelanggan -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Pelanggan</p>
                    <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ number_format($totalUsers) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-400">Pengguna terdaftar</span>
                <a href="{{ route('admin.users.index') }}" class="text-sky-600 font-medium hover:underline">Lihat detail →</a>
            </div>
        </div>

        <!-- Card 4: Total Stok -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Stok</p>
                    <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ number_format($totalStock) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-400">Unit tersedia</span>
                <a href="{{ route('admin.orders.index') }}" class="text-amber-600 font-medium hover:underline">Cek pesanan →</a>
            </div>
        </div>

    </div>

    <!-- Bagian Akses Cepat (Quick Links) -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
        <h3 class="text-base font-semibold text-slate-800 mb-4">Pintasan Menu</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-3 p-4 rounded-lg border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50/40 transition">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                <div>
                    <p class="text-sm font-semibold text-slate-700">Atur Kategori</p>
                    <p class="text-xs text-slate-500">Tambah atau ubah kategori barang</p>
                </div>
            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center gap-3 p-4 rounded-lg border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50/40 transition">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                <div>
                    <p class="text-sm font-semibold text-slate-700">Pantau Pesanan</p>
                    <p class="text-xs text-slate-500">Periksa transaksi masuk dari pelanggan</p>
                </div>
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-3 p-4 rounded-lg border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50/40 transition">
                <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
                <div>
                    <p class="text-sm font-semibold text-slate-700">Data Pengguna</p>
                    <p class="text-xs text-slate-500">Lihat daftar akun pelanggan aktif</p>
                </div>
            </a>
        </div>
    </div>

@endsection