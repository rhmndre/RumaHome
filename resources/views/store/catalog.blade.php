@extends('layouts.store')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Katalog Produk</h1>
        <p class="mt-2 text-slate-600">Cari produk yang sesuai untuk rumah Anda.</p>
    </div>

    <form method="GET" action="{{ route('products.index') }}" class="mb-8 grid gap-3 sm:grid-cols-[1fr_16rem_auto]">
        <label class="sr-only" for="q">Cari produk</label>
        <input id="q" name="q" value="{{ request('q') }}" placeholder="Cari nama produk..." class="rounded-lg border-slate-300 bg-white focus:border-slate-500 focus:ring-slate-500">
        <label class="sr-only" for="category">Kategori</label>
        <select id="category" name="category" class="rounded-lg border-slate-300 bg-white focus:border-slate-500 focus:ring-slate-500">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-slate-900 px-5 py-2 font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">Cari</button>
    </form>

    @include('store.partials.product-grid', ['products' => $products])
    <div class="mt-8">{{ $products->links() }}</div>
@endsection
