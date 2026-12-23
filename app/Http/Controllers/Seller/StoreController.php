<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function apply(Request $request): View
    {
        return view('seller.apply', [
            'store' => $request->user()->store,
        ]);
    }

    public function submitApplication(Request $request): RedirectResponse
    {
        abort_if($request->user()->role === 'admin', 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'address' => ['required', 'string', 'max:1000'],
        ]);

        $existingStore = $request->user()->store;

        if ($existingStore && $existingStore->status !== 'rejected') {
            return back()->withErrors([
                'store' => 'Pengajuan toko sudah pernah dikirim dan tidak dapat dikirim ulang saat ini.',
            ]);
        }

        $storeData = [
            ...$validated,
            'slug' => Str::slug($validated['name']).'-'.Str::lower(Str::random(6)),
            'status' => 'pending',
            'review_note' => null,
            'verified_by' => null,
            'verified_at' => null,
        ];

        if ($existingStore) {
            $existingStore->update($storeData);
        } else {
            $request->user()->store()->create($storeData);
        }

        return redirect()->route('seller.apply')->with('success', 'Pengajuan toko dikirim untuk ditinjau admin.');
    }

    public function dashboard(Request $request): View
    {
        $store = $request->user()->store()->firstOrFail();
        $sellerOrders = $store->sellerOrders()->with(['order.user', 'items'])->latest()->paginate(12);
        $paidOrders = $store->sellerOrders()->whereHas('order', fn ($query) => $query->where('payment_status', 'paid'));

        $salesTotal = (clone $paidOrders)->sum('subtotal');
        $salesCount = (clone $paidOrders)->count();

        return view('seller.dashboard', compact('store', 'sellerOrders', 'salesTotal', 'salesCount'));
    }

    public function edit(Request $request): View
    {
        return view('seller.store-edit', ['store' => $request->user()->store()->firstOrFail()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $store = $request->user()->store()->firstOrFail();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'address' => ['required', 'string', 'max:1000'],
            'slug' => ['required', 'string', 'max:180', Rule::unique('stores')->ignore($store->id)],
            'logo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            $previousLogo = $store->logo;
            $validated['logo'] = $request->file('logo')->store('stores', 'public');

            if ($previousLogo) {
                Storage::disk('public')->delete($previousLogo);
            }
        }

        $store->update($validated);

        return redirect()->route('seller.store.edit')->with('success', 'Profil toko berhasil diperbarui.');
    }
}
