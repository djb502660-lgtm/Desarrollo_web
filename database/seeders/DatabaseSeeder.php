<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuario de prueba
        User::create([
            'name' => 'Admin Usuario',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Crear categorías de ejemplo
        $categories = [
            ['nombre' => 'Electrónica', 'descripcion' => 'Productos electrónicos varios'],
            ['nombre' => 'Ropa', 'descripcion' => 'Prendas de vestir'],
            ['nombre' => 'Alimentos', 'descripcion' => 'Productos alimenticios'],
            ['nombre' => 'Hogar', 'descripcion' => 'Artículos para el hogar'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Crear productos de ejemplo
        $products = [
            ['nombre' => 'Laptop Dell', 'precio' => 899.99, 'stock' => 15, 'estado' => 'activo', 'category_id' => 1],
            ['nombre' => 'Mouse Inalámbrico', 'precio' => 25.50, 'stock' => 50, 'estado' => 'activo', 'category_id' => 1],
            ['nombre' => 'Monitor LG 24"', 'precio' => 199.99, 'stock' => 20, 'estado' => 'activo', 'category_id' => 1],
            ['nombre' => 'Camiseta Básica', 'precio' => 19.99, 'stock' => 8, 'estado' => 'activo', 'category_id' => 2],
            ['nombre' => 'Pantalones Vaqueros', 'precio' => 49.99, 'stock' => 12, 'estado' => 'activo', 'category_id' => 2],
            ['nombre' => 'Café Premium', 'precio' => 12.99, 'stock' => 3, 'estado' => 'inactivo', 'category_id' => 3],
            ['nombre' => 'Arroz Integral', 'precio' => 5.99, 'stock' => 100, 'estado' => 'activo', 'category_id' => 3],
            ['nombre' => 'Almohada Confort', 'precio' => 39.99, 'stock' => 7, 'estado' => 'activo', 'category_id' => 4],
            ['nombre' => 'Sábanas Premium', 'precio' => 49.99, 'stock' => 5, 'estado' => 'activo', 'category_id' => 4],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
