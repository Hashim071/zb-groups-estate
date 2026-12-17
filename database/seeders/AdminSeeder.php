<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check karein ke pehle se admin mojood toh nahi (duplicate entry se bachne ke liye)
        Admin::updateOrCreate(
            ['email' => 'admin@gmail.com'], // Unique identifier email
            [
                'name' => 'Admin',
                'username' => 'admin',
                'email' => 'admin@gmail.com',
                'phone' => '923055965194',
                'avatar' => null, // Initial state par default / null rahega
                'password' => Hash::make('admin123'), // Default secure password
            ]
        );
    }
}
