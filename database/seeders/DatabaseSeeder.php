<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database ("php artisan migrate --seed" or "php artisan db:seed").
     */
    public function run(): void
    {
        // forceCreate() skips the #[Fillable] whitelist on the User model.
        // We need that here because 'role' is deliberately NOT fillable
        // (so a visitor can never make themselves admin through the register form).
        User::forceCreate([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::forceCreate([
            'name' => 'Normal User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}
