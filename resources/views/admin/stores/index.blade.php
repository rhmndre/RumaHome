@extends('layouts.admin')

@section('title', 'Verifikasi Toko - RumaHome Admin')
@section('header', 'Verifikasi Toko Seller')

@section('content')
    <div class="grid gap-4">
        @forelse ($stores as $store)
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">{{ $store->name }}</h2>
                        <p class="text-sm text-slate-600">{{ $store->owner->name }} · {{ $store->owner->email }}</p>
                        <p class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $store->description }}</p>
                        <p class="mt-2 text-sm text-slate-600">Alamat: {{ $store->address }}</p>
                        <p class="mt-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Status: {{ ucfirst($store->status) }}</p>
                        @if ($store->review_note)
                            <p class="mt-2 text-sm text-slate-600">Catatan: {{ $store->review_note }}</p>
                        @endif
                    </div>
                    @if ($store->status === 'pending')
                        <div class="flex flex-wrap gap-2">
                            <form method="POST" action="{{ route('admin.stores.update', $store) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="verified">
                                <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Verifikasi</button>
                            </form>
                            <form method="POST" action="{{ route('admin.stores.update', $store) }}" class="flex gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <input name="review_note" aria-label="Alasan penolakan" placeholder="Alasan penolakan" maxlength="1000" class="w-48 rounded-lg border-slate-300 text-sm">
                                <button type="submit" class="rounded-lg bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800">Tolak</button>
                            </form>
                        </div>
                    @elseif ($store->status === 'verified')
                        <form method="POST" action="{{ route('admin.stores.update', $store) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="suspended">
                            <button type="submit" class="rounded-lg border border-rose-300 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">Tangguhkan</button>
                        </form>
                    @elseif ($store->status === 'suspended')
                        <form method="POST" action="{{ route('admin.stores.update', $store) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="verified">
                            <button type="submit" class="rounded-lg border border-emerald-300 px-4 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-50">Aktifkan kembali</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="rounded-xl border border-slate-200 bg-white p-6 text-slate-600">Belum ada pengajuan toko.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $stores->links() }}</div>
@endsection
