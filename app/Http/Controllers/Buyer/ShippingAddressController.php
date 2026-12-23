<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\ShippingAddress;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ShippingAddressController extends Controller
{
    public function index(Request $request): View
    {
        $addresses = $request->user()
            ->shippingAddresses()
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        return view('store.addresses.index', compact('addresses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAddress($request);

        DB::transaction(function () use ($request, $validated): void {
            $user = User::query()->lockForUpdate()->findOrFail($request->user()->getKey());
            $addresses = $user->shippingAddresses();
            $isDefault = (bool) ($validated['is_default'] ?? false) || ! $addresses->exists();

            if ($isDefault) {
                $addresses->update(['is_default' => false]);
            }

            $addresses->create([
                ...$validated,
                'is_default' => $isDefault,
            ]);
        });

        return redirect()->route('addresses.index')->with('success', 'Alamat pengiriman berhasil ditambahkan.');
    }

    public function update(Request $request, ShippingAddress $shippingAddress): RedirectResponse
    {
        $validated = $this->validateAddress($request);

        DB::transaction(function () use ($request, $shippingAddress, $validated): void {
            $user = User::query()->lockForUpdate()->findOrFail($request->user()->getKey());
            $address = $user->shippingAddresses()->lockForUpdate()->findOrFail($shippingAddress->id);
            $isDefault = (bool) ($validated['is_default'] ?? false) || $address->is_default;

            if ($isDefault) {
                $user->shippingAddresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
            }

            $address->update([
                ...$validated,
                'is_default' => $isDefault,
            ]);
        });

        return redirect()->route('addresses.index')->with('success', 'Alamat pengiriman berhasil diperbarui.');
    }

    public function destroy(Request $request, ShippingAddress $shippingAddress): RedirectResponse
    {
        DB::transaction(function () use ($request, $shippingAddress): void {
            $user = User::query()->lockForUpdate()->findOrFail($request->user()->getKey());
            $address = $user->shippingAddresses()->lockForUpdate()->findOrFail($shippingAddress->id);
            $wasDefault = $address->is_default;
            $address->delete();

            if ($wasDefault) {
                $user->shippingAddresses()->oldest()->first()?->update(['is_default' => true]);
            }
        });

        return redirect()->route('addresses.index')->with('success', 'Alamat pengiriman berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateAddress(Request $request): array
    {
        return $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:32'],
            'address_line' => ['required', 'string', 'max:2000'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'is_default' => ['sometimes', 'boolean'],
        ]);
    }
}
