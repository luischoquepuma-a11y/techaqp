<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Tech',
            'email' => 'admin@techaqp.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Usuario Demo',
            'email' => 'user@techaqp.com',
            'password' => bcrypt('user123'),
            'role' => 'user',
        ]);

        $categories = [
            ['name' => 'Laptops', 'slug' => 'laptops', 'description' => 'Laptops y notebooks de última generación'],
            ['name' => 'Smartphones', 'slug' => 'smartphones', 'description' => 'Teléfonos inteligentes y accesorios'],
            ['name' => 'Audífonos', 'slug' => 'audifonos', 'description' => 'Audífonos y cascos de audio'],
            ['name' => 'Accesorios', 'slug' => 'accesorios', 'description' => 'Accesorios tecnológicos varios'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        $products = [
            ['name' => 'Laptop HP Pavilion 15', 'cost' => 899.99, 'stock' => 10, 'category_id' => 1, 'description' => 'Laptop HP Pavilion con Intel Core i5, 8GB RAM, 256GB SSD'],
            ['name' => 'MacBook Air M3', 'cost' => 1299.99, 'stock' => 5, 'category_id' => 1, 'description' => 'Apple MacBook Air con chip M3, 8GB RAM, 256GB SSD'],
            ['name' => 'iPhone 16 Pro', 'cost' => 1099.99, 'stock' => 15, 'category_id' => 2, 'description' => 'Apple iPhone 16 Pro con cámara de 48MP'],
            ['name' => 'Samsung Galaxy S25', 'cost' => 999.99, 'stock' => 12, 'category_id' => 2, 'description' => 'Samsung Galaxy S25 con pantalla Dynamic AMOLED'],
            ['name' => 'Audífonos Sony WH-1000XM5', 'cost' => 349.99, 'stock' => 20, 'category_id' => 3, 'description' => 'Audífonos inalámbricos con cancelación de ruido'],
            ['name' => 'AirPods Pro 2', 'cost' => 249.99, 'stock' => 25, 'category_id' => 3, 'description' => 'Apple AirPods Pro con audio espacial'],
            ['name' => 'Mouse Logitech MX Master 3S', 'cost' => 99.99, 'stock' => 30, 'category_id' => 4, 'description' => 'Mouse ergonómico inalámbrico premium'],
            ['name' => 'Teclado Mecánico Redragon', 'cost' => 79.99, 'stock' => 40, 'category_id' => 4, 'description' => 'Teclado mecánico RGB con switches Cherry MX'],
            ['name' => 'Monitor LG 27 pulgadas 4K', 'cost' => 449.99, 'stock' => 8, 'category_id' => 4, 'description' => 'Monitor LG UltraFine 27" 4K IPS'],
            ['name' => 'iPad Air M2', 'cost' => 599.99, 'stock' => 10, 'category_id' => 2, 'description' => 'Apple iPad Air con chip M2, 64GB'],
        ];

        foreach ($products as $prod) {
            Product::create($prod);
        }

        User::create([
            'name' => 'Carlos López',
            'email' => 'carlos@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        User::create([
            'name' => 'María García',
            'email' => 'maria@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);
    }
}
