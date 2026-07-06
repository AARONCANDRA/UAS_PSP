<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_only_view_own_orders(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $otherCustomer = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = Order::factory()->create([
            'user_id' => $otherCustomer->id,
            'status' => 'submitted',
        ]);

        $this->actingAs($customer)
            ->get("/orders/{$order->id}")
            ->assertForbidden();
    }

    public function test_customer_only_sees_own_orders_in_index(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $otherCustomer = User::factory()->create([
            'role' => 'customer',
        ]);

        $ownOrder = Order::factory()->create([
            'user_id' => $customer->id,
            'order_number' => 'PO-MILIK-SAYA',
        ]);

        $otherOrder = Order::factory()->create([
            'user_id' => $otherCustomer->id,
            'order_number' => 'PO-ORANG-LAIN',
        ]);

        $this->actingAs($customer)
            ->get('/orders')
            ->assertOk()
            ->assertSee($ownOrder->order_number)
            ->assertDontSee($otherOrder->order_number);
    }

    public function test_pegawai_can_approve_submitted_order(): void
    {
        $pegawai = User::factory()->create([
            'role' => 'pegawai',
        ]);

        $order = Order::factory()->create([
            'status' => 'submitted',
        ]);

        $this->actingAs($pegawai)
            ->patch("/orders/{$order->id}/status", [
                'status' => 'approved',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'approved',
        ]);
    }

    public function test_pegawai_sees_order_status_update_form(): void
    {
        $pegawai = User::factory()->create([
            'role' => 'pegawai',
        ]);

        $order = Order::factory()->create([
            'status' => 'submitted',
        ]);

        $this->actingAs($pegawai)
            ->get("/orders/{$order->id}")
            ->assertOk()
            ->assertSee('Update Status')
            ->assertSee(route('orders.status.update', $order), false);
    }

    public function test_customer_does_not_see_order_status_update_form(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $order = Order::factory()->create([
            'user_id' => $customer->id,
            'status' => 'submitted',
        ]);

        $this->actingAs($customer)
            ->get("/orders/{$order->id}")
            ->assertOk()
            ->assertDontSee('Update Status')
            ->assertDontSee(route('orders.status.update', $order), false);
    }
}
