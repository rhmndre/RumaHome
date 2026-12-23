@extends('layouts.store')

@section('content')
    <div class="mb-6">
        <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">← Pesanan saya</a>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Pesanan {{ $order->order_number }}</h1>
        <p class="mt-1 text-slate-600">Pembayaran {{ $order->paymentStatusLabel() }} · Rp {{ number_format((float) $order->total, 0, ',', '.') }}</p>
        @if ($order->discount_total > 0)
            <p class="text-sm text-emerald-700">Diskon voucher: Rp {{ number_format((float) $order->discount_total, 0, ',', '.') }}</p>
        @endif
    </div>

    @if ($order->cancellation_status !== 'none')
        <section class="mb-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
            <p class="font-semibold">Permintaan pembatalan: {{ ucfirst($order->cancellation_status) }}</p>
            <p class="mt-1">Alasan: {{ $order->cancellation_reason }}</p>
            @if ($order->cancellation_review_note)
                <p class="mt-1">Catatan admin: {{ $order->cancellation_review_note }}</p>
            @endif
            @if ($order->refund_reference)
                <p class="mt-1">Referensi refund: {{ $order->refund_reference }}</p>
            @endif
        </section>
    @endif

    @forelse ($order->sellerOrders as $sellerOrder)
        <section class="mb-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="font-bold text-slate-900">{{ $sellerOrder->store?->name ?? 'RumaHome' }}</h2>
                    <p class="text-sm text-slate-600">Pesanan toko {{ $sellerOrder->order_number }}</p>
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ ucfirst($sellerOrder->status) }}</span>
            </div>
            <ul class="mt-4 grid gap-2 text-sm text-slate-700">
                @foreach ($sellerOrder->items as $item)
                    <li>{{ $item->product_name }} × {{ $item->quantity }} — Rp {{ number_format((float) $item->line_total, 0, ',', '.') }}</li>
                @endforeach
            </ul>
            @if ($sellerOrder->status === 'shipped' && $order->payment_status === 'paid')
                <form method="POST" action="{{ route('orders.seller-orders.complete', [$order, $sellerOrder]) }}" class="mt-4">
                    @csrf
                    <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Saya sudah menerima pesanan</button>
                </form>
            @endif
            @if ($sellerOrder->status === 'completed')
                <div class="mt-4 grid gap-4">
                    @foreach ($sellerOrder->items as $item)
                        <div class="rounded-lg bg-slate-50 p-4">
                            <p class="font-semibold text-slate-800">{{ $item->product_name }}</p>
                            @if ($item->review)
                                <p class="mt-1 text-sm text-slate-600">Ulasan Anda: {{ ucfirst($item->review->status) }}</p>
                            @else
                                <form method="POST" action="{{ route('orders.items.reviews.store', [$order, $item]) }}" class="mt-3 grid gap-3">
                                    @csrf
                                    <label class="grid gap-1 text-sm font-medium text-slate-700">
                                        Rating
                                        <select name="rating" required class="w-32 rounded-lg border-slate-300">
                                            @for ($rating = 5; $rating >= 1; $rating--)
                                                <option value="{{ $rating }}">{{ $rating }} / 5</option>
                                            @endfor
                                        </select>
                                    </label>
                                    <label class="grid gap-1 text-sm font-medium text-slate-700">
                                        Ulasan
                                        <textarea name="comment" rows="3" maxlength="2000" required class="rounded-lg border-slate-300"></textarea>
                                    </label>
                                    <button type="submit" class="w-fit rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-white">Kirim ulasan</button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
            @if ($sellerOrder->tracking_number)
                <p class="mt-4 rounded-lg bg-slate-50 p-3 text-sm text-slate-700">Pengiriman {{ $sellerOrder->carrier }} · Nomor resi <strong>{{ $sellerOrder->tracking_number }}</strong></p>
            @endif
        </section>
    @empty
        <section class="rounded-xl border border-slate-200 bg-white p-5 text-slate-600">
            Pesanan ini dibuat sebelum pemisahan pesanan per toko. Nomor resi toko tidak tersedia.
        </section>
    @endforelse

    @if ($order->payment_status === 'pending' && $order->payment_url)
        <a href="{{ $order->payment_url }}" class="inline-flex rounded-lg bg-slate-900 px-5 py-3 font-semibold text-white hover:bg-slate-800">Lanjutkan pembayaran</a>
    @endif

    @if ($canRequestCancellation)
        <form method="POST" action="{{ route('orders.cancellation.store', $order) }}" class="mt-6 grid max-w-xl gap-3 rounded-xl border border-rose-200 bg-white p-5">
            @csrf
            <h2 class="font-bold text-slate-900">Ajukan pembatalan</h2>
            <p class="text-sm text-slate-600">Hanya dapat diajukan sebelum semua toko mengirim pesanan. Refund pesanan yang telah dibayar ditinjau admin dan diproses melalui Midtrans.</p>
            <label for="cancellation-reason" class="text-sm font-medium text-slate-700">Alasan</label>
            <textarea id="cancellation-reason" name="reason" rows="3" required maxlength="1000" class="rounded-lg border-slate-300"></textarea>
            <button type="submit" class="w-fit rounded-lg bg-rose-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-800">Kirim permintaan</button>
        </form>
    @endif
@endsection
