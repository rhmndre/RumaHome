@extends('layouts.admin')

@section('title', 'Edit Kategori - RumaHome Admin')
@section('header', 'Edit Kategori')

@section('content')

    <div class="max-w-2xl mx-auto">
        <!-- Breadcrumb / Tombol Kembali Atas -->
        <div class="mb-4">
            <a href="{{ route('admin.categories.index') }}"
               class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Daftar Kategori
            </a>
        </div>

        <!-- Card Form -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Edit Kategori</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Perbarui informasi untuk kategori <span class="font-medium text-slate-700">{{ $category->name }}</span>.</p>
                </div>
                <span class="px-2.5 py-1 text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200 rounded-md">
                    Mode Edit
                </span>
            </div>

            <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="p-6 space-y-5">
                @csrf
                @method('PUT')

                <!-- Input Nama Kategori -->
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Nama Kategori <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $category->name) }}"
                           required
                           class="w-full px-3.5 py-2.5 text-sm rounded-lg border bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition
                                  {{ $errors->has('name') ? 'border-rose-400 focus:ring-rose-500/20 focus:border-rose-500' : 'border-slate-300 focus:ring-indigo-500/20 focus:border-indigo-500' }}">

                    @error('name')
                        <p class="mt-1.5 text-xs font-medium text-rose-600 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Input Deskripsi -->
                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Deskripsi <span class="text-xs font-normal text-slate-400">(Opsional)</span>
                    </label>
                    <textarea id="description"
                              name="description"
                              rows="4"
                              class="w-full px-3.5 py-2.5 text-sm rounded-lg border bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition
                                     {{ $errors->has('description') ? 'border-rose-400 focus:ring-rose-500/20 focus:border-rose-500' : 'border-slate-300 focus:ring-indigo-500/20 focus:border-indigo-500' }}">{{ old('description', $category->description) }}</textarea>

                    @error('description')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Aksi -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.categories.index') }}"
                       class="px-4 py-2.5 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-xs transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Update Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection