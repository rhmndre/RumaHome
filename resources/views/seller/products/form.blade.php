@extends('layouts.store')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('seller.products.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">← Produk toko</a>
        <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">{{ $product->exists ? 'Ubah produk' : 'Tambah produk' }}</h1>
        <form method="POST" action="{{ $product->exists ? route('seller.products.update', $product) : route('seller.products.store') }}" enctype="multipart/form-data" class="mt-6 grid gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @if ($product->exists) @method('PUT') @endif
            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama produk</label>
                <input id="name" name="name" value="{{ old('name', $product->name) }}" required maxlength="255" class="w-full rounded-lg border-slate-300 focus:border-slate-500 focus:ring-slate-500">
                @error('name') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="category_id" class="mb-1.5 block text-sm font-medium text-slate-700">Kategori</label>
                <select id="category_id" name="category_id" required class="w-full rounded-lg border-slate-300 focus:border-slate-500 focus:ring-slate-500">
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="price" class="mb-1.5 block text-sm font-medium text-slate-700">Harga (Rp)</label>
                    <input id="price" name="price" type="number" min="1" step="0.01" value="{{ old('price', $product->price) }}" required class="w-full rounded-lg border-slate-300 focus:border-slate-500 focus:ring-slate-500">
                    @error('price') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="stock" class="mb-1.5 block text-sm font-medium text-slate-700">Stok</label>
                    <input id="stock" name="stock" type="number" min="0" step="1" value="{{ old('stock', $product->stock ?? 0) }}" required class="w-full rounded-lg border-slate-300 focus:border-slate-500 focus:ring-slate-500">
                    @error('stock') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label for="description" class="mb-1.5 block text-sm font-medium text-slate-700">Deskripsi</label>
                <textarea id="description" name="description" rows="4" maxlength="5000" class="w-full rounded-lg border-slate-300 focus:border-slate-500 focus:ring-slate-500">{{ old('description', $product->description) }}</textarea>
                @error('description') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="image" class="mb-1.5 block text-sm font-medium text-slate-700">Foto produk</label>
                <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" class="block w-full text-sm text-slate-600">
                @error('image') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
            </div>
            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->exists ? $product->is_active : true)) class="rounded border-slate-300 text-slate-900 focus:ring-slate-500">
                Tampilkan produk di katalog
            </label>
            <button type="submit" class="w-fit rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Simpan produk</button>
        </form>
    </div>
@endsection
