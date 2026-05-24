<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesSeeder extends Seeder
{
    public function run()
    {
       
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

       
        $superAdmin = Role::where('name', 'Super_Administrador')->first();
        $admin = Role::where('name', 'Administrador')->first();
        $soporte = Role::where('name', 'Soporte')->first();
        $usuario = Role::where('name', 'Usuario')->first();

        $superAdmin->syncPermissions(Permission::all());

        $admin->syncPermissions([
            'ver-ticket',
            'editar-ticket',
        ]);
        
        $soporte->syncPermissions([
            'ver-ticket',
            'editar-ticket',
        ]);

       
        $usuario->syncPermissions([
            'ver tickets',
            'crear tickets',
        ]);
    }
}
