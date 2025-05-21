<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class AdminUserAndRolesSeeder extends Seeder
{
    public function run()
    {
        // Create default admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password123')
            ]
        );

        // Create admin role
        $role = Role::firstOrCreate(['name' => 'admin']);

        // Assign role to user
        $admin->assignRole($role);
    }
}