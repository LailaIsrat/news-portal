<?php

namespace Database\Seeders;

use App\Enum\UserStatus;
use App\Models\RoleExtended;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {

        // $adminUser = User::where('email', 'superAdmin@one.com')->role('Super Admin')->first();

        // if (!$adminUser) {
        //     $this->command->error('Admin user not found. Please run AdminSeeder first.');
        //     return;
        // }
        // Auth::setUser($adminUser);
        $managementLists = [
            [
                'email'    => 'superAdmin@one.com',
                'name'     => 'Super Admin',
                'password' => Hash::make('12345678'),
                'status'   => UserStatus::ACTIVE->value,
                'role'     => RoleExtended::ROLE_SUPER_ADMIN,
            ],

            [
                'email'    => 'editorInChief@one.com',
                'name'     => 'Editor in Chief',
                'password' => Hash::make('12345678'),
                'status'   => UserStatus::ACTIVE->value,
                'role'     => RoleExtended::ROLE_EDITOR_IN_CHIEF,
            ],
            [
                'email'    => 'editor@one.com',
                'name'     => 'Editor',
                'password' => Hash::make('12345678'),
                'status'   => UserStatus::ACTIVE->value,
                'role'     => RoleExtended::ROLE_EDITOR,
            ],
            [
                'email'    => 'reporter@one.com',
                'name'     => 'Reporter',
                'password' => Hash::make('12345678'),
                'status'   => UserStatus::ACTIVE->value,
                'role'     => RoleExtended::ROLE_REPORTER,
            ],
            [
                'email'    => 'advertisementManager@one.com',
                'name'     => 'Advertisement Manager',
                'password' => Hash::make('12345678'),
                'status'   => UserStatus::ACTIVE->value,
                'role'     => RoleExtended::ROLE_ADVERTISEMENT_MANAGER,
            ],
            [
                'email'    => 'moderator@one.com',
                'name'     => 'Moderator',
                'password' => Hash::make('12345678'),
                'status'   => UserStatus::ACTIVE->value,
                'role'     => RoleExtended::ROLE_MODERATOR,
            ],
            [
                'email'    => 'seoManager@one.com',
                'name'     => 'SEO Manager',
                'password' => Hash::make('12345678'),
                'status'   => UserStatus::ACTIVE->value,
                'role'     => RoleExtended::ROLE_SEO_MANAGER,
            ],
            [
                'email'    => 'publicUser@one.com',
                'name'     => 'Public User',
                'password' => Hash::make('12345678'),
                'status'   => UserStatus::ACTIVE->value,
                'role'     => RoleExtended::ROLE_PUBLIC_USER,
            ],
        ];

        foreach ($managementLists as $managementListData) {
            $role = $managementListData['role'];
            unset($managementListData['role']);

            $user = User::firstOrCreate(
                [
                    'email' => $managementListData['email'],
                ],
                $managementListData
            );

            $user->assignRole($role);
        }
        // Auth::forgetUser();
        $this->command->info('Users seeded successfully.');
    }
}
