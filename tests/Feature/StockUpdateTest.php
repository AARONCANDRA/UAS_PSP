<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_sale_decreases_stock_when_confirmed(): void
    {
        $item = Item::factory()->create([
            'stock_quantity' => 10,
        ]);

        $pegawai = User::factory()->create([
            'role' => 'pegawai',
        ]);

        app(\App\Services\SaleService::class)->create([
            'user_id' => $pegawai->id,
            'sale_number' => 'SL-0001',
            'sale_date' => now()->toDateString(),
            'items' => [
                [
                    'item_id' => $item->id,
                    'quantity' => 2,
                    'unit_price' => 50000,
                ],
            ],
        ]);

        $this->assertSame(8, $item->fresh()->stock_quantity);
    }

    public function test_purchase_increases_stock_when_confirmed(): void
    {
        $item = Item::factory()->create([
            'stock_quantity' => 10,
        ]);

        $pegawai = User::factory()->create([
            'role' => 'pegawai',
        ]);

        app(\App\Services\PurchaseService::class)->create([
            'user_id' => $pegawai->id,
            'purchase_number' => 'PB-0001',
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

        $this->assertSame(15, $item->fresh()->stock_quantity);
    }
}
