@extends('layouts.store')

@section('content')
    <h1 class="mb-6 text-3xl font-bold tracking-tight text-slate-900">Checkout</h1>
    <div class="grid gap-8 lg:grid-cols-[1fr_22rem]">
        <form method="POST" action="{{ route('checkout.store') }}" class="grid gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            <div>
                <label for="phone" class="mb-2 block font-medium text-slate-700">Nomor telepon</label>
                <input id="phone" name="phone" value="{{ old('phone') }}" required maxlength="32" class="w-full rounded-lg border-slate-300 bg-white focus:border-slate-500 focus:ring-slate-500">
                @error('phone') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="shipping_address" class="mb-2 block font-medium text-slate-700">Alamat pengiriman</label>
                <textarea id="shipping_address" name="shipping_address" rows="4" required maxlength="2000" class="w-full rounded-lg border-slate-300 bg-white focus:border-slate-500 focus:ring-slate-500">{{ old('shipping_address') }}</textarea>
                @error('shipping_address') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="notes" class="mb-2 block font-medium text-slate-700">Catatan (opsional)</label>
                <textarea id="notes" name="notes" rows="3" maxlength="500" class="w-full rounded-lg border-slate-300 bg-white focus:border-slate-500 focus:ring-slate-500">{{ old('notes') }}</textarea>
            </div>
            <p class="text-sm text-slate-600">Pesanan akan dibuat dengan status menunggu konfirmasi. Pembayaran belum diproses melalui sistem ini.</p>
            <button type="submit" class="rounded-lg bg-slate-900 px-5 py-3 font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">Buat pesanan</button>
        </form>

        <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900">Pesanan Anda</h2>
            <div class="mt-4 grid gap-3">
                @foreach ($cartItems as $cartItem)
                    <div class="flex justify-between gap-3 text-sm">
                        <span>{{ $cartItem->product->name }} × {{ $cartItem->quantity }}</span>
                        <span>Rp {{ number_format((float) $cartItem->product->price * $cartItem->quantity, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            <p class="mt-5 border-t border-slate-200 pt-4 font-bold">Total Rp {{ number_format($cartItems->sum(fn ($item) => (float) $item->product->price * $item->quantity), 0, ',', '.') }}</p>
        </aside>
    </div>
@endsection
