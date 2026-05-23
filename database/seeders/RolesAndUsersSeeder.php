<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolesAndUsersSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['Admin', 'Purchase Dept', 'Engineer', 'Store Manager'];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        $users = [
            ['name' => 'Admin User', 'email' => 'admin@bom.local', 'role' => 'Admin'],
            ['name' => 'Purchase Manager', 'email' => 'purchase@bom.local', 'role' => 'Purchase Dept'],
            ['name' => 'Design Engineer', 'email' => 'engineer@bom.local', 'role' => 'Engineer'],
            ['name' => 'Store Manager', 'email' => 'store@bom.local', 'role' => 'Store Manager'],
        ];

        foreach ($users as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    // Plain text — User model "hashed" cast hashes once on save.
                    'password' => 'password',
                ]
            );
            $user->syncRoles([$data['role']]);
        }
    }
}
