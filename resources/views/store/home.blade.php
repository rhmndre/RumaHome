@extends('layouts.store')

@section('content')
    <section class="relative isolate overflow-hidden rounded-3xl bg-slate-900 px-6 py-12 text-white shadow-xl shadow-slate-900/10 sm:px-10 sm:py-16">
        <div class="pointer-events-none absolute -bottom-36 -right-36 -z-10 h-96 w-96 rounded-full border-[32px] border-white/5"></div>
        <div class="pointer-events-none absolute -bottom-20 -right-20 -z-10 h-64 w-64 rounded-full border-[24px] border-white/5"></div>
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-300">Ruang nyaman dimulai di sini</p>
        <h1 class="mt-3 max-w-2xl text-3xl font-bold tracking-tight sm:text-5xl">Temukan furnitur dan dekorasi untuk rumah Anda</h1>
        <p class="mt-4 max-w-xl leading-7 text-slate-300">Pilih produk rumah berkualitas dengan proses belanja yang mudah.</p>
        <a href="{{ route('products.index') }}" class="mt-7 inline-flex rounded-lg bg-white px-5 py-3 font-semibold text-slate-900 shadow-sm transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-slate-900">Lihat semua produk</a>
    </section>

    @if ($featuredProducts->isNotEmpty())
        <section class="mt-10 sm:mt-12">
            <div class="mb-5">
                <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">Pilihan RumaHome</p>
                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Produk unggulan</h2>
            </div>
            @include('store.partials.product-grid', ['products' => $featuredProducts])
        </section>
    @endif

    @if ($campaigns->isNotEmpty())
        <section class="mt-10 sm:mt-12">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">Pilihan toko</p>
                    <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Promosi aktif</h2>
                </div>
                <a href="{{ route('campaigns.index') }}" class="font-semibold text-slate-700 hover:underline">Semua promosi</a>
            </div>
            <div class="grid gap-6">
                @foreach ($campaigns as $campaign)
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <h3 class="text-lg font-bold text-slate-900">{{ $campaign->name }}</h3>
                        @if ($campaign->description)
                            <p class="mt-1 text-sm text-slate-600">{{ $campaign->description }}</p>
                        @endif
                        <div class="mt-5">
                            @include('store.partials.product-grid', ['products' => $campaign->submissions->pluck('product')])
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <section class="mt-10 sm:mt-12">
        <div class="mb-5 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">Pilihan untuk rumah Anda</p>
                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Produk terbaru</h2>
            </div>
            <a href="{{ route('products.index') }}" class="font-semibold text-slate-700 transition hover:text-slate-950 hover:underline">Semua produk</a>
        </div>
        @include('store.partials.product-grid', ['products' => $products])
    </section>
@endsection
