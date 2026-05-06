<?php

namespace Tests\Feature;

use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_payment_creates_record_and_returns_normalized_response(): void
    {
        $response = $this->postJson('/api/payments', [
            'provider' => 'paygate_a',
            'amount' => '100.00',
            'currency' => 'USD',
            'order_id' => 'ORD-1',
        ]);

        $response
            ->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id', 'provider', 'order_id', 'external_id',
                    'amount', 'currency', 'status', 'payment_url', 'created_at',
                ],
            ])
            ->assertJsonPath('data.provider', 'paygate_a')
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.order_id', 'ORD-1')
            ->assertJsonPath('data.amount', '100.00');

        $this->assertDatabaseHas('payments', [
            'provider' => 'paygate_a',
            'order_id' => 'ORD-1',
            'status' => 'pending',
        ]);
    }

    public function test_post_payment_with_invalid_provider_returns_422(): void
    {
        $this->postJson('/api/payments', [
            'provider' => 'paygate_z',
            'amount' => '100.00',
            'currency' => 'USD',
            'order_id' => 'X',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['provider']);
    }

    public function test_callback_updates_payment_status(): void
    {
        $payment = Payment::create([
            'provider' => 'paygate_a',
            'order_id' => 'ORD-1',
            'external_id' => 'a-12345',
            'amount' => 100.00,
            'currency' => 'USD',
            'status' => 'pending',
            'payment_url' => 'https://x',
        ]);

        $this->postJson('/api/callbacks/paygate-a', [
            'payment_id' => 'a-12345',
            'merchant_order_id' => 'ORD-1',
            'status' => 'paid',
        ])
            ->assertStatus(200)
            ->assertExactJson(['ok' => true]);

        $this->assertSame('success', $payment->fresh()->status->value);
    }

    public function test_callback_with_unknown_external_id_returns_404(): void
    {
        $this->postJson('/api/callbacks/paygate-a', [
            'payment_id' => 'a-doesnotexist',
            'status' => 'paid',
        ])->assertStatus(404);
    }

    public function test_callback_with_unknown_provider_returns_400(): void
    {
        $this->postJson('/api/callbacks/paygate-z', [
            'any' => 'thing',
        ])
            ->assertStatus(400)
            ->assertJsonPath('error', 'Unknown provider [paygate_z]');
    }

    public function test_index_returns_list_filtered_by_provider(): void
    {
        Payment::create([
            'provider' => 'paygate_a', 'order_id' => 'A1', 'external_id' => 'a-1',
            'amount' => 10, 'currency' => 'USD', 'status' => 'pending',
        ]);
        Payment::create([
            'provider' => 'paygate_b', 'order_id' => 'B1', 'external_id' => 'b-1',
            'amount' => 20, 'currency' => 'USD', 'status' => 'pending',
        ]);

        $this->getJson('/api/payments')
            ->assertStatus(200)
            ->assertJsonCount(2, 'data');

        $this->getJson('/api/payments?provider=paygate_a')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.provider', 'paygate_a');
    }

    public function test_show_returns_single_payment_via_route_model_binding(): void
    {
        $payment = Payment::create([
            'provider' => 'paygate_b', 'order_id' => 'ORD-2', 'external_id' => 'b-9',
            'amount' => 50, 'currency' => 'EUR', 'status' => 'pending',
        ]);

        $this->getJson("/api/payments/{$payment->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.id', $payment->id)
            ->assertJsonPath('data.external_id', 'b-9');
    }
}
