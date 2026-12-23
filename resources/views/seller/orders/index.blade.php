@extends('layouts.store')

@section('content')
    <div class="mb-6">
        <a href="{{ route('seller.dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">← Dashboard seller</a>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Pesanan toko</h1>
        <p class="mt-1 text-slate-600">Hanya pesanan yang memuat produk toko Anda yang ditampilkan.</p>
    </div>
    <div class="grid gap-5">
        @forelse ($sellerOrders as $sellerOrder)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap justify-between gap-3">
                    <div>
                        <h2 class="font-bold text-slate-900">{{ $sellerOrder->order_number }}</h2>
                        <p class="mt-1 text-sm text-slate-600">Penerima: {{ $sellerOrder->order->shipping_recipient_name ?? $sellerOrder->order->customer_name }} · {{ $sellerOrder->order->phone }}</p>
                        <p class="text-sm text-slate-600">Alamat: {{ $sellerOrder->order->shipping_address }}</p>
                    </div>
                    <div class="text-right">
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ ucfirst($sellerOrder->status) }}</span>
                        <p class="mt-2 font-bold text-slate-900">Rp {{ number_format((float) $sellerOrder->subtotal, 0, ',', '.') }}</p>
                    </div>
                </div>
                <ul class="mt-4 grid gap-2 border-t border-slate-100 pt-4 text-sm text-slate-700">
                    @foreach ($sellerOrder->items as $item)
                        <li>{{ $item->product_name }} × {{ $item->quantity }} — Rp {{ number_format((float) $item->line_total, 0, ',', '.') }}</li>
                    @endforeach
                </ul>
                @if ($sellerOrder->carrier || $sellerOrder->tracking_number)
                    <p class="mt-3 rounded-lg bg-slate-50 p-3 text-sm text-slate-700">{{ $sellerOrder->carrier }} · Resi {{ $sellerOrder->tracking_number }}</p>
                @endif

                @if ($sellerOrder->order->payment_status === 'paid' && ! in_array($sellerOrder->status, ['cancelled', 'completed'], true))
                    <form method="POST" action="{{ route('seller.orders.update', $sellerOrder) }}" class="mt-4 grid gap-3 border-t border-slate-100 pt-4 sm:grid-cols-[12rem_1fr_1fr_auto]">
                        @csrf
                        @method('PATCH')
                        <label class="grid gap-1 text-xs font-medium text-slate-600">
                            Status
                            <select name="status" class="rounded-lg border-slate-300 text-sm focus:border-slate-500 focus:ring-slate-500">
                                <option value="processing" @selected($sellerOrder->status === 'processing')>Diproses</option>
                                <option value="shipped" @selected($sellerOrder->status === 'shipped')>Dikirim</option>
                            </select>
                        </label>
                        <label class="grid gap-1 text-xs font-medium text-slate-600">
                            Kurir
                            <input name="carrier" value="{{ old('carrier', $sellerOrder->carrier) }}" maxlength="100" class="rounded-lg border-slate-300 text-sm focus:border-slate-500 focus:ring-slate-500">
                        </label>
                        <label class="grid gap-1 text-xs font-medium text-slate-600">
                            Nomor resi
                            <input name="tracking_number" value="{{ old('tracking_number', $sellerOrder->tracking_number) }}" maxlength="100" class="rounded-lg border-slate-300 text-sm focus:border-slate-500 focus:ring-slate-500">
                        </label>
                        <button type="submit" class="self-end rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Perbarui</button>
                    </form>
                @endif
            </article>
        @empty
            <div class="rounded-xl border border-slate-200 bg-white p-6 text-slate-600">Belum ada pesanan untuk toko Anda.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $sellerOrders->links() }}</div>
@endsection
