<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSyncSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modules = [
            'user' => ['create', 'edit', 'delete', 'view', 'list'],
            'role' => ['create', 'edit', 'delete', 'view', 'list'],
            'vendor' => ['edit', 'delete', 'view', 'list'],
            'customer' => ['edit', 'delete', 'view', 'list'],
            'category' => ['create', 'edit', 'delete', 'view', 'list'],
            'offer' => ['edit', 'delete', 'view', 'list'],
            'contest' => ['edit', 'delete', 'view', 'list'],
            'campaign' => ['edit', 'delete', 'view', 'list'],
            'event' => ['create', 'edit', 'delete', 'view', 'list'],
            'ad' => ['edit', 'delete', 'view', 'list'],
            'subscription' => ['create', 'edit', 'delete', 'view', 'list'],
            'ads-packages' => ['create', 'edit', 'delete', 'view', 'list'],
            'ticket' => ['create', 'edit', 'delete', 'view', 'list'],
            'faq' => ['create', 'edit', 'delete', 'view', 'list'],
            'notifications-templates' => ['create', 'edit', 'delete', 'view', 'list'],
            'banner' => ['create', 'edit', 'delete', 'view', 'list'],
            'broadcast' => ['create', 'view', 'list'],
            'complaint' => ['view', 'edit', 'list'],
        ];

        $validPermissions = [];

        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                $permName = "$module $action";
                $permission = Permission::firstOrCreate(['name' => $permName]);
                $validPermissions[] = $permission->name;
            }
        }

        // Delete permissions not in the list
        Permission::whereNotIn('name', $validPermissions)->delete();

        // Sync all permissions to the admin role
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->syncPermissions(Permission::all());
    }
}
