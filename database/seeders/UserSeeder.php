<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create an admin user if it doesn't exist
        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // If Spatie roles are available, ensure an 'admin' role exists and assign it
        if (class_exists(\Spatie\Permission\Models\Role::class) && method_exists($user, 'assignRole')) {
            \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin']);
            $user->assignRole('admin');
        }
    }
}
