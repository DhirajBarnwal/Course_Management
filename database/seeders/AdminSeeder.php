<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Delete existing admin to avoid duplicates
        User::where('role', 'admin')->delete();

        User::create([
            'name'                 => 'Super Admin',
            'email'                => 'admin@cms.com',
            'password'             => Hash::make('Admin@1234'),
            'role'                 => 'admin',
            'must_change_password' => false,
        ]);

        $this->command->info('✅ Admin created: admin@cms.com / Admin@1234');
    }
}