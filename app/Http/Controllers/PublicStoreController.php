<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\View\View;

class PublicStoreController extends Controller
{
    public function show(Store $store): View
    {
        abort_unless($store->status === 'verified', 404);

        $products = $store->products()
            ->where('is_active', true)
            ->where('moderation_status', 'approved')
            ->with(['category', 'store'])
            ->latest()
            ->paginate(12);

        return view('store.store', compact('store', 'products'));
    }
}
