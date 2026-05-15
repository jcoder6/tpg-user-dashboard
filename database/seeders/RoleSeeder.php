<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Seed default roles (idempotent).
     */
    public function run(): void
    {
        $roles = [
            [
                'slug' => 'admin',
                'name' => 'Administrator',
                'description' => 'Full access to manage users and roles.',
            ],
            [
                'slug' => 'member',
                'name' => 'Member',
                'description' => 'Standard user access.',
            ],
        ];

        foreach ($roles as $role) {
            Role::query()->updateOrCreate(
                ['slug' => $role['slug']],
                [
                    'name' => $role['name'],
                    'description' => $role['description'],
                ],
            );
        }
    }
}
