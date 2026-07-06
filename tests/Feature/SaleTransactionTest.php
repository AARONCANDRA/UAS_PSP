<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_pegawai_can_submit_sale_from_form(): void
    {
        $pegawai = User::factory()->create([
            'role' => 'pegawai',
        ]);

        $item = Item::factory()->create([
            'stock_quantity' => 10,
        ]);

        $response = $this->actingAs($pegawai)->post('/sales', [
            'sale_date' => now()->toDateString(),
            'items' => [
                [
                    'item_id' => $item->id,
                    'quantity' => 2,
                    'unit_price' => 50000,
                ],
            ],
        ]);

        $response->assertRedirect();

        $this->assertSame(8, $item->fresh()->stock_quantity);
    }
}
