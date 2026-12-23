@extends('layouts.store')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Wishlist saya</h1>
        <p class="mt-2 text-slate-600">Produk pilihan dari berbagai toko yang Anda simpan.</p>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($products as $product)
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <a href="{{ route('products.show', $product) }}" class="block">
                    @if ($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="h-48 w-full object-cover">
                    @else
                        <div class="grid h-48 place-items-center bg-slate-100 text-slate-500">Foto tidak tersedia</div>
                    @endif
                </a>
                <div class="grid gap-3 p-4">
                    @if ($product->store)
                        <a href="{{ route('stores.show', $product->store) }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900">{{ $product->store->name }}</a>
                    @endif
                    <a href="{{ route('products.show', $product) }}" class="font-semibold text-slate-900 hover:underline">{{ $product->name }}</a>
                    <p class="font-bold text-slate-900">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
                    <form method="POST" action="{{ route('wishlist.destroy', $product) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm font-semibold text-rose-700 hover:underline">Hapus dari wishlist</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-xl border border-slate-200 bg-white p-6 text-slate-600">Wishlist Anda masih kosong.</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $products->links() }}</div>
@endsection
