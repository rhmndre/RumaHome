@extends('layouts.store')

@section('content')
    <section class="mb-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
            @if ($store->logo)
                <img src="{{ asset('storage/'.$store->logo) }}" alt="Logo {{ $store->name }}" class="h-20 w-20 rounded-xl object-cover">
            @else
                <div class="grid h-20 w-20 place-items-center rounded-xl bg-slate-100 text-2xl font-bold text-slate-700">{{ strtoupper(substr($store->name, 0, 1)) }}</div>
            @endif
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">Toko RumaHome</p>
                <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">{{ $store->name }}</h1>
                @if ($store->description) <p class="mt-2 text-slate-600">{{ $store->description }}</p> @endif
            </div>
        </div>
    </section>
    <h2 class="mb-4 text-xl font-bold text-slate-900">Produk toko</h2>
    @include('store.partials.product-grid', ['products' => $products])
    <div class="mt-8">{{ $products->links() }}</div>
@endsection
