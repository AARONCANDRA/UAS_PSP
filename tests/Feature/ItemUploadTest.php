<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ItemUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_invalid_item_photo_upload_is_rejected(): void
    {
        $pegawai = User::factory()->create([
            'role' => 'pegawai',
        ]);

        $category = Category::factory()->create();

        $this->actingAs($pegawai)
            ->post('/items', [
                'category_id' => $category->id,
                'name' => 'Mouse',
                'sku' => 'MOU-001',
                'description' => 'Mouse standar',
                'sale_price' => 50000,
                'purchase_price' => 40000,
                'stock_quantity' => 10,
                'photo' => UploadedFile::fake()->create('malware.php', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors(['photo']);
    }

    public function test_pegawai_can_create_item_with_photo(): void
    {
        Storage::fake('public');

        $pegawai = User::factory()->create([
            'role' => 'pegawai',
        ]);

        $category = Category::factory()->create();

        $response = $this->actingAs($pegawai)->post('/items', [
            'category_id' => $category->id,
            'name' => 'Mouse',
            'sku' => 'MOU-001',
            'description' => 'Mouse standar',
            'sale_price' => 50000,
            'purchase_price' => 40000,
            'stock_quantity' => 10,
            'photo' => UploadedFile::fake()->image('mouse.jpg'),
        ]);

        $response->assertRedirect();

        $item = Item::query()->first();

        $this->assertNotNull($item);
        Storage::disk('public')->assertExists($item->photo_path);
    }

    public function test_pegawai_can_update_item_without_changing_sku(): void
    {
        $pegawai = User::factory()->create([
            'role' => 'pegawai',
        ]);

        $category = Category::factory()->create();
        $item = Item::factory()->create([
            'category_id' => $category->id,
            'sku' => 'MOU-001',
            'name' => 'Mouse',
        ]);

        $this->actingAs($pegawai)
            ->put("/items/{$item->id}", [
                'category_id' => $category->id,
                'name' => 'Mouse Ergonomic',
                'sku' => 'MOU-001',
                'description' => 'Mouse ergonomic',
                'sale_price' => 65000,
                'purchase_price' => 45000,
                'stock_quantity' => 12,
                'status' => 'active',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'sku' => 'MOU-001',
            'name' => 'Mouse Ergonomic',
        ]);
    }
}
