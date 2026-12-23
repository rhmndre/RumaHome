@extends('layouts.store')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Katalog Produk</h1>
        <p class="mt-2 text-slate-600">Cari produk yang sesuai untuk rumah Anda.</p>
    </div>

    <form method="GET" action="{{ route('products.index') }}" class="mb-8 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-2 lg:grid-cols-4">
        <label class="grid gap-1 text-sm font-medium text-slate-700" for="q">Kata kunci
            <input id="q" name="q" value="{{ request('q') }}" placeholder="Nama produk..." class="rounded-lg border-slate-300 bg-white focus:border-slate-500 focus:ring-slate-500">
        </label>
        <label class="grid gap-1 text-sm font-medium text-slate-700" for="category">Kategori
            <select id="category" name="category" class="rounded-lg border-slate-300 bg-white focus:border-slate-500 focus:ring-slate-500">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="grid gap-1 text-sm font-medium text-slate-700" for="store">Toko
            <select id="store" name="store" class="rounded-lg border-slate-300 bg-white focus:border-slate-500 focus:ring-slate-500">
                <option value="">Semua toko</option>
                @foreach ($stores as $store)
                    <option value="{{ $store->id }}" @selected((string) request('store') === (string) $store->id)>{{ $store->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="grid gap-1 text-sm font-medium text-slate-700" for="sort">Urutkan
            <select id="sort" name="sort" class="rounded-lg border-slate-300 bg-white focus:border-slate-500 focus:ring-slate-500">
                <option value="latest" @selected(request('sort', 'latest') === 'latest')>Terbaru</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga terendah</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga tertinggi</option>
                <option value="name_asc" @selected(request('sort') === 'name_asc')>Nama A–Z</option>
            </select>
        </label>
        <label class="grid gap-1 text-sm font-medium text-slate-700" for="min_price">Harga minimum (Rp)
            <input id="min_price" type="number" min="0" step="0.01" name="min_price" value="{{ request('min_price') }}" class="rounded-lg border-slate-300">
        </label>
        <label class="grid gap-1 text-sm font-medium text-slate-700" for="max_price">Harga maksimum (Rp)
            <input id="max_price" type="number" min="0" step="0.01" name="max_price" value="{{ request('max_price') }}" class="rounded-lg border-slate-300">
        </label>
        <div class="flex items-end gap-3 lg:col-span-2">
            <button type="submit" class="rounded-lg bg-slate-900 px-5 py-2.5 font-semibold text-white transition hover:bg-slate-800">Terapkan filter</button>
            <a href="{{ route('products.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
        </div>
    </form>

    @include('store.partials.product-grid', ['products' => $products])
    <div class="mt-8">{{ $products->links() }}</div>
@endsection
