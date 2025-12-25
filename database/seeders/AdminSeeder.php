<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@store.com',
            'password' => Hash::make('Admin123!'),
            'role_id' => Role::ADMIN,
            'credit' => 0, // Admins don't need credit
        ]);
    }
}
