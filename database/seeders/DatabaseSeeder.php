<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Cuartel;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use LDAP\Result;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        /* User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]); */
        $user = User::find(1);

        $role = Role::create(['name' => 'Administrador']);

        $user->assignRole($role);

        $permission = Permission::create(
            ['name' => 'Crear Ticket',
                'guard_name' => 'web'],
            ['name' => 'Asignar Agente',
                'guard_name' => 'web'
        ]);
        $role->givePermissionTo($permission);

        $role->save();        
    }
}
