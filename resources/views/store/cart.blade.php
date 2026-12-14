@extends('layouts.store')

@section('content')
    <h1 class="mb-6 text-3xl font-bold tracking-tight text-slate-900">Keranjang Belanja</h1>
    @if ($cartItems->isEmpty())
        <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
            <p class="text-slate-600">Keranjang Anda masih kosong.</p>
            <a href="{{ route('products.index') }}" class="mt-4 inline-flex rounded-lg bg-slate-900 px-5 py-3 font-semibold text-white transition hover:bg-slate-800">Lihat produk</a>
        </div>
    @else
        <div class="grid gap-8 lg:grid-cols-[1fr_20rem]">
            <div class="grid gap-4">
                @foreach ($cartItems as $cartItem)
                    <article class="flex flex-col justify-between gap-4 rounded-xl border border-slate-200 bg-white p-4 sm:flex-row sm:items-center">
                        <div>
                            <a href="{{ route('products.show', $cartItem->product) }}" class="font-semibold text-slate-900 transition hover:text-slate-600">{{ $cartItem->product->name }}</a>
                            <p class="mt-1 text-sm text-slate-600">Rp {{ number_format((float) $cartItem->product->price, 0, ',', '.') }} · stok {{ $cartItem->product->stock }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <form method="POST" action="{{ route('cart.update', $cartItem) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <label class="sr-only" for="quantity-{{ $cartItem->id }}">Jumlah {{ $cartItem->product->name }}</label>
                                <input id="quantity-{{ $cartItem->id }}" type="number" name="quantity" min="1" max="99" value="{{ $cartItem->quantity }}" class="w-20 rounded-lg border-slate-300 bg-white focus:border-slate-500 focus:ring-slate-500">
                                <button type="submit" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium transition hover:bg-slate-50">Ubah</button>
                            </form>
                            <form method="POST" action="{{ route('cart.destroy', $cartItem) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-semibold text-red-700 hover:underline">Hapus</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
            <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Ringkasan</h2>
                <p class="mt-3 text-sm text-slate-600">{{ $cartItems->sum('quantity') }} item dalam keranjang</p>
                <a href="{{ route('checkout.index') }}" class="mt-5 block rounded-lg bg-slate-900 px-4 py-3 text-center font-semibold text-white transition hover:bg-slate-800">Lanjut ke checkout</a>
            </aside>
        </div>
    @endif
@endsection
