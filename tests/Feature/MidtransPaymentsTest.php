<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\TopupOrder;
use App\Models\TopupPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MidtransPaymentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_create_a_snap_checkout_for_a_topup_order(): void
    {
        config([
            'services.midtrans.server_key' => 'sandbox-server-key',
            'services.midtrans.client_key' => 'sandbox-client-key',
            'services.midtrans.snap_api_url' => 'https://app.sandbox.midtrans.com',
        ]);

        Http::preventStrayRequests();
        Http::fake([
            'app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-123',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-123',
            ], 201),
        ]);

        $game = $this->createGame();
        $package = $this->createPackage($game);

        $orderResponse = $this->post(route('topup.store', ['game' => $game->slug]), [
            'game_user_id' => 'player-123',
            'topup_package_id' => $package->id,
        ]);
        $orderResponse->assertRedirect();

        $order = TopupOrder::query()->firstOrFail();

        $this->assertSame('unpaid', $order->payment_status);
        $orderResponse->assertSessionHas('topup_guest_order_codes', [$order->order_code]);

        $this->post(route('topup.payment.start', ['order' => $order->order_code]))
            ->assertRedirect(route('topup.success', ['order' => $order->order_code]));

        $this->assertDatabaseHas('topup_orders', [
            'id' => $order->id,
            'payment_status' => 'pending',
            'midtrans_snap_token' => 'snap-token-123',
        ]);

        $this->get(route('topup.success', ['order' => $order->order_code]))
            ->assertOk()
            ->assertSee('Pembayaran Midtrans')
            ->assertSee('Bayar Sekarang')
            ->assertSee('snap-token-123')
            ->assertSee('returnHomeAfterPayment')
            ->assertSee('pollOrderStatus');

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://app.sandbox.midtrans.com/snap/v1/transactions'
            && $request->method() === 'POST'
            && $request['transaction_details']['order_id'] === $order->order_code
            && $request['transaction_details']['gross_amount'] === 25000
            && $request->hasHeader('Authorization', 'Basic '.base64_encode('sandbox-server-key:'))
        );
    }

    public function test_signed_settlement_notification_marks_order_paid_and_is_idempotent(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-server-key']);
        $order = $this->createOrder();
        $notification = $this->settlementNotification($order);

        $this->postJson(route('midtrans.notifications'), $notification)
            ->assertOk()
            ->assertExactJson(['status' => 'ok']);

        $this->postJson(route('midtrans.notifications'), $notification)
            ->assertOk()
            ->assertExactJson(['status' => 'ok']);

        $this->assertDatabaseHas('topup_orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
            'status' => 'completed',
            'stock_reserved' => true,
            'midtrans_transaction_id' => 'midtrans-transaction-123',
            'midtrans_payment_type' => 'bank_transfer',
        ]);
    }

    public function test_expiration_notification_restores_reserved_stock_only_once(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-server-key']);
        $order = $this->createOrder(
            paymentStatus: 'pending',
            snapToken: 'snap-token-123',
            stockReserved: true
        );
        $package = $order->package;
        $notification = $this->settlementNotification($order);
        $notification['transaction_status'] = 'expire';

        $this->postJson(route('midtrans.notifications'), $notification)
            ->assertOk()
            ->assertExactJson(['status' => 'ok']);

        $this->postJson(route('midtrans.notifications'), $notification)
            ->assertOk()
            ->assertExactJson(['status' => 'ok']);

        $this->assertDatabaseHas('topup_orders', [
            'id' => $order->id,
            'payment_status' => 'cancelled',
            'stock_reserved' => false,
        ]);
        $this->assertDatabaseHas('topup_packages', [
            'id' => $package->id,
            'stock' => 5,
        ]);
    }

    public function test_invalid_signature_does_not_change_the_order(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-server-key']);
        $order = $this->createOrder();
        $notification = $this->settlementNotification($order);
        $notification['signature_key'] = str_repeat('0', 128);

        $this->postJson(route('midtrans.notifications'), $notification)
            ->assertForbidden();

        $this->assertDatabaseHas('topup_orders', [
            'id' => $order->id,
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);
    }

    public function test_signed_notification_with_a_different_amount_is_rejected(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-server-key']);
        $order = $this->createOrder();
        $notification = $this->settlementNotification($order, grossAmount: '25000.01');

        $this->postJson(route('midtrans.notifications'), $notification)
            ->assertUnprocessable();

        $this->assertDatabaseHas('topup_orders', [
            'id' => $order->id,
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);
    }

    public function test_guest_cannot_start_payment_for_an_order_not_in_their_session(): void
    {
        Http::preventStrayRequests();
        $order = $this->createOrder();

        $this->post(route('topup.payment.start', ['order' => $order->order_code]))
            ->assertNotFound();

        $this->assertDatabaseHas('topup_orders', [
            'id' => $order->id,
            'payment_status' => 'unpaid',
            'midtrans_snap_token' => null,
        ]);
    }

    public function test_legacy_order_cannot_be_charged_after_midtrans_is_added(): void
    {
        Http::preventStrayRequests();
        $order = $this->createOrder(paymentStatus: 'untracked', stockReserved: false);

        $this->withSession(['topup_guest_order_codes' => [$order->order_code]])
            ->post(route('topup.payment.start', ['order' => $order->order_code]))
            ->assertConflict();

        $this->assertDatabaseHas('topup_orders', [
            'id' => $order->id,
            'payment_status' => 'untracked',
            'midtrans_snap_token' => null,
        ]);
    }

    public function test_snap_success_callback_verifies_payment_redirects_home_and_updates_order_status(): void
    {
        config([
            'services.midtrans.server_key' => 'sandbox-server-key',
            'services.midtrans.api_url' => 'https://api.sandbox.midtrans.com',
        ]);
        Http::preventStrayRequests();

        $order = $this->createOrder(paymentStatus: 'pending', snapToken: 'snap-token-123');
        $this->withSession(['topup_guest_order_codes' => [$order->order_code]]);
        $statusResponse = $this->settlementNotification($order);
        unset($statusResponse['signature_key']);

        Http::fake([
            'api.sandbox.midtrans.com/v2/TU-TEST-ORDER/status' => Http::response(
                $statusResponse
            ),
        ]);

        $response = $this->postJson(route('topup.payment.confirm', ['order' => $order->order_code]));

        $response->assertOk()
            ->assertJsonPath('redirect_url', route('home'))
            ->assertSessionHas('payment_notice', 'Pembayaran berhasil! Pesananmu telah selesai.');
        $this->assertDatabaseHas('topup_orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Pembayaran berhasil! Pesananmu telah selesai.')
            ->assertSee(route('customer.history'));

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.sandbox.midtrans.com/v2/TU-TEST-ORDER/status'
            && $request->method() === 'GET'
            && $request->hasHeader('Authorization', 'Basic '.base64_encode('sandbox-server-key:'))
        );
    }

    public function test_snap_success_callback_does_not_mark_order_paid_when_midtrans_says_pending(): void
    {
        config([
            'services.midtrans.server_key' => 'sandbox-server-key',
            'services.midtrans.api_url' => 'https://api.sandbox.midtrans.com',
        ]);
        Http::preventStrayRequests();

        $order = $this->createOrder(paymentStatus: 'pending', snapToken: 'snap-token-123');
        $pendingStatusResponse = $this->settlementNotification($order);
        $pendingStatusResponse['status_code'] = '201';
        $pendingStatusResponse['transaction_status'] = 'pending';
        unset($pendingStatusResponse['signature_key']);
        $this->withSession(['topup_guest_order_codes' => [$order->order_code]]);
        Http::fake([
            'api.sandbox.midtrans.com/v2/TU-TEST-ORDER/status' => Http::response($pendingStatusResponse),
        ]);

        $this->postJson(route('topup.payment.confirm', ['order' => $order->order_code]))
            ->assertOk()
            ->assertJsonPath('redirect_url', route('home'))
            ->assertSessionHas('payment_notice_type', 'pending');

        $this->assertDatabaseHas('topup_orders', [
            'id' => $order->id,
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);
    }

    public function test_guest_cannot_confirm_payment_for_an_order_not_in_their_session(): void
    {
        Http::preventStrayRequests();
        $order = $this->createOrder(paymentStatus: 'pending', snapToken: 'snap-token-123');

        $this->postJson(route('topup.payment.confirm', ['order' => $order->order_code]))
            ->assertNotFound();

        $this->assertDatabaseHas('topup_orders', [
            'id' => $order->id,
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);
    }

    public function test_guest_order_status_endpoint_returns_latest_status_for_an_authorized_order(): void
    {
        $order = $this->createOrder(paymentStatus: 'pending', snapToken: 'snap-token-123');
        $this->withSession(['topup_guest_order_codes' => [$order->order_code]]);

        $this->getJson(route('topup.status', ['order' => $order->order_code]))
            ->assertOk()
            ->assertJsonPath('status', 'pending')
            ->assertJsonPath('payment_status', 'pending');

        $order->update([
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);

        $this->getJson(route('topup.status', ['order' => $order->order_code]))
            ->assertOk()
            ->assertJsonPath('status', 'completed')
            ->assertJsonPath('payment_status', 'paid');
    }

    public function test_guest_cannot_poll_status_for_an_order_not_in_their_session(): void
    {
        $order = $this->createOrder(paymentStatus: 'pending', snapToken: 'snap-token-123');

        $this->getJson(route('topup.status', ['order' => $order->order_code]))
            ->assertNotFound();
    }

    private function createGame(): Game
    {
        return Game::create([
            'name' => 'Free Fire',
            'slug' => 'free-fire',
            'description' => 'Game test',
            'is_active' => true,
        ]);
    }

    private function createPackage(Game $game, int $stock = 5): TopupPackage
    {
        return TopupPackage::create([
            'game_id' => $game->id,
            'name' => '250 Diamonds',
            'quantity' => 250,
            'stock' => $stock,
            'price' => 25000,
            'is_active' => true,
        ]);
    }

    private function createOrder(
        string $paymentStatus = 'unpaid',
        ?string $snapToken = null,
        bool $stockReserved = true
    ): TopupOrder {
        $game = $this->createGame();
        $package = $this->createPackage($game);

        if ($stockReserved) {
            $package->decrement('stock');
        }

        return TopupOrder::create([
            'order_code' => 'TU-TEST-ORDER',
            'game_id' => $game->id,
            'topup_package_id' => $package->id,
            'game_user_id' => 'player-123',
            'package_name' => $package->name,
            'quantity' => $package->quantity,
            'total_price' => $package->price,
            'status' => 'pending',
            'payment_status' => $paymentStatus,
            'stock_reserved' => $stockReserved,
            'midtrans_snap_token' => $snapToken,
        ]);
    }

    private function settlementNotification(
        TopupOrder $order,
        string $grossAmount = '25000.00'
    ): array {
        $notification = [
            'order_id' => $order->order_code,
            'status_code' => '200',
            'gross_amount' => $grossAmount,
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'transaction_id' => 'midtrans-transaction-123',
            'payment_type' => 'bank_transfer',
        ];

        $notification['signature_key'] = hash(
            'sha512',
            $notification['order_id']
                .$notification['status_code']
                .$notification['gross_amount']
                .'sandbox-server-key'
        );

        return $notification;
    }
}
