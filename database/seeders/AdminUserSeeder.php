<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'axongroup.ltd@gmail.com'],
            [
                'name' => 'Bibek Chhetri',
                'password' => Hash::make('Axonbuilders@123'),
                'verification_code' => null,
                'email_verified_at' => now(), // mark email as verified for admin
                'is_admin' => true, // <-- set user as admin
            ]
        );
    }
}
