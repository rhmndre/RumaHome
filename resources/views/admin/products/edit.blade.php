@extends('layouts.admin')

@section('title', 'Edit Produk - RumaHome Admin')
@section('header', 'Edit Produk')

@section('content')

    <div class="max-w-3xl mx-auto">
        <!-- Tombol Kembali Atas -->
        <div class="mb-4">
            <a href="{{ route('admin.products.index') }}"
               class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Daftar Produk
            </a>
        </div>

        <!-- Card Form -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Edit Produk</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Perbarui detail untuk <span class="font-medium text-slate-700">{{ $product->name }}</span>.</p>
                </div>
                <span class="px-2.5 py-1 text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200 rounded-md">
                    Mode Edit
                </span>
            </div>

            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                @csrf
                @method('PUT')

                <!-- Nama Produk & Kategori -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Nama Produk <span class="text-rose-500">*</span>
                        </label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name', $product->name) }}"
                               required
                               class="w-full px-3.5 py-2.5 text-sm rounded-lg border bg-white text-slate-800 focus:outline-none focus:ring-2 transition
                                      {{ $errors->has('name') ? 'border-rose-400 focus:ring-rose-500/20 focus:border-rose-500' : 'border-slate-300 focus:ring-indigo-500/20 focus:border-indigo-500' }}">
                        @error('name')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category_id" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Kategori <span class="text-rose-500">*</span>
                        </label>
                        <select id="category_id"
                                name="category_id"
                                required
                                class="w-full px-3.5 py-2.5 text-sm rounded-lg border bg-white text-slate-800 focus:outline-none focus:ring-2 transition
                                       {{ $errors->has('category_id') ? 'border-rose-400 focus:ring-rose-500/20 focus:border-rose-500' : 'border-slate-300 focus:ring-indigo-500/20 focus:border-indigo-500' }}">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Harga & Stok -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="price" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Harga Jual (Rp) <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-sm font-medium text-slate-400">
                                Rp
                            </span>
                            <input type="number"
                                   id="price"
                                   name="price"
                                   value="{{ old('price', $product->price) }}"
                                   min="0"
                                   required
                                   class="w-full pl-10 pr-3.5 py-2.5 text-sm rounded-lg border bg-white text-slate-800 focus:outline-none focus:ring-2 transition
                                          {{ $errors->has('price') ? 'border-rose-400 focus:ring-rose-500/20 focus:border-rose-500' : 'border-slate-300 focus:ring-indigo-500/20 focus:border-indigo-500' }}">
                        </div>
                        @error('price')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="stock" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Stok Tersedia <span class="text-rose-500">*</span>
                        </label>
                        <input type="number"
                               id="stock"
                               name="stock"
                               value="{{ old('stock', $product->stock) }}"
                               min="0"
                               required
                               class="w-full px-3.5 py-2.5 text-sm rounded-lg border bg-white text-slate-800 focus:outline-none focus:ring-2 transition
                                      {{ $errors->has('stock') ? 'border-rose-400 focus:ring-rose-500/20 focus:border-rose-500' : 'border-slate-300 focus:ring-indigo-500/20 focus:border-indigo-500' }}">
                        @error('stock')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Upload Gambar (Menampilkan Gambar Lama / Baru) -->
                <div>
                    <label for="image" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Foto Produk <span class="text-xs font-normal text-slate-400">(Biarkan kosong jika tidak ingin mengganti foto)</span>
                    </label>
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 p-4 rounded-xl border border-dashed border-slate-300 bg-slate-50/70">
                        @if($product->image)
                            <img id="imagePreview"
                                 src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="w-20 h-20 rounded-lg object-cover border border-slate-200 bg-white shrink-0">
                        @else
                            <img id="imagePreview"
                                 src="#"
                                 alt="Preview"
                                 class="hidden w-20 h-20 rounded-lg object-cover border border-slate-200 bg-white shrink-0">
                        @endif

                        <div class="flex-1">
                            <input type="file"
                                   id="image"
                                   name="image"
                                   accept="image/*"
                                   onchange="previewImage(event)"
                                   class="block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                            <p class="text-xs text-slate-400 mt-1.5">Format JPG, PNG, atau WEBP. Maksimal 2MB.</p>
                        </div>
                    </div>
                    @error('image')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deskripsi Produk -->
                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Deskripsi Produk <span class="text-xs font-normal text-slate-400">(Opsional)</span>
                    </label>
                    <textarea id="description"
                              name="description"
                              rows="4"
                              class="w-full px-3.5 py-2.5 text-sm rounded-lg border bg-white text-slate-800 focus:outline-none focus:ring-2 transition
                                     {{ $errors->has('description') ? 'border-rose-400 focus:ring-rose-500/20 focus:border-rose-500' : 'border-slate-300 focus:ring-indigo-500/20 focus:border-indigo-500' }}">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Aksi -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.products.index') }}"
                       class="px-4 py-2.5 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-xs transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Update Produk
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('imagePreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush