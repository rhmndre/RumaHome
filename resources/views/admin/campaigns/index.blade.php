@extends('layouts.admin')

@section('title', 'Kampanye Promosi - RumaHome Admin')
@section('header', 'Kampanye Promosi')

@section('content')
    <form method="POST" action="{{ route('admin.campaigns.store') }}" class="mb-8 grid gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm md:grid-cols-2">
        @csrf
        <h2 class="text-lg font-bold text-slate-900 md:col-span-2">Buat kampanye</h2>
        <label class="grid gap-1 text-sm font-medium text-slate-700">Nama kampanye
            <input name="name" required maxlength="150" value="{{ old('name') }}" class="rounded-lg border-slate-300">
        </label>
        <label class="grid gap-1 text-sm font-medium text-slate-700">Status awal
            <select name="status" class="rounded-lg border-slate-300">
                <option value="draft">Draft</option>
                <option value="active">Aktif</option>
            </select>
        </label>
        <label class="grid gap-1 text-sm font-medium text-slate-700 md:col-span-2">Deskripsi
            <textarea name="description" rows="2" maxlength="2000" class="rounded-lg border-slate-300">{{ old('description') }}</textarea>
        </label>
        <label class="grid gap-1 text-sm font-medium text-slate-700">Mulai
            <input type="datetime-local" name="starts_at" required value="{{ old('starts_at') }}" class="rounded-lg border-slate-300">
        </label>
        <label class="grid gap-1 text-sm font-medium text-slate-700">Selesai
            <input type="datetime-local" name="ends_at" required value="{{ old('ends_at') }}" class="rounded-lg border-slate-300">
        </label>
        <button type="submit" class="w-fit rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Buat kampanye</button>
    </form>

    <div class="grid gap-5">
        @forelse ($campaigns as $campaign)
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-bold text-slate-900">{{ $campaign->name }}</h2>
                        <p class="mt-1 text-sm text-slate-600">{{ $campaign->starts_at->format('d/m/Y H:i') }} – {{ $campaign->ends_at->format('d/m/Y H:i') }}</p>
                        @if ($campaign->description)<p class="mt-2 text-sm text-slate-600">{{ $campaign->description }}</p>@endif
                    </div>
                    <form method="POST" action="{{ route('admin.campaigns.update', $campaign) }}" class="flex items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="rounded-lg border-slate-300 text-sm">
                            @foreach (['draft' => 'Draft', 'active' => 'Aktif', 'cancelled' => 'Dibatalkan'] as $value => $label)
                                <option value="{{ $value }}" @selected($campaign->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Simpan</button>
                    </form>
                </div>
                <div class="mt-4 grid gap-3 border-t border-slate-100 pt-4">
                    @forelse ($campaign->submissions as $submission)
                        <div class="flex flex-col justify-between gap-3 rounded-lg bg-slate-50 p-4 sm:flex-row sm:items-center">
                            <div>
                                <p class="font-semibold text-slate-800">{{ $submission->product->name }}</p>
                                <p class="text-sm text-slate-600">Toko {{ $submission->store->name }} · {{ ucfirst($submission->status) }}</p>
                                @if ($submission->review_note)<p class="mt-1 text-xs text-slate-500">{{ $submission->review_note }}</p>@endif
                            </div>
                            @if ($submission->status === 'pending')
                                <div class="flex flex-wrap gap-2">
                                    <form method="POST" action="{{ route('admin.campaigns.submissions.update', [$campaign, $submission]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="approved">
                                        <button class="rounded-lg bg-emerald-700 px-3 py-2 text-xs font-semibold text-white">Setujui</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.campaigns.submissions.update', [$campaign, $submission]) }}" class="flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <input name="review_note" required maxlength="1000" placeholder="Alasan" class="w-36 rounded-lg border-slate-300 text-xs">
                                        <button class="rounded-lg bg-rose-700 px-3 py-2 text-xs font-semibold text-white">Tolak</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada pengajuan dari seller.</p>
                    @endforelse
                </div>
            </article>
        @empty
            <div class="rounded-xl border border-slate-200 bg-white p-6 text-slate-600">Belum ada kampanye.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $campaigns->links() }}</div>
@endsection
