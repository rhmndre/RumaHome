@extends('layouts.store')

@section('content')
    <section class="rounded-2xl bg-emerald-900 px-6 py-12 text-white sm:px-10">
        <p class="text-sm font-semibold uppercase tracking-wide text-emerald-200">Rumah nyaman dimulai di sini</p>
        <h1 class="mt-3 max-w-2xl text-3xl font-bold sm:text-5xl">Temukan kebutuhan rumah Anda di RumaHome</h1>
        <p class="mt-4 max-w-xl text-emerald-100">Pilih produk rumah berkualitas dengan proses belanja yang mudah.</p>
        <a href="{{ route('products.index') }}" class="mt-7 inline-flex rounded-lg bg-white px-5 py-3 font-semibold text-emerald-900 hover:bg-emerald-50">Lihat semua produk</a>
    </section>

    <section class="mt-10">
        <div class="mb-5 flex items-center justify-between gap-4">
            <h2 class="text-2xl font-bold">Produk terbaru</h2>
            <a href="{{ route('products.index') }}" class="font-semibold text-emerald-800 hover:underline">Semua produk</a>
        </div>
        @include('store.partials.product-grid', ['products' => $products])
    </section>
@endsection
