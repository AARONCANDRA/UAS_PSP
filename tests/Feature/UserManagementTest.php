<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_create_pegawai_user(): void
    {
        $admin = User::factory()->create([
            'role' => 'administrator',
        ]);

        $response = $this->actingAs($admin)->post('/users', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'role' => 'pegawai',
            'status' => 'active',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'role' => 'pegawai',
        ]);
    }
}
