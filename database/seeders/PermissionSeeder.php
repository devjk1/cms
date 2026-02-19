<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => 'Super Admin']);

        $admin  = Role::create(['name' => 'Admin']);
        $editor = Role::create(['name' => 'Editor']);
        $writer = Role::create(['name' => 'Writer']);

        Permission::create(['name' => 'access control panel']);
        Permission::create(['name' => 'manage files']);
        Permission::create(['name' => 'import db']);
        Permission::create(['name' => 'export db']);

        Permission::create(['name' => 'search']);
        Permission::create(['name' => 'view unpublished pages']);

        Permission::create(['name' => 'create pages']);
        Permission::create(['name' => 'view all pages']);
        Permission::create(['name' => 'view own pages']);
        Permission::create(['name' => 'update all pages']);
        Permission::create(['name' => 'update own pages']);
        Permission::create(['name' => 'delete all pages']);
        Permission::create(['name' => 'delete own pages']);

        Permission::create(['name' => 'publish all pages']);
        Permission::create(['name' => 'publish own pages']);
        Permission::create(['name' => 'unpublish all pages']);
        Permission::create(['name' => 'unpublish own pages']);

        Permission::create(['name' => 'view sources']);
        Permission::create(['name' => 'update all sources']);
        Permission::create(['name' => 'update own sources']);

        Permission::create(['name' => 'view authors']);
        Permission::create(['name' => 'update authors']);

        Permission::create(['name' => 'view conferences']);
        Permission::create(['name' => 'update conferences']);

        Permission::create(['name' => 'view editors']);
        Permission::create(['name' => 'update editors']);

        Permission::create(['name' => 'view journals']);
        Permission::create(['name' => 'update journals']);

        Permission::create(['name' => 'view locations']);
        Permission::create(['name' => 'update locations']);

        Permission::create(['name' => 'view publishers']);
        Permission::create(['name' => 'update publishers']);

        Permission::create(['name' => 'view tags']);
        Permission::create(['name' => 'create tags']);
        Permission::create(['name' => 'update tags']);

        $admin->syncPermissions([
            'access control panel',
            'import db',
            'export db',

            'search',
            'view unpublished pages',

            'create pages',
            'view all pages',
            'update all pages',
            'delete all pages',

            'publish all pages',
            'unpublish all pages',

            'view sources',
            'update all sources',

            'view authors',
            'update authors',

            'view conferences',
            'update conferences',

            'view editors',
            'update editors',

            'view journals',
            'update journals',

            'view locations',
            'update locations',

            'view publishers',
            'update publishers',

            'view tags',
            'create tags',
            'update tags',
        ]);
        $editor->syncPermissions([
            'search',
            'view unpublished pages',

            'create pages',
            'view all pages',
            'update all pages',

            'publish all pages',
            'unpublish all pages',

            'view sources',
            'update all sources',

            'view authors',
            'update authors',

            'view conferences',
            'update conferences',

            'view editors',
            'update editors',

            'view journals',
            'update journals',

            'view locations',
            'update locations',

            'view publishers',
            'update publishers',

            'view tags',
            'create tags',
            'update tags',
        ]);
        $writer->syncPermissions([
            'search',
            'view unpublished pages',

            'create pages',
            'view own pages',
            'update own pages',

            'view sources',
            'update own sources',

            'view authors',

            'view conferences',

            'view editors',

            'view journals',

            'view locations',

            'view publishers',

            'view tags',
        ]);
    }
}
