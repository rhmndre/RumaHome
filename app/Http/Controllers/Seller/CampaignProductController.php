<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\CampaignProduct;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CampaignProductController extends Controller
{
    public function index(Request $request): View
    {
        $store = $request->user()->store()->firstOrFail();
        $campaigns = Campaign::query()
            ->where('status', 'active')
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->with(['submissions' => fn ($query) => $query->where('store_id', $store->id)->with('product')])
            ->orderBy('ends_at')
            ->get();
        $submissions = CampaignProduct::query()
            ->where('store_id', $store->id)
            ->with(['campaign', 'product'])
            ->latest()
            ->paginate(15);
        $products = $store->products()
            ->where('is_active', true)
            ->where('moderation_status', 'approved')
            ->orderBy('name')
            ->get();

        return view('seller.campaigns.index', compact('campaigns', 'submissions', 'products'));
    }

    public function store(Request $request, AuditLogger $auditLogger): RedirectResponse
    {
        $validated = $request->validate([
            'campaign_id' => ['required', 'integer', 'exists:campaigns,id'],
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);
        $store = $request->user()->store()->firstOrFail();

        DB::transaction(function () use ($request, $store, $validated, $auditLogger): void {
            $campaign = Campaign::query()->lockForUpdate()->findOrFail($validated['campaign_id']);
            $product = $store->products()->lockForUpdate()->findOrFail($validated['product_id']);

            if (
                $campaign->status !== 'active'
                || $campaign->starts_at->isFuture()
                || $campaign->ends_at->isPast()
                || ! $product->is_active
                || $product->moderation_status !== 'approved'
            ) {
                throw ValidationException::withMessages([
                    'campaign_id' => 'Kampanye tidak aktif atau produk tidak memenuhi syarat.',
                ]);
            }

            $submission = CampaignProduct::query()
                ->where('campaign_id', $campaign->id)
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            if ($submission && $submission->status !== 'rejected') {
                throw ValidationException::withMessages([
                    'product_id' => 'Produk sudah diajukan ke kampanye ini.',
                ]);
            }

            if ($submission) {
                $submission->update([
                    'status' => 'pending',
                    'review_note' => null,
                    'reviewed_by' => null,
                    'reviewed_at' => null,
                ]);
            } else {
                $submission = CampaignProduct::query()->create([
                    'campaign_id' => $campaign->id,
                    'store_id' => $store->id,
                    'product_id' => $product->id,
                    'submitted_by' => $request->user()->id,
                    'status' => 'pending',
                ]);
            }

            $auditLogger->record($request, 'campaign_product.submitted', $submission, [
                'campaign_id' => $campaign->id,
                'product_id' => $product->id,
            ]);
        });

        return redirect()->route('seller.campaigns.index')->with('success', 'Produk diajukan untuk ditinjau admin.');
    }
}
