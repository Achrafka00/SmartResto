<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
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
        ]);

        // Create other role users
        $roles = ['serveur', 'caissier', 'cuisine', 'livreur'];
        foreach ($roles as $index => $role) {
            User::create([
                'name' => ucfirst($role) . ' User',
                'email' => $role . '@smartresto.com',
                'password' => Hash::make('password'),
                'role' => $role,
                'badge_id' => 'BADGE00' . ($index + 2),
                'qr_code' => 'QR00' . ($index + 2),
            ]);
        }
    }
}