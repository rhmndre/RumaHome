@extends('layouts.store')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-6">
            <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">Kemitraan RumaHome</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Pengajuan toko seller</h1>
            <p class="mt-2 text-slate-600">Lengkapi informasi toko. Produk dan dashboard seller tersedia setelah admin memverifikasi pengajuan.</p>
        </div>

        @if ($store && $store->status !== 'rejected')
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Status pengajuan</p>
                <h2 class="mt-1 text-xl font-bold text-slate-900">{{ $store->name }}</h2>
                <p class="mt-3 inline-flex rounded-full px-3 py-1 text-sm font-semibold {{ $store->status === 'verified' ? 'bg-emerald-100 text-emerald-800' : ($store->status === 'suspended' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                    {{ match ($store->status) { 'verified' => 'Terverifikasi', 'suspended' => 'Ditangguhkan', default => 'Menunggu verifikasi' } }}
                </p>
                @if ($store->review_note)
                    <p class="mt-4 rounded-lg bg-slate-50 p-4 text-sm text-slate-700">{{ $store->review_note }}</p>
                @endif
                @if ($store->status === 'verified')
                    <a href="{{ route('seller.dashboard') }}" class="mt-5 inline-flex rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Buka dashboard toko</a>
                @endif
            </section>
        @else
            <form method="POST" action="{{ route('seller.apply.store') }}" class="grid gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                @csrf
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama toko</label>
                    <input id="name" name="name" value="{{ old('name', $store?->name) }}" required maxlength="150" class="w-full rounded-lg border-slate-300 focus:border-slate-500 focus:ring-slate-500">
                    @error('name') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="description" class="mb-1.5 block text-sm font-medium text-slate-700">Deskripsi toko</label>
                    <textarea id="description" name="description" rows="4" maxlength="2000" class="w-full rounded-lg border-slate-300 focus:border-slate-500 focus:ring-slate-500">{{ old('description', $store?->description) }}</textarea>
                    @error('description') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="address" class="mb-1.5 block text-sm font-medium text-slate-700">Alamat usaha</label>
                    <textarea id="address" name="address" rows="3" required maxlength="1000" class="w-full rounded-lg border-slate-300 focus:border-slate-500 focus:ring-slate-500">{{ old('address', $store?->address) }}</textarea>
                    @error('address') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-fit rounded-lg bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">Kirim untuk verifikasi</button>
            </form>
        @endif
    </div>
@endsection
