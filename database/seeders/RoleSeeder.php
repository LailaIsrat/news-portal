<?php

namespace Database\Seeders;

use App\Enum\CommonStatus;
use App\Models\RoleExtended;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = RoleExtended::ROLES;

        foreach ($roles as $role) {
            RoleExtended::query()->firstOrCreate([
                'name' => $role,
                'guard_name' => 'web',
                'status'   => CommonStatus::ACTIVE->value,
            ]);
        }
        $this->command->info('Roles seeded successfully.');
    }
}
