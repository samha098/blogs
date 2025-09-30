<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Create or update admin
        User::updateOrCreate(
        ['email' => 'samaha.nabeel@gmail.com'],
        [
        'name' => 'Admin User',
        'email_verified_at' => now(),
        'password' => Hash::make('qwertyuiop'),
        'is_admin' => true,
      ]
  );
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User User',
                'email_verified_at' => now(),
                'password' => Hash::make('User@12345'),
               'is_admin' => false,
            ]
        );
        
        // Use factory for test users but avoid duplicates by email uniqueness
        User::factory()->count(10)->create();
    }
}
