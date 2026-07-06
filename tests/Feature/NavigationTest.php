<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_sees_management_navigation_links(): void
    {
        $administrator = User::factory()->create([
            'role' => 'administrator',
        ]);

        $this->actingAs($administrator)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('User')
            ->assertSee(route('users.index'), false)
            ->assertSee('Kategori')
            ->assertSee(route('categories.index'), false)
            ->assertSee('Barang')
            ->assertSee(route('items.index'), false)
            ->assertSee('Penjualan')
            ->assertSee(route('sales.index'), false)
            ->assertSee('Pembelian')
            ->assertSee(route('purchases.index'), false)
            ->assertSee('Pemesanan')
            ->assertSee(route('orders.index'), false)
            ->assertSee('Laporan PDF')
            ->assertSee(route('reports.sales.pdf'), false);
    }

    public function test_customer_navigation_hides_staff_only_links(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $this->actingAs($customer)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Pemesanan')
            ->assertSee(route('orders.index'), false)
            ->assertDontSee('Master User')
            ->assertDontSee(route('users.index'), false)
            ->assertDontSee(route('sales.index'), false)
            ->assertDontSee(route('purchases.index'), false)
            ->assertDontSee(route('reports.sales.pdf'), false);
    }
}
