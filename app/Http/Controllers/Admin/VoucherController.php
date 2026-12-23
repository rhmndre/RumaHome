<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class VoucherController extends Controller
{
    public function index(): View
    {
        $vouchers = Voucher::query()->latest()->paginate(15);

        return view('admin.vouchers.index', compact('vouchers'));
    }

    public function create(): View
    {
        return view('admin.vouchers.form', ['voucher' => new Voucher]);
    }

    public function store(Request $request, AuditLogger $auditLogger): RedirectResponse
    {
        $validated = $this->validatedVoucher($request);
        $validated['created_by'] = $request->user()->id;

        $voucher = Voucher::query()->create($validated);
        $auditLogger->record($request, 'voucher.created', $voucher, ['code' => $voucher->code]);

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher berhasil dibuat.');
    }

    public function edit(Voucher $voucher): View
    {
        return view('admin.vouchers.form', compact('voucher'));
    }

    public function update(Request $request, Voucher $voucher, AuditLogger $auditLogger): RedirectResponse
    {
        $voucher->update($this->validatedVoucher($request, $voucher));
        $auditLogger->record($request, 'voucher.updated', $voucher, ['code' => $voucher->code]);

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher berhasil diperbarui.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedVoucher(Request $request, ?Voucher $voucher = null): array
    {
        $code = $request->input('code');

        if (is_string($code)) {
            $request->merge(['code' => Str::upper(trim($code))]);
        }

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9_-]+$/',
                Rule::unique('vouchers', 'code')->ignore($voucher?->id),
            ],
            'discount_type' => ['required', Rule::in(Voucher::DISCOUNT_TYPES)],
            'discount_value' => ['required', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'minimum_subtotal' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
            'maximum_discount' => ['nullable', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'maximum_redemptions' => ['nullable', 'integer', 'min:1'],
            'maximum_per_user' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        if ($validated['discount_type'] === 'percentage' && (float) $validated['discount_value'] > 100) {
            throw ValidationException::withMessages([
                'discount_value' => 'Diskon persentase tidak boleh lebih dari 100%.',
            ]);
        }

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
