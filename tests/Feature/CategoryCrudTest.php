<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_pegawai_can_create_category(): void
    {
        $pegawai = User::factory()->create([
            'role' => 'pegawai',
        ]);

        $response = $this->actingAs($pegawai)->post('/categories', [
            'name' => 'Elektronik',
            'slug' => 'elektronik',
            'description' => 'Kategori barang elektronik',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('categories', [
            'name' => 'Elektronik',
            'slug' => 'elektronik',
        ]);
    }

    public function test_pegawai_can_update_category_without_changing_slug(): void
    {
        $pegawai = User::factory()->create([
            'role' => 'pegawai',
        ]);

        $category = Category::factory()->create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
        ]);

        $this->actingAs($pegawai)
            ->put("/categories/{$category->id}", [
                'name' => 'Elektronik Kantor',
                'slug' => 'elektronik',
                'description' => 'Kategori elektronik kantor',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Elektronik Kantor',
            'slug' => 'elektronik',
        ]);
    }
}
