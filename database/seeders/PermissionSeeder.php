<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [

            'access dashboard',

            'impersonate',

            'view users',
            'create users',
            'update users',
            'delete users',

            'view roles',
            'create roles',
            'update roles',
            'delete roles',

            'view permissions',
            'create permissions',
            'update permissions',
            'delete permissions',

            'access pos',
            'view orders',
            'create orders',
            'update orders',
            'delete orders',
            'refund orders',

            'view products',
            'create products',
            'update products',
            'delete products',

            'view categories',
            'create categories',
            'update categories',
            'delete categories',

            'view customers',
            'create customers',
            'update customers',
            'delete customers',

            'view shipments',
            'create shipments',
            'update shipments',

            'view reports',
            'export reports',
        ];

        foreach ($permissions as $permission) {
            Permission::query()->updateOrCreate([
                'name' => $permission,
            ]);
        }

    }
}
