
@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Edit Produk</h2>

    <form action="{{ route('admin.products.update', $product) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="name"
                   class="form-control"
                   value="{{ old('name', $product->name) }}" required>
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="category_id" class="form-control" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id', $product->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description"
                      class="form-control">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price"
                   class="form-control" min="0" step="0.01"
                   value="{{ old('price', $product->price) }}" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock"
                   class="form-control" min="0"
                   value="{{ old('stock', $product->stock) }}" required>
        </div>

        <div class="mb-3">
            <label>Foto Produk</label>
            @if($product->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $product->image) }}"
                         width="100" alt="Foto produk">
                </div>
            @endif
            <input type="file" name="image"
                   class="form-control" accept="image/*">
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="is_active"
                   value="1" class="form-check-input"
                   id="is_active"
                   @checked(old('is_active', $product->is_active))>
            <label for="is_active" class="form-check-label">
                Produk aktif
            </label>
        </div>

        <button class="btn btn-success">Update Produk</button>
        <a href="{{ route('admin.products.index') }}"
           class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
