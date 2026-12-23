@extends('layouts.store')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('seller.dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">← Dashboard seller</a>
        <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Profil toko</h1>
        <form method="POST" action="{{ route('seller.store.update') }}" enctype="multipart/form-data" class="mt-6 grid gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama toko</label>
                <input id="name" name="name" value="{{ old('name', $store->name) }}" required maxlength="150" class="w-full rounded-lg border-slate-300 focus:border-slate-500 focus:ring-slate-500">
                @error('name') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="slug" class="mb-1.5 block text-sm font-medium text-slate-700">URL toko (slug)</label>
                <input id="slug" name="slug" value="{{ old('slug', $store->slug) }}" required maxlength="180" class="w-full rounded-lg border-slate-300 focus:border-slate-500 focus:ring-slate-500">
                @error('slug') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="description" class="mb-1.5 block text-sm font-medium text-slate-700">Deskripsi</label>
                <textarea id="description" name="description" rows="4" maxlength="2000" class="w-full rounded-lg border-slate-300 focus:border-slate-500 focus:ring-slate-500">{{ old('description', $store->description) }}</textarea>
                @error('description') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="address" class="mb-1.5 block text-sm font-medium text-slate-700">Alamat usaha</label>
                <textarea id="address" name="address" rows="3" required maxlength="1000" class="w-full rounded-lg border-slate-300 focus:border-slate-500 focus:ring-slate-500">{{ old('address', $store->address) }}</textarea>
                @error('address') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="logo" class="mb-1.5 block text-sm font-medium text-slate-700">Logo toko (opsional)</label>
                <input id="logo" name="logo" type="file" accept=".jpg,.jpeg,.png,.webp" class="block w-full text-sm text-slate-600">
                @error('logo') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-fit rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Simpan profil</button>
        </form>
    </div>
@endsection
