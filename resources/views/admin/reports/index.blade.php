@extends('layouts.admin')

@section('title', 'Laporan Penjualan - RumaHome Admin')
@section('header', 'Laporan Penjualan')

@section('content')
    <form method="GET" action="{{ route('admin.reports.index') }}" class="mb-6 flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:flex-row sm:items-end">
        <label class="grid gap-1 text-sm font-medium text-slate-700">Dari tanggal
            <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="rounded-lg border-slate-300">
        </label>
        <label class="grid gap-1 text-sm font-medium text-slate-700">Sampai tanggal
            <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="rounded-lg border-slate-300">
        </label>
        <div class="flex gap-2">
            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Terapkan</button>
            <a href="{{ route('admin.reports.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700">Reset</a>
        </div>
    </form>

    <div class="mb-8 grid gap-4 sm:grid-cols-3">
        <article class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Transaksi lunas</p><p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format((int) $summary->order_count) }}</p></article>
        <article class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Total dibayar pembeli</p><p class="mt-2 text-2xl font-bold text-slate-900">Rp {{ number_format((float) $summary->revenue, 0, ',', '.') }}</p></article>
        <article class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Diskon ditanggung platform</p><p class="mt-2 text-2xl font-bold text-emerald-700">Rp {{ number_format((float) $summary->discounts, 0, ',', '.') }}</p></article>
    </div>

    <section class="mb-8 overflow-x-auto rounded-xl border border-slate-200 bg-white">
        <h2 class="px-5 py-4 font-bold text-slate-900">Penjualan bruto per toko</h2>
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Toko</th><th class="px-5 py-3">Pesanan toko</th><th class="px-5 py-3 text-right">Subtotal bruto</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($storeSales as $storeSale)
                    <tr><td class="px-5 py-3 font-medium text-slate-800">{{ $storeSale->store_name }}</td><td class="px-5 py-3 text-slate-600">{{ number_format((int) $storeSale->order_count) }}</td><td class="px-5 py-3 text-right font-semibold text-slate-800">Rp {{ number_format((float) $storeSale->gross_sales, 0, ',', '.') }}</td></tr>
                @empty
                    <tr><td colspan="3" class="px-5 py-6 text-center text-slate-500">Belum ada transaksi lunas pada periode tersebut.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
        <h2 class="px-5 py-4 font-bold text-slate-900">Transaksi</h2>
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Nomor pesanan</th><th class="px-5 py-3">Pembeli</th><th class="px-5 py-3">Tanggal</th><th class="px-5 py-3 text-right">Diskon</th><th class="px-5 py-3 text-right">Total bayar</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($orders as $order)
                    <tr><td class="px-5 py-3 font-medium text-slate-800"><a href="{{ route('admin.orders.show', $order) }}" class="hover:underline">{{ $order->order_number }}</a></td><td class="px-5 py-3 text-slate-600">{{ $order->customer_name }}</td><td class="px-5 py-3 text-slate-600">{{ $order->created_at->format('d/m/Y') }}</td><td class="px-5 py-3 text-right text-emerald-700">Rp {{ number_format((float) $order->discount_total, 0, ',', '.') }}</td><td class="px-5 py-3 text-right font-semibold text-slate-800">Rp {{ number_format((float) $order->total, 0, ',', '.') }}</td></tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-6 text-center text-slate-500">Belum ada transaksi lunas.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-5">{{ $orders->links() }}</div>
    </section>
@endsection
