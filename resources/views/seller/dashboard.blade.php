@extends('layouts.store')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">Seller Center</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">{{ $store->name }}</h1>
            <p class="mt-1 text-slate-600">Ringkasan toko dan pemenuhan pesanan Anda.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('seller.store.edit') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Profil toko</a>
            <a href="{{ route('seller.products.index') }}" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Kelola produk</a>
            <a href="{{ route('seller.campaigns.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Promosi</a>
        </div>
    </div>

    <div class="mb-8 grid gap-4 sm:grid-cols-2">
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Pesanan lunas</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $salesCount }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total penjualan produk</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">Rp {{ number_format((float) $salesTotal, 0, ',', '.') }}</p>
        </article>
    </div>

    <div class="mb-4 flex items-center justify-between gap-4">
        <h2 class="text-xl font-bold text-slate-900">Pesanan terbaru</h2>
        <a href="{{ route('seller.orders.index') }}" class="text-sm font-semibold text-slate-700 hover:underline">Semua pesanan</a>
    </div>
    <div class="grid gap-4">
        @forelse ($sellerOrders as $sellerOrder)
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="font-semibold text-slate-900">{{ $sellerOrder->order_number }}</p>
                        <p class="mt-1 text-sm text-slate-600">{{ $sellerOrder->order->customer_name }} · {{ $sellerOrder->items->sum('quantity') }} item</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ ucfirst($sellerOrder->status) }}</span>
                </div>
                <p class="mt-3 text-sm font-bold text-slate-900">Rp {{ number_format((float) $sellerOrder->subtotal, 0, ',', '.') }}</p>
            </article>
        @empty
            <div class="rounded-xl border border-slate-200 bg-white p-6 text-slate-600">Belum ada pesanan untuk toko Anda.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $sellerOrders->links() }}</div>
@endsection
