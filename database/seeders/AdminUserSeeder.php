<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::firstOrCreate(['name' => 'admin']);

        $user = User::updateOrCreate(
            ['email' => 'admin@kstore.com'],
            [
                'name' => 'KStore Admin',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ],
        );

        $user->assignRole($role);
    }
}
