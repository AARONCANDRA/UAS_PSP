<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PurchaseTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_pegawai_can_submit_purchase_from_form(): void
    {
        $pegawai = User::factory()->create([
            'role' => 'pegawai',
        ]);

        $item = Item::factory()->create([
            'stock_quantity' => 10,
        ]);

        $response = $this->actingAs($pegawai)->post('/purchases', [
            'purchase_date' => now()->toDateString(),
            'supplier_name' => 'PT Sumber Jaya',
            'items' => [
                [
                    'item_id' => $item->id,
                    'quantity' => 5,
                    'unit_price' => 25000,
                ],
            ],
        ]);

        $response->assertRedirect();

        $this->assertSame(15, $item->fresh()->stock_quantity);
    }
}
