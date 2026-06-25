<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeaturedProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_choose_the_product_shown_on_the_storefront(): void
    {
        [$current, $replacement] = $this->createProducts();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->patch(route('products.feature', $replacement))
            ->assertRedirect(route('products.index'));

        $this->assertFalse($current->fresh()->is_featured);
        $this->assertTrue($replacement->fresh()->is_featured);
        $this->assertSame(1, Product::where('is_featured', true)->count());
    }

    public function test_customer_cannot_choose_the_featured_product(): void
    {
        [, $replacement] = $this->createProducts();
        $customer = User::factory()->create(['role' => 'user']);

        $this->actingAs($customer)
            ->patch(route('products.feature', $replacement))
            ->assertForbidden();

        $this->assertFalse($replacement->fresh()->is_featured);
    }

    public function test_gallery_uses_the_featured_products_image_and_information(): void
    {
        [$featured] = $this->createProducts();
        $customer = User::factory()->create(['role' => 'user']);

        $this->actingAs($customer)
            ->get(route('gallery.index'))
            ->assertOk()
            ->assertSee($featured->name)
            ->assertSee('storage/products/featured.webp', false);
    }

    private function createProducts(): array
    {
        $category = Category::create([
            'name' => 'Destacados',
            'slug' => 'destacados',
        ]);

        $current = Product::create([
            'name' => 'Producto destacado actual',
            'cost' => 100,
            'stock' => 5,
            'category_id' => $category->id,
            'image' => 'products/featured.webp',
            'is_featured' => true,
        ]);

        $replacement = Product::create([
            'name' => 'Nuevo producto destacado',
            'cost' => 200,
            'stock' => 8,
            'category_id' => $category->id,
            'image' => 'products/replacement.webp',
            'is_featured' => false,
        ]);

        return [$current, $replacement];
    }
}
