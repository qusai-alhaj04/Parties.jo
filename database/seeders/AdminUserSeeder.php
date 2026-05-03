<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $adminEmail = 'admin@parties.jo';

        if (!User::where('email', $adminEmail)->exists()) {
            User::create([
                'first_name' => 'Admin',
                'last_name' => 'User',
                'email'    => $adminEmail,
                'password' => Hash::make('password123'),
                'phone'    => '0790000000',
                'role'     => 'admin',
                // 'status'   => 'active',
            ]);

            $this->command->info('The admin account has been created successfully! ' . 'Email: ' . $adminEmail . ' | Password: password123');
        } else {
            $this->command->info('  Admin account already exists with email: ' . $adminEmail);
        }
    }
}
