<?php

namespace App;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use LogicException;
use UnexpectedValueException;

class MidtransGateway
{
    private const SNAP_SANDBOX_BASE_URL = 'https://app.sandbox.midtrans.com';

    private const API_SANDBOX_BASE_URL = 'https://api.sandbox.midtrans.com';

    public function createPaymentUrl(Order $order): string
    {
        $amount = (string) $order->total;

        if (! preg_match('/^\d+\.00$/D', $amount) || (int) substr($amount, 0, -3) < 1) {
            throw ValidationException::withMessages([
                'payment' => 'Total pembayaran harus berupa nominal Rupiah bulat yang lebih dari nol.',
            ]);
        }

        $grossAmount = (int) substr($amount, 0, -3);

        $response = Http::acceptJson()
            ->asJson()
            ->withBasicAuth($this->serverKey(), '')
            ->connectTimeout(3)
            ->timeout(10)
            ->post($this->snapBaseUrl().'/snap/v1/transactions', [
                'transaction_details' => [
                    'order_id' => $order->order_number,
                    'gross_amount' => $grossAmount,
                ],
                'item_details' => $this->itemDetails($order, $grossAmount),
                'customer_details' => [
                    'first_name' => $order->customer_name,
                    'email' => $order->customer_email,
                    'phone' => $order->phone,
                ],
                'callbacks' => [
                    'finish' => route('orders.payment', $order, true),
                ],
            ])
            ->throw();

        $paymentUrl = $response->json('redirect_url');

        if (! is_string($paymentUrl) || ! $this->isExpectedPaymentUrl($paymentUrl)) {
            throw new UnexpectedValueException('Midtrans did not return a valid payment URL.');
        }

        return $paymentUrl;
    }

    /**
     * @param  array<string, mixed>  $notification
     */
    public function hasValidNotificationSignature(array $notification): bool
    {
        $signatureKey = config('services.midtrans.signature_key');
        $orderId = $notification['order_id'] ?? null;
        $statusCode = $notification['status_code'] ?? null;
        $grossAmount = $notification['gross_amount'] ?? null;
        $signature = $notification['signature_key'] ?? null;

        if (
            ! is_string($signatureKey) || $signatureKey === ''
            || ! is_string($orderId)
            || ! is_string($statusCode)
            || ! is_string($grossAmount)
            || ! is_string($signature)
        ) {
            return false;
        }

        $expectedSignature = hash('sha512', $orderId.$statusCode.$grossAmount.$signatureKey);

        return hash_equals($expectedSignature, strtolower($signature));
    }

    /**
     * @return array<string, mixed>
     */
    public function getTransactionStatus(string $orderNumber): array
    {
        $response = Http::acceptJson()
            ->withBasicAuth($this->serverKey(), '')
            ->connectTimeout(3)
            ->timeout(10)
            ->get($this->apiBaseUrl().'/v2/'.rawurlencode($orderNumber).'/status')
            ->throw();

        $status = $response->json();

        if (! is_array($status)) {
            throw new UnexpectedValueException('Midtrans returned an invalid transaction status response.');
        }

        return $status;
    }

    /**
     * @param  array<string, mixed>  $status
     */
    public function statusMatchesOrder(Order $order, array $status): bool
    {
        $reportedAmount = $status['gross_amount'] ?? null;

        if (! is_string($reportedAmount) && ! is_int($reportedAmount) && ! is_float($reportedAmount)) {
            return false;
        }

        return ($status['order_id'] ?? null) === $order->order_number
            && $this->normalizeAmount((string) $reportedAmount) === $this->normalizeAmount((string) $order->total)
            && ($status['currency'] ?? null) === 'IDR';
    }

    private function serverKey(): string
    {
        $serverKey = config('services.midtrans.server_key');

        if (! is_string($serverKey) || ! str_starts_with($serverKey, 'SB-Mid-server-')) {
            throw new LogicException('Set MIDTRANS_SERVER_KEY to a Midtrans Sandbox Server Key before accepting checkout payments.');
        }

        return $serverKey;
    }

    /**
     * @return array<int, array{id: string, price: int, quantity: int, name: string}>
     */
    private function itemDetails(Order $order, int $grossAmount): array
    {
        $order->loadMissing('items');

        $itemDetails = [];
        $subtotal = 0;

        foreach ($order->items as $item) {
            $unitPrice = (string) $item->unit_price;

            if (! preg_match('/^\d+\.00$/D', $unitPrice)) {
                throw ValidationException::withMessages([
                    'payment' => 'Harga setiap produk harus berupa nominal Rupiah bulat.',
                ]);
            }

            $price = (int) substr($unitPrice, 0, -3);
            $subtotal += $price * $item->quantity;
            $itemDetails[] = [
                'id' => (string) ($item->product_id ?? 'order-item-'.$item->id),
                'price' => $price,
                'quantity' => $item->quantity,
                'name' => Str::limit($item->product_name, 50, ''),
            ];
        }

        $discount = (string) $order->discount_total;

        if (! preg_match('/^\d+\.00$/D', $discount)) {
            throw ValidationException::withMessages([
                'payment' => 'Diskon pesanan harus berupa nominal Rupiah bulat.',
            ]);
        }

        $discountAmount = (int) substr($discount, 0, -3);

        if ($discountAmount > 0) {
            $itemDetails[] = [
                'id' => 'voucher-discount',
                'price' => -$discountAmount,
                'quantity' => 1,
                'name' => 'Diskon voucher',
            ];
        }

        if ($itemDetails === [] || $subtotal - $discountAmount !== $grossAmount) {
            throw ValidationException::withMessages([
                'payment' => 'Rincian produk dan diskon tidak sesuai dengan total pesanan.',
            ]);
        }

        return $itemDetails;
    }

    private function snapBaseUrl(): string
    {
        return self::SNAP_SANDBOX_BASE_URL;
    }

    private function apiBaseUrl(): string
    {
        return self::API_SANDBOX_BASE_URL;
    }

    private function isExpectedPaymentUrl(string $paymentUrl): bool
    {
        return parse_url($paymentUrl, PHP_URL_SCHEME) === 'https'
            && parse_url($paymentUrl, PHP_URL_HOST) === parse_url($this->snapBaseUrl(), PHP_URL_HOST);
    }

    private function normalizeAmount(string $amount): ?string
    {
        if (! preg_match('/^(\d+)(?:\.(\d{1,2}))?$/D', $amount, $matches)) {
            return null;
        }

        $wholeAmount = ltrim($matches[1], '0');
        $fractionalAmount = str_pad($matches[2] ?? '', 2, '0');

        return ($wholeAmount === '' ? '0' : $wholeAmount).'.'.$fractionalAmount;
    }
}
