@extends('layouts.store')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Alamat pengiriman</h1>
        <p class="mt-2 text-slate-600">Simpan alamat untuk mempercepat proses checkout.</p>
    </div>

    <form method="POST" action="{{ route('addresses.store') }}" class="mb-8 grid gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        <h2 class="text-lg font-bold text-slate-900">Tambah alamat</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                Label alamat
                <input name="label" value="{{ old('label') }}" required maxlength="100" placeholder="Rumah, kantor" class="rounded-lg border-slate-300">
            </label>
            <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                Nama penerima
                <input name="recipient_name" value="{{ old('recipient_name') }}" required maxlength="255" class="rounded-lg border-slate-300">
            </label>
            <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                Nomor telepon
                <input name="phone" value="{{ old('phone') }}" required maxlength="32" class="rounded-lg border-slate-300">
            </label>
            <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                Kode pos
                <input name="postal_code" value="{{ old('postal_code') }}" required maxlength="20" class="rounded-lg border-slate-300">
            </label>
            <label class="grid gap-1.5 text-sm font-medium text-slate-700 sm:col-span-2">
                Alamat lengkap
                <textarea name="address_line" rows="3" required maxlength="2000" class="rounded-lg border-slate-300">{{ old('address_line') }}</textarea>
            </label>
            <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                Kota/Kabupaten
                <input name="city" value="{{ old('city') }}" required maxlength="100" class="rounded-lg border-slate-300">
            </label>
            <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                Provinsi
                <input name="province" value="{{ old('province') }}" required maxlength="100" class="rounded-lg border-slate-300">
            </label>
        </div>
        <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
            <input type="checkbox" name="is_default" value="1" class="rounded border-slate-300 text-slate-900">
            Jadikan alamat utama
        </label>
        <button type="submit" class="w-fit rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Simpan alamat</button>
    </form>

    <div class="grid gap-5">
        @forelse ($addresses as $address)
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('addresses.update', $address) }}" class="grid gap-5">
                    @csrf
                    @method('PUT')
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="text-lg font-bold text-slate-900">{{ $address->label }}</h2>
                        @if ($address->is_default)
                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">Alamat utama</span>
                        @endif
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                            Label alamat
                            <input name="label" value="{{ $address->label }}" required maxlength="100" class="rounded-lg border-slate-300">
                        </label>
                        <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                            Nama penerima
                            <input name="recipient_name" value="{{ $address->recipient_name }}" required maxlength="255" class="rounded-lg border-slate-300">
                        </label>
                        <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                            Nomor telepon
                            <input name="phone" value="{{ $address->phone }}" required maxlength="32" class="rounded-lg border-slate-300">
                        </label>
                        <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                            Kode pos
                            <input name="postal_code" value="{{ $address->postal_code }}" required maxlength="20" class="rounded-lg border-slate-300">
                        </label>
                        <label class="grid gap-1.5 text-sm font-medium text-slate-700 sm:col-span-2">
                            Alamat lengkap
                            <textarea name="address_line" rows="3" required maxlength="2000" class="rounded-lg border-slate-300">{{ $address->address_line }}</textarea>
                        </label>
                        <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                            Kota/Kabupaten
                            <input name="city" value="{{ $address->city }}" required maxlength="100" class="rounded-lg border-slate-300">
                        </label>
                        <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                            Provinsi
                            <input name="province" value="{{ $address->province }}" required maxlength="100" class="rounded-lg border-slate-300">
                        </label>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                            <input type="checkbox" name="is_default" value="1" @checked($address->is_default) class="rounded border-slate-300 text-slate-900">
                            Jadikan alamat utama
                        </label>
                        <button type="submit" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Simpan perubahan</button>
                    </div>
                </form>
                <form method="POST" action="{{ route('addresses.destroy', $address) }}" class="mt-3">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-lg border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">Hapus alamat</button>
                </form>
            </article>
        @empty
            <div class="rounded-xl border border-slate-200 bg-white p-6 text-slate-600">Anda belum menyimpan alamat pengiriman.</div>
        @endforelse
    </div>
@endsection
