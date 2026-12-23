@extends('layouts.store')

@section('content')
    <h1 class="mb-6 text-3xl font-bold tracking-tight text-slate-900">Checkout</h1>
    <div class="grid gap-8 lg:grid-cols-[1fr_22rem]">
        <form method="POST" action="{{ route('checkout.store') }}" class="grid gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @if ($voucherPreview)
                <input type="hidden" name="voucher_code" value="{{ $voucherPreview['code'] }}">
            @endif
            @if ($shippingAddresses->isNotEmpty())
                <div>
                    <label for="shipping_address_id" class="mb-2 block font-medium text-slate-700">Pilih alamat tersimpan</label>
                    <select id="shipping_address_id" name="shipping_address_id" class="w-full rounded-lg border-slate-300 bg-white focus:border-slate-500 focus:ring-slate-500">
                        <option value="">Isi alamat secara manual</option>
                        @foreach ($shippingAddresses as $address)
                            <option value="{{ $address->id }}" @selected((string) old('shipping_address_id', $address->is_default ? $address->id : '') === (string) $address->id)>
                                {{ $address->label }} — {{ $address->recipient_name }}, {{ $address->city }}
                            </option>
                        @endforeach
                    </select>
                    @error('shipping_address_id') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    <p class="mt-1 text-xs text-slate-500">Alamat tersimpan akan digunakan tanpa mengisi alamat manual.</p>
                </div>
            @endif
            <div>
                <label for="shipping_recipient_name" class="mb-2 block font-medium text-slate-700">Nama penerima (opsional)</label>
                <input id="shipping_recipient_name" name="shipping_recipient_name" value="{{ old('shipping_recipient_name') }}" maxlength="255" class="w-full rounded-lg border-slate-300 bg-white focus:border-slate-500 focus:ring-slate-500">
            </div>
            <div>
                <label for="phone" class="mb-2 block font-medium text-slate-700">Nomor telepon</label>
                <input id="phone" name="phone" value="{{ old('phone') }}" @required($shippingAddresses->isEmpty()) maxlength="32" class="w-full rounded-lg border-slate-300 bg-white focus:border-slate-500 focus:ring-slate-500">
                @error('phone') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="shipping_address" class="mb-2 block font-medium text-slate-700">Alamat pengiriman</label>
                <textarea id="shipping_address" name="shipping_address" rows="4" @required($shippingAddresses->isEmpty()) maxlength="2000" class="w-full rounded-lg border-slate-300 bg-white focus:border-slate-500 focus:ring-slate-500">{{ old('shipping_address') }}</textarea>
                @error('shipping_address') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="notes" class="mb-2 block font-medium text-slate-700">Catatan (opsional)</label>
                <textarea id="notes" name="notes" rows="3" maxlength="500" class="w-full rounded-lg border-slate-300 bg-white focus:border-slate-500 focus:ring-slate-500">{{ old('notes') }}</textarea>
            </div>
            @error('payment') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
            <p class="text-sm text-slate-600">Pembayaran diproses aman melalui Midtrans Sandbox. Tidak ada uang nyata yang ditagihkan dalam mode demo.</p>
            <button type="submit" class="rounded-lg bg-slate-900 px-5 py-3 font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">Lanjutkan ke pembayaran</button>
        </form>

        <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900">Pesanan Anda</h2>
            <form method="GET" action="{{ route('checkout.index') }}" class="mt-4 grid gap-2">
                <label for="voucher_code" class="text-sm font-medium text-slate-700">Kode voucher</label>
                <div class="flex gap-2">
                    <input id="voucher_code" name="voucher_code" value="{{ old('voucher_code', request('voucher_code')) }}" maxlength="50" class="min-w-0 flex-1 rounded-lg border-slate-300 bg-white text-sm focus:border-slate-500 focus:ring-slate-500">
                    <button type="submit" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Terapkan</button>
                </div>
                @error('voucher_code') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                @if ($voucherPreview)
                    <p class="text-sm font-medium text-emerald-700">Voucher {{ $voucherPreview['code'] }} berhasil diterapkan.</p>
                @endif
            </form>
            <div class="mt-4 grid gap-3">
                @foreach ($cartItems as $cartItem)
                    <div class="flex justify-between gap-3 text-sm">
                        <span>{{ $cartItem->product->name }} × {{ $cartItem->quantity }}</span>
                        <span>Rp {{ number_format((float) $cartItem->product->price * $cartItem->quantity, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            <dl class="mt-5 grid gap-2 border-t border-slate-200 pt-4 text-sm">
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-600">Subtotal</dt>
                    <dd class="font-medium">Rp {{ number_format($cartSubtotalCents / 100, 2, ',', '.') }}</dd>
                </div>
                @if ($voucherPreview)
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-600">Diskon voucher</dt>
                        <dd class="font-medium text-emerald-700">− Rp {{ number_format($voucherPreview['discount_cents'] / 100, 2, ',', '.') }}</dd>
                    </div>
                @endif
                <div class="flex justify-between gap-3 border-t border-slate-100 pt-3 text-base font-bold">
                    <dt>Total bayar</dt>
                    <dd>Rp {{ number_format(($cartSubtotalCents - ($voucherPreview['discount_cents'] ?? 0)) / 100, 2, ',', '.') }}</dd>
                </div>
            </dl>
        </aside>
    </div>
@endsection
