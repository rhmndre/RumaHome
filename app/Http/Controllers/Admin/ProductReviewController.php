<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductReviewController extends Controller
{
    public function index(): View
    {
        $reviews = ProductReview::query()
            ->with(['product', 'user', 'orderItem.order'])
            ->latest()
            ->paginate(15);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function update(Request $request, ProductReview $review, AuditLogger $auditLogger): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'moderation_note' => ['required_if:status,rejected', 'nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $review, $validated): void {
            $lockedReview = ProductReview::query()->lockForUpdate()->findOrFail($review->id);

            if ($lockedReview->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Ulasan ini sudah dimoderasi.',
                ]);
            }

            $lockedReview->update([
                'status' => $validated['status'],
                'moderation_note' => $validated['moderation_note'] ?? null,
                'moderated_by' => $request->user()->id,
                'moderated_at' => now(),
            ]);
            $auditLogger->record($request, 'product_review.moderated', $lockedReview, [
                'status' => $lockedReview->status,
            ]);
        });

        return redirect()->route('admin.reviews.index')->with('success', 'Status ulasan diperbarui.');
    }
}
