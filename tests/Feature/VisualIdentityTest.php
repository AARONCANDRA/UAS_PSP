<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisualIdentityTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_uses_custom_storeops_identity(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('PSP StoreOps')
            ->assertSee('Kelola penjualan, pembelian, PO, dan stok dari satu ruang kerja.');
    }

    public function test_dashboard_uses_custom_storeops_shell(): void
    {
        $user = User::factory()->create([
            'role' => 'administrator',
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('PSP StoreOps')
            ->assertSee('Ringkasan operasional');
    }
}
