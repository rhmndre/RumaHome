@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $order->order_number . ' - RumaHome Admin')
@section('header', 'Detail Pesanan')

@section('content')

    @php
        $statusStyle = match(strtolower($order->status)) {
            'pending', 'menunggu' => 'bg-amber-50 text-amber-700 border-amber-200',
            'paid', 'diproses', 'processing' => 'bg-sky-50 text-sky-700 border-sky-200',
            'shipped', 'dikirim' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'completed', 'selesai', 'delivered' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'cancelled', 'dibatalkan', 'failed' => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    @endphp

    <!-- Tombol Kembali Atas -->
    <div class="mb-4">
        <a href="{{ route('admin.orders.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Pesanan
        </a>
    </div>

    <!-- Notifikasi Alert Sukses -->
    @if (session('success'))
        <div class="mb-6 flex items-center justify-between gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    <!-- Notifikasi Alert Error -->
    @if ($errors->any())
        <div class="mb-6 flex items-center justify-between gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium">{{ $errors->first() }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-800 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    <!-- Header Judul Pesanan & Form Update Status -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="text-xl font-bold text-slate-800">Pesanan {{ $order->order_number }}</h2>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $statusStyle }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
            <p class="text-sm text-slate-500 mt-1">
                Dibuat pada {{ $order->created_at->format('d M Y, H:i') }} WIB
            </p>
        </div>

        @if ($order->cancellation_status !== 'none')
            <section class="mb-6 rounded-xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900">
                <h3 class="font-bold">Permintaan pembatalan: {{ ucfirst($order->cancellation_status) }}</h3>
                <p class="mt-2">Alasan pembeli: {{ $order->cancellation_reason }}</p>
                @if ($order->cancellation_review_note)
                    <p class="mt-1">Catatan admin: {{ $order->cancellation_review_note }}</p>
                @endif
                @if ($order->cancellation_status === 'pending')
                    <p class="mt-3 font-medium">Jika menyetujui pesanan yang telah dibayar, proses refund melalui Midtrans terlebih dahulu lalu catat referensinya.</p>
                    <div class="mt-4 grid gap-4 lg:grid-cols-2">
                        <form method="POST" action="{{ route('admin.orders.cancellation.update', $order) }}" class="grid gap-3">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="decision" value="approved">
                            <label class="grid gap-1 text-xs font-medium text-amber-900">
                                Referensi refund Midtrans
                                <input name="refund_reference" required maxlength="150" class="rounded-lg border-amber-300 text-sm">
                            </label>
                            <label class="grid gap-1 text-xs font-medium text-amber-900">
                                Catatan keputusan
                                <input name="review_note" required maxlength="1000" class="rounded-lg border-amber-300 text-sm">
                            </label>
                            <button type="submit" class="w-fit rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Konfirmasi refund dan batalkan</button>
                        </form>
                        <form method="POST" action="{{ route('admin.orders.cancellation.update', $order) }}" class="grid content-start gap-3">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="decision" value="rejected">
                            <label class="grid gap-1 text-xs font-medium text-amber-900">
                                Alasan penolakan
                                <input name="review_note" required maxlength="1000" class="rounded-lg border-amber-300 text-sm">
                            </label>
                            <button type="submit" class="w-fit rounded-lg bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800">Tolak permintaan</button>
                        </form>
                    </div>
                @elseif ($order->refund_reference)
                    <p class="mt-2">Referensi refund: {{ $order->refund_reference }}</p>
                @endif
            </section>
        @endif

        <!-- Form Perbarui Status -->
        <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
            @csrf
            @method('PUT')
            <select name="status"
                    aria-label="Status pesanan"
                    class="px-3.5 py-2.5 text-sm rounded-lg border border-slate-300 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                @foreach (\App\Models\Order::STATUSES as $status)
                    <option value="{{ $status }}" @selected($order->status === $status)>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg shadow-xs transition cursor-pointer whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Perbarui Status
            </button>
        </form>
    </div>

    <!-- Grid Informasi Pelanggan & Ringkasan Pembayaran -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

        <!-- Informasi Pelanggan & Pengiriman (2 Kolom di Desktop) -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-xs p-6">
            <h3 class="text-base font-bold text-slate-800 pb-3 mb-4 border-b border-slate-100">
                Informasi Pelanggan & Pengiriman
            </h3>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                <div>
                    <dt class="text-xs font-medium text-slate-400 uppercase tracking-wider">Nama Pelanggan</dt>
                    <dd class="mt-1 font-semibold text-slate-800">{{ $order->customer_name }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-slate-400 uppercase tracking-wider">Email</dt>
                    <dd class="mt-1 text-slate-700">{{ $order->customer_email }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-slate-400 uppercase tracking-wider">Nomor Telepon</dt>
                    <dd class="mt-1 font-medium text-slate-700">{{ $order->phone }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-slate-400 uppercase tracking-wider">Nama Penerima</dt>
                    <dd class="mt-1 font-medium text-slate-700">{{ $order->shipping_recipient_name ?? $order->customer_name }}</dd>
                </div>

                <div class="sm:col-span-2">
                    <dt class="text-xs font-medium text-slate-400 uppercase tracking-wider">Alamat Pengiriman</dt>
                    <dd class="mt-1 text-slate-700 leading-relaxed">{{ $order->shipping_address }}</dd>
                </div>

                @if ($order->notes)
                    <div class="sm:col-span-2 p-3.5 rounded-lg bg-amber-50/70 border border-amber-200/80">
                        <dt class="text-xs font-semibold text-amber-800 uppercase tracking-wider">Catatan Pelanggan</dt>
                        <dd class="mt-1 text-slate-700">{{ $order->notes }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        <!-- Ringkasan Total Pembayaran (1 Kolom di Desktop) -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 flex flex-col justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-800 pb-3 mb-4 border-b border-slate-100">
                    Ringkasan Pembayaran
                </h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between text-slate-500">
                        <span>Jumlah Item</span>
                        <span class="font-medium text-slate-700">{{ $order->items->sum('quantity') }} pcs</span>
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>Status Pesanan</span>
                        <span class="font-medium text-slate-700">{{ ucfirst($order->status) }}</span>
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>Status Pembayaran</span>
                        <span class="font-medium text-slate-700">{{ ucfirst($order->payment_status) }}</span>
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>Diskon Voucher</span>
                        <span class="font-medium text-emerald-700">− Rp {{ number_format((float) $order->discount_total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="pt-4 mt-6 border-t border-slate-200">
                <div class="flex items-baseline justify-between">
                    <span class="text-sm font-semibold text-slate-600">Total Tagihan</span>
                    <span class="text-xl font-bold text-indigo-600">
                        Rp {{ number_format((float) $order->total, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

    </div>

    @if ($order->sellerOrders->isNotEmpty())
        <section class="mb-6 rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
            <h3 class="mb-4 border-b border-slate-100 pb-3 text-base font-bold text-slate-800">Pesanan per toko</h3>
            <div class="grid gap-3">
                @foreach ($order->sellerOrders as $sellerOrder)
                    <article class="rounded-lg border border-slate-200 p-4">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h4 class="font-semibold text-slate-900">{{ $sellerOrder->store?->name ?? 'RumaHome' }}</h4>
                                <p class="mt-1 text-sm text-slate-600">{{ $sellerOrder->order_number }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-slate-900">{{ ucfirst($sellerOrder->status) }}</p>
                                <p class="text-sm text-slate-600">Rp {{ number_format((float) $sellerOrder->subtotal, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        @if ($sellerOrder->carrier || $sellerOrder->tracking_number)
                            <p class="mt-3 rounded-lg bg-slate-50 p-3 text-sm text-slate-700">
                                {{ $sellerOrder->carrier ?? 'Kurir belum diisi' }} · Resi {{ $sellerOrder->tracking_number ?? 'belum tersedia' }}
                            </p>
                        @endif
                        <ul class="mt-3 grid gap-1 text-sm text-slate-600">
                            @foreach ($sellerOrder->items as $item)
                                <li>{{ $item->product_name }} × {{ $item->quantity }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Tabel Rincian Produk yang Dipesan -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-200">
            <h3 class="text-base font-bold text-slate-800">Rincian Produk Dipesan</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-6">Produk</th>
                        <th class="py-3.5 px-6 text-center">Jumlah</th>
                        <th class="py-3.5 px-6 text-right">Harga Satuan</th>
                        <th class="py-3.5 px-6 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm text-slate-700">
                    @foreach ($order->items as $item)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-6 font-semibold text-slate-800">
                                {{ $item->product_name }}
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-700 font-medium text-xs">
                                    {{ $item->quantity }}x
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right text-slate-600 whitespace-nowrap">
                                Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-6 text-right font-semibold text-slate-800 whitespace-nowrap">
                                Rp {{ number_format((float) $item->line_total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 border-t border-slate-200">
                        <td colspan="3" class="py-4 px-6 text-right text-sm font-bold text-slate-700">
                            Total Keseluruhan
                        </td>
                        <td class="py-4 px-6 text-right text-base font-bold text-indigo-600 whitespace-nowrap">
                            Rp {{ number_format((float) $order->total, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

@endsection