<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_open_purchase_order_form(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        Item::factory()->create([
            'name' => 'Keyboard Wireless',
            'sale_price' => 150000,
            'status' => 'active',
        ]);

        $this->actingAs($customer)
            ->get('/orders/create')
            ->assertOk()
            ->assertSee('Buat Pemesanan')
            ->assertSee('Keyboard Wireless');
    }

    public function test_customer_can_create_purchase_order_from_form(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $item = Item::factory()->create([
            'sale_price' => 150000,
            'status' => 'active',
        ]);

        $response = $this->actingAs($customer)->post('/orders', [
            'items' => [
                [
                    'item_id' => $item->id,
                    'quantity' => 2,
                    'unit_price' => 150000,
                ],
            ],
            'notes' => 'Dikirim ke kantor.',
        ]);

        $order = Order::query()->first();

        $response->assertRedirect('/orders/'.$order->id);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'user_id' => $customer->id,
            'status' => 'submitted',
            'total_amount' => 300000,
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'item_id' => $item->id,
            'quantity' => 2,
            'unit_price' => 150000,
            'subtotal' => 300000,
        ]);
    }

    public function test_customer_cannot_tamper_purchase_order_price(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $item = Item::factory()->create([
            'sale_price' => 150000,
            'status' => 'active',
        ]);

        $this->actingAs($customer)->post('/orders', [
            'items' => [
                [
                    'item_id' => $item->id,
                    'quantity' => 2,
                    'unit_price' => 1,
                ],
            ],
        ]);

        $this->assertDatabaseHas('orders', [
            'user_id' => $customer->id,
            'total_amount' => 300000,
        ]);
        $this->assertDatabaseHas('order_items', [
            'item_id' => $item->id,
            'quantity' => 2,
            'unit_price' => 150000,
            'subtotal' => 300000,
        ]);
    }
}
