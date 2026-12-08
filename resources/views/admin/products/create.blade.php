
@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Tambah Produk</h2>

    <form action="{{ route('admin.products.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="name"
                   class="form-control"
                   value="{{ old('name') }}" required>
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="category_id" class="form-control" required>
                <option value="">Pilih Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description"
                      class="form-control">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price"
                   class="form-control"
                   min="0" step="0.01"
                   value="{{ old('price') }}" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock"
                   class="form-control"
                   min="0"
                   value="{{ old('stock', 0) }}" required>
        </div>

        <div class="mb-3">
            <label>Foto Produk</label>
            <input type="file" name="image"
                   class="form-control"
                   accept="image/*">
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="is_active"
                   value="1" class="form-check-input"
                   id="is_active" checked>
            <label for="is_active" class="form-check-label">
                Produk aktif
            </label>
        </div>

        <button class="btn btn-primary">Simpan Produk</button>
        <a href="{{ route('admin.products.index') }}"
           class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
