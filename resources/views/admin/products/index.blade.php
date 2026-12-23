@extends('layouts.admin')

@section('title', 'Data Produk - RumaHome Admin')
@section('header', 'Kelola Produk')

@section('content')

    <!-- Notifikasi Alert Sukses -->
    @if(session('success'))
        <div class="mb-6 flex items-center justify-between gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    <!-- Notifikasi Alert Error -->
    @if(session('error'))
        <div class="mb-6 flex items-center justify-between gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-800 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    <!-- Card Utama Tabel Produk -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">

        <!-- Header Card & Tombol Tambah -->
        <div class="p-6 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-800">Daftar Produk</h2>
                <p class="text-sm text-slate-500 mt-0.5">Kelola katalog barang, harga jual, dan ketersediaan stok RumaHome.</p>
            </div>

            <a href="{{ route('admin.products.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg shadow-xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Produk
            </a>
        </div>

        <!-- Tabel Responsif -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-6 w-16">No</th>
                        <th class="py-3.5 px-6">Produk</th>
                        <th class="py-3.5 px-6">Kategori</th>
                        <th class="py-3.5 px-6">Moderasi</th>
                        <th class="py-3.5 px-6">Unggulan</th>
                        <th class="py-3.5 px-6">Harga</th>
                        <th class="py-3.5 px-6">Stok</th>
                        <th class="py-3.5 px-6 text-right w-44">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm text-slate-700">
                    @forelse($products as $product)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-6 font-medium text-slate-500">
                                {{ $products->firstItem() + $loop->index }}
                            </td>

                            <td class="py-4 px-6">
                                @if ($product->moderation_status === 'approved')
                                    <form method="POST" action="{{ route('admin.products.featured.update', $product) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-md border px-2.5 py-1.5 text-xs font-semibold {{ $product->is_featured ? 'border-amber-300 bg-amber-50 text-amber-800' : 'border-slate-300 text-slate-600' }}">
                                            {{ $product->is_featured ? 'Unggulan' : 'Jadikan unggulan' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>

                            <!-- Kolom Gambar & Nama Produk -->
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3.5">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             alt="{{ $product->name }}"
                                             class="w-12 h-12 rounded-lg object-cover border border-slate-200 shrink-0 bg-slate-100">
                                    @else
                                        <div class="w-12 h-12 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif

                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $product->name }}</p>
                                        @if($product->description)
                                            <p class="text-xs text-slate-400 line-clamp-1 max-w-xs mt-0.5">{{ $product->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Kategori -->
                            <td class="py-4 px-6 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-slate-100 text-slate-700">
                                    {{ $product->category->name ?? 'Tanpa Kategori' }}
                                </span>
                                @if ($product->store)
                                    <p class="mt-1 text-xs text-slate-500">{{ $product->store->name }}</p>
                                @endif
                            </td>

                            <td class="py-4 px-6">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold
                                    {{ $product->moderation_status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($product->moderation_status === 'pending' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
                                    {{ ucfirst($product->moderation_status) }}
                                </span>
                                @if ($product->moderation_status === 'pending')
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('admin.products.moderation.update', $product) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="moderation_status" value="approved">
                                            <button type="submit" class="rounded-md bg-emerald-700 px-2.5 py-1.5 text-xs font-semibold text-white">Setujui</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.products.moderation.update', $product) }}" class="flex flex-wrap gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="moderation_status" value="rejected">
                                            <input name="moderation_note" required maxlength="1000" placeholder="Alasan penolakan" class="w-36 rounded-md border-slate-300 px-2 py-1 text-xs">
                                            <button type="submit" class="rounded-md bg-rose-700 px-2.5 py-1.5 text-xs font-semibold text-white">Tolak</button>
                                        </form>
                                    </div>
                                @elseif ($product->moderation_note)
                                    <p class="mt-1 max-w-xs text-xs text-slate-500">{{ $product->moderation_note }}</p>
                                @endif
                            </td>

                            <!-- Harga -->
                            <td class="py-4 px-6 font-semibold text-slate-800 whitespace-nowrap">
                                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                            </td>

                            <!-- Status Stok -->
                            <td class="py-4 px-6 whitespace-nowrap">
                                @if($product->stock <= 0)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200">
                                        Habis (0)
                                    </span>
                                @elseif($product->stock <= 5)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                        Menipis ({{ $product->stock }})
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ number_format($product->stock) }} unit
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </a>

                                    <button type="button"
                                            onclick="openDeleteModal('{{ route('admin.products.destroy', $product) }}', '{{ addslashes($product->name) }}')"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 transition cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 px-6 text-center">
                                <div class="flex flex-col items-center justify-center text-slate-400">
                                    <svg class="w-10 h-10 mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                    <p class="text-sm font-medium text-slate-600">Belum ada produk</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Klik tombol "Tambah Produk" di atas untuk mulai menambahkan barang.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/50">
                {{ $products->links() }}
            </div>
        @endif

    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="fixed inset-0 z-50 hidden items-end sm:items-center justify-center p-4 sm:p-0">
        <div onclick="closeDeleteModal()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs transition-opacity"></div>

        <div class="relative z-10 w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-xl overflow-hidden transform transition-all">
            <div class="p-6">
                <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 text-center sm:text-left">
                    <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">Hapus Produk?</h3>
                        <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">
                            Apakah Anda yakin ingin menghapus produk <span id="deleteProductName" class="font-semibold text-slate-800"></span>? Data dan gambar produk akan dihapus permanen.
                        </p>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
                <button type="button"
                        onclick="closeDeleteModal()"
                        class="w-full sm:w-auto px-4 py-2.5 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition cursor-pointer">
                    Batal
                </button>

                <form id="deleteForm" method="POST" class="w-full sm:w-auto">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full sm:w-auto px-4 py-2.5 text-sm font-medium text-white bg-rose-600 hover:bg-rose-700 rounded-lg shadow-xs transition cursor-pointer">
                        Ya, Hapus Produk
                    </button>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');
    const deleteProductName = document.getElementById('deleteProductName');

    function openDeleteModal(actionUrl, productName) {
        deleteForm.action = actionUrl;
        deleteProductName.textContent = `"${productName}"`;
        deleteModal.classList.remove('hidden');
        deleteModal.classList.add('flex');
    }

    function closeDeleteModal() {
        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !deleteModal.classList.contains('hidden')) {
            closeDeleteModal();
        }
    });
</script>
@endpush