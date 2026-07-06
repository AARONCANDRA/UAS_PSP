<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_demo_roles_and_master_data(): void
    {
        $this->seed();

        $this->assertDatabaseHas('users', [
            'email' => 'admin@example.com',
            'role' => 'administrator',
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'pegawai@example.com',
            'role' => 'pegawai',
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'customer@example.com',
            'role' => 'customer',
        ]);

        $this->assertGreaterThanOrEqual(2, Category::query()->count());
        $this->assertGreaterThanOrEqual(3, Item::query()->count());
        $this->assertTrue(User::query()->where('status', 'active')->exists());
    }
}
