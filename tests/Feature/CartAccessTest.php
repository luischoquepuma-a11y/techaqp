<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_access_the_cart(): void
    {
        $customer = User::factory()->create(['role' => 'user']);

        $this->actingAs($customer)
            ->get(route('cart.index'))
            ->assertOk();
    }

    public function test_admin_is_redirected_away_from_the_cart(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('cart.index'))
            ->assertRedirect(route('gallery.index'))
            ->assertSessionHas('error', 'El carrito de compras solo está disponible para clientes.');
    }

    public function test_admin_cannot_add_products_to_the_cart(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('cart.add'), [
                'product_id' => 1,
                'quantity' => 1,
            ])
            ->assertRedirect(route('gallery.index'));
    }

    public function test_gallery_shows_purchase_actions_only_to_customers(): void
    {
        $category = Category::create([
            'name' => 'Laptops',
            'slug' => 'laptops',
            'description' => 'Equipos portátiles',
        ]);

        Product::create([
            'name' => 'Laptop de prueba',
            'cost' => 999,
            'stock' => 5,
            'category_id' => $category->id,
            'description' => 'Producto para comprobar permisos.',
        ]);

        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'user']);

        $this->actingAs($admin)
            ->get(route('gallery.index'))
            ->assertOk()
            ->assertDontSee('Agregar al carrito')
            ->assertSee('Editar producto')
            ->assertSee('Detalles del producto');

        $this->actingAs($customer)
            ->get(route('gallery.index'))
            ->assertOk()
            ->assertSee('Agregar al carrito')
            ->assertDontSee('Editar producto')
            ->assertSee('Detalles del producto')
            ->assertSee('Se agregará 1 unidad al carrito');
    }

    public function test_one_click_adds_exactly_one_product_to_the_cart(): void
    {
        $customer = User::factory()->create(['role' => 'user']);
        $category = Category::create([
            'name' => 'Accesorios',
            'slug' => 'accesorios',
        ]);
        $product = Product::create([
            'name' => 'Mouse de prueba',
            'cost' => 49.99,
            'stock' => 5,
            'category_id' => $category->id,
        ]);

        $this->actingAs($customer)
            ->post(route('cart.add'), [
                'product_id' => $product->id,
                'quantity' => 1,
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->assertSame(1, CartItem::where('user_id', $customer->id)->count());
    }

    public function test_each_additional_click_increases_quantity_by_only_one(): void
    {
        $customer = User::factory()->create(['role' => 'user']);
        $category = Category::create([
            'name' => 'Audio',
            'slug' => 'audio',
        ]);
        $product = Product::create([
            'name' => 'Audífonos de prueba',
            'cost' => 99.99,
            'stock' => 5,
            'category_id' => $category->id,
        ]);

        $payload = ['product_id' => $product->id, 'quantity' => 1];

        $this->actingAs($customer)->post(route('cart.add'), $payload);
        $this->actingAs($customer)->post(route('cart.add'), $payload);

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }
}
