<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_see_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'pegawai',
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk();
    }
}
