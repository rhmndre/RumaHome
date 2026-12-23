<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
    @forelse ($products as $product)
        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <a href="{{ route('products.show', $product) }}" class="block">
                @if ($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="h-52 w-full object-cover">
                @else
                    <div class="flex h-52 items-center justify-center bg-slate-100 text-slate-400">Foto tidak tersedia</div>
                @endif
            </a>
            <div class="p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $product->category->name }}</p>
                <a href="{{ route('products.show', $product) }}" class="mt-1 block font-semibold text-slate-900 transition hover:text-slate-600">{{ $product->name }}</a>
                <p class="mt-2 font-bold text-slate-900">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
                @if ($product->store)
                    <a href="{{ route('stores.show', $product->store) }}" class="mt-1 text-xs text-slate-500 hover:text-slate-800">
                        Toko: {{ $product->store->name }}
                    </a>
                @endif
            </div>
        </article>
    @empty
        <p class="col-span-full rounded-lg bg-white p-6 text-slate-600">Belum ada produk yang tersedia.</p>
    @endforelse
</div>
