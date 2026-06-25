<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_product(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = $this->createCategory();

        $this->actingAs($admin)
            ->post(route('products.store'), [
                'name' => 'Monitor profesional',
                'cost' => 499.90,
                'stock' => 12,
                'category_id' => $category->id,
                'description' => 'Monitor creado desde la administración.',
                'is_featured' => 0,
            ])
            ->assertRedirect(route('products.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('products', [
            'name' => 'Monitor profesional',
            'stock' => 12,
            'category_id' => $category->id,
        ]);
    }

    public function test_admin_can_update_and_feature_a_product(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = $this->createCategory();
        $currentFeatured = Product::create([
            'name' => 'Destacado anterior',
            'cost' => 100,
            'stock' => 2,
            'category_id' => $category->id,
            'is_featured' => true,
        ]);
        $product = Product::create([
            'name' => 'Producto editable',
            'cost' => 200,
            'stock' => 3,
            'category_id' => $category->id,
            'is_featured' => false,
        ]);

        $this->actingAs($admin)
            ->put(route('products.update', $product), [
                'name' => 'Producto actualizado',
                'cost' => 250.50,
                'stock' => 8,
                'category_id' => $category->id,
                'description' => 'Datos actualizados.',
                'is_featured' => 1,
            ])
            ->assertRedirect(route('products.index'))
            ->assertSessionHasNoErrors();

        $this->assertSame('Producto actualizado', $product->fresh()->name);
        $this->assertTrue($product->fresh()->is_featured);
        $this->assertFalse($currentFeatured->fresh()->is_featured);
    }

    public function test_negative_price_and_stock_are_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = $this->createCategory();

        $this->actingAs($admin)
            ->post(route('products.store'), [
                'name' => 'Producto inválido',
                'cost' => -10,
                'stock' => -2,
                'category_id' => $category->id,
            ])
            ->assertSessionHasErrors(['cost', 'stock']);

        $this->assertDatabaseMissing('products', [
            'name' => 'Producto inválido',
        ]);
    }

    private function createCategory(): Category
    {
        return Category::create([
            'name' => 'Monitores',
            'slug' => 'monitores',
        ]);
    }
}
