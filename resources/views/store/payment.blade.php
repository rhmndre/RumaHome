@extends('layouts.store')

@section('content')
    <div class="mx-auto grid max-w-2xl gap-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                {{ $order->payment_status === 'paid' ? 'Invoice Pembayaran' : 'Status Pembayaran' }}
            </h1>
            <p class="mt-2 text-sm text-slate-600">Pesanan {{ $order->order_number }}</p>
            <p class="mt-1 text-sm text-slate-600">Tanggal pesanan {{ $order->created_at->format('d-m-Y H:i') }}</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
            <p class="font-semibold text-slate-800">Status: {{ $order->paymentStatusLabel() }}</p>
            <p class="mt-1 text-sm text-slate-600">
                @if ($order->payment_status === 'pending')
                    Pembayaran masih menunggu konfirmasi. Status diperiksa otomatis dari Midtrans.
                @elseif ($order->payment_status === 'paid')
                    Pembayaran berhasil. Pesanan Anda sedang diproses.
                @elseif ($order->payment_status === 'expired')
                    Batas waktu pembayaran telah berakhir dan pesanan dibatalkan.
                @elseif ($order->payment_status === 'refunded')
                    Pembayaran telah dikembalikan.
                @elseif ($order->payment_status === 'partially_refunded')
                    Sebagian pembayaran telah dikembalikan.
                @else
                    Pembayaran gagal atau dibatalkan.
                @endif
            </p>
        </div>

        <section class="grid gap-4 rounded-xl border border-slate-200 p-4">
            <h2 class="font-semibold text-slate-900">Rincian barang</h2>
            <ul class="grid gap-4">
                @foreach ($order->items as $item)
                    <li class="flex items-start justify-between gap-4 text-sm">
                        <div>
                            <p class="font-medium text-slate-800">{{ $item->product_name }}</p>
                            <p class="mt-1 text-slate-600">
                                {{ $item->quantity }} × Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}
                            </p>
                        </div>
                        <span class="shrink-0 font-medium text-slate-800">
                            Rp {{ number_format((float) $item->line_total, 0, ',', '.') }}
                        </span>
                    </li>
                @endforeach
            </ul>
            @if ($order->discount_total > 0)
                <div class="flex justify-between gap-4 border-t border-slate-200 pt-3 text-sm text-emerald-700">
                    <span>Diskon voucher</span>
                    <span>- Rp {{ number_format((float) $order->discount_total, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between gap-4 border-t border-slate-200 pt-3 font-bold text-slate-900">
                <span>Total pembayaran</span>
                <span>Rp {{ number_format((float) $order->total, 0, ',', '.') }}</span>
            </div>
        </section>

        @if ($order->payment_status === 'pending' && $order->payment_url)
            <a href="{{ $order->payment_url }}" class="rounded-lg bg-slate-900 px-5 py-3 text-center font-semibold text-white transition hover:bg-slate-800">
                Lanjutkan Pembayaran
            </a>
        @endif

        @if ($order->payment_status === 'paid')
            <a href="{{ route('orders.show', $order) }}" class="rounded-lg border border-slate-300 px-5 py-3 text-center font-semibold text-slate-700 transition hover:bg-slate-50">
                Lihat detail dan pengiriman pesanan
            </a>
        @endif

        <a href="{{ route('home') }}" class="text-center text-sm font-medium text-slate-700 hover:text-slate-900">
            Kembali ke beranda
        </a>
    </div>

    @if ($order->payment_status === 'pending')
        <p id="payment-status-message" class="mx-auto mt-4 max-w-2xl text-center text-sm text-slate-600" role="status">
            Memeriksa status pembayaran secara otomatis...
        </p>

        <script>
            (() => {
                const statusUrl = @json(route('orders.payment.refresh', $order));
                const statusMessage = document.getElementById('payment-status-message');
                let checks = 0;

                const refreshStatus = async () => {
                    try {
                        const response = await fetch(statusUrl, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                        });

                        if (!response.ok) {
                            throw new Error(`Payment status request failed with status ${response.status}.`);
                        }

                        const result = await response.json();

                        if (result.payment_status !== 'pending') {
                            window.location.reload();

                            return;
                        }

                        statusMessage.textContent = 'Pembayaran masih menunggu konfirmasi Midtrans.';
                    } catch (error) {
                        console.error('Unable to verify payment status.', error);
                        statusMessage.textContent = 'Status belum dapat diperiksa. Sistem akan mencoba kembali.';
                    }

                    checks += 1;
                    window.setTimeout(refreshStatus, checks < 12 ? 5000 : 30000);
                };

                window.setTimeout(refreshStatus, 3000);
            })();
        </script>
    @endif
@endsection
