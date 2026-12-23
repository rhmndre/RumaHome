@extends('layouts.store')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <a href="{{ route('seller.dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">← Dashboard seller</a>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Produk toko</h1>
        </div>
        <a href="{{ route('seller.products.create') }}" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Tambah produk</a>
    </div>
    <div class="grid gap-4">
        @forelse ($products as $product)
            <article class="flex flex-col justify-between gap-4 rounded-xl border border-slate-200 bg-white p-5 sm:flex-row sm:items-center">
                <div class="flex items-center gap-4">
                    @if ($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" alt="" class="h-16 w-16 rounded-lg object-cover">
                    @else
                        <div class="grid h-16 w-16 place-items-center rounded-lg bg-slate-100 text-xs text-slate-500">Foto</div>
                    @endif
                    <div>
                        <h2 class="font-semibold text-slate-900">{{ $product->name }}</h2>
                        <p class="text-sm text-slate-600">{{ $product->category->name }} · Stok {{ $product->stock }}</p>
                        <p class="mt-1 text-sm font-bold text-slate-900">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
                        @if ($product->moderation_status !== 'approved')
                            <p class="mt-2 text-xs font-medium text-amber-800">Moderasi: {{ ucfirst($product->moderation_status) }}@if ($product->moderation_note) · {{ $product->moderation_note }}@endif</p>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $product->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    <a href="{{ route('seller.products.edit', $product) }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Ubah</a>
                </div>
            </article>
        @empty
            <div class="rounded-xl border border-slate-200 bg-white p-6 text-slate-600">Belum ada produk di toko Anda.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $products->links() }}</div>
@endsection
