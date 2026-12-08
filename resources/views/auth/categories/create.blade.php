
@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Tambah Kategori</h2>

    <form action="{{ route('admin.categories.store') }}"
          method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Kategori</label>
            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name') }}"
                   required>

            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description"
                      class="form-control">{{ old('description') }}</textarea>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.categories.index') }}"
           class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
