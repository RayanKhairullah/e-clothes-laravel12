<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Super Admin Role
        $superAdmin = Role::query()->updateOrCreate(['name' => 'Super Admin']);
        $allPermissions = Permission::all()->pluck('name')->toArray();
        $superAdmin->givePermissionTo($allPermissions);

        // Cashier Role
        $cashier = Role::query()->updateOrCreate(['name' => 'Cashier']);
        $cashierPermissions = [
            'access pos',
            'view orders',
            'create orders',
            'view products',
            'view categories',
            'view customers',
            'create customers',
            'update customers',
        ];
        $cashier->givePermissionTo($cashierPermissions);

        // Online Manager Role
        $onlineManager = Role::query()->updateOrCreate(['name' => 'Online Manager']);
        $onlineManagerPermissions = [
            'view orders',
            'update orders',
            'view products',
            'view categories',
            'view customers',
            'view shipments',
            'create shipments',
            'update shipments',
            'view reports',
        ];
        $onlineManager->givePermissionTo($onlineManagerPermissions);

    }
}
