<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function index(): View
    {
        $campaigns = Campaign::query()
            ->where('status', 'active')
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->whereHas('submissions', function ($query): void {
                $query->where('status', 'approved')
                    ->whereHas('product', fn ($productQuery) => $productQuery->availableInMarketplace());
            })
            ->with(['submissions' => function ($query): void {
                $query->where('status', 'approved')
                    ->whereHas('product', fn ($productQuery) => $productQuery->availableInMarketplace())
                    ->with('product.category', 'product.store');
            }])
            ->orderBy('ends_at')
            ->paginate(10);

        return view('store.campaigns.index', compact('campaigns'));
    }
}
