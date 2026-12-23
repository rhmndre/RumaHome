@extends('layouts.store')

@section('content')
    <div class="mb-7">
        <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">Pilihan toko</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Promosi aktif</h1>
        <p class="mt-2 text-slate-600">Temukan produk pilihan yang diajukan seller dan disetujui admin.</p>
    </div>
    <div class="grid gap-6">
        @forelse ($campaigns as $campaign)
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="mb-5">
                    <h2 class="text-xl font-bold text-slate-900">{{ $campaign->name }}</h2>
                    @if ($campaign->description)<p class="mt-1 text-slate-600">{{ $campaign->description }}</p>@endif
                    <p class="mt-2 text-xs text-slate-500">Berakhir {{ $campaign->ends_at->format('d/m/Y H:i') }}</p>
                </div>
                @include('store.partials.product-grid', ['products' => $campaign->submissions->pluck('product')])
            </section>
        @empty
            <div class="rounded-xl border border-slate-200 bg-white p-6 text-slate-600">Belum ada promosi yang aktif.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $campaigns->links() }}</div>
@endsection
