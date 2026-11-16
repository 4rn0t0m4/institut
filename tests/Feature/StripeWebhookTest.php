<?php

namespace Tests\Feature;

use App\Mail\NewOrderAdmin;
use App\Mail\OrderConfirmation;
use App\Mail\PaymentFailed;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class StripeWebhookTest extends TestCase
{
    use RefreshDatabase;

    private const SECRET = 'whsec_test';

    private const INTENT = 'pi_test_123';

    protected function setUp(): void
    {
        parent::setUp();

        config(['cashier.webhook.secret' => self::SECRET]);
        Mail::fake();
    }

    private function sendEvent(string $type): TestResponse
    {
        $payload = json_encode([
            'id' => 'evt_'.uniqid(),
            'object' => 'event',
            'type' => $type,
            'data' => ['object' => ['id' => self::INTENT, 'object' => 'payment_intent']],
        ]);

        $timestamp = time();
        $signature = hash_hmac('sha256', "{$timestamp}.{$payload}", self::SECRET);

        return $this->call('POST', '/stripe/webhook', [], [], [], [
            'HTTP_STRIPE_SIGNATURE' => "t={$timestamp},v1={$signature}",
            'CONTENT_TYPE' => 'application/json',
        ], $payload);
    }

    /** Commande avec un article dont le stock (10) est géré, quantité commandée : 2. */
    private function createOrder(string $status = 'pending'): array
    {
        $product = Product::factory()->create(['manage_stock' => true, 'stock_quantity' => 10]);
        $order = Order::factory()->create([
            'status' => $status,
            'stripe_payment_intent_id' => self::INTENT,
        ]);
        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        return [$order, $product];
    }

    public function test_payment_succeeded_marks_pending_order_as_paid(): void
    {
        [$order, $product] = $this->createOrder();

        $this->sendEvent('payment_intent.succeeded')->assertOk();

        $order->refresh();
        $this->assertSame('processing', $order->status);
        $this->assertNotNull($order->paid_at);
        $this->assertSame(8, $product->fresh()->stock_quantity);
        Mail::assertSent(OrderConfirmation::class, 1);
        Mail::assertSent(NewOrderAdmin::class, 1);
    }

    /** Carte refusée, puis paiement réussi avec une autre carte sur le même PaymentIntent. */
    public function test_payment_succeeded_after_a_failed_attempt_marks_order_as_paid(): void
    {
        [$order, $product] = $this->createOrder();

        $this->sendEvent('payment_intent.payment_failed')->assertOk();
        $this->assertSame('failed', $order->fresh()->status);
        Mail::assertSent(PaymentFailed::class, 1);

        $this->sendEvent('payment_intent.succeeded')->assertOk();

        $order->refresh();
        $this->assertSame('processing', $order->status);
        $this->assertNotNull($order->paid_at);
        $this->assertSame(8, $product->fresh()->stock_quantity);
        Mail::assertSent(OrderConfirmation::class, 1);
        Mail::assertSent(NewOrderAdmin::class, 1);
    }

    public function test_late_payment_failed_event_does_not_downgrade_paid_order(): void
    {
        [$order] = $this->createOrder();

        $this->sendEvent('payment_intent.succeeded')->assertOk();
        $this->sendEvent('payment_intent.payment_failed')->assertOk();

        $this->assertSame('processing', $order->fresh()->status);
        Mail::assertNotSent(PaymentFailed::class);
    }

    public function test_duplicate_payment_succeeded_event_is_processed_once(): void
    {
        [$order, $product] = $this->createOrder();

        $this->sendEvent('payment_intent.succeeded')->assertOk();
        $this->sendEvent('payment_intent.succeeded')->assertOk();

        $this->assertSame('processing', $order->fresh()->status);
        $this->assertSame(8, $product->fresh()->stock_quantity);
        Mail::assertSent(OrderConfirmation::class, 1);
    }

    public function test_invalid_signature_is_rejected(): void
    {
        [$order] = $this->createOrder();

        $this->call('POST', '/stripe/webhook', [], [], [], [
            'HTTP_STRIPE_SIGNATURE' => 't='.time().',v1=invalide',
            'CONTENT_TYPE' => 'application/json',
        ], '{"type":"payment_intent.succeeded"}')->assertStatus(400);

        $this->assertSame('pending', $order->fresh()->status);
    }
}
