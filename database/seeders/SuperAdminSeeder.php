<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run()
    {
      
        $user = User::where('email', 'sistemas.ti@infihuila.gov.co')->first();

        if (!$user) {
            $user = User::create([
                'name' => 'Super Administrador',
                'email' => 'sistemas.ti@infihuila.gov.co',
                'password' => Hash::make('12345678'), 
            ]);
        }

        $role = Role::firstOrCreate(['name' => 'Super_Administrador']);
        $user->assignRole($role);
    }
}
