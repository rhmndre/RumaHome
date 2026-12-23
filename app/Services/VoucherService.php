<?php

namespace App\Services;

use App\Models\User;
use App\Models\Voucher;
use Illuminate\Validation\ValidationException;

class VoucherService
{
    public function findValidVoucher(string $code, User $user, int $subtotalCents, bool $lockForUpdate = false): Voucher
    {
        $query = Voucher::query()->where('code', strtoupper(trim($code)));

        if ($lockForUpdate) {
            $query->lockForUpdate();
        }

        $voucher = $query->first();

        if (
            ! $voucher
            || ! $voucher->is_active
            || now()->lt($voucher->starts_at)
            || now()->gt($voucher->ends_at)
        ) {
            throw ValidationException::withMessages([
                'voucher_code' => 'Kode voucher tidak valid atau sudah tidak berlaku.',
            ]);
        }

        if ($subtotalCents < $this->toCents((string) $voucher->minimum_subtotal)) {
            throw ValidationException::withMessages([
                'voucher_code' => 'Subtotal belum memenuhi minimum penggunaan voucher.',
            ]);
        }

        $redemptionCount = $voucher->redemptions()
            ->whereIn('status', ['reserved', 'redeemed'])
            ->count();

        if ($voucher->maximum_redemptions !== null && $redemptionCount >= $voucher->maximum_redemptions) {
            throw ValidationException::withMessages([
                'voucher_code' => 'Batas penggunaan voucher telah tercapai.',
            ]);
        }

        $userRedemptions = $voucher->redemptions()
            ->where('user_id', $user->getKey())
            ->whereIn('status', ['reserved', 'redeemed'])
            ->count();

        if ($voucher->maximum_per_user !== null && $userRedemptions >= $voucher->maximum_per_user) {
            throw ValidationException::withMessages([
                'voucher_code' => 'Anda sudah mencapai batas penggunaan voucher ini.',
            ]);
        }

        return $voucher;
    }

    public function calculateDiscountCents(Voucher $voucher, int $subtotalCents): int
    {
        $discountValue = $this->toCents((string) $voucher->discount_value);

        $discountCents = $voucher->discount_type === 'fixed'
            ? $discountValue
            : intdiv($subtotalCents, 10000) * $discountValue
                + intdiv(($subtotalCents % 10000) * $discountValue, 10000);

        if ($voucher->maximum_discount !== null) {
            $discountCents = min($discountCents, $this->toCents((string) $voucher->maximum_discount));
        }

        $discountCents = min($discountCents, $subtotalCents);

        if ($discountCents >= $subtotalCents) {
            throw ValidationException::withMessages([
                'voucher_code' => 'Nilai voucher tidak boleh menghapus seluruh tagihan.',
            ]);
        }

        return $discountCents;
    }

    private function toCents(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '0');

        return ((int) $whole * 100) + (int) str_pad(substr($fraction, 0, 2), 2, '0');
    }
}
