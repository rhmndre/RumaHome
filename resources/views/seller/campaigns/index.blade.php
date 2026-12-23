@extends('layouts.store')

@section('content')
    <div class="mb-6">
        <a href="{{ route('seller.dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">← Dashboard seller</a>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Pengajuan promosi</h1>
        <p class="mt-1 text-slate-600">Pilih kampanye aktif dan ajukan produk yang sudah disetujui. Kampanye ini menampilkan produk, bukan mengubah harganya.</p>
    </div>

    <div class="grid gap-5">
        @forelse ($campaigns as $campaign)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">{{ $campaign->name }}</h2>
                        @if ($campaign->description)
                            <p class="mt-1 text-sm text-slate-600">{{ $campaign->description }}</p>
                        @endif
                        <p class="mt-2 text-xs text-slate-500">Berakhir {{ $campaign->ends_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                @if ($products->isNotEmpty())
                    <form method="POST" action="{{ route('seller.campaigns.store') }}" class="mt-4 flex flex-col gap-3 border-t border-slate-100 pt-4 sm:flex-row">
                        @csrf
                        <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">
                        <label class="sr-only" for="product-{{ $campaign->id }}">Produk</label>
                        <select id="product-{{ $campaign->id }}" name="product_id" required class="min-w-0 flex-1 rounded-lg border-slate-300">
                            <option value="">Pilih produk untuk diajukan</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Ajukan produk</button>
                    </form>
                @else
                    <p class="mt-4 text-sm text-slate-500">Belum ada produk aktif yang disetujui untuk diajukan.</p>
                @endif
                @foreach ($campaign->submissions as $submission)
                    <p class="mt-3 text-sm text-slate-600">{{ $submission->product->name }} · {{ ucfirst($submission->status) }}</p>
                @endforeach
            </article>
        @empty
            <div class="rounded-xl border border-slate-200 bg-white p-6 text-slate-600">Belum ada kampanye yang sedang aktif.</div>
        @endforelse
    </div>

    <section class="mt-10">
        <h2 class="mb-4 text-xl font-bold text-slate-900">Riwayat pengajuan</h2>
        <div class="grid gap-3">
            @forelse ($submissions as $submission)
                <article class="rounded-xl border border-slate-200 bg-white p-4">
                    <div class="flex flex-wrap justify-between gap-3">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $submission->product->name }} · {{ $submission->campaign->name }}</p>
                            @if ($submission->review_note)
                                <p class="mt-1 text-sm text-slate-600">Catatan admin: {{ $submission->review_note }}</p>
                            @endif
                        </div>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ ucfirst($submission->status) }}</span>
                    </div>
                </article>
            @empty
                <p class="rounded-xl border border-slate-200 bg-white p-5 text-sm text-slate-600">Belum ada pengajuan promosi.</p>
            @endforelse
        </div>
        <div class="mt-5">{{ $submissions->links() }}</div>
    </section>
@endsection
