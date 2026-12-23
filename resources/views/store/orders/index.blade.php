@extends('layouts.store')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Pesanan saya</h1>
        <p class="mt-1 text-slate-600">Lihat status pembayaran dan pengiriman dari setiap toko.</p>
    </div>
    <div class="grid gap-4">
        @forelse ($orders as $order)
            <a href="{{ route('orders.show', $order) }}" class="block rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-slate-400">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-bold text-slate-900">{{ $order->order_number }}</h2>
                        <p class="mt-1 text-sm text-slate-600">{{ $order->created_at->format('d M Y H:i') }} · {{ $order->sellerOrders->count() }} pesanan toko</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-slate-600">Pembayaran: {{ $order->paymentStatusLabel() }}</p>
                        <p class="font-bold text-slate-900">Rp {{ number_format((float) $order->total, 0, ',', '.') }}</p>
                    </div>
                </div>
            </a>
        @empty
            <div class="rounded-xl border border-slate-200 bg-white p-6 text-slate-600">Anda belum memiliki pesanan.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
@endsection
