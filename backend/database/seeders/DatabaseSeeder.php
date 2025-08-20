<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@smartresto.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'badge_id' => 'BADGE001',
            'qr_code' => 'QR001',
            'is_active' => true,
        ]);

        // Create test users for each role
        $roles = ['serveur', 'caissier', 'cuisine', 'livreur'];
        foreach ($roles as $index => $role) {
            User::create([
                'name' => ucfirst($role) . ' User',
                'email' => $role . '@smartresto.com',
                'password' => Hash::make('password'),
                'role' => $role,
                'badge_id' => 'BADGE00' . ($index + 2),
                'qr_code' => 'QR00' . ($index + 2),
                'is_active' => true,
            ]);
        }

        // Create categories
        $categories = [
            ['name' => 'Entrées', 'description' => 'Nos entrées savoureuses'],
            ['name' => 'Plats principaux', 'description' => 'Nos plats signatures'],
            ['name' => 'Desserts', 'description' => 'Nos délicieux desserts'],
            ['name' => 'Boissons', 'description' => 'Nos boissons rafraîchissantes'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create sample products
        $products = [
            [
                'name' => 'Salade César',
                'price' => 8.99,
                'description' => 'Salade fraîche avec poulet grillé',
                'category_id' => 1,
                'stock' => 50,
                'is_available' => true,
            ],
            [
                'name' => 'Steak Frites',
                'price' => 24.99,
                'description' => 'Steak de bœuf avec frites maison',
                'category_id' => 2,
                'stock' => 30,
                'is_available' => true,
            ],
            [
                'name' => 'Tiramisu',
                'price' => 6.99,
                'description' => 'Dessert italien traditionnel',
                'category_id' => 3,
                'stock' => 20,
                'is_available' => true,
            ],
            [
                'name' => 'Coca-Cola',
                'price' => 2.99,
                'description' => 'Boisson gazeuse 33cl',
                'category_id' => 4,
                'stock' => 100,
                'is_available' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
