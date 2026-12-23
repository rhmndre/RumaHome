@extends('layouts.store')

@section('content')
    <div class="grid gap-8 md:grid-cols-2">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            @if ($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="h-full max-h-[34rem] w-full object-cover">
            @else
                <div class="flex min-h-80 items-center justify-center bg-slate-100 text-slate-400">Foto tidak tersedia</div>
            @endif
        </div>
        <section>
            <a href="{{ route('products.index') }}" class="text-sm font-semibold text-slate-700 transition hover:text-slate-950 hover:underline">← Kembali ke katalog</a>
            <p class="mt-6 text-sm text-slate-500">{{ $product->category->name }}</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ $product->name }}</h1>
            <p class="mt-4 text-2xl font-bold text-slate-900">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
            <p class="mt-2 text-sm text-slate-600">Stok tersedia: {{ $product->stock }}</p>
            @if ($product->store)
                <p class="mt-2 text-sm text-slate-600">
                    Dijual oleh <a href="{{ route('stores.show', $product->store) }}" class="font-semibold text-slate-900 hover:underline">{{ $product->store->name }}</a>
                </p>
            @endif
            @if ($product->description)
                <p class="mt-6 whitespace-pre-line text-slate-700">{{ $product->description }}</p>
            @endif
            @auth
                <form method="POST" action="{{ route('wishlist.store', $product) }}" class="mt-5">
                    @csrf
                    <button type="submit" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Simpan ke wishlist
                    </button>
                </form>
            @endauth
            @if ($product->stock > 0)
                @auth
                    <form method="POST" action="{{ route('cart.store') }}" class="mt-8 flex flex-wrap items-end gap-3">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <label class="grid gap-2 text-sm font-medium">
                            Jumlah
                            <input type="number" name="quantity" min="1" max="{{ min(99, $product->stock) }}" value="1" class="w-24 rounded-lg border-slate-300 bg-white focus:border-slate-500 focus:ring-slate-500">
                        </label>
                        <button type="submit" class="rounded-lg bg-slate-900 px-5 py-3 font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">Tambah ke keranjang</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="mt-8 inline-flex rounded-lg bg-slate-900 px-5 py-3 font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">Masuk untuk membeli</a>
                @endauth
            @else
                <p class="mt-8 rounded-lg bg-amber-100 p-4 text-amber-900">Stok produk sedang habis.</p>
            @endif
        </section>
    </div>

    <section class="mt-10 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-bold text-slate-900">Ulasan pembeli</h2>
            <p class="text-sm font-semibold text-slate-700">
                @if ($averageRating !== null)
                    {{ number_format((float) $averageRating, 1) }} / 5 · {{ $reviews->total() }} ulasan
                @else
                    Belum ada ulasan
                @endif
            </p>
        </div>
        <div class="mt-5 grid gap-4">
            @forelse ($reviews as $review)
                <article class="border-t border-slate-100 pt-4">
                    <p class="font-semibold text-slate-800">{{ $review->user->name }} · {{ $review->rating }}/5</p>
                    <p class="mt-2 whitespace-pre-line text-sm text-slate-600">{{ $review->comment }}</p>
                </article>
            @empty
                <p class="text-sm text-slate-500">Belum ada ulasan yang dipublikasikan.</p>
            @endforelse
        </div>
        <div class="mt-5">{{ $reviews->links() }}</div>
    </section>
@endsection
