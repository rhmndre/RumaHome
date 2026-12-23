@extends('layouts.admin')

@section('title', 'Moderasi Ulasan - RumaHome Admin')
@section('header', 'Moderasi Ulasan Produk')

@section('content')
    <div class="grid gap-4">
        @forelse ($reviews as $review)
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-bold text-slate-900">{{ $review->product->name }}</h2>
                        <p class="mt-1 text-sm text-slate-600">{{ $review->user->name }} · Rating {{ $review->rating }}/5</p>
                        <p class="mt-3 whitespace-pre-line text-sm text-slate-700">{{ $review->comment }}</p>
                        @if ($review->moderation_note)
                            <p class="mt-2 text-sm text-slate-500">Catatan moderasi: {{ $review->moderation_note }}</p>
                        @endif
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ ucfirst($review->status) }}</span>
                </div>
                @if ($review->status === 'pending')
                    <div class="mt-4 grid gap-3 border-t border-slate-100 pt-4 sm:grid-cols-2">
                        <form method="POST" action="{{ route('admin.reviews.update', $review) }}" class="grid gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="approved">
                            <label class="grid gap-1 text-xs font-medium text-slate-600">
                                Catatan (opsional)
                                <input name="moderation_note" maxlength="1000" class="rounded-lg border-slate-300 text-sm">
                            </label>
                            <button type="submit" class="w-fit rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Setujui dan tampilkan</button>
                        </form>
                        <form method="POST" action="{{ route('admin.reviews.update', $review) }}" class="grid gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <label class="grid gap-1 text-xs font-medium text-slate-600">
                                Alasan penolakan
                                <input name="moderation_note" required maxlength="1000" class="rounded-lg border-slate-300 text-sm">
                            </label>
                            <button type="submit" class="w-fit rounded-lg bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800">Tolak ulasan</button>
                        </form>
                    </div>
                @endif
            </article>
        @empty
            <div class="rounded-xl border border-slate-200 bg-white p-6 text-slate-600">Belum ada ulasan.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $reviews->links() }}</div>
@endsection
