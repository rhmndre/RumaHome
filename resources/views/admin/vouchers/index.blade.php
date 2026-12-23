@extends('layouts.admin')

@section('title', 'Voucher - RumaHome Admin')
@section('header', 'Pengelolaan Voucher')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <p class="text-sm text-slate-600">Voucher diskon ditanggung platform dan diterapkan ke total checkout.</p>
        <a href="{{ route('admin.vouchers.create') }}" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Tambah voucher</a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-5 py-3">Kode</th>
                    <th class="px-5 py-3">Diskon</th>
                    <th class="px-5 py-3">Periode</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($vouchers as $voucher)
                    <tr>
                        <td class="px-5 py-4 font-semibold text-slate-900">{{ $voucher->code }}</td>
                        <td class="px-5 py-4 text-slate-700">
                            {{ $voucher->discount_type === 'percentage' ? number_format((float) $voucher->discount_value, 2).'%' : 'Rp '.number_format((float) $voucher->discount_value, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-4 text-slate-600">{{ $voucher->starts_at->format('d/m/Y H:i') }}–{{ $voucher->ends_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-4">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $voucher->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                {{ $voucher->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('admin.vouchers.edit', $voucher) }}" class="font-semibold text-slate-700 hover:underline">Ubah</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada voucher.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $vouchers->links() }}</div>
@endsection
