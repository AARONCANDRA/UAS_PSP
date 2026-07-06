<?php

namespace Tests\Feature;

use App\Models\Sale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_sale_has_many_sale_items(): void
    {
        $sale = Sale::factory()->create();

        $this->assertCount(0, $sale->items);
    }
}
