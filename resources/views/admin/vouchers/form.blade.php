@extends('layouts.admin')

@section('title', ($voucher->exists ? 'Ubah' : 'Tambah').' Voucher - RumaHome Admin')
@section('header', $voucher->exists ? 'Ubah Voucher' : 'Tambah Voucher')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.vouchers.index') }}" class="text-sm font-semibold text-slate-600 hover:underline">← Kembali ke voucher</a>
        <form method="POST" action="{{ $voucher->exists ? route('admin.vouchers.update', $voucher) : route('admin.vouchers.store') }}" class="mt-5 grid gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @if ($voucher->exists) @method('PUT') @endif
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                    Kode voucher
                    <input name="code" value="{{ old('code', $voucher->code) }}" required maxlength="50" class="rounded-lg border-slate-300 uppercase">
                </label>
                <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                    Jenis diskon
                    <select name="discount_type" required class="rounded-lg border-slate-300">
                        <option value="fixed" @selected(old('discount_type', $voucher->discount_type) === 'fixed')>Nominal tetap (Rp)</option>
                        <option value="percentage" @selected(old('discount_type', $voucher->discount_type) === 'percentage')>Persentase (%)</option>
                    </select>
                </label>
                <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                    Nilai diskon
                    <input name="discount_value" type="number" min="0.01" step="0.01" value="{{ old('discount_value', $voucher->discount_value) }}" required class="rounded-lg border-slate-300">
                </label>
                <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                    Minimum subtotal (Rp)
                    <input name="minimum_subtotal" type="number" min="0" step="0.01" value="{{ old('minimum_subtotal', $voucher->minimum_subtotal ?? 0) }}" required class="rounded-lg border-slate-300">
                </label>
                <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                    Batas diskon maksimum (opsional, Rp)
                    <input name="maximum_discount" type="number" min="0.01" step="0.01" value="{{ old('maximum_discount', $voucher->maximum_discount) }}" class="rounded-lg border-slate-300">
                </label>
                <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                    Maksimum penggunaan total (opsional)
                    <input name="maximum_redemptions" type="number" min="1" step="1" value="{{ old('maximum_redemptions', $voucher->maximum_redemptions) }}" class="rounded-lg border-slate-300">
                </label>
                <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                    Maksimum penggunaan per akun
                    <input name="maximum_per_user" type="number" min="1" max="1000" value="{{ old('maximum_per_user', $voucher->maximum_per_user ?? 1) }}" required class="rounded-lg border-slate-300">
                </label>
                <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                    Mulai
                    <input name="starts_at" type="datetime-local" value="{{ old('starts_at', $voucher->starts_at?->format('Y-m-d\TH:i')) }}" required class="rounded-lg border-slate-300">
                </label>
                <label class="grid gap-1.5 text-sm font-medium text-slate-700 sm:col-span-2">
                    Berakhir
                    <input name="ends_at" type="datetime-local" value="{{ old('ends_at', $voucher->ends_at?->format('Y-m-d\TH:i')) }}" required class="rounded-lg border-slate-300">
                </label>
            </div>
            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $voucher->exists ? $voucher->is_active : true)) class="rounded border-slate-300">
                Voucher aktif
            </label>
            <button type="submit" class="w-fit rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Simpan voucher</button>
        </form>
    </div>
@endsection
