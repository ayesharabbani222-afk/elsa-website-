<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'email_verified_at' => now(),
                'password' => Hash::make('123123123'), // Change this to something secure
            ]
        );

        // // Assign "Super Admin" role if you're using Spatie Laravel-Permission
        // if (method_exists($user, 'assignRole')) {
        //     $user->assignRole('Super Admin');
        // }
    }
}
