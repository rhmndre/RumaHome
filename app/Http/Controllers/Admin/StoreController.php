<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function index(): View
    {
        $stores = Store::query()->with('owner')->latest()->paginate(15);

        return view('admin.stores.index', compact('stores'));
    }

    public function update(Request $request, Store $store, AuditLogger $auditLogger): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:verified,rejected,suspended'],
            'review_note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $store, $validated, $auditLogger): void {
            $lockedStore = Store::query()->lockForUpdate()->findOrFail($store->id);

            $allowedTransitions = match ($lockedStore->status) {
                'pending' => ['verified', 'rejected'],
                'verified' => ['suspended'],
                'suspended' => ['verified'],
                default => [],
            };

            if (! in_array($validated['status'], $allowedTransitions, true)) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status toko tersebut tidak diizinkan.',
                ]);
            }

            $lockedStore->update([
                ...$validated,
                'verified_by' => $validated['status'] === 'verified' ? $request->user()->id : null,
                'verified_at' => $validated['status'] === 'verified' ? now() : null,
            ]);

            if ($validated['status'] === 'verified') {
                $lockedStore->owner()->update(['role' => 'seller']);
            } elseif ($validated['status'] === 'rejected') {
                $lockedStore->owner()->update(['role' => 'customer']);
            }
            $auditLogger->record($request, 'store.status_updated', $lockedStore, [
                'status' => $lockedStore->status,
                'review_note' => $lockedStore->review_note,
            ]);
        });

        return redirect()->route('admin.stores.index')->with('success', 'Status toko diperbarui.');
    }
}
