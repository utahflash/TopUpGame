<?php

namespace App\Services;

use App\Exceptions\MidtransException;
use App\Models\TopupOrder;
use App\Models\TopupPackage;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class MidtransService
{
    public function isConfigured(): bool
    {
        return filled(config('services.midtrans.server_key'))
            && filled(config('services.midtrans.client_key'));
    }

    public function isServerKeyConfigured(): bool
    {
        return filled(config('services.midtrans.server_key'));
    }

    public function createSnapTransaction(TopupOrder $order): string
    {
        if (!$this->isConfigured()) {
            throw new MidtransException('Midtrans credentials are not configured.');
        }

        if (filled($order->midtrans_snap_token)) {
            return $order->midtrans_snap_token;
        }

        try {
            $response = Http::acceptJson()
                ->asJson()
                ->withBasicAuth((string) config('services.midtrans.server_key'), '')
                ->connectTimeout(3)
                ->timeout(10)
                ->post(rtrim((string) config('services.midtrans.snap_api_url'), '/') . '/snap/v1/transactions', [
                    'transaction_details' => [
                        'order_id' => $order->order_code,
                        'gross_amount' => (int) $order->total_price,
                    ],
                    'item_details' => [
                        [
                            'id' => $order->order_code,
                            'price' => (int) $order->total_price,
                            'quantity' => 1,
                            'name' => mb_substr($order->package_name, 0, 50),
                        ],
                    ],
                ]);
        } catch (ConnectionException $exception) {
            throw new MidtransException('Midtrans could not be reached.', previous: $exception);
        }

        if (!$response->successful()) {
            throw new MidtransException('Midtrans rejected the Snap transaction request.');
        }

        $token = $response->json('token');

        if (!is_string($token) || $token === '') {
            throw new MidtransException('Midtrans returned an invalid Snap transaction response.');
        }

        $order->forceFill([
            'midtrans_snap_token' => $token,
            'payment_status' => 'pending',
        ])->save();

        return $token;
    }

    public function syncTransactionStatus(TopupOrder $order): string
    {
        if (!$this->isServerKeyConfigured()) {
            throw new MidtransException('Midtrans server key is not configured.');
        }

        try {
            $response = Http::acceptJson()
                ->withBasicAuth((string) config('services.midtrans.server_key'), '')
                ->connectTimeout(3)
                ->timeout(8)
                ->get(
                    rtrim((string) config('services.midtrans.api_url'), '/')
                        . '/v2/' . rawurlencode($order->order_code) . '/status'
                );
        } catch (ConnectionException $exception) {
            throw new MidtransException('Midtrans could not be reached to verify payment.', previous: $exception);
        }

        if (!$response->successful()) {
            throw new MidtransException('Midtrans rejected the transaction status request.');
        }

        $transaction = $response->json();

        if (
            !is_array($transaction)
            || !is_string($transaction['order_id'] ?? null)
            || !is_string($transaction['status_code'] ?? null)
            || !is_string($transaction['gross_amount'] ?? null)
            || !is_string($transaction['transaction_status'] ?? null)
            || $transaction['order_id'] !== $order->order_code
        ) {
            throw new MidtransException('Midtrans returned an invalid transaction status response.');
        }

        $transaction['transaction_status'] = mb_strtolower($transaction['transaction_status']);

        if (is_string($transaction['fraud_status'] ?? null)) {
            $transaction['fraud_status'] = mb_strtolower($transaction['fraud_status']);
        }

        $this->applyNotification($transaction);

        return (string) $order->fresh()->payment_status;
    }

    public function hasValidNotificationSignature(array $notification): bool
    {
        $serverKey = config('services.midtrans.server_key');
        $signature = $notification['signature_key'] ?? null;

        if (!is_string($serverKey) || $serverKey === '' || !is_string($signature)) {
            return false;
        }

        $expectedSignature = hash(
            'sha512',
            $notification['order_id']
                . $notification['status_code']
                . $notification['gross_amount']
                . $serverKey
        );

        return hash_equals($expectedSignature, $signature);
    }

    public function applyNotification(array $notification): void
    {
        DB::transaction(function () use ($notification): void {
            $order = TopupOrder::query()
                ->where('order_code', $notification['order_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!$this->grossAmountMatches(
                $notification['gross_amount'],
                (int) $order->total_price
            )) {
                abort(422, 'Notification amount does not match the order.');
            }

            $currentPaymentStatus = $order->payment_status;

            if ($currentPaymentStatus === 'refunded') {
                return;
            }

            $transactionStatus = $notification['transaction_status'];
            $nextPaymentStatus = null;

            if (
                in_array($currentPaymentStatus, ['paid', 'partially_refunded'], true)
                && $transactionStatus === 'refund'
            ) {
                $nextPaymentStatus = 'refunded';
            } elseif (
                $currentPaymentStatus === 'paid'
                && $transactionStatus === 'partial_refund'
            ) {
                $nextPaymentStatus = 'partially_refunded';
            } elseif (
                in_array($currentPaymentStatus, ['paid', 'partially_refunded'], true)
            ) {
                return;
            } elseif (
                $notification['status_code'] === '200'
                && $transactionStatus === 'settlement'
                && ($notification['fraud_status'] ?? null) === 'accept'
            ) {
                $nextPaymentStatus = 'paid';
            } elseif (
                $notification['status_code'] === '200'
                && $transactionStatus === 'capture'
                && ($notification['fraud_status'] ?? null) === 'accept'
            ) {
                $nextPaymentStatus = 'paid';
            } elseif (
                $transactionStatus === 'pending'
                && in_array($currentPaymentStatus, ['unpaid', 'pending'], true)
            ) {
                $nextPaymentStatus = 'pending';
            } elseif (
                in_array($transactionStatus, ['deny', 'cancel', 'expire', 'failure'], true)
                && !in_array($currentPaymentStatus, ['failed', 'cancelled'], true)
            ) {
                $nextPaymentStatus = in_array($transactionStatus, ['cancel', 'expire'], true)
                    ? 'cancelled'
                    : 'failed';
            }

            if ($nextPaymentStatus === null) {
                return;
            }

            $order->payment_status = $nextPaymentStatus;
            $order->midtrans_transaction_id = $notification['transaction_id'] ?? $order->midtrans_transaction_id;
            $order->midtrans_payment_type = $notification['payment_type'] ?? $order->midtrans_payment_type;

            if ($nextPaymentStatus === 'paid' && $order->status !== 'completed') {
                $order->status = 'completed';
            } elseif (in_array($nextPaymentStatus, ['failed', 'cancelled'], true) && $order->status === 'pending') {
                $order->status = 'failed';
            }

            if (
                in_array($nextPaymentStatus, ['failed', 'cancelled'], true)
                && $order->stock_reserved
            ) {
                $package = TopupPackage::query()
                    ->lockForUpdate()
                    ->findOrFail($order->topup_package_id);

                $package->increment('stock');
                $order->stock_reserved = false;
            }

            $order->save();
        });
    }

    private function grossAmountMatches(string $grossAmount, int $expectedAmount): bool
    {
        if (!preg_match('/\A(?<whole>\d+)(?:\.(?<fraction>\d{1,2}))?\z/', $grossAmount, $matches)) {
            return false;
        }

        $wholeAmount = ltrim($matches['whole'], '0') ?: '0';
        $fractionalAmount = str_pad($matches['fraction'] ?? '', 2, '0');

        return $wholeAmount === (string) $expectedAmount && $fractionalAmount === '00';
    }
}
