<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\CampaignProduct;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function index(): View
    {
        $campaigns = Campaign::query()
            ->with(['submissions.store', 'submissions.product'])
            ->latest()
            ->paginate(10);

        return view('admin.campaigns.index', compact('campaigns'));
    }

    public function store(Request $request, AuditLogger $auditLogger): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'status' => ['required', 'in:draft,active'],
        ]);

        $campaign = Campaign::query()->create([
            ...$validated,
            'created_by' => $request->user()->id,
        ]);
        $auditLogger->record($request, 'campaign.created', $campaign, [
            'status' => $campaign->status,
        ]);

        return redirect()->route('admin.campaigns.index')->with('success', 'Kampanye berhasil dibuat.');
    }

    public function update(Request $request, Campaign $campaign, AuditLogger $auditLogger): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:draft,active,cancelled'],
        ]);

        $campaign->update($validated);
        $auditLogger->record($request, 'campaign.status_updated', $campaign, [
            'status' => $campaign->status,
        ]);

        return redirect()->route('admin.campaigns.index')->with('success', 'Status kampanye diperbarui.');
    }

    public function reviewSubmission(
        Request $request,
        Campaign $campaign,
        CampaignProduct $submission,
        AuditLogger $auditLogger,
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'review_note' => ['required_if:status,rejected', 'nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $campaign, $submission, $validated, $auditLogger): void {
            $lockedSubmission = CampaignProduct::query()
                ->where('campaign_id', $campaign->id)
                ->lockForUpdate()
                ->findOrFail($submission->id);

            if ($lockedSubmission->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan ini sudah ditinjau.',
                ]);
            }

            $lockedSubmission->update([
                'status' => $validated['status'],
                'review_note' => $validated['review_note'] ?? null,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);
            $auditLogger->record($request, 'campaign_product.reviewed', $lockedSubmission, [
                'status' => $lockedSubmission->status,
            ]);
        });

        return redirect()->route('admin.campaigns.index')->with('success', 'Pengajuan promosi ditinjau.');
    }
}
