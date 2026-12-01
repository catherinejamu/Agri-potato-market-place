<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_success_page_can_finalize_payment_without_external_verification(): void
    {
        Http::fake([
            'https://api.paychangu.com/*' => Http::response(['status' => 'failed'], 500),
        ]);

        $user = User::factory()->create();
        $product = Product::create([
            'name' => 'Irish Potatoes',
            'price_per_kg' => 250,
            'stock_quantity' => 10,
            'farmer_id' => $user->id,
        ]);

        session([
            'checkout' => [
                'delivery_address' => 'Test Address',
                'payment_method' => 'TNM Mpamba',
                'total' => 500,
            ],
            'cart' => [
                $product->id => 2,
            ],
            'payment_tx_ref' => 'TX_test_123',
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/payment/success?tx_ref=TX_test_123');

        $response->assertOk();
        $response->assertViewIs('payment.success');
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'payment_status' => 'paid',
        ]);
        $this->assertDatabaseHas('payments', [
            'transaction_reference' => 'TX_test_123',
            'status' => 'completed',
        ]);
    }
}
